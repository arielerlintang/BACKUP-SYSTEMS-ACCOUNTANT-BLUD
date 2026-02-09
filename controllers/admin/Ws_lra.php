<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ws_lra extends CI_Controller {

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
        $this->load->view("admin/ws_lra_dev");
        $this->load->view("admin/footer");
    }

    // ===============================
    // GET DATA UNTUK CLIENT-SIDE
    // ===============================
    public function get_data()
    {
        // Ambil rekening Pendapatan (4.x) dan Belanja (5.x) 
        // dengan tingkat 3-4 (untuk LRA biasanya agregat)
        $rekening = $this->db
            ->select('kode, nm_rek, kd_akun_u, saldo_n')
            ->where('(kode LIKE "4.%" OR kode LIKE "5.%")')
            ->where('kode !=', '')
            ->order_by('kode', 'asc')
            ->get('rekening')
            ->result();

        // Ambil transaksi
        $transaksi = $this->db
            ->select('kode_debet, jumlah_debet, kode_kredit, jumlah_kredit')
            ->get('transaksi')
            ->result();

        // Hitung debet dan kredit per prefix
        $saldo_debet = [];
        $saldo_kredit = [];
        
        foreach ($transaksi as $t) {
            if (!isset($saldo_debet[$t->kode_debet])) {
                $saldo_debet[$t->kode_debet] = 0;
            }
            $saldo_debet[$t->kode_debet] += floatval($t->jumlah_debet);

            if (!isset($saldo_kredit[$t->kode_kredit])) {
                $saldo_kredit[$t->kode_kredit] = 0;
            }
            $saldo_kredit[$t->kode_kredit] += floatval($t->jumlah_kredit);
        }

        $result = [];
        foreach ($rekening as $r) {
            $kode = $r->kode;
            $prefix = rtrim($kode, '.');
            
            // Hitung realisasi untuk kode ini (wildcard match)
            $debet_total = 0;
            $kredit_total = 0;
            
            foreach ($saldo_debet as $kd => $jml) {
                if (strpos($kd, $prefix) === 0) {
                    $debet_total += $jml;
                }
            }
            
            foreach ($saldo_kredit as $kk => $jml) {
                if (strpos($kk, $prefix) === 0) {
                    $kredit_total += $jml;
                }
            }

            // Untuk Pendapatan (4.x): Kredit - Debet
            // Untuk Belanja (5.x): Debet - Kredit
            $laporan_realisasi = 0;
            if (strpos($kode, '4.') === 0) {
                $laporan_realisasi = $kredit_total - $debet_total;
            } else if (strpos($kode, '5.') === 0) {
                $laporan_realisasi = $debet_total - $kredit_total;
            }

            // Anggaran bisa diambil dari field saldo_n atau field khusus
            // Untuk demo, pakai 0 atau hardcode sesuai kebutuhan
            $anggaran = 0; // bisa ditambahkan logika ambil dari tabel lain

            $result[] = [
                'kode'              => $kode,
                'nama'              => $r->nm_rek,
                'anggaran'          => $anggaran,
                'laporan_realisasi' => $laporan_realisasi
            ];
        }

        // Hitung subtotal Pendapatan dan Belanja
        $total_pendapatan_anggaran = 0;
        $total_pendapatan_realisasi = 0;
        $total_belanja_anggaran = 0;
        $total_belanja_realisasi = 0;

        foreach ($result as $r) {
            if (strpos($r['kode'], '4.') === 0) {
                $total_pendapatan_anggaran += $r['anggaran'];
                $total_pendapatan_realisasi += $r['laporan_realisasi'];
            } else if (strpos($r['kode'], '5.') === 0) {
                $total_belanja_anggaran += $r['anggaran'];
                $total_belanja_realisasi += $r['laporan_realisasi'];
            }
        }

        echo json_encode([
            'data' => $result,
            'summary' => [
                'pendapatan_anggaran'  => $total_pendapatan_anggaran,
                'pendapatan_realisasi' => $total_pendapatan_realisasi,
                'belanja_anggaran'     => $total_belanja_anggaran,
                'belanja_realisasi'    => $total_belanja_realisasi,
                'surplus_defisit'      => $total_pendapatan_realisasi - $total_belanja_realisasi
            ]
        ]);
    }
}