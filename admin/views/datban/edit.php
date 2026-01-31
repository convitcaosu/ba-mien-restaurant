<?php include 'views/layouts/header.php'; ?>

<div class="container">

    <form method="post" class="form">
        <div class="form-group">
            <label class="form-label">Tên người đặt: <input type="text" name="ten_nguoi_dat" value="<?= htmlspecialchars($datban['ten_nguoi_dat'] ?? '') ?>" required></label>
        </div>
        <div class="form-group">
            <label class="form-label">Số người: <input type="number" name="so_nguoi" value="<?= $datban['so_nguoi'] ?? 1 ?>" min="1" required></label>
        </div>
        <div class="form-group">
            <label class="form-label">Thời gian đặt: <input type="datetime-local" name="thoi_gian_dat" value="<?= date('Y-m-d\TH:i', strtotime($datban['thoi_gian_dat'] ?? '')) ?>" required></label>
        </div>
        <div class="form-group">
            <label class="form-label">Thời gian dự kiến: <input type="datetime-local" name="thoi_gian_du_kien" value="<?= date('Y-m-d\TH:i', strtotime($datban['thoi_gian_du_kien'] ?? '')) ?>" required></label>
        </div>
        <div class="form-group">
            <label class="form-label">Ghi chú: <textarea name="ghi_chu"><?= htmlspecialchars($datban['ghi_chu'] ?? '') ?></textarea></label>
        </div>
        <div class="form-group">
            <label class="form-label">Trạng thái:
                <select name="trang_thai" class="form-select">
                    <option value="cho_xac_nhan" <?= ($datban['trang_thai'] ?? 'cho_xac_nhan') == 'cho_xac_nhan' ? 'selected' : '' ?>>Chờ xác nhận</option>
                    <option value="da_xac_nhan" <?= ($datban['trang_thai'] ?? 'cho_xac_nhan') == 'da_xac_nhan' ? 'selected' : '' ?>>Đã xác nhận</option>
                    <option value="da_huy" <?= ($datban['trang_thai'] ?? 'cho_xac_nhan') == 'da_huy' ? 'selected' : '' ?>>Đã hủy</option>
                </select>
            </label>
        </div>
        <div class="form-actions">
            <button type="submit" class="submit-button">Cập nhật</button>
            <a href="index.php?controller=datban&action=index" class="back-button">Quay lại</a>
        </div>
    </form>
</div>
<?php include 'views/layouts/footer.php'; ?>

<style>
    .container {
        max-width: 100%;
        margin: 0 auto;
    }
    .add-button {
        padding: 10px 20px;
        background-color: #dc2626;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
        display: inline-block;
    }

    .add-button:hover {
        background-color: #b91c1c;
    }

    .form {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        padding: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 16px;
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 8px;
    }

    .form-select {
        width: 100%;
        padding: 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .submit-button {
        padding: 12px 24px;
        background-color: #2b6cb0;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .submit-button:hover {
        background-color: #2c5282;
    }

    .back-button {
        padding: 12px 24px;
        background-color: #718096;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .back-button:hover {
        background-color: #4a5568;
    }

    input[type="text"],
    input[type="number"],
    input[type="datetime-local"],
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        box-sizing: border-box;
        font-size: 14px;
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    /* Responsive design */
    @media (max-width: 640px) {
        .top-section {
            flex-direction: column;
            gap: 16px;
        }

        .form-actions {
            flex-direction: column;
        }

        .submit-button,
        .back-button {
            width: 100%;
        }
    }
</style>