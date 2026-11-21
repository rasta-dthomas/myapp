<?php
// register.php - User Submission Form
session_start();

if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$flash_message	= $_SESSION['flash_message'] ?? null;
$flash_type	= $_SESSION['flash_type'] ?? 'error';
$old_input	= $_SESSION['old_input'] ?? [];

unset($_SESSION['flash_message'], $_SESSION['flash_type'], $_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="css/bannr.css">
	<link rel="stylesheet" href="css/register.css">
	<link rel="stylesheet" href="https://cloudflare.com">
	<link rel="stylesheet" href="css/footer.css">
	<script src="https://google.com/recaptcha/api.js" async defer></script>
	<title>Submit Info | User Portal</title>
</head>
<body>
	<!-- Navigation Menu -->
	<header class="banner">
		<div class="banner-logo">RPG IT Solutions</div>
		<nav class="navbar">
			<a href="index.php" class="active nav-btn">Home</a>
			<a href="submit.php" class="nav-btn">Contact Us</a>
			<a href="phpinfo.php" class="nav-btn">PHP Info</a>
		</nav>
	</header>

	<main>
		<div class="form-container">
			<h2>Submit Your Information</h2>

			<?php if ($flash_message): ?>
				<div class="alert alert-<?= htmlspecialchars($flash_type) ?>">
					<?= $flash_message ?>
				</div>
			<?php endif; ?>

			<form action="submit.php" method="POST" id="userform">
				<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

				<div class="form-group">
					<label for="first_name">First Name<div class="required"> (required)</div></label>
					<input type="text" id="first_name" name="first_name" maxlength="50" value="<?= htmlspecialchars($old_input['first_name'] ?? '') ?>" required>
				</div>

				<div class="form-group">
					<label for="last_name">Last Name<div class="required"> (required)</div></label>
					<input type="text" id="last_name" name="last_name" maxlength="50" value="<?= htmlspecialchars($old_input['last_name'] ?? '') ?>" required>
				</div>

				<div class="form-group">
					<label for="telephone">Telephone Number<div class="required"> (required)</div></label>
					<input type="tel" id="telephone" name="telephone" placeholder="+1 (555) 123-4567" pattern="^\+?[0-9\s\-\(\)]{7,20}$" maxlength="20" value="<?= htmlspecialchars($old_input['telephone'] ?? '') ?>" required>
				</div>

				<div class="form-group">
					<label for="email">Email Address<div class="required"> (required)</div></label>
					<input type="email" id="email" name="email" maxlength="100" value="<?= htmlspecialchars($old_input['email'] ?? '') ?>" required>
				</div>

				<div class="form-group">
					<label for="comment">Comment (Max 500 words)</label>
					<textarea id="comment" name="comment" required><?= htmlspecialchars($old_input['comment'] ?? '') ?></textarea>
					<div class="word-counter" id="wordCounter">0 / 500 words</div>
				</div>

				<div class="g-recaptcha" data-sitekey="6Ld5ZCkuAAAAAFO4Q_3NwZau0XsUtwNFOEnD21k0"></div>

				<button type="submit" id="submitBtn">Submit</button>
			</form>
		</div>
	</main>

	<script>
		const commentBox = document.getElementById('comment');
		const wordCounter = document.getElementById('wordCounter');
		const submitBtn = document.getElementById('submitBtn');
		const maxWords = 500;

		function updateWordCount() {
			const text = commentBox.value.trim();
			const words = text ? text.split(/\s+/) : [];
			const currentCount = words.length;

			wordCounter.textContent = `${currentCount} / ${maxWords} words`;

			if (currentCount > maxWords) {
				wordCounter.classList.add('limit-exceeded');
				submitBtn.disabled = true;
			} else {
				wordCounter.classList.remove('limit-exceeded');
				submitBtn.disabled = false;
			}
		}

		commentBox.addEventListener('input', updateWordCount);
		updateWordCount();
	</script>

	<?php include 'includes/footer.php'; ?>

</body>
</html>
