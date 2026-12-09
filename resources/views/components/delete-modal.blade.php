{{--
    Modal Konfirmasi Hapus Bersama — SATU-SATUNYA modal hapus di aplikasi.

    Dipasang sekali di layouts/app.blade.php. Dibuka oleh public/js/delete-confirm.js
    dari tombol mana pun yang memiliki atribut:
        data-delete-trigger
        data-delete-action="URL tujuan (route destroy)"
        data-delete-name="Label item yang akan dihapus"

    Form di modal ini yang dikirim (POST + @method('DELETE')), jadi setiap
    halaman tidak perlu lagi modal / form hapus sendiri-sendiri.
--}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 bg-danger bg-opacity-10">
                <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus <strong id="deleteItemName"></strong>?</p>
                    <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
