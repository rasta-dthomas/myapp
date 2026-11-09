<?php
//submit.php
require_onec 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	// 1. Collect and trim inputs
	$firsName = trim($_POST['first_name'] ?? '');
	$lastName = trim($_POST['last_name'] ?? '');
	$phone    = trim($_POST['phone'] ?? '');
	$email    = trim($_POST['email'] ?? '');
	$comment  = trim($_POST['comment'] ?? '');

	$errors = [];

	// 2. Validate required fields
	if (empty($firstName)) {
		$errors[] = 'First name is required.';
	}
	if (empty($lastName)) {
		$errors[] = 'Last name is required.';
	}
	if (empty($phone)) {
		$errors[] = 'Telephone number is required.';
	}
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors[] = 'A valid email address is required.';
	}

	// 3. Enforce 500-word maximum limit
	$wordCount = str_word_count(strip_tags($comment));
	if ($wordCount === 0) {
		$errors[] = 'Comment cannot be empty.';
	} elseif ($wordCount > 500) {
		$errors[] = "Comment exceeds the 500-word limit (currently {$wordCount} words).";
	}

	// 4. Insert into database if there are no errors.
	if (empty($errors)) {
		$sql = "INSERT INTO users (first_name, last_name, phone, email, comment)
			VALUES (:first_name, :last_name, :phone, :email, :comment)";

		try {
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
				':first_name' => $firstName,
				':last_name'  => $lastName,
				':phone'      => $pnone,
				':email'      => $email,
				':comment'    => $comment,
			]);

			echo 'User information saved successfully.';
		} catch (\PDOException $e) {
			error_log($e->getMessage());
			echo 'An error occurred while saving your information.';
		}
	} else {
		// Display validation errors
		foreach $(errors as $error) {
			echo htmlspecialchars($error) . '<br>';
		}
	}
}

?>



