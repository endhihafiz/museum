// Jaga posisi scroll sidebar saat berpindah halaman lewat menu sidebar.
//
// Daftar menu sidebar (.sidebar-nav) bisa di-scroll sendiri; tanpa ini,
// setiap pindah halaman posisi scroll-nya kembali ke paling atas.
// Posisi terakhir disimpan ke sessionStorage (per tab browser, jadi sesi
// baru tetap mulai dari atas) setiap kali daftar itu di-scroll dan saat
// tautan di dalamnya diklik, lalu dipulihkan sekali saat halaman baru
// selesai dirender.
(function () {
    var KUNCI = 'sidebarNavScrollTop';

    function kontainerNav() {
        return document.querySelector('.sidebar-nav');
    }

    function simpanPosisi() {
        var nav = kontainerNav();
        if (!nav) {
            return;
        }
        try {
            window.sessionStorage.setItem(KUNCI, String(nav.scrollTop || 0));
        } catch (e) {
            // sessionStorage tidak tersedia (mis. mode privat) — abaikan.
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var nav = kontainerNav();
        if (!nav) {
            return;
        }

        // Pulihkan posisi tersimpan, tanpa animasi.
        try {
            var nilai = window.sessionStorage.getItem(KUNCI);
            if (nilai !== null) {
                var posisi = parseInt(nilai, 10);
                if (!isNaN(posisi) && posisi > 0) {
                    nav.scrollTop = posisi;
                }
            }
        } catch (e) {
            // Abaikan — sidebar cukup mulai dari atas.
        }

        // Simpan terus posisi terbaru setiap kali daftar menu di-scroll,
        // supaya posisi selalu mutakhir apa pun tautan/tombol yang
        // dipakai untuk berpindah halaman (termasuk tombol form di
        // dalam sidebar seperti Backup Database).
        nav.addEventListener('scroll', simpanPosisi, { passive: true });

        // Simpan juga tepat saat tautan sidebar diklik, untuk berjaga
        // bila navigasi terjadi sebelum event scroll sempat tercatat.
        nav.querySelectorAll('a[href]').forEach(function (tautan) {
            tautan.addEventListener('click', simpanPosisi);
        });
    });
})();
