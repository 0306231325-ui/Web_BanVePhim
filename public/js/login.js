document.addEventListener('DOMContentLoaded', () => {
  const alertBox = document.querySelector('.global-alert');
  if (alertBox) {
    // Tự động ẩn alert sau 4 giây
    setTimeout(() => alertBox.remove(), 4000);
  }

  const signUpButton = document.getElementById('signUp');
  const signInButton = document.getElementById('signIn');
  const container = document.getElementById('containerAuth');

  if (signUpButton && signInButton && container) {
    signUpButton.addEventListener('click', () => container.classList.add('right-panel-active'));
    signInButton.addEventListener('click', () => container.classList.remove('right-panel-active'));
  }

  const hasSuccess = document.body.dataset.success === 'true';
  const hasRegistered = document.body.dataset.registered === 'true';

  if (hasRegistered && container) container.classList.remove('right-panel-active');
  if (hasSuccess && !hasRegistered && container) container.classList.remove('right-panel-active');
});

// ✅ Truyền session xuống JS (Laravel -> JS)
document.body.dataset.success = document.body.dataset.success || "{{ session('success') ? 'true' : 'false' }}";
document.body.dataset.registered = document.body.dataset.registered || "{{ session('registered') ? 'true' : 'false' }}";
