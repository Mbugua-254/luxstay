<?php
require_once 'config/db.php';

$page_title = 'Luxury Stays';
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
    LIMIT 6
");
$properties = $stmt->fetchAll();

require 'includes/header.php';
?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow">EXPERIENCE LUXSTAYS</p>
        <h1>Luxury.<br><em>Live LuxStays.</em></h1>
        <p class="hero-copy">
            Premium stays, exceptional comfort and effortless booking.
            Discover spaces designed to make every visit memorable.
        </p>
        <div class="hero-actions">
            <a class="btn btn-gold" href="stays.php">Explore Stays</a>
            <a class="text-link" href="about.php">Discover LuxStays →</a>
        </div>
    </div>
</section>

<section class="feature-strip">
    <div class="container feature-grid">
        <div class="feature-item">
            <span class="feature-icon">✦</span>
            <h3>Premium Locations</h3>
            <p>Carefully selected spaces in convenient locations.</p>
        </div>
        <div class="feature-item">
            <span class="feature-icon">◇</span>
            <h3>Luxury Interiors</h3>
            <p>Stylish, modern and thoughtfully furnished.</p>
        </div>
        <div class="feature-item">
            <span class="feature-icon">◷</span>
            <h3>24/7 Support</h3>
            <p>We're here when you need us.</p>
        </div>
        <div class="feature-item">
            <span class="feature-icon">✓</span>
            <h3>Easy Booking</h3>
            <p>Secure your stay in just a few clicks.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-intro">
        <div>
            <p class="eyebrow dark">WELCOME TO LUXSTAYS</p>
            <h2>Luxury stays,<br><em>crafted for you.</em></h2>
            <p class="lead">
                Whether you're here for business, leisure or a special getaway,
                our spaces are designed to make you feel at home while giving you
                something worth remembering.
            </p>
            <a class="btn btn-dark" href="about.php">Learn More</a>
        </div>

        <div class="intro-card">
            <div class="intro-card-shade"></div>
            <span>STAY DIFFERENT</span>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-heading">
            <div>
                <p class="eyebrow">CURATED FOR YOU</p>
                <h2>Featured Stays</h2>
            </div>
            <a class="text-link gold" href="stays.php">View All Stays →</a>
        </div>

        <div class="property-grid">
            <?php if (!$properties): ?>
                <div class="empty-state">
                    <h3>No properties yet</h3>
                    <p>Properties added from the admin dashboard will appear here.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($properties as $property): ?>
                <article class="property-card">
                    <a href="property.php?id=<?= (int)$property['id'] ?>">
                        <div class="property-image">
                            <?php if (!empty($property['cover_image'])): ?>
                                <img src="uploads/properties/<?= htmlspecialchars($property['cover_image']) ?>" alt="<?= htmlspecialchars($property['name']) ?>">
                            <?php else: ?>
                                <div class="image-placeholder">LUXSTAYS</div>
                            <?php endif; ?>
                            <?php if ((int)$property['featured'] === 1): ?>
                                <span class="badge">FEATURED</span>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="property-body">
                        <p class="property-location"><?= htmlspecialchars($property['location']) ?></p>
                        <h3><?= htmlspecialchars($property['name']) ?></h3>
                        <p class="property-meta">
                            <?= (int)$property['bedrooms'] ?> Beds
                            · <?= (int)$property['bathrooms'] ?> Baths
                            · <?= (int)$property['max_guests'] ?> Guests
                        </p>
                        <div class="property-price">
                            <strong>KSh <?= number_format((float)$property['price_per_night']) ?></strong>
                            <span>/ night</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container cta-box">
        <div>
            <p class="eyebrow dark">READY WHEN YOU ARE</p>
            <h2>Find a stay worth remembering.</h2>
        </div>
        <a class="btn btn-gold" href="stays.php">Book Your Stay</a>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
