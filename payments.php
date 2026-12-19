
<?php
$page_title = 'Payment Methods | PROXY';
require_once __DIR__ . '/includes/header.php';
?>

<main class="payment-page">

    <section class="payment-hero">
        <div class="container">
            <span class="section-tag">PAYMENT INFORMATION</span>
            <h1>Simple & <span>Secure Payments.</span></h1>
            <p>
                Flexible payment options for clients worldwide.
                Choose your preferred currency and confirm payment
                details directly with our official team.
            </p>
            <a href="https://t.me/revulet" target="_blank"
               rel="noopener noreferrer" class="payment-btn">
                Contact Official Telegram ↗
            </a>
        </div>
    </section>

    <section class="payment-options container">
        <div class="payment-heading">
            <span class="section-tag">SUPPORTED OPTIONS</span>
            <h2>Available Payment Methods</h2>
            <p>Select a payment option that works best for you.</p>
        </div>

        <div class="payment-grid">

            <article class="payment-card">
                <div class="payment-icon">$</div>
                <span class="payment-label">INTERNATIONAL</span>
                <h3>USD Payments</h3>
                <p>
                    International clients can discuss USD-based
                    payments and available payment arrangements.
                </p>
                <a href="https://t.me/revulet" target="_blank"
                   rel="noopener noreferrer">Discuss USD Payment ↗</a>
            </article>

            <article class="payment-card">
                <div class="payment-icon">₹</div>
                <span class="payment-label">INDIA</span>
                <h3>INR Payments</h3>
                <p>
                    Indian clients can contact us to confirm
                    available INR payment options.
                </p>
                <a href="https://t.me/revulet" target="_blank"
                   rel="noopener noreferrer">Discuss INR Payment ↗</a>
            </article>

            <article class="payment-card">
                <div class="payment-icon">₿</div>
                <span class="payment-label">DIGITAL CURRENCY</span>
                <h3>Cryptocurrency</h3>
                <p>
                    Cryptocurrency payment arrangements may be
                    available. Confirm the supported network
                    and details before making a transaction.
                </p>
                <a href="https://t.me/revulet" target="_blank"
                   rel="noopener noreferrer">Discuss Crypto Payment ↗</a>
            </article>

        </div>
    </section>

    <section class="payment-process">
        <div class="container">
            <div class="payment-heading">
                <span class="section-tag">HOW IT WORKS</span>
                <h2>Payment Process</h2>
            </div>

            <div class="process-grid">
                <div class="process-item">
                    <span>01</span>
                    <h3>Contact Us</h3>
                    <p>Discuss your required service with our official team.</p>
                </div>

                <div class="process-item">
                    <span>02</span>
                    <h3>Confirm Details</h3>
                    <p>Confirm pricing, payment method and service scope.</p>
                </div>

                <div class="process-item">
                    <span>03</span>
                    <h3>Make Payment</h3>
                    <p>Follow the verified payment instructions provided.</p>
                </div>

                <div class="process-item">
                    <span>04</span>
                    <h3>Get Updates</h3>
                    <p>Receive updates about your confirmed request.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="payment-notice container">
        <h3>Important Information</h3>
        <p>
            Always verify payment details through our official
            Telegram account <strong>@revulet</strong>.
            Never send funds to an unverified account. Payment
            availability and service completion depend on the
            confirmed arrangement and applicable platform policies.
        </p>
    </section>

</main>

<style>
.payment-page {
    overflow: hidden;
}

.payment-hero {
    padding: 115px 0 100px;
    text-align: center;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(220,25,45,.19), transparent 58%),
        #080808;
}

.payment-hero .container {
    max-width: 850px;
}

.section-tag {
    color: #ff354d;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
}

.payment-hero h1 {
    margin: 22px 0;
    font-size: clamp(38px, 7vw, 68px);
    line-height: 1.08;
    font-weight: 850;
    color: #fff;
}

.payment-hero h1 span {
    color: #ff354d;
}

.payment-hero p,
.payment-heading p {
    color: #a5a5a5;
    line-height: 1.8;
    max-width: 620px;
    margin: 0 auto;
}

.payment-btn {
    display: inline-block;
    margin-top: 32px;
    padding: 15px 25px;
    border-radius: 7px;
    background: #ed263f;
    color: #fff;
    text-decoration: none;
    font-weight: 750;
    transition: .25s;
}

.payment-btn:hover {
    background: #ff4057;
    transform: translateY(-3px);
    box-shadow: 0 10px 35px rgba(237,38,63,.2);
}

.payment-options {
    padding-top: 90px;
    padding-bottom: 95px;
}

.payment-heading {
    text-align: center;
    margin-bottom: 45px;
}

.payment-heading h2 {
    color: #fff;
    font-size: clamp(27px, 4vw, 40px);
    margin: 15px 0;
}

.payment-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.payment-card {
    padding: 32px;
    border: 1px solid #252525;
    border-radius: 13px;
    background: linear-gradient(145deg, #151515, #0b0b0b);
    transition: .3s;
}

.payment-card:hover {
    border-color: rgba(255,53,77,.65);
    transform: translateY(-6px);
}

.payment-icon {
    width: 53px;
    height: 53px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: rgba(255,53,77,.1);
    color: #ff354d;
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 25px;
}

.payment-label {
    color: #ff354d;
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 800;
}

.payment-card h3 {
    color: #fff;
    font-size: 23px;
    margin: 12px 0;
}

.payment-card p {
    color: #999;
    line-height: 1.8;
    min-height: 105px;
    font-size: 14px;
}

.payment-card a {
    display: inline-block;
    margin-top: 15px;
    color: #ff5367;
    text-decoration: none;
    font-size: 13px;
    font-weight: 750;
}

.payment-process {
    padding: 85px 0;
    background: #101010;
}

.process-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.process-item {
    padding: 25px;
    border-left: 2px solid #ed263f;
    background: #151515;
    border-radius: 0 9px 9px 0;
}

.process-item span {
    color: #ff354d;
    font-size: 25px;
    font-weight: 850;
}

.process-item h3 {
    color: #fff;
    margin: 16px 0 10px;
}

.process-item p {
    color: #999;
    font-size: 13px;
    line-height: 1.7;
}

.payment-notice {
    margin-top: 65px;
    margin-bottom: 70px;
    padding: 27px;
    border: 1px solid #292929;
    border-radius: 10px;
    background: #101010;
}

.payment-notice h3 {
    color: #fff;
    margin-bottom: 12px;
}

.payment-notice p {
    color: #999;
    font-size: 14px;
    line-height: 1.8;
}

.payment-notice strong {
    color: #ff5367;
}

@media(max-width: 850px) {
    .payment-grid {
        grid-template-columns: 1fr;
    }

    .payment-card p {
        min-height: auto;
    }

    .process-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 520px) {
    .payment-hero {
        padding: 85px 0 75px;
    }

    .process-grid {
        grid-template-columns: 1fr;
    }

    .payment-card {
        padding: 25px;
    }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
