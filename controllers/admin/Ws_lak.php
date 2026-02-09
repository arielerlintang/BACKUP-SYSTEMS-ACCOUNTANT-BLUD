<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ws_lak extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata("logged_in")) {
			$this->session->set_flashdata('pesan_gagal', 'Anda harus login');
			redirect('welcome','refresh');
		}
		
	}
	public function index()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/ws_lak');
		$this->load->view('admin/footer');
	}

}

/* End of file Ws_lak.php */
/* Location: ./application/controllers/admin/Ws_lak.php */