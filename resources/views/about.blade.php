<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>من نحن - سقاية</title>
    <link rel="stylesheet" href="{{asset('Css/about.css')}}">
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
                <a href="{{ url('about') }}" class="nav-link active"><i class="fas fa-info-circle"></i> من نحن</a>
                <a href="{{ url('appeler') }}" class="nav-link"><i class="fas fa-phone-alt"></i> اتصل بنا</a>
            </div>
        </div>
    </div>
    
    <!-- المحتوى الرئيسي -->
    <main>
        <!-- رأس الصفحة -->
        <div class="page-header">
            <h1 class="page-title">من نحن</h1>
            <p class="page-subtitle">مبادرة إنسانية من مواطنين موريتانيين متطوعين لتقديم العون والمساعدة للمحتاجين في جميع أنحاء موريتانيا</p>
        </div>
        
        <!-- قسم حول المبادرة -->
        <section class="initiative-section">
            <h2 class="section-title">مبادرة سقاية</h2>
            <div class="initiative-content">
                <div class="initiative-text">
                    <p>نحن مجموعة من <strong>المواطنين الموريتانيين المتطوعين</strong>، انطلقت مبادرة "سقاية" من قلب المجتمع الموريتاني، كرد فعل طبيعي تجاه المعاناة التي نراها يومياً في أحيائنا ومدننا وقرانا، حيث يعاني الكثير من أبناء شعبنا من نقص الموارد الأساسية وخاصة المياه النظيفة.</p>
                    
                    <p>بدأت المبادرة في عام 2023 كفكرة بين مجموعة من الشباب الموريتانيين الملتزمين برسالتهم الإنسانية تجاه مجتمعهم، وبتشجيع من المجتمع المحلي والمؤمنين برسالة التكافل الاجتماعي، تحولت الفكرة إلى مبادرة إنسانية متكاملة تهدف إلى تقديم المساعدة للمحتاجين في مختلف مناطق موريتانيا.</p>
                    
                    <div class="highlight-text">
                        "من القلب إلى القلب: مواطنون موريتانيون يمدون يد العون لإخوانهم"
                    </div>
                    
                    <p>نؤمن بأن كل مواطن موريتاني هو جزء من الحل لتحديات مجتمعه. من هذا المنطلق، جمعنا بين المهارات والخبرات المختلفة لأعضاء فريقنا (المتطوعين، العاملين الاجتماعيين، التقنيين، رجال الأعمال) لإنشاء منصة إلكترونية تمكننا من تنظيم جهودنا وتوصيل المساعدات للمستحقين بأكبر قدر من الكفاءة والشفافية.</p>
                    
                    <p>نعمل بكل إخلاص لتكون "سقاية" جسراً بين المحسنين والمحتاجين، ونافذة أمل لكل أسرة موريتانية تعاني من نقص الموارد الأساسية للحياة الكريمة.</p>
                </div>
                
                <div class="initiative-image">
                    <div style="text-align: center; padding: 20px;">
                        <i class="fas fa-hands-helping" style="font-size: 5rem; margin-bottom: 20px; opacity: 0.9;"></i>
                        <div>مواطنون موريتانيون</div>
                        <div>لخدمة المجتمع الموريتاني</div>
                    </div>
                </div>
            </div>
        </section>
        <!-- قسم القيم والمبادئ -->
        <section class="values-section">
            <div class="values-content">
                <h2 class="values-title">قيمنا ومبادئنا</h2>
                <p class="values-description">نعمل وفق مجموعة من القيم والمبادئ الراسخة التي توجه أعمالنا وتضمن استمراريتنا</p>
                
                <div class="values-list">
                    <div class="value-badge">
                        <i class="fas fa-hand-holding-heart"></i>
                        <span>الإنسانية أولاً</span>
                    </div>
                    <div class="value-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>الشفافية والمساءلة</span>
                    </div>
                    <div class="value-badge">
                        <i class="fas fa-balance-scale"></i>
                        <span>العدالة في التوزيع</span>
                    </div>
                    <div class="value-badge">
                        <i class="fas fa-users"></i>
                        <span>العمل الجماعي</span>
                    </div>
                    <div class="value-badge">
                        <i class="fas fa-star"></i>
                        <span>الاحترافية</span>
                    </div>
                    <div class="value-badge">
                        <i class="fas fa-heart"></i>
                        <span>التطوع والإيثار</span>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- قسم الرسالة والرؤية -->
        <section class="mission-vision-section">
            <div class="mission-card">
                <div class="card-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3 class="card-title">رسالتنا</h3>
                <div class="card-content">
                    تقديم المساعدات الإنسانية العاجلة والمستدامة للمحتاجين في موريتانيا، مع التركيز على توفير المياه النظيفة والغذاء والمأوى، من خلال عمل تطوعي منظم يقوم به مواطنون موريتانيون مخلصون لخدمة مجتمعهم.
                </div>
            </div>
            
            <div class="vision-card">
                <div class="card-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="card-title">رؤيتنا</h3>
                <div class="card-content">
                    أن تصبح "سقاية" المنصة الإنسانية الرائدة في موريتانيا التي تربط بين المحسنين والمحتاجين، وتساهم في بناء مجتمع تكافلي متعاون، خالٍ من العوز والحاجة للموارد الأساسية للحياة الكريمة.
                </div>
            </div>
        </section>
    </main>
</body>
</html>