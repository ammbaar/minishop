<?php
	session_start();

	require 'api/config.php';
	require 'api/RedBean/rb.php';
	R::setup('mysql:host='.DATABASE_SERVER.';dbname='.DATABASE_NAME,DATABASE_USERNAME,DATABASE_PASSWORD);
	R::freeze(true);

	setcookie ("id_user","");
	setcookie ("username","");
	setcookie ("password","");

	$_SESSION["id_user"] = null;
	$_SESSION["username"] = null;
	$_SESSION["password"] = null;

	unset( $_SESSION["id_user"] );
	unset( $_SESSION["username"] );
	unset( $_SESSION["password"] );

	session_destroy();
	header("Location: login.php");
?>
