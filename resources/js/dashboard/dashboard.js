document.addEventListener('DOMContentLoaded', () => {

    console.log('Dashboard Loaded');

    // =========================
    // SIDEBAR ACTIVE MENU
    // =========================
    const menuItems = document.querySelectorAll('.sidebar-menu li');

    menuItems.forEach(item => {
        item.addEventListener('click', () => {

            menuItems.forEach(menu => {
                menu.classList.remove('active');
            });

            item.classList.add('active');
        });
    });

    // =========================
    // CARD HOVER EFFECT
    // =========================
    const statCards = document.querySelectorAll('.stat-card');

    statCards.forEach(card => {

        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-5px)';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });

    });

    // =========================
    // SIDEBAR TOGGLE MOBILE
    // =========================
    const sidebar = document.querySelector('.sidebar');
    const toggleBtn = document.querySelector('.menu-toggle');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }

});