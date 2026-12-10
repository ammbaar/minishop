<?php
	session_start();
	session_regenerate_id();

	$auth_message = "";
	if ($_GET) {
		if ($_GET["message"] == "wrong_auth_creds") {
			$auth_message = "<center>Incorrect username or password.</center><br>";
		} else if ($_GET["message"] == "incomplete_creds") {
			$auth_message = "<center>Please enter your username and password.</center><br>";
		} else if ($_GET["message"] == "no_access") {
			$auth_message = "<center>You do not have a permission to login.</center><br>";
		}
	}
?>

<!DOCTYPE html>
<html lang="en" ng-app="app">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="MiniShop">
		<meta name="author" content="Ambar Ayu">

		<title>MiniShop - Administrator Page</title>

		<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
		<link href="bower_components/fontawesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
		<link href="bower_components/ui-select/dist/select.css" rel="stylesheet" type="text/css">

		<script src="bower_components/jquery/dist/jquery.min.js"></script>
		<script src="bower_components/bootstrap/dist/js/bootstrap.js"></script>
		<script src="bower_components/angular/angular.min.js"></script>
		<script src="bower_components/ui-select/dist/select.js"></script>
		<script src="bower_components/bootstrap-showpassword/bootstrap-show-password.js"></script>

		<link href="custom/css/style.css" rel="stylesheet" type="text/css">
		<link rel="icon" type="image/png" a href="custom/images/logo.png">
	</head>
	<body ng-controller="thisController" style="background-color:#f6fffa;">
		<div class="login" ng-init="init()">
			<div class="panel" style="box-shadow:0 0 20px rgba(0, 0, 0, 0.3); border-radius:10px; color:#327468;">
				<form id="loginform" role="form" method="post">
					<div class="panel-body">
						<b style="font-size:18px;">MiniShop - Administrator Page</b>
						<hr>

						<div class="form-group">
							<input type="text" class="form-control" placeholder="Username" ng-model="username" autocomplete="off">
						</div>
						<div class="form-group">
							<input type="password" class="form-control" placeholder="Password" ng-model="password" data-toggle="password">
						</div>

						<center><small style="color:#F50000;"><?= $auth_message ?>{{login_message}}</small></center>
						<button class="btn btn-md button" ng-click="login()" style="float:left;"><i class="{{login_button}}"></i> Log In</button>

						<small><div style="float:right; padding-top:10px;">Version 1.0</div></small>
					</div>
				</form>
			</div>
		</div>
		<br>
		<center><small><a href="pages/home.php" style="text-decoration:none;"><i class="fa fa-arrow-left"></i>&nbsp; Back to Home</a></small></center>

		<script type="text/javascript">
			var thisController = angular.module('app', ['ui.select']).controller('thisController', ['$scope', '$http', '$interval', function ($scope, $http, $interval) {
				var API_URL = "api/index.php/";
				$scope.login_button = "fa fa-sign-in";

				$scope.init = function() {
					document.cookie = "no_cr=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
				}

				$scope.login = function() {
					$scope.login_message = "";
					$scope.login_button = "fa fa-spinner fa-spin";

					var username = $scope.username,
						password = $scope.password;
					if(username == undefined){
						username = "";
					}
					if(password == undefined){
						password = "";
					}

					window.location.replace("authentication.php?username=" + username + "&password=" + password);
				}
			}]);
		</script>
	</body>
</html>
