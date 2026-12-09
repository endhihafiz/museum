// Chart.js lokal via npm — hanya dimuat di halaman Dashboard
// (lewat @vite di @push('scripts') pada view dashboard),
// menggantikan <script> CDN jsDelivr yang lama.
import Chart from "chart.js/auto";

// Script inline dashboard memakai global `Chart` (new Chart(...)).
window.Chart = Chart;
