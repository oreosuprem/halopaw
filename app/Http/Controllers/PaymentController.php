<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\Order;
use App\Models\PetHotel;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    use HandlesUploads;

    public function __construct(private PaymentGatewayService $gateway)
    {
    }

    public function show(string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id, true);

        $allowedChannels = ['QRIS', 'BCA VA', 'Mandiri VA'];
        $selectedChannel = in_array($record->payment_channel, $allowedChannels, true)
            ? $record->payment_channel
            : 'QRIS';

        if (! $record->payment_due_at && $record->payment_status === 'unpaid') {
            $this->gateway->initiateGateway($record, $type, $selectedChannel);
            $record->refresh();
        }

        $payableAmount = max(0, $total - (int) $record->paid_amount);

        $qrisImage = \App\Models\ClinicSetting::getValue('qris_image', 'images/qris-halopaw.jpg');
        $phone = \App\Models\ClinicSetting::getValue('clinic_phone', '085693957894');
        $channelRefs = [
            'QRIS' => $this->gateway->generateLocalReference((int) $record->id, 'QRIS', $phone),
            'BCA VA' => $this->gateway->generateLocalReference((int) $record->id, 'BCA VA', $phone),
            'Mandiri VA' => $this->gateway->generateLocalReference((int) $record->id, 'Mandiri VA', $phone),
        ];

        return view('payments.show', compact(
            'record',
            'type',
            'label',
            'code',
            'total',
            'payableAmount',
            'qrisImage',
            'selectedChannel',
            'channelRefs'
        ));
    }

    public function initiate(Request $request, string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id);

        if ($record->status === 'cancelled' || $record->payment_status === 'paid') {
            return back()->with('error', 'Transaksi yang sudah lunas atau dibatalkan tidak dapat diubah.');
        }

        $data = $request->validate([
            'payment_channel' => ['required', 'in:QRIS,BCA VA,Mandiri VA'],
            'payment_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $this->gateway->initiateGateway($record, $type, $data['payment_channel']);

        if ($request->hasFile('payment_proof')) {
            $proofPath = $this->saveUpload($request->file('payment_proof'), 'booking-payments');
            $record->update([
                'payment_proof' => $proofPath,
                'payment_status' => 'waiting_verification',
            ]);

            AppNotification::notifyAdmins(
                'Verifikasi Pembayaran: ' . $code,
                Auth::user()->name . ' mengunggah bukti pembayaran ' . $label . ' (' . $data['payment_channel'] . ').',
                'order',
                '/admin/pembayaran'
            );
            ActivityLog::record('Unggah Bukti Bayar', Auth::user()->name . ' mengunggah bukti pembayaran ' . $code);

            return back()->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi Admin.');
        }

        return back()->with('success', 'Instruksi pembayaran ' . $data['payment_channel'] . ' siap. Silakan selesaikan pembayaran sebelum batas waktu.');
    }

    public function simulateGateway(Request $request, string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id);

        if ($record->status === 'cancelled' || $record->payment_status === 'paid') {
            return back()->with('error', 'Transaksi yang sudah lunas atau dibatalkan tidak dapat dibayar.');
        }

        $channel = $request->input('payment_channel') ?: ($record->payment_channel ?: 'QRIS');

        $this->gateway->initiateGateway($record, $type, $channel);
        $this->gateway->markPaid($record->fresh(), $type, $total, $channel);

        if ($type === 'consultation') {
            return redirect()->route('customer.consultations.chat', $record->id)
                ->with('success', 'Pembayaran konsultasi berhasil! Ruang chat dokter kini sudah terbuka.');
        }

        return back()->with('success', 'Pembayaran instan melalui ' . $channel . ' berhasil dikonfirmasi!');
    }

    public function midtransWebhook(Request $request)
    {
        $handled = $this->gateway->handleMidtransWebhook($request->all());
        return response()->json(['ok' => $handled], $handled ? 200 : 400);
    }

    public function adminCenter(Request $request)
    {
        $transactions = $this->collectAdminTransactions($request);
        $summary = [
            'total_paid' => $transactions->where('payment_status', 'paid')->sum('total'),
            'waiting_count' => $transactions->where('payment_status', 'waiting_verification')->count(),
            'total_refund' => $transactions->sum('refund_amount'),
        ];

        return view('admin.payments.index', compact('transactions', 'summary'));
    }

    public function exportCsv(Request $request)
    {
        $transactions = $this->collectAdminTransactions($request);
        $filename = 'rekap-pembayaran-halopaw-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($transactions) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Jenis', 'Pelanggan', 'Nominal', 'Metode', 'Status Bayar', 'Refund', 'Tanggal']);
            foreach ($transactions as $tx) {
                fputcsv($out, [
                    $tx->code,
                    $tx->label,
                    $tx->user_name,
                    $tx->total,
                    $tx->payment_method ?? '-',
                    strtoupper($tx->payment_status),
                    $tx->refund_amount,
                    $tx->created_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function collectAdminTransactions(Request $request)
    {
        $filterStatus = $request->query('payment_status');
        $filterType = $request->query('type');
        $q = trim((string) $request->query('q', ''));

        $transactions = collect();
        $sources = [
            'order' => [Order::class, 'Pet Shop', 'order_number', 'total_amount'],
            'appointment' => [Appointment::class, 'Janji Temu', 'booking_code', 'total_fee'],
            'grooming' => [GroomingBooking::class, 'Grooming', 'booking_code', 'total_fee'],
            'hotel' => [PetHotel::class, 'Pet Hotel', 'booking_code', 'total_fee'],
            'homecare' => [Homecare::class, 'Homecare', 'booking_code', 'total_fee'],
            'consultation' => [Consultation::class, 'Konsultasi Chat', 'consultation_code', 'fee'],
        ];

        foreach ($sources as $type => [$modelClass, $label, $codeCol, $totalCol]) {
            if ($filterType && $filterType !== $type) {
                continue;
            }

            $query = $modelClass::with('user')->latest();
            if ($filterStatus) {
                $query->where('payment_status', $filterStatus);
            }
            if ($q !== '') {
                $query->where(function ($sub) use ($codeCol, $q) {
                    $sub->where($codeCol, 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
                });
            }

            foreach ($query->get() as $row) {
                $transactions->push((object) [
                    'id' => $row->id,
                    'type' => $type,
                    'label' => $label,
                    'code' => $row->{$codeCol},
                    'user_name' => $row->user?->name ?? '-',
                    'total' => (int) $row->{$totalCol},
                    'paid_amount' => (int) $row->paid_amount,
                    'is_dp' => (bool) $row->is_dp,
                    'payment_status' => $row->payment_status ?? 'unpaid',
                    'payment_method' => $row->payment_channel ?: $row->payment_method,
                    'payment_proof' => $row->payment_proof,
                    'status' => $row->status,
                    'refund_status' => $row->refund_status,
                    'refund_amount' => (int) $row->refund_amount,
                    'created_at' => $row->created_at,
                ]);
            }
        }

        return $transactions->sortBy([
            fn ($a, $b) => ($a->payment_status === 'waiting_verification' ? 0 : 1) <=> ($b->payment_status === 'waiting_verification' ? 0 : 1),
            fn ($a, $b) => $b->created_at?->timestamp <=> $a->created_at?->timestamp,
        ])->values();
    }

    public function approve(Request $request, string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id, true);

        $this->gateway->markPaid($record, $type, $total);

        return back()->with('success', 'Pembayaran ' . $code . ' berhasil disetujui.');
    }

    public function reject(Request $request, string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id, true);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $record->update([
            'payment_status' => 'rejected',
            'payment_rejection_reason' => $data['reason'],
        ]);

        AppNotification::send(
            $record->user_id,
            'Pembayaran Ditolak: ' . $code,
            'Bukti pembayaran ' . $label . ' ditolak: ' . $data['reason'] . '. Silakan unggah ulang.',
            'order',
            '/pembayaran/' . $type . '/' . $record->id
        );
        ActivityLog::record('Tolak Pembayaran', 'Admin menolak pembayaran ' . $code . ': ' . $data['reason']);

        return back()->with('success', 'Pembayaran ' . $code . ' ditolak dan notifikasi dikirim ke pelanggan.');
    }

    public function refund(Request $request, string $type, int $id)
    {
        [$record, $label, $code, $total] = $this->gateway->resolve($type, $id, true);

        $refundAmount = (int) ($request->input('refund_amount') ?: ($record->paid_amount ?: $total));

        $record->update([
            'payment_status' => 'refunded',
            'refund_status' => 'refunded',
            'refund_amount' => $refundAmount,
            'status' => 'cancelled',
        ]);

        AppNotification::send(
            $record->user_id,
            'Refund Diproses: ' . $code,
            'Pengembalian dana sebesar Rp' . number_format($refundAmount, 0, ',', '.') . ' untuk ' . $code . ' telah diproses.',
            'order',
            $type === 'order' ? '/toko/pesanan/' . $record->id : '/pelanggan/riwayat'
        );
        ActivityLog::record('Refund Pembayaran', 'Admin memproses refund ' . $code . ' sebesar Rp' . number_format($refundAmount, 0, ',', '.'));

        return back()->with('success', 'Refund untuk ' . $code . ' berhasil dicatat.');
    }
}
