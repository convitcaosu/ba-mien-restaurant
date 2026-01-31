<?php include 'views/layouts/header.php'; ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <title><?= isset($page_title) ? $page_title : 'Quản chi nhánh' ?></title>
        <a href="index.php?controller=chinhanh&action=create" class="add-button">Thêm chi nhánh</a>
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
                <tr class="table-header">
                    <th class="table-cell">ID</th>
                    <th class="table-cell">Tên chi nhánh</th>
                    <th class="table-cell">Địa chỉ</th>
                    <th class="table-cell">Số điện thoại</th>
                    <th class="table-cell">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chinhanhs as $chinhanh): ?>
                <tr class="table-row">
                    <td class="table-cell"><?php echo $chinhanh['id']; ?></td>
                    <td class="table-cell"><?php echo $chinhanh['ten']; ?></td>
                    <td class="table-cell"><?php echo $chinhanh['dia_chi']; ?></td>
                    <td class="table-cell"><?php echo $chinhanh['so_dien_thoai']; ?></td>
                    <td class="table-cell">
                        <a href="index.php?controller=chinhanh&action=edit&id=<?php echo $chinhanh['id']; ?>" class="edit-link">Sửa</a>
                        <a href="index.php?controller=chinhanh&action=delete&id=<?php echo $chinhanh['id']; ?>" class="delete-link">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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