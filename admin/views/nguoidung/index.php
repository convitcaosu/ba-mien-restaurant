<?php include 'views/layouts/header.php'; ?>
<div class="space-y-4">
    <div class="flex justify-between items-center flex-wrap gap-2">
        <h3 class="title"><?php echo $page_title ?? 'Người dùng'; ?></h3>
        <a href="index.php?controller=nguoidung&action=create" class="add-button">Thêm người dùng</a>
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
                    <th class="table-cell">Tên đăng nhập</th>
                    <th class="table-cell">Họ tên</th>
                    <th class="table-cell">Email</th>
                    <th class="table-cell">SĐT</th>
                    <th class="table-cell">Địa chỉ</th>
                    <th class="table-cell">Vai trò</th>
                    <th class="table-cell">Trạng thái</th>
                    <th class="table-cell">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nguoidungs as $nguoidung): ?>
                <tr class="table-row">
                    <td class="table-cell"><?php echo $nguoidung['id']; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['ten_dang_nhap'] ?? ''; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['ho_ten'] ?? ''; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['email'] ?? ''; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['so_dien_thoai'] ?? ''; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['dia_chi'] ?? ''; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['vai_tro'] ?? 'khach_hang'; ?></td>
                    <td class="table-cell"><?php echo $nguoidung['trang_thai'] ? 'Hoạt động' : 'Ngưng hoạt động'; ?></td>
                    <td class="table-cell">
                        <a href="index.php?controller=nguoidung&action=edit&id=<?php echo $nguoidung['id']; ?>" class="edit-link">Sửa</a>
                        <a href="index.php?controller=nguoidung&action=delete&id=<?php echo $nguoidung['id']; ?>" class="delete-link" onclick="return confirm('Bạn có chắc muốn xóa?');">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'views/layouts/footer.php'; ?>

<style>
    .space-y-4 {
        margin-bottom: 64px; /* 4rem * 16px */
        max-width: 100%;
        padding: 0 10px; /* Thêm padding nhỏ để tránh dính lề */
    }

    .flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap; /* Cho phép xuống dòng */
        gap: 10px; /* Khoảng cách giữa các phần tử */
    }

    .title {
        font-size: 18px; /* 1.125rem * 16px */
        font-weight: 600;
        color: #1a202c;
        margin: 0;
    }

    .add-button {
        padding: 6px 12px; /* Giảm padding để gọn hơn */
        background-color: #dc2626;
        color: white;
        border: none;
        border-radius: 4px; /* 0.25rem * 16px */
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .add-button:hover {
        background-color: #b91c1c;
    }

    .success-message {
        margin-bottom: 12px; /* Giảm margin */
        background-color: #f0fff4;
        border: 1px solid #c6f6d5;
        color: #22543d;
        padding: 8px 12px; /* Giảm padding */
        border-radius: 4px; /* Giảm radius */
        text-align: center;
        font-size: 14px;
    }

    .error-message {
        margin-bottom: 12px; /* Giảm margin */
        background-color: #fff5f5;
        border: 1px solid #fed7d7;
        color: #741a1a;
        padding: 8px 12px; /* Giảm padding */
        border-radius: 4px; /* Giảm radius */
        text-align: center;
        font-size: 14px;
    }

    .form-container {
        background-color: #ffffff;
        border-radius: 4px; /* Giảm radius */
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); /* Giảm shadow */
        border: 1px solid #e5e7eb;
        padding: 16px; /* Giảm padding */
        overflow-x: auto; /* Thêm cuộn ngang nếu cần */
    }

    .table {
        width: 100%;
        min-width: 800px; /* Đảm bảo bảng có chiều rộng tối thiểu */
        border-collapse: collapse;
        text-align: left;
        font-size: 14px; /* Giảm kích thước chữ */
    }

    .table-header {
        background-color: #f3f4f6;
    }

    .table-cell {
        padding: 8px; /* Giảm padding */
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap; /* Ngăn ngắt dòng */
    }

    .table-row {
        transition: background-color 0.2s;
    }

    .table-row:hover {
        background-color: #f9fafb;
    }

    .edit-link {
        color: #3182ce;
        text-decoration: none;
        margin-right: 6px; /* Giảm margin */
    }

    .delete-link {
        color: #e53e3e;
        text-decoration: none;
    }

    .edit-link:hover, .delete-link:hover {
        text-decoration: underline;
    }

</style>