// Konfirmasi Hapus Bersama — satu modal untuk semua halaman.
//
// Tombol pemicu cukup memakai atribut:
//   data-delete-trigger
//   data-delete-action="URL tujuan (route destroy)"
//   data-delete-name="Label item yang akan dihapus" (opsional)
//
// Script ini mengisi action form + nama item pada modal bersama
// (<x-delete-modal /> di layouts/app.blade.php) lalu membukanya.
document.addEventListener("DOMContentLoaded", function () {
    var modalEl = document.getElementById("deleteModal");
    var form = document.getElementById("deleteForm");
    var nameEl = document.getElementById("deleteItemName");

    if (!modalEl || !form || typeof bootstrap === "undefined") return;

    var modal = new bootstrap.Modal(modalEl);

    document.querySelectorAll("[data-delete-trigger]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            form.action = btn.getAttribute("data-delete-action") || "";
            if (nameEl) {
                nameEl.textContent =
                    btn.getAttribute("data-delete-name") || "data ini";
            }
            modal.show();
        });
    });
});
