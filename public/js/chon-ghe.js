document.addEventListener('DOMContentLoaded', function() {
    const seats = document.querySelectorAll('.seat.available');
    const list = document.getElementById('listGheChon');
    const soLuong = document.getElementById('soLuong');
    const tongTien = document.getElementById('tongTien');
    const inputGhe = document.getElementById('gheDaChon');
    const inputTien = document.getElementById('tongTienInput');
    const btnThanhToan = document.querySelector('#formDatVe button[type="submit"]');

    let gheChon = [];
    let tong = 0;

    // 🚫 Mặc định vô hiệu hóa nút thanh toán khi chưa chọn ghế
    btnThanhToan.disabled = true;
    btnThanhToan.classList.add('btn-secondary');
    btnThanhToan.classList.remove('btn-primary');

    seats.forEach(seat => {
        seat.addEventListener('click', () => {
            const maghe = seat.dataset.maghe;
            const tenghe = seat.dataset.tenghe;
            const gia = parseFloat(seat.dataset.gia);

            if (seat.classList.contains('selected')) {
                // Bỏ chọn ghế
                seat.classList.remove('selected');
                gheChon = gheChon.filter(g => g.maghe !== maghe);
            } else {
                // Chọn ghế mới
                seat.classList.add('selected');
                gheChon.push({ maghe, tenghe, gia });
            }

            // Cập nhật thông tin bên phải
            list.innerHTML = gheChon.map(g => `<li>${g.tenghe} - ${g.gia.toLocaleString()}đ</li>`).join('');
            soLuong.textContent = gheChon.length;
            tong = gheChon.reduce((sum, g) => sum + g.gia, 0);
            tongTien.textContent = tong.toLocaleString();
            inputGhe.value = gheChon.map(g => g.maghe).join(',');
            inputTien.value = tong;

            // ✅ Kích hoạt hoặc vô hiệu hóa nút thanh toán
            if (gheChon.length > 0) {
                btnThanhToan.disabled = false;
                btnThanhToan.classList.add('btn-primary');
                btnThanhToan.classList.remove('btn-secondary');
            } else {
                btnThanhToan.disabled = true;
                btnThanhToan.classList.add('btn-secondary');
                btnThanhToan.classList.remove('btn-primary');
            }
        });
    });
});
