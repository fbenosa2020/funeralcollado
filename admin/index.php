<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
$counts = array(
    'obituaries' => (int) db()->query('SELECT COUNT(*) FROM obituaries')->fetchColumn(),
    'pending' => (int) db()->query("SELECT COUNT(*) FROM tributes WHERE status = 'pending'")->fetchColumn(),
    'inquiries' => (int) db()->query('SELECT COUNT(*) FROM contact_inquiries')->fetchColumn(),
);
$pageTitle = 'Admin dashboard | Aprik Collado';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><div class="admin-top"><div><span class="eyebrow">Staff portal</span><h1>Dashboard</h1><p class="muted">Signed in as <?= e($_SESSION['admin_email']) ?></p></div><form class="inline-form" method="post" action="<?= e(appUrl('/admin/logout.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button class="button button-secondary" type="submit">Sign out</button></form></div>
    <nav class="admin-nav" aria-label="Admin navigation"><a href="<?= e(appUrl('/admin/index.php')) ?>">Overview</a><a href="<?= e(appUrl('/admin/obituaries.php')) ?>">Obituaries</a><a href="<?= e(appUrl('/admin/tributes.php')) ?>">Guestbook moderation</a><a href="<?= e(appUrl('/admin/inquiries.php')) ?>">Inquiries</a></nav>
    <?php if ($message = flash('success')): ?><div class="form-success" role="status"><?= e($message) ?></div><?php endif; ?>
    <div class="stats-grid"><div class="stat"><strong><?= $counts['obituaries'] ?></strong><span>Memorials</span></div><div class="stat"><strong><?= $counts['pending'] ?></strong><span>Tributes awaiting review</span></div><div class="stat"><strong><?= $counts['inquiries'] ?></strong><span>Contact inquiries</span></div></div>
    <div class="admin-card"><h2 style="font-size:26px;margin-bottom:10px">A note on care</h2><p class="muted">Guestbook messages are held for review before they appear publicly. Please respond to inquiries through your organization’s approved channels and avoid including sensitive personal information in public memorials.</p><a class="text-link" href="<?= e(appUrl('/admin/obituaries.php')) ?>">Manage memorials →</a></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
