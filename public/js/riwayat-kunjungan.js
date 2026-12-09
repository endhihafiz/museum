// Riwayat Kunjungan - JavaScript

// Initialize Bootstrap tooltips
document.addEventListener("DOMContentLoaded", function () {
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]'),
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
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
