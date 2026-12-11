<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(404);
    $person = null;
} else {
    $statement = db()->prepare('SELECT * FROM obituaries WHERE id = :id');
    $statement->execute(array(':id' => $id));
    $person = $statement->fetch();
    if (!$person) {
        http_response_code(404);
    }
}
if (!$person) {
    $pageTitle = 'Memorial not found | Aprik Collado';
    require __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><span class="eyebrow">Page not found</span><h1 style="font-size:42px;margin:15px 0">We couldn’t find this memorial.</h1><p class="muted">It may have moved or the link may be incorrect.</p><a class="button" href="' . e(appUrl('/obituaries.php')) . '">Browse memorials</a></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$errors = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $author = trim(isset($_POST['author_name']) ? $_POST['author_name'] : '');
    $message = trim(isset($_POST['message']) ? $_POST['message'] : '');
    if ($author === '' || mb_strlen($author, 'UTF-8') > 100) {
        $errors[] = 'Please enter your name (up to 100 characters).';
    }
    if ($message === '' || mb_strlen($message, 'UTF-8') > 2000) {
        $errors[] = 'Please write a message (up to 2,000 characters).';
    }
    if (!$errors) {
        $insert = db()->prepare("INSERT INTO tributes (obituary_id, author_name, message, status) VALUES (:obituary_id, :author_name, :message, 'pending')");
        $insert->execute(array(':obituary_id' => (int) $person['id'], ':author_name' => $author, ':message' => $message));
        flash('success', 'Thank you for sharing. Your message will appear after our team reviews it.');
        redirect('/memorial.php?id=' . (int) $person['id'] . '#guestbook');
    }
}
$statement = db()->prepare("SELECT author_name, message, created_at FROM tributes WHERE obituary_id = :id AND status = 'approved' ORDER BY created_at DESC");
$statement->execute(array(':id' => (int) $person['id']));
$tributes = $statement->fetchAll();
$pageTitle = $person['full_name'] . ' | Memorial | Aprik Collado';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="breadcrumbs"><a href="<?= e(appUrl('/index.php')) ?>">Home</a> / <a href="<?= e(appUrl('/obituaries.php')) ?>">Obituaries</a> / Memorial</div><span class="eyebrow">In loving memory</span><h1><?= e($person['full_name']) ?></h1><p><?= e(formatDate($person['birth_date'])) ?> – <?= e(formatDate($person['death_date'])) ?></p></div></section>
<section class="section"><div class="container memorial-layout">
    <aside class="memorial-aside"><img class="memorial-photo" src="<?= obituaryPhoto($person['photo_url'], (int) $person['id']) ?>" alt="Memorial portrait of <?= e($person['full_name']) ?>"><h2><?= e($person['full_name']) ?></h2><div class="memorial-dates"><?= e(formatDate($person['birth_date'])) ?> – <?= e(formatDate($person['death_date'])) ?></div><div class="life-years"><?= ageAtPassing($person['birth_date'], $person['death_date']) ?> years of a life remembered</div></aside>
    <div class="prose">
        <section class="detail-block"><h2>A life remembered</h2><p><?= e($person['biography']) ?></p></section>
        <section class="detail-block"><h3>Service information</h3><div class="schedule"><?= e($person['service_details'] ?: 'Service details will be shared here when they are available.') ?></div></section>
        <section class="detail-block" id="guestbook"><h3>Condolence guestbook</h3><p>Share a memory or leave a note of support for the family.</p>
            <?php if ($success = flash('success')): ?><div class="form-success" role="status"><?= e($success) ?></div><?php endif; ?>
            <?php if ($errors): ?><div class="form-error" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
            <?php if ($tributes): ?><div class="tribute-list"><?php foreach ($tributes as $tribute): ?><article class="tribute"><strong><?= e($tribute['author_name']) ?></strong><small> · <?= e(formatDate($tribute['created_at'])) ?></small><p><?= e($tribute['message']) ?></p></article><?php endforeach; ?></div><?php else: ?><p class="muted">Be the first to share a kind word.</p><?php endif; ?>
            <form class="form-card form-grid" method="post" action="<?= e(appUrl('/memorial.php?id=' . (int) $person['id'] . '#guestbook')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <label for="author_name">Your name<input class="field" id="author_name" name="author_name" maxlength="100" required value="<?= e(isset($_POST['author_name']) ? $_POST['author_name'] : '') ?>"></label>
                <label for="message">Your message<textarea class="field" id="message" name="message" maxlength="2000" required><?= e(isset($_POST['message']) ? $_POST['message'] : '') ?></textarea></label>
                <span class="form-help">Messages are reviewed by our team before appearing in the guestbook.</span><button class="button" type="submit">Share your message</button>
            </form>
        </section>
    </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
