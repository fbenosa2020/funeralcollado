<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Obituaries & Memorials | Aprik Collado';
$activePage = 'obituaries';
$people = db()->query('SELECT id, full_name, birth_date, death_date, photo_url, biography FROM obituaries ORDER BY death_date DESC, created_at DESC')->fetchAll();
$years = array();
foreach ($people as $person) {
    $years[date('Y', strtotime($person['death_date']))] = true;
}
$years = array_keys($years);
rsort($years);
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="breadcrumbs"><a href="<?= e(appUrl('/index.php')) ?>">Home</a> / Obituaries</div><span class="eyebrow">A place to remember</span><h1>Lives remembered here</h1><p>Each life leaves its own kind of light. Find a memorial, share a memory, or leave a message of support for a family.</p></div></section>
<section class="section"><div class="container">
    <div class="obituary-carousel" data-obituary-carousel aria-label="Obituary photo carousel" aria-roledescription="carousel">
        <div class="obituary-carousel-viewport">
            <div class="obituary-carousel-track" data-obituary-carousel-track>
                <figure class="obituary-carousel-slide" data-obituary-carousel-slide><img src="<?= e(appUrl('/images/orbituaries/2ba8d3e6-639a-4102-9b0d-12338695617d.jfif')) ?>" alt="Obituary memorial"><figcaption><span>In loving memory</span><strong>Gone from sight, never from our hearts</strong></figcaption></figure>
                <figure class="obituary-carousel-slide" data-obituary-carousel-slide><img src="<?= e(appUrl('/images/orbituaries/8b1280eb-4ca3-4e6f-99d4-1e13b34f8e2c.jfif')) ?>" alt="Obituary memorial"><figcaption><span>A life well lived</span><strong>Forever remembered with love</strong></figcaption></figure>
                <figure class="obituary-carousel-slide" data-obituary-carousel-slide><img src="<?= e(appUrl('/images/orbituaries/54a93229-aaa1-4000-a00d-7d875b21496f.jfif')) ?>" alt="Obituary memorial"><figcaption><span>Always cherished</span><strong>Their memory lives on in every heart</strong></figcaption></figure>
                <figure class="obituary-carousel-slide" data-obituary-carousel-slide><img src="<?= e(appUrl('/images/orbituaries/84733f1c-a48c-4451-a9e5-685145f4f622.jfif')) ?>" alt="Obituary memorial"><figcaption><span>Deeply missed</span><strong>Love leaves a memory no time can erase</strong></figcaption></figure>
            </div>
        </div>
        <div class="obituary-carousel-controls">
            <button class="obituary-carousel-arrow" type="button" data-obituary-carousel-previous aria-label="Previous obituary photo">&#8592;</button>
            <div class="obituary-carousel-dots" data-obituary-carousel-dots aria-label="Choose obituary photo"></div>
            <button class="obituary-carousel-arrow" type="button" data-obituary-carousel-next aria-label="Next obituary photo">&#8594;</button>
        </div>
    </div>
    <div class="filter-bar" role="search"><label class="sr-only" for="obituary-search">Search memorials by name</label><input id="obituary-search" type="search" placeholder="Search by name…" data-obituary-search><label class="sr-only" for="obituary-year">Filter by year of passing</label><select id="obituary-year" data-obituary-year><option value="">All years</option><?php foreach ($years as $year): ?><option value="<?= e($year) ?>"><?= e($year) ?></option><?php endforeach; ?></select></div>
    <div class="obituary-grid">
        <?php if (!$people): ?><div class="empty-state">No memorials are listed at this time. Please check back soon.</div><?php endif; ?>
        <?php foreach ($people as $person): $deathYear = date('Y', strtotime($person['death_date'])); ?>
            <article class="obituary-card obit-card" data-obituary-card data-year="<?= e($deathYear) ?>" data-search="<?= e(mb_strtolower($person['full_name'], 'UTF-8')) ?>"><div class="obit-top"><img class="obit-photo" src="<?= obituaryPhoto($person['photo_url'], (int) $person['id']) ?>" alt="" loading="lazy"><div><h3><?= e($person['full_name']) ?></h3><div class="obit-dates"><?= e(formatDate($person['birth_date'])) ?> – <?= e(formatDate($person['death_date'])) ?></div></div></div><p><?= e(mb_strimwidth(strip_tags($person['biography']), 0, 115, '…', 'UTF-8')) ?></p><a class="text-link" href="<?= e(appUrl('/memorial.php?id=' . (int) $person['id'])) ?>">View memorial <span aria-hidden="true">→</span></a></article>
        <?php endforeach; ?>
    </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
