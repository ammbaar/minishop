<?php

class ModelConfiguration {

	// = = = = = = = = = = = = = = = Produk Kategori = = = = = = = = = = = = = = =

	public function KategoriSelect() {
		$query = "SELECT * FROM produk_kategori ORDER BY id ASC";
		$rst = R::getAll($query);

		return $rst;
	}

	public function KategoriForSelect() {
		$query = "SELECT id, kategori AS value FROM produk_kategori WHERE aktif = 1 ORDER BY id ASC";
		$rst = R::getAll($query);

		return $rst;
	}

	public function KategoriInsert($input) {
		R::exec("INSERT INTO produk_kategori VALUES (0, '".$input->kategori."', ".$input->aktif.")");

		return true;
	}

	public function KategoriUpdate($input) {
		R::exec("UPDATE produk_kategori SET kategori = '".$input->kategori."', aktif = ".$input->aktif." WHERE id = ".$input->id);

		return true;
	}

	// = = = = = = = = = = = = = = = Produk = = = = = = = = = = = = = = =

	public function KodeProduk() {
		$query = "SELECT (COUNT(*)+1) AS nomor FROM produk";
		$result = R::getAll($query);

		return $result;
	}

	public function ProdukSelect() {
		$query = "SELECT p.id, kode_produk, nama, FORMAT(harga, 0, 'id_ID') AS harga, deskripsi, id_kategori, kategori, FORMAT(stok, 0, 'id_ID') AS stok, p.aktif
				FROM produk AS p
				INNER JOIN produk_kategori AS k ON k.id = p.id_kategori
				ORDER BY p.id ASC";
		$rst = R::getAll($query);

		return $rst;
	}

	public function ProdukForSelect() {
		$query = "SELECT id, nama AS value FROM produk WHERE aktif = 1 ORDER BY id ASC";
		$rst = R::getAll($query);

		return $rst;
	}

	public function ProdukInsert($input) {
		R::exec("INSERT INTO produk VALUES (0, '".$input->kode_produk."', '".$input->nama."', ".$input->harga.", '".$input->deskripsi."', ".$input->id_kategori.", ".$input->stok.", ".$input->aktif.")");

		return true;
	}

	public function ProdukUpdate($input) {
		R::exec("UPDATE produk SET nama = '".$input->nama."', harga = ".$input->harga.", deskripsi = '".$input->deskripsi."', id_kategori = ".$input->id_kategori.", stok = ".$input->stok.", aktif = ".$input->aktif." WHERE id = ".$input->id);

		return true;
	}

}

?>
