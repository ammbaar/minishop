<?php
	session_start();
?>

<!DOCTYPE html>
<html lang="en" ng-app="app">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="MiniShop - Administrator Page">
		<meta name="author" content="Ambar Ayu">

		<title>MiniShop - Administrator Page</title>

		<link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
		<link href="bower_components/fontawesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

		<script src="bower_components/jquery/dist/jquery.min.js"></script>
		<script src="bower_components/bootstrap/dist/js/bootstrap.js"></script>
		<script src="bower_components/angular/angular.min.js"></script>

		<link rel="icon" type="image/png" a href="custom/images/logo.png">
	</head>
	<body ng-controller="thisController" style="background-color:#f6fffa;">
		<div class="fa-3x" style="text-align:center; margin-top:100px;">
			<i class="fa fa-spinner fa-pulse"></i>
		</div>

		<script type="text/javascript">
			var thisController = angular.module('app', []).controller('thisController', ['$scope', '$http', '$interval', function ($scope, $http, $interval) {
				window.location.replace("deauthenticate.php");
			}]);
		</script>
	</body>
</html>
