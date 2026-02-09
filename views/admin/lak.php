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

    <!-- LAPORAN ARUS KAS -->
    <div class="card">
      <div class="card-body">
        <!-- HEADER LAPORAN -->
        <div class="text-center mb-4">
          <h5 class="mb-0 fw-bold">PEMERINTAH XXXXXXXXXXXXX</h5>
          <h5 class="mb-0 fw-bold">RSD XXXXXXXXXXXXXXXX</h5>
          <h6 class="mt-3 fw-bold">LAPORAN ARUS KAS</h6>
          <p class="mb-0">PER 31 DESEMBER 2025</p>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="table-responsive">
          <table id="tblLAK" class="table table-bordered table-sm" width="100%">
            <thead class="table-light">
              <tr>
                <th class="text-center" width="3%">NO</th>
                <th class="text-center" width="40%">URAIAN</th>
                <th class="text-center text-end" width="15%">31 DESEMBER 2025</th>
                <th class="text-center text-end" width="15%">TAHUN 2024</th>
                <th class="text-center text-end" width="15%">KENAIKAN/PENURUNAN</th>
                <th class="text-center" width="12%">%</th>
              </tr>
            </thead>
            <tbody>
              <!-- ARUS KAS DARI AKTIVITAS OPERASI -->
              <tr class="table-secondary fw-bold">
                <td></td>
                <td>Arus Kas dari Aktivitas Operasi</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              
              <!-- ARUS MASUK KAS OPERASI -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Masuk Kas</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan APBD / APBN</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan Jasa Layanan dari Masyarakat</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan jasa layanan dari entitas akuntansi/entitas pelaporan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan hasil kerja sama</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan hibah</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pendapatan Usaha Lainnya</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Masuk Kas</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KELUAR KAS OPERASI -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Keluar Kas</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Pegawai</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Barang</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Jasa</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Pemeliharaan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Belana Perjalanan Dinas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Uang dan/atau Jasa untuk Diberikan kepada Pihak Ketiga/PihakLain/Masyarakat</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Bunga</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Keluar Kas</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td></td>
                <td>Arus Kas Bersih dari Aktivitas Operasional</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KAS DARI AKTIVITAS INVESTASI -->
              <tr class="table-secondary fw-bold">
                <td></td>
                <td>Arus Kas dari Aktivitas Investasi</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>

              <!-- ARUS MASUK KAS INVESTASI -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Masuk Kas</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Penjualan atas Tanah</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penjualan atas Peralatan dan Mesin</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penjualan atas Gedung dan Bangunan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penjualan atas Jalanan, Irigasi dan Jaringan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penjualan Aset Tetap Lainnya</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penerimaan dari Investasi</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penerimaan Penjualan Investasi dalam Bentuk Sekuritas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Masuk Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KELUAR KAS INVESTASI -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Keluar Kas</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Tanah</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Peralatan dan Mesin</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Gedung dan Bangunan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Jalan, Irigasi dan Jaringan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Aset Tetap Lainnya</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Perolehan Aset Lainnya</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pengeluaran Penyertaan Modal</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pengeluaran Pembelian Investasi dalam Bentuk Sekuritas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Keluar Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td></td>
                <td>Arus Kas Bersih dari Aktivitas Investasi</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KAS DARI AKTIVITAS PENDANAAN -->
              <tr class="table-secondary fw-bold">
                <td></td>
                <td>Arus Kas dari Aktivitas Pendanaan</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>

              <!-- ARUS MASUK KAS PENDANAAN -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Masuk Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Penerimaan Pinjaman</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penerimaan Kembali Pinjaman Kepada Pihak Lain</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Masuk Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KELUAR KAS PENDANAAN -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Keluar Kas</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>
              <tr>
                <td></td>
                <td>Pembayaran Pokok Pinjaman</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pemberian Pinjaman kepada pihak lain</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penyetoran ke Kas Daerah</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Keluar Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td></td>
                <td>Arus Kas Bersih dari Aktivitas Pendanaan</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KAS DARI AKTIVITAS TRANSITORIS -->
              <tr class="table-secondary fw-bold">
                <td></td>
                <td>Arus Kas dari Aktivitas Transitoris</td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
              </tr>

              <!-- ARUS MASUK KAS TRANSITORIS -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Masuk Kas</td>
                <td class="text-end"></td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Penerimaan Perhitungan Fihak Ketiga</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Masuk Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- ARUS KELUAR KAS TRANSITORIS -->
              <tr class="fw-bold">
                <td></td>
                <td>Arus Keluar Kas</td>
                <td class="text-end"></td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr>
                <td></td>
                <td>Pengeluaran Perhitungan Fihak Ketiga</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info fw-bold">
                <td></td>
                <td>Jumlah Arus Keluar Kas</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td></td>
                <td>Arus Kas Bersih dari Aktivitas Transitoris</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>

              <!-- SALDO AKHIR -->
              <tr class="table-warning fw-bold">
                <td></td>
                <td>Kenaikan/Penurunan Kas BLU</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-info">
                <td></td>
                <td>Saldo Awal Kas Setara Kas BLU</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
              <tr class="table-success fw-bold">
                <td></td>
                <td>Saldo Akhir Kas Setara Kas BLU</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">#DIV/0!</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- FOOTER CATATAN -->
        <div class="mt-3">
          <p class="fst-italic">Lihat Catatan atas Laporan Keuangan yang merupakan bagian yang tidak terpisahkan dari laporan keuangan secara keseluruhan</p>
        </div>

        <!-- TTD -->
        <div class="row mt-5">
          <div class="col-6"></div>
          <div class="col-6 text-center">
            <p class="mb-0">Plt. Direktur RSD xxxxxxxxxxxx</p>
            <p class="mb-0">Kota xxxxxxxxxxxxxxx</p>
            <div style="height: 80px;"></div>
            <p class="mb-0 fw-bold">dr xxxxxxxxxxxxx</p>
            <p class="mb-0">NIP. Xxxxxxxxxxxxxxxxxx</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // Inisialisasi DataTables (disabled untuk format laporan formal)
  $('#tblLAK').DataTable({
    "paging": false,
    "searching": false,
    "ordering": false,
    "info": false,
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