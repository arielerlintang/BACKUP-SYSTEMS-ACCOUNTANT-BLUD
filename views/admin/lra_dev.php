<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Laporan Realisasi Anggaran</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">LRA</li>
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

    <!-- LAPORAN REALISASI ANGGARAN -->
    <div class="card">
      <div class="card-body">
        <!-- HEADER LAPORAN -->
        <div class="text-center mb-4">
          <h5 class="mb-0 fw-bold">PEMERINTAH XXXXXXXXXXXXX</h5>
          <h5 class="mb-0 fw-bold">RSD XXXXXXXXXXXXXXXX</h5>
          <h6 class="mt-3 fw-bold">LAPORAN REALISASI ANGGARAN</h6>
          <p class="mb-0">UNTUK PERIODE YANG BERAKHIR 31 DESEMBER 2025 DAN 31 DESEMBER 2024</p>
          <p class="fst-italic">(Dalam Rupiah)</p>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="table-responsive">
          <table id="tblLRA" class="table table-bordered table-sm" width="100%">
            <thead class="table-light">
              <tr>
                <th class="text-center" width="3%">No</th>
                <th class="text-center" width="12%">KODE REK</th>
                <th class="text-center" width="30%">U R A I A N</th>
                <th class="text-center" width="10%">Kode Akun</th>
                <th class="text-center text-end" width="12%">ANGGARAN</th>
                <th class="text-center text-end" width="12%">REALISASI<br>31 DESEMBER 2025</th>
                <th class="text-center" width="8%">%</th>
                <th class="text-center text-end" width="13%">REALISASI<br>31 DESEMBER 2024</th>
              </tr>
            </thead>
            <tbody>
              <!-- PENDAPATAN -->
              <tr class="table-secondary fw-bold">
                <td class="text-center">1</td>
                <td>4.</td>
                <td>PENDAPATAN</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr>
                <td class="text-center">2</td>
                <td>4.1.1.</td>
                <td>Pendapatan jasa Layanan dari masyarakat</td>
                <td>4.1.04.16.02.</td>
                <td class="text-end">10,000,000.00</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-center">25.00%</td>
                <td class="text-end">33,255,034,752.00</td>
              </tr>
              <tr>
                <td class="text-center">3</td>
                <td>4.2.1.</td>
                <td>Pendapatan jasa layanan dari entitas akuntansi/entitas pelaporan</td>
                <td>4.1.04.16.05.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">4</td>
                <td>4.3.1.</td>
                <td>Pendapatan hasil kerja sama</td>
                <td>4.1.04.16.01.</td>
                <td class="text-end">1,000,000.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">0.00%</td>
                <td class="text-end">1,052,253,300.00</td>
              </tr>
              <tr>
                <td class="text-center">5</td>
                <td>4.4.1.</td>
                <td>Pendapatan hibah</td>
                <td>4.3.01.01.01.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">3,465,499,626.00</td>
              </tr>
              <tr>
                <td class="text-center">6</td>
                <td>4.5.1.</td>
                <td>Pendapatan usaha lainnya</td>
                <td>4.1.04.16.06.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">7</td>
                <td>4.6.1.</td>
                <td>Pendapatan APBD / APBN</td>
                <td>4.1.05.01.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">279,417,812.43</td>
              </tr>
              <tr class="table-primary fw-bold">
                <td class="text-center">8</td>
                <td colspan="3">JUMLAH PENDAPATAN</td>
                <td class="text-end">11,000,000.00</td>
                <td class="text-end">2,500,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">38,052,205,490.43</td>
              </tr>

              <!-- BELANJA -->
              <tr class="table-secondary fw-bold">
                <td class="text-center">9</td>
                <td>5.</td>
                <td>BELANJA</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr class="fw-bold">
                <td class="text-center">10</td>
                <td>5.1.</td>
                <td>BELANJA OPERASI</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr>
                <td class="text-center">11</td>
                <td>5.1.1.</td>
                <td>Belanja Pegawai</td>
                <td>5.1.01.</td>
                <td class="text-end">11,000,000.00</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center">11.36%</td>
                <td class="text-end">17,709,771,621.00</td>
              </tr>
              <tr>
                <td class="text-center">12</td>
                <td>5.1.2.</td>
                <td>Belanja Barang</td>
                <td>5.1.02.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">38,999,826,130.00</td>
              </tr>
              <tr>
                <td class="text-center">13</td>
                <td>5.1.3.</td>
                <td>Belanja Bunga</td>
                <td>5.1.03.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">14</td>
                <td></td>
                <td>Belanja Lain-lain</td>
                <td></td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">28,515,564.09</td>
              </tr>
              <tr class="table-info">
                <td class="text-center">15</td>
                <td colspan="3">Jumlah Belanja Operasi</td>
                <td class="text-end">11,000,000.00</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">56,738,113,315.09</td>
              </tr>

              <!-- BELANJA MODAL -->
              <tr class="fw-bold">
                <td class="text-center">16</td>
                <td>5.2.</td>
                <td>BELANJA MODAL</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr>
                <td class="text-center">17</td>
                <td>5.2.1.</td>
                <td>Belanja Tanah</td>
                <td>5.2.01.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">18</td>
                <td>5.2.2.</td>
                <td>Belanja Peralatan dan Mesin</td>
                <td>5.2.02.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">7,553,209,163.00</td>
              </tr>
              <tr>
                <td class="text-center">19</td>
                <td>5.2.4.</td>
                <td>Belanja Gedung dan Bangunan</td>
                <td>5.2.03.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">20</td>
                <td>5.2.3.</td>
                <td>Belanja Jalan, Irigasi dan Jaringan</td>
                <td>5.2.04.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">112,010,500.00</td>
              </tr>
              <tr>
                <td class="text-center">21</td>
                <td>5.2.5.</td>
                <td>Belanja Aset Tetap Lainnya</td>
                <td>5.2.05.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">22</td>
                <td>5.2.6.</td>
                <td>Belanja Aset Lainnya</td>
                <td>5.2.06.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info">
                <td class="text-center">23</td>
                <td colspan="3">Jumlah Belanja Modal</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">7,665,219,663.00</td>
              </tr>

              <!-- TOTAL BELANJA -->
              <tr class="table-primary fw-bold">
                <td class="text-center">24</td>
                <td colspan="3">JUMLAH BELANJA</td>
                <td class="text-end">11,000,000.00</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">64,403,332,978.09</td>
              </tr>

              <!-- SURPLUS/DEFISIT -->
              <tr class="table-warning fw-bold">
                <td class="text-center">25</td>
                <td colspan="3">SURPLUS/DEFISIT</td>
                <td class="text-end">0.00</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">(26,351,127,487.66)</td>
              </tr>

              <!-- PEMBIAYAAN -->
              <tr class="table-secondary fw-bold">
                <td class="text-center">26</td>
                <td>7.</td>
                <td>PEMBIAYAAN</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr class="fw-bold">
                <td class="text-center">27</td>
                <td>7.1.</td>
                <td>PENERIMAAN PEMBIAYAAN</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr>
                <td class="text-center">28</td>
                <td>7.1.1.</td>
                <td>Penerimaan Pinjaman</td>
                <td>6.1.04.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">29</td>
                <td>7.1.2.</td>
                <td>Penerimaan dari Investasi</td>
                <td>6.1.05.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">30</td>
                <td></td>
                <td>Penerimaan Kembali Pinjaman kepada Pihak Lain</td>
                <td>6.1.06.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">31</td>
                <td></td>
                <td>Penerimaan Pembiayaan dari SILPA tahun Lalu</td>
                <td>3.1.02.06.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info">
                <td class="text-center">32</td>
                <td colspan="3">Jumlah Penerimaan Pembiayaan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- PENGELUARAN PEMBIAYAAN -->
              <tr class="fw-bold">
                <td class="text-center">33</td>
                <td>7.2.</td>
                <td>PENGELUARAN PEMBIAYAAN</td>
                <td></td>
                <td class="text-end"></td>
                <td class="text-end"></td>
                <td class="text-center"></td>
                <td class="text-end"></td>
              </tr>
              <tr>
                <td class="text-center">34</td>
                <td>7.2.1.</td>
                <td>Pembayaran Pokok Pinjaman</td>
                <td>6.2.03.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">35</td>
                <td>7.2.2.</td>
                <td>Pengeluaran Penyertaan Modal</td>
                <td>6.2.02.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">36</td>
                <td></td>
                <td>Pemberian Pinjaman Kepada Pihak Lain</td>
                <td>6.2.04.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr>
                <td class="text-center">37</td>
                <td></td>
                <td>Penyetoran Ke Kas Daerah</td>
                <td>6.2.01.</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center">#DIV/0!</td>
                <td class="text-end">0.00</td>
              </tr>
              <tr class="table-info">
                <td class="text-center">38</td>
                <td colspan="3">Jumlah Pengeluaran Pembiayaan</td>
                <td class="text-end">0.00</td>
                <td class="text-end">0.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- PEMBIAYAAN NETO -->
              <tr class="table-primary fw-bold">
                <td class="text-center">39</td>
                <td colspan="3">PEMBIAYAAN NETO</td>
                <td class="text-end">0.00</td>
                <td class="text-end">5,000,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">0.00</td>
              </tr>

              <!-- SILPA -->
              <tr class="table-success fw-bold">
                <td class="text-center">40</td>
                <td colspan="3">SISA LEBIH PEMBIAYAAN ANGGARAN</td>
                <td class="text-end">0.00</td>
                <td class="text-end">6,250,000.00</td>
                <td class="text-center"></td>
                <td class="text-end">(26,351,127,487.66)</td>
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
  // Inisialisasi DataTables
  $('#tblLRA').DataTable({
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