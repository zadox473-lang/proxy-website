<?php
require_once __DIR__ . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (
        empty($_SESSION['contact_csrf']) ||
        !hash_equals($_SESSION['contact_csrf'], $token)
    ) {
        $error = 'Invalid request. Please refresh the page.';
    } elseif (!empty($_POST['website'] ?? '')) {
        $error = 'Unable to process your request.';
    } else {
        $name = trim($_POST['customer_name'] ?? '');
        $telegram = trim($_POST['telegram_username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (
            $name === '' ||
            $service === '' ||
            $message === '' ||
            strlen($name) > 120 ||
            strlen($telegram) > 100 ||
            strlen($email) > 190 ||
            strlen($service) > 150 ||
            strlen($message) > 5000
        ) {
            $error = 'Please complete the required fields correctly.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO inquiries
                (customer_name, telegram_username, email, service, message)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                'sssss',
                $name,
                $telegram,
                $email,
                $service,
                $message
            );

            if ($stmt->execute()) {
                $success = 'Your inquiry has been submitted successfully.';
                $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
            } else {
                $error = 'Unable to submit your request. Please try again.';
            }

            $stmt->close();
        }
    }
}

$page_title = 'Contact Us | PROXY';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.contact-page {
    max-width: 1100px;
    width: 90%;
    margin: 75px auto;
}

.contact-heading {
    text-align: center;
    margin-bottom: 45px;
}

.contact-heading small {
    color: #ff4141;
    letter-spacing: 3px;
}

.contact-heading h1 {
    font-size: clamp(32px, 5vw, 48px);
    margin: 15px 0;
}

.contact-heading p {
    color: #999;
    line-height: 1.7;
}

.contact-grid {
    display: grid;
    grid-template-columns: .8fr 1.2fr;
    gap: 25px;
}

.contact-info,
.contact-form {
    background: linear-gradient(145deg, #151515, #0c0c0c);
    border: 1px solid #292929;
    border-radius: 18px;
    padding: 30px;
}

.contact-info h2,
.contact-form h2 {
    font-size: 21px;
    margin-bottom: 15px;
}

.contact-info p {
    color: #999;
    font-size: 13px;
    line-height: 1.8;
}

.contact-detail {
    margin-top: 28px;
    padding: 17px;
    background: #191919;
    border: 1px solid #292929;
    border-radius: 10px;
}

.contact-detail span {
    display: block;
    color: #777;
    font-size: 11px;
    margin-bottom: 8px;
}

.contact-detail a {
    color: #ff5555;
    text-decoration: none;
    font-weight: bold;
}

.contact-form label {
    display: block;
    color: #aaa;
    font-size: 12px;
    margin: 17px 0 8px;
}

.contact-form input,
.contact-form select,
.contact-form textarea {
    width: 100%;
    padding: 14px;
    border-radius: 9px;
    border: 1px solid #303030;
    background: #090909;
    color: white;
    outline: none;
    font: inherit;
    font-size: 13px;
}

.contact-form input:focus,
.contact-form select:focus,
.contact-form textarea:focus {
    border-color: #ff4141;
}

.contact-form textarea {
    min-height: 125px;
    resize: vertical;
}

.contact-form button {
    width: 100%;
    padding: 15px;
    margin-top: 22px;
    border: none;
    border-radius: 9px;
    color: white;
    font-weight: bold;
    background: linear-gradient(110deg, #ff3030, #c90000);
    cursor: pointer;
}

.contact-alert {
    padding: 13px;
    border-radius: 9px;
    margin-bottom: 15px;
    font-size: 13px;
}

.contact-success {
    background: #153321;
    color: #8bffb0;
}

.contact-error {
    background: #351919;
    color: #ff9999;
}

.hp-field {
    position: absolute;
    left: -9999px;
}

@media(max-width:750px) {
    .contact-grid {
        grid-template-columns: 1fr;
    }

    .contact-page {
        margin: 45px auto;
    }

    .contact-info,
    .contact-form {
        padding: 22px;
    }
}
</style>

<main class="contact-page">

    <div class="contact-heading">
        <small>LET'S WORK TOGETHER</small>
        <h1>Contact <span style="color:#ff4141">PROXY.</span></h1>
        <p>
            Have a project or service requirement?
            Send us your inquiry and our team will review it.
        </p>
    </div>

    <div class="contact-grid">

        <section class="contact-info">
            <h2>Let's Connect</h2>

            <p>
                Tell us what you need. Share your requirements
                and we'll guide you through the next steps.
            </p>

            <div class="contact-detail">
                <span>OFFICIAL TELEGRAM</span>
                <a href="https://t.me/revulet" target="_blank" rel="noopener noreferrer">
                    @revulet ↗
                </a>
            </div>

            <div class="contact-detail">
                <span>RESPONSE PROCESS</span>
                <p>Every inquiry is reviewed individually.</p>
            </div>
        </section>

        <section class="contact-form">
            <h2>Send an Inquiry</h2>

            <?php if ($success): ?>
                <div class="contact-alert contact-success">
                    <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="contact-alert contact-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php">

                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['contact_csrf'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="hp-field" aria-hidden="true">
                    <label>Website</label>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <label>Your Name *</label>
                <input type="text" name="customer_name" maxlength="120"
                    placeholder="Enter your name" required>

                <label>Telegram Username</label>
                <input type="text" name="telegram_username" maxlength="100"
                    placeholder="@username">

                <label>Email Address</label>
                <input type="email" name="email" maxlength="190"
                    placeholder="you@example.com">

                <label>Service Required *</label>
                <select name="service" required>
                    <option value="">Choose a service</option>
                    <option value="Verification Support">Verification Support</option>
                    <option value="Account Recovery Assistance">Account Recovery Assistance</option>
                    <option value="Content Removal Assistance">Content Removal Assistance</option>
                    <option value="Development">Development</option>
                    <option value="Digital Products">Digital Products</option>
                    <option value="Other">Other</option>
                </select>

                <label>Describe Your Requirement *</label>
                <textarea name="message" maxlength="5000"
                    placeholder="Tell us about your requirements..."
                    required></textarea>

                <button type="submit">SUBMIT INQUIRY ↗</button>

            </form>
        </section>

    </div>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
