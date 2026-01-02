<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<main class="w-full min-h-screen bg-[#F8FAFC] pb-20 font-sans">
    
    <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 -z-10 rounded-b-[3rem] shadow-lg"></div>

    <div class="max-w-md mx-auto px-6 pt-5">
        <div onclick="openModalTabungan()" class="bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-100 p-8 mb-8 relative overflow-hidden border border-slate-100 cursor-pointer hover:scale-[1.02] transition-transform active:scale-95">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full -mr-16 -mt-16 opacity-50"></div>
            <div class="relative z-10">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-3">Saldo Tabungan Wajib</p>
                <h2 id="totalTabungan" class="text-4xl font-black text-slate-900 tracking-tighter mb-6">Rp 0</h2>
                
                <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-50">
                    <div>
                        <p class="text-slate-400 text-[9px] font-bold uppercase mb-1">Total Dokumen</p>
                        <p id="totalSlip" class="text-lg font-black text-indigo-600 leading-none">0</p>
                    </div>
                    <div class="text-right">
                        <p class="text-slate-400 text-[9px] font-bold uppercase mb-1">Gaji Terakhir</p>
                        <p id="lastGaji" class="text-lg font-black text-slate-800 leading-none">Rp 0</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between mb-6 px-2">
            <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest">Riwayat Slip</h3>
            <div class="relative">
                <input type="month" id="filterBulan" onchange="filterSlipGaji()" class="bg-white text-[10px] font-bold border-none rounded-xl px-4 py-2 shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all text-slate-600 cursor-pointer">
            </div>
        </div>

        <div id="slipGajiGrid" class="space-y-4">
            </div>

        <div id="emptyState" class="hidden py-16 text-center bg-white rounded-[2.5rem] border-2 border-dashed border-slate-200 shadow-sm">
            <p class="text-slate-400 font-bold text-sm tracking-tight">Data tidak ditemukan.</p>
        </div>
    </div>
</main>

<div id="modalPreview" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-[60] hidden backdrop-blur-sm print:hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl mx-4 flex flex-col max-h-[95vh] overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-700 text-lg flex items-center gap-2">Preview Slip Gaji</h3>
            <button onclick="document.getElementById('modalPreview').classList.add('hidden')" class="text-slate-400 hover:text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
        </div>
        <div class="flex-1 overflow-y-auto p-8 bg-slate-100 flex justify-center">
          <div id="printableArea" class="bg-white p-10 shadow-lg w-full max-w-4xl border border-slate-200 text-slate-800 h-fit">
              <div class="flex justify-between items-start border-b-2 border-slate-800 pb-6 mb-6">
                  <div><h1 class="text-3xl font-bold tracking-widest text-slate-900">ULTRA GROUP</h1><p class="text-xs uppercase tracking-wide font-bold text-slate-500 mt-1">Slip Gaji Karyawan</p></div>
                  <div class="text-right"><div class="text-sm font-bold text-slate-800" id="prev_periode"></div><div class="text-xs text-slate-500" id="prev_id_slip"></div></div>
              </div>
              <div class="bg-slate-50 rounded-lg p-4 mb-8 border border-slate-200">
                  <div class="grid grid-cols-2 gap-x-12 gap-y-2 text-sm">
                      <div class="flex justify-between"><span class="text-slate-500">Nama</span><span class="font-bold uppercase text-slate-800" id="prev_nama">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">ID</span><span class="font-mono font-medium text-slate-800" id="prev_nik">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">Jabatan</span><span class="font-medium text-slate-800" id="prev_jabatan">-</span></div>
                      <div class="flex justify-between"><span class="text-slate-500">Kehadiran</span><span class="font-bold text-slate-800"><span id="prev_hadir">0</span> Hari</span></div>
                  </div>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                  <div>
                      <h4 class="font-bold text-xs uppercase text-slate-500 border-b-2 border-slate-300 pb-2 mb-3">Rincian Kehadiran & Voucher</h4>
                      <table class="w-full text-xs border-collapse">
                          <thead class="bg-slate-100 text-slate-600"><tr><th class="py-2 px-2 text-left">Tgl</th><th class="py-2 px-2 text-center">Vcr</th><th class="py-2 px-2 text-left">Ket</th><th class="py-2 px-2 text-right">Tabungan</th></tr></thead>
                          <tbody id="prev_table_harian" class="divide-y divide-slate-100 text-slate-700"></tbody>
                      </table>
                  </div>
                  <div class="flex flex-col gap-6">
                      <div><h4 class="font-bold text-xs uppercase text-emerald-700 border-b-2 border-emerald-200 pb-2 mb-3">Rincian Potongan Wajib</h4><div id="prev_container_potongan_wajib" class="space-y-2 text-xs"></div></div>
                      <div><h4 class="font-bold text-xs uppercase text-red-700 border-b-2 border-red-200 pb-2 mb-3">Rincian Lainnya (Kasbon)</h4><div id="prev_container_kasbon_lainnya" class="space-y-2 text-xs"></div></div>
                  </div>
              </div>
              <div class="border-t-2 border-slate-800 pt-4 mb-12">
                  <div class="flex justify-between items-center mb-2"><span class="text-sm font-medium text-slate-600">Total Pendapatan</span><span class="text-sm font-bold text-slate-800" id="prev_gaji_kotor">Rp 0</span></div>
                  <div class="flex justify-between items-center mb-4"><span class="text-sm font-medium text-slate-600">Total Potongan</span><span class="text-sm font-bold text-red-600" id="prev_potongan">- Rp 0</span></div>
                  <div class="flex justify-between items-center bg-emerald-50 p-4 rounded-lg border border-emerald-100"><span class="text-lg font-bold text-emerald-900 uppercase">Gaji Bersih</span><span class="text-2xl font-bold text-emerald-700" id="prev_gaji_bersih">Rp 0</span></div>
              </div>
              <div class="grid grid-cols-2 gap-12 text-center text-xs text-slate-500">
                  <div><p class="mb-20">Penerima,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-2" id="prev_ttd_nama">( ... )</p></div>
                  <div><p class="mb-20">Admin,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-2" id="prev_ttd_admin">( ... )</p></div>
              </div>
              <div class="mt-8 text-center text-[10px] text-slate-300 italic">Generated System: <span id="prev_timestamp"></span></div>
          </div>
        </div>
        <div class="px-6 py-4 border-t border-slate-200 bg-white flex justify-end gap-3">
            <button onclick="document.getElementById('modalPreview').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold text-sm">Tutup</button>
            <button onclick="downloadPDF()" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold text-sm flex items-center gap-2">Download PDF</button>
        </div>
    </div>
</div>

<div id="modalTabungan" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[70] hidden flex items-end sm:items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-t-[2.5rem] sm:rounded-[2.5rem] max-h-[85vh] flex flex-col overflow-hidden">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center">
            <div>
                <h3 class="font-black text-slate-800 uppercase tracking-tight">Mutasi Tabungan</h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase">Riwayat Masuk & Keluar</p>
            </div>
            <button onclick="closeModalTabungan()" class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center text-slate-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div class="flex-1 overflow-y-auto p-6 space-y-4" id="containerMutasi">
            </div>

        <div class="p-6 bg-slate-50 border-t border-slate-100">
            <button onclick="closeModalTabungan()" class="w-full py-4 bg-slate-800 text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-lg">Tutup</button>
        </div>
    </div>
</div>

<style>
    @keyframes slide-up { from { transform: translateY(100%); } to { transform: translateY(0); } }
    .animate-slide-up { animation: slide-up 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    input[type="month"]::-webkit-calendar-picker-indicator { opacity: 0.5; cursor: pointer; }
</style>

<script>
// ============================================
// VARIABEL GLOBAL
// ============================================
let allSlipGaji = [];
let dataPenarikan = [];
let dataHarianBerjalan = [];
let mutasiLimit = 5; // Batas awal data yang ditampilkan di modal
// --- VARIABEL PAGINATION ---
let currentPage = 1;
const itemsPerPage = 10;

// ============================================
// INISIALISASI
// ============================================
function init() {
    console.log("🚀 Dashboard Staff Ready (Custom Version)... ");
    fetchDashboardData();
}

// ============================================
// FETCH DATA DARI API
// ============================================
async function fetchDashboardData() {
    try {
        const res = await fetch('api/staff/dashboard_data.php');
        const json = await res.json();
        
        if(json.status === 'success') {
            allSlipGaji = json.slip_gaji || [];
            dataPenarikan = json.penarikan || [];
            dataHarianBerjalan = json.harian_berjalan || [];
            // Update Statistik & Header (Hanya elemen yang ada di HTML kamu)
            updateStats(json.statistik, allSlipGaji);
            renderList(allSlipGaji);
        } else {
            console.error("API Error:", json.message);
        }
    } catch (e) { 
        console.error("Connection Error:", e); 
    }
}

// ============================================
// UPDATE UI (Disesuaikan dengan HTML Revisi Kamu)
// ============================================
function updateStats(s, list) {
    // Mengisi Card Utama hasil revisi kamu
    setText("totalSlip", s.total_slip);
    setText("totalTabungan", formatCurrency(s.saldo_tabungan || 0));
    
    if(list.length > 0) {
        setText("lastGaji", formatCurrency(list[0].gaji_bersih));
    }
}

function renderList(data) {
    const grid = document.getElementById("slipGajiGrid");
    const empty = document.getElementById("emptyState");
    const paginationCont = document.getElementById("paginationContainer");
    
    grid.innerHTML = "";

    if(!data || data.length === 0) {
        grid.classList.add("hidden");
        empty.classList.remove("hidden");
        if(paginationCont) paginationCont.classList.add("hidden");
        return;
    }
    
    grid.classList.remove("hidden");
    empty.classList.add("hidden");

    // --- LOGIKA POTONG DATA (PAGINATION) ---
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const paginatedData = data.slice(startIndex, endIndex);

    grid.innerHTML = paginatedData.map(s => `
        <div onclick="showDetail('${s.id_slip}')" class="bg-white p-4 rounded-2xl border border-slate-100 flex items-center justify-between cursor-pointer hover:border-indigo-300 transition-all group shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <div>
                    <h4 class="font-black text-slate-800 text-sm uppercase tracking-tight">${s.periode}</h4>
                    <p class="text-[10px] text-slate-400 font-bold tracking-tight">${s.tanggal_bayar}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-black text-slate-800 text-sm">${formatCurrency(s.gaji_bersih)}</p>
                <p class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">Selesai</p>
            </div>
        </div>
    `).join("");

    renderPaginationControls(data.length);
}

function renderPaginationControls(totalItems) {
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    let paginationCont = document.getElementById("paginationContainer");

    // Buat container jika belum ada di HTML
    if (!paginationCont) {
        paginationCont = document.createElement("div");
        paginationCont.id = "paginationContainer";
        paginationCont.className = "flex items-center justify-center gap-2 mt-8 pb-10";
        document.getElementById("slipGajiGrid").after(paginationCont);
    }

    // if (totalPages <= 1) {
    //     paginationCont.classList.add("hidden");
    //     return;
    // }

    paginationCont.classList.remove("hidden");
    
    let buttons = "";
    // Tombol Prev
    buttons += `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''} class="p-2 rounded-xl bg-white border border-slate-200 text-slate-400 disabled:opacity-30"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>`;

    // Nomor Halaman (Simple version)
    buttons += `<span class="text-xs font-black text-slate-600 px-4 uppercase tracking-widest">Page ${currentPage} / ${totalPages}</span>`;

    // Tombol Next
    buttons += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''} class="p-2 rounded-xl bg-white border border-slate-200 text-slate-400 disabled:opacity-30"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>`;

    paginationCont.innerHTML = buttons;
}

function changePage(page) {
    currentPage = page;
    renderList(allSlipGaji);
    window.scrollTo({ top: 0, behavior: 'smooth' }); // Scroll ke atas setelah pindah halaman
}

function filterSlipGaji() {
    currentPage = 1; // RESET KE HALAMAN 1 SAAT FILTER
    const filterValue = document.getElementById("filterBulan").value;
    if (!filterValue) {
        renderList(allSlipGaji);
        return;
    }
    const [tahun, bulan] = filterValue.split("-").map(Number);
    const filtered = allSlipGaji.filter(s => parseInt(s.periode_tahun) === tahun && parseInt(s.periode_bulan) === bulan);
    renderList(filtered);
}

// ============================================
// DETAIL MODAL & PDF
// ============================================
// Variable global untuk menyimpan ID yang sedang dibuka (untuk download PDF)
let currentPreviewId = null;

function showDetail(id) {
    currentPreviewId = id; 

    // Mencocokkan variabel data dengan yang ada di dashboard staf
    const slip = allSlipGaji.find(s => s.id_slip === id);
    if(!slip) return;
    
    // Parsing JSON dengan aman
    let k = {}; try { k = (typeof slip.json_detail_potongan === 'string') ? JSON.parse(slip.json_detail_potongan) : slip.json_detail_potongan; } catch(e){}
    let h = []; try { h = (typeof slip.json_detail_harian === 'string') ? JSON.parse(slip.json_detail_harian) : slip.json_detail_harian; } catch(e){}

    // --- 1. RENDER TABEL HARIAN & HITUNG TOTAL ---
    let htmlHarian = '';
    let sumVoucherQty = 0;
    let sumTabungan = 0;

    if(h && h.length) {
        htmlHarian = h.map(d => {
            sumVoucherQty += parseInt(d.jml_voucher || 0);
            sumTabungan += parseFloat(d.wajib || 0); // Di database staf menggunakan key 'tabungan'

            return `
            <tr class="border-b border-slate-200 text-[9px] hover:bg-slate-50">
                <td class="py-0.5 px-2 font-mono text-slate-500">${moment(d.tanggal).format('DD/MM')}</td>
                <td class="py-0.5 px-2 text-center font-bold text-slate-700">${d.jml_voucher}</td>
                <td class="py-0.5 px-2 text-slate-500 italic truncate max-w-[100px]">${d.keterangan||'-'}</td>
                <td class="py-0.5 px-2 text-right text-slate-600">${d.wajib > 0 ? formatNumber(d.wajib) : '-'}</td>
            </tr>`;
        }).join("");

        htmlHarian += `
            <tr class="bg-slate-200 font-bold text-[9px] border-t-2 border-slate-400">
                <td class="py-1 px-2 text-left uppercase">Total</td>
                <td class="py-1 px-2 text-center text-slate-800">${formatNumber(sumVoucherQty)}</td>
                <td class="py-1 px-2 text-left text-slate-800">${h.filter(x => x.status_absen === 'Hadir' || x.jml_voucher > 0).length} Hari Hadir</td>
                <td class="py-1 px-2 text-right text-slate-800">${formatCurrency(sumTabungan)}</td>
            </tr>`;
    } else { 
        htmlHarian = `<tr><td colspan="4" class="text-center italic py-4">Data tidak tersedia</td></tr>`; 
    }

    // --- 2. RENDER RINCIAN POTONGAN ---
    const renderRow = (l, v, c='text-slate-800') => `<div class="flex justify-between border-b border-slate-100 pb-1"><span class="text-slate-600">${l}</span><span class="font-medium ${c}">${formatCurrency(v)}</span></div>`;
    
    let htmlWajib = '';
    htmlWajib += renderRow("Adm", k.potongan_adm || 0);
    htmlWajib += renderRow("Salon", k.potongan_salon || 0);
    htmlWajib += renderRow("Simpanan Wajib", k.potongan_wajib || 0);
    if(k.potongan_charge > 0) htmlWajib += renderRow("Charge Absensi", k.potongan_charge, 'text-red-600 font-bold');

    let htmlKasbon = '';
    const kasbons = k.rincian_kasbon || [];
    if(kasbons.length) {
        kasbons.forEach(kb => {
            htmlKasbon += `<div class="flex justify-between border-b border-slate-100 pb-1"><span class="text-slate-600">${kb.kategori} (${moment(kb.tanggal_kasbon).format('DD/MM')})</span><span class="font-medium text-slate-800">${formatCurrency(kb.nominal)}</span></div>`;
        });
    } else { htmlKasbon = '<span class="italic text-slate-400 text-[10px]">Tidak ada kasbon</span>'; }

    // --- 3. INFO SALDO TABUNGAN (DATA DARI JSON POTONGAN) ---
    const sAwal = k.info_saldo_awal || 0;
    const sMasuk = k.info_masuk_bulan_ini || 0;
    const sKeluar = (k.info_keluar_bulan_ini || 0) + (k.pencairan_resign || 0);
    const sAkhir = k.info_saldo_akhir || 0;

    // --- 4. KONSTRUKSI HTML FINAL (DOUBLE PAGE) ---
    const content = `
    <div class="page-1 pb-4">
        <div class="flex justify-between items-start border-b-2 border-slate-800 pb-4 mb-4">
            <div><h1 class="text-2xl font-bold tracking-widest text-slate-900 leading-none">ULTRA GROUP</h1><p class="text-[10px] uppercase tracking-wide font-bold text-slate-500 mt-1">Slip Gaji Karyawan</p></div>
            <div class="text-right"><div class="text-sm font-bold text-slate-800">${(slip.periode || "").toUpperCase()}</div><div class="text-[10px] text-slate-500">ID: ${slip.id_slip}</div></div>
        </div>

        <div class="bg-slate-50 rounded p-3 mb-4 border border-slate-200">
            <div class="grid grid-cols-2 gap-x-8 gap-y-1 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Nama</span><span class="font-bold uppercase text-slate-800">${slip.nama_karyawan}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">ID</span><span class="font-mono font-medium text-slate-800">${slip.id_karyawan}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Jabatan</span><span class="font-medium text-slate-800 text-right uppercase text-[10px]">${document.getElementById("user_jabatan")?.textContent || '-'}</span></div>
            </div>
        </div>

        <div>
            <h4 class="font-bold text-[10px] uppercase text-slate-500 border-b border-slate-300 pb-1 mb-2">Rincian Kehadiran</h4>
            <table class="w-full border-collapse">
                <thead class="bg-slate-100 text-slate-600 text-[9px]">
                    <tr>
                        <th class="py-1 px-2 text-left w-1/6">Tgl</th>
                        <th class="py-1 px-2 text-center w-1/6">Vcr</th>
                        <th class="py-1 px-2 text-left w-2/6">Ket</th>
                        <th class="py-1 px-2 text-right w-2/6">Tabungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    ${htmlHarian}
                </tbody>
            </table>
        </div>
    </div>

    <div class="html2pdf__page-break"></div>

    <div class="page-2 pt-2 pb-20 min-h-[600px] flex flex-col justify-between">
        <h4 class="font-bold text-xs uppercase text-slate-800 border-b-2 border-slate-800 pb-2 mb-6 tracking-widest">Rincian Keuangan</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
            <div><h4 class="font-bold text-[10px] uppercase text-emerald-700 border-b border-emerald-200 pb-1 mb-2">Potongan Wajib</h4><div class="space-y-1 text-[10px]">${htmlWajib}</div></div>
            <div><h4 class="font-bold text-[10px] uppercase text-red-700 border-b border-red-200 pb-1 mb-2">Kasbon Lainnya</h4><div class="space-y-1 text-[10px]">${htmlKasbon}</div></div>
        </div>

        <div class="border-t-2 border-slate-800 pt-4 mb-6">
            <div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Total Pendapatan</span><span class="text-xs font-bold text-slate-800">${formatCurrency(slip.total_pendapatan_kotor)}</span></div>
            <div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Total Potongan</span><span class="text-xs font-bold text-red-600">- ${formatCurrency(slip.total_potongan)}</span></div>
            ${k.kembalian_sukarela > 0 ? `<div class="flex justify-between items-center mb-1"><span class="text-xs font-medium text-slate-600">Kembalian Sukarela</span><span class="text-xs font-bold text-emerald-600">+ ${formatCurrency(k.kembalian_sukarela)}</span></div>` : ''}
            ${k.pencairan_resign > 0 ? `<div class="flex justify-between items-center mb-1 border-t border-dashed border-slate-300 pt-1"><span class="text-xs font-bold text-emerald-800 uppercase">Pencairan Tabungan</span><span class="text-xs font-bold text-emerald-800">+ ${formatCurrency(k.pencairan_resign)}</span></div>` : ''}
            
            <div class="flex justify-between items-center bg-emerald-50 p-3 rounded border border-emerald-100 mt-3 shadow-inner">
                <span class="text-sm font-bold text-emerald-900 uppercase">Gaji Bersih</span>
                <span class="text-xl font-black text-emerald-700">${formatCurrency(slip.gaji_bersih)}</span>
            </div>
        </div>

        <div class="mt-4 border border-slate-300 rounded bg-slate-50 p-3 mb-8">
            <h4 class="font-bold text-slate-700 border-b border-slate-300 pb-1 mb-3 text-[10px] uppercase tracking-wider">Info Saldo Tabungan Wajib</h4>
            <div class="grid grid-cols-4 gap-2 text-center text-[10px]">
                <div><div class="text-slate-500 mb-1">Awal</div><div class="font-bold text-slate-700">${formatCurrency(sAwal)}</div></div>
                <div><div class="text-slate-500 mb-1">Masuk</div><div class="font-bold text-emerald-600">+${formatCurrency(sMasuk)}</div></div>
                <div><div class="text-slate-500 mb-1">Keluar</div><div class="font-bold text-red-600">-${formatCurrency(sKeluar)}</div></div>
                <div><div class="text-slate-500 mb-1">Akhir</div><div class="font-black text-slate-900 border-t border-slate-300 pt-1 mt-1">${formatCurrency(sAkhir)}</div></div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-12 text-center text-[10px] text-slate-500 mt-auto">
            <div><p class="mb-14 italic uppercase text-[8px]">Penerima,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-1">${slip.nama_karyawan}</p></div>
            <div><p class="mb-14 italic uppercase text-[8px]">Finance Admin,</p><p class="font-bold text-slate-800 border-t border-slate-300 inline-block px-10 pt-1">ULTRA GROUP</p></div>
        </div>
        <div class="mt-4 text-center text-[8px] text-slate-300 italic">Gen: ${moment().format('DD/MM/YYYY HH:mm:ss')}</div>
    </div>
    `;

    document.getElementById("printableArea").innerHTML = content;
    document.getElementById("modalPreview").classList.remove("hidden");
}

function closeModal() { 
    document.getElementById("modalPreview").classList.add("hidden"); 
    document.body.style.overflow = "auto";
}

function downloadPDF() {
    // 1. Pastikan ID tersedia dari variabel global yang diset saat showDetail
    if (!currentPreviewId) {
        alert("Error: ID slip tidak ditemukan");
        return;
    }
    // 2. Cari data di allSlipGaji (Variabel data milik dashboard staf)
    const slip = allSlipGaji.find(s => s.id_slip === currentPreviewId);
    if (!slip) {
        alert("Data slip tidak ditemukan");
        return;
    }
    // 3. Eksekusi Print area yang ada di modal
    const element = document.getElementById('printableArea');
    const opt = { 
        margin: [5, 10, 10, 10], 
        filename: `Slip_${slip.id_slip}_${slip.nama_karyawan || 'Staff'}.pdf`,
        image: { type: 'jpeg', quality: 0.98 }, 
        html2canvas: { scale: 2, useCORS: true }, 
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
        pagebreak: { mode: ['css', 'legacy'] }
    };
    // Tampilkan loading sederhana (opsional)
    console.log("Generating PDF for: " + slip.id_slip);
    html2pdf().set(opt).from(element).save();
}

function openModalTabungan() {
    mutasiLimit = 5; // Reset batas setiap kali modal dibuka
    document.getElementById("modalTabungan").classList.remove("hidden");
    document.body.style.overflow = "hidden";
    renderMutasiTabungan();
}

function closeModalTabungan() {
    document.getElementById("modalTabungan").classList.add("hidden");
    document.body.style.overflow = "auto";
}

function renderMutasiTabungan() {
    const container = document.getElementById("containerMutasi");
    let allMutasi = [];

    // --- A. Kumpulkan Semua Data (Sama seperti sebelumnya) ---
    allSlipGaji.forEach(slip => {
        const harian = slip.json_detail_harian || [];
        harian.forEach(h => {
            const nilai = parseFloat(h.wajib || 0); 
            if(nilai > 0) {
                allMutasi.push({
                    tanggal: h.tanggal,
                    keterangan: `Simpanan Wajib (${slip.periode})`,
                    nominal: nilai,
                    jenis: 'masuk'
                });
            }
        });
    });

    dataHarianBerjalan.forEach(h => {
        allMutasi.push({
            tanggal: h.tanggal,
            keterangan: h.keterangan,
            nominal: parseFloat(h.nominal),
            jenis: 'masuk'
        });
    });

    dataPenarikan.forEach(p => {
        allMutasi.push({
            tanggal: p.tanggal,
            keterangan: p.keterangan || 'Penarikan Tabungan',
            nominal: parseFloat(p.nominal),
            jenis: 'keluar'
        });
    });

    // Urutkan tanggal terbaru
    allMutasi.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal));

    if(allMutasi.length === 0) {
        container.innerHTML = '<div class="text-center py-20 text-slate-400 font-bold uppercase text-[10px]">Belum ada mutasi</div>';
        return;
    }

    // --- B. LOGIKA PEMBATASAN (SLICING) ---
    const displayedMutasi = allMutasi.slice(0, mutasiLimit); // Ambil hanya sesuai limit
    
    let html = displayedMutasi.map(m => `
        <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-50 bg-white shadow-sm mb-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl ${m.jenis === 'masuk' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600'} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${m.jenis === 'masuk' ? 'M12 4v16m8-8H4' : 'M20 12H4'}"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-800 uppercase leading-tight">${m.keterangan}</p>
                    <p class="text-[9px] text-slate-400 font-bold">${moment(m.tanggal).format('DD MMM YYYY')}</p>
                </div>
            </div>
            <p class="text-xs font-black ${m.jenis === 'masuk' ? 'text-emerald-600' : 'text-rose-600'}">
                ${m.jenis === 'masuk' ? '+' : '-'} ${formatNumber(m.nominal)}
            </p>
        </div>
    `).join("");

    // --- C. TAMBAHKAN TOMBOL LOAD MORE JIKA MASIH ADA DATA ---
    if (allMutasi.length > mutasiLimit) {
        html += `
            <button onclick="loadMoreMutasi()" class="w-full py-3 mt-2 mb-6 border-2 border-dashed border-slate-200 rounded-2xl text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-slate-50 transition-all">
                Tampilkan Lebih Banyak (${allMutasi.length - mutasiLimit} sisa)
            </button>
        `;
    }

    container.innerHTML = html;
}

// Fungsi untuk menambah limit data
function loadMoreMutasi() {
    mutasiLimit += 5;
    renderMutasiTabungan();
}

// UTILITIES
function formatNumber(n) { return parseFloat(n).toLocaleString('id-ID'); }
function formatCurrency(n) { return "Rp " + formatNumber(n); }
function setText(id, val) { 
    const el = document.getElementById(id);
    if(el) el.textContent = val; 
}

// JALANKAN SAAT LOAD
document.addEventListener("DOMContentLoaded", init);
</script>