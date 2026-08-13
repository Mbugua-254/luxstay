<?php
require_once 'config/db.php';

$page_title = 'Our Stays';

$stmt = $pdo->query("
    SELECT p.*,
           (SELECT image_path
            FROM property_images
            WHERE property_id = p.id
            ORDER BY is_cover DESC, id ASC
            LIMIT 1) AS cover_image
    FROM properties p
    WHERE p.status = 'active'
    ORDER BY p.featured DESC, p.created_at DESC
");
$properties = $stmt->fetchAll();

require 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="eyebrow">OUR COLLECTION</p>
        <h1>Find your next <em>stay.</em></h1>
        <p>Explore our handpicked selection of premium properties.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="property-grid property-grid-light">
            <?php if (!$properties): ?>
                <div class="empty-state light">
                    <h3>No stays available</h3>
                    <p>Check back soon for new LuxStays properties.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($properties as $property): ?>
                <article class="property-card light-card">
                    <a href="property.php?id=<?= (int)$property['id'] ?>">
                        <div class="property-image">
                            <?php if (!empty($property['cover_image'])): ?>
                                <img src="uploads/properties/<?= htmlspecialchars($property['cover_image']) ?>" alt="<?= htmlspecialchars($property['name']) ?>">
                            <?php else: ?>
                                <div class="image-placeholder">LUXSTAYS</div>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="property-body">
                        <p class="property-location"><?= htmlspecialchars($property['location']) ?></p>
                        <h3><?= htmlspecialchars($property['name']) ?></h3>
                        <p class="property-description">
                            <?= htmlspecialchars(mb_strimwidth($property['description'], 0, 115, '...')) ?>
                        </p>
                        <div class="property-price">
                            <strong>KSh <?= number_format((float)$property['price_per_night']) ?></strong>
                            <span>/ night</span>
                        </div>
                        <a class="small-link" href="property.php?id=<?= (int)$property['id'] ?>">View Property →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
