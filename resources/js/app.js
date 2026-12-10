document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-menu-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.menuToggle);
            if (target) {
                target.classList.toggle('hidden');
            }
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) {
                return;
            }

            input.type = input.type === 'password' ? 'text' : 'password';
            button.textContent = input.type === 'password' ? 'Lihat' : 'Sembunyikan';
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-auto-dismiss]').forEach((element) => {
        window.setTimeout(() => {
            element.classList.add('opacity-0', 'transition', 'duration-300');
            window.setTimeout(() => element.remove(), 350);
        }, Number(element.dataset.autoDismiss) || 5000);
    });

    document.querySelectorAll('[data-photo-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.querySelector(input.dataset.photoInput);
            if (!preview || !input.files || !input.files[0]) {
                return;
            }

            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('hidden');
        });
    });

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            await navigator.clipboard.writeText(button.dataset.copy);
            const original = button.textContent;
            button.textContent = 'Tersalin';
            window.setTimeout(() => {
                button.textContent = original;
            }, 1500);
        });
    });

    const provinceSelect = document.querySelector('[data-province-select]');
    const citySelect = document.querySelector('[data-city-select]');
    const districtSelect = document.querySelector('[data-district-select]');

    if (provinceSelect && citySelect) {
        const filterCities = () => {
            const provinceId = provinceSelect.value;

            Array.from(citySelect.options).forEach((option) => {
                if (!option.value) {
                    return;
                }

                option.hidden = provinceId !== '' && option.dataset.provinceId !== provinceId;
            });

            if (citySelect.selectedOptions[0]?.hidden) {
                citySelect.value = '';
            }
        };

        provinceSelect.addEventListener('change', () => {
            filterCities();

            if (districtSelect) {
                districtSelect.value = '';
            }
        });

        // Daftar kecamatan dimuat oleh server sesuai kota yang dipilih.
        citySelect.addEventListener('change', () => {
            if (districtSelect) {
                districtSelect.value = '';
            }

            if (citySelect.form) {
                citySelect.form.submit();
            }
        });

        filterCities();
    }
});


import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

const lenis = new Lenis({
    autoRaf: true,
    duration: 1.1,
});

document.addEventListener('click', (e) => {
    const toggleBtn = e.target.closest('[data-password-toggle]');
    if (!toggleBtn) return;

    const wrapper = toggleBtn.closest('[data-password-wrapper]');
    const input = wrapper?.querySelector('input');
    const eyeShow = toggleBtn.querySelector('[data-eye-show]');
    const eyeHide = toggleBtn.querySelector('[data-eye-hide]');

    if (!input) return;

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';

    eyeShow?.classList.toggle('hidden', isHidden);
    eyeHide?.classList.toggle('hidden', !isHidden);
});
