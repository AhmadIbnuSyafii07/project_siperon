(() => {
    const toast = (msg) => {
        const stack = document.getElementById('opToastStack');
        if (!stack) return;
        const item = document.createElement('div');
        item.className = 'op-toast';
        item.textContent = msg;
        stack.appendChild(item);
        setTimeout(() => item.remove(), 2600);
    };
    window.opToast = toast;

    const sidebar = document.getElementById('opSidebar');
    document.getElementById('opSidebarToggle')?.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
    });

    const html = document.documentElement;
    const savedTheme = localStorage.getItem('siperon_op_theme');
    if (savedTheme === 'dark') html.setAttribute('data-theme', 'dark');

    document.querySelector('[data-op-theme-toggle]')?.addEventListener('click', () => {
        const next = html.getAttribute('data-theme') === 'dark' ? 'olive' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('siperon_op_theme', next);
    });

    document.querySelector('[data-op-notif-toast]')?.addEventListener('click', () => {
        toast('5 notifikasi operasional aktif.');
    });

    const profileModal = document.getElementById('opProfileModal');
    const profileForm = document.getElementById('opProfileForm');
    const avatarInput = document.getElementById('opAvatarInput');

    const syncAvatar = (name, dataUrl) => {
        const initials = (name || 'RP')
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .map((s) => s[0]?.toUpperCase() || '')
            .join('') || 'RP';

        document.querySelectorAll('[data-op-user-name]').forEach((el) => {
            el.textContent = el.closest('.op-user-btn') ? name : name.split(/\s+/)[0];
        });
        document.querySelectorAll('[data-op-avatar-text]').forEach((el) => {
            el.textContent = initials;
        });
        document.querySelectorAll('[data-op-avatar-img]').forEach((img) => {
            if (dataUrl) {
                img.src = dataUrl;
                img.hidden = false;
            } else {
                img.removeAttribute('src');
                img.hidden = true;
            }
        });
    };

    const savedName = localStorage.getItem('siperon_op_name');
    const savedPhoto = localStorage.getItem('siperon_op_photo');
    if (savedName || savedPhoto) {
        syncAvatar(savedName || profileForm?.elements.display_name?.value || 'Rizky Pratama', savedPhoto || '');
        if (profileForm?.elements.display_name && savedName) {
            profileForm.elements.display_name.value = savedName;
        }
    }

    document.querySelector('[data-op-open-profile]')?.addEventListener('click', () => {
        profileModal?.classList.add('is-open');
    });

    avatarInput?.addEventListener('change', () => {
        const file = avatarInput.files?.[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) {
            toast('Ukuran foto maksimal 2 MB.');
            return;
        }
        const reader = new FileReader();
        reader.onload = () => {
            const url = String(reader.result || '');
            const name = profileForm?.elements.display_name?.value || 'Rizky Pratama';
            syncAvatar(name, url);
        };
        reader.readAsDataURL(file);
    });

    profileForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = String(profileForm.elements.display_name?.value || 'Rizky Pratama').trim() || 'Rizky Pratama';
        const currentImg = profileModal?.querySelector('[data-op-avatar-img]')?.getAttribute('src') || '';
        localStorage.setItem('siperon_op_name', name);
        if (currentImg) localStorage.setItem('siperon_op_photo', currentImg);
        syncAvatar(name, currentImg);
        profileModal?.classList.remove('is-open');
        toast('Profil operator diperbarui.');
    });

    document.querySelector('[data-op-reset-avatar]')?.addEventListener('click', () => {
        localStorage.removeItem('siperon_op_photo');
        const name = profileForm?.elements.display_name?.value || 'Rizky Pratama';
        syncAvatar(name, '');
        toast('Foto profil direset.');
    });

    document.querySelectorAll('[data-op-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.op-modal-backdrop')?.classList.remove('is-open');
        });
    });

    document.querySelectorAll('.op-modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('is-open');
        });
    });
})();