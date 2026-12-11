/**
 * js/admin-shell.js
 * Điều khiển thu gọn Sidebar, menu mobile, tìm kiếm nhanh menu và hộp thông báo Admin (chuẩn CSP).
 */
document.addEventListener('DOMContentLoaded', () => {
    const shell = document.getElementById('adm-shell');
    const collapseBtn = document.getElementById('adm-collapse-btn');
    const mobileBtn = document.getElementById('adm-mobile-menu-btn');
    const backdrop = document.getElementById('adm-backdrop');
    const searchInput = document.getElementById('adm-quick-search');
    const navItems = document.querySelectorAll('#adm-nav-list .adm-nav__item');
    const notifBtn = document.getElementById('adm-notif-btn');
    const notifPanel = document.getElementById('adm-notif-panel');

    const STORAGE_KEY = 'ltw04_admin_sidebar_collapsed';

    if (shell && window.innerWidth > 768) {
        try {
            if (window.localStorage.getItem(STORAGE_KEY) === '1') {
                shell.classList.add('is-collapsed');
                if (collapseBtn) collapseBtn.setAttribute('aria-expanded', 'false');
            }
        } catch (_) {
            // Bỏ qua nếu trình duyệt chặn localStorage
        }
    }

    if (collapseBtn && shell) {
        collapseBtn.addEventListener('click', () => {
            const collapsed = shell.classList.toggle('is-collapsed');
            collapseBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            try {
                window.localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
            } catch (_) {
                // Bỏ qua
            }
        });
    }

    function dongMenuMobile() {
        if (!shell) return;
        shell.classList.remove('is-mobile-open');
        if (mobileBtn) mobileBtn.setAttribute('aria-expanded', 'false');
    }

    if (mobileBtn && shell) {
        mobileBtn.addEventListener('click', () => {
            const isOpen = shell.classList.toggle('is-mobile-open');
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', dongMenuMobile);
    }

    if (searchInput && navItems.length > 0) {
        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            navItems.forEach((li) => {
                const label = (li.getAttribute('data-search-label') || '').toLowerCase();
                li.classList.toggle('is-hidden', q !== '' && !label.includes(q));
            });
        });
    }

    if (notifBtn && notifPanel) {
        notifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = notifPanel.hasAttribute('hidden');
            if (isHidden) {
                notifPanel.removeAttribute('hidden');
                notifBtn.setAttribute('aria-expanded', 'true');
            } else {
                notifPanel.setAttribute('hidden', '');
                notifBtn.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('click', (e) => {
            if (!notifPanel.hasAttribute('hidden') && !notifPanel.contains(e.target) && e.target !== notifBtn) {
                notifPanel.setAttribute('hidden', '');
                notifBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});
