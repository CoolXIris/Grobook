const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

const initSidebar = () => {
    const toggle = $('#sidebar-toggle');
    const overlay = $('#sidebar-overlay');
    if (!toggle) return;

    const close = () => document.body.classList.remove('nav-open');
    toggle.addEventListener('click', () => document.body.classList.toggle('nav-open'));
    overlay?.addEventListener('click', close);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') close();
    });
    $$('#sidebar a').forEach((a) => a.addEventListener('click', close));
};

const formatBytes = (bytes) => {
    if (bytes >= 1048576) return `${(bytes / 1048576).toFixed(1)} MB`;
    if (bytes >= 1024) return `${(bytes / 1024).toFixed(0)} KB`;
    return `${bytes} B`;
};

const initDropzones = () => {
    $$('[data-dropzone]').forEach((zone) => {
        const input = $('input[type="file"]', zone);
        const preview = $('[data-dz-preview]', zone);
        const idle = $('[data-dz-idle]', zone);
        if (!input) return;

        const render = () => {
            const file = input.files?.[0];
            if (!preview || !idle) return;
            if (file) {
                idle.classList.add('hidden');
                preview.classList.remove('hidden');
                preview.classList.add('flex');
                $('[data-dz-name]', preview).textContent = file.name;
                $('[data-dz-size]', preview).textContent = formatBytes(file.size);
                zone.classList.add('border-green', 'bg-green-soft');
                zone.classList.remove('border-line-strong');
            } else {
                idle.classList.remove('hidden');
                preview.classList.add('hidden');
                preview.classList.remove('flex');
                zone.classList.remove('border-green', 'bg-green-soft');
            }
        };

        ['dragenter', 'dragover'].forEach((evt) =>
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.add('drag');
            }),
        );
        ['dragleave', 'drop'].forEach((evt) =>
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.remove('drag');
            }),
        );
        zone.addEventListener('drop', (e) => {
            const files = e.dataTransfer?.files;
            if (files?.length) {
                input.files = files;
                render();
            }
        });
        input.addEventListener('change', render);
        render();
    });
};

const initDateMasks = () => {
    $$('[data-date-mask]').forEach((input) => {
        input.addEventListener('input', () => {
            const digits = input.value.replace(/\D/g, '').slice(0, 8);
            let out = digits;
            if (digits.length > 4) out = `${digits.slice(0, 2)}/${digits.slice(2, 4)}/${digits.slice(4)}`;
            else if (digits.length > 2) out = `${digits.slice(0, 2)}/${digits.slice(2)}`;
            input.value = out;
        });
    });
};

const initTableSearch = () => {
    $$('[data-table-search]').forEach((input) => {
        const table = $(input.dataset.target);
        if (!table) return;
        const rows = $$('tbody tr[data-search]', table);
        const emptyRow = $('tbody tr[data-search-empty]', table);
        const counter = $(input.dataset.count ?? '');

        const apply = () => {
            const q = input.value.trim().toLowerCase();
            let visible = 0;
            rows.forEach((row) => {
                const show = q === '' || (row.dataset.search ?? '').includes(q);
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (emptyRow) emptyRow.classList.toggle('hidden', visible > 0 || rows.length === 0);
            if (counter) counter.textContent = q === '' ? '' : `${visible} hasil`;
        };
        input.addEventListener('input', apply);
    });
};

const initFlash = () => {
    $$('[data-flash-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const el = btn.closest('.flash');
            el.style.transition = 'opacity .25s ease, transform .25s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(() => el.remove(), 260);
        });
    });
};

const initWebPush = () => {
    const button = $('[data-push-toggle]');
    if (!button) return;

    const supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
    if (!supported) {
        button.textContent = 'Notifikasi tidak didukung';
        button.disabled = true;
        button.title = 'Gunakan browser modern dan koneksi HTTPS untuk notifikasi push.';
        return;
    }

    let subscription = null;
    let subscriptionSynced = false;
    const csrf = $('meta[name="csrf-token"]')?.content;
    const setState = (active) => {
        button.textContent = active ? 'Matikan notifikasi' : 'Aktifkan notifikasi';
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
        button.disabled = false;
    };
    const syncSubscription = async (current) => {
        const response = await fetch(button.dataset.storeUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
            body: JSON.stringify(current.toJSON()),
        });
        if (!response.ok) throw new Error('Subscription notifikasi gagal dikaitkan dengan akun ini.');
        subscriptionSynced = true;
    };

    button.disabled = true;
    navigator.serviceWorker.register('/sw.js')
        .then(async (registration) => {
            const current = await registration.pushManager.getSubscription();
            subscription = current;
            if (current) await syncSubscription(current);
            setState(Boolean(current));
        })
        .catch((error) => {
            button.textContent = subscription ? 'Perbaiki notifikasi' : 'Notifikasi tidak tersedia';
            button.title = error.message || 'Push memerlukan HTTPS (atau localhost) dan izin service worker.';
            button.disabled = false;
        });

    button.addEventListener('click', async () => {
        button.disabled = true;
        try {
            const registration = await navigator.serviceWorker.ready;
            if (subscription) {
                if (!subscriptionSynced) {
                    await syncSubscription(subscription);
                    setState(true);
                    return;
                }

                const endpoint = subscription.endpoint;
                const response = await fetch(button.dataset.destroyUrl, {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
                    body: JSON.stringify({ endpoint }),
                });
                if (!response.ok) throw new Error('Subscription notifikasi gagal dihentikan.');
                await subscription.unsubscribe();
                subscription = null;
                subscriptionSynced = false;
                setState(false);
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                button.textContent = permission === 'denied' ? 'Izin notifikasi diblokir' : 'Aktifkan notifikasi';
                button.title = 'Izinkan notifikasi Grobook melalui pengaturan browser.';
                button.disabled = permission === 'denied';
                return;
            }

            const keyResponse = await fetch(button.dataset.keyUrl, { headers: { Accept: 'application/json' } });
            const { publicKey } = await keyResponse.json();
            if (!publicKey) throw new Error('Kunci VAPID belum dipasang pada server.');

            const applicationServerKey = Uint8Array.from(atob(publicKey.replace(/-/g, '+').replace(/_/g, '/')), (char) => char.charCodeAt(0));
            subscription = await registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey });
            await syncSubscription(subscription);
            setState(true);
        } catch (error) {
            button.textContent = 'Gagal mengaktifkan';
            button.title = error.message;
            button.disabled = false;
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDropzones();
    initDateMasks();
    initTableSearch();
    initFlash();
    initWebPush();
});
