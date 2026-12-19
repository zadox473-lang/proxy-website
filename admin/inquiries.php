<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$stmt = $conn->prepare("
    SELECT id, customer_name, telegram_username, email,
           service, message, status, created_at
    FROM inquiries
    ORDER BY created_at DESC
");

$stmt->execute();
$inquiries = $stmt->get_result();

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inquiries | PROXY Admin</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background: #080808;
    color: #f5f5f5;
    font-family: Arial, sans-serif;
}

.topbar {
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #242424;
    background: #0d0d0d;
}

.logo {
    font-size: 25px;
    font-weight: 900;
    letter-spacing: 2px;
}

.logo span {
    color: #ff3030;
}

.topbar a {
    color: #ff5050;
    text-decoration: none;
    font-size: 13px;
}

.container {
    width: 92%;
    max-width: 1250px;
    margin: 45px auto;
}

.heading {
    margin-bottom: 28px;
}

.heading small {
    color: #ff4141;
    letter-spacing: 3px;
    font-size: 11px;
}

.heading h1 {
    font-size: 34px;
    margin-top: 10px;
}

.heading p {
    color: #888;
    margin-top: 9px;
    font-size: 14px;
}

.panel {
    background: linear-gradient(145deg, #141414, #0d0d0d);
    border: 1px solid #292929;
    border-radius: 17px;
    padding: 25px;
    box-shadow: 0 15px 50px rgba(0,0,0,.35);
}

.panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    gap: 12px;
}

.panel-head h2 {
    font-size: 18px;
}

.count {
    color: #ff5555;
    background: rgba(255,50,50,.1);
    border: 1px solid rgba(255,50,50,.2);
    padding: 8px 13px;
    border-radius: 30px;
    font-size: 12px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

th {
    color: #777;
    text-align: left;
    font-size: 11px;
    letter-spacing: 1px;
    padding: 15px 12px;
    border-bottom: 1px solid #292929;
}

td {
    padding: 17px 12px;
    border-bottom: 1px solid #202020;
    font-size: 13px;
    color: #ccc;
    vertical-align: top;
}

tr:hover td {
    background: rgba(255,255,255,.018);
}

.customer {
    color: #fff;
    font-weight: 700;
}

.muted {
    display: block;
    color: #777;
    font-size: 11px;
    margin-top: 5px;
}

.message {
    max-width: 250px;
    line-height: 1.6;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    text-transform: uppercase;
    background: #222;
    color: #bbb;
}

.status.pending {
    background: #332a16;
    color: #ffc766;
}

.status.processing {
    background: #18283b;
    color: #80baff;
}

.status.completed {
    background: #153322;
    color: #75e7a0;
}

.status.cancelled {
    background: #351b1b;
    color: #ff8888;
}

.empty {
    text-align: center;
    padding: 55px 15px;
    color: #777;
}

.empty strong {
    display: block;
    color: #fff;
    font-size: 18px;
    margin-bottom: 9px;
}

@media(max-width:600px) {
    .topbar {
        padding: 18px 5%;
    }

    .container {
        margin: 30px auto;
    }

    .heading h1 {
        font-size: 27px;
    }

    .panel {
        padding: 16px;
    }
}
</style>
</head>

<body>

<header class="topbar">
    <div class="logo">PROXY<span>.</span></div>
    <a href="dashboard.php">← BACK TO DASHBOARD</a>
</header>

<main class="container">

    <div class="heading">
        <small>ADMINISTRATION / MANAGEMENT</small>
        <h1>Customer Inquiries</h1>
        <p>View and manage incoming customer requests.</p>
    </div>

    <section class="panel">

        <div class="panel-head">
            <h2>All Inquiries</h2>
            <span class="count">
                <?= $inquiries->num_rows ?> TOTAL
            </span>
        </div>

        <?php if ($inquiries->num_rows > 0): ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>CUSTOMER</th>
                        <th>SERVICE</th>
                        <th>MESSAGE</th>
                        <th>STATUS</th>
                        <th>DATE</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($item = $inquiries->fetch_assoc()): ?>

                    <tr>
                        <td>
                            <span class="customer">
                                <?= e($item['customer_name']) ?>
                            </span>

                            <?php if (!empty($item['telegram_username'])): ?>
                                <span class="muted">
                                    <?= e($item['telegram_username']) ?>
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($item['email'])): ?>
                                <span class="muted">
                                    <?= e($item['email']) ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td><?= e($item['service']) ?></td>

                        <td>
                            <div class="message">
                                <?= e($item['message']) ?>
                            </div>
                        </td>

                        <td>
                            <span class="status <?= e($item['status']) ?>">
                                <?= e($item['status']) ?>
                            </span>
                        </td>

                        <td>
                            <?= e(date('d M Y', strtotime($item['created_at']))) ?>
                            <span class="muted">
                                <?= e(date('h:i A', strtotime($item['created_at']))) ?>
                            </span>
                        </td>
                    </tr>

                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>

        <div class="empty">
            <strong>No inquiries yet</strong>
            Customer requests will appear here when submitted.
        </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
<?php
$stmt->close();
?>
