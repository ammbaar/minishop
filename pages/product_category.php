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
					<h4 class="page-header" style="margin-top:0px;">PRODUCT CATEGORY</h4>

					<div class="row">
						<div class="col-lg-12">
							<button class="btn btn-md button" ng-click="loadData()"><i class="fa fa-refresh"></i> Reload</button>
							&nbsp;
							<button class="btn btn-md button2" data-toggle="modal" data-target="#tambah"><i class="fa fa-plus"></i> Add</button>
							<div class="modal fade" id="tambah" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog">
								<div class="modal-dialog modal-md" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<b class="modal-title">PRODUCT CATEGORY</b>
											<button class="btn btn-lg close" data-dismiss="modal" aria-label="Close" ng-click="loadData()"><span aria-hidden="true">&times;</span></button>
										</div>
										<div class="modal-body" style="text-align: left;">
											<center><b>ADD PRODUCT CATEGORY</b></center>
											<br>
											<form role="form">
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Product Category</label>
													<div class="col-sm-9">
														<input class="form-control" placeholder="Product Category" ng-model="input.kategori" maxlength="50" autocomplete="off">
													</div>
												</div>
												<div class="mb-3 row" style="text-align:right; padding:16px;">
													<small style="color:#F50000; padding-right:10px;">{{process_message}}</small>
													<button class="btn btn-md button2 ms-1" ng-click="inputData()"><i class="{{i_save_button}}"></i> Save</button>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<br>

					<div class="well col-xs-12" style="background-color:#ffffff;">
						<table datatable="ng" class="table table-bordered table-striped table-condensed table-responsive">
							<thead>
								<tr>
									<th class="col-xs-1" style="text-align:center;">No</th>
									<th class="col-xs-9" style="text-align:center;">Product Category</th>
									<th class="col-xs-1" style="text-align:center;">Active</th>
									<th class="col-xs-1" style="text-align:center;">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat="tableData in data">
									<td class="col-xs-1" align="center">{{$index+1}}</td>
									<td class="col-xs-9">{{tableData.kategori}}</td>
									<td class="col-xs-1" align="center"><input type="checkbox" ng-model="tableData.aktif" ng-true-value="'1'" ng-false-value="'0'" disabled></td>
									<td class="col-xs-1" align="center">
										<button class="btn btn-md button2" data-toggle="modal" data-target="#edit_{{tableData.id}}" ng-click="modify(tableData)"><i class="fa fa-edit"></i> Edit</button>
										<div class="modal" id="edit_{{tableData.id}}" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog">
											<div class="modal-dialog modal-md" role="document">
												<div class="modal-content">
													<div class="modal-header" style="text-align:left;">
														<b class="modal-title">PRODUCT CATEGORY</b>
														<button class="btn btn-lg close" data-dismiss="modal" aria-label="Close" ng-click="loadData()"><span aria-hidden="true">&times;</span></button>
													</div>
													<div class="modal-body" style="text-align: left;">
														<center><b>EDIT PRODUCT CATEGORY</b></center>
														<br>
														<form role="form">
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Product Category</label>
																<div class="col-sm-7">
																	<input class="form-control" placeholder="Product Category" ng-model="tableData.kategori" maxlength="50" autocomplete="off">
																</div>
																<div class="col-sm-2">
																	<input type="checkbox" ng-model="tableData.aktif" ng-true-value="'1'" ng-false-value="'0'">&nbsp;&nbsp;Active
																</div>
															</div>
															<div class="mb-3 row" style="text-align:right; padding:16px;">
																<button class="btn btn-md button2 ms-1" ng-click="update(tableData)"><i class="{{i_save_button}}"></i> Save</button>
															</div>
														</form>
													</div>
												</div>
											</div>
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

		var thisController = angular.module('app', ['ui.select', 'ngSanitize', 'ui.bootstrap', 'datatables']).controller('thisController', ['$scope', '$http', '$interval', function($scope, $http, $interval) {
			var API_URL = "../api/index.php/";
			$scope.i_save_button = "fa fa-save";
			$scope.process_message = "";

			var id_user = <?php echo $_SESSION["id_user"]; ?>;

			$scope.init = function() {
				$scope.menu = "menu2";
				$scope.submenu = "menu21";

				$scope.loadData();
			};

			$scope.loadData = function() {
				$scope.input = {kategori: ""};

				$scope.i_save_button = "fa fa-save";
				$scope.process_message = "";

				$http.get(API_URL+"kategori").success(function(result) {
					$scope.data = result;

					$scope.modify = function(tableData){};

					$scope.update = function(tableData){
						var data = {
							"id" : tableData.id,
							"kategori" : tableData.kategori,
							"aktif" : tableData.aktif
						};

						$http.post(API_URL+"kategori/update",data).success(function(result) {
							$scope.process_message = "Data has been updated successfully.";
							$scope.i_save_button = "fa fa-save";

							$("#edit_"+tableData.id).modal("hide");
							$scope.loadData();
						});
					};
				});
			};

			$scope.inputData = function() {
				$scope.process_message = "";
				$scope.i_save_button = "fa fa-spinner fa-spin";

				if($scope.input.kategori!=undefined && $scope.input.kategori!=""){

					var data = {
						"kategori" : $scope.input.kategori,
						"aktif" : 1
					};

					$http.post(API_URL+"kategori/insert",data).success(function(result) {
						$scope.process_message = "Data has been saved successfully.";
						$scope.i_save_button = "fa fa-save";

						$scope.loadData();
					});

				}else{
					$scope.process_message = "Save failed. FORM CANNOT BE EMPTY!";
					$scope.i_save_button = "fa fa-save";
				}
			};
		}]);
	</script>

</body>
</html>
