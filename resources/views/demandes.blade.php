<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>الطلبات - الإدارة</title>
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
  <h1>إدارة الطلبات</h1>

  <!-- Filtres -->
  <div class="filters">
    <select>
      <option>تصفية حسب الحي</option>
      <option>الحي أ</option>
      <option>الحي ب</option>
    </select>
    <select>
      <option>تصفية حسب الحالة</option>
      <option>قيد الانتظار</option>
      <option>مُعتمدة</option>
      <option>في الطريق</option>
      <option>مُسلمة</option>
    </select>
    <button class="btn btn-filter"><i class="fas fa-filter"></i> تطبيق</button>
  </div>

  <table>
    <tr>
      <th>المواطن</th>
      <th>الحي</th>
      <th>التاريخ</th>
      <th>الحالة</th>
      <th>الطوارئ</th>
      <th>الإجراءات</th>
    </tr>
    <tr>
      <td>أحمد</td>
      <td>حي السلام</td>
      <td>03/01/2026</td>
      <td>قيد الانتظار</td>
      <td>نعم</td>
      <td>
        <button class="btn btn-validate">اعتماد</button>
        <button class="btn btn-route">في الطريق</button>
        <button class="btn btn-delivered">تم التسليم</button>
      </td>
    </tr>
  </table>

  <!-- Carte géolocalisation simple -->
  <div class="map-placeholder">
    <p>خريطة الطلبات (نموذج)</p>
  </div>
</div>

</body>
</html>
