<?php
define('DB_HOST', 'MashonasLaptop');
define('DB_NAME', 'rpgitsolns_user');
define('DB_USER', 'rpgitcontactform_user');
define('DB_PASS', 'p@55w0rd!!');
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
	PDO::ATTR_ERRMODE		=> PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE	=> PDO::FETCH_ASSOC,
	PDO::ATTR_EMULATE_PREPARES	=> false,
];

try {
	$pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
	// Log the actual error privately and show a generic message to the user;
	error_log("Database Connection Error: " . $e->getMessage());
	die("Database connection failed. Please try again later.");
}
?>
