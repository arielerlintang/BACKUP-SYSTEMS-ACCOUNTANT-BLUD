<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ws_rinci extends CI_Controller {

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
        $this->load->view("admin/ws_rinci_dev");
        $this->load->view("admin/footer");
    }

    // ===============================
    // GET DATA UNTUK CLIENT-SIDE
    // ===============================
    public function get_data()
    {
        // Ambil semua rekening tingkat 6 (detail) yang punya kode lengkap
        $rekening = $this->db
            ->select('kode, nm_rek, kd_akun_u, saldo_n')
            ->where('kd_akun_t !=', '')
            ->where('kode !=', '')
            ->order_by('kode', 'asc')
            ->get('rekening')
            ->result();

        // Ambil semua transaksi untuk kalkulasi
        $transaksi = $this->db
            ->select('kode_debet, jumlah_debet, kode_kredit, jumlah_kredit')
            ->get('transaksi')
            ->result();

        // Hitung debet dan kredit per kode rekening
        $saldo_debet = [];
        $saldo_kredit = [];
        
        foreach ($transaksi as $t) {
            // Debet
            if (!isset($saldo_debet[$t->kode_debet])) {
                $saldo_debet[$t->kode_debet] = 0;
            }
            $saldo_debet[$t->kode_debet] += floatval($t->jumlah_debet);

            // Kredit
            if (!isset($saldo_kredit[$t->kode_kredit])) {
                $saldo_kredit[$t->kode_kredit] = 0;
            }
            $saldo_kredit[$t->kode_kredit] += floatval($t->jumlah_kredit);
        }

        // Gabungkan data rekening dengan saldo transaksi
        $result = [];
        foreach ($rekening as $r) {
            $kode = $r->kode;
            
            // Cari transaksi yang kodenya match dengan prefix (wildcard)
            $debet_total = 0;
            $kredit_total = 0;
            
            foreach ($saldo_debet as $kd => $jml) {
                if (strpos($kd, rtrim($kode, '.')) === 0) {
                    $debet_total += $jml;
                }
            }
            
            foreach ($saldo_kredit as $kk => $jml) {
                if (strpos($kk, rtrim($kode, '.')) === 0) {
                    $kredit_total += $jml;
                }
            }

            // Hitung laporan realisasi (tergantung posisi saldo)
            // Db: debet - kredit, Kr: kredit - debet
            $laporan_realisasi = 0;
            if ($r->saldo_n == 'Db') {
                $laporan_realisasi = $debet_total - $kredit_total;
            } else {
                $laporan_realisasi = $kredit_total - $debet_total;
            }

            $result[] = [
                'kode'              => $kode,
                'nama'              => $r->nm_rek,
                'kd_akun_u'         => $r->kd_akun_u,
                'saldo_awal'        => 0, // dari database bisa ditambahkan
                'debet'             => $debet_total,
                'kredit'            => $kredit_total,
                'laporan_realisasi' => $laporan_realisasi
            ];
        }

        // Ambil data kelompok untuk subtotal (tingkat 1)
        $kelompok = $this->db
            ->select('kode, nm_rek, kd_akun_u')
            ->where('kode REGEXP', '^[0-9]\\.$')
            ->order_by('kode', 'asc')
            ->get('rekening')
            ->result();

        $subtotals = [];
        foreach ($kelompok as $k) {
            $prefix = rtrim($k->kode, '.');
            
            $sub_debet = 0;
            $sub_kredit = 0;
            $sub_laporan = 0;
            
            foreach ($result as $r) {
                if (strpos($r['kode'], $prefix) === 0) {
                    $sub_debet += $r['debet'];
                    $sub_kredit += $r['kredit'];
                    $sub_laporan += $r['laporan_realisasi'];
                }
            }

            $subtotals[] = [
                'kode'              => $k->kode,
                'nama'              => strtoupper($k->nm_rek),
                'saldo_awal'        => 0,
                'debet'             => $sub_debet,
                'kredit'            => $sub_kredit,
                'laporan_realisasi' => $sub_laporan
            ];
        }

        echo json_encode([
            'data'      => $result,
            'subtotals' => $subtotals
        ]);
    }
}