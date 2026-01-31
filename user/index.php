<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nhà Hàng 3 Miền</title>
</head>
<body>
  <header>
    <?php include 'include/header.php'; ?>
  </header>
    <style>
       * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans', 'Inter', 'Roboto', sans-serif;
            line-height: 1.6;
            color: #2d1810;
            background: #f5f2e8;
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 100px auto 0;
            padding: 40px 20px;
        }

        /* About Section Card */
        .about-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            text-align: center;
            border: 2px solid #d4c4a8;
            box-shadow: 0 4px 20px rgba(139, 69, 19, 0.1);
            backdrop-filter: blur(10px);
            font-family: 'Noto Sans', sans-serif;
        }

        .about-badge {
            background: #e7c98a;
            color: #8b4513;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
            border: 1px solid #d4c4a8;
            font-family: 'Noto Sans', sans-serif;
        }

        .about-title {
            font-size: 2.2rem;
            color: #8b4513;
            margin-bottom: 25px;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
            font-family: 'Noto Sans', sans-serif;
            letter-spacing: normal;
        }

        .about-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #2d1810;
            margin-bottom: 30px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-family: 'Noto Sans', sans-serif;
            word-spacing: normal;
        }

        .cta-button {
            background: linear-gradient(45deg, #e7c98a, #d4c4a8);
            color: #8b4513;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 3px 10px rgba(231, 201, 138, 0.3);
            border: 2px solid #d4c4a8;
            font-family: 'Noto Sans', sans-serif;
        }


        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 201, 138, 0.4);
            background: linear-gradient(45deg, #d4c4a8, #e7c98a);
        }

        /* Features Section - Sole Layout */
        .features-section {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 30px;
            border: 2px solid #d4c4a8;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.08);
            transition: all 0.3s;
            backdrop-filter: blur(5px);
        }

        .feature-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.15);
        }

        /* Alternating layout for sole effect */
        .feature-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .feature-image {
            flex: 0 0 300px;
            height: 200px;
            border-radius: 15px;
            overflow: hidden;
            border: 3px solid #d4c4a8;
            box-shadow: 0 3px 10px rgba(139, 69, 19, 0.1);
        }

        .feature-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .feature-content {
            flex: 1;
            text-align: left;
        }

        .feature-item:nth-child(even) .feature-content {
            text-align: right;
        }

        .feature-title {
            font-size: 1.4rem;
            color: #8b4513;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-subtitle {
            font-size: 1.1rem;
            color: #a0522d;
            margin-bottom: 15px;
            font-weight: 500;
            font-style: italic;
        }

        .feature-description {
            font-size: 1rem;
            color: #2d1810;
            line-height: 1.7;
        }

        /* Decorative Elements */
        .decorative-pattern {
            position: absolute;
            width: 50px;
            height: 50px;
            background: radial-gradient(circle, #d4c4a8 2px, transparent 2px);
            background-size: 15px 15px;
            opacity: 0.1;
            z-index: -1;
        }

        .pattern-1 {
            top: 10%;
            left: 5%;
            animation: float 4s ease-in-out infinite;
        }

        .pattern-2 {
            top: 50%;
            right: 8%;
            animation: float 4s ease-in-out infinite reverse;
        }

        .pattern-3 {
            bottom: 20%;
            left: 10%;
            animation: float 4s ease-in-out infinite;
            animation-delay: 2s;
        }
        /* Bamboo-style border decoration */
        .bamboo-border {
            border: 3px solid #d4c4a8;
            border-image: repeating-linear-gradient(
                45deg,
                #d4c4a8 0px,
                #d4c4a8 10px,
                #e7c98a 10px,
                #e7c98a 20px
            ) 3;
        }
    </style>
</head>
<body>
    <!-- Decorative patterns -->
    <div class="decorative-pattern pattern-1"></div>
    <div class="decorative-pattern pattern-2"></div>
    <div class="decorative-pattern pattern-3"></div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- About Section -->
        <section class="about-card">
            <div class="about-badge">Về chúng tôi</div>
            <h1 class="about-title">CƠM NIÊU 3 MIỀN – ĐẬM ĐÀ VỊ QUÊ</h1>
            <p class="about-description">
                Bằng tất cả tâm huyết, chúng tôi chắt chiu từng nguyên liệu tươi tuyển chọn để tạo nên những món ăn vừa cân bằng vừa đặc sắc.<br>
                Không gian ấm cúng của chúng tôi luôn sẵn sàng để mỗi bữa ăn của bạn không chỉ ngon miệng, mà còn là một ký ức ý nghĩa.
            </p>
            <a href="#features" class="cta-button">Tìm hiểu ngay</a>
        </section>

        <!-- Features Section - Sole Layout -->
        <section class="features-section">
            <div class="feature-item">
                <div class="feature-image">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D...000&q=80" alt="Không gian nhà hàng">
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Không gian quán</h3>
                    <h4 class="feature-subtitle">NHÀ HÀNG TIỆN LỢI CHO MỌI NHU CẦU</h4>
                    <p class="feature-description">
                        Thiết kế không gian mang đậm phong cách truyền thống Việt Nam, với những chi tiết trang trí từ tre nứa, 
                        gỗ tự nhiên tạo cảm giác ấm cúng và gần gũi. Mỗi góc quán đều thể hiện nét đẹp văn hóa ba miền.
                    </p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-image">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D...000&q=80" alt="Khách hàng đang dùng bữa">
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Điểm hẹn lý tưởng</h3>
                    <h4 class="feature-subtitle">THƯỞNG THỨC ẨM THỰC VIỆT TRUYỀN THỐNG</h4>
                    <p class="feature-description">
                        <strong>Cơm Niêu Ba Miền</strong> là điểm hẹn lý tưởng cho bạn bè thưởng thức ẩm thực Việt truyền thống. 
                        Không gian thoáng mát, phục vụ chu đáo, tạo nên những khoảnh khắc đáng nhớ bên người thân yêu.
                    </p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-image">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D...000&q=80" alt="Bữa cơm gia đình">
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Bữa cơm gia đình</h3>
                    <h4 class="feature-subtitle">ẤM CÚNG VÀ THÂN THIẾT</h4>
                    <p class="feature-description">
                        <strong>Bữa cơm gia đình</strong> tại Cơm Niêu Ba Miền thật ấm cúng. 
                        Mỗi món ăn được chế biến tỉ mỉ, đậm đà hương vị, mang lại cảm giác như đang thưởng thức bữa cơm tại nhà.
                    </p>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-image">
                    <img src="https://images.unsplash.com/photo-1551218808-94e220e084d2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D...000&q=80" alt="Ẩm thực 3 miền">
                </div>
                <div class="feature-content">
                    <h3 class="feature-title">Ẩm thực 3 miền</h3>
                    <h4 class="feature-subtitle">HƯƠNG VỊ QUÊ HƯƠNG HỘI TỤ</h4>
                    <p class="feature-description">
                        <strong>Ẩm thực 3 miền</strong> - Hương vị quê hương hội tụ trong từng món ăn.
                        Từ sự thanh đạm của miền Bắc, cay nồng miền Trung đến ngọt ngào miền Nam, 
                        tất cả đều được thể hiện một cách tinh tế và đậm đà.
                    </p>
                </div>
            </div>
        </section>
    </main>
    <?php include 'include/footer.php'?>
</body>
</html>