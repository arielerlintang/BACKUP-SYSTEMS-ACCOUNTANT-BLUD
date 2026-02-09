<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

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
        $this->load->view("admin/transaksi");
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
        if($search){
            $this->db->group_start()
                ->like("uraian", $search)
                ->or_like("kode_debet", $search)
                ->or_like("nama_debet", $search)
                ->or_like("kode_kredit", $search)
                ->or_like("nama_kredit", $search)
            ->group_end();
        }

        // data page
        $this->db->limit($length, $start);
        $query = $this->db
            ->order_by("tanggal","desc")
            ->get("transaksi");
        $rows  = $query->result();

        // total filtered
        if($search){
            $this->db->group_start()
                ->like("uraian", $search)
                ->or_like("kode_debet", $search)
                ->or_like("nama_debet", $search)
                ->or_like("kode_kredit", $search)
                ->or_like("nama_kredit", $search)
            ->group_end();
        }
        $recordsFiltered = $this->db->count_all_results("transaksi");

        // total all
        $recordsTotal = $this->db->count_all("transaksi");

        $data = [];
        foreach($rows as $r){
            $data[] = [
                $r->tanggal,
                $r->uraian,
                $r->kode_debet . "<br><small>".$r->nama_debet."</small>",
                number_format($r->jumlah_debet,2),
                $r->kode_kredit . "<br><small>".$r->nama_kredit."</small>",
                number_format($r->jumlah_kredit,2),
                "<button class='btn btn-sm btn-warning btnEdit' data-id='".$r->id_transaksi."'>Edit</button>
                 <button class='btn btn-sm btn-danger btnDelete' data-id='".$r->id_transaksi."'>Hapus</button>"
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
    // SELECT2 AJAX REKENING
    // ===============================
    public function rekening_select2()
    {
        // term / q dari select2
        $term = $this->input->get('term');
        if ($term === null) {
            $term = $this->input->get('q'); // jaga-jaga
        }

        $page  = intval($this->input->get('page'));
        if ($page < 1) $page = 1;

        $pageSize = 20;
        $offset   = ($page - 1) * $pageSize;

        if ($term) {
            $this->db->group_start()
                ->like('kode', $term)
                ->or_like('nm_rek', $term)
            ->group_end();
        }

        $this->db->limit($pageSize, $offset);
        $query = $this->db
            ->order_by('kode','asc')
            ->get('rekening');
        $rows  = $query->result();

        // hitung total untuk pagination
        if ($term) {
            $this->db->group_start()
                ->like('kode', $term)
                ->or_like('nm_rek', $term)
            ->group_end();
        }
        $totalCount = $this->db->count_all_results('rekening');

        $results = [];
        foreach($rows as $r){
            $results[] = [
                'id'   => $r->kode,
                'text' => $r->kode.' - '.$r->nm_rek,
                'nama' => $r->nm_rek
            ];
        }

        $more = ($offset + $pageSize) < $totalCount;

        echo json_encode([
            'results'    => $results,
            'pagination' => ['more' => $more]
        ]);
    }

    // ===============================
    // SAVE / INSERT TRANSAKSI
    // ===============================
    public function save()
    {
        $data = $this->input->post();

        $insert = [
            "tanggal"       => $data["tanggal"],
            "uraian"        => $data["uraian"],
            "kode_debet"    => $data["kode_debet"],
            "nama_debet"    => $data["nama_debet"],
            "jumlah_debet"  => $data["jumlah_debet"],
            "kode_kredit"   => $data["kode_kredit"],
            "nama_kredit"   => $data["nama_kredit"],
            "jumlah_kredit" => $data["jumlah_kredit"]
        ];

        $this->db->insert("transaksi", $insert);
        echo json_encode(["status" => true]);
    }

    // ===============================
    // GET DETAIL (EDIT)
    // ===============================
    public function get_detail($id)
    {
        $row = $this->db
            ->where("id_transaksi", $id)
            ->get("transaksi")
            ->row();
        echo json_encode($row);
    }

    // ===============================
    // UPDATE TRANSAKSI
    // ===============================
    public function update()
    {
        $data = $this->input->post();
        $id   = $data['id_transaksi'];
        unset($data['id_transaksi']);

        $this->db->where('id_transaksi', $id)->update('transaksi', $data);
        echo json_encode(["status" => true]);
    }

    // ===============================
    // DELETE TRANSAKSI
    // ===============================
    public function delete($id)
    {
        $this->db->where('id_transaksi', $id)->delete('transaksi');
        echo json_encode(["status" => true]);
    }
}
