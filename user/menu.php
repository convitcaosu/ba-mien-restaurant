<?php
session_start();
include 'include/connect_db.php';


// Xử lý giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $branch_id = intval($_POST['branch_id']);
    
    // Lấy thông tin sản phẩm từ database
    $query = "SELECT ma.id, ma.ten, ma.gia, dm.ten AS danh_muc 
              FROM MON_AN ma
              JOIN DANH_MUC dm ON ma.id_danh_muc = dm.id
              WHERE ma.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if ($product) {
        // Kiểm tra xem sản phẩm đã có trong giỏ chưa
        $found = false;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['product_id'] == $product_id && $item['branch_id'] == $branch_id) {
                    $item['quantity'] += 1;
                    $found = true;
                    break;
                }
            }
        }
        
        if (!$found) {
            // Thêm sản phẩm mới vào giỏ
            $_SESSION['cart'][] = [
                'product_id' => $product_id,
                'branch_id' => $branch_id,
                'name' => $product['ten'],
                'price' => $product['gia'],
                'category' => $product['danh_muc'],
                'quantity' => 1
            ];
        }
        
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Đã thêm sản phẩm vào giỏ hàng'];
        header("Location: menu.php?branch=" . $branch_id);
        exit;
    }
}

// Xử lý xóa sản phẩm khỏi giỏ
if (isset($_GET['remove_item'])) {
    $key = intval($_GET['remove_item']);
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Đã xóa sản phẩm khỏi giỏ hàng'];
    }
    header("Location: menu.php");
    exit;
}

// Xử lý cập nhật giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $key => $quantity) {
        $key = intval($key);
        $quantity = intval($quantity);
        if (isset($_SESSION['cart'][$key])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$key]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$key]);
            }
        }
    }
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Đã cập nhật giỏ hàng'];
    header("Location: menu.php");
    exit;
}

// Xử lý xóa toàn bộ giỏ hàng
if (isset($_GET['clear_cart'])) {
    unset($_SESSION['cart']);
    $_SESSION['message'] = ['type' => 'success', 'text' => 'Đã xóa toàn bộ giỏ hàng'];
    header("Location: menu.php");
    exit;
}

// Get branch and filters
$selected_branch = isset($_GET['branch']) ? intval($_GET['branch']) : 0;
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Get branch and filters
$selected_branch = isset($_GET['branch']) ? intval($_GET['branch']) : 0;
$search_term = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhà Hàng 3 Miền - Menu</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
</head>
<body>
    <header>
        <?php include 'include/header.php'; ?>
    </header>
    
    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message']['type']; ?>">
                <?php echo htmlspecialchars($_SESSION['message']['text']); ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <div class="control-panel">
            <form method="GET" class="filter-form" id="filterForm">
                <div class="branch-select-section">
                    <label for="branchSelect"><i class="fas fa-map-marker-alt"></i> Chọn chi nhánh:</label>
                    <select name="branch" id="branchSelect" class="branch-dropdown">
                        <option value="0">-- Chọn chi nhánh --</option>
                        <?php
                        $branches_result = $conn->query("SELECT id, ten, dia_chi FROM CHI_NHANH WHERE trang_thai = 1");
                        while ($branch = $branches_result->fetch_assoc()) {
                            $selected = ($selected_branch == $branch['id']) ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($branch['id']) . "' $selected>" . htmlspecialchars($branch['ten']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="search-section">
                    <div class="search-bar">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" name="search" placeholder="Tìm kiếm tên món..." class="search-input" value="<?php echo htmlspecialchars($search_term); ?>">
                    </div>
                    <select name="category" class="category-dropdown">
                        <option value="0">Tất cả danh mục</option>
                        <?php
                        $categories_result = $conn->query("SELECT id, ten FROM DANH_MUC ORDER BY ten");
                        while ($cat = $categories_result->fetch_assoc()) {
                            $selected = ($category_filter == $cat['id']) ? 'selected' : '';
                            echo "<option value='" . htmlspecialchars($cat['id']) . "' $selected>" . htmlspecialchars($cat['ten']) . "</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i> Tìm kiếm</button>
                </div>
            </form>
        </div>

        <div class="main-content">
            <div class="products-section">
                <?php if ($selected_branch > 0): ?>
                    <?php
                    $branch_info_query = "SELECT ten, dia_chi FROM CHI_NHANH WHERE id = ?";
                    $stmt = $conn->prepare($branch_info_query);
                    $stmt->bind_param("i", $selected_branch);
                    $stmt->execute();
                    $branch_info = $stmt->get_result()->fetch_assoc();
                    ?>

                    <div class="branch-info">
                        <h2><i class="fas fa-store"></i> <?php echo htmlspecialchars($branch_info['ten']); ?></h2>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($branch_info['dia_chi']); ?></p>
                    </div>

                    <?php
                    $query = "SELECT ma.id, ma.ten, ma.mo_ta, ma.gia, ma.hinh_anh, ma.dac_trung,
                              dm.ten AS danh_muc, vm.ten AS vung_mien,
                              COALESCE(macn.tinh_trang, 'het_mon') AS tinh_trang
                              FROM MON_AN ma
                              JOIN DANH_MUC dm ON ma.id_danh_muc = dm.id
                              JOIN VUNG_MIEN vm ON ma.id_vung_mien = vm.id
                              LEFT JOIN MON_AN_CHI_NHANH macn ON ma.id = macn.id_mon_an AND macn.id_chi_nhanh = ?
                              WHERE ma.trang_thai = 'con_mon'";
                    $params = [$selected_branch];
                    $types = "i";

                    if (!empty($search_term)) {
                        $query .= " AND ma.ten LIKE ?";
                        $params[] = "%$search_term%";
                        $types .= "s";
                    }
                    if ($category_filter > 0) {
                        $query .= " AND ma.id_danh_muc = ?";
                        $params[] = $category_filter;
                        $types .= "i";
                    }
                    $query .= " ORDER BY ma.ten ASC";

                    $stmt = $conn->prepare($query);
                    $stmt->bind_param($types, ...$params);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    ?>

                    <div class="products-grid">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($product = $result->fetch_assoc()): ?>
                                <div class="product-card" data-product-id="<?php echo htmlspecialchars($product['id']); ?>">
                                    <div class="product-image">
                                        <img src="img/<?php echo htmlspecialchars($product['hinh_anh'] ?? 'default.jpg'); ?>" 
                                             alt="<?php echo htmlspecialchars($product['ten']); ?>"
                                             onerror="this.src='img/default.jpg'">
                                        <?php if ($product['dac_trung']): ?>
                                            <div class="specialty-badge">
                                                <i class="fas fa-star"></i> Đặc trưng
                                            </div>
                                        <?php endif; ?>
                                        <div class="region-badge">
                                            <?php echo htmlspecialchars($product['vung_mien']); ?>
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="product-name"><?php echo htmlspecialchars($product['ten']); ?></h3>
                                        <p class="product-description"><?php echo htmlspecialchars($product['mo_ta']); ?></p>
                                        <div class="product-category"><?php echo htmlspecialchars($product['danh_muc']); ?></div>
                                        <div class="product-status <?php echo $product['tinh_trang'] === 'con_mon' ? 'available' : 'unavailable'; ?>">
                                            <i class="fas fa-<?php echo $product['tinh_trang'] === 'con_mon' ? 'check-circle' : 'times-circle'; ?>"></i>
                                            <?php echo $product['tinh_trang'] === 'con_mon' ? 'Còn món' : 'Hết món'; ?>
                                        </div>
                                        <div class="product-footer">
                                            <span class="product-price">
                                                <?php echo $product['gia'] ? number_format($product['gia'], 0, ',', '.') . 'đ' : 'Liên hệ'; ?>
                                            </span>
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="hidden" name="branch_id" value="<?php echo $selected_branch; ?>">
                                                <button type="submit" name="add_to_cart" class="add-to-cart-btn">
                                                    <i class="fas fa-plus"></i> Thêm vào giỏ
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="no-products">
                                <i class="fas fa-search"></i>
                                <h3>Không tìm thấy sản phẩm</h3>
                                <p>Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="select-branch-message">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Vui lòng chọn chi nhánh</h3>
                        <p>Chọn chi nhánh để xem danh sách sản phẩm có sẵn</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Giỏ hàng -->
            <div class="cart-sidebar">
                <h3><i class="fas fa-shopping-cart"></i> Giỏ hàng</h3>
                
                <?php if (!empty($_SESSION['cart'])): ?>
                    <form method="post" action="">
                        <ul class="cart-items">
                            <?php 
                            $total = 0;
                            foreach ($_SESSION['cart'] as $key => $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            ?>
                                <li class="cart-item">
                                    <div class="cart-item-info">
                                        <span class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                        <span class="cart-item-category"><?php echo htmlspecialchars($item['category']); ?></span>
                                        <span class="cart-item-price"><?php echo number_format($item['price'], 0, ',', '.') . 'đ'; ?></span>
                                    </div>
                                    <div class="cart-item-controls">
                                        <input type="number" name="quantity[<?php echo $key; ?>]" 
                                               value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                        <a href="?remove_item=<?php echo $key; ?>" class="remove-item" title="Xóa">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="cart-total">
                            <span>Tổng cộng:</span>
                            <span><?php echo number_format($total, 0, ',', '.') . 'đ'; ?></span>
                        </div>
                        
                        <div class="cart-actions">
                            <button type="submit" name="update_cart" class="update-cart-btn">
                                <i class="fas fa-sync-alt"></i> Cập nhật
                            </button>
                            <a href="?clear_cart" class="clear-cart-btn">
                                <i class="fas fa-trash"></i> Xóa giỏ
                            </a>
                            <a href="checkout.php" class="checkout-btn">
                                <i class="fas fa-credit-card"></i> Thanh toán
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="empty-cart">
                        <i class="fas fa-shopping-basket"></i>
                        <p>Giỏ hàng trống</p>
                        <a href="menu.php" class="add-to-cart-btn" style="margin-top: 15px; display: inline-block;">
                            <i class="fas fa-utensils"></i> Tiếp tục mua hàng
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="footer">
        <?php include 'include/footer.php'; ?>
    </footer>

    <script>
        // Xử lý filter form
        document.getElementById('branchSelect').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
        
        document.querySelector('.category-dropdown').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        // Tự động ẩn thông báo sau 5 giây
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>