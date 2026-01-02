<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Smart Library System</title>
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="adminManage.css"> <!-- Panggil CSS -->
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Top Navigation Bar -->
    <div class="top-nav">
        <div class="top-nav-left">
            <img src="LogoSekolah.jpg" alt="School Logo" class="nav-logo">
            <div class="nav-links">
                <a href="#" class="nav-link">BORROW</a>
                <a href="#" class="nav-link">RETURN</a>
                <li class="dropdown">
                <a href="adminManage.php">MANAGE ▾</a>
                <ul class="dropdown-content">
                <li class="sub-dropdown"><a href="adminAdd.php">Penambahan Rekod ▸</a></li>
                <li><a href="adminMonthlyReport.php">Laporan Bulanan</a></li>
                <li><a href="adminReport.php">Laporan</a></li>
                </ul>
                </li>
                <a href="#" class="nav-link">PAYMENT</a>
                <a href="#" class="nav-link">REWARD</a>
            </div>
        </div>
        <div class="top-nav-right">
            <button class="logout-btn"onclick="window.location.href='admin.php'">Log Out</button>
        </div>
    </div>

    <!-- Main Dashboard Container - repurposing login-container -->
    <div class="login-container dashboard-main-content">
        <!-- Left Panel for Inputs -->
        <div class="dashboard-panel left-panel">
            <div class="login-header panel-header">
                <h1>Buku</h1>
            </div>

            <div class="input-group">
                <label for="book-title">Nama Buku</label>
                <select id="book-title">
                    <option value="">Pilih tajuk buku...</option>
                    <option value="book1">Buku Sejarah</option>
                    <option value="book2">Buku Sains</option>
                    <option value="book3">Buku Matematik</option>
                </select>
            </div>
            <div class="input-group">
                <label for="author">Pengarang</label>
                <input type="text" id="author" placeholder="Nama pengarang">
            </div>
            <div class="input-group">
                <label for="publisher">Penerbit</label>
                <input type="text" id="publisher" placeholder="Nama penerbit">
            </div>
            <div class="input-group">
                <label for="category">Kategori</label>
                <select id="category">
                    <option value="">Pilih kategori...</option>
                    <option value="fiction">Fiksyen</option>
                    <option value="non-fiction">Bukan Fiksyen</option>
                    <option value="reference">Rujukan</option>
                </select>
            </div>
            <div class="input-group">
                <label for="status">Status</label>
                <select id="status">
                    <option value="">Pilih status...</option>
                    <option value="available">Tersedia</option>
                    <option value="borrowed">Dipinjam</option>
                    <option value="lost">Hilang</option>
                </select>
            </div>
        </div>

        <!-- Right Panel for Sections -->
        <div class="dashboard-panel right-panel">
            <div class="dashboard-section">
                <div class="section-header">
                    <span>Aktiviti Terbaru</span>
                    <i class="fas fa-ellipsis-h section-icon"></i>
                </div>
                <div class="section-item">
                    <span>Tambah buku baru</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
                <div class="section-item">
                    <span>Pembaharuan maklumat buku</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
                <div class="section-item">
                    <span>Kemaskini inventori</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
                <div class="section-item">
                    <span>Pengemaskinian stok</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <span>Peringatan</span>
                    <i class="fas fa-ellipsis-h section-icon"></i>
                </div>
                <div class="section-item">
                    <span>Peringatan pinjaman tertunggak</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
                <div class="section-item">
                    <span>Buku yang perlu dipulangkan</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
                <div class="section-item">
                    <span>Carian yang kerap</span>
                    <i class="fas fa-chevron-down section-item-icon"></i>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <span>Sokongan</span>
                    <i class="fas fa-ellipsis-h section-icon"></i>
                </div>
                <div class="section-item">
                    <span>Hubungi admin</span>
                    <div class="notification-dot"></div>
                </div>
                <div class="section-item">
                    <span>Pusat bantuan</span>
                    <div class="notification-dot"></div>
                </div>
                <div class="section-item">
                    <span>FAQ</span>
                    <div class="notification-dot"></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>