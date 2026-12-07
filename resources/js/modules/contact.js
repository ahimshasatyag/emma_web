import { showToast } from './ui';
export function initContactPage() {
    const isEn = window.__EKAMAJU_I18N__?.locale === 'en';
    const msg = {
        nameReq: isEn ? 'Contact name is required.' : 'Nama kontak wajib diisi.',
        hpReq: isEn ? 'Mobile number is required.' : 'Nomor handphone wajib diisi.',
        hpInvalid: isEn ? 'Enter a valid mobile number (at least 8 digits).' : 'Masukkan nomor handphone yang valid (minimal 8 digit).',
        emailReq: isEn ? 'Email address is required.' : 'Alamat email wajib diisi.',
        emailInvalid: isEn ? 'Invalid email address format.' : 'Format alamat email tidak valid.',
        companyReq: isEn ? 'Company name is required.' : 'Nama perusahaan wajib diisi.',
        subjectReq: isEn ? 'Select at least one inquiry subject.' : 'Pilih minimal satu perihal permintaan.',
        selectProvFirst: isEn ? 'Select Province First' : 'Pilih Provinsi Terlebih Dahulu',
        selectProv: isEn ? 'Select Province' : 'Pilih Provinsi',
        selectCity: isEn ? 'Select City / Regency' : 'Pilih Kab/Kota',
        sentToast: isEn
            ? 'Quotation request sent to sales-emm@ekamaju.co.id'
            : 'Permintaan penawaran terkirim ke sales-emm@ekamaju.co.id',
    };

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
                setFieldError('contact-name', msg.nameReq);
                firstInvalid = firstInvalid || nameEl;
            }

            const hpRaw = hpEl?.value.trim() || '';
            const hpDigits = hpRaw.replace(/\D/g, '');
            if (!hpRaw) {
                setFieldError('contact-handphone', msg.hpReq);
                firstInvalid = firstInvalid || hpEl;
            } else if (hpDigits.length < 8) {
                setFieldError('contact-handphone', msg.hpInvalid);
                firstInvalid = firstInvalid || hpEl;
            }

            const emailVal = emailEl?.value.trim() || '';
            if (!emailVal) {
                setFieldError('contact-email', msg.emailReq);
                firstInvalid = firstInvalid || emailEl;
            } else if (!emailRegex.test(emailVal)) {
                setFieldError('contact-email', msg.emailInvalid);
                firstInvalid = firstInvalid || emailEl;
            }

            if (!companyEl?.value.trim()) {
                setFieldError('contact-company', msg.companyReq);
                firstInvalid = firstInvalid || companyEl;
            }

            if (perihalChecked === 0) {
                setFieldError('perihal', msg.subjectReq);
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
                citySelectEl.innerHTML = `<option value="">${msg.selectProvFirst}</option>`;
                citySelectEl.disabled = true;
            }
            showToast(msg.sentToast, 'success');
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
                citySelect.innerHTML = `<option value="">${msg.selectProv}</option>`;
                citySelect.disabled = true;
                citySelect.classList.add('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
                citySelect.classList.remove('bg-background/60', 'dark:bg-cad-dark-bg');
                return;
            }

            citySelect.innerHTML =
                `<option value="">${msg.selectCity}</option>` +
                cities.map((c) => `<option value="${c}">${c}</option>`).join('');
            citySelect.disabled = false;
            citySelect.classList.remove('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
            citySelect.classList.add('bg-background/60', 'dark:bg-cad-dark-bg');
        });
    }
}

