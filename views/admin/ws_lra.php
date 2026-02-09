<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Worksheet LRA (WS_LRA)</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">WS LRA</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table id="tblWsLra" class="table table-bordered table-sm" style="font-size: 12px;">
            <thead class="table-light">
              <tr>
                <th>NO REKENING</th>
                <th>NAMA REKENING</th>
                <th>Anggaran</th>
                <th>Laporan Realisasi</th>
              </tr>
            </thead>
            <tbody id="bodyWsLra">
              <tr>
                <td colspan="4" class="text-center">Loading...</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="table-primary fw-bold">
                <td colspan="2">TOTAL PENDAPATAN</td>
                <td class="text-end" id="footPendapatanAnggaran">0.00</td>
                <td class="text-end" id="footPendapatanRealisasi">0.00</td>
              </tr>
              <tr><td colspan="4"></td></tr>
              <tr class="table-danger fw-bold">
                <td colspan="2">TOTAL BELANJA</td>
                <td class="text-end" id="footBelanjaAnggaran">0.00</td>
                <td class="text-end" id="footBelanjaRealisasi">0.00</td>
              </tr>
              <tr><td colspan="4"></td></tr>
              <tr class="table-success fw-bold">
                <td colspan="2">SURPLUS / DEFISIT</td>
                <td class="text-end" id="footSurplusAnggaran">0.00</td>
                <td class="text-end" id="footSurplusRealisasi">0.00</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){

  function formatNumber(num) {
    return parseFloat(num).toLocaleString('id-ID', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function loadData() {
    $.getJSON("<?= base_url('admin/ws_lra/get_data') ?>", function(res){
      var data = res.data;
      var summary = res.summary;

      // Pisahkan Pendapatan dan Belanja
      var pendapatan = data.filter(d => d.kode.startsWith('4.'));
      var belanja = data.filter(d => d.kode.startsWith('5.'));

      // ============================================
      // PREPARE DATA ARRAY UNTUK DATATABLES
      // ============================================
      var tableData = [];

      // Section PENDAPATAN
      if (pendapatan.length > 0) {
        tableData.push([
          '<strong>4.</strong>',
          '<strong>PENDAPATAN DAERAH</strong>',
          '',
          ''
        ]);
        
        pendapatan.forEach(function(item){
          tableData.push([
            item.kode,
            item.nama,
            '<span class="text-end d-block">' + formatNumber(item.anggaran) + '</span>',
            '<span class="text-end d-block">' + formatNumber(item.laporan_realisasi) + '</span>'
          ]);
        });
        
        // Spacing
        tableData.push(['', '', '', '']);
      }

      // Section BELANJA
      if (belanja.length > 0) {
        tableData.push([
          '<strong>5.</strong>',
          '<strong>BELANJA DAERAH</strong>',
          '',
          ''
        ]);
        
        belanja.forEach(function(item){
          tableData.push([
            item.kode,
            item.nama,
            '<span class="text-end d-block">' + formatNumber(item.anggaran) + '</span>',
            '<span class="text-end d-block">' + formatNumber(item.laporan_realisasi) + '</span>'
          ]);
        });
      }

      // Update footer
      $("#footPendapatanAnggaran").text(formatNumber(summary.pendapatan_anggaran));
      $("#footPendapatanRealisasi").text(formatNumber(summary.pendapatan_realisasi));
      $("#footBelanjaAnggaran").text(formatNumber(summary.belanja_anggaran));
      $("#footBelanjaRealisasi").text(formatNumber(summary.belanja_realisasi));

      var surplusAnggaran = summary.pendapatan_anggaran - summary.belanja_anggaran;
      $("#footSurplusAnggaran").text(formatNumber(surplusAnggaran));
      $("#footSurplusRealisasi").text(formatNumber(summary.surplus_defisit));

      // ============================================
      // INISIALISASI DATATABLES DENGAN DATA ARRAY
      // ============================================
      if ($.fn.DataTable.isDataTable('#tblWsLra')) {
        $('#tblWsLra').DataTable().clear().destroy();
      }

      $("#tblWsLra").DataTable({
        "data": tableData,
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
        "pageLength": 50,
        "lengthMenu": [[25, 50, 100, -1], [25, 50, 100, "Semua"]],
        "language": {
          "lengthMenu": "Tampilkan _MENU_ data per halaman",
          "zeroRecords": "Data tidak ditemukan",
          "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
          "infoEmpty": "Tidak ada data",
          "infoFiltered": "(difilter dari _MAX_ total data)",
          "search": "Cari:",
          "paginate": {
            "first": "Pertama",
            "last": "Terakhir",
            "next": "Selanjutnya",
            "previous": "Sebelumnya"
          },
          "processing": "Memproses..."
        },
        "order": [[0, 'asc']],
        "columns": [
          { "title": "NO REKENING" },
          { "title": "NAMA REKENING" },
          { "title": "Anggaran" },
          { "title": "Laporan Realisasi" }
        ],
        "createdRow": function(row, data, dataIndex) {
          // Highlight header rows (PENDAPATAN DAERAH, BELANJA DAERAH)
          if (data[0] && data[0].indexOf('<strong>') !== -1) {
            if (data[0].indexOf('4.') !== -1) {
              $(row).addClass('table-info');
            } else if (data[0].indexOf('5.') !== -1) {
              $(row).addClass('table-warning');
            }
          }
        }
      });
    });
  }

  loadData();

});
</script>