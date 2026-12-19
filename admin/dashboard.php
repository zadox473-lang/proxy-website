<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function countRows($conn, $table) {
    $allowed = ['inquiries', 'services', 'products'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
    return $result ? (int)$result->fetch_assoc()['total'] : 0;
}

$totalInquiries = countRows($conn, 'inquiries');
$totalServices = countRows($conn, 'services');
$totalProducts = countRows($conn, 'products');

$pendingResult = $conn->query(
    "SELECT COUNT(*) AS total FROM inquiries WHERE status = 'pending'"
);
$pendingInquiries = $pendingResult
    ? (int)$pendingResult->fetch_assoc()['total'] : 0;

$recentInquiries = $conn->query(
    "SELECT id, customer_name, service, status, created_at
     FROM inquiries ORDER BY created_at DESC LIMIT 6"
);

$adminName = $_SESSION['admin_username'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | PROXY Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #080808;
    color: #f5f5f5;
    font-family: Arial, sans-serif;
}

a {
    text-decoration: none;
    color: inherit;
}

.dashboard {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 245px;
    flex-shrink: 0;
    background: #0d0d0d;
    border-right: 1px solid #242424;
    padding: 28px 18px;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 26px;
    font-weight: 900;
    letter-spacing: 2px;
    padding: 0 12px 35px;
}

.logo span {
    color: #ff3333;
}

.nav-label {
    color: #555;
    font-size: 10px;
    letter-spacing: 2px;
    padding: 10px 12px;
    margin-bottom: 8px;
}

.nav-link {
    display: block;
    padding: 13px 14px;
    margin-bottom: 6px;
    border-radius: 9px;
    color: #999;
    font-size: 13px;
    transition: .2s;
}

.nav-link:hover,
.nav-link.active {
    background: rgba(255, 45, 45, .1);
    color: #ff5555;
}

.sidebar-bottom {
    margin-top: auto;
    border-top: 1px solid #242424;
    padding-top: 20px;
}

.main {
    flex: 1;
    min-width: 0;
    padding: 32px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 38px;
}

.topbar small {
    color: #777;
    font-size: 11px;
    letter-spacing: 2px;
}

.topbar h1 {
    font-size: 28px;
    margin-top: 7px;
}

.admin-info {
    color: #aaa;
    background: #151515;
    border: 1px solid #292929;
    border-radius: 30px;
    padding: 11px 16px;
    font-size: 12px;
}

.welcome {
    background:
        radial-gradient(ellipse at 90% 50%, rgba(255,35,35,.15), transparent 55%),
        linear-gradient(120deg, #171717, #0e0e0e);
    border: 1px solid #292929;
    border-radius: 17px;
    padding: 30px;
    margin-bottom: 25px;
}

.welcome small {
    color: #ff5050;
    letter-spacing: 2px;
    font-size: 10px;
}

.welcome h2 {
    font-size: 25px;
    margin: 12px 0 9px;
}

.welcome p {
    color: #888;
    font-size: 13px;
    line-height: 1.7;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 28px;
}

.stat-card {
    background: linear-gradient(145deg, #161616, #0d0d0d);
    border: 1px solid #292929;
    border-radius: 14px;
    padding: 22px;
    transition: .25s;
}

.stat-card:hover {
    border-color: #7d2929;
    transform: translateY(-3px);
}

.stat-card span {
    color: #888;
    font-size: 12px;
}

.stat-card h3 {
    font-size: 32px;
    margin-top: 13px;
}

.stat-card p {
    color: #ff5555;
    font-size: 11px;
    margin-top: 8px;
}

.section-title {
    font-size: 17px;
    margin-bottom: 18px;
}

.content-grid {
    display: grid;
    grid-template-columns: 1fr 270px;
    gap: 20px;
}

.panel {
    background: #101010;
    border: 1px solid #292929;
    border-radius: 15px;
    padding: 23px;
    min-width: 0;
}

.panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.panel-head a {
    color: #ff5555;
    font-size: 12px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 450px;
    border-collapse: collapse;
}

th {
    color: #666;
    text-align: left;
    font-size: 10px;
    letter-spacing: 1px;
    padding: 13px 10px;
    border-bottom: 1px solid #292929;
}

td {
    padding: 15px 10px;
    border-bottom: 1px solid #202020;
    font-size: 12px;
    color: #bbb;
}

.customer {
    color: #fff;
    font-weight: bold;
}

.status {
    display: inline-block;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    text-transform: uppercase;
}

.pending {
    background: #332a16;
    color: #ffc766;
}

.processing {
    background: #18283b;
    color: #80baff;
}

.completed {
    background: #153322;
    color: #75e7a0;
}

.cancelled {
    background: #351b1b;
    color: #ff8888;
}

.empty {
    color: #777;
    text-align: center;
    padding: 30px 10px;
    font-size: 13px;
}

.actions a {
    display: block;
    background: #191919;
    border: 1px solid #292929;
    border-radius: 9px;
    padding: 14px;
    font-size: 12px;
    color: #ccc;
    margin-top: 10px;
    transition: .2s;
}

.actions a:hover {
    border-color: #ff4444;
    color: #ff5555;
}

@media(max-width:1100px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .content-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:700px) {
    .dashboard {
        display: block;
    }

    .sidebar {
        width: 100%;
        padding: 17px;
        display: block;
    }

    .logo {
        padding: 0 8px 15px;
    }

    .nav-label {
        display: none;
    }

    .nav-link {
        display: inline-block;
        padding: 10px;
        margin: 3px;
        font-size: 11px;
    }

    .sidebar-bottom {
        border: none;
        padding: 0;
        margin-top: 8px;
    }

    .main {
        padding: 20px 15px;
    }

    .topbar h1 {
        font-size: 23px;
    }

    .admin-info {
        font-size: 10px;
    }

    .welcome {
        padding: 22px;
    }

    .stats {
        gap: 10px;
    }

    .stat-card {
        padding: 16px;
    }

    .stat-card h3 {
        font-size: 26px;
    }
}
</style>
</head>

<body>

<div class="dashboard">

<aside class="sidebar">

    <div class="logo">PROXY<span>.</span></div>

    <div class="nav-label">MAIN MENU</div>

    <a class="nav-link active" href="dashboard.php">◈ Dashboard</a>
    <a class="nav-link" href="inquiries.php">▤ Inquiries</a>
    <a class="nav-link" href="services.php">◉ Services</a>

    <div class="nav-label">MANAGEMENT</div>

    <a class="nav-link" href="../products.php">▣ Products Page</a>
    <a class="nav-link" href="../payments.php">◇ Payments Page</a>
    <a class="nav-link" href="../index.php" target="_blank">↗ View Website</a>

    <div class="sidebar-bottom">
        <a class="nav-link" href="logout.php">↪ Logout</a>
    </div>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <small>PROXY / ADMINISTRATION</small>
            <h1>Dashboard</h1>
        </div>

        <div class="admin-info">
            <?= e($adminName) ?>
        </div>
    </div>

    <section class="welcome">
        <small>CONTROL CENTER</small>
        <h2>Welcome back, <?= e($adminName) ?>.</h2>
        <p>
            Manage your platform, monitor customer requests
            and keep your digital services organized.
        </p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <span>Total Inquiries</span>
            <h3><?= $totalInquiries ?></h3>
            <p>All customer requests</p>
        </div>

        <div class="stat-card">
            <span>Pending Requests</span>
            <h3><?= $pendingInquiries ?></h3>
            <p>Awaiting attention</p>
        </div>

        <div class="stat-card">
            <span>Total Services</span>
            <h3><?= $totalServices ?></h3>
            <p>Stored services</p>
        </div>

        <div class="stat-card">
            <span>Total Products</span>
            <h3><?= $totalProducts ?></h3>
            <p>Stored products</p>
        </div>

    </section>

    <h2 class="section-title">Workspace Overview</h2>

    <div class="content-grid">

        <section class="panel">

            <div class="panel-head">
                <h3>Recent Inquiries</h3>
                <a href="inquiries.php">View all →</a>
            </div>

            <?php if ($recentInquiries && $recentInquiries->num_rows > 0): ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>CUSTOMER</th>
                            <th>SERVICE</th>
                            <th>STATUS</th>
                            <th>DATE</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php while ($item = $recentInquiries->fetch_assoc()): ?>
                        <tr>
                            <td class="customer">
                                <?= e($item['customer_name']) ?>
                            </td>

                            <td><?= e($item['service']) ?></td>

                            <td>
                                <span class="status <?= e($item['status']) ?>">
                                    <?= e($item['status']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(date('d M Y', strtotime($item['created_at']))) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php else: ?>

                <div class="empty">No inquiries received yet.</div>

            <?php endif; ?>

        </section>

        <section class="panel actions">

            <h3>Quick Actions</h3>

            <a href="inquiries.php">Manage Inquiries →</a>
            <a href="services.php">Manage Services →</a>
            <a href="../index.php" target="_blank">Open Website ↗</a>
            <a href="logout.php">Secure Logout →</a>

        </section>

    </div>

</main>

</div>

</body>
</html>
