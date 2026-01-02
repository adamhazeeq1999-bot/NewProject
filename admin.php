<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Smart Library System</title>
  <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin.css"> <!-- Panggil CSS -->
</head>
<body>
  <div class="login-container">
    <div class="school-logo">
      <img src="LogoSekolah.jpg" alt="School Logo">
    </div>

    <div class="login-header">
      <h1>Admin Panel</h1>
      <p>Urus Perpustakaan - Smart Library System</p>
    </div>

    <div class="admin-menu">
      <button class="admin-btn">📚 Borrow (Pinjaman)</button>
      <button class="admin-btn">📖 Return Book (Pemulangan)</button>
      <button class="admin-btn" onclick="window.location.href='adminManage.php'">📂 Management Book</button>
      <button class="admin-btn">💳 Payment</button>
      <button class="admin-btn">🏅 Reward System</button>
      <button class="admin-btn logout-btn">🚪 Log Out</button>
    </div>

  </div>
</body>
</html>
