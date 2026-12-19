<?php
require_once __DIR__ . '/config/database.php';

$page_title = 'Digital Products | PROXY';

$products = $conn->query(
    "SELECT id, name, description, price, currency
     FROM products
     WHERE status = 'active'
     ORDER BY created_at DESC"
);

require_once __DIR__ . '/includes/header.php';

function productEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<style>
.products-page {
    width: 90%;
    max-width: 1200px;
    margin: 75px auto;
}

.products-hero {
    text-align: center;
    margin-bottom: 55px;
}

.products-hero small {
    color: #ff4545;
    letter-spacing: 3px;
    font-size: 11px;
}

.products-hero h1 {
    font-size: clamp(34px, 5vw, 52px);
    margin: 16px 0;
}

.products-hero h1 span {
    color: #ff3939;
}

.products-hero p {
    color: #999;
    max-width: 600px;
    margin: auto;
    line-height: 1.8;
    font-size: 14px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.product-card {
    background: linear-gradient(145deg, #171717, #0c0c0c);
    border: 1px solid #292929;
    border-radius: 17px;
    padding: 25px;
    transition: .3s;
}

.product-card:hover {
    transform: translateY(-5px);
    border-color: #a52b2b;
    box-shadow: 0 15px 35px rgba(255, 30, 30, .08);
}

.product-number {
    color: #ff4848;
    font-size: 11px;
    letter-spacing: 2px;
}

.product-card h2 {
    font-size: 19px;
    margin: 18px 0 12px;
}

.product-card p {
    color: #999;
    font-size: 13px;
    line-height: 1.8;
    min-height: 65px;
    overflow-wrap: anywhere;
}

.product-price {
    color: #ff5555;
    font-size: 17px;
    font-weight: bold;
    margin-top: 20px;
}

.product-button {
    display: block;
    text-align: center;
    background: linear-gradient(110deg, #ff3030, #bd0000);
    color: white;
    padding: 13px;
    border-radius: 9px;
    margin-top: 20px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    transition: .2s;
}

.product-button:hover {
    filter: brightness(1.15);
}

.empty-products {
    text-align: center;
    padding: 65px 20px;
    border: 1px solid #292929;
    border-radius: 17px;
    background: #111;
    color: #999;
    grid-column: 1 / -1;
}

.empty-products h2 {
    color: white;
    margin-bottom: 12px;
}

.product-note {
    color: #777;
    font-size: 11px;
    text-align: center;
    line-height: 1.8;
    margin-top: 35px;
}

@media(max-width:900px) {
    .products-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:600px) {
    .products-page {
        margin: 45px auto;
    }

    .products-grid {
        grid-template-columns: 1fr;
    }

    .product-card p {
        min-height: auto;
    }
}
</style>

<main class="products-page">

    <section class="products-hero">
        <small>PROXY / DIGITAL SOLUTIONS</small>

        <h1>Explore Our <span>Products.</span></h1>

        <p>
            Discover our available digital solutions.
            Every requirement is reviewed individually
            to help you find the right option.
        </p>
    </section>

    <section class="products-grid">

        <?php if ($products && $products->num_rows > 0): ?>

            <?php $number = 1; ?>

            <?php while ($product = $products->fetch_assoc()): ?>

                <article class="product-card">

                    <span class="product-number">
                        PRODUCT / <?= str_pad($number++, 2, '0', STR_PAD_LEFT) ?>
                    </span>

                    <h2>
                        <?= productEscape($product['name']) ?>
                    </h2>

                    <p>
                        <?= nl2br(productEscape(
                            $product['description'] ?: 'Contact us for product details.'
                        )) ?>
                    </p>

                    <div class="product-price">
                        <?php if ($product['price'] !== null): ?>
                            <?= productEscape($product['currency']) ?>
                            <?= productEscape(number_format((float)$product['price'], 2)) ?>
                        <?php else: ?>
                            Price on Request
                        <?php endif; ?>
                    </div>

                    <a
                        class="product-button"
                        href="https://t.me/revulet"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        ENQUIRE NOW ↗
                    </a>

                </article>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-products">
                <h2>Products Coming Soon</h2>
                <p>Our available digital solutions will appear here.</p>
            </div>

        <?php endif; ?>

    </section>

    <p class="product-note">
        Product availability and pricing may change.
        All services are subject to applicable platform policies and terms.
    </p>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
