<?php
$page_title = 'Thêm món ăn';
include 'views/layouts/header.php';
?>

<style>
/* Form Styles */
.form-container {
    padding: 32px;
    max-width: 1280px;
    margin: 0 auto;
    background-color: #f9fafb;
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    padding-bottom: 16px;
    border-bottom: 2px solid #e5e7eb;
}

.form-title {
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
    letter-spacing: -0.5px;
}

.back-link {
    font-size: 16px;
    font-weight: 500;
    color: #3b82f6;
    text-decoration: none;
    transition: color 0.3s ease, transform 0.3s ease;
}

.back-link:hover {
    color: #1e40af;
    transform: translateX(-4px);
}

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

.form-card {
    background: linear-gradient(145deg, #ffffff, #f1f5f9);
    border-radius: 16px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
    padding: 32px;
    border: 1px solid #e5e7eb;
}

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

.form-input:invalid:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}

.form-input[type="number"]::-webkit-inner-spin-button,
.form-input[type="number"]::-webkit-outer-spin-button {
    opacity: 1;
}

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

/* Image preview style */
.image-preview {
    max-width: 200px;
    max-height: 200px;
    margin: 10px 0;
    display: none;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .form-container {
        padding: 16px;
    }

    .form-card {
        padding: 20px;
    }

    .form-title {
        font-size: 22px;
    }

    .form-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .back-link {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .form-input {
        padding: 10px 12px;
        font-size: 14px;
    }

    .btn-primary {
        padding: 10px 20px;
        font-size: 14px;
    }
}
</style>
<div class="form-container">
    <div class="form-header">
        <h1 class="form-title">Thêm món ăn mới</h1>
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
        <form method="POST" action="index.php?controller=monan&action=create" enctype="multipart/form-data">
            <div class="form-group">
                <label class="form-label">Tên món ăn <span class="required">*</span></label>
                <input type="text" name="ten_mon_an" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Giá <span class="required">*</span></label>
                <input type="number" name="gia" step="1000" class="form-input" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Mô tả</label>
                <textarea name="mo_ta" class="form-input" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Hình ảnh</label>
                <input type="file" name="hinh_anh" id="imageUpload" class="form-input" accept="img/">
                <small>Chỉ chấp nhận file ảnh (JPG, JPEG, PNG, GIF) tối đa 2MB</small>
                <img id="imagePreview" src="#" alt="Preview" class="image-preview">
            </div>
            
            <div class="form-group">
                <label class="form-label">Danh mục <span class="required">*</span></label>
                <select name="id_danh_muc" class="form-input" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php while ($row = $danhmuc_result->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['ten']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Vùng miền <span class="required">*</span></label>
                <select name="id_vung_mien" class="form-input" required>
                    <option value="">-- Chọn vùng miền --</option>
                    <?php while ($row = $vungmien_result->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['ten']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Tình trạng <span class="required">*</span></label>
                <select name="trang_thai" class="form-input" required>
                    <option value="con_mon">Còn món</option>
                    <option value="het_mon">Hết món</option>
                    <option value="tam_ngung">Tạm ngừng</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="dac_trung" value="1"> Món đặc trưng
                </label>
            </div>
            
            <button type="submit" class="btn-primary">Thêm mới</button>
        </form>
    </div>
</div>

<script>
// Hiển thị preview ảnh khi chọn file
document.getElementById('imageUpload').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});
</script>