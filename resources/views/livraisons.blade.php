<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>التسليمات - الإدارة</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('Css/admin-style.css') }}">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
  <div class="logo">السقاية</div>
  <a href="index.html"><i class="fas fa-tachometer-alt"></i> لوحة التحكم</a>
  <a href="demandes.html"><i class="fas fa-tasks"></i> الطلبات</a>
  <a href="livraisons.html"><i class="fas fa-truck"></i> التسليمات</a>
  <a href="campagnes.html"><i class="fas fa-hand-holding-usd"></i> الحملات</a>
  <a href="finance.html"><i class="fas fa-chart-line"></i> المالية</a>
</div>

<div class="content">
  <h1>إدارة التسليمات</h1>

  <div class="filters">
    <select>
      <option>تصفية حسب الحالة</option>
      <option>قيد الانتظار</option>
      <option>في الطريق</option>
      <option>مُسلمة</option>
    </select>
    <select>
      <option>تصفية حسب السائق</option>
      <option>السائق أ</option>
      <option>السائق ب</option>
    </select>
    <button class="btn btn-filter"><i class="fas fa-filter"></i> تطبيق</button>
  </div>

  <table>
    <tr>
      <th>المرجع</th>
      <th>الطلب</th>
      <th>السائق</th>
      <th>الحالة</th>
      <th>التاريخ</th>
      <th>الإجراءات</th>
    </tr>
    <tr>
      <td>LR-001</td>
      <td>أحمد - حي السلام</td>
      <td>محمد</td>
      <td>في الطريق</td>
      <td>04/01/2026</td>
      <td>
        <button class="btn">عرض</button>
        <button class="btn secondary">وضع كمُسلم</button>
      </td>
    </tr>
  </table>

  <div class="map-placeholder">
    <p>مسارات التسليمات (نموذج)</p>
  </div>
</div>


</body>
</html>
