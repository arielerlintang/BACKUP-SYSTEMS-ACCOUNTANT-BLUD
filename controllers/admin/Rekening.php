<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekening extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata("logged_in")) {
            redirect("welcome");
        }
        $this->load->database();
    }

    // ===============================
    // VIEW
    // ===============================
    public function index()
    {
        $this->load->view("admin/header");
        $this->load->view("admin/rekening");
        $this->load->view("admin/footer");
    }

    // ===============================
    // DATATABLE SERVER-SIDE
    // ===============================
    public function get_data()
    {
        $draw   = intval($this->input->get("draw"));
        $start  = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
        $search = $this->input->get("search")["value"];

        // filter
        if ($search) {
            $this->db->group_start()
                ->like("kode", $search)
                ->or_like("nm_rek", $search)
                ->or_like("nm_akun_u", $search)
                ->or_like("nm_akun_k", $search)
                ->or_like("nm_akun_j", $search)
            ->group_end();
        }

        // data page
        $this->db->limit($length, $start);
        $query = $this->db
            ->order_by("no_urut", "asc")
            ->get("rekening");
        $rows = $query->result();

        // total filtered
        if ($search) {
            $this->db->group_start()
                ->like("kode", $search)
                ->or_like("nm_rek", $search)
                ->or_like("nm_akun_u", $search)
                ->or_like("nm_akun_k", $search)
                ->or_like("nm_akun_j", $search)
            ->group_end();
        }
        $recordsFiltered = $this->db->count_all_results("rekening");

        // total all
        $recordsTotal = $this->db->count_all("rekening");

        $data = [];
        foreach ($rows as $r) {
        $data[] = [
            $r->no_urut,
            $r->kode,
            $r->nm_rek,
            $r->nm_akun_u,
            $r->nm_akun_k,
            $r->nm_akun_j,
            $r->saldo_n,
            $r->post_r,
            $r->jurnal,
            '
            <div class="dropdown text-center">
                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    &#8942;
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a href="javascript:void(0)" 
                           class="dropdown-item btnEdit" 
                           data-id="'.$r->id_rekening.'">
                           Edit
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" 
                           class="dropdown-item text-danger btnDelete" 
                           data-id="'.$r->id_rekening.'">
                           Hapus
                        </a>
                    </li>
                </ul>
            </div>
            '
        ];
    }


        echo json_encode([
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data
        ]);
    }

    // ===============================
    // SAVE / INSERT REKENING
    // ===============================
    public function save()
    {
        $data = $this->input->post();

        $insert = [
            "no_urut"    => $data["no_urut"],
            "kode"       => $data["kode"],
            "nm_rek"     => $data["nm_rek"],
            "kd_akun_u"  => $data["kd_akun_u"],
            "nm_akun_u"  => $data["nm_akun_u"],
            "kd_akun_k"  => $data["kd_akun_k"],
            "nm_akun_k"  => $data["nm_akun_k"],
            "kd_akun_j"  => $data["kd_akun_j"],
            "nm_akun_j"  => $data["nm_akun_j"],
            "kd_akun_o"  => $data["kd_akun_o"],
            "nm_akun_o"  => $data["nm_akun_o"],
            "kd_akun_r"  => $data["kd_akun_r"],
            "nm_akun_r"  => $data["nm_akun_r"],
            "kd_akun_t"  => $data["kd_akun_t"],
            "nm_akun_t"  => $data["nm_akun_t"],
            "saldo_n"    => $data["saldo_n"],
            "post_r"     => $data["post_r"],
            "jurnal"     => $data["jurnal"]
        ];

        $this->db->insert("rekening", $insert);
        echo json_encode(["status" => true]);
    }

    // ===============================
    // GET DETAIL (EDIT)
    // ===============================
    public function get_detail($id)
    {
        $row = $this->db
            ->where("id_rekening", $id)
            ->get("rekening")
            ->row();
        echo json_encode($row);
    }

    // ===============================
    // UPDATE REKENING
    // ===============================
    public function update()
    {
        $data = $this->input->post();
        $id   = $data["id_rekening"];
        unset($data["id_rekening"]);

        $this->db->where("id_rekening", $id)->update("rekening", $data);
        echo json_encode(["status" => true]);
    }

    // ===============================
    // DELETE REKENING
    // ===============================
    public function delete($id)
    {
        $this->db->where("id_rekening", $id)->delete("rekening");
        echo json_encode(["status" => true]);
    }
}
