<?php
require 'config.php';

$id = validId($_GET['id'] ?? null);
if ($id === null) {
    header('Location: index.php?msg=notfound');
    exit;
}

$stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    header('Location: index.php?msg=notfound');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Registration</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="case-activity">
    <h1>Registration Details</h1>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th>ID</th><td><?= h($row['id']) ?></td></tr>
        <tr><th>Registration Number</th><td><?= h($row['registration_number']) ?></td></tr>
        <tr><th>Participant Name</th><td><?= h($row['participant_name']) ?></td></tr>
        <tr><th>Activity Name</th><td><?= h($row['activity_name']) ?></td></tr>
        <tr><th>Event Period</th><td><?= h($row['event_period']) ?></td></tr>
        <tr><th>Status</th><td><?= h($row['status']) ?></td></tr>
    </table>

    <p><a href="index.php">Back</a></p>
</body>
</html>