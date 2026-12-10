<?php
	header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
	header("Cache-Control: post-check=0, pre-check=0", false);
	header("Pragma: no-cache");

	session_start();

	if(!isset($_SESSION["id_user"])){
		header("Location: ../login.php?message=no_access");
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

	<title>MiniShop</title>
	
	<link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link href="../bower_components/fontawesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link href="../bower_components/ui-select/dist/select.css" rel="stylesheet" type="text/css">
	<link href="../bower_components/angular-datatables/jquery.dataTables.css" rel="stylesheet" type="text/css">

	<script src="../bower_components/jquery/dist/jquery.min.js"></script>
	<script src="../bower_components/bootstrap/dist/js/bootstrap.js"></script>
	<script src="../bower_components/angular/angular.min.js"></script>
	<script src="../bower_components/angular-route/angular-route.min.js"></script>
	<script src="../bower_components/angular-sanitize/angular-sanitize.min.js"></script>
	<script src="../bower_components/ui-select/dist/select.js"></script>
	<script src="../bower_components/angular-bootstrap/ui-bootstrap.min.js"></script>
	<script src="../bower_components/angular-bootstrap/ui-bootstrap-tpls.min.js"></script>
	<script src="../bower_components/angular-datatables/jquery.dataTables.min.js"></script>
	<script src="../bower_components/angular-datatables/angular-datatables.min.js"></script>

	<link href="../custom/css/style.css" rel="stylesheet" type="text/css">
	<script src="../custom/js/function.js"></script>
	<link rel="icon" type="image/png" a href="../custom/images/logo.png">
</head>
<body ng-controller="thisController">

	<?php include("../views/navbar.php"); ?>
	<div id="wrapper">
		<?php include("../views/sidebar.php"); ?>
		<div id="page-content-wrapper">
			<div class="container-fluid xyz">

			<div class="row panel" ng-init="init()" style="background-color:#f6fffa; margin-top:20px; box-shadow:5px 5px 10px rgba(100, 100, 100, 0.3); border-radius:10px;">
				<div class="panel-body" style="min-height:560px;">
					<h4 class="page-header" style="margin-top:0px;">ORDER LIST</h4>

					<div class="row">
						<div class="col-lg-2">
							<div class="label label-default" style="background-color:#327468;">Start Date</div>
							<div class="input-group">
								<input type="text" class="form-control" uib-datepicker-popup ng-model="tanggalAwal" is-open="date_tanggalAwal_isOpened" min-date="'2026-01-01'" max-date="'2099-12-31'" datepicker-options="{formatYear: 'yy',startingDay: 1}" ng-required="true" close-text="Close" readonly>
								<span class="input-group-btn">
									<button type="button" class="btn btn-default" ng-click="open_date_tanggalAwal($event)"><i class="fa fa-calendar"></i></button>
								</span>
							</div>
						</div>
						<div class="col-lg-2">
							<div class="label label-default" style="background-color:#327468;">End Date</div>
							<div class="input-group">
								<input type="text" class="form-control" uib-datepicker-popup ng-model="tanggalAkhir" is-open="date_tanggalAkhir_isOpened" min-date="'2026-01-01'" max-date="'2099-12-31'" datepicker-options="{formatYear: 'yy',startingDay: 1}" ng-required="true" close-text="Close" readonly>
								<span class="input-group-btn">
									<button type="button" class="btn btn-default" ng-click="open_date_tanggalAkhir($event)"><i class="fa fa-calendar"></i></button>
								</span>
							</div>
						</div>
						<div class="col-lg-8">
							<br>
							<button class="btn btn-md button" ng-click="loadData()"><i class="fa fa-refresh"></i> View Data</button>
							&nbsp;
							<span><small>{{process_message}}</small></span>
							<i class="fa fa-spinner fa-spin fa-1x fa-fw margin-bottom" ng-show="showSpinner"></i>
						</div>
					</div>
					<br>

					<div class="well col-xs-12" style="background-color:#ffffff;" ng-show="process_message != 'No Data'">
						<center><b>{{title}}</b></center><br>

						<table datatable="ng" class="table table-bordered table-striped table-condensed table-responsive">
							<thead>
								<tr>
									<th class="col-xs-1" style="text-align:center;">No</th>
									<th class="col-xs-2" style="text-align:center;">Date</th>
									<th class="col-xs-3" style="text-align:center;">Number of Items</th>
									<th class="col-xs-2" style="text-align:center;">Quantity</th>
									<th class="col-xs-3" style="text-align:center;">Total</th>
									<th class="col-xs-1" style="text-align:center;">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat="tableData in table_data">
									<td class="col-xs-1" align="center">{{$index+1}}</td>
									<td class="col-xs-2" align="center">{{tableData.tanggal}}</td>
									<td class="col-xs-3" align="right">{{tableData.total_item}}</td>
									<td class="col-xs-2" align="right">{{tableData.total_qty}}</td>
									<td class="col-xs-3" align="right">{{tableData.total_harga}}</td>
									<td class="col-xs-1" align="center">{{tableData.aksi}}</td>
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

		var thisController = angular.module('app', ['ui.select', 'ngSanitize', 'ui.bootstrap', 'datatables']).controller('thisController', ['$scope', '$http', '$interval', function($scope, $http, $interval) {
			var API_URL = "../api/index.php/";
			$scope.process_message = "";

			var months_array = ["01","02","03","04","05","06","07","08","09","10","11","12"];

			$scope.today = function() {
				$scope.tanggalAwal = new Date();
				$scope.tanggalAkhir = new Date();
			};
			$scope.today();

			$scope.open_date_tanggalAwal = function($event) { $scope.date_tanggalAwal_isOpened = true };
			$scope.date_tanggalAwal_isOpened = false;
			$scope.open_date_tanggalAkhir = function($event) { $scope.date_tanggalAkhir_isOpened = true };
			$scope.date_tanggalAkhir_isOpened = false;

			$scope.init = function() {
				$scope.menu = "menu1";
				$scope.submenu = "";

				$scope.loadData();
			};

			$scope.loadData = function() {
				$scope.process_message = "load...";
				$scope.showSpinner = true;

				$scope.title = null;
				$scope.table_data = null;

				var start_date = $scope.tanggalAwal,
					tmp_start_date = new Date(start_date),
					safe_start_date = tmp_start_date.getFullYear() + "-" + months_array[tmp_start_date.getMonth()] + "-" + String(tmp_start_date.getDate()).padStart(2, '0'),
					end_date = $scope.tanggalAkhir,
					tmp_end_date = new Date(end_date),
					safe_end_date = tmp_end_date.getFullYear() + "-" + months_array[tmp_end_date.getMonth()] + "-" + String(tmp_end_date.getDate()).padStart(2, '0');

				$http.get(API_URL+"order_list/"+safe_start_date+"/"+safe_end_date).success(function(result) {
					if(result[0].status=="SUCCESS"){
						$scope.title = result[0].title;
						$scope.table_data = result[0].table_data;

						$scope.process_message = "";
						$scope.showSpinner = false;
					}else{
						$scope.process_message = "No Data";
						$scope.showSpinner = false;
					}
				});
			};
		}]);
	</script>

</body>
</html>
