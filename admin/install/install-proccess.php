<?php
	include_once __DIR__ . '/init.php';
	include $conn2; // connection for database

	if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
		header( 'location:install.php' );
		exit;
	}

	$mainAdminUserName  = trim( $_POST['mainAdminUserName'] ?? '' );
	$mainAdminPassword  = $_POST['mainAdminPassword'] ?? '';
	$mainAdminPassword2 = $_POST['mainAdminPassword2'] ?? '';
	$mainAdminPin       = trim( $_POST['mainAdminPin'] ?? '' );

	function feb_install_fail( $message ) {
		echo htmlspecialchars( $message, ENT_QUOTES, 'UTF-8' );
		echo '<br><a href="install.php">Back</a>';
		exit;
	}

	if ( $mainAdminUserName === '' ) {
		feb_install_fail( 'Please fill up the user name.' );
	}
	if ( strlen( $mainAdminPassword ) < 4 || $mainAdminPassword !== $mainAdminPassword2 ) {
		feb_install_fail( 'Password must be at least 4 characters and both passwords must match.' );
	}
	if ( ! preg_match( '/^\d{2,4}$/', $mainAdminPin ) ) {
		feb_install_fail( 'PIN must be 2 to 4 digits.' );
	}

	/* Admin table. The database name comes from config.php through the connection. */
	$createTable = "CREATE TABLE IF NOT EXISTS `admin` (
		`useridmainadmin` INT NOT NULL AUTO_INCREMENT,
		`usernamemainadmin` VARCHAR(50) NOT NULL,
		`passwordmainadmin` VARCHAR(255) NOT NULL,
		`pinmainadmin` VARCHAR(255) NOT NULL,
		`permission` VARCHAR(20) NOT NULL,
		PRIMARY KEY (`useridmainadmin`),
		UNIQUE KEY `usernamemainadmin` (`usernamemainadmin`)
	) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;";
	if ( ! mysqli_query( $conn, $createTable ) ) {
		feb_install_fail( 'Could not create the admin table.' );
	}

	/* Only one main admin can be installed. */
	$existing = mysqli_query( $conn, "SELECT 1 FROM `admin` WHERE `permission` = 'mainAdmin' LIMIT 1" );
	if ( $existing && mysqli_num_rows( $existing ) > 0 ) {
		echo 'The main admin is already installed. Go to the <a href="' . htmlspecialchars( $adminUrl . 'admin.php', ENT_QUOTES, 'UTF-8' ) . '">login page</a>.';
		exit;
	}

	$passwordHash = password_hash( $mainAdminPassword, PASSWORD_DEFAULT );
	$pinHash      = password_hash( $mainAdminPin, PASSWORD_DEFAULT );
	$permission   = 'mainAdmin';

	$stmt = mysqli_prepare( $conn, 'INSERT INTO `admin` (`usernamemainadmin`, `passwordmainadmin`, `pinmainadmin`, `permission`) VALUES (?, ?, ?, ?)' );
	mysqli_stmt_bind_param( $stmt, 'ssss', $mainAdminUserName, $passwordHash, $pinHash, $permission );
	if ( ! mysqli_stmt_execute( $stmt ) ) {
		feb_install_fail( 'Could not save the admin account.' );
	}

	echo 'Main admin created. Please go to the <a href="' . htmlspecialchars( $adminUrl . 'admin.php', ENT_QUOTES, 'UTF-8' ) . '">login page</a>.';
