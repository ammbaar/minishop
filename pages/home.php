<?php
	header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache");
?>

<!DOCTYPE html>
<html lang="en" ng-app="app">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="MiniShop">
	<meta name="author" content="Ambar Ayu">

	<title>MiniShop</title>
	
	<link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link href="../bower_components/fontawesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link href="../bower_components/ui-select/dist/select.css" rel="stylesheet" type="text/css">

	<script src="../bower_components/jquery/dist/jquery.min.js"></script>
	<script src="../bower_components/bootstrap/dist/js/bootstrap.js"></script>
	<script src="../bower_components/angular/angular.min.js"></script>
	<script src="../bower_components/angular-route/angular-route.min.js"></script>
	<script src="../bower_components/angular-sanitize/angular-sanitize.min.js"></script>
	<script src="../bower_components/ui-select/dist/select.js"></script>
	<script src="../bower_components/angular-bootstrap/ui-bootstrap.min.js"></script>
	<script src="../bower_components/angular-bootstrap/ui-bootstrap-tpls.min.js"></script>

	<link href="../custom/css/style.css" rel="stylesheet" type="text/css">
	<script src="../custom/js/function.js"></script>
	<link rel="icon" type="image/png" a href="../custom/images/logo.png">
</head>
<body ng-controller="thisController">

	<nav class="navbar navbar-default no-margin" style="background-color:#327468; color:#FFFFFF;">
		<div class="navbar-header fixed-brand">
			<button class="navbar-toggle collapsed button" data-toggle="collapse" id="menu-toggle">
				<i class="fa fa-bars" aria-hidden="true"></i>
			</button>
			<span class="navbar-brand" style="margin-top:2px; font-size:20px; font-weight:bold; color:#FFFFFF;">MiniShop</span>
		</div>
		<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			<ul class="nav navbar-nav navbar-right">
				<li><a href="../login.php" style="color:#FFFFFF;"><i class="fa fa-user"></i>&nbsp; Administrator</a></li>
			</ul>
		</div>
	</nav>

	<div id="page-content-wrapper">
		<div class="container-fluid xyz">
			<div class="row panel" ng-init="init()" style="background-color:#f6fffa; margin-top:20px; box-shadow:5px 5px 10px rgba(100, 100, 100, 0.3); border-radius:10px;">
				<div class="panel-body" style="min-height:560px;">
					<h4 class="page-header" style="margin-top:0px;">Product Catalog</h4>

					<div class="well col-xs-12" style="background-color:#ffffff;">
						<center><b>{{title}}</b></center><br>

						<div ng-show="title != 'NO DATA'">
							<table class="table table-bordered table-striped table-condensed table-responsive">
								<tbody>
									<tr ng-repeat="tableData in table_data">
										<td class="col-xs-12">
											<div class="col-xs-2">
												<div style="width:170px; height:170px;">
													<img ng-src="../custom/upload/pictures/{{tableData.kode_produk}}.jpg" style="width:100%;">
												</div>
											</div>
											<div class="col-xs-8">
												<i>{{tableData.kategori}}</i>
												<br><br>
												<b>{{tableData.nama}}
												<br>
												<span style="color:#327468;">Rp{{tableData.harga}}</span></b>
												<br><br>
												{{tableData.deskripsi}}
											</div>
											<div class="col-xs-2" style="text-align:right;">
												<button class="btn btn-md button" ng-click="addCart()"><i class="fa fa-shopping-cart"></i>&nbsp; Add to Cart</button>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script type="text/javascript">
		document.addEventListener('contextmenu', event => event.preventDefault());

		var thisController = angular.module('app', ['ui.select', 'ngSanitize', 'ui.bootstrap']).controller('thisController', ['$scope', '$http', '$interval', function($scope, $http, $interval) {
			var API_URL = "../api/index.php/";

			$scope.init = function() {
				$scope.loadData();
			};

			$scope.loadData = function() {
				$scope.title = null;
				$scope.table_data = null;
				$scope.footer = null;

				$http.get(API_URL+"product_catalog").success(function(result) {
					if(result[0].status=="SUCCESS"){
						$scope.title = "";
						$scope.table_data = result[0].table_data;
						$scope.footer = result[0].footer;
					}else{
						$scope.title = "NO DATA";
					}
				});
			};

			var reload = function() {
				$http.get(API_URL+"product_catalog").success(function(result) {
					if(result[0].status=="SUCCESS"){
						$scope.title = "";
						$scope.table_data = result[0].table_data;
						$scope.footer = result[0].footer;
					}else{
						$scope.title = "NO DATA";
					}
				});
			};
			reload();
			$interval(reload, 5000);
		}]);
	</script>

</body>
</html>
