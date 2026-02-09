
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Laporan Rinci</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Laporan Rinci</li>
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

    <!-- TABEL LAPORAN RINCI -->
    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tblLaporanRinci" class="table table-bordered table-striped table-sm" width="100%">
            <thead>
              <tr>
                <th>No Rekening</th>
                <th>Nama Rekening</th>
                <th class="text-end">Saldo Awal / Anggaran</th>
                <th class="text-center">Jurnal</th>
                <th class="text-center" colspan="2">Laporan Realisasi</th>
              </tr>
              <tr>
                <th colspan="4"></th>
                <th class="text-end">Debet</th>
                <th class="text-end">Kredit</th>
              </tr>
            </thead>
            <tbody>
              <!-- KEWAJIBAN -->
              <tr>
                <td>2.1.01.01.01.0001</td>
                <td>Utang Taspen</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.02.01.0001</td>
                <td>Utang Iuran Jaminan Kesehatan</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.03.01.0001</td>
                <td>Utang Iuran Jaminan Kecelakaan Kerja</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.04.01.0001</td>
                <td>Utang Iuran Jaminan Kematian</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.05.01.0001</td>
                <td>Utang PPh 21</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.05.02.0001</td>
                <td>Utang PPh 22</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.05.03.0001</td>
                <td>Utang PPh 23</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.05.04.0001</td>
                <td>Utang PPh 25</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.06.01.0001</td>
                <td>Utang PPN Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.07.01.0001</td>
                <td>Utang Taperum</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.08.01.0001</td>
                <td>Utang Iuran Wajib Pegawai</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td>2.1.01.09.01.0001</td>
                <td>Utang Pajak Daerah</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr class="table-secondary fw-bold">
                <td colspan="2">2. KEWAJIBAN</td>
                <td class="text-end">0.00</td>
                <td class="text-center">-</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- PERUBAHAN SAL -->
              <tr>
                <td>3.1.02.05.01.0001</td>
                <td>Perubahan SAL</td>
                <td class="text-end">7,500,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">6,250,000.00</td>
              </tr>
              <tr>
                <td>3.1.02.06.01.0001</td>
                <td>SILPA tahun Lalu</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
              </tr>
              <tr>
                <td></td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
                <td class="text-end">(5,000,000.00)</td>
              </tr>
              <tr class="table-secondary fw-bold">
                <td colspan="2">3. Perubahan SAL</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">7,500,000.00</td>
                <td class="text-end">6,250,000.00</td>
              </tr>

              <!-- PENDAPATAN BLUD -->
              <tr>
                <td>4.1.04.16.01.0001</td>
                <td>Pendapatan BLUD Pendapatan Diklat & Pelatihan</td>
                <td class="text-end">1,000,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.01.0002</td>
                <td>Pendapatan BLUD Pendapatan hasil kerja sama</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.01.0003</td>
                <td>Pendapatan BLUD Pendapatan hasil kerja sama lainya</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0001</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien Umum</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0002</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien Jamkeskot / P2KM</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0003</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien BPJS Kesehatan</td>
                <td class="text-end">10,000,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">2,500,000.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0004</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien BPJS Ketenaga Kerjaan</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0005</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien Jasa Raharja</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.02.0006</td>
                <td>Pendapatan BLUD dari Jasa Layanan dari Pasien Kerjasama</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.05.0001</td>
                <td>Pendapatan dari entitas akuntansi/entitas pelaporan</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0001</td>
                <td>Pendapatan BLUD dari Pendapatan Bunga Bank</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0002</td>
                <td>Pendapatan BLUD dari Pendapatan Parkir</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0003</td>
                <td>Pendapatan BLUD dari Pendapatan sewa</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0004</td>
                <td>Pendapatan BLUD dari Pendapatan Sampah Medis</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0005</td>
                <td>Pendapatan BLUD dari Pendapatan Sangsi</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.04.16.06.0006</td>
                <td>Pendapatan BLUD dari Pendapatan Lain - Lain</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.05.01.01.0001</td>
                <td>Pendapatan APBD</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.1.05.01.02.0001</td>
                <td>Pendapatan APBN</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.2.01.01.01.0001</td>
                <td>Dana Transfer Umum-Dana Bagi Hasil (DBH)</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0001</td>
                <td>Pendapatan Hibah dari Pemerintah Pusat</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0002</td>
                <td>Pendapatan Hibah dari Pemerintah Daerah Lainnya</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0003</td>
                <td>Pendapatan Hibah dari Kelompok Masyarakat Dalam Negeri/Perorangan dalam Negeri</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0004</td>
                <td>Pendapatan Hibah dari Badan/Lembaga/Organisasi Dalam Negeri</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0005</td>
                <td>Pendapatan Hibah dari Badan/Lembaga/Organisasi Luar Negeri</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0006</td>
                <td>Pendapatan Hibah dari Lembaga/Organisasi Swasta Dalam Negeri</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0007</td>
                <td>Pendapatan Hibah dari Lembaga/Organisasi Swasta Luar Negeri</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td>4.3.01.01.01.0008</td>
                <td>Sumbangan Pihak Ketiga/Sejenis</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="table-primary fw-bold">
                <td colspan="4" class="text-end">JUMLAH</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-end">1,250,000.00</td>
              </tr>
              <tr class="table-warning fw-bold">
                <td colspan="4" class="text-end">Surplus / Defisit</td>
                <td colspan="2" class="text-end">1,250,000.00</td>
              </tr>
              <tr class="table-success fw-bold">
                <td colspan="4" class="text-end">SISA LEBIH PEMBIAYAAN ANGGARAN</td>
                <td colspan="2" class="text-end">6,250,000.00</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>