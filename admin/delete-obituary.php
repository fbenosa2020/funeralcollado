<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}
verifyCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid memorial.');
}
$statement = db()->prepare('DELETE FROM obituaries WHERE id = :id');
$statement->execute(array(':id' => $id));
flash('success', $statement->rowCount() ? 'Memorial and associated tributes deleted.' : 'Memorial not found.');
redirect('/admin/obituaries.php');
