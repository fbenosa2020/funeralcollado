<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    if (!$id || !in_array($action, array('approve', 'hide', 'delete'), true)) {
        http_response_code(400);
        exit('Invalid moderation action.');
    }
    if ($action === 'delete') {
        $statement = db()->prepare('DELETE FROM tributes WHERE id = :id');
    } else {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $statement = db()->prepare('UPDATE tributes SET status = :status WHERE id = :id');
        $statement->bindValue(':status', $status);
    }
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    flash('success', 'Guestbook message updated.');
    redirect('/admin/tributes.php');
}
$tributes = db()->query('SELECT t.id, t.author_name, t.message, t.created_at, t.status, o.full_name FROM tributes t JOIN obituaries o ON o.id = t.obituary_id ORDER BY FIELD(t.status, "pending", "approved", "rejected"), t.created_at DESC')->fetchAll();
$pageTitle = 'Moderate guestbook | Aprik Collado';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><div class="admin-top"><div><span class="eyebrow">Staff portal</span><h1>Guestbook messages</h1></div><a class="text-link" href="<?= e(appUrl('/admin/index.php')) ?>">← Dashboard</a></div><nav class="admin-nav" aria-label="Admin navigation"><a href="<?= e(appUrl('/admin/index.php')) ?>">Overview</a><a href="<?= e(appUrl('/admin/obituaries.php')) ?>">Obituaries</a><a href="<?= e(appUrl('/admin/tributes.php')) ?>">Guestbook moderation</a><a href="<?= e(appUrl('/admin/inquiries.php')) ?>">Inquiries</a></nav>
    <?php if ($message = flash('success')): ?><div class="form-success" role="status"><?= e($message) ?></div><?php endif; ?>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Author / memorial</th><th>Message</th><th>Received</th><th>Status</th><th>Moderation</th></tr></thead><tbody>
    <?php if (!$tributes): ?><tr><td colspan="5">No guestbook messages have been submitted.</td></tr><?php endif; ?>
    <?php foreach ($tributes as $tribute): ?><tr><td><?= e($tribute['author_name']) ?><br><span class="muted"><?= e($tribute['full_name']) ?></span></td><td><?= nl2br(e($tribute['message'])) ?></td><td><?= e(formatDate($tribute['created_at'])) ?></td><td><?= e(ucfirst($tribute['status'])) ?></td><td><div class="admin-actions"><?php if ($tribute['status'] !== 'approved'): ?><form class="inline-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $tribute['id'] ?>"><input type="hidden" name="action" value="approve"><button class="small-button" type="submit">Approve</button></form><?php endif; ?><?php if ($tribute['status'] !== 'rejected'): ?><form class="inline-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $tribute['id'] ?>"><input type="hidden" name="action" value="hide"><button class="small-button" type="submit">Hide</button></form><?php endif; ?><form class="inline-form" data-confirm="Permanently delete this message?" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $tribute['id'] ?>"><input type="hidden" name="action" value="delete"><button class="small-button" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
