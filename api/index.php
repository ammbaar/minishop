<?php
	session_start();

	require 'config.php';

	require 'Slim/Slim.php';
	require 'RedBean/rb.php';

	require 'model/ModelShop.php';
	require 'model/ModelConfiguration.php';

	// Register Slim auto-loader.
	\Slim\Slim::registerAutoloader();

	// Set up database connection.
	R::setup('mysql:host='.DATABASE_SERVER.';dbname='.DATABASE_NAME,DATABASE_USERNAME,DATABASE_PASSWORD);
	R::freeze(true);

	// Initiate Slim.
	$app = new \Slim\Slim();

	class ResourceNotFoundException extends Exception {}

	// Configurate app
	$app->config(array(
		'debug' => true
	));

	// = = Shop = =

	// - - Product Catalog - -

	$app->get('/product_catalog', function () use ($app) { 
		$m = new ModelShop();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->ProductCatalogList() );
	});

	// - - Order List - -

	$app->get('/order_list/:start_date/:end_date', function ($start_date, $end_date) use ($app) { 
		$m = new ModelShop();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->OrderListSelect($start_date, $end_date) );
	});

	// = = Configuration = =

	// - - Produk Kategori - -

	$app->get('/kategori', function () use ($app) { 
		$m = new ModelConfiguration();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->KategoriSelect() );
	});

	$app->get('/kategori_forselect', function () use ($app) { 
		$m = new ModelConfiguration();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->KategoriForSelect() );
	});

	$app->post('/kategori/insert', function () use ($app) { 
		try {
			$request = $app->request();
			$body = $request->getBody();
			$input = json_decode($body);

			$m = new ModelConfiguration();
			if( $m->KategoriInsert($input) )
				echo "SUCCESS";
			else 
				throw new ResourceNotFoundException();
		} catch (Exception $e) {
			$app->response()->status(400);
			$app->response()->header('X-Status-Reason', $e->getMessage());
		}
	});

	$app->post('/kategori/update', function () use ($app) { 
		try {
			$request = $app->request();
			$body = $request->getBody();
			$input = json_decode($body);

			$m = new ModelConfiguration();
			if( $m->KategoriUpdate($input) )
				echo "SUCCESS";
			else 
				throw new ResourceNotFoundException();
		} catch (Exception $e) {
			$app->response()->status(400);
			$app->response()->header('X-Status-Reason', $e->getMessage());
		}
	});

	// - - Produk - -

	$app->get('/kode_produk', function () use ($app) { 
		$m = new ModelConfiguration();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->KodeProduk() );
	});

	$app->get('/produk', function () use ($app) { 
		$m = new ModelConfiguration();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->ProdukSelect() );
	});

	$app->get('/produk_forselect', function () use ($app) { 
		$m = new ModelConfiguration();
		$app->response()->header('Content-Type', 'application/json');
		echo json_encode( $m->ProdukForSelect() );
	});

	$app->post('/produk/insert', function () use ($app) { 
		try {
			$request = $app->request();
			$body = $request->getBody();
			$input = json_decode($body);

			$m = new ModelConfiguration();
			if( $m->ProdukInsert($input) )
				echo "SUCCESS";
			else 
				throw new ResourceNotFoundException();
		} catch (Exception $e) {
			$app->response()->status(400);
			$app->response()->header('X-Status-Reason', $e->getMessage());
		}
	});

	$app->post('/produk/update', function () use ($app) { 
		try {
			$request = $app->request();
			$body = $request->getBody();
			$input = json_decode($body);

			$m = new ModelConfiguration();
			if( $m->ProdukUpdate($input) )
				echo "SUCCESS";
			else 
				throw new ResourceNotFoundException();
		} catch (Exception $e) {
			$app->response()->status(400);
			$app->response()->header('X-Status-Reason', $e->getMessage());
		}
	});

	// = = = = = = = = = = = = = = = = = = = = = = = = = = = = = = = =

	$app->run();
?>
