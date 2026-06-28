// ============================================
// SISTEM PELAPORAN KEKERASAN SEKSUAL - JS
// ============================================

// Generate kode laporan unik
function generateKodeLaporan() {
  const year = new Date().getFullYear();
  const num = Math.floor(10000 + Math.random() * 90000);
  return `ALP-${year}-${num}`;
}

// Copy to clipboard
function copyToClipboard(text, btn) {
  navigator.clipboard.writeText(text).then(() => {
    btn.textContent = '✓ Tersalin!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = 'Salin Kode';
      btn.classList.remove('copied');
    }, 2500);
  }).catch(() => {
    // fallback
    const el = document.createElement('textarea');
    el.value = text;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
    btn.textContent = '✓ Tersalin!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = 'Salin Kode';
      btn.classList.remove('copied');
    }, 2500);
  });
}

// reCAPTCHA simulation
function initCaptcha() {
  const checkbox = document.getElementById('captcha-checkbox');
  const label = document.getElementById('captcha-status');
  const verifyBtn = document.getElementById('verify-btn');

  if (!checkbox) return;

  checkbox.addEventListener('click', function () {
    checkbox.classList.toggle('checked');
    if (checkbox.classList.contains('checked')) {
      checkbox.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
      if (label) label.textContent = 'Terverifikasi';
      if (verifyBtn) {
        verifyBtn.removeAttribute('disabled');
        verifyBtn.style.opacity = '1';
      }
    } else {
      checkbox.innerHTML = '';
      if (label) label.textContent = 'Saya bukan robot';
      if (verifyBtn) {
        verifyBtn.setAttribute('disabled', 'true');
        verifyBtn.style.opacity = '0.6';
      }
    }
  });
}

// Validate form
function validateForm() {
  const jenis = document.getElementById('jenis_kekerasan');
  const lokasi = document.getElementById('lokasi_kejadian');
  const tanggal = document.getElementById('tanggal_kejadian');
  const kronologi = document.getElementById('kronologi');
  const agree = document.getElementById('agree');
  const errDiv = document.getElementById('form-error');

  let errors = [];

  if (!jenis || !jenis.value) errors.push('Jenis kekerasan harus dipilih.');
  if (!lokasi || !lokasi.value.trim()) errors.push('Lokasi kejadian harus diisi.');
  if (!tanggal || !tanggal.value) errors.push('Tanggal kejadian harus diisi.');
  if (!kronologi || !kronologi.value.trim()) errors.push('Kronologi kejadian harus diisi.');
  if (!agree || !agree.checked) errors.push('Anda harus menyatakan kebenaran informasi.');

  if (errors.length > 0) {
    if (errDiv) {
      errDiv.innerHTML = errors.map(e => `<div>• ${e}</div>`).join('');
      errDiv.classList.remove('hidden');
      errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    return false;
  }

  if (errDiv) errDiv.classList.add('hidden');
  return true;
}

// Validate asesmen
function validateAsesmen() {
  const questions = document.querySelectorAll('.asesmen-question');
  let allAnswered = true;
  const errDiv = document.getElementById('asesmen-error');

  questions.forEach((q, i) => {
    const radios = q.querySelectorAll('input[type="radio"]');
    let answered = false;
    radios.forEach(r => { if (r.checked) answered = true; });
    if (!answered) allAnswered = false;
  });

  if (!allAnswered) {
    if (errDiv) {
      errDiv.textContent = 'Harap jawab semua pertanyaan asesmen sebelum mengirim laporan.';
      errDiv.classList.remove('hidden');
    }
    return false;
  }

  if (errDiv) errDiv.classList.add('hidden');
  return true;
}

// Show success modal
function showSuccessModal() {
  const kode = generateKodeLaporan();
  const modal = document.getElementById('success-modal');
  const kodeEl = document.getElementById('kode-laporan-text');
  const copyBtn = document.getElementById('copy-btn');

  if (kodeEl) kodeEl.textContent = kode;
  if (modal) modal.classList.remove('hidden');

  // Store kode in session for tracking
  sessionStorage.setItem('kode_laporan', kode);

  if (copyBtn) {
    copyBtn.onclick = function () {
      copyToClipboard(kode, copyBtn);
    };
  }
}

// On DOM ready
document.addEventListener('DOMContentLoaded', function () {
  initCaptcha();

  // Verify button
  const verifyBtn = document.getElementById('verify-btn');
  if (verifyBtn) {
    verifyBtn.setAttribute('disabled', 'true');
    verifyBtn.style.opacity = '0.6';
    verifyBtn.addEventListener('click', function () {
      if (!verifyBtn.hasAttribute('disabled')) {
        window.location.href = 'lapor.php';
      }
    });
  }

  // Form next button
  const formNextBtn = document.getElementById('form-next-btn');
  if (formNextBtn) {
    formNextBtn.addEventListener('click', function () {
      if (validateForm()) {
        // Save form data in session
        const formData = {
          jenis: document.getElementById('jenis_kekerasan')?.value,
          lokasi: document.getElementById('lokasi_kejadian')?.value,
          tanggal: document.getElementById('tanggal_kejadian')?.value,
          waktu: document.getElementById('waktu_kejadian')?.value,
          terduga: document.getElementById('terduga_pelaku')?.value,
          kronologi: document.getElementById('kronologi')?.value,
        };
        sessionStorage.setItem('form_data', JSON.stringify(formData));
        window.location.href = 'asesmen.php';
      }
    });
  }

  // Asesmen submit
  const kirimBtn = document.getElementById('kirim-btn');
  if (kirimBtn) {
    kirimBtn.addEventListener('click', function () {
      if (validateAsesmen()) {
        showSuccessModal();
      }
    });
  }

  // Close modal on outside click (for landing page only, not success)
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      const verModal = document.getElementById('verif-modal');
      if (verModal && !verModal.classList.contains('hidden')) {
        // Don't close verification modal on escape - it's required
      }
    }
  });
});
