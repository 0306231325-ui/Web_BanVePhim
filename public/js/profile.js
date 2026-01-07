document.addEventListener('DOMContentLoaded', function () {
    const msg = document.getElementById('success-message');
    if (msg) {
        // Tự động ẩn sau 3 giây
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s ease';
            msg.style.opacity = '0';
            setTimeout(() => msg.remove(), 500);
        }, 3000);
    }
});
