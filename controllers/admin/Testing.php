<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testing extends CI_Controller {

	public function index()
	{
		

		$tabel_harga = [
			["id" => "1", "nama" => "Apel", "harga" => 5000],
			["id" => "2", "nama" => "Jeruk", "harga" => 3000],
			["id" => "3", "nama" => "Mangga", "harga" => 7000],
		];


		function vlookup($cari, $data, $kolom_target) {
			foreach ($data as $baris) {

				if ($baris['id'] == $cari) {
					return $baris[$kolom_target];
				}
			}
			return "Data tidak ditemukan";
		}


		$id_dicari = "2";
		$hasil = vlookup($id_dicari, $tabel_harga, "harga");

		echo "<pre>";
		print_r ($tabel_harga);
		echo "</pre>";
		echo "Harga untuk ID $id_dicari adalah: Rp " . $hasil; 


	}

}

/* End of file Testing.php */
/* Location: ./application/controllers/admin/Testing.php */