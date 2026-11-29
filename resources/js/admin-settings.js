import {
    apiFetch,
    escapeHtml,
    formatRupiah,
    getToken,
    setAuth,
} from './api.js';

function showInlineBanner(el, message, isError = false, errors = null) {
    if (!el) {
        return;
    }
    el.hidden = false;
    el.className = isError
        ? 'mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900'
        : 'mt-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900';

    if (isError && errors && typeof errors === 'object') {
        const items = Object.values(errors)
            .flat()
            .map((msg) => `<li>${escapeHtml(msg)}</li>`)
            .join('');
        el.innerHTML = `<p class="font-bold">${escapeHtml(message || 'Periksa kembali isian form:')}</p><ul class="mt-1 list-disc pl-5">${items}</ul>`;
    } else {
        el.textContent = message;
    }
}

export async function initAdminSettings(ensureAdminAuthenticated) {
    const user = await ensureAdminAuthenticated();
    if (!user) {
        return;
    }

    const form = document.getElementById('admin-settings-form');
    const feedback = document.getElementById('settings-feedback');
    const submitBtn = document.getElementById('settings-submit-btn');
    const templateInput = document.getElementById('setting-template');
    const previewEl = document.getElementById('setting-wa-preview');

    function updateWaPreview() {
        if (!previewEl) {
            return;
        }
        const rawTemplate = String(templateInput?.value || '').trim() ||
            'Halo Showroom Andara Motor, saya tertarik dengan motor :nama (Tahun :tahun) dengan harga :harga. Apakah unit masih tersedia?';
        const rendered = rawTemplate
            .replaceAll(':nama', 'Honda Vario 160 CBS')
            .replaceAll(':tahun', '2023')
            .replaceAll(':harga', 'Rp 22.000.000');
        previewEl.textContent = rendered;
    }

    const res = await apiFetch('/admin/pengaturan');
    if (res.ok && res.data && form) {
        const fields = [
            'nama_showroom',
            'tagline',
            'alamat',
            'jam_operasional',
            'no_whatsapp',
            'template_pesan_wa',
            'maps_embed_url',
            'instagram_url',
            'facebook_url',
            'tiktok_url',
        ];

        fields.forEach((key) => {
            const input = form.elements.namedItem(key);
            if (input && res.data[key] !== null && res.data[key] !== undefined) {
                input.value = String(res.data[key]);
            }
        });
    } else if (!res.ok) {
        showInlineBanner(feedback, res.message || 'Gagal memuat pengaturan showroom.', true);
    }

    updateWaPreview();
    templateInput?.addEventListener('input', updateWaPreview);

    form?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (feedback) {
            feedback.hidden = true;
        }

        const fd = new FormData(form);
        const payload = {};
        for (const [key, value] of fd.entries()) {
            const trimmed = String(value).trim();
            payload[key] = trimmed === '' ? null : trimmed;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan pengaturan...';
        }

        const saveRes = await apiFetch('/admin/pengaturan', {
            method: 'PUT',
            body: JSON.stringify(payload),
        });

        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Simpan Pengaturan Showroom';
        }

        if (!saveRes.ok) {
            showInlineBanner(feedback, saveRes.message || 'Gagal menyimpan pengaturan showroom.', true, saveRes.errors);
            feedback?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        showInlineBanner(feedback, saveRes.message || 'Pengaturan showroom berhasil disimpan.');
        feedback?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
}

export async function initAdminProfile(ensureAdminAuthenticated) {
    const user = await ensureAdminAuthenticated();
    if (!user) {
        return;
    }

    const profileForm = document.getElementById('admin-profile-form');
    const profileFeedback = document.getElementById('profile-feedback');
    const profileBtn = document.getElementById('profile-submit-btn');

    const passwordForm = document.getElementById('admin-password-form');
    const passwordFeedback = document.getElementById('password-feedback');
    const passwordBtn = document.getElementById('password-submit-btn');

    if (profileForm) {
        const nameInput = profileForm.elements.namedItem('name');
        const usernameInput = profileForm.elements.namedItem('username');
        const emailInput = profileForm.elements.namedItem('email');

        if (nameInput) {
            nameInput.value = user.name || '';
        }
        if (usernameInput) {
            usernameInput.value = user.username || '';
        }
        if (emailInput) {
            emailInput.value = user.email || '';
        }
    }

    profileForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (profileFeedback) {
            profileFeedback.hidden = true;
        }

        const fd = new FormData(profileForm);
        const payload = {
            name: String(fd.get('name') || '').trim(),
            username: String(fd.get('username') || '').trim() || null,
            email: String(fd.get('email') || '').trim(),
        };

        if (profileBtn) {
            profileBtn.disabled = true;
            profileBtn.textContent = 'Menyimpan profil...';
        }

        const res = await apiFetch('/me', {
            method: 'PUT',
            body: JSON.stringify(payload),
        });

        if (profileBtn) {
            profileBtn.disabled = false;
            profileBtn.textContent = 'Simpan Perubahan Profil';
        }

        if (!res.ok || !res.data) {
            showInlineBanner(profileFeedback, res.message || 'Gagal memperbarui profil.', true, res.errors);
            return;
        }

        setAuth(getToken(), res.data);
        document.querySelectorAll('[data-admin-name]').forEach((el) => {
            el.textContent = res.data.name || 'Admin';
        });
        document.querySelectorAll('[data-admin-email]').forEach((el) => {
            el.textContent = res.data.email || '';
        });

        showInlineBanner(profileFeedback, res.message || 'Profil akun berhasil diperbarui.');
    });

    passwordForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (passwordFeedback) {
            passwordFeedback.hidden = true;
        }

        const fd = new FormData(passwordForm);
        const currentPassword = String(fd.get('current_password') || '');
        const newPassword = String(fd.get('password') || '');
        const confirmation = String(fd.get('password_confirmation') || '');

        if (newPassword !== confirmation) {
            showInlineBanner(passwordFeedback, 'Konfirmasi password baru tidak cocok.', true);
            return;
        }

        if (passwordBtn) {
            passwordBtn.disabled = true;
            passwordBtn.textContent = 'Memperbarui password...';
        }

        const res = await apiFetch('/me/password', {
            method: 'PUT',
            body: JSON.stringify({
                current_password: currentPassword,
                password: newPassword,
                password_confirmation: confirmation,
            }),
        });

        if (passwordBtn) {
            passwordBtn.disabled = false;
            passwordBtn.textContent = 'Perbarui Password';
        }

        if (!res.ok) {
            showInlineBanner(passwordFeedback, res.message || 'Gagal memperbarui password.', true, res.errors);
            return;
        }

        passwordForm.reset();
        showInlineBanner(passwordFeedback, res.message || 'Password berhasil diperbarui.');
    });
}

export async function initPublicAbout(loadKontak, hydrateShellKontak) {
    const kontak = await loadKontak();
    hydrateShellKontak(kontak);

    if (kontak.tagline) {
        document.querySelectorAll('[data-store-tagline]').forEach((el) => {
            el.textContent = kontak.tagline;
        });
    }

    const countEl = document.getElementById('about-available-count');
    const motorsRes = await apiFetch('/motor?per_page=1');
    if (countEl) {
        const total = motorsRes.ok && motorsRes.meta ? motorsRes.meta.total : null;
        countEl.textContent = total !== null ? `${total} Unit` : 'Tersedia';
    }
}

export async function initPublicContact(loadKontak, hydrateShellKontak) {
    const kontak = await loadKontak();
    hydrateShellKontak(kontak);

    const waNumberEl = document.getElementById('contact-wa-number');
    if (waNumberEl && kontak.no_whatsapp) {
        const digits = String(kontak.no_whatsapp).replace(/\D+/g, '');
        waNumberEl.textContent = digits.startsWith('62') ? `+${digits}` : digits;
    }

    const iframe = document.getElementById('contact-maps-iframe');
    const externalMapsLink = document.getElementById('contact-maps-external');
    if (kontak.maps_embed_url && String(kontak.maps_embed_url).startsWith('https://')) {
        if (iframe) {
            iframe.src = kontak.maps_embed_url;
        }
    }
    if (externalMapsLink && kontak.alamat) {
        externalMapsLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(kontak.alamat)}`;
    }

    const socialsCard = document.getElementById('contact-socials-card');
    const socialsList = document.getElementById('contact-socials-list');
    const socialEntries = [
        { label: 'Instagram', url: kontak.instagram_url },
        { label: 'Facebook', url: kontak.facebook_url },
        { label: 'TikTok', url: kontak.tiktok_url },
    ].filter((item) => item.url && String(item.url).startsWith('http'));

    if (socialsCard && socialsList && socialEntries.length > 0) {
        socialsCard.hidden = false;
        socialsList.innerHTML = socialEntries.map((item) => `
            <a
                href="${escapeHtml(item.url)}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-secondary min-h-10 px-4 py-2 text-xs"
            >${escapeHtml(item.label)}</a>
        `).join('');
    }
}

export function attachDetailShareAndLightbox(root, motor, galleryPhotos) {
    if (!root || !motor) {
        return;
    }

    // 1. Share Unit Bar (FR-09: WhatsApp, Facebook, Salin Link)
    const specHeading = root.querySelector('h2 + dl')?.closest('.rounded-xl');
    if (specHeading && !root.querySelector('#detail-share-bar')) {
        const shareUrl = window.location.href;
        const shareText = `${motor.nama_motor} (${motor.tahun}) - ${motor.harga_jual_formatted || formatRupiah(motor.harga_jual)} di Andara Motor`;
        const waShareUrl = `https://wa.me/?text=${encodeURIComponent(`${shareText}\n${shareUrl}`)}`;
        const fbShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrl)}`;

        const shareBox = document.createElement('div');
        shareBox.id = 'detail-share-bar';
        shareBox.className = 'mt-6 border-t border-line pt-5';
        shareBox.innerHTML = `
            <p class="text-xs font-bold uppercase tracking-wider text-muted">Bagikan Unit Ini</p>
            <div class="mt-2.5 flex flex-wrap gap-2">
                <a href="${escapeHtml(waShareUrl)}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                    WhatsApp
                </a>
                <a href="${escapeHtml(fbShareUrl)}" target="_blank" rel="noopener noreferrer" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                    Facebook
                </a>
                <button type="button" id="btn-copy-unit-link" class="btn-secondary min-h-10 px-3.5 py-2 text-xs">
                    Salin Link
                </button>
            </div>
            <p id="copy-link-feedback" role="status" class="mt-2 text-xs font-semibold text-emerald-700" hidden>
                Link unit berhasil disalin ke clipboard.
            </p>
        `;
        specHeading.appendChild(shareBox);

        const copyBtn = shareBox.querySelector('#btn-copy-unit-link');
        const copyFeedback = shareBox.querySelector('#copy-link-feedback');
        copyBtn?.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(shareUrl);
            } catch {
                const temp = document.createElement('input');
                temp.value = shareUrl;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                temp.remove();
            }
            if (copyFeedback) {
                copyFeedback.hidden = false;
                window.setTimeout(() => {
                    copyFeedback.hidden = true;
                }, 2500);
            }
        });
    }

    // 2. Gallery Lightbox / Zoom Modal (FR-07)
    const mainPhotoEl = document.getElementById('detail-main-photo');
    if (!mainPhotoEl || !Array.isArray(galleryPhotos) || galleryPhotos.length === 0) {
        return;
    }

    const photoWrapper = mainPhotoEl.parentElement;
    if (photoWrapper) {
        photoWrapper.classList.add('relative', 'group', 'cursor-zoom-in');
        const zoomHint = document.createElement('span');
        zoomHint.className = 'pointer-events-none absolute bottom-3 right-3 rounded bg-ink/80 px-2.5 py-1 text-xs font-semibold text-white';
        zoomHint.textContent = 'Klik foto untuk perbesar';
        photoWrapper.appendChild(zoomHint);
    }

    let dialog = document.getElementById('gallery-lightbox-dialog');
    if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'gallery-lightbox-dialog';
        dialog.setAttribute('aria-label', 'Pratinjau foto unit diperbesar');
        dialog.className = 'm-auto max-h-[92vh] w-[94vw] max-w-4xl overflow-hidden rounded-xl border border-white/15 bg-ink p-0 text-white backdrop:bg-black/80';
        dialog.innerHTML = `
            <div class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-3">
                <p id="lightbox-caption" class="truncate text-xs font-semibold text-slate-200"></p>
                <div class="flex items-center gap-2">
                    <span id="lightbox-counter" class="text-xs text-slate-400 tabular-nums"></span>
                    <button type="button" id="lightbox-close-btn" aria-label="Tutup tampilan perbesar" class="rounded border border-white/20 px-3 py-1 text-xs font-semibold text-white hover:bg-white/10">
                        Tutup
                    </button>
                </div>
            </div>
            <div class="relative flex items-center justify-center bg-black p-2 sm:p-4">
                <button type="button" id="lightbox-prev-btn" aria-label="Foto sebelumnya" class="absolute left-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink/80 text-white hover:bg-brand">
                    &lsaquo;
                </button>
                <img id="lightbox-img" src="" alt="" class="max-h-[75vh] w-auto max-w-full rounded object-contain">
                <button type="button" id="lightbox-next-btn" aria-label="Foto berikutnya" class="absolute right-3 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink/80 text-white hover:bg-brand">
                    &rsaquo;
                </button>
            </div>
        `;
        document.body.appendChild(dialog);
    }

    const lbImg = dialog.querySelector('#lightbox-img');
    const lbCaption = dialog.querySelector('#lightbox-caption');
    const lbCounter = dialog.querySelector('#lightbox-counter');
    const lbPrev = dialog.querySelector('#lightbox-prev-btn');
    const lbNext = dialog.querySelector('#lightbox-next-btn');
    const lbClose = dialog.querySelector('#lightbox-close-btn');

    let activeIndex = 0;

    function renderLightbox(index) {
        activeIndex = (index + galleryPhotos.length) % galleryPhotos.length;
        const current = galleryPhotos[activeIndex];
        if (lbImg) {
            lbImg.src = current.url;
            lbImg.alt = current.label || motor.nama_motor;
        }
        if (lbCaption) {
            lbCaption.textContent = current.label || motor.nama_motor;
        }
        if (lbCounter) {
            lbCounter.textContent = `${activeIndex + 1} / ${galleryPhotos.length}`;
        }
        const multi = galleryPhotos.length > 1;
        if (lbPrev) {
            lbPrev.hidden = !multi;
        }
        if (lbNext) {
            lbNext.hidden = !multi;
        }
    }

    mainPhotoEl.addEventListener('click', () => {
        const currentSrc = mainPhotoEl.getAttribute('src');
        const idx = galleryPhotos.findIndex((p) => p.url === currentSrc);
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