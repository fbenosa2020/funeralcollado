<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Funeral Services & Pricing | Aprik Collado';
$activePage = 'services';
$services = db()->query('SELECT service_name, description, price_range, category FROM services ORDER BY category, id')->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero services-hero"><div class="container services-hero-grid"><div><div class="breadcrumbs"><a href="<?= e(appUrl('/index.php')) ?>">Home</a> / Services</div><span class="eyebrow">Thoughtful choices, clear guidance</span><h1>Care for every kind of goodbye</h1><p>We’ll walk you through each decision with compassion and clarity. These services are a starting point—we can tailor every detail to your family’s wishes.</p></div><img class="services-hero-photo" src="<?= e(appUrl('/assets/images/aprik-collado-funeral-home.jpg')) ?>" alt="The Aprik Collado Funeral Services home" loading="lazy" decoding="async"></div></section>
<section class="section"><div class="container">
    <?php if (!$services): ?>
        <div class="empty-state">Service options will be listed here soon. Please contact us for current information.</div>
    <?php else: ?>
        <div class="service-carousel" data-service-carousel role="region" aria-label="Our services" aria-roledescription="carousel">
            <div class="service-carousel-viewport">
                <div class="service-carousel-track" data-carousel-track>
                    <?php foreach ($services as $index => $service): ?>
                        <article class="service-slide" data-carousel-slide role="group" aria-roledescription="slide" aria-label="<?= (int) ($index + 1) ?> of <?= count($services) ?>: <?= e($service['service_name']) ?>">
                            <div class="service-slide-number" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></div>
                            <div class="service-slide-content">
                                <span class="category-label"><?= e($service['category']) ?></span>
                                <h2><?= e($service['service_name']) ?></h2>
                                <p><?= e($service['description']) ?></p>
                            </div>
                            <div class="service-slide-price"><span>Pricing</span><strong><?= e($service['price_range']) ?></strong></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="service-carousel-controls" data-carousel-controls>
                <div class="service-carousel-dots" data-carousel-dots role="group" aria-label="Choose a service"></div>
                <div class="service-carousel-actions">
                    <button class="service-carousel-toggle" type="button" data-carousel-toggle aria-label="Pause automatic slide rotation">Pause</button>
                    <button class="service-carousel-arrow" type="button" data-carousel-previous aria-label="Previous service"><span aria-hidden="true">←</span></button>
                    <button class="service-carousel-arrow" type="button" data-carousel-next aria-label="Next service"><span aria-hidden="true">→</span></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="note-box"><strong>A note about pricing:</strong> Every family’s needs are different. We’ll provide a clear, itemized estimate before you make any decisions. No pressure, no surprises.</div>
    <div class="section-heading" style="margin:65px 0 28px"><div><span class="eyebrow">A guide at your pace</span><h2 style="margin-top:13px">Planning with a little more peace</h2></div></div>
    <div class="service-grid"><article class="service-card"><div class="service-icon" aria-hidden="true">01</div><h3>Tell us what matters</h3><p>We begin by listening. Share the stories, traditions, and wishes you want us to honor.</p></article><article class="service-card"><div class="service-icon" aria-hidden="true">02</div><h3>Explore your options</h3><p>Your care guide explains the possibilities and costs, giving you time and space to decide.</p></article><article class="service-card"><div class="service-icon" aria-hidden="true">03</div><h3>We handle the details</h3><p>From arrangements to the day itself, we coordinate the practical pieces so you can be present.</p></article></div>
</div></section>
<section class="care-band"><div class="container care-inner"><div><h2>Questions? We’re listening.</h2><p>Talk through your options with a caring member of our team.</p></div><a class="button" href="<?= e(appUrl('/contact.php')) ?>">Contact a care guide <span aria-hidden="true">↗</span></a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
