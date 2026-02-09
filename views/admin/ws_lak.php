<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Laporan Arus Kas</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Laporan Arus Kas</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <!-- TOMBOL AKSI -->
    <div class="mb-2">
      <button id="btnExport" class="btn btn-primary btn-sm">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
      </button>
      <button id="btnPrint" class="btn btn-secondary btn-sm">
        <i class="bi bi-printer"></i> Cetak
      </button>
    </div>

    <!-- TABEL LAPORAN ARUS KAS -->
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tblLAK" class="table table-bordered table-striped table-sm" width="100%">
            <thead>
              <tr>
                <th>No Rekening</th>
                <th>Nama Rekening</th>
                <th class="text-center" colspan="3">Laporan Realisasi</th>
              </tr>
              <tr>
                <th></th>
                <th></th>
                <th class="text-end">Masuk</th>
                <th class="text-end">Keluar</th>
                <th class="text-end">Saldo</th>
              </tr>
            </thead>
            <tbody>
              <!-- KEWAJIBAN -->
              <tr>
                <td>2.1.01.01.01.0001.</td>
                <td>Utang Taspen</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.02.01.0001.</td>
                <td>Utang Iuran Jaminan Kesehatan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.03.01.0001.</td>
                <td>Utang Iuran Jaminan Kecelakaan Kerja</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.04.01.0001.</td>
                <td>Utang Iuran Jaminan Kematian</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.05.01.0001.</td>
                <td>Utang PPh 21</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.05.02.0001.</td>
                <td>Utang PPh 22</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.05.03.0001.</td>
                <td>Utang PPh 23</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.05.04.0001.</td>
                <td>Utang PPh 25</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.06.01.0001.</td>
                <td>Utang PPN Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.07.01.0001.</td>
                <td>Utang Taperum</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.08.01.0001.</td>
                <td>Utang Iuran Wajib Pegawai</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>2.1.01.09.01.0001.</td>
                <td>Utang Pajak Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-secondary fw-bold">
                <td>2.</td>
                <td>KEWAJIBAN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- PENDAPATAN -->
              <tr>
                <td>4.1.04.16.01.</td>
                <td>Pendapatan BLUD dari Hasil Kerjasama</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.</td>
                <td>Pendapatan BLUD dari Jasa Layanan</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">2,500,000.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.05.</td>
                <td>Pendapatan dari entitas akuntansi/entitas pelaporan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.</td>
                <td>Pendapatan BLUD dari Lain-Lain Pendapatan BLUD yang Sah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.05.01.01.</td>
                <td>Pendapatan APBD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.05.01.02.</td>
                <td>Pendapatan APBN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.2.01.01.01.</td>
                <td>Pendapatan Transfer Pemerintah Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.</td>
                <td>Pendapatan Hibah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td>4.</td>
                <td>PENDAPATAN DAERAH</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">2,500,000.00</td>
              </tr>

              <!-- BELANJA PEGAWAI -->
              <tr>
                <td>5.1.01.01.</td>
                <td>Belanja Gaji dan Tunjangan ASN</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">1,250,000.00</td>
              </tr>
              <tr>
                <td>5.1.01.02.</td>
                <td>Belanja Tambahan Penghasilan ASN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.03.</td>
                <td>Tambahan Penghasilan berdasarkan Pertimbangan Objektif Lainnya ASN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.04.</td>
                <td>Belanja Gaji dan Tunjangan DPRD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.05.</td>
                <td>Belanja Gaji dan Tunjangan KDH/WKDH</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.06.</td>
                <td>Belanja Penerimaan Lainnya Pimpinan DPRDserta KDH/WKDH</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.08.</td>
                <td>Belanja Gaji dan Tunjangan Perangkat Lembaga Wali Nanggroe</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.88.</td>
                <td>Belanja Pegawai BOS</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.89.</td>
                <td>Belanja Pegawai BOSP</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.01.99.</td>
                <td>Belanja Pegawai BLUD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.01.</td>
                <td>Belanja Pegawai</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">1,250,000.00</td>
              </tr>

              <!-- BELANJA BARANG DAN JASA -->
              <tr>
                <td>5.1.02.01.</td>
                <td>Belanja Barang</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.02.</td>
                <td>Belanja Jasa</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.03.</td>
                <td>Belanja Pemeliharaan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.04.</td>
                <td>Belana Perjalanan Dinas</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.05.</td>
                <td>Belanja Uang dan/atau Jasa untuk Diberikan kepada Pihak Ketiga/PihakLain/Masyarakat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.88.</td>
                <td>Belanja Barang dan Jasa BOS</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.89.</td>
                <td>Belanja Barang dan Jasa BOSP</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.90.</td>
                <td>Belanja Barang dan Jasa BOK Puskesmas</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.02.99.</td>
                <td>Belanja Barang dan Jasa BLUD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.02.</td>
                <td>Belanja Barang dan Jasa</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA BUNGA -->
              <tr>
                <td>5.1.03.01.</td>
                <td>Belanja Bunga Utang Pinjaman kepada Pemerintah Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.03.02.</td>
                <td>Belanja Bunga Utang Pinjaman kepada Pemerintah Daerah Lain</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.03.03.</td>
                <td>Belanja Bunga Utang Pinjaman kepada Lembaga Keuangan Bank (LKB)</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.03.04.</td>
                <td>Belanja Bunga Utang Pinjaman kepadaLembaga Keuangan Bukan Bank (LKBB)</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.03.05.</td>
                <td>Belanja Bunga Utang Kepada Masyarakat (Obligasi)</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.03.06.</td>
                <td>Belanja Bunga Utang Pinjaman melalui BLUD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.03.</td>
                <td>Belanja Bunga</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA SUBSIDI -->
              <tr>
                <td>5.1.04.01.</td>
                <td>Belanja Subsidi kepada BUMN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.04.02.</td>
                <td>Belanja Subsidi kepada BUMD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.04.03.</td>
                <td>Belanja Subsidi kepada Badan Usaha Milik Swasta</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.04.04.</td>
                <td>Belanja Subsidi kepada Koperasi</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.04.</td>
                <td>Belanja Subsidi</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA HIBAH -->
              <tr>
                <td>5.1.05.01.</td>
                <td>Belanja Hibah kepada Pemerintah Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.02.</td>
                <td>Belanja Hibah kepada Pemerintah Daerah Lainnya</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.03.</td>
                <td>Belanja Hibah kepada BUMN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.04.</td>
                <td>Belanja Hibah kepada BUMD</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.05.</td>
                <td>Belanja Hibah kepada Badan, Lembaga, Organisasi Kemasyarakatan yangBerbadan Hukum Indonesia</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.06.</td>
                <td>Belanja Hibah Dana BOS</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.07.</td>
                <td>Belanja Hibah Bantuan Keuangan kepada Partai Politik</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.05.08.</td>
                <td>Belanja Hibah Dana BOSP</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.05.</td>
                <td>Belanja Hibah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA BANTUAN SOSIAL -->
              <tr>
                <td>5.1.06.01.</td>
                <td>Belanja Bantuan Sosial kepada Individu</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.06.02.</td>
                <td>Belanja Bantuan Sosial kepada Keluarga</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.06.03.</td>
                <td>Belanja Bantuan Sosial kepada KelompokMasyarakat</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.1.06.04.</td>
                <td>Belanja Bantuan Sosial kepada Lembaga NonPemerintahan (Bidang Pendidikan, Keagamaan dan Bidang Lainnya)</td>
                <td class="text-end">0.00</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.1.06.</td>
                <td>Belanja Bantuan Sosial</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA MODAL -->
              <tr>
                <td>5.2.01.</td>
                <td>Belanja Modal Tanah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.2.02.</td>
                <td>Belanja Modal Peralatan dan Mesin</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.2.03.</td>
                <td>Belanja Modal Gedung dan Bangunan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.2.04.</td>
                <td>Belanja Modal Jalan, Jaringan, dan Irigasi</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.2.05.</td>
                <td>Belanja Modal Aset Tetap Lainnya</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.2.06.</td>
                <td>Belanja Modal Aset Lainnya</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.2.</td>
                <td>BELANJA MODAL</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA TIDAK TERDUGA -->
              <tr>
                <td>5.3.01.</td>
                <td>Belanja Tidak Terduga</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.3.</td>
                <td>BELANJA TIDAK TERDUGA</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- BELANJA TRANSFER -->
              <tr>
                <td>5.4.01.</td>
                <td>Belanja Bagi Hasil</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>5.4.02.</td>
                <td>Belanja Bantuan Keuangan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>5.4.</td>
                <td>BELANJA TRANSFER</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- TOTAL BELANJA DAERAH -->
              <tr class="table-primary fw-bold">
                <td>5.</td>
                <td>BELANJA DAERAH</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">1,250,000.00</td>
              </tr>

              <!-- PENERIMAAN PEMBIAYAAN -->
              <tr>
                <td>6.1.04.</td>
                <td>Penerimaan Pinjaman Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>6.1.05.</td>
                <td>Penerimaan Kembali Pemberian Pinjaman Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>6.1.06.</td>
                <td>Penerimaan Pembiayaan Lainnya Sesuai dengan Ketentuan Peraturan Perundang- Undangan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>3.1.02.06.</td>
                <td>SILPA tahun Lalu</td>
                <td class="text-end">5,000,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>6.1.</td>
                <td>PENERIMAAN PEMBIAYAAN</td>
                <td class="text-end">5,000,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
              </tr>

              <!-- PENGELUARAN PEMBIAYAAN -->
              <tr>
                <td>6.2.01.</td>
                <td>Penyetoran Ke Kas Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>6.2.02.</td>
                <td>Penyertaan Modal Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>6.2.03.</td>
                <td>Pembayaran Cicilan Pokok Utang yang JatuhTempo</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>6.2.04.</td>
                <td>Pemberian Pinjaman Kepada Pihak Lain</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td>6.2.</td>
                <td>PENGELUARAN PEMBIAYAAN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- TOTAL PEMBIAYAAN -->
              <tr class="table-success fw-bold">
                <td>6.</td>
                <td>TOTAL PEMBIAYAAN</td>
                <td class="text-end">6,250,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-end">6,250,000.00</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Inisialisasi DataTables
  $('#tblLAK').DataTable({
    "paging": true,
    "pageLength": 50,
    "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "Semua"]],
    "searching": true,
    "ordering": true,
    "info": true,
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
    }
  });

  // Event Handler Export Excel
  $('#btnExport').on('click', function() {
    alert('Fungsi export excel akan diimplementasikan');
  });

  // Event Handler Print
  $('#btnPrint').on('click', function() {
    window.print();
  });
});
</script>