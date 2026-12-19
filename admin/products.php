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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Invalid request. Refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add' || $action === 'update') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $priceInput = trim($_POST['price'] ?? '');
            $currency = strtoupper(trim($_POST['currency'] ?? 'USD'));

            $allowedCurrencies = ['USD', 'INR'];

            if (
                $name === '' ||
                strlen($name) > 150 ||
                strlen($description) > 5000 ||
                !in_array($currency, $allowedCurrencies, true)
            ) {
                $error = 'Please check the product details.';
            } elseif ($priceInput !== '' &&
                (!is_numeric($priceInput) ||
                (float)$priceInput < 0 ||
                (float)$priceInput > 99999999)) {
                $error = 'Enter a valid price.';
            } else {
                $price = $priceInput === '' ? null : (float)$priceInput;

                if ($action === 'add') {
                    $stmt = $conn->prepare(
                        "INSERT INTO products (name, description, price, currency)
                         VALUES (?, ?, ?, ?)"
                    );
                    $stmt->bind_param('ssds', $name, $description, $price, $currency);
                } else {
                    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

                    if (!$id || $id < 1) {
                        $error = 'Invalid product ID.';
                    } else {
                        $stmt = $conn->prepare(
                            "UPDATE products
                             SET name=?, description=?, price=?, currency=?
                             WHERE id=?"
                        );
                        $stmt->bind_param('ssdsi', $name, $description, $price, $currency, $id);
                    }
                }

                if (!$error) {
                    if ($stmt->execute()) {
                        $success = $action === 'add'
                            ? 'Product added successfully.'
                            : 'Product updated successfully.';
                    } else {
                        $error = 'Unable to save product.';
                    }
                    $stmt->close();
                }
            }
        } elseif ($action === 'toggle' || $action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if (!$id || $id < 1) {
                $error = 'Invalid product ID.';
            } elseif ($action === 'toggle') {
                $stmt = $conn->prepare(
                    "UPDATE products
                     SET status = IF(status='active','inactive','active')
                     WHERE id=?"
                );
                $stmt->bind_param('i', $id);

                $success = $stmt->execute()
                    ? 'Product status updated.'
                    : '';
                if (!$success) $error = 'Unable to update status.';
                $stmt->close();
            } else {
                $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
                $stmt->bind_param('i', $id);

                $success = $stmt->execute()
                    ? 'Product deleted successfully.'
                    : '';
                if (!$success) $error = 'Unable to delete product.';
                $stmt->close();
            }
        } else {
            $error = 'Unknown action.';
        }
    }
}

$editProduct = null;

if (isset($_GET['edit'])) {
    $editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);

    if ($editId && $editId > 0) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $editProduct = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

$products = $conn->query(
    "SELECT * FROM products ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products | PROXY Admin</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{background:#080808;color:#f5f5f5;font-family:Arial,sans-serif;min-height:100vh}
header{padding:20px 6%;background:#0d0d0d;border-bottom:1px solid #252525;display:flex;justify-content:space-between;align-items:center}
.logo{font-size:25px;font-weight:900;letter-spacing:2px}
.logo span{color:#ff3434}
header a{color:#ff5555;text-decoration:none;font-size:12px}
.container{width:92%;max-width:1200px;margin:42px auto}
.heading small{color:#ff4545;letter-spacing:3px;font-size:10px}
.heading h1{font-size:32px;margin:12px 0}
.heading p{color:#888;font-size:13px}
.layout{display:grid;grid-template-columns:350px 1fr;gap:22px;margin-top:28px;align-items:start}
.panel{background:linear-gradient(145deg,#151515,#0d0d0d);border:1px solid #292929;border-radius:16px;padding:23px}
.panel h2{font-size:18px;margin-bottom:18px}
label{display:block;color:#aaa;font-size:12px;margin:15px 0 8px}
input,textarea,select{width:100%;padding:13px;background:#090909;border:1px solid #303030;border-radius:8px;color:white;outline:none;font-size:13px}
input:focus,textarea:focus,select:focus{border-color:#ff4141}
textarea{resize:vertical;min-height:90px}
.btn{display:inline-block;border:0;border-radius:8px;padding:11px 15px;font-size:11px;font-weight:bold;cursor:pointer;text-decoration:none;text-align:center}
.primary{background:linear-gradient(110deg,#ff2929,#c90000);color:white;width:100%;margin-top:18px;padding:14px}
.edit{background:#222;color:#ddd}
.toggle{background:#252525;color:#ffb36b}
.delete{background:#391919;color:#ff8888}
.cancel{display:block;text-align:center;color:#888;margin-top:14px;font-size:12px}
.notice{padding:12px;border-radius:8px;margin-bottom:14px;font-size:12px}
.error{background:#351919;color:#ff9999}
.success{background:#153321;color:#8bffb0}
.product{padding:19px 0;border-bottom:1px solid #252525}
.product:last-child{border-bottom:0}
.product h3{font-size:15px;margin-bottom:8px}
.product p{color:#888;font-size:12px;line-height:1.6;overflow-wrap:anywhere}
.meta{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:12px}
.tag{background:#252525;color:#ccc;padding:6px 9px;border-radius:20px;font-size:10px}
.active{background:#153321;color:#83e6a4}
.inactive{background:#351919;color:#ff9999}
.actions{display:flex;gap:7px;flex-wrap:wrap;margin-top:14px}
.price{color:#ff6464;font-weight:bold;font-size:13px}
.empty{text-align:center;color:#777;padding:35px 10px;font-size:13px}
@media(max-width:850px){.layout{grid-template-columns:1fr}}
@media(max-width:600px){header{padding:18px 5%}.container{margin:30px auto}.heading h1{font-size:27px}.panel{padding:17px}}
</style>
</head>
<body>

<header>
    <div class="logo">PROXY<span>.</span></div>
    <a href="dashboard.php">← DASHBOARD</a>
</header>

<main class="container">

    <div class="heading">
        <small>ADMINISTRATION / INVENTORY</small>
        <h1>Product Management</h1>
        <p>Manage your digital product listings and pricing.</p>
    </div>

    <div class="layout">

        <section class="panel">
            <h2><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h2>

            <?php if ($error): ?>
                <div class="notice error"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="notice success"><?= e($success) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'add' ?>">

                <?php if ($editProduct): ?>
                    <input type="hidden" name="id" value="<?= (int)$editProduct['id'] ?>">
                <?php endif; ?>

                <label>Product Name</label>
                <input type="text" name="name" maxlength="150" required
                    value="<?= e($editProduct['name'] ?? '') ?>"
                    placeholder="Enter product name">

                <label>Description</label>
                <textarea name="description" maxlength="5000"
                    placeholder="Product details..."><?= e($editProduct['description'] ?? '') ?></textarea>

                <label>Price</label>
                <input type="number" name="price" min="0" step="0.01"
                    value="<?= e($editProduct['price'] ?? '') ?>"
                    placeholder="Leave blank if price is on request">

                <label>Currency</label>
                <select name="currency">
                    <option value="USD" <?= ($editProduct['currency'] ?? 'USD') === 'USD' ? 'selected' : '' ?>>USD ($)</option>
                    <option value="INR" <?= ($editProduct['currency'] ?? '') === 'INR' ? 'selected' : '' ?>>INR (₹)</option>
                </select>

                <button class="btn primary" type="submit">
                    <?= $editProduct ? 'SAVE CHANGES' : '+ ADD PRODUCT' ?>
                </button>

                <?php if ($editProduct): ?>
                    <a class="cancel" href="products.php">Cancel editing</a>
                <?php endif; ?>
            </form>
        </section>

        <section class="panel">
            <h2>All Products (<?= $products->num_rows ?>)</h2>

            <?php if ($products->num_rows > 0): ?>

                <?php while ($item = $products->fetch_assoc()): ?>

                    <article class="product">
                        <h3><?= e($item['name']) ?></h3>

                        <p><?= e($item['description'] ?: 'No description provided.') ?></p>

                        <div class="meta">
                            <span class="price">
                                <?= $item['price'] !== null
                                    ? e($item['currency']) . ' ' . e(number_format((float)$item['price'], 2))
                                    : 'Price on request' ?>
                            </span>

                            <span class="tag <?= e($item['status']) ?>">
                                <?= e($item['status']) ?>
                            </span>
                        </div>

                        <div class="actions">

                            <a class="btn edit"
                               href="products.php?edit=<?= (int)$item['id'] ?>">
                               EDIT
                            </a>

                            <form method="POST">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button class="btn toggle" type="submit">
                                    <?= $item['status'] === 'active' ? 'DEACTIVATE' : 'ACTIVATE' ?>
                                </button>
                            </form>

                            <form method="POST"
                                  onsubmit="return confirm('Permanently delete this product?');">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button class="btn delete" type="submit">DELETE</button>
                            </form>

                        </div>
                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty">No products added yet.</div>

            <?php endif; ?>
        </section>

    </div>
</main>

</body>
</html>
