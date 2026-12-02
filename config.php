<?php
$host = 'localhost';
$db = 'rpgitsolns_db';
$user = 'rpgit_form_user';
$pass = 'p@55w0rd!!';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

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
