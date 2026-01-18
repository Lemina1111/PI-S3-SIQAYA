<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>لوحة التحكم - السقاية</title>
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
  <h1>لوحة تحكم المسؤول</h1>
  <div class="cards">
    <div class="card card-soft">
      <i class="fas fa-tasks card-icon"></i>
      <div class="card-info">
        <h2>120</h2>
        <p class="card-muted">الطلبات</p>
      </div>
    </div>

    <div class="card card-blue">
      <i class="fas fa-truck card-icon"></i>
      <div class="card-info">
        <h2>80</h2>
        <p>تم التسليم</p>
      </div>
    </div>

    <div class="card card-soft">
      <i class="fas fa-exclamation-triangle card-icon"></i>
      <div class="card-info">
        <h2>15</h2>
        <p class="card-muted">عاجلة</p>
      </div>
    </div>

    <div class="card card-soft">
      <i class="fas fa-dollar-sign card-icon"></i>
      <div class="card-info">
        <h2>4500 €</h2>
        <p class="card-muted">التبرعات المجمعة</p>
      </div>
    </div>
  </div>
</div>

</body>
</html>
