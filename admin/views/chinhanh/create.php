<?php $page_title = "Thêm chi nhánh"; ?>
<?php include 'views/layouts/header.php'; ?>
<div class="space-y-6">
    <title><?= isset($page_title) ? $page_title : 'Thêm chi nhánh' ?></title>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-message">
            <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message">
            <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="index.php?controller=chinhanh&action=create">
            <div class="form-group">
                <label class="form-label">Tên chi nhánh</label>
                <input type="text" name="ten" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <textarea name="dia_chi" class="form-input" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="so_dien_thoai" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Giờ mở cửa</label>
                <input type="time" name="gio_mo_cua" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Giờ đóng cửa</label>
                <input type="time" name="gio_dong_cua" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="trang_thai" class="form-checkbox" checked>
                    <span class="checkbox-text">Đang hoạt động</span>
                </label>
            </div>
            <button type="submit" class="submit-button">Thêm</button>
        </form>
    </div>
</div>
<?php include 'views/layouts/footer.php'; ?>

<style>
    .space-y-6 {
        margin-bottom: 1.5rem;
    }

    .success-message {
        margin-bottom: 1rem;
        background-color: #f0fff4;
        border: 1px solid #c6f6d5;
        color: #22543d;
        padding: 0.75rem 1rem;
        border-radius: 0.375rem;
        text-align: center;
    }

    .error-message {
        margin-bottom: 1rem;
        background-color: #fff5f5;
        border: 1px solid #fed7d7;
        color: #741a1a;
        padding: 0.75rem 1rem;
        border-radius: 0.375rem;
        text-align: center;
    }

    .form-container {
        background-color: white;
        border-radius: 0.375rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.25rem;
    }

    .form-input {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #d1d5db;
        border-radius: 0.25rem;
        box-sizing: border-box;
    }

    .checkbox-label {
        display: inline-flex;
        align-items: center;
    }

    .form-checkbox {
        margin-right: 0.5rem;
    }

    .checkbox-text {
        margin-left: 0.5rem;
    }

    .submit-button {
        width: 100%;
        padding: 0.5rem 1rem;
        background-color: #dc2626;
        color: white;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
    }

    .submit-button:hover {
        background-color: #b91c1c;
    }
</style>