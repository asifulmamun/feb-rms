<?php
	session_start();
	include __DIR__ . '/../configaration/connect.php'; // Connect with database

	$error = '';

	if ( $_SERVER['REQUEST_METHOD'] === 'POST' ) {
		$userName = trim( $_POST['username'] ?? '' );
		$password = $_POST['password'] ?? '';
		$pin      = trim( $_POST['pin'] ?? '' );

		$stmt = mysqli_prepare( $conn, 'SELECT `usernamemainadmin`, `passwordmainadmin`, `pinmainadmin`, `permission` FROM `admin` WHERE `usernamemainadmin` = ? LIMIT 1' );
		mysqli_stmt_bind_param( $stmt, 's', $userName );
		mysqli_stmt_execute( $stmt );
		$row = mysqli_fetch_assoc( mysqli_stmt_get_result( $stmt ) );

		if ( $row && password_verify( $password, $row['passwordmainadmin'] ) && password_verify( $pin, $row['pinmainadmin'] ) ) {
			session_regenerate_id( true );
			// Keep only who is logged in; never store the password or PIN in the session.
			$_SESSION['username'] = $row['usernamemainadmin'];
			$_SESSION['power']    = $row['permission'];
			header( 'location:dashboard.php' );
			exit;
		}

		$error = 'Wrong username, password or PIN.';
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Admin Login</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<form method="post" action="admin.php" style="text-align: center;">
		<h1>Admin Login</h1>
		<?php if ( $error !== '' ) : ?>
			<p style="color: red;"><?php echo htmlspecialchars( $error, ENT_QUOTES, 'UTF-8' ); ?></p>
		<?php endif; ?>
		<input type="text" name="username" placeholder="Username" required><br><br>
		<input type="password" name="password" placeholder="Password" required><br><br>
		<input type="password" name="pin" placeholder="PIN" inputmode="numeric" required><br><br>
		<input type="submit" value="Login">
	</form>
</body>
</html>
