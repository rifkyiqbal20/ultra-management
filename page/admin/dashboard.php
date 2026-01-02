<style>
@keyframes slideDown {
  from {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    max-height: 100px;
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slideUp {
  from {
    max-height: 100px;
    opacity: 1;
    transform: translateY(0);
  }
  to {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
  }
}

.alert-enter {
  animation: slideDown 0.3s ease-out forwards;
}

.alert-exit {
  animation: slideUp 0.3s ease-out forwards;
}
</style>
<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"><!-- Alerts will be inserted here -->
</div><!-- Main Container --><!-- KPI Cards - Baris Atas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8"><!-- Omset Hari Ini -->
  <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between mb-4">
      <div
        class="w-12 h-12 bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
      </div><span id="trendOmset"
        class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-700 flex items-center gap-1">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg> +5% </span>
    </div>
    <p class="text-slate-600 text-sm mb-2">💰 Omset Hari Ini</p>
    <p id="omsetHariIni" class="text-3xl font-bold text-slate-800 mb-1">Rp 0</p>
    <p class="text-xs text-slate-500">vs kemarin: <span id="omsetKemarin">Rp 0</span></p>
  </div><!-- Total Voucher Hari Ini -->
  <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between mb-4">
      <div class="w-12 h-12 bg-gradient-to-br from-sky-500 to-sky-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
        </svg>
      </div>
    </div>
    <p class="text-slate-600 text-sm mb-2">🎫 Total Voucher Hari Ini</p>
    <p id="totalVoucher" class="text-3xl font-bold text-slate-800 mb-1">0</p>
    <p class="text-xs text-slate-500">Indikator keramaian outlet</p>
  </div><!-- Total Kasbon Belum Lunas -->
  <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between mb-4">
      <div
        class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
    </div>
    <p class="text-slate-600 text-sm mb-2">⚠️ Kasbon Belum Lunas</p>
    <p id="totalKasbon" class="text-3xl font-bold text-slate-800 mb-1">Rp 0</p>
    <p class="text-xs text-slate-500">Piutang ke karyawan</p>
  </div><!-- Total Tabungan Karyawan -->
  <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-lg transition-shadow">
    <div class="flex items-center justify-between mb-4">
      <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
        </svg>
      </div>
    </div>
    <p class="text-slate-600 text-sm mb-2">🏦 Total Tabungan</p>
    <p id="totalTabungan" class="text-3xl font-bold text-slate-800 mb-1">Rp 0</p>
    <p class="text-xs text-slate-500">Liabilitas ke karyawan</p>
  </div>
</div><!-- Grafik - Baris Tengah -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8"><!-- Grafik Tren Omset 7 Hari -->
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800">📈 Tren Omset 7 Hari Terakhir</h3>
        <p class="text-xs text-slate-600">Monitoring performa harian</p>
      </div>
    </div>
    <div class="relative" style="height: 300px;">
      <canvas id="omsetChart"></canvas>
    </div>
  </div><!-- Grafik Top Performa Outlet -->
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800">🏆 Top Performa Outlet (Bulan Ini)</h3>
        <p class="text-xs text-slate-600">Ranking berdasarkan omset</p>
      </div>
    </div>
    <div class="relative" style="height: 300px;">
      <canvas id="outletChart"></canvas>
    </div>
  </div>
</div><!-- Monitoring & Tabel - Baris Bawah -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6"><!-- Monitoring Laporan Harian -->
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800">🚨 Monitoring Laporan Harian</h3>
        <p class="text-xs text-slate-600">Status laporan outlet hari ini</p>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b-2 border-slate-200">
            <th class="text-left py-3 px-4 text-sm font-semibold text-slate-800">Outlet</th>
            <th class="text-center py-3 px-4 text-sm font-semibold text-slate-800">Status</th>
          </tr>
        </thead>
        <tbody id="monitoringLaporanTable"><!-- Data will be inserted here -->
        </tbody>
      </table>
    </div>
  </div><!-- Top 5 Kasbon Tertinggi -->
  <div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex items-center gap-3 mb-6">
      <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800">💸 Top 5 Kasbon Tertinggi</h3>
        <p class="text-xs text-slate-600">Monitoring risiko piutang</p>
      </div>
    </div>
    <div id="topKasbonList" class="space-y-4"><!-- Data will be inserted here -->
    </div>
  </div>
</div>
<script>
// ============================================
// INISIALISASI GLOBAL
// ============================================
let omsetChart, outletChart;

function init() {
  console.log("🚀 Memulai Dashboard Admin...");
  fetchDashboardData();
}

// ============================================
// FETCH DATA DARI API
// ============================================
async function fetchDashboardData() {
    try {
        const response = await fetch('api/dashboard/read.php');
        const result = await response.json();

        if(result.status === 'error') {
            console.error(result.message);
            return;
        }

        const data = result.data;

        // Load Semua Komponen
        loadKPICards(data);
        loadCharts(data);
        loadMonitoringLaporan(data.monitoringLaporan);
        loadTopKasbon(data.topKasbon);

        console.log("✅ Dashboard Data Updated");

    } catch (error) {
        console.error("Gagal memuat dashboard:", error);
    }
}

// ============================================
// LOAD KPI CARDS
// ============================================

function loadKPICards(data) {
  // Omset Hari Ini
  document.getElementById("omsetHariIni").textContent = formatCurrency(data.omsetHariIni);
  document.getElementById("omsetKemarin").textContent = formatCurrency(data.omsetKemarin);

  // Hitung Trend (%)
  let percentChange = 0;
  if (data.omsetKemarin > 0) {
      percentChange = ((data.omsetHariIni - data.omsetKemarin) / data.omsetKemarin) * 100;
  } else if (data.omsetHariIni > 0) {
      percentChange = 100; // Naik dari 0
  }
  
  percentChange = percentChange.toFixed(1);
  const trendElement = document.getElementById("trendOmset");

  if (percentChange >= 0) {
    trendElement.className = "text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-700 flex items-center gap-1";
    trendElement.innerHTML = `<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg> +${percentChange}%`;
  } else {
    trendElement.className = "text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-700 flex items-center gap-1";
    trendElement.innerHTML = `<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg> ${percentChange}%`;
  }

  // Cards Lainnya
  document.getElementById("totalVoucher").textContent = data.totalVoucher.toLocaleString("id-ID");
  document.getElementById("totalKasbon").textContent = formatCurrency(data.totalKasbon);
  document.getElementById("totalTabungan").textContent = formatCurrency(data.totalTabungan);
}

// ============================================
// LOAD CHARTS
// ============================================

function loadCharts(data) {
  // 1. Grafik Tren Omset 7 Hari
  const omsetCtx = document.getElementById("omsetChart").getContext("2d");
  const labels = data.trendOmset7Hari.map((d) => {
    const date = new Date(d.tanggal);
    return date.toLocaleDateString("id-ID", { day: "numeric", month: "short" });
  });
  const values = data.trendOmset7Hari.map((d) => d.omset);

  if(omsetChart) omsetChart.destroy(); // Reset jika reload

  omsetChart = new Chart(omsetCtx, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Omset (Rp)",
          data: values,
          borderColor: "#9333ea",
          backgroundColor: "rgba(147, 51, 234, 0.1)",
          borderWidth: 3,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: "#9333ea",
          pointBorderColor: "#fff",
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function (context) {
              return "Omset: " + formatCurrency(context.parsed.y);
            },
          },
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (value) {
              return value / 1000000 + "Jt"; // Singkat axis Y
            },
          },
        },
      },
    },
  });

  // 2. Grafik Top Performa Outlet
  const outletCtx = document.getElementById("outletChart").getContext("2d");
  const outletLabels = data.topOutlet.map((o) => o.nama);
  const outletValues = data.topOutlet.map((o) => o.omset);

  if(outletChart) outletChart.destroy();

  outletChart = new Chart(outletCtx, {
    type: "bar",
    data: {
      labels: outletLabels,
      datasets: [
        {
          label: "Omset (Rp)",
          data: outletValues,
          backgroundColor: [
            "rgba(147, 51, 234, 0.8)",
            "rgba(14, 165, 233, 0.8)",
            "rgba(249, 115, 22, 0.8)",
            "rgba(34, 197, 94, 0.8)",
            "rgba(234, 179, 8, 0.8)",
          ],
          borderColor: ["#9333ea", "#0ea5e9", "#f97316", "#22c55e", "#eab308"],
          borderWidth: 1,
          borderRadius: 4,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function (context) {
              return "Omset: " + formatCurrency(context.parsed.y);
            },
          },
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (value) {
              return value / 1000000 + "Jt";
            },
          },
        },
      },
    },
  });
}

// ============================================
// LOAD MONITORING LAPORAN
// ============================================

function loadMonitoringLaporan(listLaporan) {
  const tbody = document.getElementById("monitoringLaporanTable");

  if(listLaporan.length === 0) {
      tbody.innerHTML = `<tr><td colspan="2" class="text-center py-4 text-slate-400">Tidak ada data outlet</td></tr>`;
      return;
  }

  tbody.innerHTML = listLaporan.map((laporan) => {
      const statusClass =
        laporan.status === "Sudah Lapor"
          ? "bg-green-100 text-green-700"
          : "bg-red-100 text-red-700 animate-pulse"; // Tambah efek kedip untuk yang belum lapor

      return `
          <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
            <td class="py-3 px-4 text-sm text-slate-800 font-medium">${laporan.nama_outlet}</td>
            <td class="py-3 px-4 text-center">
              <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${statusClass}">
                ${laporan.status}
              </span>
            </td>
          </tr>
        `;
    }).join("");
}

// ============================================
// LOAD TOP KASBON
// ============================================

function loadTopKasbon(listKasbon) {
  const container = document.getElementById("topKasbonList");

  if(listKasbon.length === 0) {
      container.innerHTML = `<p class="text-center text-slate-400 italic py-4">Tidak ada data kasbon</p>`;
      return;
  }

  container.innerHTML = listKasbon.map((kasbon, index) => {
      const rankColors = [
        "bg-yellow-500", // Emas (1)
        "bg-slate-400",  // Perak (2)
        "bg-orange-600", // Perunggu (3)
        "bg-slate-300",
        "bg-slate-300",
      ];

      return `
          <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors border border-slate-100">
            <div class="w-10 h-10 ${rankColors[index] || 'bg-slate-200'} rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
              <span class="text-white font-bold text-lg">${index + 1}</span>
            </div>
            <div class="flex-1">
              <p class="font-semibold text-slate-800">${kasbon.nama}</p>
              <p class="text-sm text-red-500 font-medium">${formatCurrency(kasbon.nominal)}</p>
            </div>
          </div>
        `;
    }).join("");
}

// ============================================
// UTILITIES
// ============================================

function formatCurrency(value) {
  return "Rp " + parseFloat(value).toLocaleString("id-ID");
}

// ============================================
// START APPLICATION
// ============================================

document.addEventListener("DOMContentLoaded", init);
</script>