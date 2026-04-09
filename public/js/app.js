// ========================================
// PERPUSTAKAAN DIGITAL - Main JS
// ========================================

document.addEventListener('DOMContentLoaded', function () {
    // ---------- Sidebar Toggle ----------
    // Inisialisasi DOM penangkap sidebar / panel kiri navigasi dan layer gelap (overlay)
    const sidebar = document.getElementById('sidebar');
    const hamburger = document.getElementById('hamburgerBtn');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Memicu Action agar sidebar Tampil dari kiri layar pada saat klik icon burger
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('show');
        });
    }
    // Menutup sidebar pada interaksi di tombol silang X
    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebar);
    }
    // Menutup sidebar bila pengguna menyentuh area gelap background luar sidebar nya
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // Fungsi utilitas menutup / hide sidebar panelnya
    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    // ---------- Profile Dropdown ----------
    // Interaktifitas ketika menekan Foto/Nama pada sudut pojok kanan header
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', (e) => {
            // Tidak mengizinkan interaksinya tumpang tindih dgn elemen jendela belakangnya
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });
        // Sembunyikan kalau asal menekan area tak bersangkutan di web
        document.addEventListener('click', () => {
            profileDropdown.classList.remove('show');
        });
    }

    // ---------- Modal System ----------
    // Fungsi pembukaan Form Pop-up di mana Modal dan Dark layarnya jadi absolute show
    window.openModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden'; // Menarik tuas CSS agar user tak dapat menscroll parent body yang ada di latar
        }
    };

    // Fungsi pembalik agar menutup
    window.closeModal = function (modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = ''; // Mengembalikan scroll web layaknya semula
        }
    };

    // Apabila user meng Klik tempat gelap sisi luaran Form Popup
    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    });

    // ---------- Delete Confirmation ----------
    // Library SweetAlert2 yang dipanggil on-submit untuk memberi peringatan terakhir "Apakah kamu yakin?"
    window.confirmDelete = function (formId, itemName) {
        Swal.fire({
            title: 'Hapus Data?',
            text: 'Apakah kamu yakin ingin menghapus ' + (itemName || 'data ini') + '? Tindakan ini tidak bisa dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Merah agar menunjukkan emosi Destructive
            cancelButtonColor: '#6b7280', // Abu batal
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            // Bila user menjawab 'Setuju (Ya)', Form DOM dikirim otomatis menggunakan fungsi submit() ini
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    };

    // ---------- Return Book Confirmation ----------
    // Memberikan pop up interaktif konfirmasi apakah benar buku pinjaman telah diterima 
    window.confirmReturn = function (formId, bookTitle) {
        Swal.fire({
            title: 'Kembalikan Buku?',
            text: 'Konfirmasi pengembalian buku "' + bookTitle + '"? Denda akan dihitung otomatis jika terlambat.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981', // Emerald / Hijau
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Kembalikan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    };

    // ---------- Borrow Book Confirmation ----------
    // Dialog persetujuan spesifik terkait "Pinjam Meminjam" dari akun sisi siswa
    window.confirmBorrow = function (formId, bookTitle, tanggalPinjam, tanggalKembali, dendaPerHari) {
        var dendaFormatted = new Intl.NumberFormat('id-ID').format(dendaPerHari || 0); // Memformat 3000 jadi 3.000 dengan API JS default format bahasa indonesia
        Swal.fire({
            title: 'Pinjam Buku?',
            // Menyusun konten tulisan alert agar rincian pinjaman menjadi terstruktur indah dipandang (mendukung tag html)
            html: '<div style="text-align:left;font-size:18px;">' +
                '<p><strong>Buku:</strong> ' + bookTitle + '</p>' +
                '<p><strong>Tanggal Pinjam:</strong> ' + tanggalPinjam + '</p>' +
                '<p><strong>Batas Kembali:</strong> ' + tanggalKembali + '</p>' +
                '<hr style="margin:10px 0">' +
                '<p style="color:#ef4444;font-size:16px;font-weight:600;">⚠️ Denda keterlambatan: Rp ' + dendaFormatted + '/hari</p>' +
                '</div>',
            icon: 'info', // Warna biru pemberitahuan
            showCancelButton: true,
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Pinjam!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    };

    // ---------- Open Book Detail Modal ----------
    // Membuka modal detail buku untuk melihat informasi lengkap sebelum meminjam
    window.openBookDetail = function (modalId) {
        openModal(modalId);
    };

    // ---------- Image Preview ----------
    // Fungsi merender lokal gambar / pas foto / cover langsung di halaman web tanpa perlu bolak-balik nge-post server bila input fotonya diganti
    window.previewImage = function (input, previewId) {
        const preview = document.getElementById(previewId);
        // Mengecek apakah terdapat ekstensi / file upload an pada slot input
        if (input.files && input.files[0]) {
            const reader = new FileReader(); // Mengubahnya via blob file
            reader.onload = function (e) {
                // Di letakkan sebagai tag HTML "img" tepat ke ID Preview yang ditunjuk
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    // ---------- Search on Enter ----------
    // Listener interaksi keyboard, setiap ngetik pada area kolom ".search-box"...
    document.querySelectorAll('.search-box input').forEach(input => {
        input.addEventListener('keypress', function (e) {
            // ..apabila neken tombol "Enter".. form terkirim (tidak usah neken manual tombol kirim ke layarnya)
            if (e.key === 'Enter') {
                const form = this.closest('form');
                if (form) form.submit();
            }
        });
    });

    // ---------- Edit Modal Populate ----------
    // Script agar otomatisasi input value form formnya yang ribet tergantikan 
    window.populateEditModal = function (data, prefix) {
        // Objek JS Array Dictionary dipilah masing-masing propertinya..
        Object.keys(data).forEach(key => {
            const field = document.getElementById(prefix + '_' + key);
            // Lalu mensejajarkan Value (tampilan Input tulisan lama) dengan propertynya agar mempermudah input Data yg sudah ada 
            if (field) {
                field.value = data[key] || '';
            }
        });
    };
});
