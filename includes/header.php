<?php
include 'db.php';
$site = mysqli_fetch_assoc(mysqli_query($conn,"select * from site_settings limit 1"));
?>
<!DOCTYPE html>
<html>
<head>
<title><?php echo $site['site_title']; ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<header class="top-header">
	<div class="container header-inner">
		<div class="logo"><a href="index.php"><?php echo $site['site_title']; ?></a></div>
		<nav class="main-nav">
			<a href="index.php">Home</a>
			<a href="newcar.php">New Cars</a>
			<a href="usedcars.php">Used Cars</a>
			<a href="contact.php">Contact</a>
			<a href="admin/index.php">Admin</a>
		</nav>
	</div>
</header>
