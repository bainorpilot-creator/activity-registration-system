<?php
require 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = validId($isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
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

$errors = [];
$values = $row;

if ($isPost) {
    [$clean, $errors] = validateRegistration($_POST, $allowedStatuses);
    $values = $clean;

    if (count($errors) === 0) {
        
        $update = $pdo->prepare(
            'UPDATE registrations
             SET registration_number = :registration_number,
                 participant_name = :participant_name,
                 activity_name = :activity_name,
                 event_period = :event_period,
                 status = :status
             WHERE id = :id'
        );
        $update->execute([
            ':registration_number' => $clean['registration_number'],
            ':participant_name'    => $clean['participant_name'],
            ':activity_name'       => $clean['activity_name'],
            ':event_period'        => $clean['event_period'],
            ':status'              => $clean['status'],
            ':id'                  => $id,
        ]);
        header('Location: index.php?msg=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Registration</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="case-activity">
    <h1>Edit Registration #<?= (int)$id ?></h1>

    <?php if (count($errors) > 0): ?>
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= h($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <p>
            <label for="registration_number">Registration Number</label><br>
            <input type="text" id="registration_number" name="registration_number" maxlength="30" required value="<?= h($values['registration_number']) ?>">
        </p>
        <p>
            <label for="participant_name">Participant Name</label><br>
            <input type="text" id="participant_name" name="participant_name" maxlength="100" required value="<?= h($values['participant_name']) ?>">
        </p>
        <p>
            <label for="activity_name">Activity Name</label><br>
            <input type="text" id="activity_name" name="activity_name" maxlength="100" required value="<?= h($values['activity_name']) ?>">
        </p>
        <p>
            <label for="event_period">Event Period</label><br>
            <input type="text" id="event_period" name="event_period" maxlength="50" required value="<?= h($values['event_period']) ?>">
        </p>
        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
                <?php foreach ($allowedStatuses as $s): ?>
                    <option value="<?= h($s) ?>" <?= $values['status'] === $s ? 'selected' : '' ?>><?= h($s) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <button type="submit">Update</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
</body>
</html>