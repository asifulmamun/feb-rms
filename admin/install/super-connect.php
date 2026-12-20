<?php
	include_once __DIR__ . '/init.php'; // for database info
	include $config;

	/* Database connection, used only by the installer */
	mysqli_report( MYSQLI_REPORT_OFF );
	$conn = mysqli_connect( $serverName, $databaseUserName, $databasePassword, $databaseName );
	if ( ! $conn ) {
		http_response_code( 500 );
		exit( 'Database connection failed. Check configaration/config.php.' );
	}
	mysqli_set_charset( $conn, 'utf8mb4' );
