<?php
	session_start();

	// Only a logged-in main admin may see the dashboard.
	if ( empty( $_SESSION['username'] ) || ( $_SESSION['power'] ?? '' ) !== 'mainAdmin' ) {
		header( 'location:admin.php' );
		exit;
	}
 ?>




<!DOCTYPE html>
<html>
<head>
	<title>Admin Dashboard</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1 class="my">hey buudy</h1>

</body>
</html>