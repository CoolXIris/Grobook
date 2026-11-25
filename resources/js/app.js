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

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDropzones();
    initDateMasks();
    initTableSearch();
    initFlash();
});