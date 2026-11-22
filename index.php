<?php
// index.php Main Landing Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>RPG IT Solutions, LLC</title>
	<link rel="stylesheet" href="css/bannr.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/index.css">
	<link rel="stylesheet" href="https://cloudflare.com">
	<link rel="stylesheet" href="css/footer.css">
</head>
<body>
	<!-- Navigation Menu -->
	<header class="banner">
		<div class="banner-logo">RPG IT Solutions</div>

		<nav class="navbar">
			<a href="index.php" class="active nav-btn">Home</a>
			<a href="register.php" class="nav-btn">Contact Us</a>
			<a href="phpinfo.php" class="nav-btn">PHP Info</a>
		</nav>
	</header>
	<hr/>
	<main>
		<div class="hero-card">
			<h1>Welcome to Our Community</h1>
			<p>
				We would love to hear from you. Register your contanct details and share your feedback with our team in just a few monents.
			</p>
			<a href="submit.php" class="cta-button">Get Started &rarr;</a>
		</div>
	</main>

	<?php include 'includes/footer.php'; ?>
</body>
</html>
