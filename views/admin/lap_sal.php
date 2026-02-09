<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Laporan Perubahan Saldo Anggaran Lebih</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Laporan SAL</li>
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

    <!-- LAPORAN PERUBAHAN SAL -->
    <div class="card">
      <div class="card-body">
        <!-- HEADER LAPORAN -->
        <div class="text-center mb-4">
          <h5 class="mb-0 fw-bold">PEMERINTAH XXXXXXXXXXXXX</h5>
          <h5 class="mb-0 fw-bold">RSD XXXXXXXXXXXXXXXX</h5>
          <h6 class="mt-3 fw-bold">LAPORAN PERUBAHAN SALDO ANGGARAN LEBIH</h6>
          <p class="mb-0">UNTUK PERIODE YANG BERAKHIR 31 DESEMBER 2025 DAN 31 DESEMBER 2024</p>
          <p class="fst-italic">(Dalam Rupiah)</p>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="table-responsive">
          <table id="tblSAL" class="table table-bordered table-sm" width="100%">
            <thead class="table-light">
              <tr>
                <th class="text-center" width="5%">NO</th>
                <th class="text-center" width="60%">URAIAN</th>
                <th class="text-center text-end" width="17.5%">31 DESEMBER 2025</th>
                <th class="text-center text-end" width="17.5%">2024</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="text-center">1</td>
                <td>Saldo Anggaran Lebih Awal</td>
                <td class="text-end">10,000,000.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td class="text-center">2</td>
                <td>Penggunaan SAL</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
              </tr>
              <tr class="table-info fw-bold">
                <td class="text-center"></td>
                <td>Sub Total ( 1-2 )</td>
                <td class="text-end">10,000,000.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td class="text-center">3</td>
                <td>Sisa Lebih/Kurang Pembiayaan Anggaran (SiLPA/SiKPA)</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr class="fw-bold">
                <td class="text-center"></td>
                <td>Penyesuaian Transaksi BLUD dengan BUD :</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td class="text-center">4</td>
                <td>Penyetoran Surplus BLUD ke Kas Daerah</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
              </tr>
              <tr class="table-info fw-bold">
                <td class="text-center"></td>
                <td>Sub Total ( 3+4+5 )</td>
                <td class="text-end">11,250,000.00</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td class="text-center"></td>
                <td>Koreksi Kesalahan Pembukuan Tahun Sebelumnya</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
              </tr>
              <tr>
                <td class="text-center"></td>
                <td>Lain-lain</td>
                <td class="text-end">-</td>
                <td class="text-end">-</td>
              </tr>
              <tr class="table-success fw-bold">
                <td class="text-center"></td>
                <td>SALDO ANGGARAN LEBIH AKHIR (5+6+7)</td>
                <td class="text-end">11,250,000.00</td>
                <td class="text-end">10,000,000.00</td>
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
  $('#tblSAL').DataTable({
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