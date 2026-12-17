
<footer class="tgsx-footer">

    <div class="tgsx-footer-left">
        <strong>TIỂU ĐOÀN 906 - LỮ ĐOÀN 88</strong>
        <span>Hệ thống quản lý tăng gia sản xuất</span>
    </div>

    <div class="tgsx-footer-center">
        © {{ date('Y') }} - Phần mềm chuyển đổi số
    </div>

    <div class="tgsx-footer-right">
        Phiên bản 1.0.0
    </div>

</footer>

<style>
    .tgsx-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 16px 24px;
        background: #ffffff;
        border-top: 2px solid #b49a54;
        color: #778278;
        font-size: 12px;
        margin-top: auto;
    }

    .tgsx-footer-left {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .tgsx-footer-left strong {
        color: #344b35;
        font-size: 12px;
        font-weight: 700;
    }

    .tgsx-footer-center {
        text-align: center;
    }

    .tgsx-footer-right {
        background: #edf2eb;
        color: #344b35;
        padding: 6px 12px;
        border-radius: 5px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .tgsx-footer {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
