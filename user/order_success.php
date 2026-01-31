<?php
session_start();
include 'include/connect_db.php';

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy thông tin đơn hàng
$order_query = "SELECT dh.*, cn.ten AS ten_chi_nhanh, cn.dia_chi 
                FROM DON_HANG dh
                JOIN CHI_NHANH cn ON dh.id_chi_nhanh = cn.id
                WHERE dh.id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Lấy chi tiết đơn hàng
$details_query = "SELECT ct.*, ma.ten AS ten_mon
                  FROM CHI_TIET_DON_HANG ct
                  JOIN MON_AN ma ON ct.id_mon_an = ma.id
                  WHERE ct.id_don_hang = ?";
$stmt = $conn->prepare($details_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhà Hàng 3 Miền - Đặt Hàng Thành Công</title>
    <link rel="stylesheet" href="css/order_success">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
</head>
<body>
    <header>
        <?php include 'include/header.php'; ?>
    </header>
    
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>Đặt Hàng Thành Công!</h1>
        <p>Cảm ơn bạn đã đặt hàng tại Nhà Hàng 3 Miền</p>
        <p>Mã đơn hàng của bạn: <strong>#<?php echo $order_id; ?></strong></p>
        
        <?php if ($order): ?>
            <div class="order-details">
                <h3><i class="fas fa-receipt"></i> Thông tin đơn hàng</h3>
                
                <p><strong>Khách hàng:</strong> <?php echo htmlspecialchars($order['ten_khach_hang']); ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['sdt_khach_hang']); ?></p>
                <p><strong>Chi nhánh:</strong> <?php echo htmlspecialchars($order['ten_chi_nhanh']); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['dia_chi']); ?></p>
                
                <h4>Các món đã đặt:</h4>
                <?php 
                $total = 0;
                foreach ($details as $item): 
                    $subtotal = $item['gia'] * $item['so_luong'];
                    $total += $subtotal;
                ?>
                    <div class="order-item">
                        <span><?php echo htmlspecialchars($item['ten_mon']); ?> x <?php echo $item['so_luong']; ?></span>
                        <span><?php echo number_format($subtotal, 0, ',', '.') . 'đ'; ?></span>
                    </div>
                <?php endforeach; ?>
                
                <div class="order-total">
                    <span>Tổng cộng:</span>
                    <span><?php echo number_format($total, 0, ',', '.') . 'đ'; ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <a href="menu.php" class="back-to-menu">
            <i class="fas fa-utensils"></i> Quay lại menu
        </a>
    </div>

    <footer class="footer">
        <?php include 'include/footer.php'; ?>
    </footer>
</body>
</html>