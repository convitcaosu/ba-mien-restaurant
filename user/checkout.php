<?php
session_start();
include 'include/connect_db.php';

// Kiểm tra giỏ hàng
if (empty($_SESSION['cart'])) {
    header("Location: menu.php");
    exit;
}

// Kiểm tra xem tất cả món có cùng chi nhánh không
$branch_ids = array_unique(array_column($_SESSION['cart'], 'branch_id'));
if (count($branch_ids) > 1) {
    $_SESSION['message'] = ['type' => 'error', 'text' => 'Vui lòng chỉ đặt món từ một chi nhánh'];
    header("Location: menu.php");
    exit;
}

// Lấy thông tin chi nhánh
$branch_id = $branch_ids[0];
$branch_query = "SELECT ten, dia_chi FROM CHI_NHANH WHERE id = ?";
$stmt = $conn->prepare($branch_query);
$stmt->bind_param("i", $branch_id);
$stmt->execute();
$branch = $stmt->get_result()->fetch_assoc();

// Xử lý thanh toán
if (isset($_POST['submit_order'])) {
    // Validate dữ liệu
    $customer_name = trim($_POST['customer_name']);
    $customer_phone = trim($_POST['customer_phone']);
    $customer_note = trim($_POST['customer_note']);
    
    if (empty($customer_name) || empty($customer_phone)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Vui lòng nhập đầy đủ thông tin'];
        header("Location: checkout.php");
        exit;
    }
    
    // Kiểm tra số điện thoại
    if (!preg_match('/^(03|05|07|08|09|01[2|6|8|9])+([0-9]{8})$/', $customer_phone)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Số điện thoại không hợp lệ'];
        header("Location: checkout.php");
        exit;
    }
    
    // Bắt đầu transaction
    $conn->begin_transaction();
    
    try {
        // 1. Thêm đơn hàng
        $order_query = "INSERT INTO DON_HANG (id_chi_nhanh, ten_khach_hang, sdt_khach_hang, ghi_chu, trang_thai, ngay_dat) 
                        VALUES (?, ?, ?, ?, 'cho_xac_nhan', NOW())";
        $stmt = $conn->prepare($order_query);
        $stmt->bind_param("isss", $branch_id, $customer_name, $customer_phone, $customer_note);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // 2. Thêm chi tiết đơn hàng
        $detail_query = "INSERT INTO CHI_TIET_DON_HANG (id_don_hang, id_mon_an, so_luong, gia) 
                         VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($detail_query);
        
        foreach ($_SESSION['cart'] as $item) {
            $stmt->bind_param("iiii", $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $stmt->execute();
        }
        
        // Commit transaction
        $conn->commit();
        
        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        
        // Chuyển hướng đến trang cảm ơn
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Đặt hàng thành công! Cảm ơn quý khách'];
        header("Location: order_success.php?id=$order_id");
        exit;
    } catch (Exception $e) {
        // Rollback nếu có lỗi
        $conn->rollback();
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Có lỗi xảy ra: ' . $e->getMessage()];
        header("Location: checkout.php");
        exit;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhà Hàng 3 Miền - Thanh Toán</title>
    <link rel="stylesheet" href="css/checkout.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
</head>
<body>
    <header>
        <?php include 'include/header.php'; ?>
    </header>
    
    <div class="checkout-container">
        <div class="checkout-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <div>Thông tin đơn hàng</div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div>Xác nhận đơn hàng</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div>Hoàn tất</div>
            </div>
        </div>
        
        <form method="post" class="checkout-form">
            <div class="customer-info">
                <h2><i class="fas fa-user"></i> Thông tin khách hàng</h2>
                
                <div class="form-group">
                    <label for="customer_name">Họ tên *</label>
                    <input type="text" id="customer_name" name="customer_name" required 
                           value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="customer_phone">Số điện thoại *</label>
                    <input type="tel" id="customer_phone" name="customer_phone" required 
                           value="<?php echo isset($_POST['customer_phone']) ? htmlspecialchars($_POST['customer_phone']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="customer_note">Ghi chú</label>
                    <textarea id="customer_note" name="customer_note"><?php 
                        echo isset($_POST['customer_note']) ? htmlspecialchars($_POST['customer_note']) : ''; 
                    ?></textarea>
                </div>
                
                <button type="submit" name="submit_order" class="submit-order-btn">
                    <i class="fas fa-paper-plane"></i> Đặt hàng
                </button>
            </div>
            
            <div class="order-summary">
                <h2><i class="fas fa-receipt"></i> Đơn hàng của bạn</h2>
                
                <div class="branch-info">
                    <h3><i class="fas fa-store"></i> <?php echo htmlspecialchars($branch['ten']); ?></h3>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($branch['dia_chi']); ?></p>
                </div>
                
                <div class="order-items">
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                        <div class="order-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span><?php echo number_format($subtotal, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-total">
                    <span>Tổng cộng:</span>
                    <span><?php echo number_format($total, 0, ',', '.') . 'đ'; ?></span>
                </div>
            </div>
        </form>
    </div>

    <footer class="footer">
        <?php include 'include/footer.php'; ?>
    </footer>
</body>
</html>