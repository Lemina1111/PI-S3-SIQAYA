<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب مساعدة - سقاية</title>

    <link rel="stylesheet" href="{{ asset('Css/demande.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    
</head>
<body>

<div class="header-container">
    <div class="header-content">
        <div class="logo-section">
            <img src="Image/drapeauu.png" class="site-logo">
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
            <a href="{{ url('appeler) }}" class="nav-link"><i class="fas fa-phone-alt"></i> اتصل بنا</a>
        </div>
    </div>
</div>

<main>
    <div class="page-header">
        <h1 class="page-title">تقديم طلب مساعدة</h1>
        <p class="page-subtitle">
            إذا كنت من العائلات المحتاجة في موريتانيا، يمكنك تقديم طلب مساعدة هنا.
        </p>
    </div>

    <div class="request-form-container">
        <h2 class="form-title">نموذج طلب المساعدة</h2>

        <form>
            <div class="form-group">
                <label>رقم الهاتف <span class="required">*</span></label>
                <input type="tel" required placeholder="12345678">
            </div>

            <div class="form-group">
                <label>العنوان <span class="required">*</span></label>
                <input type="text" required placeholder="المدينة، الحي">
            </div>

            <div class="form-group">
                <label>وصف الحالة</label>
                <textarea rows="5"></textarea>
            </div>

            <div class="form-buttons">
                <button class="submit-button">
                    <i class="fas fa-paper-plane"></i> إرسال الطلب
                </button>
            </div>
        </form>
    </div>
</main>

<footer>
    <div class="copyright">
        © 2026 سقاية - جميع الحقوق محفوظة
    </div>
</footer>

</body>
</html>
