<?php
require 'config.php';

$rows = $pdo->query('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations ORDER BY id')->fetchAll();

$messages = [
    'created'  => 'Registration created.',
    'updated'  => 'Registration updated.',
    'deleted'  => 'Registration deleted.',
    'notfound' => 'Registration not found.',
];
$msg = $messages[$_GET['msg'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Registrations</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="case-activity">
<p class="back"><a href="../index.html">&larr; Back to portfolio</a></p>
    <h1>Activity Registration Information System</h1>

    <?php if ($msg !== ''): ?>
        <p><strong><?= h($msg) ?></strong></p>
    <?php endif; ?>

    <p><a href="create.php">Add New</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Registration Number</th>
            <th>Participant Name</th>
            <th>Activity</th>
            <th>Event Period</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php if (count($rows) === 0): ?>
            <tr><td colspan="7">No registrations yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= h($r['id']) ?></td>
                <td><?= h($r['registration_number']) ?></td>
                <td><?= h($r['participant_name']) ?></td>
                <td><?= h($r['activity_name']) ?></td>
                <td><?= h($r['event_period']) ?></td>
                <td><?= h($r['status']) ?></td>
                <td>
                    <a href="view.php?id=<?= (int)$r['id'] ?>">View</a> |
                    <a href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= (int)$r['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>