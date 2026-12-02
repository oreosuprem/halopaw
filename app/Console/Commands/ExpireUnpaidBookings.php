<?php

namespace App\Console\Commands;

use App\Services\PaymentGatewayService;
use Illuminate\Console\Command;

class ExpireUnpaidBookings extends Command
{
    protected $signature = 'halopaw:expire-payments';
    protected $description = 'Batalkan otomatis pesanan dan booking yang melewati batas waktu pembayaran dan kembalikan stok.';

    public function handle(PaymentGatewayService $gateway): int
    {
        $count = $gateway->expireOverdueTransactions();
        $this->info("Berhasil kedaluwarsakan {$count} transaksi yang melewati batas waktu pembayaran.");
        return self::SUCCESS;
    }
}
