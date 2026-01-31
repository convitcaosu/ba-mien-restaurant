<?php include 'views/layouts/header.php'; ?>
<div class="space-y-6">
    <title><?= isset($page_title) ? $page_title : 'Thêm chi nhánh' ?></title>
    <?php if (isset($_SESSION['success'])): 
        $chinhanh = $stmt->get_result()->fetch_assoc();?>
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
        <form method="POST" action="index.php?controller=chinhanh&action=edit&id=<?php echo $chinhanh['id']; ?>">
            <div class="form-group">
                <label class="form-label">Tên chi nhánh</label>
                <input type="text" name="ten_chi_nhanh" value="<?php echo $chinhanh['ten']; ?>" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <textarea name="dia_chi" class="form-input" rows="3" required><?php echo $chinhanh['dia_chi']; ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="so_dien_thoai" value="<?php echo $chinhanh['so_dien_thoai']; ?>" class="form-input" required>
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
        background-color: white;
        border-radius: 6px; /* 0.375rem * 16px */
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        padding: 24px; /* 1.5rem * 16px */
    }

    .form-group {
        margin-bottom: 16px; /* 1rem * 16px */
    }

    .form-label {
        display: block;
        font-size: 14px; /* 0.875rem * 16px */
        font-weight: 500;
        color: #374151;
        margin-bottom: 4px; /* 0.25rem * 16px */
    }

    .form-input {
        width: 100%;
        padding: 8px; /* 0.5rem * 16px */
        border: 1px solid #d1d5db;
        border-radius: 4px; /* 0.25rem * 16px */
        box-sizing: border-box;
    }

    .submit-button {
        width: 100%;
        padding: 8px 16px; /* 0.5rem * 16px, 1rem * 16px */
        background-color: #dc2626;
        color: white;
        border: none;
        border-radius: 4px; /* 0.25rem * 16px */
        cursor: pointer;
    }

    .submit-button:hover {
        background-color: #b91c1c;
    }
</style>