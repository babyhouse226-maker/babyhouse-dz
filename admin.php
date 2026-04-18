<?php
session_start();
require "db.php";

// حماية بسيطة
$admin_pass = "babyhouse2026";
if (isset($_POST['logout'])) { session_destroy(); header("Location: admin.php"); exit; }

if (isset($_POST['password'])) {
    if ($_POST['password'] === $admin_pass) $_SESSION['admin'] = true;
    else $error = "Wrong password!";
}
if (!isset($_SESSION['admin'])) {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Quicksand,sans-serif;background:linear-gradient(135deg,#0f2830,#1a3a40);min-height:100vh;display:flex;align-items:center;justify-content:center}
    .box{background:#fff;border-radius:20px;padding:40px;width:340px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.3)}
    img{height:60px;border-radius:10px;margin-bottom:16px}
    h2{font-size:1.4rem;margin-bottom:6px;color:#1e2d2e}
    p{color:#6b8a8c;font-size:0.85rem;margin-bottom:24px}
    input{width:100%;padding:13px 18px;border:2px solid #e0eced;border-radius:12px;font-size:0.95rem;font-family:Quicksand,sans-serif;margin-bottom:14px}
    input:focus{border-color:#3a9ea5;outline:none}
    button{width:100%;padding:13px;background:linear-gradient(135deg,#3a9ea5,#2c7d84);color:#fff;border:none;border-radius:12px;font-size:1rem;font-weight:800;font-family:Quicksand,sans-serif;cursor:pointer}
    .error{color:#e74c5e;font-size:0.85rem;margin-bottom:12px;font-weight:700}
    </style></head><body>
    <div class="box">
      <img src="babyhouse.jpg" alt="Logo">
      <h2>Admin Panel</h2>
      <p>Baby House Dashboard</p>
      ' . (isset($error) ? "<p class='error'>❌ $error</p>" : '') . '
      <form method="POST">
        <input type="password" name="password" placeholder="Admin Password" required>
        <button type="submit">Login →</button>
      </form>
    </div>
    </body></html>';
    exit;
}

// ===== جلب الإحصائيات =====
$users_count    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$orders_count   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$revenue        = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM orders WHERE status='confirmed'"))[0];
$pending        = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders WHERE status='pending'"))[0];
$messages_count = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM messages"))[0];

// جلب آخر الطلبات
$orders_res = mysqli_query($conn, "SELECT o.*, COUNT(oi.id) as items_count FROM orders o LEFT JOIN order_items oi ON o.id=oi.order_id GROUP BY o.id ORDER BY o.created_at DESC LIMIT 10");

// جلب آخر الرسائل
$messages_res = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC LIMIT 10");

// تغيير حالة الطلب
if (isset($_GET['confirm'])) {
    mysqli_query($conn, "UPDATE orders SET status='confirmed' WHERE id=" . (int)$_GET['confirm']);
    header("Location: admin.php"); exit;
}
if (isset($_GET['cancel'])) {
    mysqli_query($conn, "UPDATE orders SET status='cancelled' WHERE id=" . (int)$_GET['cancel']);
    header("Location: admin.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Baby House</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary: #3a9ea5; --dark: #0f2830; --accent: #f4a228;
      --bg: #f0f6f7; --white: #fff; --text: #1e2d2e; --light: #6b8a8c;
      --radius: 16px; --shadow: 0 4px 20px rgba(58,158,165,0.12);
    }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: Quicksand, sans-serif; background: var(--bg); color: var(--text); }

    /* SIDEBAR */
    .sidebar {
      position: fixed; top:0; left:0; bottom:0; width: 220px;
      background: linear-gradient(180deg, #0f2830, #1a3a40);
      padding: 24px 16px; display: flex; flex-direction: column; gap: 6px; z-index: 100;
    }
    .sidebar-logo { display:flex; align-items:center; gap:10px; margin-bottom:28px; padding:0 8px; }
    .sidebar-logo img { height:40px; border-radius:8px; }
    .sidebar-logo span { color:#fff; font-size:1.1rem; font-weight:800; }
    .nav-item {
      display:flex; align-items:center; gap:10px; padding:11px 14px;
      border-radius:12px; color:#aaa; font-weight:700; font-size:0.88rem;
      cursor:pointer; text-decoration:none; transition:all 0.2s;
    }
    .nav-item:hover, .nav-item.active { background:rgba(58,158,165,0.2); color:#fff; }
    .nav-item i { width:18px; text-align:center; color: var(--primary); }
    .nav-section { color:#555; font-size:0.7rem; font-weight:800; padding:14px 14px 6px; letter-spacing:1px; }

    /* MAIN */
    .main { margin-left:220px; padding:28px; min-height:100vh; }

    /* HEADER */
    .header {
      display:flex; align-items:center; justify-content:space-between;
      margin-bottom:28px;
    }
    .header h1 { font-size:1.6rem; font-weight:800; }
    .header h1 span { color: var(--primary); }
    .logout-btn {
      padding:10px 20px; background:#e74c5e; color:#fff; border:none;
      border-radius:10px; font-weight:800; font-family:Quicksand,sans-serif;
      cursor:pointer; font-size:0.88rem;
    }

    /* STATS */
    .stats { display:grid; grid-template-columns:repeat(5,1fr); gap:16px; margin-bottom:28px; }
    .stat-card {
      background: var(--white); border-radius: var(--radius);
      padding:20px; box-shadow: var(--shadow); text-align:center;
      border-top: 4px solid var(--primary);
    }
    .stat-card.orange { border-color: var(--accent); }
    .stat-card.green  { border-color: #2ecc71; }
    .stat-card.red    { border-color: #e74c5e; }
    .stat-card.purple { border-color: #9b59b6; }
    .stat-icon { font-size:1.8rem; margin-bottom:8px; }
    .stat-num  { font-size:1.8rem; font-weight:900; color: var(--text); }
    .stat-label{ font-size:0.75rem; color: var(--light); font-weight:700; margin-top:4px; text-transform:uppercase; letter-spacing:1px; }

    /* TABLES */
    .grid2 { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .card {
      background: var(--white); border-radius: var(--radius);
      box-shadow: var(--shadow); overflow:hidden;
    }
    .card-header {
      padding:16px 20px; border-bottom:2px solid var(--bg);
      font-weight:800; font-size:0.95rem;
      display:flex; align-items:center; gap:8px;
    }
    .card-header i { color: var(--primary); }
    table { width:100%; border-collapse:collapse; }
    th { background: var(--bg); padding:10px 16px; text-align:left; font-size:0.75rem; font-weight:800; color: var(--light); text-transform:uppercase; letter-spacing:1px; }
    td { padding:12px 16px; border-bottom:1px solid var(--bg); font-size:0.85rem; vertical-align:middle; }
    tr:last-child td { border:none; }
    tr:hover td { background:#fafefe; }

    /* BADGES */
    .badge {
      padding:4px 10px; border-radius:50px; font-size:0.72rem; font-weight:800;
    }
    .badge.pending   { background:#fff3e0; color:#f4a228; }
    .badge.confirmed { background:#e8f8f0; color:#2ecc71; }
    .badge.cancelled { background:#fde8ea; color:#e74c5e; }

    /* ACTIONS */
    .btn-sm {
      padding:5px 12px; border-radius:8px; font-size:0.75rem; font-weight:800;
      font-family:Quicksand,sans-serif; cursor:pointer; border:none; text-decoration:none; display:inline-block;
    }
    .btn-green  { background:#e8f8f0; color:#2ecc71; }
    .btn-red    { background:#fde8ea; color:#e74c5e; }
    .btn-green:hover { background:#2ecc71; color:#fff; }
    .btn-red:hover   { background:#e74c5e; color:#fff; }

    .empty { text-align:center; padding:30px; color: var(--light); font-size:0.9rem; }

    @media(max-width:900px) {
      .sidebar { display:none; }
      .main { margin-left:0; padding:16px; }
      .stats { grid-template-columns:repeat(2,1fr); }
      .grid2 { grid-template-columns:1fr; }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="babyhouse.jpg" alt="Logo">
    <span>Baby House</span>
  </div>
  <span class="nav-section">MAIN</span>
  <a class="nav-item active" href="admin.php"><i class="fas fa-chart-bar"></i> Dashboard</a>
  <a class="nav-item" href="index.php" target="_blank"><i class="fas fa-store"></i> View Store</a>
  <span class="nav-section">ACTIONS</span>
  <form method="POST" style="margin:0">
    <button type="submit" name="logout" value="1" class="nav-item" style="width:100%;background:none;border:none;color:#aaa;font-family:Quicksand,sans-serif;">
      <i class="fas fa-sign-out-alt" style="color:#e74c5e"></i> Logout
    </button>
  </form>
</div>

<!-- MAIN -->
<div class="main">
  <div class="header">
    <h1>📊 <span>Dashboard</span></h1>
    <form method="POST">
      <button type="submit" name="logout" value="1" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>

  <!-- STATS -->
  <div class="stats">
    <div class="stat-card">
      <div class="stat-icon">👥</div>
      <div class="stat-num"><?= $users_count ?></div>
      <div class="stat-label">Customers</div>
    </div>
    <div class="stat-card orange">
      <div class="stat-icon">📦</div>
      <div class="stat-num"><?= $orders_count ?></div>
      <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card green">
      <div class="stat-icon">💰</div>
      <div class="stat-num"><?= number_format($revenue) ?></div>
      <div class="stat-label">Revenue DA</div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon">⏳</div>
      <div class="stat-num"><?= $pending ?></div>
      <div class="stat-label">Pending Orders</div>
    </div>
    <div class="stat-card purple">
      <div class="stat-icon">✉️</div>
      <div class="stat-num"><?= $messages_count ?></div>
      <div class="stat-label">Messages</div>
    </div>
  </div>

  <!-- ORDERS + MESSAGES -->
  <div class="grid2">

    <!-- ORDERS -->
    <div class="card">
      <div class="card-header"><i class="fas fa-shopping-bag"></i> Recent Orders</div>
      <?php if (mysqli_num_rows($orders_res) === 0): ?>
        <div class="empty">📭 No orders yet</div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#</th><th>Customer</th><th>Phone</th><th>Total</th><th>Status</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($o = mysqli_fetch_assoc($orders_res)): ?>
          <tr>
            <td><?= $o['id'] ?></td>
            <td><b><?= htmlspecialchars($o['user_name']) ?></b><br><small style="color:var(--light)"><?= htmlspecialchars($o['address']) ?></small></td>
            <td><?= htmlspecialchars($o['phone']) ?></td>
            <td><b style="color:var(--primary)"><?= number_format($o['total']) ?> DA</b></td>
            <td><span class="badge <?= $o['status'] ?>"><?= $o['status'] ?></span></td>
            <td>
              <?php if($o['status'] === 'pending'): ?>
                <a href="?confirm=<?= $o['id'] ?>" class="btn-sm btn-green">✅</a>
                <a href="?cancel=<?= $o['id'] ?>"  class="btn-sm btn-red">❌</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <!-- MESSAGES -->
    <div class="card">
      <div class="card-header"><i class="fas fa-envelope"></i> Recent Messages</div>
      <?php if (mysqli_num_rows($messages_res) === 0): ?>
        <div class="empty">📭 No messages yet</div>
      <?php else: ?>
      <table>
        <thead>
          <tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php while($m = mysqli_fetch_assoc($messages_res)): ?>
          <tr>
            <td><b><?= htmlspecialchars($m['name']) ?></b></td>
            <td style="font-size:0.8rem;color:var(--light)"><?= htmlspecialchars($m['email']) ?></td>
            <td style="max-width:150px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($m['message']) ?></td>
            <td style="font-size:0.75rem;color:var(--light)"><?= date('d/m H:i', strtotime($m['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

  </div>
</div>

</body>
</html>