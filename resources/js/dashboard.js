/* =====================================================
   SMK AL-MADANI GARUT — Dashboard behaviour
   ===================================================== */

import { initPasswordToggles } from './password-toggle';

const ready = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

ready(() => {
    initPasswordToggles();

    // ---------- Sidebar ----------
    const menuToggle = document.getElementById('adminMenuToggle');
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('adminOverlay');

    const closeSidebar = () => {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('open');
        document.body.classList.remove('sidebar-open');
    };

    menuToggle?.addEventListener('click', () => {
        const opening = !sidebar?.classList.contains('open');
        sidebar?.classList.toggle('open', opening);
        overlay?.classList.toggle('open', opening);
        document.body.classList.toggle('sidebar-open', opening);
    });

    overlay?.addEventListener('click', closeSidebar);
    document.getElementById('sidebarClose')?.addEventListener('click', closeSidebar);

    // ---------- Modals ----------
    const openModal = (modal) => {
        if (!modal) return;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        const focusable = modal.querySelector('input, select, textarea, button');
        setTimeout(() => focusable?.focus(), 120);
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.remove('open');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            openModal(document.getElementById(trigger.dataset.modalOpen));
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            closeModal(trigger.closest('.admin-modal'));
        });
    });

    document.querySelectorAll('.admin-modal').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const opened = document.querySelector('.admin-modal.open');
        if (opened) closeModal(opened);
        closeSidebar();
    });

    document.querySelectorAll('[data-auto-open]').forEach((modal) => openModal(modal));

    // ---------- Delete confirmations ----------
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Yakin hapus data ini?')) {
                event.preventDefault();
            }
        });
    });

    // ---------- Image preview ----------
    document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = document.getElementById(input.dataset.preview);
            if (!preview) return;

            const file = input.files?.[0];
            if (!file) {
                preview.innerHTML = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (event) => {
                preview.innerHTML = `<img src="${event.target.result}" alt="Preview" class="preview-image">`;
            };
            reader.readAsDataURL(file);
        });
    });

    // ---------- Select-to-submit filters ----------
    document.querySelectorAll('form[data-auto-submit] select').forEach((select) => {
        select.addEventListener('change', () => select.form?.requestSubmit());
    });

    // ---------- Repeater rows (Tentang Kami) ----------
    document.querySelectorAll('[data-repeater]').forEach((repeater) => {
        const items = repeater.querySelector('[data-repeater-items]');
        const template = repeater.querySelector('template[data-repeater-template]');
        const addButton = repeater.querySelector('[data-repeater-add]');

        addButton?.addEventListener('click', () => {
            if (!items || !template) return;
            items.appendChild(template.content.cloneNode(true));
        });

        items?.addEventListener('click', (event) => {
            const button = event.target.closest('[data-repeater-remove]');
            if (!button) return;
            button.closest('[data-repeater-row]')?.remove();
        });
    });

    // ---------- Responsive tables ----------
    // Copy each column header into its cells so CSS can show a labelled
    // card layout on small screens without duplicating markup per table.
    document.querySelectorAll('table.admin-table').forEach((table) => {
        const headers = Array.from(table.querySelectorAll('thead th')).map((th) => th.textContent.trim());

        if (headers.length === 0) return;

        table.querySelectorAll('tbody tr').forEach((row) => {
            Array.from(row.children).forEach((cell, index) => {
                if (cell.tagName !== 'TD' || cell.dataset.label || ! headers[index]) return;
                cell.dataset.label = headers[index];
            });
        });

        table.classList.add('is-stacked');
    });
});
