// Klik di mana saja pada kotak tanggal membuka pemilih tanggal,
// bukan hanya lewat ikon kalender kecilnya. Berlaku global untuk
// semua input tanggal di aplikasi (didaftarkan sekali di layout).
document.addEventListener("click", function (event) {
    const dateInput = event.target.closest('input[type="date"]');
    if (!dateInput) return;

    try {
        if (typeof dateInput.showPicker === "function") {
            dateInput.showPicker();
        }
    } catch (error) {
        // Pemilih sudah terbuka atau browser tidak mendukung
        // showPicker: perilaku bawaan browser tetap berlaku.
    }
});
