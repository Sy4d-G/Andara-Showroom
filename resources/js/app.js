function formatRupiah(amount) {
    return `Rp ${Number(amount || 0).toLocaleString('id-ID')}`;
}

function initImageFallbacks() {
    document.querySelectorAll('img[data-fallback]').forEach((img) => {
        if (img.dataset.fallbackBound === '1') {
            return;
        }
        img.dataset.fallbackBound = '1';
        img.addEventListener('error', () => {
            const fallback = img.getAttribute('data-fallback');
            if (fallback && img.getAttribute('src') !== fallback) {
                img.setAttribute('src', fallback);
            }
        });
    });
}

function initMenuToggles() {
    document.querySelectorAll('[data-menu-toggle]').forEach((toggle) => {
        const targetId = toggle.getAttribute('aria-controls');
        const menu = targetId ? document.getElementById(targetId) : null;
        if (!menu) {
            return;
        }

        const closeMenu = () => {
            menu.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
        };

        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            menu.hidden = isOpen;
            toggle.setAttribute('aria-expanded', String(!isOpen));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
                closeMenu();
                toggle.focus();
            }
        });
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.getAttribute('data-password-toggle') || '');
        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const pressed = button.getAttribute('aria-pressed') === 'true';
            input.setAttribute('type', pressed ? 'password' : 'text');
            button.setAttribute('aria-pressed', String(!pressed));
            button.textContent = pressed ? 'Tampilkan' : 'Sembunyikan';
        });
    });
}

function initMarqueeControl() {
    const marquee = document.getElementById('brand-marquee');
    const toggle = document.getElementById('brand-marquee-toggle');
    if (!marquee || !toggle) {
        return;
    }

    toggle.addEventListener('click', () => {
        const paused = marquee.classList.toggle('is-paused');
        toggle.setAttribute('aria-pressed', String(paused));
        toggle.textContent = paused ? 'Putar' : 'Jeda';
        toggle.setAttribute('aria-label', paused ? 'Putar animasi logo merek' : 'Jeda animasi logo merek');
    });
}

function initDetailGalleryAndLightbox() {
    const mainImg = document.getElementById('detail-main-photo');
    const thumbs = Array.from(document.querySelectorAll('[data-gallery-thumb]'));
    const dialog = document.getElementById('gallery-lightbox-dialog');

    thumbs.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextSrc = btn.getAttribute('data-gallery-thumb');
            if (mainImg && nextSrc) {
                mainImg.setAttribute('src', nextSrc);
            }
            thumbs.forEach((item) => {
                item.setAttribute('aria-pressed', 'false');
                item.classList.remove('border-brand', 'ring-2', 'ring-brand/20');
                item.classList.add('border-line');
            });
            btn.setAttribute('aria-pressed', 'true');
            btn.classList.add('border-brand', 'ring-2', 'ring-brand/20');
            btn.classList.remove('border-line');
        });
    });

    if (!mainImg || !dialog) {
        return;
    }

    const photos = thumbs.length > 0
        ? thumbs.map((btn) => ({
              url: btn.getAttribute('data-gallery-thumb') || '',
              label: btn.getAttribute('data-gallery-label') || mainImg.getAttribute('alt') || '',
          }))
        : [{ url: mainImg.getAttribute('src') || '', label: mainImg.getAttribute('alt') || '' }];

    const lbImg = document.getElementById('lightbox-img');
    const lbCaption = document.getElementById('lightbox-caption');
    const lbCounter = document.getElementById('lightbox-counter');
    const lbPrev = document.getElementById('lightbox-prev-btn');
    const lbNext = document.getElementById('lightbox-next-btn');
    const lbClose = document.getElementById('lightbox-close-btn');

    let activeIndex = 0;

    const renderLightbox = (index) => {
        activeIndex = (index + photos.length) % photos.length;
        const current = photos[activeIndex];
        if (lbImg && current.url) {
            lbImg.setAttribute('src', current.url);
            lbImg.setAttribute('alt', current.label);
        }
        if (lbCaption) {
            lbCaption.textContent = current.label;
        }
        if (lbCounter) {
            lbCounter.textContent = `${activeIndex + 1} / ${photos.length}`;
        }
    };

    mainImg.addEventListener('click', () => {
        const currentSrc = mainImg.getAttribute('src');
        const idx = photos.findIndex((p) => p.url === currentSrc);
        renderLightbox(idx >= 0 ? idx : 0);
        dialog.showModal();
    });

    lbPrev?.addEventListener('click', () => renderLightbox(activeIndex - 1));
    lbNext?.addEventListener('click', () => renderLightbox(activeIndex + 1));
    lbClose?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            renderLightbox(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            renderLightbox(activeIndex + 1);
        }
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-copy-url') || window.location.href;
            const feedbackId = btn.getAttribute('data-copy-feedback') || '';
            const feedback = feedbackId ? document.getElementById(feedbackId) : null;

            try {
                await navigator.clipboard.writeText(url);
            } catch {
                const input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                input.remove();
            }

            if (feedback) {
                feedback.hidden = false;
                window.setTimeout(() => {
                    feedback.hidden = true;
                }, 2500);
            }
        });
    });
}

function initImagePreviews() {
    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        const imgId = input.getAttribute('data-image-preview') || '';
        const boxId = input.getAttribute('data-image-preview-box') || '';
        const previewImg = document.getElementById(imgId);
        const previewBox = document.getElementById(boxId);

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file || !previewImg || !previewBox) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (event) => {
                if (typeof event.target?.result === 'string') {
                    previewImg.setAttribute('src', event.target.result);
                    previewBox.hidden = false;
                }
            };
            reader.readAsDataURL(file);
        });
    });
}

function initPrintAndConfirmControls() {
    document.querySelectorAll('[data-print-page]').forEach((btn) => {
        btn.addEventListener('click', () => {
            window.print();
        });
    });

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm');
            if (message && !window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

function initWhatsappTemplatePreview() {
    const templateInput = document.getElementById('setting-template');
    const previewEl = document.getElementById('setting-wa-preview');
    if (!templateInput || !previewEl) {
        return;
    }

    const renderPreview = () => {
        const raw = templateInput.value.trim() ||
            'Halo Showroom Andara Motor, saya tertarik dengan motor :nama (Tahun :tahun) dengan harga :harga. Apakah unit masih tersedia?';
        previewEl.textContent = raw
            .replaceAll(':nama', 'Honda Vario 160 CBS')
            .replaceAll(':tahun', '2023')
            .replaceAll(':harga', 'Rp 22.000.000');
    };

    renderPreview();
    templateInput.addEventListener('input', renderPreview);
}

function initKasirMotorSelector() {
    const motorSelect = document.getElementById('tx-motor-id');
    const previewBox = document.getElementById('tx-motor-preview');
    const previewMerk = document.getElementById('tx-preview-merk');
    const previewStatus = document.getElementById('tx-preview-status');
    const previewJual = document.getElementById('tx-preview-jual');
    const hargaJualInput = document.getElementById('tx-harga-jual');

    if (!motorSelect) {
        return;
    }

    const syncSelectedMotor = (overwritePrice) => {
        const option = motorSelect.selectedOptions?.[0];
        if (!option || !option.value) {
            if (previewBox) {
                previewBox.hidden = true;
            }
            return;
        }

        const merk = option.getAttribute('data-merk') || '-';
        const tahun = option.getAttribute('data-tahun') || '-';
        const status = option.getAttribute('data-status') || 'Tersedia';
        const hargaJual = option.getAttribute('data-harga-jual') || '';

        if (previewBox) {
            previewBox.hidden = false;
        }
        if (previewMerk) {
            previewMerk.textContent = merk;
        }
        if (previewStatus) {
            previewStatus.textContent = `${tahun} (${status})`;
        }
        if (previewJual) {
            previewJual.textContent = formatRupiah(hargaJual);
        }
        if (hargaJualInput && (overwritePrice || !hargaJualInput.value)) {
            hargaJualInput.value = hargaJual;
        }
    };

    syncSelectedMotor(false);
    motorSelect.addEventListener('change', () => syncSelectedMotor(true));
}

document.addEventListener('DOMContentLoaded', () => {
    initImageFallbacks();
    initMenuToggles();
    initPasswordToggles();
    initMarqueeControl();
    initDetailGalleryAndLightbox();
    initCopyButtons();
    initImagePreviews();
    initPrintAndConfirmControls();
    initWhatsappTemplatePreview();
    initKasirMotorSelector();
});
