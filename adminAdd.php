<?php 
session_start();

// Pastikan array rekod wujud
if (!isset($_SESSION['records'])) {
    $_SESSION['records'] = [];
}

// Bila form tambah rekod disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nama'])) {
    // Selaraskan kunci supaya konsisten dengan report
    $newRecord = [
        "nama"          => htmlspecialchars($_POST['nama']),
        "kelas"         => htmlspecialchars($_POST['kelas']),
        "email"         => htmlspecialchars($_POST['email']),
        "tarikh_pinjam" => $_POST['tarikh_pinjam'],
        "tarikh_pulang" => $_POST['tarikh_pulang'],
        "status"        => ($_POST['tarikh_pulang'] == "" ? "pending" : "returned"),
        "tajuk_buku"    => htmlspecialchars($_POST['tajuk_buku'])
    ];

    $_SESSION['records'][] = $newRecord;

    // Lepas tambah, pergi ke report
    header("Location: adminReport.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Rekod - Smart Library</title>
  <link rel="stylesheet" href="adminReport.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <!-- 🔹 Navbar -->
  <div class="navbar">
    <div class="logo">
      <img src="LogoSekolah.jpg" alt="School Logo">
    </div>
    <ul class="nav-links">
      <li><a href="adminBorrow.php">BORROW</a></li>
      <li><a href="adminReturn.php">RETURN</a></li>
      <li class="dropdown">
        <a href="adminManage.php">MANAGE ▾</a>
        <ul class="dropdown-content">
          <li class="sub-dropdown"><a href="adminAdd.php" class="active">Penambahan Rekod ▸</a></li>
          <li><a href="adminMonthlyReport.php">Laporan Bulanan</a></li>
          <li><a href="adminReport.php">Laporan</a></li>
        </ul>
      </li>
      <li><a href="adminPayment.php">PAYMENT</a></li>
      <li><a href="adminReward.php">REWARD</a></li>
    </ul>
    <button class="logout-btn" onclick="window.location.href='logout.php'">Log Out</button>
  </div>

  <!-- 🔹 Form Input -->
  <div class="form-container">
    <h2>Tambah Rekod 📖</h2>
    <form method="POST" action="">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="nama" placeholder="Nama Pelajar" required>
      </div>
      <div class="input-group">
        <i class="fas fa-school"></i>
        <input type="text" name="kelas" placeholder="Kelas" required>
      </div>
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>
      <div class="input-group">
        <i class="fas fa-calendar-plus"></i>
        <input type="date" name="tarikh_pinjam" required>
      </div>
      <div class="input-group">
        <i class="fas fa-calendar-check"></i>
        <input type="date" name="tarikh_pulang">
      </div>
      <div class="input-group">
        <i class="fas fa-book"></i>
        <input type="text" name="tajuk_buku" placeholder="Tajuk Buku" required>
      </div>
      <button type="submit" class="submit-btn">✨ Tambah Rekod</button>
    </form>
  </div>
</body>
</html>
