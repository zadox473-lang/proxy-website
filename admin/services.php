<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $csrf)
    ) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');

        if ($title === '' || $category === '') {
            $error = 'Please enter a service title and category.';
        } elseif (strlen($title) > 150 || strlen($category) > 100) {
            $error = 'Title or category is too long.';
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO services (title, description, category)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param('sss', $title, $description, $category);

            if ($stmt->execute()) {
                $success = 'Service added successfully.';
            } else {
                $error = 'Unable to add service.';
            }

            $stmt->close();
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$services = $conn->query(
    "SELECT id, title, description, category, status, created_at
     FROM services ORDER BY created_at DESC"
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services | PROXY Admin</title>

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
    min-height: 100vh;
}

header {
    padding: 21px 6%;
    background: #0d0d0d;
    border-bottom: 1px solid #262626;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 25px;
    font-weight: 900;
    letter-spacing: 2px;
}

.logo span {
    color: #ff3434;
}

header a {
    color: #ff5555;
    text-decoration: none;
    font-size: 13px;
}

.container {
    max-width: 1200px;
    width: 92%;
    margin: 45px auto;
}

.heading small {
    color: #ff4141;
    letter-spacing: 3px;
    font-size: 11px;
}

.heading h1 {
    font-size: 34px;
    margin: 10px 0;
}

.heading p {
    color: #888;
    font-size: 14px;
}

.layout {
    display: grid;
    grid-template-columns: 350px 1fr;
    gap: 22px;
    margin-top: 30px;
    align-items: start;
}

.panel {
    background: linear-gradient(145deg, #151515, #0e0e0e);
    border: 1px solid #292929;
    border-radius: 17px;
    padding: 24px;
}

.panel h2 {
    font-size: 18px;
    margin-bottom: 20px;
}

label {
    display: block;
    color: #aaa;
    font-size: 12px;
    margin: 16px 0 8px;
}

input, textarea, select {
    width: 100%;
    padding: 13px;
    background: #090909;
    border: 1px solid #303030;
    border-radius: 9px;
    color: white;
    outline: none;
    font-size: 13px;
}

input:focus, textarea:focus, select:focus {
    border-color: #ff4141;
    box-shadow: 0 0 0 3px rgba(255,65,65,.08);
}

textarea {
    resize: vertical;
    min-height: 110px;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 20px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(110deg, #ff2525, #c90000);
    color: white;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    filter: brightness(1.15);
}

.notice {
    padding: 12px;
    border-radius: 9px;
    margin-bottom: 15px;
    font-size: 13px;
}

.error {
    color: #ff9999;
    background: #351919;
}

.success {
    color: #8bffb0;
    background: #153321;
}

.service {
    padding: 18px 0;
    border-bottom: 1px solid #252525;
}

.service:last-child {
    border-bottom: none;
}

.service h3 {
    font-size: 15px;
    margin-bottom: 8px;
}

.service p {
    color: #888;
    font-size: 13px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.meta {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-top: 12px;
    flex-wrap: wrap;
}

.tag {
    background: #252525;
    color: #ccc;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
}

.active {
    background: #153321;
    color: #82e9a5;
}

.inactive {
    background: #351919;
    color: #ff9999;
}

.empty {
    text-align: center;
    padding: 35px 10px;
    color: #888;
    font-size: 13px;
}

@media(max-width:850px) {
    .layout {
        grid-template-columns: 1fr;
    }
}

@media(max-width:600px) {
    header {
        padding: 18px 5%;
    }

    .container {
        margin: 30px auto;
    }

    .heading h1 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">PROXY<span>.</span></div>
    <a href="dashboard.php">← DASHBOARD</a>
</header>

<main class="container">

    <div class="heading">
        <small>ADMINISTRATION / CONTENT</small>
        <h1>Service Management</h1>
        <p>Manage the services available on your platform.</p>
    </div>

    <div class="layout">

        <section class="panel">
            <h2>Add New Service</h2>

            <?php if ($error): ?>
                <div class="notice error"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="notice success"><?= e($success) ?></div>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>">

                <label>Service Title</label>
                <input type="text" name="title" maxlength="150"
                    placeholder="Example: Account Recovery" required>

                <label>Category</label>
                <select name="category" required>
                    <option value="">Select category</option>
                    <option value="Verification">Verification</option>
                    <option value="Recovery">Recovery</option>
                    <option value="Removal">Removal</option>
                    <option value="Development">Development</option>
                    <option value="Other">Other</option>
                </select>

                <label>Description</label>
                <textarea name="description"
                    placeholder="Describe your service..."></textarea>

                <button type="submit">+ ADD SERVICE</button>

            </form>
        </section>

        <section class="panel">
            <h2>All Services (<?= $services->num_rows ?>)</h2>

            <?php if ($services->num_rows > 0): ?>

                <?php while ($item = $services->fetch_assoc()): ?>

                    <div class="service">
                        <h3><?= e($item['title']) ?></h3>

                        <p><?= e($item['description'] ?: 'No description provided.') ?></p>

                        <div class="meta">
                            <span class="tag"><?= e($item['category']) ?></span>

                            <span class="tag <?= e($item['status']) ?>">
                                <?= e($item['status']) ?>
                            </span>
                        </div>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty">
                    No services added yet. Add your first service.
                </div>

            <?php endif; ?>
        </section>

    </div>

</main>

</body>
</html>
