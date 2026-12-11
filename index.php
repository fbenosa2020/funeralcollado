<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Aprik Collado | Funeral Services';
$activePage = 'home';
$recent = db()->query('SELECT id, full_name, birth_date, death_date, photo_url FROM obituaries ORDER BY created_at DESC LIMIT 3')->fetchAll();
$services = db()->query('SELECT service_name, description, category FROM services ORDER BY id ASC LIMIT 3')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy"><span class="eyebrow">Compassionate. Professional. Dignified.</span><h1>Honoring Lives,<br>Supporting Families.</h1><p>We provide respectful, personal funeral care to help you through life’s most difficult moments. Our team is here to listen, guide, and help you create a farewell that feels true to your loved one.</p><div class="button-row"><a class="button" href="<?= e(appUrl('/services.php')) ?>">Explore our services <span aria-hidden="true">↗</span></a><a class="text-link" href="<?= e(appUrl('/contact.php#immediate-need')) ?>">Contact us</a></div></div>
        <div class="hero-art hero-photo"><img src="<?= e(appUrl('/assets/images/aprik-collado-funeral-home.jpg')) ?>" alt="Aprik Collado Funeral Services, welcoming families at its funeral home" fetchpriority="high"><div class="hero-photo-caption"><span>Here for you, every step of the way</span><strong>Care rooted in community.</strong></div></div>
    </div>
</section>
<section class="section">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Remembering together</span><h2 style="margin-top:13px">Lives worth celebrating</h2></div><a class="text-link" href="<?= e(appUrl('/obituaries.php')) ?>">Visit the memorial pages <span aria-hidden="true">→</span></a></div>
        <div class="obituary-grid">
            <?php if (!$recent): ?><div class="empty-state">There are no memorials to display just yet. Please check back soon.</div><?php endif; ?>
            <?php foreach ($recent as $person): ?>
                <article class="obituary-card obit-card"><div class="obit-top"><img class="obit-photo" src="<?= obituaryPhoto($person['photo_url'], (int) $person['id']) ?>" alt="" loading="lazy"><div><h3><?= e($person['full_name']) ?></h3><div class="obit-dates"><?= e(formatDate($person['birth_date'])) ?> – <?= e(formatDate($person['death_date'])) ?></div></div></div><a class="text-link" href="<?= e(appUrl('/memorial.php?id=' . (int) $person['id'])) ?>">View memorial <span aria-hidden="true">→</span></a></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="section section-muted">
    <div class="container"><div class="section-heading"><div><span class="eyebrow">A little more support</span><h2 style="margin-top:13px">Care shaped around you</h2></div><p>There is no one right way to say goodbye. We’ll help you find the choices that best reflect your person and your family.</p></div>
        <div class="service-grid">
            <?php if ($services): foreach ($services as $index => $service): ?>
                <article class="service-card"><div class="service-icon" aria-hidden="true"><?= $index === 0 ? '✳' : ($index === 1 ? '○' : '⌂') ?></div><span class="category-label"><?= e($service['category']) ?></span><h3><?= e($service['service_name']) ?></h3><p><?= e($service['description']) ?></p><a class="text-link" href="<?= e(appUrl('/services.php')) ?>">Learn more <span aria-hidden="true">→</span></a></article>
            <?php endforeach; else: ?>
                <div class="empty-state">Service information is being prepared. Please visit again soon.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="care-band"><div class="container care-inner"><div><h2>We’ll take the next step with you.</h2><p>Our care team is here around the clock—whether you need an answer or someone to listen.</p></div><a class="button" href="tel:+639156242974">Call 0915 624 2974 <span aria-hidden="true">↗</span></a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
