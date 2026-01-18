<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>الحملات - الإدارة</title>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('Css/admin-style.css') }}">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
  <div class="logo">السقاية</div>
  <a href="{{ url('index') }}"><i class="fas fa-tachometer-alt"></i> لوحة التحكم</a>
  <a href="{{ url('demandes') }}"><i class="fas fa-tasks"></i> الطلبات</a>
  <a href="{{ url('livraisons') }}"><i class="fas fa-truck"></i> التسليمات</a>
  <a href="{{ url('campagnes') }}"><i class="fas fa-hand-holding-usd"></i> الحملات</a>
  <a href="{{ url('finance') }}"><i class="fas fa-chart-line"></i> المالية</a>
</div>

<div class="content">
  <h1>إدارة حملات التبرع</h1>
  <button class="btn btn-create">+ إنشاء حملة</button>

  <table>
    <tr>
      <th>الاسم</th>
      <th>الوصف</th>
      <th>الهدف</th>
      <th>المحصل</th>
      <th>الطوارئ</th>
      <th>الحالة</th>
      <th>الإجراءات</th>
    </tr>
    <tr>
      <td>المنطقة أ - طارئ</td>
      <td>توزيع المياه</td>
      <td>5000 €</td>
      <td>3200 €</td>
      <td>نعم</td>
      <td>نشطة</td>
      <td>
        <button class="btn btn-edit">تعديل</button>
        <button class="btn btn-close">إغلاق</button>
      </td>
    </tr>
  </table>
</div>

</body>
</html>
