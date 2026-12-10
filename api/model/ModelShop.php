<?php

class ModelShop {

	// = = = = = = = = = = = = = = = Product Catalog = = = = = = = = = = = = = = =

	public function ProductCatalogList() {
		$returns = [];

		$query = "SELECT p.id, kode_produk, nama, FORMAT(harga, 0, 'id_ID') AS harga, deskripsi, id_kategori, kategori, FORMAT(stok, 0, 'id_ID') AS stok, p.aktif
				FROM produk AS p
				INNER JOIN produk_kategori AS k ON k.id = p.id_kategori
				ORDER BY p.id ASC";
		$result = R::getAll($query);

		$results = R::exec($query);

		$rows = new stdClass();
		if ($results != 0) {
			$query2 = "SELECT * FROM produk_kategori ORDER BY id ASC";
			$result2 = R::getAll($query2);

			$rows->status = "SUCCESS";
			$rows->table_data = $result;
			$rows->footer = $result2;
		}else{
			$rows->status = "FAIL";
		}

		$returns[] = $rows;
		return $returns;
	}

	// = = = = = = = = = = = = = = = Order List = = = = = = = = = = = = = = =

	public function OrderListSelect($start_date, $end_date) {
		$returns = [];

		if($start_date == $end_date){
			$title = "ORDER LIST ".$start_date;
		}else{
			$title = "ORDER LIST ".$start_date."–".$end_date;
		}

		$query = "SELECT * FROM pesanan
			WHERE DATE(tanggal) BETWEEN '$start_date' AND '$end_date'
			ORDER BY id DESC";
		$result = R::getAll($query);

		$results = R::exec($query);

		$rows = new stdClass();
		if ($results != 0) {
			$rows->status = "SUCCESS";
			$rows->title = $title;
			$rows->table_data = $result;
		}else{
			$rows->status = "FAIL";
		}

		$returns[] = $rows;
		return $returns;
	}

}

?>
