<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("logged_in")) {
            redirect('welcome');
        }
        $this->load->model("Muser");
        $this->load->library('form_validation');
    }

    public function index()
    {
        $id = $this->session->userdata("id_user");
        $akun = $this->Muser->getById($id);

        // Jika user tidak ditemukan di database
        if (!$akun) {
            $this->session->set_flashdata("pesan_gagal", "Data akun tidak ditemukan. Silakan login ulang.");
            redirect("welcome/logout");
            return;
        }

            $this->form_validation->set_rules('nama', 'Nama', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_message('required','%s wajib diisi');

            // Jika validasi gagal
            if ($this->form_validation->run() === TRUE) {
                // Ambil input
                $nama = $this->input->post("nama");
                $username = $this->input->post("username");
                $password = $this->input->post("password");

                // Data update dasar
                $data = [
                    "nama" => $nama,
                    "username" => $username
                ];

                // Jika password diisi → ikut update
                if (!empty($password)) {
                    $data["password"] = password_hash($password, PASSWORD_DEFAULT);
                }

                // Update database
                if ($this->Muser->update($id, $data)) {

                    // Ambil data terbaru untuk refresh session
                    $updated_user = $this->Muser->getById($id);

                    // Replace session lama
                    $this->session->set_userdata([
                        'nama'     => $updated_user['nama'],
                        'username' => $updated_user['username'],
                        // Jika session juga menyimpan role atau id, jangan dihapus
                        'id_user'  => $updated_user['id_user']
                    ]);

                    $this->session->set_flashdata('sukses', 'Akun berhasil diperbarui.');
                } else {
                    $this->session->set_flashdata('gagal', 'Gagal memperbarui akun.');
                }

                redirect("admin/dashboard");
            }

        // Kirim data ke view saat GET (tampilan awal)
        $data["user"] = $akun;
        $this->load->view('admin/header');
        $this->load->view('admin/akun', $data);
        $this->load->view('admin/footer');
    }

}
