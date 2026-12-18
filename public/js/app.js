document.addEventListener('DOMContentLoaded', function () {
    // Mobile sidebar toggle
    const menuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('appSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (menuBtn && sidebar && overlay) {
        menuBtn.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        });
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        });
    }

    // Generic modal triggers
    document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-modal-open');
            const modal = document.getElementById(targetId);
            if (modal) modal.classList.add('open');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modal = btn.closest('.modal-backdrop');
            if (modal) modal.classList.remove('open');
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                backdrop.classList.remove('open');
            }
        });
    });

    // Auto-hide toast after 3.5 seconds
    const toast = document.getElementById('appToast');
    if (toast) {
        setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s ease';
            setTimeout(() => toast.remove(), 350);
        }, 3500);
    }

    // Quiz option radio highlight
    document.querySelectorAll('.option-item input[type="radio"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const card = radio.closest('.soal-card');
            if (card) {
                card.querySelectorAll('.option-item').forEach(opt => opt.classList.remove('selected'));
            }
            const label = radio.closest('.option-item');
            if (label) label.classList.add('selected');
        });
    });

    // Quiz countdown timer
    const timerEl = document.getElementById('quizTimerDisplay');
    const quizForm = document.getElementById('quizSubmitForm');
    if (timerEl && quizForm) {
        let totalSeconds = parseInt(timerEl.getAttribute('data-seconds') || '600', 10);
        const interval = setInterval(function () {
            totalSeconds--;
            if (totalSeconds <= 0) {
                clearInterval(interval);
                timerEl.textContent = '00:00';
                quizForm.submit();
                return;
            }
            const mins = Math.floor(totalSeconds / 60);
            const secs = totalSeconds % 60;
            timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        }, 1000);
    }
});

// Demo login quick helper
function loginDemo(username, password) {
    const uInput = document.getElementById('username');
    const pInput = document.getElementById('password');
    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    if (uInput && pInput && form) {
        uInput.value = username;
        pInput.value = password;
        if (submitBtn) {
            submitBtn.innerHTML = '<span>⏳ Memproses...</span>';
            submitBtn.disabled = true;
        }
        form.submit();
    }
}
