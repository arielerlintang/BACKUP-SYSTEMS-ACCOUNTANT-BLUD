<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	public function __construct()
    {
        parent::__construct();
        $this->load->model('Muser');
    }

    public function index()
{
    // Jika sudah login langsung redirect
    if ($this->session->userdata('logged_in') === TRUE && $this->session->userdata("level")=='admin') {
        redirect('admin/dashboard');
    }

    // Aturan validasi input
    $this->form_validation->set_rules('username', 'Username', 'required', [
        'required' => 'Username wajib diisi'
    ]);
    $this->form_validation->set_rules('password', 'Password', 'required', [
        'required' => 'Password wajib diisi'
    ]);

    // Jika login ditekan & validasi gagal
    if ($this->form_validation->run() == FALSE) {
        // Jika ada input dan validasi salah tampilkan error bawaan form_validation
        if ($this->input->post()) {
            $data['error'] = validation_errors('<div class="alert alert-danger py-2">', '</div>');
        }
        return $this->load->view('login', isset($data) ? $data : NULL);
    }

    // Jika validasi lolos -> ambil data input
    $username = $this->input->post('username', TRUE);
    $password = $this->input->post('password', TRUE);

    // Cari user berdasarkan username lewat model
    $user = $this->Muser->cek_user($username);

    if ($user) {
        if (password_verify($password, $user->password)) {

            // Set session
            $session = [
                'id_user' => $user->id_user,
                'username' => $user->username,
                'nama' => $user->nama,
                'level' => $user->level,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($session);

            // Redirect berdasarkan level
            redirect('admin/dashboard');

        } else {
            $data['error'] = '<div class="alert alert-danger py-2">Password salah</div>';
        }
    } else {
        $data['error'] = '<div class="alert alert-danger py-2">Username tidak ditemukan</div>';
    }

    $this->load->view('login', isset($data) ? $data : NULL);
}


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('welcome');
    }

    /**
     * Function untuk generate tabel atau menjalankan raw query
     */
    public function generate()
    {
        // Query membuat tabel user jika belum ada
        $query = "
            CREATE TABLE IF NOT EXISTS user (
                id_user CHAR(36) PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                level VARCHAR(20) NOT NULL DEFAULT 'admin',
                nama VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            );
        ";

        if ($this->db->query($query)) {
            echo "Tabel 'user' berhasil dibuat atau sudah tersedia.";
        } else {
            echo "Gagal membuat tabel 'user'.";
        }

        $password = password_hash("admin", PASSWORD_DEFAULT);

	    $sql = "
	        INSERT INTO user (id_user, username, password, level, nama)
	        VALUES (UUID(), 'admin', '".$password."', 'admin', 'Administrator')
	    ";

	    if ($this->db->query($sql)) {
	        echo "User admin berhasil dibuat. (username: admin, password: admin)";
	    } else {
	        echo "Gagal insert admin.";
	    }
    }

    function lihat(){
    	$cek = $this->db->get('user')->result_array();
    	echo "<pre>";
    	print_r ($cek);
    	echo "</pre>";
    }

}
