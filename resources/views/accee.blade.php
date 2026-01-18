<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سقاية - مساعدة المحتاجين في موريتانيا</title>
    
    <!-- CSS local -->
    <link rel="stylesheet" href="{{ asset('Css/accee.css') }}">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome pour les icônes -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- رأس الموقع -->
    <div class="header-container">
        <div class="header-content">
            <div class="logo-section">
                <img src="{{ asset('Image/drapeauu.png') }}" alt="شعار سقاية" class="site-logo">
                <div class="site-title">
                    <h1 class="site-name">سقاية</h1>
                    <p class="site-slogan">يداً بيد لمساعدة المحتاجين في موريتانيا</p>
                </div>
            </div>
            
            <div class="nav-links">
                <a href="{{ url('/') }}" class="nav-link active"><i class="fas fa-home"></i> الرئيسية</a>
                <a href="#" class="nav-link"><i class="fas fa-hand-holding-water"></i> مشاريعنا</a>
                <a href="#" class="nav-link"><i class="fas fa-hands-helping"></i> التبرعات</a>
                <a href="{{ url('about') }}" class="nav-link"><i class="fas fa-info-circle"></i> من نحن</a>
                <a href="{{ url('appeler') }}" class="nav-link"><i class="fas fa-phone-alt"></i> اتصل بنا</a>
                <a href="{{ url('admin-login') }}" class="nav-link admin-login-btn"><i class="fas fa-user-shield"></i> دخول إداري</a>
            </div>
        </div>
    </div>
    
    <!-- Widget فيديو -->
    <div class="video-widget" id="videoWidget">
        <video id="floatingVideo" src="{{ asset('Video/pi-video.mp4') }}" muted autoplay loop></video>
        <div class="video-control" id="videoControl">
            <i class="fas fa-volume-mute"></i>
        </div>
        <div class="video-pulse"></div>
    </div>
    
    <!-- قسم الهيرو -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">سقاية: شريان الحياة للمحتاجين في موريتانيا</h1>
            <p class="hero-subtitle">نسعى لتوفير المياه النظيفة والمساعدات الإنسانية للأسر الفقيرة والمجتمعات المحتاجة في جميع أنحاء موريتانيا. انضم إلينا في هذه المهمة الإنسانية.</p>
            <div class="cta-buttons">
                <a href="#donationSection" class="cta-button primary" id="donateNowBtn">
                    <i class="fas fa-hand-holding-usd"></i> تبرع الآن
                </a>
                <a href="{{ url('demande') }}" class="cta-button help" id="requestHelpBtn">
                    <i class="fas fa-hand-holding-heart"></i> طلب مساعدة
                </a>
            </div>
        </div>
    </section>
    
    <!-- المحتوى الرئيسي -->
    <main>
        <!-- الخدمات -->
        <section class="services-section">
            <h2 class="section-title">خدماتنا الإنسانية</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-tint"></i></div>
                    <div class="service-content">
                        <h3 class="service-title">توفير المياه النظيفة</h3>
                        <p class="service-description">نقوم بحفر الآبار وتركيب أنظمة تنقية المياه للمجتمعات المحرومة من مصادر المياه الصالحة للشرب في المناطق النائية.</p>
                        <button class="service-button">تعرف على المشروع</button>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-utensils"></i></div>
                    <div class="service-content">
                        <h3 class="service-title">سلال غذائية</h3>
                        <p class="service-description">نوزع سلال غذائية شهرية تحتوي على المواد الأساسية للأسر الفقيرة التي لا تستطيع توفير احتياجاتها الغذائية.</p>
                        <button class="service-button">ساهم في التبرع</button>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-home"></i></div>
                    <div class="service-content">
                        <h3 class="service-title">مساعدة السكن</h3>
                        <p class="service-description">نساعد في ترميم وتأثيث المنازل للأسر الفقيرة والمشردين، ونوفر المأوى للعائلات التي لا تملك مسكناً.</p>
                        <button class="service-button">شارك في المشروع</button>
                    </div>
                </div>
                
                <div class="service-card">
                    <div class="service-icon"><i class="fas fa-heartbeat"></i></div>
                    <div class="service-content">
                        <h3 class="service-title">الرعاية الصحية</h3>
                        <p class="service-description">نقدم الدعم الطبي والرعاية الصحية الأساسية للأسر المحتاجة في المناطق النائية التي تفتقر للمرافق الصحية.</p>
                        <button class="service-button">ادعم الرعاية الصحية</button>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- قسم التبرع -->
        <section class="donation-section" id="donationSection">
            <h2 class="donation-title">ساهم في إغاثة المحتاجين</h2>
            <p class="donation-description">تبرعك يساعد في إنقاذ حياة العائلات الفقيرة وتوفير المياه النظيفة والغذاء والمأوى للمحتاجين في جميع أنحاء موريتانيا.</p>
            
            <div class="donation-options">
                <div class="donation-option" data-amount="100">
                    <div class="donation-amount">100 MRU</div>
                    <div class="donation-label">تكلفة سلة غذائية</div>
                </div>
                <div class="donation-option" data-amount="500">
                    <div class="donation-amount">500 MRU</div>
                    <div class="donation-label">مساعدة أسرة لمدة شهر</div>
                </div>
                <div class="donation-option selected" data-amount="1000">
                    <div class="donation-amount">1,000 MRU</div>
                    <div class="donation-label">حفر بئر صغير</div>
                </div>
                <div class="donation-option" data-amount="5000">
                    <div class="donation-amount">5,000 MRU</div>
                    <div class="donation-label">بناء مسكن بسيط</div>
                </div>
            </div>
            
            <div class="custom-donation">
                <input type="number" id="customAmount" placeholder="المبلغ المخصص (أوقية)">
                <button class="service-button" id="customDonateBtn">تبرع بالمبلغ المخصص</button>
            </div>
        </section>
    </main>
    
    <!-- JS -->
    <script src="{{ asset('Js/accee.js') }}"></script>
</body>
</html>
