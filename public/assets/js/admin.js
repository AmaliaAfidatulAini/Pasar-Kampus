
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();

    const adminLayout = document.querySelector('.admin-layout');
    const adminSidebar = document.getElementById('adminSidebar');
    const adminSidebarOverlay = document.querySelector('.admin-sidebar-overlay');
    const adminSidebarButton = document.querySelector('.admin-mobile-toggle');
    const adminMobileSidebarQuery = window.matchMedia('(max-width: 768px)');

    if (!adminLayout || !adminSidebar || !adminSidebarOverlay || !adminSidebarButton) return;

    const syncAdminSidebarControls = () => {
        if (adminMobileSidebarQuery.matches) {
            adminLayout.classList.remove('sidebar-collapsed');
            adminSidebar.classList.remove('show-mobile');
            adminSidebarOverlay.classList.remove('show-mobile');
            adminSidebarButton.classList.remove('is-open');
            adminSidebarButton.setAttribute('aria-expanded', 'false');
            adminSidebarButton.setAttribute('aria-label', 'Buka navigasi admin');
            return;
        }

        adminSidebar.classList.remove('show-mobile');
        adminSidebarOverlay.classList.remove('show-mobile');
        const expanded = !adminLayout.classList.contains('sidebar-collapsed');
        adminSidebarButton.classList.toggle('is-open', expanded);
        adminSidebarButton.setAttribute('aria-expanded', String(expanded));
        adminSidebarButton.setAttribute('aria-label', expanded ? 'Ciutkan navigasi admin' : 'Perluas navigasi admin');
    };

    window.toggleMobileSidebar = forceOpen => {
        if (adminMobileSidebarQuery.matches) {
            const open = typeof forceOpen === 'boolean' ? forceOpen : !adminSidebar.classList.contains('show-mobile');
            adminSidebar.classList.toggle('show-mobile', open);
            adminSidebarOverlay.classList.toggle('show-mobile', open);
            adminSidebarButton.classList.toggle('is-open', open);
            adminSidebarButton.setAttribute('aria-expanded', String(open));
            adminSidebarButton.setAttribute('aria-label', open ? 'Tutup navigasi admin' : 'Buka navigasi admin');
            return;
        }

        const expanded = typeof forceOpen === 'boolean' ? forceOpen : adminLayout.classList.contains('sidebar-collapsed');
        adminLayout.classList.toggle('sidebar-collapsed', !expanded);
        adminSidebarButton.classList.toggle('is-open', expanded);
        adminSidebarButton.setAttribute('aria-expanded', String(expanded));
        adminSidebarButton.setAttribute('aria-label', expanded ? 'Ciutkan navigasi admin' : 'Perluas navigasi admin');
        try {
            localStorage.setItem('admin-sidebar-collapsed', String(!expanded));
        } catch (error) {}
    };

    adminMobileSidebarQuery.addEventListener('change', syncAdminSidebarControls);
    syncAdminSidebarControls();
    requestAnimationFrame(() => requestAnimationFrame(() => adminLayout.classList.remove('sidebar-state-preload')));
});

const esc = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
const showModal = id => bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).show();
// Postgres timestamps arrive as `Y-m-d H:i:s.ffffff`; JS cannot parse the
// fractional part and the raw string is not printable.
const formatDateTime = value => {
    const text = String(value ?? '').trim();
    if (text === '') return '-';
    const date = new Date(text.replace(' ', 'T').replace(/\.\d+$/, ''));
    if (Number.isNaN(date.getTime())) return '-';
    const pad = number => String(number).padStart(2, '0');
    return `${date.getDate()}-${date.getMonth() + 1}-${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
};
// One badge class per v_admin_activity type; shared by the dashboard feed and
// the logs table so the same event reads the same colour in both places.
const logTypeClasses = {
    product_added: 'text-bg-success',
    purchase: 'text-bg-primary',
    offer: 'text-bg-info',
    invoice: 'text-bg-secondary',
    report: 'text-bg-warning',
    user: 'text-bg-dark'
};
// Table cells are re-rendered on every draw, so tooltips are (re)initialised from
// the drawCallback. `container: 'body'` keeps them out of the scrolling table box.
const initTooltips = root => (root ?? document).querySelectorAll('[data-bs-toggle="tooltip"]')
    .forEach(el => bootstrap.Tooltip.getOrCreateInstance(el, { container: 'body' }));
