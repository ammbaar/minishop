<?php
	session_start();

	require 'api/config.php';
	require 'api/RedBean/rb.php';
	R::setup('mysql:host='.DATABASE_SERVER.';dbname='.DATABASE_NAME,DATABASE_USERNAME,DATABASE_PASSWORD);
	R::freeze(true);

	$cms_home = "pages/order_list.php";

	if($_GET){
		try {
			if(!empty($_GET["username"]) && !empty($_GET["password"])) {
				$usrname = $_GET["username"];
				$usrpwd = $_GET["password"];

				$usrname = sanitizeString($usrname,true,true);
				$usrpwd = sanitizeString($usrpwd,true,true);

				$query = "SELECT * FROM user WHERE username = '".$usrname."' AND password = '".sha1($usrpwd)."'";
				$rst = R::getAll($query);
				if($rst){
					setcookie ("id_user", $rst[0]["id"], time() + (10 * 365 * 24 * 60 * 60));
					setcookie ("username", $usrname, time() + (10 * 365 * 24 * 60 * 60));
					setcookie ("password", $usrpwd, time() + (10 * 365 * 24 * 60 * 60));

					$_SESSION["id_user"] = $rst[0]["id"];
					$_SESSION["username"] = $usrname;
					$_SESSION["password"] = $usrpwd;

					if($rst[0]["aktif"] == 1){
						header("Location: $cms_home");
					}else{
						header("Location: login.php?message=no_access");
					}
				}else{
					header("Location: login.php?message=wrong_auth_creds");
				}
			}else{
				header("Location: login.php?message=incomplete_creds");
			}
		} catch (Exception $e) {
			header("Location: login.php?message=wrong_auth_creds");
		}
	} else {
		echo "ERROR";
	}

	function sanitizeString($string, $isHtmlEntitiesCheck, $isStripTags) {
		if($isHtmlEntitiesCheck) $string = htmlentities($string);
		if($isStripTags) $string = strip_tags($string);
		return $string;
	}
?>
