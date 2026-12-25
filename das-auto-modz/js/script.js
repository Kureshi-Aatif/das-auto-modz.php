/**
 * DAS AUTO MODZ - Core JavaScript Engine
 * Tagline: MOD YOUR RIDE.
 * Pure Vanilla JS (No Frameworks)
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navMenu = document.getElementById('navMenu');

    if (mobileMenuBtn && navMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            const expanded = navMenu.classList.contains('active');
            mobileMenuBtn.setAttribute('aria-expanded', String(expanded));
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navMenu.contains(e.target) && !mobileMenuBtn.contains(e.target) && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
            }
        });
    }

    // 2. Auto-dismiss Flash Alerts
    const flashMessages = document.querySelectorAll('.alert');
    flashMessages.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 4500);
    });

    // 3. Client-side Toast Notification Helper
    window.showToast = function (message, type = 'info') {
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.style.position = 'fixed';
            toastContainer.style.bottom = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '9999';
            toastContainer.style.display = 'flex';
            toastContainer.style.flexDirection = 'column';
            toastContainer.style.gap = '10px';
            document.body.appendChild(toastContainer);
        }

        const toast = document.createElement('div');
        toast.className = `alert alert-${type}`;
        toast.style.margin = '0';
        toast.style.boxShadow = '0 6px 16px rgba(0,0,0,0.5)';
        toast.style.animation = 'fadeIn 0.3s ease-in-out';
        toast.textContent = message;

        toastContainer.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.4s ease';
            setTimeout(() => toast.remove(), 400);
        }, 3500);
    };

    // 4. Console Signature
    console.log(
        "%c DAS AUTO MODZ %c MOD YOUR RIDE. Active ",
        "background: #e10600; color: #ffffff; font-weight: bold; padding: 4px 8px; border-radius: 3px;",
        "background: #141820; color: #00d26a; padding: 4px 8px; border-radius: 3px;"
    );
});
