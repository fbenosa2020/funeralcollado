<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Contact & Immediate Need | Aprik Collado';
$activePage = 'contact';
$errors = array();
$values = array('name' => '', 'email' => '', 'phone' => '', 'message' => '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    foreach ($values as $key => $unused) {
        $values[$key] = trim(isset($_POST[$key]) ? $_POST[$key] : '');
    }
    if ($values['name'] === '' || mb_strlen($values['name'], 'UTF-8') > 120) $errors[] = 'Please enter your name (up to 120 characters).';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email'], 'UTF-8') > 190) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($values['phone'], 'UTF-8') > 40) $errors[] = 'Please enter a phone number under 40 characters.';
    if ($values['message'] === '' || mb_strlen($values['message'], 'UTF-8') > 4000) $errors[] = 'Please include a message (up to 4,000 characters).';
    if (!$errors) {
        $statement = db()->prepare('INSERT INTO contact_inquiries (name, email, phone, message) VALUES (:name, :email, :phone, :message)');
        $statement->execute(array(':name' => $values['name'], ':email' => $values['email'], ':phone' => $values['phone'] ?: null, ':message' => $values['message']));
        flash('success', 'Your message has been received. A member of our team will be in touch soon.');
        redirect('/contact.php#contact-form');
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><div class="breadcrumbs"><a href="<?= e(appUrl('/index.php')) ?>">Home</a> / Contact</div><span class="eyebrow">We’re here to listen</span><h1>Reach out, whenever you need</h1><p>Whether a loss is recent or you’re planning ahead, you don’t have to figure it out alone.</p></div></section>
<section class="section" id="immediate-need"><div class="container contact-grid">
    <aside class="contact-panel"><span class="eyebrow" style="color:#e6cc98">Immediate need</span><h2 style="margin-top:14px">We’re here now.</h2><p>If someone has died or you need urgent support, call our care team any time, day or night.</p><a href="tel:+639156242974">0915 624 2974</a><div class="urgent"><strong>24 hours a day · 7 days a week</strong><p>You’ll speak with a real, caring person who can help you with the next step.</p></div><p><strong>Address</strong><br>PRK. MAINUSWAGON COLONGULO SURALLAH, SOUTH COTABATO</p><p><strong>Email</strong><br><a href="mailto:aprikcolladofuneral@gmail.com">aprikcolladofuneral@gmail.com</a></p><p><strong>General questions</strong><br>Complete the form and we’ll get back to you as soon as we can.</p></aside>
    <div id="contact-form"><span class="eyebrow">Send us a note</span><h2 style="margin:12px 0 22px">How can we help?</h2>
        <?php if ($success = flash('success')): ?><div class="form-success" role="status"><?= e($success) ?></div><?php endif; ?>
        <?php if ($errors): ?><div class="form-error" role="alert"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <form class="form-card form-grid" method="post" action="<?= e(appUrl('/contact.php#contact-form')) ?>">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <label for="name">Your name<input class="field" id="name" name="name" maxlength="120" required autocomplete="name" value="<?= e($values['name']) ?>"></label>
            <label for="email">Email address<input class="field" id="email" name="email" type="email" maxlength="190" required autocomplete="email" value="<?= e($values['email']) ?>"></label>
            <label for="phone">Phone number <span class="muted">(optional)</span><input class="field" id="phone" name="phone" type="tel" maxlength="40" autocomplete="tel" value="<?= e($values['phone']) ?>"></label>
            <label for="message">How can we support you?<textarea class="field" id="message" name="message" maxlength="4000" required><?= e($values['message']) ?></textarea></label>
            <p class="form-help">Your information will only be used to respond to your inquiry.</p><button class="button" type="submit">Send message <span aria-hidden="true">→</span></button>
        </form>
    </div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
