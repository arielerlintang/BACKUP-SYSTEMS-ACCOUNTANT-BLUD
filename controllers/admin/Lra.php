<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lra extends CI_Controller {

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
        $this->load->view("admin/lra_dev");
        $this->load->view("admin/footer");
    }

    // ===============================
    // GET DATA UNTUK CLIENT-SIDE
    // ===============================
    public function get_data()
    {
        // Ambil rekening untuk LRA (agregat level 3-4)
        $rekening = $this->db
            ->select('kode, nm_rek, kd_akun_u, kd_akun_k, saldo_n')
            ->where('(kode LIKE "4.%" OR kode LIKE "5.%" OR kode LIKE "6.%" OR kode LIKE "7.%")')
            ->where('kode !=', '')
            ->order_by('kode', 'asc')
            ->get('rekening')
            ->result();

        // Ambil transaksi
        $transaksi = $this->db
            ->select('kode_debet, jumlah_debet, kode_kredit, jumlah_kredit')
            ->get('transaksi')
            ->result();

        // Hitung saldo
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

            // Realisasi berdasarkan jenis akun
            $realisasi = 0;
            if (strpos($kode, '4.') === 0) {
                // Pendapatan: Kredit - Debet
                $realisasi = $kredit_total - $debet_total;
            } else if (strpos($kode, '5.') === 0) {
                // Belanja: Debet - Kredit
                $realisasi = $debet_total - $kredit_total;
            } else if (strpos($kode, '6.') === 0 || strpos($kode, '7.') === 0) {
                // Pembiayaan
                $realisasi = $kredit_total - $debet_total;
            }

            $anggaran = 0; // bisa ditambahkan dari field lain

            $result[] = [
                'kode'      => $kode,
                'nama'      => $r->nm_rek,
                'anggaran'  => $anggaran,
                'realisasi' => $realisasi,
                'persen'    => $anggaran > 0 ? ($realisasi / $anggaran * 100) : 0
            ];
        }

        // Hitung summary
        $total_pendapatan_anggaran = 0;
        $total_pendapatan_realisasi = 0;
        $total_belanja_anggaran = 0;
        $total_belanja_realisasi = 0;
        $total_pembiayaan_penerimaan = 0;
        $total_pembiayaan_pengeluaran = 0;

        foreach ($result as $r) {
            if (strpos($r['kode'], '4.') === 0) {
                $total_pendapatan_anggaran += $r['anggaran'];
                $total_pendapatan_realisasi += $r['realisasi'];
            } else if (strpos($r['kode'], '5.') === 0) {
                $total_belanja_anggaran += $r['anggaran'];
                $total_belanja_realisasi += $r['realisasi'];
            } else if (strpos($r['kode'], '6.') === 0) {
                $total_pembiayaan_penerimaan += $r['realisasi'];
            } else if (strpos($r['kode'], '7.') === 0) {
                $total_pembiayaan_pengeluaran += $r['realisasi'];
            }
        }

        $surplus = $total_pendapatan_realisasi - $total_belanja_realisasi;
        $silpa = $surplus + $total_pembiayaan_penerimaan - $total_pembiayaan_pengeluaran;

        echo json_encode([
            'data' => $result,
            'summary' => [
                'pendapatan_anggaran'       => $total_pendapatan_anggaran,
                'pendapatan_realisasi'      => $total_pendapatan_realisasi,
                'belanja_anggaran'          => $total_belanja_anggaran,
                'belanja_realisasi'         => $total_belanja_realisasi,
                'surplus_defisit'           => $surplus,
                'pembiayaan_penerimaan'     => $total_pembiayaan_penerimaan,
                'pembiayaan_pengeluaran'    => $total_pembiayaan_pengeluaran,
                'silpa'                     => $silpa
            ]
        ]);
    }

    // ===============================
    // EXPORT TO EXCEL
    // ===============================
    public function export_excel()
    {
        // Bisa tambahkan fungsi export menggunakan PHPExcel/PhpSpreadsheet
        // Untuk sementara redirect ke index
        redirect('admin/lra');
    }
}