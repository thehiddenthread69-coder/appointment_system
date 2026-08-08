// ============================================================
// Appointment Tracking System — Main JS
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

  /* ---------- Dark Mode Toggle ---------- */
  const root = document.documentElement;
  const toggleBtn = document.getElementById('darkModeToggle');
  const savedTheme = localStorage.getItem('ats-theme') || 'light';
  applyTheme(savedTheme);

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      const current = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(current);
      localStorage.setItem('ats-theme', current);
    });
  }

  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    if (toggleBtn) {
      const icon = toggleBtn.querySelector('i');
      if (icon) icon.className = theme === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
  }

  /* ---------- Bootstrap client-side validation ---------- */
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });

  /* ---------- Confirm dialogs (cancel / delete / reject actions) ---------- */
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      const msg = el.getAttribute('data-confirm') || 'Are you sure?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  /* ---------- Password match check (register page) ---------- */
  const pw = document.getElementById('password');
  const cpw = document.getElementById('confirm_password');
  if (pw && cpw) {
    function checkMatch() {
      if (cpw.value && pw.value !== cpw.value) {
        cpw.setCustomValidity('Passwords do not match');
      } else {
        cpw.setCustomValidity('');
      }
    }
    pw.addEventListener('input', checkMatch);
    cpw.addEventListener('input', checkMatch);
  }

  /* ---------- Live table search filter (client-side, per page) ---------- */
  const searchInput = document.getElementById('tableSearch');
  const table = document.getElementById('dataTable');
  if (searchInput && table) {
    searchInput.addEventListener('keyup', function () {
      const query = searchInput.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
      });
    });
  }

  /* ---------- Profile picture preview ---------- */
  const picInput = document.getElementById('profile_pic');
  const picPreview = document.getElementById('picPreview');
  if (picInput && picPreview) {
    picInput.addEventListener('change', function () {
      if (picInput.files && picInput.files[0]) {
        const reader = new FileReader();
        reader.onload = e => picPreview.src = e.target.result;
        reader.readAsDataURL(picInput.files[0]);
      }
    });
  }

  /* ---------- Auto-dismiss alerts ---------- */
  document.querySelectorAll('.alert').forEach(function (alertEl) {
    setTimeout(function () {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
      if (bsAlert) bsAlert.close();
    }, 6000);
  });

});
