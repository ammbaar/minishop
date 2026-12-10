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
					<h4 class="page-header" style="margin-top:0px;">PRODUCT LIST</h4>

					<div class="row">
						<div class="col-lg-12">
							<button class="btn btn-md button" ng-click="loadData()"><i class="fa fa-refresh"></i> Reload</button>
							&nbsp;
							<button class="btn btn-md button2" data-toggle="modal" data-target="#tambah"><i class="fa fa-plus"></i> Add</button>
							<div class="modal fade" id="tambah" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog">
								<div class="modal-dialog modal-md" role="document">
									<div class="modal-content">
										<div class="modal-header">
											<b class="modal-title">PRODUCT LIST</b>
											<button class="btn btn-lg close" data-dismiss="modal" aria-label="Close" ng-click="loadData()"><span aria-hidden="true">&times;</span></button>
										</div>
										<div class="modal-body" style="text-align: left;">
											<center><b>ADD PRODUCT LIST</b></center>
											<br>
											<form role="form">
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Product Name</label>
													<div class="col-sm-9">
														<input class="form-control" placeholder="Product Name" ng-model="input.nama" maxlength="100" autocomplete="off">
													</div>
												</div>
												<br>
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Price</label>
													<div class="col-sm-9">
														<input class="form-control" id="harga" placeholder="Price" ng-model="input.harga" maxlength="11" onkeydown="return numbersonly(this, event)" onkeyup="tandaPemisahTitik(this)" autocomplete="off">
													</div>
												</div>
												<br>
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Description</label>
													<div class="col-sm-9">
														<textarea class="form-control" placeholder="Description" ng-model="input.deskripsi" style="resize:none; width:100%; height:75px;"></textarea>
													</div>
												</div>
												<br>
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Picture</label>
													<div class="col-sm-9">
														<div style="width:250px; height:250px; border:1px solid #ccc; border-radius:4px; position:relative;">
															<div style="position:absolute; bottom:10px; width:100%; padding:5px;">
																<div style="width:170px; height:170px; margin:1px auto; margin-bottom:15px;">
																	<img id="preview" src="#" style="width:100%; display:none;">
																</div>
																<input class="form-control" id="gambar" type="file" accept="image/*" ng-model="gambar" onchange="angular.element(this).scope().uploadedFile(this)" required>
															</div>
														</div>
													</div>
												</div>
												<br>
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Product Category</label>
													<div class="col-sm-9">
														<ui-select ng-model="selectItem_kategori.selected">
															<ui-select-match>{{$select.selected.value}}</ui-select-match>
															<ui-select-choices repeat="selectItem_kategori in (selectItem_kategori_Array | filter: $select.search) track by selectItem_kategori.id">
																<span ng-bind="selectItem_kategori.value"></span>
															</ui-select-choices>
														</ui-select>
													</div>
												</div>
												<br>
												<div class="mb-3 row">
													<label class="col-sm-3 col-form-label">Stock</label>
													<div class="col-sm-9">
														<input class="form-control" id="stok" placeholder="Stock" ng-model="input.stok" maxlength="11" onkeydown="return numbersonly(this, event)" onkeyup="tandaPemisahTitik(this)" autocomplete="off">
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
									<th class="col-xs-4" style="text-align:center;">Product Name</th>
									<th class="col-xs-2" style="text-align:center;">Price</th>
									<th class="col-xs-2" style="text-align:center;">Category</th>
									<th class="col-xs-1" style="text-align:center;">Stock</th>
									<th class="col-xs-1" style="text-align:center;">Active</th>
									<th class="col-xs-1" style="text-align:center;">Action</th>
								</tr>
							</thead>
							<tbody>
								<tr ng-repeat="tableData in data">
									<td class="col-xs-1" align="center">{{$index+1}}</td>
									<td class="col-xs-4">{{tableData.nama}}</td>
									<td class="col-xs-2" align="right">{{tableData.harga}}</td>
									<td class="col-xs-2">{{tableData.kategori}}</td>
									<td class="col-xs-1" align="right">{{tableData.stok}}</td>
									<td class="col-xs-1" align="center"><input type="checkbox" ng-model="tableData.aktif" ng-true-value="'1'" ng-false-value="'0'" disabled></td>
									<td class="col-xs-1" align="center">
										<button class="btn btn-md button2" data-toggle="modal" data-target="#edit_{{tableData.id}}" ng-click="modify(tableData)"><i class="fa fa-edit"></i> Edit</button>
										<div class="modal" id="edit_{{tableData.id}}" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog">
											<div class="modal-dialog modal-md" role="document">
												<div class="modal-content">
													<div class="modal-header" style="text-align:left;">
														<b class="modal-title">PRODUCT LIST</b>
														<button class="btn btn-lg close" data-dismiss="modal" aria-label="Close" ng-click="loadData()"><span aria-hidden="true">&times;</span></button>
													</div>
													<div class="modal-body" style="text-align: left;">
														<center><b>EDIT PRODUCT LIST</b></center>
														<br>
														<form role="form">
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Product Name</label>
																<div class="col-sm-7">
																	<input class="form-control" placeholder="Product Name" ng-model="tableData.nama" maxlength="100" autocomplete="off">
																</div>
																<div class="col-sm-2">
																	<input type="checkbox" ng-model="tableData.aktif" ng-true-value="'1'" ng-false-value="'0'">&nbsp;&nbsp;Active
																</div>
															</div>
															<br>
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Price</label>
																<div class="col-sm-9">
																	<input class="form-control" id="harga_{{tableData.id}}" placeholder="Price" ng-model="tableData.harga" maxlength="11" onkeydown="return numbersonly(this, event)" onkeyup="tandaPemisahTitik(this)" autocomplete="off">
																</div>
															</div>
															<br>
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Description</label>
																<div class="col-sm-9">
																	<textarea class="form-control" placeholder="Description" ng-model="tableData.deskripsi" style="resize:none; width:100%; height:75px;"></textarea>
																</div>
															</div>
															<br>
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Picture</label>
																<div class="col-sm-9">
																	<div style="width:250px; height:250px; border:1px solid #ccc; border-radius:4px; position:relative;">
																		<div style="position:absolute; bottom:10px; width:100%; padding:5px;">
																			<div style="width:170px; height:170px; margin:1px auto; margin-bottom:15px;">
																				<img id="preview_e_{{tableData.id}}" ng-src="../custom/upload/pictures/{{tableData.kode_produk}}.jpg" style="width:100%;">
																			</div>
																			<!-- <input class="form-control" id="gambar_e" type="file" accept="image/*" ng-model="gambar" onchange="angular.element(this).scope().uploadedFile_e(this)"> -->
																		</div>
																	</div>
																</div>
															</div>
															<br>
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Product Category</label>
																<div class="col-sm-9">
																	<ui-select ng-model="selectItem_kategori_e.selected">
																		<ui-select-match>{{$select.selected.value}}</ui-select-match>
																		<ui-select-choices repeat="selectItem_kategori_e in (selectItem_kategori_e_Array | filter: $select.search) track by selectItem_kategori_e.id">
																			<span ng-bind="selectItem_kategori_e.value"></span>
																		</ui-select-choices>
																	</ui-select>
																</div>
															</div>
															<br>
															<div class="mb-3 row">
																<label class="col-sm-3 col-form-label">Stock</label>
																<div class="col-sm-9">
																	<input class="form-control" id="stok_{{tableData.id}}" placeholder="Stock" ng-model="tableData.stok" maxlength="11" onkeydown="return numbersonly(this, event)" onkeyup="tandaPemisahTitik(this)" autocomplete="off">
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
				$scope.submenu = "menu22";

				$scope.loadData();
			};

			$scope.loadKode = function() {
				$http.get(API_URL + "kode_produk").success(function(result) {
					$scope.kode_produk = "P-" + result[0].nomor;
				});
			};

			$interval(function() {
				$scope.loadKode();
			}, 3000);

			$scope.loadData = function() {
				$scope.loadKategori();
				$scope.input = {nama: "", harga: "", stok: ""};
				document.getElementById("harga").value = "";
				document.getElementById("stok").value = "";
				preview.style.display = "none";
				document.getElementById("gambar").value = "";

				$scope.i_save_button = "fa fa-save";
				$scope.process_message = "";

				$http.get(API_URL+"produk").success(function(result) {
					$scope.data = result;

					$scope.modify = function(tableData){
						$scope.selectItem_kategori_e_Array = [];
						$scope.selectItem_kategori_e = {};
						$http.get(API_URL+"kategori_forselect").success(function(result) {
							result.push({'id':'0','value':'Select Category'});
							$scope.selectItem_kategori_e_Array = result;
							$scope.selectItem_kategori_e.selected = {'id':tableData.id_kategori, 'value':tableData.kategori};
						});

						// $scope.uploadedFile_e = function(element) {
						// 	const [file] = gambar_e_+tableData.id.files;
						// 	if (file) {
						// 		preview_e_+tableData.id.style.display = "";
						// 		preview_e_+tableData.id.src = URL.createObjectURL(file);
						// 	}

						// 	$scope.currentFile = element.files[0];
						// 	var reader = new FileReader();

						// 	reader.onload = function(event) {
						// 		$scope.image_source = event.target.result;
						// 		$scope.$apply(function($scope) {
						// 			$scope.files = element.files;
						// 		});
						// 	}
						// 	reader.readAsDataURL(element.files[0]);
						// };

						// $scope.upload_gambar_e = function() {
						// 	$scope.gambar_e = gambar_e_+tableData.id.files[0];

						// 	$http({
						// 		method  : 'POST',
						// 		url     : '../custom/upload/upload_picture.php?id='+tableData.kode_produk,
						// 		processData: false,
						// 		transformRequest: function (data) {
						// 			var formData = new FormData();
						// 			formData.append("image", $scope.gambar_e);
						// 			return formData;
						// 		},
						// 		data : $scope.form,
						// 		headers: {
						// 			'Content-Type': undefined
						// 		}
						// 	}).success(function(data){
						// 		if(data != "Gambar kosong!"){
						// 			document.getElementById("gambar_e_"+tableData.id).value = "";
						// 		}
						// 	});
						// };
					};

					$scope.update = function(tableData){
						var harga = document.getElementById("harga_"+tableData.id).value.replaceAll(".", ""),
							stok = document.getElementById("stok_"+tableData.id).value.replaceAll(".", "");

						var data = {
							"id" : tableData.id,
							"nama" : tableData.nama,
							"harga" : harga,
							"deskripsi" : tableData.deskripsi,
							"id_kategori" : $scope.selectItem_kategori_e.selected.id,
							"stok" : stok,
							"aktif" : tableData.aktif
						};

						$http.post(API_URL+"produk/update",data).success(function(result) {
							// $scope.upload_gambar_e();

							$scope.process_message = "Data has been updated successfully.";
							$scope.i_save_button = "fa fa-save";

							$("#edit_"+tableData.id).modal("hide");
							$scope.loadData();
						});
					};
				});
			};

			$scope.loadKategori = function() {
				$scope.selectItem_kategori_Array = [];
				$scope.selectItem_kategori = {};

				$http.get(API_URL+"kategori_forselect").success(function(result) {
					result.push({'id':'0','value':'Select Category'});
					$scope.selectItem_kategori_Array = result;
					$scope.selectItem_kategori.selected = $scope.selectItem_kategori_Array[result.length-1];
				});
			};

			$scope.inputData = function() {
				$scope.process_message = "";
				$scope.i_save_button = "fa fa-spinner fa-spin";

				if($scope.input.nama!=undefined && document.getElementById("harga").value!="" && $scope.input.deskripsi!=undefined && $scope.selectItem_kategori.selected.id!="0" && document.getElementById("stok").value!="" && $scope.input.nama!="" && $scope.input.deskripsi!="" && gambar.files.length!=0){

					var harga = document.getElementById("harga").value.replaceAll(".", ""),
						stok = document.getElementById("stok").value.replaceAll(".", "");

					var data = {
						"kode_produk" : $scope.kode_produk,
						"nama" : $scope.input.nama,
						"harga" : harga,
						"deskripsi" : $scope.input.deskripsi,
						"id_kategori" : $scope.selectItem_kategori.selected.id,
						"stok" : stok,
						"aktif" : 1
					};

					$http.post(API_URL+"produk/insert",data).success(function(result) {
						$scope.upload_gambar();

						$scope.process_message = "Data has been saved successfully.";
						$scope.i_save_button = "fa fa-save";

						$scope.loadData();
					});

				}else{
					$scope.process_message = "Save failed. FORM CANNOT BE EMPTY!";
					$scope.i_save_button = "fa fa-save";
				}
			};

			$scope.uploadedFile = function(element) {
				const [file] = gambar.files;
				if (file) {
					preview.style.display = "";
					preview.src = URL.createObjectURL(file);
				}

				$scope.currentFile = element.files[0];
				var reader = new FileReader();

				reader.onload = function(event) {
					$scope.image_source = event.target.result;
					$scope.$apply(function($scope) {
						$scope.files = element.files;
					});
				}
				reader.readAsDataURL(element.files[0]);
			};

			$scope.upload_gambar = function() {
				$scope.gambar = gambar.files[0];

				$http({
					method  : 'POST',
					url     : '../custom/upload/upload_picture.php?id='+$scope.kode_produk,
					processData: false,
					transformRequest: function (data) {
						var formData = new FormData();
						formData.append("image", $scope.gambar);
						return formData;
					},
					data : $scope.form,
					headers: {
						'Content-Type': undefined
					}
				}).success(function(data){
					if(data != "Gambar kosong!"){
						document.getElementById("gambar").value = "";
					}
				});
			};
		}]);
	</script>

</body>
</html>
