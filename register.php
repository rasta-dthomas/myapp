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


	<footer class="site-footer">
        	<div class="footer-container">

                	<!-- Company Contact Details -->
                	<div class="footer-section">
                        	<h3>Contact Us</h3>
                        	<address class="contact-info">
                                	<p><i class="fas fa-map-marker-alt"></i> 2081 Mountain Vist Way<br>Reno, NV 89519</p>
                                	<p><i class="fas fa-phone"></i> <a href="tel:+15046214342">(504) 621-4342</a></p>
                                	<p><i class="fas fa-envelope"></i> <a href="mailto:davin.thomas@rpgitsolutions.com">davin.thomas@rpgitsolutions.com</a></p>
                        	</address>
                	</div>
                	<!-- Social Media Links -->
                	<div class="footer-section">
                        	<h3> Follow Us</h3>
                        	<div class="social-links">
                                	<a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                        	<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.6421.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 4.615v3.385z">
                                	</a>
                                	<a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                                        	<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                	</a>
                                	<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                        	<svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                	</a>
                        	</div>
                	</div>
        	</div>

        	<!-- Copyrigt Bar -->
        	<div class="footer-bottom">
                	<p>&copy; <?= date('Y') ?> RPG IT Solutions UserPortal. Powered by LAMP.</p>
        	</div>
	</footer>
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

</body>
</html>
