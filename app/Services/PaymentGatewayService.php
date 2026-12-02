<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\Order;
use App\Models\PetHotel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentGatewayService
{
    public const TYPE_MAP = [
        'order' => [Order::class, 'Pesanan Pet Shop'],
        'appointment' => [Appointment::class, 'Janji Temu Klinik'],
        'grooming' => [GroomingBooking::class, 'Grooming'],
        'hotel' => [PetHotel::class, 'Pet Hotel'],
        'homecare' => [Homecare::class, 'Homecare'],
        'consultation' => [Consultation::class, 'Konsultasi Chat'],
    ];

    public function resolve(string $type, int $id, bool $allowStaff = false): array
    {
        abort_unless(isset(self::TYPE_MAP[$type]), 404);
        [$modelClass, $label] = self::TYPE_MAP[$type];

        $record = $modelClass::with('user')->findOrFail($id);
        $isStaff = $allowStaff && Auth::check() && in_array(Auth::user()->role, ['admin', 'super_admin'], true);

        if (Auth::check() && $record->user_id !== Auth::id() && ! $isStaff) {
            abort(403, 'Akses pembayaran ditolak.');
        }

        $code = $this->codeFor($record, $type);
        $total = $this->totalFor($record, $type);

        return [$record, $label, $code, $total];
    }

    public function totalFor(Model $record, string $type): int
    {
        return (int) match ($type) {
            'order' => $record->total_amount,
            'consultation' => $record->fee,
            default => $record->total_fee,
        };
    }

    public function codeFor(Model $record, string $type): string
    {
        return (string) match ($type) {
            'order' => $record->order_number,
            'consultation' => $record->consultation_code,
            default => $record->booking_code,
        };
    }

    public function initiateGateway(Model $record, string $type, string $channel): array
    {
        $total = $this->totalFor($record, $type);
        $code = $this->codeFor($record, $type);
        $dueAt = $record->payment_due_at ?? now()->addHours(24);

        $reference = $this->createGatewayReference($record, $code, $total, $channel);

        $record->update([
            'payment_channel' => $channel,
            'payment_method' => $channel,
            'is_dp' => false,
            'payment_due_at' => $dueAt,
            'payment_reference' => $reference,
            'payment_rejection_reason' => null,
        ]);

        return [
            'reference' => $reference,
            'payable' => $total,
            'due_at' => $dueAt,
        ];
    }

    public function markPaid(Model $record, string $type, int $amount, ?string $channel = null): void
    {
        $total = $this->totalFor($record, $type);
        $code = $this->codeFor($record, $type);

        $record->update([
            'paid_amount' => $total,
            'is_dp' => false,
            'payment_status' => 'paid',
            'payment_channel' => $channel ?? $record->payment_channel,
            'payment_method' => $channel ?? $record->payment_method,
            'payment_rejection_reason' => null,
        ]);

        AppNotification::send(
            $record->user_id,
            'Pembayaran Lunas: ' . $code,
            'Pembayaran sebesar Rp' . number_format($total, 0, ',', '.') . ' untuk ' . $code . ' telah dikonfirmasi.',
            'order',
            $type === 'order' ? '/toko/pesanan/' . $record->id : ($type === 'consultation' ? '/pelanggan/konsultasi/' . $record->id : '/pelanggan/riwayat')
        );

        if ($type === 'consultation' && $record->doctor_id) {
            AppNotification::send(
                $record->doctor_id,
                'Konsultasi Online Baru (Sudah Dibayar)',
                ($record->user?->name ?? 'Pelanggan') . ' telah membayar konsultasi: ' . $record->topic,
                'chat',
                '/dokter/konsultasi/' . $record->id
            );
        }

        ActivityLog::record(
            'Pembayaran Lunas',
            'Transaksi ' . $code . ' berstatus PAID (Rp' . number_format($total, 0, ',', '.') . ').'
        );
    }

    public function handleMidtransWebhook(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if ($serverKey === '' || $orderId === '' || $signature === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expected, $signature)) {
            return false;
        }

        $txStatus = (string) ($payload['transaction_status'] ?? '');
        if (! in_array($txStatus, ['capture', 'settlement'], true)) {
            return true;
        }

        foreach (self::TYPE_MAP as $type => [$modelClass, $label]) {
            $column = $type === 'order' ? 'order_number' : 'booking_code';
            $record = $modelClass::where($column, $orderId)->first();
            if ($record) {
                $this->markPaid($record, $type, (int) round((float) $grossAmount), (string) ($payload['payment_type'] ?? 'Midtrans'));
                return true;
            }
        }

        return false;
    }

    public function expireOverdueTransactions(): int
    {
        $expiredCount = 0;

        foreach (self::TYPE_MAP as $type => [$modelClass, $label]) {
            $items = $modelClass::where('payment_status', 'unpaid')
                ->where('status', 'pending')
                ->whereNotNull('payment_due_at')
                ->where('payment_due_at', '<', now())
                ->get();

            foreach ($items as $item) {
                DB::transaction(function () use ($item, $type, $label, &$expiredCount) {
                    if ($type === 'order') {
                        $item->load('items.product');
                        foreach ($item->items as $orderItem) {
                            if ($orderItem->product) {
                                $orderItem->product->increment('stock', $orderItem->quantity);
                            }
                        }
                    }

                    $item->update([
                        'status' => 'cancelled',
                        'payment_rejection_reason' => 'Kedaluwarsa otomatis melewati batas waktu pembayaran.',
                    ]);

                    $code = $this->codeFor($item, $type);
                    AppNotification::send(
                        $item->user_id,
                        'Batas Pembayaran Habis: ' . $code,
                        $label . ' (' . $code . ') dibatalkan otomatis karena melewati batas waktu pembayaran.',
                        'system',
                        $type === 'order' ? '/toko/pesanan/' . $item->id : '/pelanggan/riwayat'
                    );
                    ActivityLog::record('Auto-Expire Pembayaran', $label . ' ' . $code . ' dibatalkan otomatis (lewat jatuh tempo).');
                    $expiredCount++;
                });
            }
        }

        return $expiredCount;
    }

    private function createGatewayReference(Model $record, string $code, int $payable, string $channel): string
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey !== '' && ! app()->runningUnitTests()) {
            $baseUrl = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            try {
                $response = Http::withBasicAuth($serverKey, '')
                    ->timeout(8)
                    ->post($baseUrl, [
                        'transaction_details' => [
                            'order_id' => $code,
                            'gross_amount' => $payable,
                        ],
                        'customer_details' => [
                            'first_name' => $record->user?->name ?? 'Pelanggan HALOPAW',
                            'email' => $record->user?->email ?? 'help@halopaw.com',
                        ],
                    ]);

                if ($response->successful() && $response->json('token')) {
                    return 'SNAP-' . $response->json('token');
                }
            } catch (\Throwable $e) {
                // Fallback to local VA/QRIS reference when gateway is unreachable.
            }
        }

        return $this->generateLocalReference((int) $record->id, $channel);
    }

    public function generateLocalReference(int $id, string $channel, ?string $phone = null): string
    {
        $clinicPhone = $phone ?: \App\Models\ClinicSetting::getValue('clinic_phone', '085693957894');
        $cleanPhone = preg_replace('/\D+/', '', (string) $clinicPhone);
        $suffix = $cleanPhone !== '' ? $cleanPhone : '085693957894';

        return match ($channel) {
            'BCA VA' => '70001' . $suffix,
            'Mandiri VA' => '60737' . $suffix,
            default => 'QRIS-HP-' . str_pad((string) $id, 6, '0', STR_PAD_LEFT),
        };
    }
}
