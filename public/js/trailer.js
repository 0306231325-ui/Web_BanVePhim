document.addEventListener("DOMContentLoaded", function() {
    const trailerButtons = document.querySelectorAll(".trailer-btn");
    const trailerFrame = document.getElementById("trailerFrame");
    const trailerTitle = document.getElementById("trailerTitle");
    const modalElement = document.getElementById("trailerModal");
    const trailerModal = new bootstrap.Modal(modalElement);

    trailerButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            const link = this.dataset.trailer;
            const tenPhim = this.dataset.tenphim;

            trailerTitle.textContent = tenPhim;
            trailerFrame.src = link.includes("youtube")
                ? link.replace("watch?v=", "embed/") + "?autoplay=1"
                : link;

            trailerModal.show();
        });
    });

    // Khi đóng modal thì dừng video
    modalElement.addEventListener("hidden.bs.modal", () => {
        trailerFrame.src = "";
    });
});
