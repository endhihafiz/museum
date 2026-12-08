// Jaga posisi scroll saat berpindah tab peminjaman.
// Tab dimuat ulang dari server, jadi posisi scroll disimpan dulu ke
// sessionStorage saat tab diklik, lalu dipulihkan sekali setelah halaman
// hasil pindah tab selesai dimuat. Hanya berlaku di halaman yang punya
// elemen .tab-peminjaman (Peminjaman Ruang, Koleksi, dan Buku).
(function () {
    var PREFIX_KUNCI = 'tabScrollY:';

    function ambilKunci() {
        return PREFIX_KUNCI + window.location.pathname;
    }

    function simpanPosisi() {
        try {
            window.sessionStorage.setItem(ambilKunci(), String(window.scrollY || window.pageYOffset || 0));
        } catch (e) {
            // sessionStorage tidak tersedia (mis. mode privat) — abaikan.
        }
    }

    function ambilPosisiTersimpan() {
        try {
            var nilai = window.sessionStorage.getItem(ambilKunci());
            window.sessionStorage.removeItem(ambilKunci());
            return nilai;
        } catch (e) {
            return null;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var navigasiTab = document.querySelector('.tab-peminjaman');
        if (!navigasiTab) {
            return;
        }

        navigasiTab.querySelectorAll('a.nav-link').forEach(function (tautan) {
            tautan.addEventListener('click', simpanPosisi);
        });

        var parameter = new URLSearchParams(window.location.search);
        if (!parameter.has('tab')) {
            return;
        }

        var tersimpan = ambilPosisiTersimpan();
        if (tersimpan === null) {
            return;
        }

        var posisiY = parseInt(tersimpan, 10);
        if (isNaN(posisiY) || posisiY <= 0) {
            return;
        }

        var pulihkan = function () {
            window.scrollTo(0, posisiY);
        };

        if (document.readyState === 'complete') {
            window.requestAnimationFrame(pulihkan);
        } else {
            window.addEventListener('load', function () {
                window.requestAnimationFrame(pulihkan);
            });
        }
    });
})();
