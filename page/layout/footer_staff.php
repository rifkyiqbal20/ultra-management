<footer class="w-full bg-white border-t border-slate-200 py-6 mt-8 no-print">
  <div class="max-w-7xl mx-auto px-4">
    <div class="text-center">
      <p class="text-sm text-slate-600">© <?= date('Y') ?> Jenama Site. All rights reserved.</p>
    </div>
  </div>
</footer>

<script>
// ============================================
// 1. FETCH PROFILE DATA (AUTO LOAD)
// ============================================
document.addEventListener("DOMContentLoaded", function() {
    fetchStaffProfile();
});

async function fetchStaffProfile() {
    // Jangan jalankan di halaman login
    if(window.location.href.includes('login')) return;

    try {
        // Gunakan path absolut base_url dari PHP jika memungkinkan, atau relative path
        // Asumsi struktur: footer ada di page/layout/, API ada di api/staff/
        const response = await fetch('api/staff/get_profile.php');
        
        // Cek JSON valid
        const text = await response.text();
        let result;
        try { result = JSON.parse(text); } catch(e) { return; } // Silent fail jika error parsing

        if(result.status === 'success') {
            const user = result.data;
            
            // Update UI Header (Pastikan ID elemen di header_staff.php sudah sesuai)
            const elInitials = document.getElementById('header_initials');
            const elNama     = document.getElementById('header_nama');
            const elId       = document.getElementById('header_id');
            
            // Update Dropdown Content
            const ddNama     = document.getElementById('dropdown_nama');
            const ddEmail    = document.getElementById('dropdown_email');
            const ddId       = document.getElementById('dropdown_id');

            if(elInitials) elInitials.textContent = user.initials;
            if(elNama)     elNama.textContent = user.nama;
            if(elId)       elId.textContent = user.id;
            
            if(ddNama)     ddNama.textContent = user.nama;
            if(ddEmail)    ddEmail.textContent = user.email;
            if(ddId)       ddId.textContent = "ID: " + user.id;

        } else if (result.message === 'Sesi habis') {
            // Redirect login jika sesi habis
            window.location.href = 'login';
        }
    } catch (error) {
        console.error("Gagal memuat profil:", error);
    }
}

// ============================================
// 2. TOAST NOTIFICATIONS
// ============================================

function showToast(message, type = "success") {
  let container = document.getElementById("alertContainer");
  // Buat container jika belum ada (Auto-create)
  if (!container) {
     container = document.createElement("div");
     container.id = "alertContainer";
     container.className = "fixed top-4 right-4 z-50 w-full max-w-md no-print pointer-events-none flex flex-col gap-2";
     document.body.appendChild(container);
  }

  const id = `alert-${Date.now()}`;

  let bgColor, borderColor, textColor, iconColor, icon;

  if (type === "success") {
    bgColor = "bg-green-50";
    borderColor = "border-green-500";
    textColor = "text-green-800";
    iconColor = "text-green-500";
    icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />';
  } else if (type === "error") {
    bgColor = "bg-red-50";
    borderColor = "border-red-500";
    textColor = "text-red-800";
    iconColor = "text-red-500";
    icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
  } else {
    bgColor = "bg-blue-50";
    borderColor = "border-blue-500";
    textColor = "text-blue-800";
    iconColor = "text-blue-500";
    icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />';
  }

  const alert = document.createElement("div");
  alert.id = id;
  alert.className = `${bgColor} ${textColor} border-l-4 ${borderColor} rounded-lg shadow-lg p-4 overflow-hidden transform transition-all duration-300 translate-x-full opacity-0 pointer-events-auto`;
  alert.innerHTML = `
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <svg class="w-6 h-6 ${iconColor} flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              ${icon}
            </svg>
            <p class="font-medium text-sm">${message}</p>
          </div>
          <button onclick="dismissAlert('${id}')" class="ml-4 hover:opacity-75 focus:outline-none">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      `;

  container.appendChild(alert);
  
  // Animasi Masuk
  requestAnimationFrame(() => {
      alert.classList.remove("translate-x-full", "opacity-0");
  });

  setTimeout(() => dismissAlert(id), 5000);
}

function dismissAlert(id) {
  const alert = document.getElementById(id);
  if (alert) {
    alert.classList.add("translate-x-full", "opacity-0");
    setTimeout(() => alert.remove(), 300);
  }
}

// ============================================
// 3. DROPDOWN & NAV FUNCTIONS
// ============================================

function toggleDropdown() {
  const dropdown = document.getElementById("dropdownMenu");
  const icon = document.getElementById("dropdownIcon");

  if (dropdown.classList.contains("hidden")) {
    dropdown.classList.remove("hidden");
    if(icon) icon.style.transform = "rotate(180deg)";
  } else {
    dropdown.classList.add("hidden");
    if(icon) icon.style.transform = "rotate(0deg)";
  }
}

// Close dropdown when clicking outside
document.addEventListener("click", function (event) {
  const dropdown = document.getElementById("dropdownMenu");
  const button = event.target.closest('button[onclick="toggleDropdown()"]');

  if (dropdown && !button && !dropdown.contains(event.target)) {
    dropdown.classList.add("hidden");
    const icon = document.getElementById("dropdownIcon");
    if(icon) icon.style.transform = "rotate(0deg)";
  }
});

function editProfile() {
  // Redirect ke halaman profil staff (sesuaikan path router)
  window.location.href = 'karyawan/profile'; 
}

function logout() {
  if(confirm("Apakah Anda yakin ingin logout?")) {
      window.location.href = 'api/logout.php';
  }
}

// ============================================
// EXPOSE GLOBAL FUNCTIONS
// ============================================
window.showToast = showToast;
window.dismissAlert = dismissAlert;
window.toggleDropdown = toggleDropdown;
window.editProfile = editProfile;
window.logout = logout;
</script>

</body>
</html>