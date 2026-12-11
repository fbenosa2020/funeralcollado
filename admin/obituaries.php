<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
$errors = array();
$editing = null;
$blank = array('full_name' => '', 'birth_date' => '', 'death_date' => '', 'photo_url' => '', 'biography' => '', 'service_details' => '');
$values = $blank;
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
if ($editId) {
    $query = db()->prepare('SELECT * FROM obituaries WHERE id = :id');
    $query->execute(array(':id' => $editId));
    $editing = $query->fetch();
    if (!$editing) {
        flash('error', 'That memorial could not be found.');
        redirect('/admin/obituaries.php');
    }
    $values = $editing;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    foreach ($blank as $key => $unused) $values[$key] = trim(isset($_POST[$key]) ? $_POST[$key] : '');
    if ($values['full_name'] === '' || mb_strlen($values['full_name'], 'UTF-8') > 180) $errors[] = 'Enter a name of up to 180 characters.';
    $birth = DateTime::createFromFormat('Y-m-d', $values['birth_date']);
    $death = DateTime::createFromFormat('Y-m-d', $values['death_date']);
    if (!$birth || $birth->format('Y-m-d') !== $values['birth_date']) $errors[] = 'Enter a valid birth date.';
    if (!$death || $death->format('Y-m-d') !== $values['death_date']) $errors[] = 'Enter a valid passing date.';
    if ($birth && $death && $death < $birth) $errors[] = 'The passing date cannot be before the birth date.';
    if (mb_strlen($values['biography'], 'UTF-8') > 12000 || mb_strlen($values['service_details'], 'UTF-8') > 5000) $errors[] = 'Biography or service details exceed the allowed length.';
    if ($values['photo_url'] !== '' && !preg_match('#^(?:/uploads/[a-f0-9]{32}\.(?:jpg|png|webp)|/images/orbituaries/[a-f0-9-]+\.jfif)$#', $values['photo_url'])) $errors[] = 'Use a valid uploaded photo or an obituary image, or leave the photo field blank.';
    if (!empty($_FILES['photo']['name'])) {
        $file = $_FILES['photo'];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'The photo must be under 5 MB and upload successfully.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            $extensions = array(
                'image/jpeg' => 'jpg',
                'image/jpg' => 'jpg',
                'image/pjpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            );
            if (!isset($extensions[$mime]) || @getimagesize($file['tmp_name']) === false) {
                $errors[] = 'Upload a valid JPG, PNG, or WebP image.';
            } else {
                $uploadDir = dirname(__DIR__) . '/uploads';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0750, true) && !is_dir($uploadDir)) {
                    $errors[] = 'The photo upload folder could not be created.';
                } elseif (!is_writable($uploadDir)) {
                    $errors[] = 'The photo upload folder is not writable by the web server.';
                } else {
                    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)) $errors[] = 'The photo could not be saved.';
                    else $values['photo_url'] = '/uploads/' . $filename;
                }
            }
        }
    }
    if (!$errors) {
        $params = array(
            ':full_name' => $values['full_name'],
            ':birth_date' => $values['birth_date'],
            ':death_date' => $values['death_date'],
            ':photo_url' => $values['photo_url'] ?: null,
            ':biography' => $values['biography'],
            ':service_details' => $values['service_details'],
        );
        if ($id) {
            $params[':id'] = $id;
            $statement = db()->prepare('UPDATE obituaries SET full_name=:full_name, birth_date=:birth_date, death_date=:death_date, photo_url=:photo_url, biography=:biography, service_details=:service_details WHERE id=:id');
            $statement->execute($params);
            flash('success', 'Memorial updated.');
        } else {
            $statement = db()->prepare('INSERT INTO obituaries (full_name, birth_date, death_date, photo_url, biography, service_details) VALUES (:full_name, :birth_date, :death_date, :photo_url, :biography, :service_details)');
            $statement->execute($params);
            flash('success', 'Memorial created.');
        }
        redirect('/admin/obituaries.php');
    }
}
$obituaries = db()->query('SELECT id, full_name, birth_date, death_date FROM obituaries ORDER BY created_at DESC')->fetchAll();
$pageTitle = 'Manage obituaries | Aprik Collado';
require __DIR__ . '/../includes/header.php';
?>
<section class="admin-shell"><div class="admin-top"><div><span class="eyebrow">Staff portal</span><h1>Memorials</h1></div><a class="text-link" href="<?= e(appUrl('/admin/index.php')) ?>">← Dashboard</a></div><nav class="admin-nav" aria-label="Admin navigation"><a href="<?= e(appUrl('/admin/index.php')) ?>">Overview</a><a href="<?= e(appUrl('/admin/obituaries.php')) ?>">Obituaries</a><a href="<?= e(appUrl('/admin/tributes.php')) ?>">Guestbook moderation</a><a href="<?= e(appUrl('/admin/inquiries.php')) ?>">Inquiries</a></nav>
    <?php if ($message = flash('success')): ?><div class="form-success" role="status"><?= e($message) ?></div><?php endif; ?><?php if ($message = flash('error')): ?><div class="form-error" role="alert"><?= e($message) ?></div><?php endif; ?>
    <?php if ($errors): ?><div class="form-error" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
    <div class="admin-card"><h2 style="font-size:26px;margin-bottom:18px"><?= $editing ? 'Edit memorial' : 'Add a memorial' ?></h2>
        <form class="form-grid" method="post" enctype="multipart/form-data" action="<?= e(appUrl('/admin/obituaries.php' . ($editing ? '?edit=' . (int) $editing['id'] : ''))) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $editing['id'] ?>"><?php endif; ?>
            <label for="full_name">Full name<input class="field" id="full_name" name="full_name" maxlength="180" required value="<?= e($values['full_name']) ?>"></label>
            <div class="form-grid" style="grid-template-columns:1fr 1fr"><label for="birth_date">Birth date<input class="field" id="birth_date" name="birth_date" type="date" required value="<?= e($values['birth_date']) ?>"></label><label for="death_date">Passing date<input class="field" id="death_date" name="death_date" type="date" required value="<?= e($values['death_date']) ?>"></label></div>
            <label for="photo">Memorial photo <span class="muted">(JFIF, JPG, PNG, WebP; maximum 5 MB)</span><input class="field" id="photo" name="photo" type="file" accept=".jfif,.jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><?php if ($values['photo_url']): ?><span class="form-help">Current photo: <?= e($values['photo_url']) ?></span><?php endif; ?></label>
            <label for="biography">Biography<textarea class="field" id="biography" name="biography" maxlength="12000"><?= e($values['biography']) ?></textarea></label>
            <label for="service_details">Service schedule and location<textarea class="field" id="service_details" name="service_details" maxlength="5000"><?= e($values['service_details']) ?></textarea></label>
            <div class="button-row"><button class="button" type="submit"><?= $editing ? 'Save changes' : 'Create memorial' ?></button><?php if ($editing): ?><a class="text-link" href="<?= e(appUrl('/admin/obituaries.php')) ?>">Cancel</a><?php endif; ?></div>
        </form>
    </div>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Name</th><th>Dates</th><th>Actions</th></tr></thead><tbody><?php foreach ($obituaries as $item): ?><tr><td><?= e($item['full_name']) ?></td><td><?= e(formatDate($item['birth_date'])) ?> – <?= e(formatDate($item['death_date'])) ?></td><td><div class="admin-actions"><a href="<?= e(appUrl('/admin/obituaries.php?edit=' . (int) $item['id'])) ?>">Edit</a><a href="<?= e(appUrl('/memorial.php?id=' . (int) $item['id'])) ?>" target="_blank" rel="noopener">View</a><form class="inline-form" data-confirm="Permanently delete this memorial and its tributes?" method="post" action="<?= e(appUrl('/admin/delete-obituary.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button class="small-button" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
