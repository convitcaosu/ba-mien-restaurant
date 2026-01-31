<?php include 'views/layouts/header.php'; ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="title"><?php echo $page_title ?? 'Chỉnh sửa người dùng'; ?></h3>
        <a href="index.php?controller=nguoidung&action=index" class="back-link">Quay lại danh sách</a>
    </div>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-message">
            <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message">
            <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
        </div>
    <?php endif; ?>
    <div class="form-container">
        <form method="POST" action="index.php?controller=nguoidung&action=edit&id=<?php echo htmlspecialchars($nguoidung['id'] ?? ''); ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="form-label">Tên đăng nhập <span class="required-mark">*</span></label>
                    <input type="text" name="ten_dang_nhap" value="<?php echo htmlspecialchars($nguoidung['ten_dang_nhap'] ?? ''); ?>" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
                    <input type="password" name="mat_khau" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Họ tên <span class="required-mark">*</span></label>
                    <input type="text" name="ho_ten" value="<?php echo htmlspecialchars($nguoidung['ho_ten'] ?? ''); ?>" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span class="required-mark">*</span></label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($nguoidung['email'] ?? ''); ?>" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" value="<?php echo htmlspecialchars($nguoidung['so_dien_thoai'] ?? ''); ?>" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="dia_chi" value="<?php echo htmlspecialchars($nguoidung['dia_chi'] ?? ''); ?>" class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Vai trò <span class="required-mark">*</span></label>
                    <select name="vai_tro" class="form-select" required>
                        <option value="khach_hang" <?php echo ($nguoidung['vai_tro'] ?? 'khach_hang') === 'khach_hang' ? 'selected' : ''; ?>>Khách hàng</option>
                        <option value="nhan_vien" <?php echo ($nguoidung['vai_tro'] ?? 'khach_hang') === 'nhan_vien' ? 'selected' : ''; ?>>Nhân viên</option>
                        <option value="quan_ly" <?php echo ($nguoidung['vai_tro'] ?? 'khach_hang') === 'quan_ly' ? 'selected' : ''; ?>>Quản lý</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="submit-button">Cập nhật</button>
        </form>
    </div>
</div>
<?php include 'views/layouts/footer.php'; ?>

<style>
    .space-y-6 {
        margin-bottom: 96px; /* 6rem * 16px */
    }

    .flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .title {
        font-size: 18px; /* 1.125rem * 16px */
        font-weight: 600;
        color: #1a202c;
    }

    .back-link {
        color: #3182ce;
        text-decoration: none;
        font-weight: 500;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .success-message {
        margin-bottom: 16px; /* 1rem * 16px */
        background-color: #f0fff4;
        border: 1px solid #c6f6d5;
        color: #22543d;
        padding: 12px 16px; /* 0.75rem * 16px, 1rem * 16px */
        border-radius: 6px; /* 0.375rem * 16px */
        text-align: center;
    }

    .error-message {
        margin-bottom: 16px; /* 1rem * 16px */
        background-color: #fff5f5;
        border: 1px solid #fed7d7;
        color: #741a1a;
        padding: 12px 16px; /* 0.75rem * 16px, 1rem * 16px */
        border-radius: 6px; /* 0.375rem * 16px */
        text-align: center;
    }

    .form-container {
        background-color: #ffffff;
        border-radius: 6px; /* 0.375rem * 16px */
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        padding: 24px; /* 1.5rem * 16px */
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr;
    }

    @media (min-width: 768px) {
        .grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .gap-4 {
        gap: 16px; /* 1rem * 16px */
    }

    .form-group {
        margin-bottom: 16px; /* 1rem * 16px */
    }

    .form-label {
        display: block;
        font-size: 14px; /* 0.875rem * 16px */
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 4px; /* 0.25rem * 16px */
    }

    .required-mark {
        color: #e53e3e;
    }

    .form-input {
        width: 100%;
        padding: 8px; /* 0.5rem * 16px */
        border: 1px solid #d1d5db;
        border-radius: 4px; /* 0.25rem * 16px */
        box-sizing: border-box;
        font-size: 14px;
    }

    .form-select {
        width: 100%;
        padding: 8px; /* 0.5rem * 16px */
        border: 1px solid #d1d5db;
        border-radius: 4px; /* 0.25rem * 16px */
        box-sizing: border-box;
        font-size: 14px;
    }

    .submit-button {
        padding: 8px 16px; /* 0.5rem * 16px, 1rem * 16px */
        background-color: #2b6cb0;
        color: white;
        border: none;
        border-radius: 4px; /* 0.25rem * 16px */
        cursor: pointer;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .submit-button:hover {
        background-color: #2c5282;
    }
</style>