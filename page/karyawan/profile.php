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

<main class="w-full min-h-full px-4 py-6">
  <div class="max-w-7xl mx-auto">
    
    <div class="mb-6">
        <a href="javascript:history.back()" class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-lg shadow-sm text-slate-600 hover:text-purple-600 hover:shadow-md transition-all group">
            <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="font-medium">Kembali</span>
        </a>
    </div>
    <div id="alertContainer" class="fixed top-4 right-4 z-50 w-full max-w-md"></div><div class="bg-white rounded-lg shadow-sm p-8 mb-6">
      <div class="flex flex-col md:flex-row items-center md:items-start gap-8"><div class="flex-shrink-0">
          <div
            class="w-32 h-32 bg-gradient-to-br from-purple-600 to-purple-700 rounded-full flex items-center justify-center shadow-lg">
            <span id="avatarInitials" class="text-white text-5xl font-bold">AS</span>
          </div>
        </div><div class="flex-1 w-full">
          <div class="mb-6">
            <h2 id="profileName" class="text-3xl font-bold text-slate-800 mb-2">Ahmad Sudrajat</h2>
            <p id="profileId" class="text-purple-600 font-semibold">EMP-0001</p>
          </div><div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-sky-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <p class="text-xs text-slate-500 font-medium mb-1">Jabatan</p>
                <p id="profileJabatan" class="text-slate-800 font-semibold">Senior Developer</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <div>
                <p class="text-xs text-slate-500 font-medium mb-1">Departemen</p>
                <p id="profileDepartemen" class="text-slate-800 font-semibold">IT &amp; Development</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <p class="text-xs text-slate-500 font-medium mb-1">Tanggal Bergabung</p>
                <p id="profileJoinDate" class="text-slate-800 font-semibold">15 Januari 2020</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div>
                <p class="text-xs text-slate-500 font-medium mb-1">Status</p><span id="profileStatus"
                  class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">Aktif</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><div class="bg-white rounded-lg shadow-sm p-8">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <div>
          <h2 class="text-2xl font-bold text-slate-800">Ubah Password</h2>
          <p class="text-slate-600 text-sm">Kelola keamanan akun Anda dengan mengubah password</p>
        </div>
      </div>
      <form id="changePasswordForm" class="space-y-6"><div><label for="oldPassword" class="block mb-2 font-medium text-slate-800 text-sm">Password Lama <span
              class="text-red-500">*</span></label>
          <div class="relative"><input type="password" id="oldPassword"
              class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800 pr-12"
              placeholder="Masukkan password lama" required> <button type="button"
              onclick="togglePasswordVisibility('oldPassword')"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
              <svg id="oldPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg></button>
          </div>
        </div><div><label for="newPassword" class="block mb-2 font-medium text-slate-800 text-sm">Password Baru <span
              class="text-red-500">*</span></label>
          <div class="relative"><input type="password" id="newPassword"
              class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800 pr-12"
              placeholder="Masukkan password baru (min. 6 karakter)" required minlength="6"> <button type="button"
              onclick="togglePasswordVisibility('newPassword')"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
              <svg id="newPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg></button>
          </div>
          <p class="text-xs text-slate-500 mt-2">Password minimal 6 karakter</p>
        </div><div><label for="confirmPassword" class="block mb-2 font-medium text-slate-800 text-sm">Konfirmasi Password Baru
            <span class="text-red-500">*</span></label>
          <div class="relative"><input type="password" id="confirmPassword"
              class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 text-slate-800 pr-12"
              placeholder="Masukkan ulang password baru" required minlength="6"> <button type="button"
              onclick="togglePasswordVisibility('confirmPassword')"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors">
              <svg id="confirmPasswordIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg></button>
          </div>
        </div><div class="flex gap-3 pt-4"><button type="submit"
            class="px-8 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition-all shadow-sm hover:shadow-md flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg> Ubah Password </button> <button type="button" onclick="resetPasswordForm()"
            class="px-8 py-3 bg-slate-200 hover:bg-slate-300 text-slate-800 rounded-lg font-semibold transition-colors">
            Reset </button>
        </div>
      </form>
    </div>
  </div>
</main>
<script>
  // ============================================
  // 1. INISIALISASI & FETCH DATA
  // ============================================
  document.addEventListener("DOMContentLoaded", function () {
    fetchProfileData();

    // Attach Event Listeners
    document.getElementById("changePasswordForm").addEventListener("submit", handleChangePassword);
  });

  // Fetch Data Profil
  async function fetchProfileData() {
    try {
      const response = await fetch('api/admin/profile/read.php');
      const result = await response.json();

      if (result.status === 'error') {
        showToast(result.message, 'error');
        // Jika sesi habis, redirect ke login (opsional)
        if (result.message.includes('Sesi')) setTimeout(() => window.location.href = 'login.php', 2000);
        return;
      }

      const user = result.data;

      // Render Data ke HTML
      document.getElementById("avatarInitials").textContent = user.initials;
      document.getElementById("profileName").textContent = user.nama_panggung || user.username;
      document.getElementById("profileId").textContent = user.id_karyawan || user.id_user;

      // Email & Phone (Di database kita belum ada kolom email/hp, jadi sementara pakai placeholder atau kosongkan)

      document.getElementById("profileJabatan").textContent = user.jabatan || user.level;
      document.getElementById("profileDepartemen").textContent = "Ultra Group"; // Bisa disesuaikan
      document.getElementById("profileJoinDate").textContent = user.tanggal_bergabung_fmt;

      const statusBadge = document.getElementById("profileStatus");
      statusBadge.textContent = user.status_karyawan || 'Aktif';

      if (user.status_karyawan === 'Resign' || user.status_karyawan === 'Nonaktif') {
        statusBadge.classList.replace('bg-green-100', 'bg-red-100');
        statusBadge.classList.replace('text-green-700', 'text-red-700');
      }

    } catch (error) {
      console.error("Error:", error);
      showToast("Gagal memuat profil.", 'error');
    }
  }

  // ============================================
  // 2. LOGIC UBAH PASSWORD
  // ============================================

  async function handleChangePassword(e) {
    e.preventDefault();

    const oldPass = document.getElementById("oldPassword").value;
    const newPass = document.getElementById("newPassword").value;
    const confirmPass = document.getElementById("confirmPassword").value;
    const btnSubmit = e.target.querySelector('button[type="submit"]');

    if (newPass !== confirmPass) {
      showToast("Konfirmasi password baru tidak cocok!", "error");
      return;
    }

    // Loading State
    const originalBtnText = btnSubmit.innerHTML;
    btnSubmit.innerHTML = 'Memproses...';
    btnSubmit.disabled = true;

    try {
      const res = await fetch('api/admin/profile/update_password.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          old_password: oldPass,
          new_password: newPass,
          confirm_password: confirmPass
        })
      });

      const result = await res.json();

      if (result.status === 'success') {
        // Tampilkan pesan sukses
        showToast("Password berhasil diubah! Mengalihkan ke login...", "success");
        document.getElementById("changePasswordForm").reset();

        // --- TAMBAHAN: REDIRECT KE LOGOUT/LOGIN ---
        // Beri jeda 2 detik agar user sempat membaca pesan sukses
        setTimeout(() => {
          // Arahkan ke API logout agar session dibersihkan dulu
          window.location.href = 'api/logout.php';
        }, 2000);
        // ------------------------------------------

      } else {
        showToast(result.message, "error");
        // Kembalikan tombol jika gagal
        btnSubmit.innerHTML = originalBtnText;
        btnSubmit.disabled = false;
      }

    } catch (err) {
      console.error(err);
      showToast("Terjadi kesalahan server", "error");
      btnSubmit.innerHTML = originalBtnText;
      btnSubmit.disabled = false;
    }
  }

  function resetPasswordForm() {
    document.getElementById("changePasswordForm").reset();
  }

  // ============================================
  // 3. UTILS (SHOW PASSWORD & TOAST)
  // ============================================

  function togglePasswordVisibility(fieldId) {
    const input = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + 'Icon'); // Asumsi ID Icon = ID Input + "Icon"

    if (input.type === "password") {
      input.type = "text";
      // Icon Mata Terbuka (Simple Change Color or Path)
      input.parentElement.querySelector('svg').classList.add('text-purple-600');
    } else {
      input.type = "password";
      input.parentElement.querySelector('svg').classList.remove('text-purple-600');
    }
  }

  // Toast Notification (Auto-Create Container)
  function showToast(message, type = "success") {
    let container = document.getElementById("alertContainer");
    if (!container) {
      container = document.createElement("div");
      container.id = "alertContainer";
      container.className = "fixed top-5 right-5 z-[100] flex flex-col gap-3 w-full max-w-sm pointer-events-none";
      document.body.appendChild(container);
    }

    const id = `alert-${Date.now()}`;
    const bgColor = type === "success" ? "bg-green-50" : "bg-red-50";
    const textColor = type === "success" ? "text-green-800" : "text-red-800";
    const borderColor = type === "success" ? "border-green-500" : "border-red-500";

    const icon = type === "success"
      ? '<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
      : '<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';

    const alert = document.createElement("div");
    alert.id = id;
    alert.className = `${bgColor} ${textColor} border-l-4 ${borderColor} rounded-lg shadow-lg overflow-hidden transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
    alert.innerHTML = `<div class="p-4 flex items-center gap-3">${icon}<p class="font-medium text-sm">${message}</p></div>`;

    container.appendChild(alert);
    requestAnimationFrame(() => alert.classList.remove("translate-x-full", "opacity-0"));
    setTimeout(() => {
      const el = document.getElementById(id);
      if (el) { el.classList.add("translate-x-full", "opacity-0"); setTimeout(() => el.remove(), 300); }
    }, 3000);
  }
</script>