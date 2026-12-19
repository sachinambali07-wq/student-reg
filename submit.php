<?php
header('Content-Type: application/json');

function fail(array $errors, int $code = 422): void {
    http_response_code($code);
    echo json_encode(['errors' => $errors]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(['Use the form to submit.'], 405);

function field(string $key): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

$name = field('name');    $email = field('email');
$phone = field('phone');  $dob = field('dob');
$gender = field('gender'); $course = field('course');
$address = field('address');

$courses = ['Computer Science', 'Information Science', 'AI and Machine Learning', 'Electronics'];
$date = DateTime::createFromFormat('!Y-m-d', $dob);

$errors = [];
if ($name === '' || strlen($name) > 180) $errors[] = 'Enter your name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
if (!preg_match('/^[0-9]{10}$/', $phone)) $errors[] = 'Phone must be 10 digits.';
if (!$date || $date->format('Y-m-d') !== $dob || $date > new DateTime()) $errors[] = 'Enter a valid date of birth.';
if (!in_array($gender, ['Female', 'Male', 'Other'], true)) $errors[] = 'Select a gender.';
if (!in_array($course, $courses, true)) $errors[] = 'Select a course.';
if ($address === '' || strlen($address) > 1000) $errors[] = 'Enter your address.';
if ($errors) fail($errors);

echo json_encode(['data' => [
    'Full name' => $name, 'Email' => $email, 'Phone' => $phone,
    'Date of birth' => $date->format('d M Y'), 'Gender' => $gender,
    'Course' => $course, 'Address' => $address,
    'Submitted' => gmdate('d M Y, H:i') . ' UTC',
]]);
