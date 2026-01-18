<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>المالية - الإدارة</title>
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
  <h1>المتابعة المالية</h1>
  <div class="finance-actions">
    <button class="btn btn-export">📄 تصدير PDF</button>
    <button class="btn btn-export">📊 تصدير Excel</button>
  </div>

  <table>
    <tr>
      <th>المتبرع</th>
      <th>الحملة</th>
      <th>المبلغ</th>
      <th>متخفي</th>
      <th>التاريخ</th>
    </tr>
    <tr>
      <td>فاطمة</td>
      <td>المنطقة أ</td>
      <td>50 €</td>
      <td>لا</td>
      <td>02/01/2026</td>
    </tr>
  </table>
</div>

</body>
</html>
