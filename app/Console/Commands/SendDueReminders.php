<?php

namespace App\Console\Commands;

use App\Models\Peminjaman;
use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendDueReminders extends Command
{
    protected $signature = 'peminjaman:remind-due';
    protected $description = 'Kirim reminder Telegram untuk peminjaman yang jatuh tempo hari ini';

    public function handle(): int
    {
        $this->info('Mencari peminjaman yang jatuh tempo hari ini...');

        $peminjamans = Peminjaman::with(['siswa', 'buku'])
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_batas_kembali', today())
            ->get();

        if ($peminjamans->isEmpty()) {
            $this->info('Tidak ada peminjaman yang jatuh tempo hari ini.');
            return Command::SUCCESS;
        }

        $telegramService = new TelegramService();
        $sent = 0;
        $skipped = 0;

        foreach ($peminjamans as $peminjaman) {
            if ($peminjaman->siswa && $peminjaman->siswa->telegram_id) {
                $result = $telegramService->sendDueReminderNotification($peminjaman);
                if ($result) {
                    $sent++;
                    $this->info("✅ Reminder terkirim ke: {$peminjaman->siswa->nama}");
                } else {
                    $skipped++;
                    $this->warn("❌ Gagal kirim ke: {$peminjaman->siswa->nama}");
                }
            } else {
                $skipped++;
                $this->warn("⏭️ Dilewati (tanpa Telegram ID): " . ($peminjaman->siswa->nama ?? 'Unknown'));
            }
        }

        $this->info("Selesai! Terkirim: {$sent}, Dilewati: {$skipped}");
        return Command::SUCCESS;
    }
}
