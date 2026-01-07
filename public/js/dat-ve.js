document.addEventListener('DOMContentLoaded', function () {
    const seatCheckboxes = document.querySelectorAll('.seat-checkbox');
    const selectedSeatsList = document.getElementById('selected-seats-list');
    const totalAmountEl = document.getElementById('total-amount');
    const submitBtn = document.getElementById('submit-btn');

    let selectedSeats = [];

    // --- Chọn ghế ---
    seatCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const label = this.nextElementSibling;
            const price = parseInt(label.dataset.gia);

            if (this.checked) {
                label.classList.add('selected');
                selectedSeats.push({ id: this.value, price });
            } else {
                label.classList.remove('selected');
                selectedSeats = selectedSeats.filter(s => s.id !== this.value);
            }

            updateSummary();
        });
    });

    // --- Cập nhật tổng tiền + ghế ---
    function updateSummary() {
        if (selectedSeats.length === 0) {
            selectedSeatsList.textContent = 'Chưa chọn ghế';
            totalAmountEl.textContent = '0';
            submitBtn.disabled = true;
        } else {
            selectedSeatsList.textContent = selectedSeats.map(s => s.id).join(', ');
            const total = selectedSeats.reduce((sum, s) => sum + s.price, 0);
            totalAmountEl.textContent = total.toLocaleString();
            submitBtn.disabled = false;
        }
    }

    // --- Chỉ hiển thị thông báo tạm thời, không gửi về server ---
    submitBtn.addEventListener('click', function (e) {
        e.preventDefault();

        if (selectedSeats.length === 0) {
            alert('Vui lòng chọn ít nhất một ghế!');
            return;
        }

        alert('Demo chọn ghế thành công (chưa kết nối backend)!');
    });
});
