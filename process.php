<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }
date_default_timezone_set('Africa/Nairobi');

function field($key) { return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : ''; }

$name = field('name'); $phone = field('phone'); $email = field('email');
$service = field('service'); $date = field('date'); $time = field('time'); $notes = field('notes');

// Server-side validation
$d = DateTime::createFromFormat('Y-m-d', $date);
$message = '';
if (strlen($name) < 3 || strlen($name) > 100) $message = 'Enter your full name.';
elseif (!preg_match('/^0[17]\d{8}$/', $phone)) $message = 'Enter a valid phone number.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) $message = 'Enter a valid email.';
elseif (!in_array($service, ['General consultation', 'Dental', 'Laboratory test'], true)) $message = 'Choose a service.';
elseif (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d') || $d->format('w') === '0') $message = 'Choose a valid date (not a Sunday or past day).';
elseif (!in_array($time, ['09:00', '11:00', '14:00'], true)) $message = 'Choose a time.';
elseif (strlen($notes) > 1000) $message = 'Your reason is too long.';

if ($message === '') {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        require 'config.php';
        $db = new mysqli($host, $user, $pass, $dbname);
        $db->set_charset('utf8mb4');
        $stmt = $db->prepare('INSERT INTO appointments (full_name, phone, email, service, appt_date, appt_time, notes) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('sssssss', $name, $phone, $email, $service, $date, $time, $notes);
        $stmt->execute();
        $message = "Booked: $service on $date at $time.";
    } catch (mysqli_sql_exception $e) {
        $message = $e->getCode() === 1062 ? 'That slot is taken. Please pick another time.' : 'We could not save your booking. Try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Booking result</title><link rel="stylesheet" href="style.css"></head>
<body><main><h1><?= htmlspecialchars($message) ?></h1><p><a href="index.html">Back to the booking form</a></p></main></body>
</html>
