<?php
$page_title = 'Contact LuxStays';
require 'includes/header.php';

$sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (name, email, phone, message)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $email, $phone, $message]);
        $sent = true;
    }
}
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">GET IN TOUCH</p>
        <h1>Contact <em>LuxStays.</em></h1>
        <p>We're here to help with enquiries, bookings and assistance.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-layout">
        <div class="contact-info">
            <h2>Let's talk.</h2>
            <p>Reach out and our team will get back to you.</p>

            <div class="contact-line">
                <strong>Phone</strong>
                <span>+254 700 000 000</span>
            </div>

            <div class="contact-line">
                <strong>Email</strong>
                <span>info@luxstays.co.ke</span>
            </div>

            <div class="contact-line">
                <strong>Location</strong>
                <span>Nairobi, Kenya</span>
            </div>
        </div>

        <div class="form-card">
            <h2>Send a message</h2>

            <?php if ($sent): ?>
                <div class="alert success">Thank you. Your message has been received.</div>
            <?php endif; ?>

            <form method="POST">
                <label>
                    Name
                    <input type="text" name="name" required>
                </label>

                <label>
                    Email
                    <input type="email" name="email" required>
                </label>

                <label>
                    Phone
                    <input type="text" name="phone">
                </label>

                <label>
                    Message
                    <textarea name="message" rows="6" required></textarea>
                </label>

                <button class="btn btn-gold" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
