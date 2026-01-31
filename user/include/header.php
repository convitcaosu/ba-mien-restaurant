<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cơm niêu 3 Miền</title>
    <link rel="stylesheet" href="css/header.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* CSS bổ sung cho giỏ hàng */
        .header-cart {
            position: relative;
            margin-left: 15px;
        }
        
        .cart-icon {
            color: white;
            font-size: 1.3rem;
            padding: 10px;
            display: flex;
            align-items: center;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .cart-icon:hover {
            color: #9e9578;
        }
        
        .cart-count {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            display: none;
        }
        
        .cart-dropdown {
            position: absolute;
            right: 0;
            top: 100%;
            width: 320px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            padding: 15px;
            display: none;
            z-index: 1001;
        }
        
        .header-cart:hover .cart-dropdown {
            display: block;
        }
        
        .cart-dropdown h3 {
            margin-top: 0;
            color: #5a2d0c;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            font-size: 1.1rem;
        }
        
        .cart-items {
            max-height: 300px;
            overflow-y: auto;
            margin: 10px 0;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        
        .cart-item-name {
            flex: 1;
            color: #333;
            font-size: 0.9rem;
        }
        
        .cart-item-price {
            color: #5a2d0c;
            font-weight: bold;
            font-size: 0.9rem;
            margin: 0 10px;
        }
        
        .cart-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            padding: 10px 0;
            border-top: 1px solid #eee;
            margin-top: 10px;
            color: #5a2d0c;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 8px;
            background: #5a2d0c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        .checkout-btn:hover {
            background: #7a4d2c;
        }
        
        .empty-cart {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<header class="navbar">
    <img src="img/logo.png" class="logo" alt="logo cơm niêu 3 miền">
    <nav>
        <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="datban.php">Đặt bàn</a></li>
            <li><a href="menu.php">Thực đơn</a></li>
            <li><a href="lienhe.php">Liên hệ</a></li>
            <li class="icon"><a href="login.php"><span>👤</span></a></li>
            <li class="header-cart">
                <a href="menu.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                </a>
                <div class="cart-dropdown">
                    <h3>Giỏ hàng</h3>
                    <div class="cart-items">
                        <div class="empty-cart">Giỏ hàng trống</div>
                    </div>
                    <div class="cart-total">
                        <span>Tổng cộng:</span>
                        <span>0đ</span>
                    </div>
                    <button class="checkout-btn" onclick="window.location.href='checkout.php'">
                        <i class="fas fa-credit-card"></i> Thanh toán
                    </button>
                </div>
            </li>
        </ul>
    </nav>
</header>

<script>
    window.addEventListener("scroll", function() {
        const navbar = document.querySelector(".navbar");
        if (window.scrollY > 100) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        } 
    });

    // Cập nhật số lượng giỏ hàng từ session
    function updateCartCount() {
        fetch('get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                const cartCount = document.querySelector('.cart-count');
                if (data.count > 0) {
                    cartCount.textContent = data.count;
                    cartCount.style.display = 'flex';
                } else {
                    cartCount.style.display = 'none';
                }
            });
    }

    // Gọi hàm khi trang tải xong
    document.addEventListener('DOMContentLoaded', updateCartCount);
</script>
</body>
</html>