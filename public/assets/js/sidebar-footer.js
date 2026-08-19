document.addEventListener('DOMContentLoaded', function () {
    const mainSidebar = document.querySelector('.main-sidebar');

    if (!mainSidebar || document.querySelector('.sidebar-custom-footer')) {
        return;
    }

    const footer = document.createElement('div');
    footer.className = 'sidebar-custom-footer';

    footer.innerHTML = `
        <div class="sidebar-footer-card">
            <div class="sidebar-footer-title">PULDAPII</div>
            <div class="sidebar-footer-text">
                © ${new Date().getFullYear()} Admin Panel
            </div>
        </div>
    `;

    mainSidebar.appendChild(footer);
});