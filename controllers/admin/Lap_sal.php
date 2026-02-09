<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lap_sal extends CI_Controller {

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
		$this->load->view('admin/lap_sal');
		$this->load->view('admin/footer');
	}

}

/* End of file lap_sal.php */
/* Location: ./application/controllers/admin/lap_sal.php */