// Riwayat Kunjungan - JavaScript

let deleteId = null;

// Initialize Bootstrap tooltips
document.addEventListener("DOMContentLoaded", function () {
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]'),
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Klik di mana saja pada kotak tanggal membuka pemilih tanggal,
// bukan hanya lewat ikon kalender kecilnya.
document.addEventListener("DOMContentLoaded", function () {
    document
        .querySelectorAll('input[type="date"]')
        .forEach(function (dateInput) {
            dateInput.addEventListener("click", function () {
                try {
                    if (typeof dateInput.showPicker === "function") {
                        dateInput.showPicker();
                    }
                } catch (error) {
                    // Pemilih sudah terbuka atau browser tidak mendukung
                    // showPicker: perilaku bawaan browser tetap berlaku.
                }
            });
        });
});

// Export Excel
function exportExcel() {
    const startDate =
        document.querySelector('input[name="start_date"]')?.value || "";
    const endDate =
        document.querySelector('input[name="end_date"]')?.value || "";

    let url = "/kunjungan/export";
    const params = new URLSearchParams();

    if (startDate) params.append("start_date", startDate);
    if (endDate) params.append("end_date", endDate);

    if (params.toString()) {
        url += "?" + params.toString();
    }

    window.location.href = url;
}

function changePerPage(val) {
    const params = new URLSearchParams(window.location.search);
    params.set("per_page", val);
    window.location.search = params.toString();
}

function resetPeminjamanFilter() {
    // Remove peminjaman filter params and reload
    const params = new URLSearchParams(window.location.search);
    params.delete("start_date");
    params.delete("end_date");
    params.delete("search");
    params.delete("per_page");
    window.location.search = params.toString();
}

// Delete Functions
function openDeleteModal(id, tanggal) {
    deleteId = id;
    document.getElementById("deleteTanggal").textContent = tanggal;
    const modal = new bootstrap.Modal(document.getElementById("deleteModal"));
    modal.show();
}

async function confirmDelete() {
    if (!deleteId) return;

    try {
        const form = document.createElement("form");
        form.method = "POST";
        form.action = `/kunjungan/${deleteId}`;

        const csrfInput = document.createElement("input");
        csrfInput.type = "hidden";
        csrfInput.name = "_token";
        csrfInput.value = document.querySelector(
            'meta[name="csrf-token"]',
        ).content;

        const methodInput = document.createElement("input");
        methodInput.type = "hidden";
        methodInput.name = "_method";
        methodInput.value = "DELETE";

        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);

        // Hide modal before submitting to prevent dark screen
        const modalEl = document.getElementById("deleteModal");
        if (modalEl) {
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();
        }

        // Add loading state to button
        const btnDelete = modalEl?.querySelector('.btn-danger');
        if (btnDelete) {
            btnDelete.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menghapus...';
            btnDelete.disabled = true;
        }

        const row = document.getElementById(`row-${deleteId}`);
        if (row) {
            row.classList.add("flash-delete");
            setTimeout(() => form.submit(), 300);
        } else {
            form.submit();
        }
    } catch (error) {
        console.error("Delete error:", error);
        alert("Terjadi kesalahan saat menghapus data");
    }
}

// Search Table
function searchTable() {
    const searchTerm = document
        .getElementById("searchInput")
        .value.toLowerCase();
    const table = document.getElementById("dataTable");
    const rows = table.querySelectorAll("tbody tr");

    rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? "" : "none";
    });
}

// Print Table
function printTable() {
    window.print();
}
