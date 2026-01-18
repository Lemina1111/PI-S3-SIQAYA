<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - سقاية</title>

    <link rel="stylesheet" href="{{ asset('Css/appeler.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- رأس الموقع -->
    <div class="header-container">
        <div class="header-content">
            <div class="logo-section">
                <img src="drapeauu.png" alt="شعار سقاية" class="site-logo">
                <div class="site-title">
                    <h1 class="site-name">سقاية</h1>
                    <p class="site-slogan">يداً بيد لمساعدة المحتاجين في موريتانيا</p>
                </div>
            </div>
            
            <div class="nav-links">
                <a href="{{ url('/') }}" class="nav-link"><i class="fas fa-home"></i> الرئيسية</a>
                <a href="{{ url('#') }}" class="nav-link"><i class="fas fa-hand-holding-water"></i> مشاريعنا</a>
                <a href="{{ url('#') }}" class="nav-link"><i class="fas fa-hands-helping"></i> التبرعات</a>
                <a href="{{ url('about') }}" class="nav-link"><i class="fas fa-info-circle"></i> من نحن</a>
                <a href="{{ url('appeler') }}" class="nav-link active"><i class="fas fa-phone-alt"></i> اتصل بنا</a>
            </div>
        </div>
    </div>
    
    <!-- المحتوى الرئيسي -->
    <main>
        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1 class="page-title">اتصل بنا</h1>
            <p class="page-subtitle">نحن هنا لمساعدتك. يمكنك التواصل معنا عبر الهاتف، البريد الإلكتروني، أو زيارة مقرنا. كما يمكنك التبرع للحملات عبر الحسابات البنكية المذكورة أدناه.</p>
        </div>
        
        <!-- قسم معلومات الاتصال -->
        <section class="contact-info-section">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>عنواننا</h3>
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-building"></i>
                        <span>جامعة العلوم والتقنيات الرقمية (SUPNUM)</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-location-dot"></i>
                        <span>نواكشوط، حي الرياض، موريتانيا</span>
                    </div>
                </div>
            </div>
            
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>هاتفنا</h3>
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <a href="tel:+22212345678" class="phone-link">+222 12 34 56 78</a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-mobile-alt"></i>
                        <a href="tel:+22298765432" class="phone-link">+222 98 76 54 32</a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-fax"></i>
                        <span>+222 12 34 56 79</span>
                    </div>
                </div>
            </div>
            
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>البريد الإلكتروني</h3>
                <div class="contact-details">
                    <div class="contact-item">
                        <i class="fas fa-inbox"></i>
                        <a href="mailto:info@siqaya.org" class="email-link">info@siqaya.org</a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-comments"></i>
                        <a href="mailto:support@siqaya.org" class="email-link">support@siqaya.org</a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-hand-holding-heart"></i>
                        <a href="mailto:donations@siqaya.org" class="email-link">donations@siqaya.org</a>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- قسم الحسابات البنكية -->
        <section class="bank-accounts-section">
            <h2 class="section-title">الحسابات البنكية للتبرعات</h2>
            <p class="section-description">يمكنك التبرع للحملات الإنسانية عبر الحسابات البنكية التالية. يرجى ذكر "تبرع سقاية" في وصف التحويل.</p>
            
            <div class="bank-cards">
                <!-- حساب بنك BNIS -->
                <div class="bank-card">
                    <div class="bank-header">
                        <div class="bank-logo">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="bank-name">بنك BNIS</div>
                    </div>
                    
                    <div class="account-details">
                        <div class="account-field">
                            <div class="field-label">اسم صاحب الحساب</div>
                            <div class="field-value">
                                <span>مؤسسة سقاية الخيرية</span>
                                <button class="copy-btn" data-text="مؤسسة سقاية الخيرية">نسخ</button>
                            </div>
                        </div>
                        
                        <div class="account-field">
                            <div class="field-label">رقم الحساب</div>
                            <div class="field-value">
                                <span>MRU 123 456 789 1011</span>
                                <button class="copy-btn" data-text="MRU 123 456 789 1011">نسخ</button>
                           