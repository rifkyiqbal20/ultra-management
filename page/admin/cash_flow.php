<style>
/* STYLE STANDAR (KONSISTEN) */
@keyframes slideDown { from { max-height: 0; opacity: 0; transform: translateY(-10px); } to { max-height: 100px; opacity: 1; transform: translateY(0); } }
@keyframes slideUp { from { max-height: 100px; opacity: 1; transform: translateY(0); } to { max-height: 0; opacity: 0; transform: translateY(-10px); } }
.alert-enter { animation: slideDown 0.3s ease-out forwards; }
.alert-exit { animation: slideUp 0.3s ease-out forwards; }
.select2-container { width: 100% !important; }
.select2-container--default .select2-selection--single { height: 42px; border: 1px solid #cbd5e1; border-radius: 0.5rem; padding: 0.5rem 1rem; display: flex; align-items: center; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 26px; padding-left: 0; color: #1e293b; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 40px; right: 10px; }
.modal-scroll::-webkit-scrollbar { width: 8px; height: 8px; }
.modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
.modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
</style>

<div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"></div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-600">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2 font-semibold">Total Net Cashflow</p>
        <p id="grandTotalCashflow" class="text-2xl font-bold text-slate-800">Rp 0</p>
        <p class="text-[10px] text-slate-400 mt-1">Gabungan Outlet + Mgmt</p>
      </div>
      <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-emerald-500">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2 font-semibold">Pendapatan Outlet</p>
        <p id="totalPendapatanOutlet" class="text-2xl font-bold text-slate-800">Rp 0</p>
        <p class="text-[10px] text-slate-400 mt-1">Dari operasional voucher</p>
      </div>
      <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2 font-semibold">Pemasukan Lain</p>
        <p id="grandInMgmt" class="text-2xl font-bold text-slate-800">Rp 0</p>
        <p class="text-[10px] text-slate-400 mt-1">Investasi / Dana Masuk</p>
      </div>
      <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-500">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-slate-600 text-sm mb-2 font-semibold">Pengeluaran Lain</p>
        <p id="grandOutMgmt" class="text-2xl font-bold text-slate-800">Rp 0</p>
        <p class="text-[10px] text-slate-400 mt-1">Ops Pusat / Prive</p>
      </div>
      <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
      </div>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
  <h2 class="text-xl font-bold text-slate-800 mb-4">Filter Data</h2>
  <div class="flex flex-col lg:flex-row gap-4 items-end">
    <div class="flex-1 w-full">
        <label class="block mb-2 font-medium text-slate-800 text-sm">Filter Outlet</label> 
        <select id="filterOutlet" class="w-full px-4 py-2 border border-slate-300 rounded-lg"><option value="">Semua Outlet</option></select>
    </div>
    <div class="flex-1 w-full">
        <label class="block mb-2 font-medium text-slate-800 text-sm">Periode (Bulan)</label>
        <input type="month" id="filterBulan" class="w-full px-4 py-2 border border-slate-300 rounded-lg bg-white h-[42px]">
    </div>
    <div class="flex gap-2">
        <button id="btnFilter" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">Terapkan</button>
        <button id="btnReset" class="px-6 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-medium transition-colors">Reset</button>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <div class="mb-4 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Pendapatan Bersih Outlet</h2>
            <p class="text-sm text-slate-500">Hasil operasional dari penjualan voucher</p>
        </div>
    </div>
    
    <div id="cardsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    <div id="emptyStateOutlet" class="hidden text-center py-12 text-slate-500">Belum ada data pendapatan outlet</div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6">
        <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Buku Kas Management</h2>
                <p class="text-sm text-slate-500">Pencatatan Pemasukan & Pengeluaran</p>
            </div>
            
            <div class="flex flex-wrap gap-2">
                <button onclick="openModalTrx()" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-medium flex items-center gap-2 shadow-sm transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> 
                    Catat Transaksi
                </button>
                <button onclick="exportProfitLoss()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition-all flex items-center gap-2 shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> 
                    Laporan Laba Rugi
                </button>
            </div>
        </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-xs border-b-2 border-slate-200">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-center">Jenis</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableTrxBody" class="divide-y divide-slate-100"></tbody>
        </table>
        <div id="emptyStateTrx" class="hidden text-center py-8 text-slate-500 italic">Belum ada transaksi management</div>
        <div class="px-4 py-4 flex items-center justify-between border-t border-slate-100 bg-slate-50/50">
            <div class="text-xs text-slate-500 font-medium">
                Menampilkan <span id="startRange">0</span> - <span id="endRange">0</span> dari <span id="totalData">0</span> transaksi
            </div>
            <div class="flex gap-2" id="paginationControls">
            </div>
        </div>
    </div>
</div>

<div id="modalTrx" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden backdrop-blur-sm">
  <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden">
    <div class="bg-slate-800 px-6 py-4 flex justify-between items-center">
        <h3 class="text-lg font-bold text-white">Catat Transaksi</h3>
        <button onclick="closeModalTrx()" class="text-slate-400 hover:text-white transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
    </div>
    
    <form id="formTrx" class="p-6 space-y-4 bg-slate-50">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal</label>
                    <input type="date" id="trx_tanggal" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jenis</label>
                    <select id="trx_jenis" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-orange-500">
                        <option value="Pemasukan">Pemasukan (+)</option>
                        <option value="Pengeluaran">Pengeluaran (-)</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Kategori</label>
                    <select id="trx_kategori" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="Investasi">Investasi / Modal</option>
                        <option value="Prive">Prive / Dividen</option>
                        <option value="Operasional Pusat">Operasional Pusat</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Aset">Pembelian Aset</option>
                        <option value="Kasbon Karyawan">Kasbon Karyawan</option>
                        <option value="Refund Adm">Refund Adm</option>
                        <option value="Refund Salon">Refund Salon</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Outlet (Opsional)</label>
                    <select id="trx_outlet" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nominal</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-slate-500 font-bold">Rp</span>
                    <input type="text" id="trx_nominal" class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg font-mono font-bold text-slate-800" placeholder="0" required onkeyup="formatRupiah(this)">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan</label>
                <textarea id="trx_keterangan" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" placeholder="Detail transaksi..."></textarea>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" onclick="closeModalTrx()" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg font-semibold text-sm transition-colors">Batal</button>
            <button type="submit" class="px-6 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold text-sm transition-colors shadow-md">Simpan Transaksi</button>
        </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.min.js"></script>
<script>
// ============================================
// LOGIC SCRIPT (SAME FUNCTIONALITY)
// ============================================
let outletData = [], trxData = [], masterOutlet = [];
let startDate = moment().startOf('month').format('YYYY-MM-DD');
let endDate = moment().endOf('month').format('YYYY-MM-DD');
let currentPage = 1; // Variabel baru
const rowsPerPage = 10; // Jumlah data per halaman

function init() {
    console.log("🚀 Cashflow App Started...");
    document.getElementById("filterBulan").value = moment().format('YYYY-MM');
    document.getElementById("trx_tanggal").value = moment().format('YYYY-MM-DD');

    fetchMasterOutlet();
    loadAllData();

    document.getElementById("btnFilter").addEventListener("click", applyFilter);
    document.getElementById("btnReset").addEventListener("click", resetFilter);
    document.getElementById("formTrx").addEventListener("submit", submitTrx);
}

async function fetchMasterOutlet() {
    try {
        const res = await fetch('api/transaksi/rekap/get_outlet.php');
        masterOutlet = await res.json();
        
        const opts = masterOutlet.map(o => `<option value="${o.id_outlet}">${o.nama_outlet}</option>`).join('');
        document.getElementById("filterOutlet").innerHTML = `<option value="">Semua Outlet</option>` + opts;
        document.getElementById("trx_outlet").innerHTML = `<option value="">- Global / Pusat -</option>` + opts;
        
        $("#filterOutlet").select2();
        $("#trx_outlet").select2({ dropdownParent: $('#modalTrx') });
    } catch(e) { console.error(e); }
}

function loadAllData() {
    fetchOutletRevenue();
    fetchManagementTrx();
}

async function fetchOutletRevenue() {
    try {
        const idOutlet = $("#filterOutlet").val();
        const url = `api/transaksi/cashflow/read.php?start_date=${startDate}&end_date=${endDate}&id_outlet=${idOutlet}`;
        const res = await fetch(url);
        const json = await res.json();
        outletData = (json.status === 'success') ? json.data : [];
        renderOutletCards();
        calcGlobalTotal();
    } catch(e) { console.error(e); }
}

function renderOutletCards() {
    const container = document.getElementById("cardsContainer");
    const empty = document.getElementById("emptyStateOutlet");
    container.innerHTML = "";
    
    if(outletData.length === 0) {
        empty.classList.remove("hidden");
        return;
    }
    empty.classList.add("hidden");

    container.innerHTML = outletData.map(d => `
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all flex flex-col overflow-hidden">
            <div class="bg-slate-50 px-5 py-4 border-b border-slate-100 flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-slate-800">${d.nama_outlet}</h3>
                    <p class="text-xs text-slate-500 flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> ${d.kota}</p>
                </div>
                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">${d.total_voucher} Vcr</span>
            </div>
            <div class="p-5 space-y-3 text-sm">
                <div class="flex justify-between text-slate-600"><span>Omset Bruto</span><span class="font-medium">${formatCurrency(d.omset)}</span></div>
                <div class="flex justify-between text-red-500 border-b border-dashed border-slate-200 pb-2"><span>Total Pengeluaran</span><span>- ${formatCurrency(d.total_pengeluaran)}</span></div>
                
                <div class="space-y-1 text-xs text-slate-400 pl-2 bg-slate-50 p-2 rounded">
                    <div class="flex justify-between"><span>Fee Ciwox</span><span>${formatCurrency(d.rincian.fee_ciwox)}</span></div>
                    <div class="flex justify-between"><span>Fee Naura</span><span>${formatCurrency(d.rincian.fee_naura)}</span></div>
                    <div class="flex justify-between"><span>Kas</span><span>${formatCurrency(d.rincian.kas)}</span></div>
                    <div class="flex justify-between"><span>Pengawas</span><span>${formatCurrency(d.rincian.gaji_pengawas)}</span></div>
                </div>

                <div class="pt-2 flex justify-between items-center">
                    <span class="font-bold text-slate-700">Pendapatan Bersih</span>
                    <span class="font-bold text-lg text-emerald-600">${formatCurrency(d.pendapatan_bersih)}</span>
                </div>
            </div>
        </div>
    `).join("");
}

async function fetchManagementTrx() {
    try {
        const idOutlet = $("#filterOutlet").val();
        const url = `api/transaksi/cashflow/read_trx.php?start_date=${startDate}&end_date=${endDate}&id_outlet=${idOutlet}`;
        const res = await fetch(url);
        const json = await res.json();
        trxData = (json.status === 'success') ? json.data : [];
        // RESET HALAMAN KE-1 SETIAP DATA BERUBAH
        currentPage = 1;
        renderTrxTable();
        calcGlobalTotal();
    } catch(e) { console.error(e); }
}

function renderTrxTable() {
    const tbody = document.getElementById("tableTrxBody");
    const empty = document.getElementById("emptyStateTrx");
    tbody.innerHTML = "";

    if(trxData.length === 0) {
        empty.classList.remove("hidden");
        return;
    }
    empty.classList.add("hidden");

    // LOGIKA PAGINATION
    const startIndex = (currentPage - 1) * rowsPerPage;
    const endIndex = startIndex + rowsPerPage;
    const paginatedData = trxData.slice(startIndex, endIndex);

    tbody.innerHTML = paginatedData.map(t => {
        const isMasuk = t.jenis === 'Pemasukan';
        const color = isMasuk ? 'text-emerald-600' : 'text-red-600';
        const sign = isMasuk ? '+' : '-';
        const badge = isMasuk ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700';
        const outletLabel = t.nama_outlet ? `<span class="bg-slate-100 text-slate-500 text-[10px] px-1.5 py-0.5 rounded ml-1 border border-slate-200">${t.nama_outlet}</span>` : '';

        // LOGIKA BARU: Cek apakah transaksi otomatis berdasarkan tag di keterangan
        const ketStr = t.keterangan || "";
        const isAuto = ketStr.includes('[ID:') || ketStr.includes('[SLIP:#');
        
        // Atur tampilan tombol berdasarkan status otomatis
        const btnClass = isAuto 
            ? 'p-1.5 bg-slate-100 text-slate-300 cursor-not-allowed opacity-60' 
            : 'p-1.5 bg-red-50 text-red-500 rounded hover:bg-red-100 transition-colors shadow-sm';
        const btnAttr = isAuto ? 'disabled' : '';
        const btnTitle = isAuto ? 'Transaksi Otomatis: Hapus melalui menu Kasbon/Slip Gaji' : 'Hapus Transaksi';

        return `
        <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${formatDate(t.tanggal)}</td>
            <td class="px-4 py-3 text-center"><span class="${badge} text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-wide">${t.jenis}</span></td>
            <td class="px-4 py-3 font-medium text-slate-700">${t.kategori}</td>
            <td class="px-4 py-3 text-slate-500 text-xs">${ketStr} ${outletLabel}</td>
            <td class="px-4 py-3 text-right font-mono font-bold ${color}">${sign} ${formatCurrency(t.nominal)}</td>
            <td class="px-4 py-3 text-center">
                <button onclick="deleteTrx('${t.id_transaksi}')" 
                        class="${btnClass}" 
                        ${btnAttr} 
                        title="${btnTitle}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </td>
        </tr>`;
    }).join("");

    updatePaginationInfo(startIndex + 1, Math.min(endIndex, trxData.length), trxData.length);
    renderPaginationControls();
}

function updatePaginationInfo(start, end, total) {
    document.getElementById("startRange").textContent = start;
    document.getElementById("endRange").textContent = end;
    document.getElementById("totalData").textContent = total;
}

function renderPaginationControls() {
    const totalPages = Math.ceil(trxData.length / rowsPerPage);
    const container = document.getElementById("paginationControls");
    container.innerHTML = "";

    if (totalPages <= 1) return;

    // Tombol Prev
    const prevBtn = document.createElement("button");
    prevBtn.className = `px-3 py-1 rounded border text-xs font-medium transition-colors ${currentPage === 1 ? 'bg-slate-50 text-slate-300 border-slate-200 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50'}`;
    prevBtn.innerHTML = "&larr; Prev";
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => { currentPage--; renderTrxTable(); };
    container.appendChild(prevBtn);

    // Tombol Halaman (Simpel)
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
            const pageBtn = document.createElement("button");
            pageBtn.className = `px-3 py-1 rounded border text-xs font-medium transition-colors ${currentPage === i ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50'}`;
            pageBtn.textContent = i;
            pageBtn.onclick = () => { currentPage = i; renderTrxTable(); };
            container.appendChild(pageBtn);
        }
    }

    // Tombol Next
    const nextBtn = document.createElement("button");
    nextBtn.className = `px-3 py-1 rounded border text-xs font-medium transition-colors ${currentPage === totalPages ? 'bg-slate-50 text-slate-300 border-slate-200 cursor-not-allowed' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50'}`;
    nextBtn.innerHTML = "Next &rarr;";
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.onclick = () => { currentPage++; renderTrxTable(); };
    container.appendChild(nextBtn);
}

function calcGlobalTotal() {
    const totalOutlet = outletData.reduce((sum, item) => sum + parseFloat(item.pendapatan_bersih), 0);
    let totalIn = 0; let totalOut = 0;
    
    trxData.forEach(t => {
        if(t.jenis === 'Pemasukan') totalIn += parseFloat(t.nominal);
        else totalOut += parseFloat(t.nominal);
    });

    const grandTotal = totalOutlet + totalIn - totalOut;

    document.getElementById("grandTotalCashflow").textContent = formatCurrency(grandTotal);
    document.getElementById("totalPendapatanOutlet").textContent = formatCurrency(totalOutlet);
    document.getElementById("grandInMgmt").textContent = formatCurrency(totalIn);
    document.getElementById("grandOutMgmt").textContent = formatCurrency(totalOut);
}

function applyFilter() {
    const val = document.getElementById("filterBulan").value;
    if(val) {
        startDate = moment(val).startOf('month').format('YYYY-MM-DD');
        endDate = moment(val).endOf('month').format('YYYY-MM-DD');
    }
    loadAllData();
    showToast("Filter diterapkan");
}

function resetFilter() {
    document.getElementById("filterBulan").value = moment().format('YYYY-MM');
    $("#filterOutlet").val("").trigger("change");
    startDate = moment().startOf('month').format('YYYY-MM-DD');
    endDate = moment().endOf('month').format('YYYY-MM-DD');
    currentPage = 1;
    loadAllData();
    showToast("Filter direset");
}

async function submitTrx(e) {
    e.preventDefault();
    const payload = {
        tanggal: document.getElementById("trx_tanggal").value,
        jenis: document.getElementById("trx_jenis").value,
        kategori: document.getElementById("trx_kategori").value,
        id_outlet: $("#trx_outlet").val(),
        nominal: parseMoney(document.getElementById("trx_nominal").value),
        keterangan: document.getElementById("trx_keterangan").value
    };

    try {
        const res = await fetch('api/transaksi/cashflow/create_trx.php', { method:'POST', body:JSON.stringify(payload)});
        const json = await res.json();
        if(json.status==='success') { showToast("Transaksi disimpan!"); closeModalTrx(); fetchManagementTrx(); } 
        else showToast(json.message, "error");
    } catch(e) { showToast("Error koneksi", "error"); }
}

async function deleteTrx(id) {
    if(!confirm("Hapus transaksi ini?")) return;
    
    try {
        const res = await fetch('api/transaksi/cashflow/delete_trx.php', { 
            method: 'POST', 
            body: JSON.stringify({id_transaksi: id}) 
        });
        
        // Ambil hasil JSON dari server
        const json = await res.json();
        
        if(json.status === 'success') {
            showToast(json.message || "Terhapus", "success");
            fetchManagementTrx();
        } else {
            // Munculkan pesan: "Gagal! Transaksi otomatis tidak boleh dihapus..."
            showToast(json.message, "error");
        }
    } catch(e) {
        showToast("Terjadi kesalahan koneksi ke server", "error");
    }
}

function openModalTrx() { document.getElementById("modalTrx").classList.remove("hidden"); }
function closeModalTrx() { document.getElementById("modalTrx").classList.add("hidden"); }
function formatCurrency(v) { return "Rp " + parseFloat(v).toLocaleString("id-ID"); }
function formatRupiah(el) { el.value = parseInt(el.value.replace(/\D/g, '')).toLocaleString('id-ID'); }
function parseMoney(v) { return parseInt(v.replace(/\./g, '')) || 0; }
function formatDate(s) { return moment(s).format('DD MMM YYYY'); }
function showToast(msg, type="success") {
    const el = document.createElement("div");
    el.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded shadow-lg text-white ${type==='success'?'bg-green-600':'bg-red-600'}`;
    el.textContent = msg;
    document.body.appendChild(el); setTimeout(()=>el.remove(), 3000);
}

async function exportProfitLoss() {
    const start = startDate;
    const end = endDate;

    try {
        // 1. Ambil Data dari Server
        showToast("Sedang membuat laporan Excel...", "info");
        const res = await fetch(`api/transaksi/cashflow/read_summary_report.php?start_date=${start}&end_date=${end}`);
        const json = await res.json();
        
        if(json.status !== 'success') throw new Error(json.message);
        
        const d = json.data;
        const m = d.metrics;

        // 2. Siapkan Data Array (Rows & Columns)
        // Kita susun baris demi baris
        const ws_data = [
            ["LAPORAN LABA RUGI (PROFIT & LOSS)"],
            ["PT ULTRA GROUP"],
            [`Periode: ${d.periode}`],
            [""],
            ["KETERANGAN", "NOMINAL (Rp)"],
            
            // SECTION A: PENDAPATAN
            ["A. PENDAPATAN (INCOME)", ""], 
            [`   1. Pendapatan Voucher (${m.total_voucher} pcs)`, m.income_voucher],
            ["   2. Pemasukan Internal (Potongan/Pelunasan):", ""],
            [`      - Refund Adm Gaji`, m.detail_internal.adm],
            [`      - Refund Salon Gaji`, m.detail_internal.salon],
            [`      - Pelunasan Kasbon Karyawan`, m.detail_internal.kasbon],
            [`      - Potongan Charge Absensi`, m.detail_internal.charge], // Baris Baru
            [`   3. Pemasukan Lain-lain (Manual)`, m.income_other],
            ["TOTAL PENDAPATAN", m.total_income],
            [""],

            // SECTION B: BEBAN POKOK
            ["B. BEBAN POKOK (COGS)", ""],
            [`   1. Gaji Staff (Total Gaji Bersih)`, m.cogs_staff * -1], 
            [`   2. Pemberian Kasbon Karyawan`, m.total_kasbon_out * -1], // Tambahkan Baris Ini
            ["TOTAL BEBAN POKOK", (m.cogs_staff + m.total_kasbon_out) * -1],
            [""],

            // SECTION C: BEBAN OPERASIONAL
            ["C. BEBAN OPERASIONAL", ""],
            [`   1. Fee Ciwox (27.500/vcr)`, m.exp_ciwox * -1],
            [`   2. Fee Naura (27.500/vcr)`, m.exp_naura * -1],
            [`   3. Kas Outlet (5.000/vcr)`, m.exp_kas * -1],
            [`   4. Gaji Pengawas (15.000/vcr)`, m.exp_pengawas * -1],
            [`   5. Biaya Lain-lain (Management)`, m.exp_other * -1],
            ["TOTAL BEBAN OPERASIONAL", m.total_expense * -1],
            [""],

            // GRAND TOTAL
            ["LABA BERSIH (NET PROFIT)", m.net_profit]
        ];

        // 3. Buat Worksheet
        const ws = XLSX.utils.aoa_to_sheet(ws_data);

        // 4. DEFINISI STYLE
        const styleHeaderMain = { font: { bold: true, sz: 14, color: { rgb: "FFFFFF" } }, fill: { fgColor: { rgb: "1E3A8A" } }, alignment: { horizontal: "center" } };
        const styleSubHeader = { font: { bold: true, sz: 12 }, fill: { fgColor: { rgb: "E2E8F0" } } }; // Abu muda
        const styleSection = { font: { bold: true, color: { rgb: "15803D" } } }; // Hijau Teks
        const styleTotal = { font: { bold: true }, border: { top: { style: "thick" } } };
        const styleGrandTotal = { font: { bold: true, sz: 12, color: { rgb: "FFFFFF" } }, fill: { fgColor: { rgb: "166534" } }, alignment: { vertical: "center" } }; // Hijau Tua
        const styleCurrency = { numFmt: "#,##0" }; // Format Angka 1.000.000

        // 5. TERAPKAN STYLE KE SEL
        const range = XLSX.utils.decode_range(ws['!ref']);
        
        for (let R = range.s.r; R <= range.e.r; ++R) {
            for (let C = range.s.c; C <= range.e.c; ++C) {
                const cell_ref = XLSX.utils.encode_cell({r: R, c: C});
                if (!ws[cell_ref]) continue;

                // Default Style: Format Angka untuk Kolom B (Index 1)
                if (C === 1 && R > 4) ws[cell_ref].s = styleCurrency;

                // Judul Utama (Baris 0-2)
                if (R <= 2) ws[cell_ref].s = { font: { bold: true, sz: 12 }, alignment: { horizontal: "center" } };

                // Header Tabel (Baris 4)
                if (R === 4) ws[cell_ref].s = styleHeaderMain;

                // Styling Spesifik Baris
                const rowVal = ws_data[R][0];
                if (rowVal.startsWith("A.") || rowVal.startsWith("B.") || rowVal.startsWith("C.")) {
                    ws[cell_ref].s = styleSection;
                }
                if (String(rowVal).startsWith("TOTAL")) {
                    ws[cell_ref].s = { ...styleTotal, ...styleCurrency }; // Gabung style total + currency
                }
                if (String(rowVal).startsWith("LABA BERSIH")) {
                    ws[cell_ref].s = { ...styleGrandTotal, ...styleCurrency };
                }
            }
        }

        // 6. ATUR LEBAR KOLOM
        ws['!cols'] = [
            { wch: 45 }, // Kolom A (Keterangan) Lebar 45
            { wch: 25 }  // Kolom B (Nominal) Lebar 25
        ];

        // 7. MERGE CELLS (JUDUL)
        ws['!merges'] = [
            { s: { r: 0, c: 0 }, e: { r: 0, c: 1 } }, // Merge Judul Laporan
            { s: { r: 1, c: 0 }, e: { r: 1, c: 1 } }, // Merge PT Ultra Group
            { s: { r: 2, c: 0 }, e: { r: 2, c: 1 } }  // Merge Periode
        ];

        // 8. DOWNLOAD FILE
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Laba Rugi");
        XLSX.writeFile(wb, `Laba_Rugi_${start}_sd_${end}.xlsx`);

        showToast("Laporan Excel berhasil didownload!", "success");

    } catch(e) {
        console.error(e);
        showToast("Gagal export: " + e.message, "error");
    }
}

document.addEventListener("DOMContentLoaded", init);
</script>