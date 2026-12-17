<script>
    document.getElementById('searchTable').addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        document.querySelectorAll('#tgsxTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });

document.addEventListener('DOMContentLoaded', function () {

    const price = document.getElementById('price');

    const qtyChi = document.querySelector('[name="qty_chi"]');
    const qtyNhap = document.querySelector('[name="qty_nhap"]');
    const qtyKhac = document.querySelector('[name="qty_khac"]');

    const amountChi = document.getElementById('amount_chi_display');
    const amountNhap = document.getElementById('amount_nhap_display');
    const amountKhac = document.getElementById('amount_khac_display');
    const profitDisplay = document.getElementById('profit_display');

    const formatMoney = value =>
        Math.round(value).toLocaleString('vi-VN') + ' đồng';

    function getNumber(element) {
        return parseFloat(element?.value) || 0;
    }

    function calculate() {
        // Đơn giá nhập theo nghìn đồng.
        const donGia = getNumber(price) * 1000;

        const chi = donGia * getNumber(qtyChi);
        const nhap = donGia * getNumber(qtyNhap);
        const khac = donGia * getNumber(qtyKhac);

        // K = H + J - F.
        const lai = nhap + khac - chi;

        amountChi.value = Math.round(chi).toLocaleString('vi-VN');
        amountNhap.value = Math.round(nhap).toLocaleString('vi-VN');
        amountKhac.value = Math.round(khac).toLocaleString('vi-VN');

        profitDisplay.textContent = formatMoney(lai);

        // Lãi dương: xanh; lãi âm: đỏ.
        profitDisplay.style.color = lai >= 0 ? '#287447' : '#b34b42';
    }

    [price, qtyChi, qtyNhap, qtyKhac].forEach(element => {
        if (element) {
            element.addEventListener('input', calculate);
        }
    });

    calculate();
});
</script>
