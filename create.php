<?php
require 'config.php';

$errors = [];
$values = [
    'registration_number' => '',
    'participant_name'    => '',
    'activity_name'       => '',
    'event_period'        => '',
    'status'              => 'Registered',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$clean, $errors] = validateRegistration($_POST, $allowedStatuses);
    $values = $clean;

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status)
             VALUES (:registration_number, :participant_name, :activity_name, :event_period, :status)'
        );
        $stmt->execute([
            ':registration_number' => $clean['registration_number'],
            ':participant_name'    => $clean['participant_name'],
            ':activity_name'       => $clean['activity_name'],
            ':event_period'        => $clean['event_period'],
            ':status'              => $clean['status'],
        ]);
        header('Location: index.php?msg=created');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Registration</title>
    <link rel="stylesheet" href="../system.css">
</head>
<body class="case-activity">
    <h1>Add Registration</h1>

    <?php if (count($errors) > 0): ?>
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= h($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">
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
            <button type="submit">Save</button>
            <a href="index.php">Cancel</a>
        </p>
    </form>
</body>
</html>