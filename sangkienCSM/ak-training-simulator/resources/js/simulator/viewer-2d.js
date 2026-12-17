
document.addEventListener('DOMContentLoaded', () => {
    const parts = document.querySelectorAll('.ak2d-part');
    const grid = document.getElementById('partsGrid');
    const preview = document.getElementById('partPreview');
    const name = document.getElementById('partName');
    const description = document.getElementById('partDescription');

    let zoom = 1;

    parts.forEach((part) => {
        part.addEventListener('click', () => {
            parts.forEach(item => item.classList.remove('selected'));
            part.classList.add('selected');

            const image = part.dataset.image;
            const title = part.dataset.name;

            name.textContent = title;
            preview.innerHTML = '';

            const img = document.createElement('img');
            img.src = image;
            img.alt = title;
            preview.appendChild(img);

            description.textContent =
                'Hình ảnh nhận diện: ' + title +
                '. Nội dung chú thích chi tiết sẽ được bổ sung theo tài liệu huấn luyện được phê duyệt.';
        });
    });

    document.getElementById('zoomIn').addEventListener('click', () => {
        zoom = Math.min(zoom + 0.1, 1.8);
        grid.style.transform = `scale(${zoom})`;
    });

    document.getElementById('zoomOut').addEventListener('click', () => {
        zoom = Math.max(zoom - 0.1, 0.6);
        grid.style.transform = `scale(${zoom})`;
    });

    document.getElementById('zoomReset').addEventListener('click', () => {
        zoom = 1;
        grid.style.transform = 'scale(1)';
    });

    document.getElementById('closePreview').addEventListener('click', () => {
        parts.forEach(item => item.classList.remove('selected'));
        name.textContent = 'Chọn một hình ảnh';
        preview.innerHTML = '<span>Chưa chọn chi tiết</span>';
        description.textContent =
            'Nhấn vào từng hình ảnh để xem ảnh phóng to và thông tin nhận diện.';
    });
});
