<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Worksheet Rinci (WS_RINCI)</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">WS Rinci</li>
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
          <table id="tblWsRinci" class="table table-bordered table-sm" style="font-size: 12px;">
            <thead class="table-light">
              <tr>
                <th>NO REKENING</th>
                <th>NAMA REKENING</th>
                <th>Saldo Awal / Anggaran</th>
                <th>JURNAL<br>DEBET</th>
                <th>JURNAL<br>KREDIT</th>
                <th>Laporan Realisasi</th>
              </tr>
            </thead>
            <tbody id="bodyWsRinci">
              <tr>
                <td colspan="6" class="text-center">Loading...</td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="table-secondary fw-bold">
                <td colspan="2">JUMLAH</td>
                <td class="text-end" id="footSaldoAwal">0.00</td>
                <td class="text-end" id="footDebet">0.00</td>
                <td class="text-end" id="footKredit">0.00</td>
                <td class="text-end" id="footLaporan">0.00</td>
              </tr>
              <tr class="table-info fw-bold">
                <td colspan="2">Surplus / Defisit</td>
                <td class="text-end" id="footSurplus">0.00</td>
                <td colspan="3"></td>
              </tr>
              <tr class="table-warning fw-bold">
                <td colspan="2">SISA LEBIH PEMBIAYAAN ANGGARAN</td>
                <td class="text-end" id="footSilpa">0.00</td>
                <td colspan="3"></td>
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
    $.getJSON("<?= base_url('admin/ws_rinci/get_data') ?>", function(res){
      var data = res.data;
      var subtotals = res.subtotals;

      var currentKelompok = '';
      
      var totalSaldoAwal = 0;
      var totalDebet = 0;
      var totalKredit = 0;
      var totalLaporan = 0;

      // ============================================
      // PREPARE DATA ARRAY UNTUK DATATABLES
      // ============================================
      var tableData = [];

      // Grouping berdasarkan kelompok (angka pertama dari kode)
      data.forEach(function(item){
        var kelompok = item.kode.substring(0,1);
        
        // Jika kelompok baru, tampilkan subtotal kelompok sebelumnya
        if (currentKelompok !== '' && currentKelompok !== kelompok) {
          // Cari subtotal untuk kelompok sebelumnya
          var st = subtotals.find(s => s.kode === currentKelompok + '.');
          if (st) {
            tableData.push([
              '<strong>' + st.kode + '</strong>',
              '<strong>' + st.nama + '</strong>',
              '<strong class="text-end d-block">' + formatNumber(st.saldo_awal) + '</strong>',
              '<strong class="text-end d-block">' + formatNumber(st.debet) + '</strong>',
              '<strong class="text-end d-block">' + formatNumber(st.kredit) + '</strong>',
              '<strong class="text-end d-block">' + formatNumber(st.laporan_realisasi) + '</strong>'
            ]);
            // Spacing row
            tableData.push(['', '', '', '', '', '']);
          }
        }
        
        currentKelompok = kelompok;

        // Detail row
        tableData.push([
          item.kode,
          item.nama,
          '<span class="text-end d-block">' + formatNumber(item.saldo_awal) + '</span>',
          '<span class="text-end d-block">' + formatNumber(item.debet) + '</span>',
          '<span class="text-end d-block">' + formatNumber(item.kredit) + '</span>',
          '<span class="text-end d-block">' + formatNumber(item.laporan_realisasi) + '</span>'
        ]);

        totalSaldoAwal += parseFloat(item.saldo_awal);
        totalDebet += parseFloat(item.debet);
        totalKredit += parseFloat(item.kredit);
        totalLaporan += parseFloat(item.laporan_realisasi);
      });

      // Subtotal terakhir
      if (currentKelompok !== '') {
        var st = subtotals.find(s => s.kode === currentKelompok + '.');
        if (st) {
          tableData.push([
            '<strong>' + st.kode + '</strong>',
            '<strong>' + st.nama + '</strong>',
            '<strong class="text-end d-block">' + formatNumber(st.saldo_awal) + '</strong>',
            '<strong class="text-end d-block">' + formatNumber(st.debet) + '</strong>',
            '<strong class="text-end d-block">' + formatNumber(st.kredit) + '</strong>',
            '<strong class="text-end d-block">' + formatNumber(st.laporan_realisasi) + '</strong>'
          ]);
        }
      }

      // Update footer
      $("#footSaldoAwal").text(formatNumber(totalSaldoAwal));
      $("#footDebet").text(formatNumber(totalDebet));
      $("#footKredit").text(formatNumber(totalKredit));
      $("#footLaporan").text(formatNumber(totalLaporan));

      // Surplus/Defisit = Total Laporan Realisasi
      var surplus = totalLaporan;
      $("#footSurplus").text(formatNumber(surplus));

      // SILPA = bisa di-custom sesuai logic bisnis
      $("#footSilpa").text(formatNumber(surplus));

      // ============================================
      // INISIALISASI DATATABLES DENGAN DATA ARRAY
      // ============================================
      if ($.fn.DataTable.isDataTable('#tblWsRinci')) {
        $('#tblWsRinci').DataTable().clear().destroy();
      }

      $("#tblWsRinci").DataTable({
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
          { "title": "Saldo Awal / Anggaran" },
          { "title": "JURNAL DEBET" },
          { "title": "JURNAL KREDIT" },
          { "title": "Laporan Realisasi" }
        ],
        "createdRow": function(row, data, dataIndex) {
          // Highlight subtotal rows
          if (data[0] && data[0].indexOf('<strong>') !== -1) {
            $(row).addClass('table-warning');
          }
        }
      });
    });
  }

  loadData();

});
</script>