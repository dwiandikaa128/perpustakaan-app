<?php

namespace App\Services;

use App\Models\Peminjaman;
use App\Models\Information;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TelegramService
{
    protected string $botToken;
    protected string $apiUrl;

    public function __construct()
    {
        $this->botToken = config('telegram.bot_token');
        $this->apiUrl = config('telegram.api_url');
    }

    /**
     * Kirim pesan teks ke Telegram user berdasarkan chat ID
     */
    public function sendMessage(string $chatId, string $message): bool
    {
        if (empty($this->botToken) || empty($chatId)) {
            return false;
        }

        try {
            $response = Http::post($this->apiUrl . $this->botToken . '/sendMessage', [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API Error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram Service Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Kirim dokumen (file) ke Telegram user beserta caption
     */
    public function sendDocument(string $chatId, string $filePath, string $caption = '', string $fileName = ''): bool
    {
        if (empty($this->botToken) || empty($chatId) || !file_exists($filePath)) {
            return false;
        }

        try {
            $url = $this->apiUrl . $this->botToken . '/sendDocument';
            
            $fileData = fopen($filePath, 'r');
            $response = Http::attach(
                'document', $fileData, $fileName ?: basename($filePath)
            )->post($url, [
                'chat_id' => $chatId,
                'caption' => $caption,
                'parse_mode' => 'Markdown',
            ]);

            if (is_resource($fileData)) {
                fclose($fileData);
            }

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API Document Error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram Service Document Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ambil denda per hari dari database
     */
    protected function getDendaPerHari(): float
    {
        $dendaInfo = Information::where('key', 'denda')->first();
        if ($dendaInfo) {
            $content = json_decode($dendaInfo->content, true);
            return (float) ($content['denda_per_hari'] ?? 0);
        }
        return 0;
    }

    /**
     * Format angka ke format Rupiah
     */
    protected function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Kirim notifikasi saat buku dipinjam
     */
    public function sendBorrowNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $dendaPerHari = $this->getDendaPerHari();

        $message = "📚 *NOTIFIKASI PEMINJAMAN BUKU*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! 👋\n";
        $message .= "Kamu telah berhasil meminjam buku berikut:\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n";
        $message .= "• Tahun Terbit: {$buku->tahun_terbit}\n\n";
        $message .= "📅 *INFORMASI PEMINJAMAN*\n";
        $message .= "• Tanggal Pinjam: *{$peminjaman->tanggal_pinjam->format('d M Y')}*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}*\n\n";
        $message .= "⚠️ *PERINGATAN*\n";
        $message .= "Harap kembalikan buku tepat waktu!\n";
        if ($dendaPerHari > 0) {
            $message .= "Keterlambatan akan dikenakan denda sebesar *{$this->formatRupiah($dendaPerHari)}/hari*.\n";
        }
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi reminder saat tanggal tenggat
     */
    public function sendDueReminderNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $dendaPerHari = $this->getDendaPerHari();

        $message = "🔔 *REMINDER PENGEMBALIAN BUKU*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! ⏰\n";
        $message .= "Hari ini adalah *batas akhir* pengembalian buku berikut:\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n";
        $message .= "• Tahun Terbit: {$buku->tahun_terbit}\n\n";
        $message .= "📅 *INFORMASI PEMINJAMAN*\n";
        $message .= "• Tanggal Pinjam: *{$peminjaman->tanggal_pinjam->format('d M Y')}*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}* (HARI INI!)\n\n";
        $message .= "🚨 *PERINGATAN DENDA*\n";
        $message .= "Segera kembalikan buku hari ini!\n";
        if ($dendaPerHari > 0) {
            $message .= "Jika terlambat, akan dikenakan denda *{$this->formatRupiah($dendaPerHari)}/hari*.\n";
        }
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi saat buku dikembalikan
     */
    public function sendReturnNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "✅ *BUKU BERHASIL DIKEMBALIKAN*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! 👋\n";
        $message .= "Buku berikut telah berhasil dikembalikan:\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n";
        $message .= "• Tahun Terbit: {$buku->tahun_terbit}\n\n";
        $message .= "📅 *INFORMASI PENGEMBALIAN*\n";
        $message .= "• Tanggal Pinjam: *{$peminjaman->tanggal_pinjam->format('d M Y')}*\n";
        $message .= "• Tanggal Kembali: *{$peminjaman->tanggal_kembali->format('d M Y')}*\n";

        if ($peminjaman->denda > 0) {
            $message .= "\n💰 *DENDA KETERLAMBATAN*\n";
            $message .= "• Total Denda: *{$this->formatRupiah($peminjaman->denda)}*\n";
        }

        $message .= "\n🙏 *Terima kasih telah mengembalikan buku tepat waktu!*\n";
        $message .= "Semoga ilmu yang didapat bermanfaat. 📚✨\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi saat peminjaman disetujui oleh admin
     */
    public function sendApprovalNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $dendaPerHari = $this->getDendaPerHari();

        $message = "✅ *PEMINJAMAN DISETUJUI*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! 🎉\n";
        $message .= "Permintaan peminjaman buku kamu telah *DISETUJUI* oleh admin!\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n";
        $message .= "• Tahun Terbit: {$buku->tahun_terbit}\n\n";
        $message .= "📅 *INFORMASI PEMINJAMAN*\n";
        $message .= "• Tanggal Pinjam: *{$peminjaman->tanggal_pinjam->format('d M Y')}*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}*\n\n";
        $message .= "⚠️ *PERINGATAN*\n";
        $message .= "Harap kembalikan buku tepat waktu!\n";
        if ($dendaPerHari > 0) {
            $message .= "Keterlambatan akan dikenakan denda sebesar *{$this->formatRupiah($dendaPerHari)}/hari*.\n";
        }
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi saat peminjaman ditolak oleh admin
     */
    public function sendRejectionNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "❌ *PEMINJAMAN DITOLAK*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*,\n";
        $message .= "Mohon maaf, permintaan peminjaman buku kamu telah *DITOLAK* oleh admin.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n\n";
        $message .= "ℹ️ *INFORMASI*\n";
        $message .= "Silakan hubungi pustakawan untuk informasi lebih lanjut.\n";
        $message .= "Kamu bisa mengajukan peminjaman buku lain yang tersedia.\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }
    /**
     * Kirim notifikasi saat buku dinyatakan hilang dan didenda
     */
    public function sendLostBookFineNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "🚨 *PEMBERITAHUAN BUKU HILANG*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*,\n";
        $message .= "Laporan kehilangan buku kamu telah diverifikasi admin.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n\n";
        $message .= "⚠️ *INFORMASI DENDA*\n";
        $message .= "Buku dinyatakan *HILANG* dan dikenakan denda penggantian sebesar:\n";
        $message .= "💰 *{$this->formatRupiah($peminjaman->denda)}*\n\n";
        $message .= "Harap segera melunasi denda ke perpustakaan.\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Generate PDF Struk Pembayaran Denda dan Kirim via Telegram
     */
    public function sendPaymentReceiptPdf(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        
        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        // 1. Setup the caption
        $totalDenda = (float)$peminjaman->denda + (float)$peminjaman->denda_kerusakan;

        $caption = "✅ *PEMBAYARAN DENDA BERHASIL*\n";
        $caption .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $caption .= "Halo *{$siswa->nama}*! 🎉\n";
        $caption .= "Pembayaran denda kamu sebesar *{$this->formatRupiah($totalDenda)}* telah dikonfirmasi *LUNAS* oleh Admin.\n\n";
        if ($peminjaman->denda > 0 && $peminjaman->denda_kerusakan > 0) {
            $caption .= "📋 *RINCIAN DENDA*\n";
            $caption .= "• Denda Keterlambatan: *{$this->formatRupiah($peminjaman->denda)}*\n";
            $caption .= "• Denda Kerusakan ({$peminjaman->kerusakan_jenis}): *{$this->formatRupiah($peminjaman->denda_kerusakan)}*\n\n";
        }
        $caption .= "Silakan unduh *Bukti Pembayaran Elektronik (E-Receipt)* pada dokumen PDF yang terlampir di bawah ini.\n\n";
        $caption .= "Terima kasih telah mentaati peraturan perpustakaan. 📚✨";

        // 2. Generate PDF
        $pdf = Pdf::loadView('pdf.payment-receipt', compact('peminjaman'));
        $pdf->setPaper('A5', 'portrait'); // A5 size for receipt style
        
        // 3. Save PDF temporarily
        $fileName = 'struk_pembayaran_' . time() . '.pdf';
        $tempPath = storage_path('app/public/' . $fileName);
        
        // Ensure directory exists
        if (!file_exists(storage_path('app/public'))) {
            mkdir(storage_path('app/public'), 0755, true);
        }
        
        $pdf->save($tempPath);

        // 4. Send Document via Telegram
        $result = $this->sendDocument($siswa->telegram_id, $tempPath, $caption, 'Bukti_Pembayaran_Denda.pdf');

        // 5. Cleanup temporary file
        if (file_exists($tempPath)) {
            unlink($tempPath);
        }

        return $result;
    }

    /**
     * Kirim notifikasi saat perpanjangan waktu disetujui
     */
    public function sendExtensionApprovedNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "✅ *PERPANJANGAN WAKTU DISETUJUI*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! 🎉\n";
        $message .= "Permintaan perpanjangan waktu peminjaman buku kamu telah *DISETUJUI*.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Judul: *{$buku->judul}*\n\n";
        $message .= "📅 *TENGGAT WAKTU BARU*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}*\n\n";
        $message .= "⚠️ Harap kembalikan buku tepat waktu sebelum tenggat terbaru!\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi saat perpanjangan waktu ditolak
     */
    public function sendExtensionRejectedNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "❌ *PERPANJANGAN WAKTU DITOLAK*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*,\n";
        $message .= "Mohon maaf, permintaan perpanjangan waktu peminjaman buku kamu telah *DITOLAK* oleh admin.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Judul: *{$buku->judul}*\n\n";
        $message .= "📅 *TENGGAT WAKTU TETAP*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}*\n\n";
        $message .= "⚠️ Harap kembalikan buku sesuai tenggat waktu semula untuk menghindari denda.\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi saat admin menemukan kerusakan buku dan memberikan denda
     */
    public function sendDamageNotification(Peminjaman $peminjaman): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $message = "🚨 *PEMBERITAHUAN KERUSAKAN BUKU*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*,\n";
        $message .= "Setelah pengecekan oleh admin, buku yang kamu kembalikan ditemukan mengalami *kerusakan*.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n";
        $message .= "• Tahun Terbit: {$buku->tahun_terbit}\n\n";
        $message .= "🔍 *DETAIL KERUSAKAN*\n";
        $message .= "• Jenis Kerusakan: *{$peminjaman->kerusakan_jenis}*\n";
        if ($peminjaman->kerusakan_deskripsi) {
            $message .= "• Deskripsi: {$peminjaman->kerusakan_deskripsi}\n";
        }
        $message .= "\n💰 *DENDA KERUSAKAN*\n";
        $message .= "• Nominal Denda: *{$this->formatRupiah($peminjaman->denda_kerusakan)}*\n";
        if ($peminjaman->denda > 0) {
            $message .= "• Denda Keterlambatan: *{$this->formatRupiah($peminjaman->denda)}*\n";
            $totalDenda = (float)$peminjaman->denda + (float)$peminjaman->denda_kerusakan;
            $message .= "• Total Denda: *{$this->formatRupiah($totalDenda)}*\n";
        }
        $message .= "\n⚠️ Harap segera melunasi denda ke perpustakaan.\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        if ($peminjaman->kerusakan_foto && \Storage::disk('public')->exists($peminjaman->kerusakan_foto)) {
            $filePath = storage_path('app/public/' . $peminjaman->kerusakan_foto);
            return $this->sendDocument($siswa->telegram_id, $filePath, $message);
        }

        return $this->sendMessage($siswa->telegram_id, $message);
    }

    /**
     * Kirim notifikasi pengingat keterlambatan pengembalian buku
     */
    public function sendOverdueReminder(Peminjaman $peminjaman, float $estimasiDenda): bool
    {
        $peminjaman->load(['siswa', 'buku']);
        $siswa = $peminjaman->siswa;
        $buku = $peminjaman->buku;

        if (!$siswa || !$siswa->telegram_id) {
            return false;
        }

        $hariTerlambat = intval(abs(now()->diffInDays($peminjaman->tanggal_batas_kembali)));
        $dendaPerHari = $this->getDendaPerHari();

        $message = "🚨 *PERINGATAN KETERLAMBATAN BUKU*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━━\n\n";
        $message .= "Halo *{$siswa->nama}*! ⚠️\n";
        $message .= "Kamu memiliki buku yang *belum dikembalikan* dan sudah melewati batas waktu pengembalian.\n\n";
        $message .= "📖 *DATA BUKU*\n";
        $message .= "• Kode Buku: `{$buku->kode_buku}`\n";
        $message .= "• Judul: *{$buku->judul}*\n";
        $message .= "• Penulis: {$buku->penulis}\n";
        $message .= "• Penerbit: {$buku->penerbit}\n\n";
        $message .= "📅 *INFORMASI PEMINJAMAN*\n";
        $message .= "• Tanggal Pinjam: *{$peminjaman->tanggal_pinjam->format('d M Y')}*\n";
        $message .= "• Batas Kembali: *{$peminjaman->tanggal_batas_kembali->format('d M Y')}*\n";
        $message .= "• Keterlambatan: *{$hariTerlambat} hari*\n\n";
        $message .= "💰 *ESTIMASI DENDA SAAT INI*\n";
        $message .= "• Denda per hari: *{$this->formatRupiah($dendaPerHari)}*\n";
        $message .= "• Total denda: *{$this->formatRupiah($estimasiDenda)}*\n\n";
        $message .= "⚠️ *Segera kembalikan buku ke perpustakaan!*\n";
        $message .= "Denda akan terus bertambah setiap harinya.\n";
        $message .= "\n━━━━━━━━━━━━━━━━━━━━━\n";
        $message .= "🏫 _Perpustakaan SMK Negeri 1 Mas Ubud_";

        return $this->sendMessage($siswa->telegram_id, $message);
    }
}
