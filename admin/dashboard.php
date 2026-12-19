
<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

function getCount($conn, $table) {
    $allowed = ['admins', 'services', 'inquiries', 'products'];

    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
    return (int) $result->fetch_assoc()['total'];
}

$inquiries = getCount($conn, 'inquiries');
$services = getCount($conn, 'services');
$products = getCount($conn, 'products');

$recent = $conn->query(
    "SELECT id, customer_name, service, status, created_at
     FROM inquiries ORDER BY id DESC LIMIT 8"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard | PROXY</title>
<link rel="stylesheet" href="/assets/css/style.css">
<style>
body { background:#080808; color:#fff; min-height:100vh; }
.admin-wrap { max-width:1150px; margin:auto; padding:35px 20px; }
.admin-top { display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:35px; }
.admin-top h1 { font-size:28px; }
.admin-top p { color:#999; margin-top:5px; }
.admin-actions { display:flex; gap:10px; flex-wrap:wrap; }
.admin-btn { padding:11px 17px; background:#1b1b1b; border:1px solid #333; color:white; text-decoration:none; border-radius:8px; }
.admin-btn.red { background:#e32636; border-color:#e32636; }
.stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:18px; margin-bottom:35px; }
.stat-card { padding:25px; background:#121212; border:1px solid #292929; border-radius:14px; }
.stat-card p { color:#999; margin-bottom:12px; }
.stat-card h2 { font-size:32px; }
.panel { background:#121212; border:1px solid #292929; border-radius:14px; padding:22px; overflow-x:auto; }
.panel h2 { margin-bottom:20px; }
table { width:100%; border-collapse:collapse; min-width:600px; }
th,td { padding:14px 12px; text-align:left; border-bottom:1px solid #292929; }
th { color:#999; font-size:13px; }
td { color:#ddd; font-size:14px; }
.status { color:#ff7777; text-transform:capitalize; }
.empty { color:#999; padding:20px 0; }
</style>
</head>
<body>
<main class="admin-wrap">

    <header class="admin-top">
        <div>
            <h1>PROXY Dashboard<span style="color:#e32636">.</span></h1>
            <p>Welcome, <?= htmlspecialchars($_SESSION['admin_username'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="admin-actions">
            <a class="admin-btn" href="/index.php">View Website ↗</a>
            <a class="admin-btn red" href="logout.php">Logout</a>
        </div>
    </header>

    <section class="stats">
        <div class="stat-card">
            <p>Total Inquiries</p>
            <h2><?= $inquiries ?></h2>
        </div>
        <div class="stat-card">
            <p>Active Services</p>
            <h2><?= $services ?></h2>
        </div>
        <div class="stat-card">
            <p>Total Products</p>
            <h2><?= $products ?></h2>
        </div>
    </section>

    <section class="panel">
        <h2>Recent Inquiries</h2>

        <?php if ($recent && $recent->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $recent->fetch_assoc()): ?>
                <tr>
                    <td>#<?= (int)$item['id'] ?></td>
                    <td><?= htmlspecialchars($item['customer_name'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['service'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="status"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($item['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p class="empty">No inquiries received yet.</p>
        <?php endif; ?>
    </section>

</main>
</body>
</html>
