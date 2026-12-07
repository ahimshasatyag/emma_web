import { showToast } from './ui';

/**
 * Contact Page (/contact):
 * - Validasi Inline Form Permintaan Penawaran
 * - Dropdown Dinamis Provinsi -> Kab/Kota
 */
export function initContactPage() {
    const contactCodeInput = document.getElementById('contact-product-code');
    if (contactCodeInput && !contactCodeInput.value.trim()) {
        try {
            const savedCodes = localStorage.getItem('ekamaju_quote_codes');
            if (savedCodes) {
                contactCodeInput.value = savedCodes;
            }
        } catch {
            // Abaikan jika storage diblokir
        }
    }

    const contactForm = document.getElementById('contact-form');
    if (contactForm) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        const setFieldError = (fieldId, message) => {
            const input = document.getElementById(fieldId);
            const errEl = contactForm.querySelector(`[data-error-for="${fieldId}"]`);
            const hasError = Boolean(message);

            if (input) {
                input.classList.toggle('border-notification', hasError);
                input.classList.toggle('ring-2', hasError);
                input.classList.toggle('ring-notification/20', hasError);
                input.setAttribute('aria-invalid', hasError ? 'true' : 'false');
            }
            if (errEl) {
                errEl.textContent = message || '';
                errEl.classList.toggle('hidden', !hasError);
            }
        };

        const clearAllContactErrors = () => {
            ['contact-name', 'contact-handphone', 'contact-email', 'contact-company', 'perihal'].forEach((id) => {
                setFieldError(id, '');
            });
        };

        ['contact-name', 'contact-handphone', 'contact-email', 'contact-company'].forEach((id) => {
            document.getElementById(id)?.addEventListener('input', () => setFieldError(id, ''));
        });

        contactForm.querySelectorAll('input[name="perihal[]"]').forEach((cb) => {
            cb.addEventListener('change', () => setFieldError('perihal', ''));
        });

        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            clearAllContactErrors();

            const nameEl = document.getElementById('contact-name');
            const hpEl = document.getElementById('contact-handphone');
            const emailEl = document.getElementById('contact-email');
            const companyEl = document.getElementById('contact-company');
            const perihalChecked = contactForm.querySelectorAll('input[name="perihal[]"]:checked').length;

            let firstInvalid = null;

            if (!nameEl?.value.trim()) {
                setFieldError('contact-name', 'Nama kontak wajib diisi.');
                firstInvalid = firstInvalid || nameEl;
            }

            const hpRaw = hpEl?.value.trim() || '';
            const hpDigits = hpRaw.replace(/\D/g, '');
            if (!hpRaw) {
                setFieldError('contact-handphone', 'Nomor handphone wajib diisi.');
                firstInvalid = firstInvalid || hpEl;
            } else if (hpDigits.length < 8) {
                setFieldError('contact-handphone', 'Masukkan nomor handphone yang valid (minimal 8 digit).');
                firstInvalid = firstInvalid || hpEl;
            }

            const emailVal = emailEl?.value.trim() || '';
            if (!emailVal) {
                setFieldError('contact-email', 'Alamat email wajib diisi.');
                firstInvalid = firstInvalid || emailEl;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError('contact-email', 'Format alamat email tidak valid.');
                firstInvalid = firstInvalid || emailEl;
            }

            if (!companyEl?.value.trim()) {
                setFieldError('contact-company', 'Nama perusahaan wajib diisi.');
                firstInvalid = firstInvalid || companyEl;
            }

            if (perihalChecked === 0) {
                setFieldError('perihal', 'Pilih minimal satu perihal permintaan.');
                firstInvalid = firstInvalid || contactForm.querySelector('input[name="perihal[]"]');
            }

            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => firstInvalid.focus?.(), 250);
                return;
            }

            contactForm.reset();
            const citySelectEl = document.getElementById('contact-city');
            if (citySelectEl) {
                citySelectEl.innerHTML = '<option value="">Pilih Provinsi Terlebih Dahulu</option>';
                citySelectEl.disabled = true;
            }
            showToast('Permintaan penawaran terkirim ke sales-emm@ekamaju.co.id', 'success');
        });
    }

    const provinceSelect = document.getElementById('contact-province');
    const citySelect = document.getElementById('contact-city');
    if (provinceSelect && citySelect) {
        let regionsMap = {};
        try {
            regionsMap = JSON.parse(provinceSelect.dataset.regions || '{}');
        } catch {
            regionsMap = {};
        }

        provinceSelect.addEventListener('change', () => {
            const selected = provinceSelect.value;
            const cities = regionsMap[selected] || [];
            if (!selected || !cities.length) {
                citySelect.innerHTML = '<option value="">Pilih Provinsi</option>';
                citySelect.disabled = true;
                citySelect.classList.add('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
                citySelect.classList.remove('bg-background/60', 'dark:bg-cad-dark-bg');
                return;
            }

            citySelect.innerHTML =
                '<option value="">Pilih Kab/Kota</option>' +
                cities.map((c) => `<option value="${c}">${c}</option>`).join('');
            citySelect.disabled = false;
            citySelect.classList.remove('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
            citySelect.classList.add('bg-background/60', 'dark:bg-cad-dark-bg');
        });
    }
}

