<?php
// submit.php - Validates CSRF, inputs, and redirects back to index.php
session_start();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: register.php');
	exit;
}

// 1. Verify CSRF Token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
	$_SESSION['flash_message'] = "Security validation failed. Please refresh and try again.";
	$_SESSION['flash_type'] = "error";
	header('Location: register.php');
	exit;
}

// 2. Collect and trim inputs
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$email = trim($_POST['email'] ?? '');
$comment = trim($_POST['comment'] ?? '');

$errors = [];

// 3. Validate inputs
if (empty($first_name) || empty($last_name) || empty($telephone) || empty($email) || empty($comment)) {
	$errors[] = "All fields are required.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	$errors[] = "A valid email address is required.";
}
// if (!preg_match('/^\+?[0-9\s\-\(\)]{7,20}$/', $telephone)) {
if (!preg_match('/^(?:\(\d{3}\)|\d{3})-?\d{3}-?\d{4}$/', $telephone)) {
	$errors[] = "Please enter a valid telephone number.";
}

// Enforce 500-word maximum limit
$wordCount = str_word_count(strip_tags($comment));
if ($wordCount === 0) {
	$errors[] = "Comment cannot be empty.";
} elseif ($wordCount > 500) {
	$errors[] = "Comment exceeds the 500-word limit (currently {$wordCount} words).";
}

// 4. Insert into database if there are no errors.
if (empty($errors)) {
	try {
		$sql = "INSERT INTO users (first_name, last_name, telephone, email, comment) VALUES (:first_name, :last_name, :telephone, :email, :comment)";

		$stmt = $pdo->prepare($sql);
		$stmt->execute([
			':first_name' => $first_name,
			':last_name'  => $last_name,
			':telephone'  => $telephone,
			':email'      => $email,
			':comment'    => $comment,
		]);

		$_SESSION['flash_message'] = "Success! Your information has been saved.";
		$_SESSION['flash_type'] = "success";
	} catch (\PDOException $e) {
		error_log("Insert Error: " . $e->getMessage());
		$_SESSION['flash_message'] = "Database error.Please try again later.";
		$_SESSION['flash_type'] = "error";
		$_SESSION['old_input'] = $_POST;
	}
} else {
	$_SESSION['flash_message'] = implode("<br>", array_map('htmlspecialchars', $errors));
	$_SESSION['flash_type'] = "error";
	$_SESSION['old_input'] = $_POST;
}

header('Location: register.php');
exit;

?>
