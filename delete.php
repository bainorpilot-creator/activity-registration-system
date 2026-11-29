<?php
require 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = validId($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
if ($id === null) {
    header('Location: index.php?msg=notfound');
    exit;
}

$stmt = $pdo->prepare('SELECT id, participant_name, activity_name FROM registrations WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    header('Location: index.php?msg=notfound');
    exit;
}


if ($isPost) {
    $del = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
    $del->execute([':id' => $id]);
    header('Location: index.php?msg=deleted');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Registration</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="case-activity">
    <h1>Delete Registration</h1>

    <p>Are you sure you want to delete this registration?</p>
    <p>
        <strong>Participant:</strong> <?= h($row['participant_name']) ?><br>
        <strong>Activity:</strong> <?= h($row['activity_name']) ?>
    </p>

    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>