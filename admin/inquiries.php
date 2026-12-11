<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
$inquiries = db()->query('SELECT id, name, email, phone, message, submitted_at FROM contact_inquiries ORDER BY submitted_at DESC')->fetchAll();
$pageTitle = 'Contact inquiries | Aprik Collado';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><div class="admin-top"><div><span class="eyebrow">Staff portal</span><h1>Contact inquiries</h1></div><a class="text-link" href="<?= e(appUrl('/admin/index.php')) ?>">← Dashboard</a></div><nav class="admin-nav" aria-label="Admin navigation"><a href="<?= e(appUrl('/admin/index.php')) ?>">Overview</a><a href="<?= e(appUrl('/admin/obituaries.php')) ?>">Obituaries</a><a href="<?= e(appUrl('/admin/tributes.php')) ?>">Guestbook moderation</a><a href="<?= e(appUrl('/admin/inquiries.php')) ?>">Inquiries</a></nav>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Received</th><th>Contact</th><th>Message</th></tr></thead><tbody><?php if (!$inquiries): ?><tr><td colspan="3">No inquiries have been received.</td></tr><?php endif; ?><?php foreach ($inquiries as $inquiry): ?><tr><td><?= e(formatDate($inquiry['submitted_at'])) ?></td><td><?= e($inquiry['name']) ?><br><a href="mailto:<?= e($inquiry['email']) ?>"><?= e($inquiry['email']) ?></a><?php if ($inquiry['phone']): ?><br><?= e($inquiry['phone']) ?><?php endif; ?></td><td><?= nl2br(e($inquiry['message'])) ?></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
