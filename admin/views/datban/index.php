<?php include 'views/layouts/header.php'; ?>

<div class="container">
    <h2 class="title">Danh sách đặt bàn</h2>
    <?php if (isset($_SESSION['success'])): ?>
        <p class="success-message"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <p class="error-message"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
    <table class="table">
        <thead>
            <tr class="table-header">
                <th class="table-cell">ID</th>
                <th class="table-cell">Tên người đặt</th>
                <th class="table-cell">Thời gian đặt</th>
                <th class="table-cell">Thời gian dự kiến</th>
                <th class="table-cell">Số người</th>
                <th class="table-cell">Ghi chú</th>
                <th class="table-cell">Trạng thái</th>
                <th class="table-cell">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($datbans as $row): ?>
            <tr class="table-row">
                <td class="table-cell"><?= $row['id'] ?></td>
                <td class="table-cell"><?= htmlspecialchars($row['ten_nguoi_dat'] ?? '') ?></td>
                <td class="table-cell"><?= $row['thoi_gian_dat'] ?></td>
                <td class="table-cell"><?= $row['thoi_gian_du_kien'] ?></td>
                <td class="table-cell"><?= $row['so_nguoi'] ?></td>
                <td class="table-cell"><?= htmlspecialchars($row['ghi_chu'] ?? '') ?></td>
                <td class="table-cell"><?= $row['trang_thai'] ?></td>
                <td class="table-cell">
                    <a href="index.php?controller=datban&action=edit&id=<?= $row['id'] ?>" class="edit-link">Sửa</a> |
                    <a href="index.php?controller=datban&action=delete&id=<?= $row['id'] ?>" class="delete-link" onclick="return confirm('Xóa đặt bàn này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include 'views/layouts/footer.php'; ?>

<style>
    *{
        margin:0;
        padding:0;
    }
    .container {
        margin-bottom: 96px; /* 6rem * 16px */
    }

    .title {
        font-size: 24px; /* 1.5rem * 16px */
        font-weight: bold;
        color: #333;
        margin-bottom: 16px; /* 1rem * 16px */
    }

    .success-message {
        color: #22543d;
        background-color: #f0fff4;
        border: 1px solid #c6f6d5;
        padding: 12px 16px; /* 0.75rem * 16px, 1rem * 16px */
        border-radius: 6px; /* 0.375rem * 16px */
        margin-bottom: 16px; /* 1rem * 16px */
    }

    .error-message {
        color: #741a1a;
        background-color: #fff5f5;
        border: 1px solid #fed7d7;
        padding: 12px 16px; /* 0.75rem * 16px, 1rem * 16px */
        border-radius: 6px; /* 0.375rem * 16px */
        margin-bottom: 16px; /* 1rem * 16px */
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
        border: 1px solid #e5e7eb;
    }

    .table-row {
        transition: background-color 0.2s;
    }

    .table-row:hover {
        background-color: #f9fafb;
    }

    .edit-link {
        color: #3b82f6;
        text-decoration: none;
        margin-right: 8px; /* 0.5rem * 16px */
    }

    .delete-link {
        color: #ef4444;
        text-decoration: none;
    }

    .edit-link:hover, .delete-link:hover {
        text-decoration: underline;
    }
</style>