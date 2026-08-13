<?php
require_once 'config/db.php';

$property_id = filter_input(INPUT_GET, 'property_id', FILTER_VALIDATE_INT);

if (!$property_id) {
    header('Location: stays.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*,
           (SELECT image_path
            FROM property_images
            WHERE property_id = p.id
            ORDER BY is_cover DESC, id ASC
            LIMIT 1) AS cover_image
    FROM properties p
    WHERE p.id = ? AND p.status = 'active'
");
$stmt->execute([$property_id]);
$property = $stmt->fetch();

if (!$property) {
    header('Location: stays.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $check_in = $_POST['check_in'] ?? '';
    $check_out = $_POST['check_out'] ?? '';
    $guests = max(1, (int)($_POST['guests'] ?? 1));
    $special_requests = trim($_POST['special_requests'] ?? '');

    if ($full_name === '') {
        $errors[] = 'Please enter your full name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($phone === '') {
        $errors[] = 'Please enter your phone number.';
    }

    if (!$check_in || !$check_out || $check_out <= $check_in) {
        $errors[] = 'Please select valid check-in and check-out dates.';
    }

    if ($guests > (int)$property['max_guests']) {
        $errors[] = 'The selected number of guests exceeds this property limit.';
    }

    if (!$errors) {
        $conflictStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM bookings
            WHERE property_id = ?
              AND status IN ('approved', 'checked_in')
              AND check_in < ?
              AND check_out > ?
        ");
        $conflictStmt->execute([$property_id, $check_out, $check_in]);

        if ((int)$conflictStmt->fetchColumn() > 0) {
            $errors[] = 'Those dates are already booked. Please choose different dates.';
        }
    }

    if (!$errors) {
        $start = new DateTime($check_in);
        $end = new DateTime($check_out);
        $nights = (int)$start->diff($end)->days;
        $total = $nights * (float)$property['price_per_night'];

        $insert = $pdo->prepare("
            INSERT INTO bookings
            (property_id, full_name, email, phone, check_in, check_out, guests,
             nights, total_amount, payment_method, payment_status,
             special_requests, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pay_at_checkin', 'unpaid', ?, 'pending')
        ");

        $insert->execute([
            $property_id,
            $full_name,
            $email,
            $phone,
            $check_in,
            $check_out,
            $guests,
            $nights,
            $total,
            $special_requests
        ]);

        $success = 'Your booking request has been submitted. No advance payment is required. Payment is made at check-in after LuxStays confirms your reservation.';
    }
}

$page_title = 'Book Your Stay';
require 'includes/header.php';
?>

<section class="page-hero compact">
    <div class="container">
        <p class="eyebrow">RESERVE YOUR EXPERIENCE</p>
        <h1>Book your <em>stay.</em></h1>
    </div>
</section>

<section class="section">
    <div class="container booking-layout">
        <div class="booking-property">
            <?php if (!empty($property['cover_image'])): ?>
                <img src="uploads/properties/<?= htmlspecialchars($property['cover_image']) ?>" alt="<?= htmlspecialchars($property['name']) ?>">
            <?php endif; ?>
            <p class="property-location"><?= htmlspecialchars($property['location']) ?></p>
            <h2><?= htmlspecialchars($property['name']) ?></h2>
            <p><?= (int)$property['bedrooms'] ?> beds · <?= (int)$property['bathrooms'] ?> baths · <?= (int)$property['max_guests'] ?> guests</p>
            <strong>KSh <?= number_format((float)$property['price_per_night']) ?> / night</strong>
        </div>

        <div class="form-card">
            <h2>Booking Details</h2>

            <?php if ($success): ?>
                <div class="alert success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert error">
                    <?php foreach ($errors as $error): ?>
                        <div><?= htmlspecialchars($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-grid">
                    <label>
                        Full Name
                        <input type="text" name="full_name" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    </label>

                    <label>
                        Email Address
                        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </label>

                    <label>
                        Phone Number
                        <input type="text" name="phone" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </label>

                    <label>
                        Guests
                        <input type="number" name="guests" min="1" max="<?= (int)$property['max_guests'] ?>" value="<?= (int)($_POST['guests'] ?? 1) ?>" required>
                    </label>

                    <label>
                        Check-in
                        <input type="date" name="check_in" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($_POST['check_in'] ?? '') ?>">
                    </label>

                    <label>
                        Check-out
                        <input type="date" name="check_out" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($_POST['check_out'] ?? '') ?>">
                    </label>
                </div>

                <label>
                    Special Requests
                    <textarea name="special_requests" rows="5"><?= htmlspecialchars($_POST['special_requests'] ?? '') ?></textarea>
                </label>

                <div class="payment-notice">
                    <h3>Payment: Pay at Check-in</h3>
                    <p>No advance payment is required when submitting this booking request. Once your booking is approved, the full booking amount is payable at check-in.</p>
                </div>

                <p class="form-note">
                    Booking requests remain pending until approved by the LuxStays admin.
                </p>

                <button class="btn btn-gold full" type="submit">Submit Booking Request</button>
            </form>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
