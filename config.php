<?php
$dbHost = 'localhost';
$dbName = 'activity_registration_db';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed. Check config.php.');
}

$allowedStatuses = ['Registered', 'Withdrawn'];

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function validateRegistration(array $input, array $allowedStatuses)
{
    $limits = [
        'registration_number' => 30,
        'participant_name'    => 100,
        'activity_name'       => 100,
        'event_period'        => 50,
    ];
    $labels = [
        'registration_number' => 'Registration number',
        'participant_name'    => 'Participant name',
        'activity_name'       => 'Activity name',
        'event_period'        => 'Event period',
        'status'              => 'Status',
    ];

    $clean  = [];
    $errors = [];

    foreach ($limits as $field => $max) {
        $value = trim((string)($input[$field] ?? ''));
        if ($value === '') {
            $errors[] = $labels[$field] . ' is required.';
        } elseif (mb_strlen($value) > $max) {
            $errors[] = $labels[$field] . " must be at most $max characters.";
        }
        $clean[$field] = $value;
    }

    $status = trim((string)($input['status'] ?? ''));
    if ($status === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Status must be either Registered or Withdrawn.';
    }
    $clean['status'] = $status;

    return [$clean, $errors];
}

function validId($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}