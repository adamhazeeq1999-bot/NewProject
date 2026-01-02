<?php
session_start();

/**
 * ===== Helper =====
 */
function safe($v, $default = '') {
    return htmlspecialchars((string)($v ?? $default), ENT_QUOTES, 'UTF-8');
}
function firstNonEmpty(array $arr, $default = null) {
    foreach ($arr as $v) {
        if (isset($v) && $v !== '' && $v !== null) return $v;
    }
    return $default;
}
function parseDateFlexible($value) {
    if (!$value) return null;
    $value = trim((string)$value);
    $fmts = ['Y-m-d', 'Y-m-d H:i:s', 'd/m/Y', 'd-m-Y', 'm/d/Y', DateTime::RFC3339];
    foreach ($fmts as $f) {
        $dt = DateTime::createFromFormat($f, $value);
        if ($dt instanceof DateTime) return $dt;
    }
    // last resort
    $ts = strtotime($value);
    return $ts ? (new DateTime())->setTimestamp($ts) : null;
}

// Pastikan struktur asas
if (!isset($_SESSION['records']) || !is_array($_SESSION['records'])) {
    $_SESSION['records'] = [];
}
$records = $_SESSION['records'];

/**
 * ===== Penapis Bulan (YYYY-MM) =====
 */
$today = new DateTime('today');
$defaultMonth = $today->format('Y-m');
$selectedMonth = isset($_GET['month']) && $_GET['month'] !== '' ? $_GET['month'] : $defaultMonth;
$monthStart = DateTime::createFromFormat('Y-m', $selectedMonth) ?: DateTime::createFromFormat('Y-m', $defaultMonth);
if ($monthStart) {
    $monthStart->setTime(0,0,0);
    $monthEnd = (clone $monthStart)->modify('last day of this month')->setTime(23,59,59);
} else {
    $monthStart = null;
    $monthEnd   = null;
}




/**
 * ===== Normalisasi + Tapis =====
 * Sokong nama medan yang mungkin berbeza (cth: buku/title/judul, status/keadaan etc).
 */
$normalized = [];
foreach ($records as $rec) {
    if (!is_array($rec)) continue;

    $nama  = trim((string) firstNonEmpty([
        $rec['nama'] ?? null,
        $rec['name'] ?? null,
        $rec['student_name'] ?? null
    ], 'Tidak Diketahui'));

    $email = trim((string) firstNonEmpty([
        $rec['email'] ?? null,
        $rec['emel'] ?? null
    ], ''));

    $kelas = trim((string) firstNonEmpty([
        $rec['kelas'] ?? null,
        $rec['class'] ?? null
    ], ''));

    $bookTitle = trim((string) firstNonEmpty([
        $rec['buku'] ?? null,
        $rec['book'] ?? null,
        $rec['title'] ?? null,
        $rec['judul'] ?? null
    ], '—'));

    $status = strtolower((string) firstNonEmpty([
        $rec['status'] ?? null,
        $rec['state'] ?? null
    ], 'borrowed'));

    $kondisi = (string) firstNonEmpty([
        $rec['kondisi'] ?? null,
        $rec['condition'] ?? null
    ], 'Tidak Ditanda');

    $borrowAt = firstNonEmpty([
        $rec['borrow_date'] ?? null,
        $rec['tarikh_pinjam'] ?? null,
        $rec['created_at'] ?? null
    ]);

    $returnAt = firstNonEmpty([
        $rec['return_date'] ?? null,
        $rec['tarikh_pulang'] ?? null,
        $rec['updated_at'] ?? null
    ]);

    $borrowDt = parseDateFlexible($borrowAt);
    $returnDt = parseDateFlexible($returnAt);

    // Tapis ikut bulan jika dipilih
    $include = true;
    if ($monthStart && $monthEnd) {
        // Termasuk jika tarikh pinjam/pulang jatuh dalam bulan tersebut.
        $inBorrow = $borrowDt && $borrowDt >= $monthStart && $borrowDt <= $monthEnd;
        $inReturn = $returnDt && $returnDt >= $monthStart && $returnDt <= $monthEnd;

        // Jika tiada tarikh langsung, kita masukkan juga (biar admin nampak untuk kemaskini)
        $include = ($inBorrow || $inReturn || (!$borrowDt && !$returnDt));
    }
    if (!$include) continue;

    // Kunci pengelompokan (nama+email jika ada; jika email kosong, guna nama sahaja)
    $key = strtolower(trim($nama)) . '|' . strtolower($email);

    if (!isset($normalized[$key])) {
        $normalized[$key] = [
            'nama'  => $nama,
            'email' => $email,
            'kelas' => $kelas,
            'books' => []
        ];
    }
    $normalized[$key]['books'][] = [
        'title'      => $bookTitle !== '' ? $bookTitle : '—',
        'status'     => $status,
        'kondisi'    => $kondisi,
        'borrow_dt'  => $borrowDt ? $borrowDt->format('Y-m-d') : '',
        'return_dt'  => $returnDt ? $returnDt->format('Y-m-d') : ''
    ];
}

// Statistik ringkas
$totalLoans = 0;
$totalBorrowed = 0;
$totalReturned = 0;
foreach ($normalized as $stud) {
    foreach ($stud['books'] as $b) {
        $totalLoans++;
        if ($b['status'] === 'returned') $totalReturned++;
        else $totalBorrowed++;
    }
}

// Debug optional (?debug=1)
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Admin Monthly Report</title>
<style>
    :root {
        --bg:#f5f7fb; --card:#fff; --text:#222; --muted:#666;
        --border:#e5e7eb; --accent:#2563eb; --ok:#16a34a; --warn:#dc2626;
    }
    * { box-sizing: border-box; }
    body {
        margin:0; padding:24px; font-family:system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        background:var(--bg); color:var(--text);
    }
    .wrap { max-width:1100px; margin:0 auto; }
    h1 { margin:0 0 8px; font-size:28px; }
    .sub { color:var(--muted); margin-bottom:16px; }
    .toolbar {
        display:flex; gap:12px; align-items:center; flex-wrap:wrap;
        background:var(--card); padding:12px; border:1px solid var(--border); border-radius:12px; margin-bottom:16px;
    }
    .toolbar form { display:flex; gap:8px; align-items:center; }
    input[type="month"], button, a.button {
        padding:10px 12px; border-radius:10px; border:1px solid var(--border); background:#fff; cursor:pointer;
    }
    button.primary { background:var(--accent); color:#fff; border-color:var(--accent); }
    a.button { text-decoration:none; display:inline-block; }
    .stats {
        display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px;
    }
    .card {
        background:var(--card); border:1px solid var(--border); border-radius:16px; padding:16px;
        box-shadow:0 2px 10px rgba(0,0,0,.04);
    }
    .stat { flex:1 1 200px; }
    .stat h3 { margin:0; font-size:14px; color:var(--muted); }
    .stat .num { font-size:22px; font-weight:700; margin-top:6px; }

    .student {
        margin-bottom:16px;
        border:1px solid var(--border); background:var(--card); border-radius:16px; overflow:hidden;
    }
    .student-header {
        padding:14px 16px; background:#f9fafb; border-bottom:1px solid var(--border);
        display:flex; justify-content:space-between; gap:10px; align-items:baseline;
    }
    .student-header .name { font-weight:700; }
    .student-header .meta { color:var(--muted); font-size:14px; }

    table {
        width:100%; border-collapse:collapse;
    }
    th, td { border-bottom:1px solid var(--border); padding:12px; text-align:left; }
    th { font-size:14px; color:#111; background:#fff; position:sticky; top:0; }
    .chip {
        display:inline-block; padding:6px 10px; border-radius:999px; border:1px solid var(--border); font-size:12px;
    }
    .chip.ok { color:var(--ok); border-color:var(--ok); }
    .chip.warn { color:var(--warn); border-color:var(--warn); }
    .muted { color:var(--muted); }
    .empty { text-align:center; padding:28px; color:var(--muted); }

    @media print {
        body { background:#fff; padding:0; }
        .toolbar, .stats { display:none !important; }
        .student { break-inside: avoid; page-break-inside: avoid; }
        th { position:static; }
    }
</style>
<link rel="stylesheet" href="adminMonthlyReport.css"> <!-- Panggil CSS -->
</head>
<body>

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
          <li class="sub-dropdown"><a href="adminAdd.php">Penambahan Rekod ▸</a></li>
          <li><a href="adminMonthlyReport.php">Laporan Bulanan</a></li>
          <li><a href="adminReport.php">Laporan</a></li>
        </ul>
      </li>
      <li><a href="adminPayment.php">PAYMENT</a></li>
      <li><a href="adminReward.php">REWARD</a></li>
    </ul>
    <button class="logout-btn" onclick="window.location.href='logout.php'">Log Out</button>
  </div>

<div class="wrap">
    <h1>📊 Laporan Bulanan – Smart System Library</h1>
    <div class="sub">Kumpul semua maklumat murid dan buku yang dipinjam dalam bulan dipilih.</div>

    <div class="toolbar card">
        <form method="get">
            <label for="month">Bulan:</label>
            <input type="month" id="month" name="month" value="<?= safe($selectedMonth) ?>" />
            <a class="button" href="?month=<?= safe($defaultMonth) ?>">Reset ke Bulan Ini</a>
            <button type="button" onclick="window.print()">Cetak</button>
        </form>
    </div>

    <div class="stats">
        <div class="card stat">
            <h3>Jumlah Pinjaman</h3>
            <div class="num"><?= (int)$totalLoans ?></div>
        </div>
        <div class="card stat">
            <h3>Belum Dipulangkan</h3>
            <div class="num"><?= (int)$totalBorrowed ?></div>
        </div>
        <div class="card stat">
            <h3>Sudah Dipulangkan</h3>
            <div class="num"><?= (int)$totalReturned ?></div>
        </div>
        <div class="card stat">
            <h3>Bil. Murid</h3>
            <div class="num"><?= count($normalized) ?></div>
        </div>
    </div>

    <?php if (empty($normalized)): ?>
        <div class="card empty">Tiada rekod untuk bulan ini.</div>
    <?php else: ?>
        <?php foreach ($normalized as $stud): ?>
            <div class="student">
                <div class="student-header">
                    <div class="name"><?= safe($stud['nama']) ?></div>
                    <div class="meta">
                        <?php if ($stud['kelas']): ?>Kelas: <?= safe($stud['kelas']) ?> · <?php endif; ?>
                        <?= $stud['email'] ? safe($stud['email']) : '<span class="muted">Tiada emel</span>' ?>
                    </div>
                </div>
                <div class="student-body">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:40%">Tajuk Buku</th>
                                <th style="width:14%">Status</th>
                                <th style="width:18%">Kondisi</th>
                                <th style="width:14%">Tarikh Pinjam</th>
                                <th style="width:14%">Tarikh Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($stud['books'] as $b): ?>
                            <tr>
                                <td><?= safe($b['title']) ?></td>
                                <td>
                                    <?php if ($b['status'] === 'returned'): ?>
                                        <span class="chip ok">Returned</span>
                                    <?php else: ?>
                                        <span class="chip warn">Borrowed</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= safe($b['kondisi']) ?></td>
                                <td><?= $b['borrow_dt'] ? safe($b['borrow_dt']) : '<span class="muted">—</span>' ?></td>
                                <td><?= $b['return_dt'] ? safe($b['return_dt']) : '<span class="muted">—</span>' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($debug): ?>
        <div class="card" style="margin-top:16px;">
            <h3 style="margin:0 0 8px;">Debug Info</h3>
            <pre style="white-space:pre-wrap; font-size:12px;"><?php
                echo "selectedMonth={$selectedMonth}\n";
                echo "records_count=" . count($records) . "\n\n";
                // Tunjuk contoh 1-2 rekod asal (dipendekkan)
                $i = 0;
                foreach ($records as $r) {
                    $i++; if ($i>2) break;
                    echo "Sample Record $i:\n";
                    print_r($r);
                    echo "\n";
                }
            ?></pre>
            <div class="muted">Jika medan tak sepadan, pastikan adminAdd/adminReport guna kunci:
                <code>nama, email, kelas, buku, status, kondisi, borrow_date, return_date</code></div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
