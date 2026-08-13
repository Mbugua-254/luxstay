<?php
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: stays.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND status = 'active'");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    header('Location: stays.php');
    exit;
}

$imageStmt = $pdo->prepare("
    SELECT * FROM property_images
    WHERE property_id = ?
    ORDER BY is_cover DESC, id ASC
");
$imageStmt->execute([$id]);
$images = $imageStmt->fetchAll();

$page_title = $property['name'];
require 'includes/header.php';
?>

<section class="property-detail">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Home</a> / <a href="stays.php">Stays</a> / <?= htmlspecialchars($property['name']) ?>
        </div>

        <div class="gallery-grid">
            <?php if ($images): ?>
                <div class="gallery-main">
                    <img src="uploads/properties/<?= htmlspecialchars($images[0]['image_path']) ?>" alt="<?= htmlspecialchars($property['name']) ?>">
                </div>

                <div class="gallery-side">
                    <?php foreach (array_slice($images, 1, 4) as $image): ?>
                        <img src="uploads/properties/<?= htmlspecialchars($image['image_path']) ?>" alt="<?= htmlspecialchars($property['name']) ?>">
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="gallery-main placeholder-large">LUXSTAYS</div>
            <?php endif; ?>
        </div>

        <div class="property-detail-header">
            <div>
                <p class="property-location"><?= htmlspecialchars($property['location']) ?></p>
                <h1><?= htmlspecialchars($property['name']) ?></h1>
                <p class="property-meta large">
                    <?= (int)$property['bedrooms'] ?> Bedrooms
                    · <?= (int)$property['bathrooms'] ?> Bathrooms
                    · <?= (int)$property['max_guests'] ?> Guests
                </p>
            </div>

            <div class="detail-price">
                <strong>KSh <?= number_format((float)$property['price_per_night']) ?></strong>
                <span>/ night</span>
                <a class="btn btn-gold" href="book.php?property_id=<?= (int)$property['id'] ?>">Book Now</a>
            </div>
        </div>

        <div class="detail-content">
            <div>
                <h2>About this stay</h2>
                <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
            </div>

            <aside class="amenities-box">
                <h3>Amenities</h3>
                <div class="amenities-list">
                    <?php
                    $amenities = array_filter(array_map('trim', explode(',', $property['amenities'] ?? '')));
                    foreach ($amenities as $amenity):
                    ?>
                        <span>✓ <?= htmlspecialchars($amenity) ?></span>
                    <?php endforeach; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
