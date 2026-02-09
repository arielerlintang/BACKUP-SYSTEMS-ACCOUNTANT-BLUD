<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Laporan Realisasi Anggaran (LRA)</h4>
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

    <div class="card">
      <div class="card-header">
        <button class="btn btn-success btn-sm" onclick="window.print()">
          <i class="bi bi-printer"></i> Cetak
        </button>
        <button class="btn btn-primary btn-sm" onclick="exportExcel()">
          <i class="bi bi-file-earmark-excel"></i> Export Excel
        </button>
      </div>
      <div class="card-body">
        
        <!-- HEADER LAPORAN -->
        <div class="text-center mb-4">
          <h5 class="fw-bold">PEMERINTAH DAERAH XXXXX</h5>
          <h6 class="fw-bold">RSUD XXXXXX</h6>
          <h5 class="fw-bold mt-3">LAPORAN REALISASI ANGGARAN</h5>
          <p>UNTUK PERIODE YANG BERAKHIR 31 DESEMBER <?= date('Y') ?> DAN 31 DESEMBER <?= date('Y')-1 ?></p>
          <p class="text-end"><small>(Dalam Rupiah)</small></p>
        </div>

        <!-- TABEL LAPORAN -->
        <div class="table-responsive">
          <table class="table table-bordered table-sm" style="font-size: 11px;">
            <thead class="table-light">
              <tr>
                <th width="50">No</th>
                <th width="100">KODE REK</th>
                <th>U R A I A N</th>
                <th width="120">Kode Akun</th>
                <th width="130">ANGGARAN</th>
                <th width="130">REALISASI<br>31 DESEMBER <?= date('Y') ?></th>
                <th width="80">%</th>
                <th width="130">REALISASI<br>31 DESEMBER <?= date('Y')-1 ?></th>
              </tr>
            </thead>
            <tbody id="bodyLra">
              <tr>
                <td colspan="8" class="text-center">Loading...</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- SUMMARY SECTION -->
        <div class="table-responsive mt-4">
          <table class="table table-bordered table-sm" style="font-size: 11px;">
            <tbody>
              <tr class="table-primary fw-bold">
                <td width="200">JUMLAH PENDAPATAN</td>
                <td class="text-end" id="sumPendapatanAnggaran">0.00</td>
                <td class="text-end" id="sumPendapatanRealisasi">0.00</td>
              </tr>
              <tr class="table-danger fw-bold">
                <td>JUMLAH BELANJA</td>
                <td class="text-end" id="sumBelanjaAnggaran">0.00</td>
                <td class="text-end" id="sumBelanjaRealisasi">0.00</td>
              </tr>
              <tr class="table-success fw-bold">
                <td>SURPLUS / DEFISIT</td>
                <td class="text-end" id="sumSurplusAnggaran">0.00</td>
                <td class="text-end" id="sumSurplusRealisasi">0.00</td>
              </tr>
              <tr><td colspan="3"></td></tr>
              <tr class="table-info fw-bold">
                <td>PEMBIAYAAN PENERIMAAN</td>
                <td class="text-end">-</td>
                <td class="text-end" id="sumPenerimaan">0.00</td>
              </tr>
              <tr class="table-warning fw-bold">
                <td>PEMBIAYAAN PENGELUARAN</td>
                <td class="text-end">-</td>
                <td class="text-end" id="sumPengeluaran">0.00</td>
              </tr>
              <tr class="table-secondary fw-bold">
                <td>SISA LEBIH PEMBIAYAAN ANGGARAN (SILPA)</td>
                <td class="text-end">-</td>
                <td class="text-end" id="sumSilpa">0.00</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(function(){

  function formatNumber(num) {
    if (num === 0 || num === null) return '-';
    return parseFloat(num).toLocaleString('id-ID', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function loadData() {
    $.getJSON("<?= base_url('admin/lra/get_data') ?>", function(res){
      var html = '';
      var data = res.data;
      var summary = res.summary;

      var no = 1;

      // Pisahkan data per kategori
      var pendapatan = data.filter(d => d.kode.startsWith('4.'));
      var belanja = data.filter(d => d.kode.startsWith('5.'));
      var pembiayaan_penerimaan = data.filter(d => d.kode.startsWith('6.'));
      var pembiayaan_pengeluaran = data.filter(d => d.kode.startsWith('7.'));

      // === PENDAPATAN ===
      if (pendapatan.length > 0) {
        html += '<tr class="table-primary fw-bold">';
        html += '<td>' + no++ + '</td>';
        html += '<td>4.</td>';
        html += '<td>PENDAPATAN</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        pendapatan.forEach(function(item){
          html += '<tr>';
          html += '<td>' + no++ + '</td>';
          html += '<td>' + item.kode.substring(0, 10) + '</td>'; // trim panjang kode
          html += '<td>' + item.nama + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td class="text-end">' + formatNumber(item.anggaran) + '</td>';
          html += '<td class="text-end">' + formatNumber(item.realisasi) + '</td>';
          html += '<td class="text-end">' + (item.persen > 0 ? item.persen.toFixed(2) : '-') + '</td>';
          html += '<td class="text-end">-</td>'; // realisasi tahun lalu
          html += '</tr>';
        });

        html += '<tr class="fw-bold">';
        html += '<td>' + no++ + '</td>';
        html += '<td></td>';
        html += '<td>JUMLAH PENDAPATAN</td>';
        html += '<td></td>';
        html += '<td class="text-end">' + formatNumber(summary.pendapatan_anggaran) + '</td>';
        html += '<td class="text-end">' + formatNumber(summary.pendapatan_realisasi) + '</td>';
        html += '<td class="text-end">-</td>';
        html += '<td class="text-end">-</td>';
        html += '</tr>';
        html += '<tr><td colspan="8"></td></tr>';
      }

      // === BELANJA ===
      if (belanja.length > 0) {
        html += '<tr class="table-danger fw-bold">';
        html += '<td>' + no++ + '</td>';
        html += '<td>5.</td>';
        html += '<td>BELANJA</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        // Sub-header BELANJA OPERASI
        html += '<tr class="table-warning">';
        html += '<td>' + no++ + '</td>';
        html += '<td>5.1.</td>';
        html += '<td>BELANJA OPERASI</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        belanja.forEach(function(item){
          html += '<tr>';
          html += '<td>' + no++ + '</td>';
          html += '<td>' + item.kode.substring(0, 10) + '</td>';
          html += '<td>' + item.nama + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td class="text-end">' + formatNumber(item.anggaran) + '</td>';
          html += '<td class="text-end">' + formatNumber(item.realisasi) + '</td>';
          html += '<td class="text-end">' + (item.persen > 0 ? item.persen.toFixed(2) : '-') + '</td>';
          html += '<td class="text-end">-</td>';
          html += '</tr>';
        });

        html += '<tr class="fw-bold">';
        html += '<td>' + no++ + '</td>';
        html += '<td></td>';
        html += '<td>JUMLAH BELANJA</td>';
        html += '<td></td>';
        html += '<td class="text-end">' + formatNumber(summary.belanja_anggaran) + '</td>';
        html += '<td class="text-end">' + formatNumber(summary.belanja_realisasi) + '</td>';
        html += '<td class="text-end">-</td>';
        html += '<td class="text-end">-</td>';
        html += '</tr>';
        html += '<tr><td colspan="8"></td></tr>';
      }

      // === SURPLUS/DEFISIT ===
      html += '<tr class="table-success fw-bold">';
      html += '<td>' + no++ + '</td>';
      html += '<td></td>';
      html += '<td>SURPLUS/DEFISIT</td>';
      html += '<td></td>';
      html += '<td class="text-end">' + formatNumber(summary.pendapatan_anggaran - summary.belanja_anggaran) + '</td>';
      html += '<td class="text-end">' + formatNumber(summary.surplus_defisit) + '</td>';
      html += '<td class="text-end">-</td>';
      html += '<td class="text-end">-</td>';
      html += '</tr>';
      html += '<tr><td colspan="8"></td></tr>';

      // === PEMBIAYAAN ===
      if (pembiayaan_penerimaan.length > 0 || pembiayaan_pengeluaran.length > 0) {
        html += '<tr class="table-info fw-bold">';
        html += '<td>' + no++ + '</td>';
        html += '<td>7.</td>';
        html += '<td>PEMBIAYAAN</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        html += '<tr class="fw-bold">';
        html += '<td></td>';
        html += '<td></td>';
        html += '<td>PENERIMAAN</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        pembiayaan_penerimaan.forEach(function(item){
          html += '<tr>';
          html += '<td>' + no++ + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td>' + item.nama + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td class="text-end">' + formatNumber(item.anggaran) + '</td>';
          html += '<td class="text-end">' + formatNumber(item.realisasi) + '</td>';
          html += '<td class="text-end">-</td>';
          html += '<td class="text-end">-</td>';
          html += '</tr>';
        });

        html += '<tr class="fw-bold">';
        html += '<td></td>';
        html += '<td></td>';
        html += '<td>PENGELUARAN</td>';
        html += '<td colspan="5"></td>';
        html += '</tr>';

        pembiayaan_pengeluaran.forEach(function(item){
          html += '<tr>';
          html += '<td>' + no++ + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td>' + item.nama + '</td>';
          html += '<td>' + item.kode + '</td>';
          html += '<td class="text-end">' + formatNumber(item.anggaran) + '</td>';
          html += '<td class="text-end">' + formatNumber(item.realisasi) + '</td>';
          html += '<td class="text-end">-</td>';
          html += '<td class="text-end">-</td>';
          html += '</tr>';
        });
      }

      $("#bodyLra").html(html);

      // Update summary
      $("#sumPendapatanAnggaran").text(formatNumber(summary.pendapatan_anggaran));
      $("#sumPendapatanRealisasi").text(formatNumber(summary.pendapatan_realisasi));
      $("#sumBelanjaAnggaran").text(formatNumber(summary.belanja_anggaran));
      $("#sumBelanjaRealisasi").text(formatNumber(summary.belanja_realisasi));
      $("#sumSurplusAnggaran").text(formatNumber(summary.pendapatan_anggaran - summary.belanja_anggaran));
      $("#sumSurplusRealisasi").text(formatNumber(summary.surplus_defisit));
      $("#sumPenerimaan").text(formatNumber(summary.pembiayaan_penerimaan));
      $("#sumPengeluaran").text(formatNumber(summary.pembiayaan_pengeluaran));
      $("#sumSilpa").text(formatNumber(summary.silpa));
    });
  }

  loadData();

});

function exportExcel() {
  window.location.href = "<?= base_url('admin/lra/export_excel') ?>";
}
</script>

<style>
@media print {
  .card-header, .breadcrumb, .app-content-header {
    display: none;
  }
}
</style>