<?php include 'views/layouts/header.php'; ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <title><?= isset($page_title) ? $page_title : 'Quản lý món ăn' ?></title>
        <a href="index.php?controller=monan&action=create" class="add-button">Thêm món ăn</a>
    </div>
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
        <table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên món</th>
            <th>Giá</th>
            <th>Danh mục</th>
            <th>Vùng miền</th>
            <th>Tình trạng</th>
            <th>Đặc trưng</th>
            <th>Hình ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($monans as $monan): ?>
        <tr>
            <td><?= $monan['id'] ?></td>
            <td><?= htmlspecialchars($monan['ten']) ?></td>
            <td><?= number_format($monan['gia'], 0, ',', '.') ?>đ</td>
            <td><?= htmlspecialchars($monan['ten_danh_muc']) ?></td>
            <td><?= htmlspecialchars($monan['ten_vung_mien']) ?></td>
            <td>
                <?php 
                $status_class = '';
                switch ($monan['trang_thai']) {
                    case 'con_mon': 
                        $status_class = 'badge-success';
                        $status_text = 'Còn món';
                        break;
                    case 'het_mon': 
                        $status_class = 'badge-warning';
                        $status_text = 'Hết món';
                        break;
                    case 'tam_ngung': 
                        $status_class = 'badge-danger';
                        $status_text = 'Tạm ngừng';
                        break;
                    default: 
                        $status_class = 'badge-secondary';
                        $status_text = 'Không xác định';
                }
                ?>
                <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
            </td>
            <td>
                <?= $monan['dac_trung'] ? '<i class="fas fa-star text-warning"></i>' : '' ?>
            </td>
            <td>
                <?php if (!empty($monan['hinh_anh'])): ?>
                    <img src="3mien_restaurant/user/img/<?= htmlspecialchars($monan['hinh_anh']) ?>" style="max-width: 50px;">
                <?php endif; ?>
            </td>
            <td>
                <a href="index.php?controller=monan&action=edit&id=<?= $monan['id'] ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="index.php?controller=monan&action=delete&id=<?= $monan['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">
                    <i class="fas fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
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

    .add-button {
        padding: 8px 16px; /* 0.5rem * 16px, 1rem * 16px */
        background-color: #dc2626;
        color: white;
        border: none;
        border-radius: 4px; /* 0.25rem * 16px */
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .add-button:hover {
        background-color: #b91c1c;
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

    .table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .table-header {
        background-color: #f3f4f6;
    }

    .table-cell {
        padding: 12px; /* 0.75rem * 16px */
    }

    .table-row {
        border-bottom: 1px solid #e5e7eb;
    }

    .edit-link {
        color: #3b82f6;
        margin-right: 8px; /* 0.5rem * 16px */
        text-decoration: none;
    }

    .delete-link {
        color: #ef4444;
        text-decoration: none;
    }

    .edit-link:hover, .delete-link:hover {
        text-decoration: underline;
    }
</style>