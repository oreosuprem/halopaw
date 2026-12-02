<?php

use App\Models\MedicalRecord;
use App\Models\Order;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-unpaid', function () {
    $count = Order::expireOverdueOrders();
    $this->info("Expired {$count} overdue unpaid order(s).");
})->purpose('Batalkan pesanan yang melewati batas waktu pembayaran dan kembalikan stok');

Artisan::command('reminders:send-medical', function () {
    $count = MedicalRecord::sendUpcomingReminders();
    $this->info("Sent {$count} medical/vaccine reminder(s).");
})->purpose('Kirim pengingat vaksinasi dan kontrol ulang hewan ke pelanggan');

Schedule::command('orders:expire-unpaid')->hourly();
Schedule::command('reminders:send-medical')->dailyAt('08:00');
