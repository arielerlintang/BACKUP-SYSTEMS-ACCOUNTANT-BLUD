<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bb_belanja extends CI_Controller {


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
		$this->load->view('admin/bb_belanja');
		$this->load->view('admin/footer');
	}

}

/* End of file Bb_belanja.php */
/* Location: ./application/controllers/admin/Bb_belanja.php */