<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ - Nhà hàng Ba Miền</title>
    <link rel="stylesheet" href="css/lienhe.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header>
    <?php include 'include/header.php'; ?>
    </header>
    <!-- Main Content -->
    <main class="contact-main">
        <!-- Hero Section -->
        <section class="contact-hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1 class="hero-title">Liên hệ với chúng tôi</h1>
                <p class="hero-subtitle">Hãy để lại thông tin, chúng tôi sẽ liên hệ với bạn sớm nhất</p>
            </div>
        </section>

        <!-- Contact Content -->
        <section class="contact-content">
            <div class="container">
                <div class="contact-grid">
                    <!-- Contact Form -->
                    <div class="contact-form-section">
                        <div class="section-header">
                            <h2 class="section-title">Gửi tin nhắn cho chúng tôi</h2>
                            <p class="section-subtitle">Chúng tôi luôn sẵn sàng lắng nghe ý kiến của bạn</p>
                        </div>
                        
                        <form class="contact-form" id="contactForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="fullName" class="form-label">
                                        <i class="fas fa-user"></i>
                                        Họ và tên *
                                    </label>
                                    <input type="text" id="fullName" name="fullName" class="form-input" required>
                                    <span class="form-error" id="fullNameError"></span>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Email *
                                    </label>
                                    <input type="email" id="email" name="email" class="form-input" required>
                                    <span class="form-error" id="emailError"></span>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Số điện thoại
                                </label>
                                <input type="tel" id="phone" name="phone" class="form-input">
                                <span class="form-error" id="phoneError"></span>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Chủ đề
                                </label>
                                <select id="subject" name="subject" class="form-select">
                                    <option value="">Chọn chủ đề</option>
                                    <option value="reservation">Đặt bàn</option>
                                    <option value="menu">Thắc mắc về thực đơn</option>
                                    <option value="event">Tổ chức sự kiện</option>
                                    <option value="feedback">Góp ý - Phản hồi</option>
                                    <option value="other">Khác</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment"></i>
                                    Nội dung tin nhắn *
                                </label>
                                <textarea id="message" name="message" class="form-textarea" rows="6" required placeholder="Nhập nội dung tin nhắn của bạn..."></textarea>
                                <span class="form-error" id="messageError"></span>
                            </div>
                            
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane"></i>
                                Gửi tin nhắn
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="contact-info-section">
                        <div class="section-header">
                            <h2 class="section-title">Thông tin liên hệ</h2>
                            <p class="section-subtitle">Hãy đến và trải nghiệm hương vị ba miền</p>
                        </div>

                        <!-- Branch Cards -->
                        <div class="branch-cards">
                            <div class="branch-card">
                                <div class="branch-header">
                                    <h3 class="branch-name">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Chi nhánh Hà Nội
                                    </h3>
                                    <span class="branch-badge north">Miền Bắc</span>
                                </div>
                                <div class="branch-info">
                                    <p class="branch-address">
                                        <i class="fas fa-location-dot"></i>
                                        123 Phan Chu Trinh, Hoàn Kiếm, Hà Nội
                                    </p>
                                    <p class="branch-phone">
                                        <i class="fas fa-phone"></i>
                                        024 3123 4567
                                    </p>
                                    <p class="branch-hours">
                                        <i class="fas fa-clock"></i>
                                        10:00 - 22:00 (Hàng ngày)
                                    </p>
                                </div>
                            </div>

                            <div class="branch-card">
                                <div class="branch-header">
                                    <h3 class="branch-name">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Chi nhánh TP.HCM
                                    </h3>
                                    <span class="branch-badge south">Miền Nam</span>
                                </div>
                                <div class="branch-info">
                                    <p class="branch-address">
                                        <i class="fas fa-location-dot"></i>
                                        456 Lê Lợi, Quận 1, TP.HCM
                                    </p>
                                    <p class="branch-phone">
                                        <i class="fas fa-phone"></i>
                                        028 3456 7890
                                    </p>
                                    <p class="branch-hours">
                                        <i class="fas fa-clock"></i>
                                        10:00 - 22:00 (Hàng ngày)
                                    </p>
                                </div>
                            </div>

                            <div class="branch-card">
                                <div class="branch-header">
                                    <h3 class="branch-name">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Chi nhánh Đà Nẵng
                                    </h3>
                                    <span class="branch-badge central">Miền Trung</span>
                                </div>
                                <div class="branch-info">
                                    <p class="branch-address">
                                        <i class="fas fa-location-dot"></i>
                                        789 Trần Phú, Hải Châu, Đà Nẵng
                                    </p>
                                    <p class="branch-phone">
                                        <i class="fas fa-phone"></i>
                                        0236 789 0123
                                    </p>
                                    <p class="branch-hours">
                                        <i class="fas fa-clock"></i>
                                        10:00 - 22:00 (Hàng ngày)
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- General Contact Info -->
                        <div class="general-contact">
                            <h3 class="contact-title">Thông tin chung</h3>
                            <div class="contact-items">
                                <div class="contact-item">
                                    <i class="fas fa-envelope contact-icon"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Email</span>
                                        <span class="contact-value">info@nhahangbamien.com</span>
                                    </div>
                                </div>
                                
                                <div class="contact-item">
                                    <i class="fas fa-phone contact-icon"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Hotline</span>
                                        <span class="contact-value">1900 1234</span>
                                    </div>
                                </div>
                                
                                <div class="contact-item">
                                    <i class="fas fa-globe contact-icon"></i>
                                    <div class="contact-details">
                                        <span class="contact-label">Website</span>
                                        <span class="contact-value">www.nhahangbamien.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Media -->
                        <div class="social-media">
                            <h3 class="social-title">Kết nối với chúng tôi</h3>
                            <div class="social-links">
                                <a href="#" class="social-link facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-link instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="social-link youtube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="#" class="social-link tiktok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="container">
                <div class="section-header">
                    <h2 class="section-title">Vị trí nhà hàng</h2>
                    <p class="section-subtitle">Tìm đường đến với chúng tôi</p>
                </div>
                
                <div class="map-container">
                    <div class="map-wrapper">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.0967470394973!2d105.84117831533315!3d21.028511986010654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab9bd9861ca1%3A0xe7887f7b72ca17a9!2zSG_DoG4gS2nhur9tLCBIw6AgTuG7mWksIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1647856234567!5m2!1svi!2s"
                            width="100%" 
                            height="400" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    
                    <div class="map-info">
                        <h3 class="map-title">Chi nhánh chính - Hà Nội</h3>
                        <p class="map-description">
                            Tọa lạc tại trung tâm phố cổ Hà Nội, nhà hàng Ba Miền mang đến cho bạn 
                            không gian ẩm thực đậm chất truyền thống với hương vị đặc trưng từ ba miền.
                        </p>
                        <div class="map-features">
                            <div class="feature-item">
                                <i class="fas fa-car"></i>
                                <span>Bãi đỗ xe rộng rãi</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-wifi"></i>
                                <span>WiFi miễn phí</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-wheelchair"></i>
                                <span>Tiện nghi cho người khuyết tật</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Operating Hours -->
        <section class="hours-section">
            <div class="container">
                <div class="hours-content">
                    <div class="hours-info">
                        <h2 class="hours-title">Giờ hoạt động</h2>
                        <p class="hours-subtitle">Chúng tôi phục vụ bạn mỗi ngày trong tuần</p>
                        
                        <div class="hours-schedule">
                            <div class="schedule-item">
                                <span class="day">Thứ 2 - Thứ 6</span>
                                <span class="time">10:00 - 22:00</span>
                            </div>
                            <div class="schedule-item">
                                <span class="day">Thứ 7 - Chủ nhật</span>
                                <span class="time">09:00 - 23:00</span>
                            </div>
                            <div class="schedule-item special">
                                <span class="day">Ngày lễ, Tết</span>
                                <span class="time">09:00 - 24:00</span>
                            </div>
                        </div>
                        
                        <div class="hours-note">
                            <i class="fas fa-info-circle"></i>
                            <p>Nhà hàng nhận đặt bàn trước 30 phút. Liên hệ hotline để được tư vấn tốt nhất.</p>
                        </div>
                    </div>
                    
                    <div class="hours-visual">
                        <div class="clock-container">
                            <div class="clock">
                                <div class="clock-face">
                                    <div class="clock-hand hour-hand"></div>
                                    <div class="clock-hand minute-hand"></div>
                                    <div class="clock-center"></div>
                                </div>
                            </div>
                            <p class="current-status">
                                <span class="status-indicator open"></span>
                                Đang mở cửa
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Form validation and submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            document.querySelectorAll('.form-error').forEach(error => error.textContent = '');
            
            let isValid = true;
            
            // Validate full name
            const fullName = document.getElementById('fullName').value.trim();
            if (!fullName) {
                document.getElementById('fullNameError').textContent = 'Vui lòng nhập họ tên';
                isValid = false;
            }
            
            // Validate email
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email) {
                document.getElementById('emailError').textContent = 'Vui lòng nhập email';
                isValid = false;
            } else if (!emailRegex.test(email)) {
                document.getElementById('emailError').textContent = 'Email không hợp lệ';
                isValid = false;
            }
            
            // Validate phone (optional but if provided, must be valid)
            const phone = document.getElementById('phone').value.trim();
            const phoneRegex = /^[0-9]{10,11}$/;
            if (phone && !phoneRegex.test(phone)) {
                document.getElementById('phoneError').textContent = 'Số điện thoại không hợp lệ';
                isValid = false;
            }
            
            // Validate message
            const message = document.getElementById('message').value.trim();
            if (!message) {
                document.getElementById('messageError').textContent = 'Vui lòng nhập nội dung tin nhắn';
                isValid = false;
            }
            
            if (isValid) {
                // Show success message
                const submitBtn = document.querySelector('.submit-btn');
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Đã gửi thành công!';
                submitBtn.style.background = '#10b981';
                
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.style.background = '';
                    this.reset();
                }, 3000);
            }
        });

        // Update clock
        function updateClock() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            
            const hourHand = document.querySelector('.hour-hand');
            const minuteHand = document.querySelector('.minute-hand');
            
            const hourDegree = (hours % 12) * 30 + minutes * 0.5;
            const minuteDegree = minutes * 6;
            
            hourHand.style.transform = `rotate(${hourDegree}deg)`;
            minuteHand.style.transform = `rotate(${minuteDegree}deg)`;
            
            // Update status
            const statusIndicator = document.querySelector('.status-indicator');
            const statusText = document.querySelector('.current-status');
            
            if (hours >= 10 && hours < 22) {
                statusIndicator.className = 'status-indicator open';
                statusText.innerHTML = '<span class="status-indicator open"></span>Đang mở cửa';
            } else {
                statusIndicator.className = 'status-indicator closed';
                statusText.innerHTML = '<span class="status-indicator closed"></span>Đã đóng cửa';
            }
        }
        
        updateClock();
        setInterval(updateClock, 60000);

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });


        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.branch-card, .contact-item, .schedule-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    </script>
    <header>
    <?php include 'include/footer.php'; ?>
    </header>
</body>
</html>