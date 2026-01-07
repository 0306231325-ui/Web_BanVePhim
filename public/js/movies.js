document.addEventListener('DOMContentLoaded', function() {
    initTrailerModal();
    initFilterForm();
    initTabNavigation();
    initLoadingStates();
});

// TRAILER MODAL FUNCTION
function initTrailerModal() {
    const trailerBtns = document.querySelectorAll('.trailer-btn');
    const trailerModal = new bootstrap.Modal(document.getElementById('trailerModal'));
    const trailerVideo = document.getElementById('trailerVideo');
    const trailerModalTitle = document.getElementById('trailerModalTitle');
    
    trailerBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const trailerUrl = this.getAttribute('data-trailer');
            const tenPhim = this.getAttribute('data-tenphim');
            
            trailerModalTitle.textContent = `Trailer: ${tenPhim}`;
            
            // Convert YouTube URL
            let embedUrl = trailerUrl;
            if (trailerUrl.includes('youtube.com/watch')) {
                const videoId = trailerUrl.split('v=')[1];
                const amp = videoId.indexOf('&');
                embedUrl = `https://www.youtube.com/embed/${amp !== -1 ? videoId.substring(0, amp) : videoId}`;
            } else if (trailerUrl.includes('youtu.be')) {
                embedUrl = `https://www.youtube.com/embed/${trailerUrl.split('/').pop()}`;
            }
            
            trailerVideo.src = embedUrl;
            trailerModal.show();
        });
    });
    
    document.getElementById('trailerModal').addEventListener('hidden.bs.modal', function () {
        trailerVideo.src = '';
    });
}

// FILTER FORM FUNCTION
function initFilterForm() {
    const filterForm = document.querySelector('form[method="GET"]');
    const filterSelects = filterForm?.querySelectorAll('select');
    
    if (filterSelects) {
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    }
    
    const clearFiltersBtn = document.getElementById('clearFilters');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            window.location.href = window.location.pathname;
        });
    }
}

// TAB NAVIGATION FUNCTION
function initTabNavigation() {
    const tabLinks = document.querySelectorAll('.tab-link');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            tabLinks.forEach(tab => tab.classList.remove('active'));
            this.classList.add('active');
            window.location.href = this.href;
        });
    });
}

function initLoadingStates() {
    const filterBtn = document.querySelector('button[type="submit"]');
    const filterForm = filterBtn?.closest('form');
    
    if (filterBtn && filterForm) {
        filterBtn.addEventListener('click', function(e) {
            e.preventDefault(); // chặn submit mặc định tạm thời
            
            // đổi giao diện
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Đang tìm...';
            this.disabled = true;

            // gửi form thủ công (để chắc chắn submit)
            filterForm.submit();
        });
    }
}



// DEBOUNCE
function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}
