document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('booking-form');
    if (form) {
        const start = form.querySelector('[name="starts_at"]');
        const end = form.querySelector('[name="ends_at"]');
        const withDriver = form.querySelector('[name="with_driver"]');
        const subtotal = document.getElementById('estimate-subtotal');
        const total = document.getElementById('estimate-total');
        const rate = Number(form.dataset.dailyRate || 0);
        const driverRate = Number(form.dataset.driverRate || 0);
        const deposit = Number(form.dataset.deposit || 0);
        const money = (value) => `NPR ${new Intl.NumberFormat('en').format(Math.round(value))}`;

        const updateEstimate = () => {
            if (!start.value || !end.value) {
                subtotal.textContent = 'Choose dates';
                total.textContent = 'Choose dates';
                return;
            }
            const startDate = new Date(start.value);
            const endDate = new Date(end.value);
            const duration = endDate.getTime() - startDate.getTime();
            if (!Number.isFinite(duration) || duration <= 0) {
                subtotal.textContent = 'Check your dates';
                total.textContent = 'Check your dates';
                return;
            }
            const days = Math.max(1, Math.ceil(duration / 86400000));
            const estimate = days * (rate + (withDriver?.checked ? driverRate : 0));
            subtotal.textContent = `${money(estimate)} · ${days} day${days === 1 ? '' : 's'}`;
            total.textContent = money(estimate + deposit);
        };

        [start, end, withDriver].filter(Boolean).forEach((input) => input.addEventListener('input', updateEstimate));
        updateEstimate();
    }

    document.querySelectorAll('form[data-confirm]').forEach((formWithConfirmation) => {
        formWithConfirmation.addEventListener('submit', (event) => {
            if (!window.confirm(formWithConfirmation.dataset.confirm)) event.preventDefault();
        });
    });

    const menuToggle = document.querySelector('.admin-menu-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    menuToggle?.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
    });
});
