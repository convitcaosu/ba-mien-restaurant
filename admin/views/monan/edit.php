<?php

// Đặt tiêu đề trang
$page_title = 'Thêm món ăn';

include 'views/layouts/header.php';
?>
<style>
  /* Form Container Styles */
.form-container {
    padding: 32px;
    max-width: 1280px;
    margin: 0 auto;
    background-color: #f9fafb;
    min-height: 100vh;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 16px;
}

.form-title {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    letter-spacing: -0.5px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.back-link:hover {
    background-color: #f3f4f6;
    color: #1f2937;
    transform: translateY(-2px);
}

.back-link i {
    font-size: 14px;
}

/* Alert Styles */
.alert {
    padding: 16px 24px;
    border-radius: 12px;
    margin-bottom: 32px;
    font-size: 16px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-success {
    background: linear-gradient(145deg, #d1fae5, #a7f3d0);
    border: 1px solid #10b981;
    color: #065f46;
}

.alert-error {
    background: linear-gradient(145deg, #fee2e2, #fecaca);
    border: 1px solid #ef4444;
    color: #991b1b;
}

/* Form Card Styles */
.form-card {
    background: linear-gradient(145deg, #ffffff, #f1f5f9);
    border-radius: 16px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
    padding: 32px;
    border: 1px solid #e5e7eb;
}

/* Form Group Styles */
.form-group {
    margin-bottom: 24px;
}

.form-label {
    display: block;
    font-size: 16px;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 10px;
}

.required {
    color: #ef4444;
    font-size: 16px;
}

/* Input Styles */
.form-input {
    width: 100%;
    padding: 12px 16px;
    font-size: 16px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background-color: #ffffff;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: #dc2626;
    box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1);
}

textarea.form-input {
    min-height: 100px;
    resize: vertical;
}

/* Image Upload Styles */
.form-group img {
    border-radius: 8px;
    border: 1px dashed #d1d5db;
    padding: 8px;
    background-color: #f9fafb;
}

/* Checkbox Styles */
.form-group input[type="checkbox"] {
    width: auto;
    margin-right: 8px;
    transform: scale(1.2);
}

/* Button Styles */
.btn-primary {
    display: inline-block;
    padding: 12px 24px;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    background: linear-gradient(145deg, #dc2626, #b91c1c);
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(145deg, #b91c1c, #991b1b);
    transform: translateY(-2px);
}

.btn-primary:active {
    transform: translateY(0);
}

</style>
<div class="form-container">
    <div class="form-header">
        <h1 class="form-title">Sửa món ăn</h1>
        <a href="index.php?controller=monan&action=index" class="back-link">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="index.php?controller=monan&action=edit&id=<?= htmlspecialchars($monan['id'] ?? '') ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Tên món ăn <span class="required">*</span></label>
                <input type="text" name="ten" class="form-input" value="<?= htmlspecialchars($monan['ten'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Giá <span class="required">*</span></label>
                <input type="number" name="gia" step="1000" class="form-input" value="<?= htmlspecialchars($monan['gia'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" class="form-input" rows="3"><?= htmlspecialchars($monan['mo_ta'] ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Hình ảnh hiện tại</label>
                <?php if (!empty($monan['hinh_anh'])): ?>
                    <img src="/3mien_restaurant/user/img/<?= htmlspecialchars($monan['hinh_anh']) ?>" style="max-width: 200px; display: block; margin-bottom: 10px;">
                <?php else: ?>
                    <p>Không có hình ảnh</p>
                <?php endif; ?>
                <input type="file" name="hinh_anh" id="imageUpload" class="form-input" accept="image/*">
                <small>Chỉ chấp nhận file ảnh (JPG, JPEG, PNG, GIF) tối đa 2MB</small>
            </div>
            
            <div class="form-group">
                <label class="form-label">Danh mục <span class="required">*</span></label>
                <select name="id_danh_muc" class="form-input" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php while ($row = $danhmuc_result->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id']) ?>" <?= ($row['id'] == ($monan['id_danh_muc'] ?? '')) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['ten']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Vùng miền <span class="required">*</span></label>
                <select name="id_vung_mien" class="form-input" required>
                    <option value="">-- Chọn vùng miền --</option>
                    <?php while ($row = $vungmien_result->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id']) ?>" <?= ($row['id'] == ($monan['id_vung_mien'] ?? '')) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['ten']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tình trạng <span class="required">*</span></label>
                <select name="trang_thai" class="form-input" required>
                    <option value="con_mon" <?= (isset($monan['trang_thai']) && $monan['trang_thai'] == 'con_mon' ? 'selected' : '' )?>>Còn món</option>
                    <option value="het_mon" <?= (isset($monan['trang_thai']) && $monan['trang_thai'] == 'het_mon' ? 'selected' : '' )?>>Hết món</option>
                    <option value="tam_ngung" <?= (isset($monan['trang_thai']) && $monan['trang_thai'] == 'tam_ngung' ? 'selected' : '' )?>>Tạm ngừng</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="dac_trung" value="1" <?= (isset($monan['dac_trung']) && $monan['dac_trung']) ? 'checked' : '' ?>>
                    Món đặc trưng
                </label>
            </div>
            
            <button type="submit" class="btn-primary">Cập nhật</button>
        </form>
    </div>
</div>
<?php include 'views/layouts/footer.php'; ?>