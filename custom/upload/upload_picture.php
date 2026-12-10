<?php
	session_start();

	$id = $_GET["id"];

	if(!empty($_FILES['image'])){
		$folder = "pictures/";
		$image = $id . '.jpg';
		$filesave = $folder . $image;

		move_uploaded_file($_FILES["image"]["tmp_name"], $filesave);

		// ukuran width yang diharapkan
		$width_size = 350;

		// mendapatkan ukuran width dan height dari image
		list($width, $height) = getimagesize($filesave);

		// mendapatkan nilai pembagi supaya ukuran skala image yang dihasilkan sesuai dengan aslinya
		$k = $width / $width_size;

		// menentukan width yang baru
		$newwidth = $width / $k;

		// menentukan height yang baru
		$newheight = $height / $k;

		// membuat image yang baru
		$thumb = imagecreatetruecolor($newwidth, $newheight);
		$source = imagecreatefromjpeg($filesave);

		// resize image yang baru
		imagecopyresized($thumb, $source, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

		// menyimpan image yang baru
		imagejpeg($thumb, $filesave);

		imagedestroy($thumb);
		imagedestroy($source);

		echo "Berhasil unggah gambar";
	}else{
		echo "Gambar kosong!";
	}
?>