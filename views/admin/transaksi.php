<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Transaksi</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Transaksi</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <!-- TABEL TRANSAKSI -->
    <div class="card">
      <div class="card-body">
        <table id="tblTransaksi" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Uraian</th>
              <th>Debet</th>
              <th>Nominal Debet</th>
              <th>Kredit</th>
              <th>Nominal Kredit</th>
              <th>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

    <!-- FORM TAMBAH / EDIT -->
    <div class="card mt-3">
      <div class="card-header">
        <h5 id="formTitle" class="mb-0">Tambah Transaksi</h5>
      </div>
      <div class="card-body">
        <form id="formTransaksi">
          <input type="hidden" name="id_transaksi" id="id_transaksi">

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Tanggal</label>
              <input type="date" class="form-control" name="tanggal" id="tanggal" required>
            </div>
            <div class="col-md-9 mb-3">
              <label>Uraian</label>
              <input type="text" class="form-control" name="uraian" id="uraian" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Rekening Debet</label>
              <select class="form-control" name="kode_debet" id="kode_debet" style="width:100%;"></select>
              <input type="hidden" name="nama_debet" id="nama_debet">
            </div>
            <div class="col-md-6 mb-3">
              <label>Nominal Debet</label>
              <!-- DIGANTI: type="text" supaya bisa ada koma -->
              <input type="text" class="form-control" name="jumlah_debet" id="jumlah_debet" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Rekening Kredit</label>
              <select class="form-control" name="kode_kredit" id="kode_kredit" style="width:100%;"></select>
              <input type="hidden" name="nama_kredit" id="nama_kredit">
            </div>
            <div class="col-md-6 mb-3">
              <label>Nominal Kredit</label>
              <!-- DIGANTI: type="text" -->
              <input type="text" class="form-control" name="jumlah_kredit" id="jumlah_kredit" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
          <button type="button" id="btnCancel" class="btn btn-secondary">Batal</button>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- DataTables & Select2 -->
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// =============== HELPER FORMAT ANGKA ==================

// Format angka menjadi 1,234,567.89 saat diketik
function formatRupiahInput(input) {
  let value = input.value.replace(/[^0-9.]/g, "");

  if (value === "") {
      input.value = "";
      return;
  }

  let parts = value.split(".");
  let angka = parts[0];
  let desimal = parts[1] ? "." + parts[1].substring(0,2) : "";

  angka = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ",");

  input.value = angka + desimal;
}

// Kembalikan ke angka murni (string -> number)
function toNumber(str) {
  if (!str) return 0;
  // hilangkan koma pemisah ribuan
  str = str.replace(/,/g, "");
  return parseFloat(str);
}

// ======================================================
$(function(){

  // =====================================
  // DATATABLE SERVER SIDE
  // =====================================
  var table = $("#tblTransaksi").DataTable({
      processing: true,
      serverSide: true,
      ajax: "<?= base_url('admin/transaksi/get_data') ?>",
      order: []
  });

  // =====================================
  // SELECT2 AJAX REKENING
  // =====================================
  function initSelect2Rekening(selector, hiddenNamaInput) {
      $(selector).select2({
          theme: "bootstrap-5",
          placeholder: "Cari kode / nama rekening...",
          allowClear: true,
          ajax: {
              url: "<?= base_url('admin/transaksi/rekening_select2') ?>",
              dataType: 'json',
              delay: 250,
              data: function (params) {
                  return {
                      term: params.term || '',
                      page: params.page || 1
                  };
              },
              processResults: function (data, params) {
                  params.page = params.page || 1;
                  return data;
              },
              cache: true
          },
          minimumInputLength: 1,
          width: 'resolve'
      }).on('select2:select', function (e) {
          var d = e.params.data;
          $(hiddenNamaInput).val(d.nama);
      }).on('select2:clear', function () {
          $(hiddenNamaInput).val('');
      });
  }

  initSelect2Rekening("#kode_debet", "#nama_debet");
  initSelect2Rekening("#kode_kredit", "#nama_kredit");

  // =====================================
  // FORMAT SAAT KETIK NOMINAL
  // =====================================
  $("#jumlah_debet, #jumlah_kredit").on("keyup", function(){
      formatRupiahInput(this);
  });

  // =====================================
  // SUBMIT FORM (SAVE / UPDATE)
  // =====================================
  $("#formTransaksi").on("submit", function(e){
      e.preventDefault();

      // sebelum kirim: ubah tampilan "1,000,000" -> "1000000"
      var debetAsli  = toNumber($("#jumlah_debet").val());
      var kreditAsli = toNumber($("#jumlah_kredit").val());

      // set ke nilai murni dulu untuk dikirim
      $("#jumlah_debet").val(debetAsli);
      $("#jumlah_kredit").val(kreditAsli);

      var id  = $("#id_transaksi").val();
      var url = id
          ? "<?= base_url('admin/transaksi/update') ?>"
          : "<?= base_url('admin/transaksi/save') ?>";

      var formData = $(this).serialize();

      $.post(url, formData, function(res){
          if (res.status) {
              table.ajax.reload(null, false);
              resetForm();
              
          }
      }, 'json')
      .always(function(){
    // Jika sedang EDIT, balikan format angka.
    // Jika sedang TAMBAH (id_transaksi kosong), biarkan resetForm() yang mengosongkan input.
    if ($("#id_transaksi").val()) {
        $("#jumlah_debet").val(
            debetAsli ? debetAsli.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") : ""
        );
        $("#jumlah_kredit").val(
            kreditAsli ? kreditAsli.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") : ""
        );
    }
});

  });

  function resetForm(){
      $("#formTransaksi")[0].reset();
      $("#id_transaksi").val("");
      $("#kode_debet").val(null).trigger('change');
      $("#kode_kredit").val(null).trigger('change');
      $("#nama_debet").val("");
      $("#nama_kredit").val("");
      $("#formTitle").text("Tambah Transaksi");
  }

  $("#btnCancel").on("click", function(){
      resetForm();
  });

  // =====================================
  // EDIT
  // =====================================
  $("#tblTransaksi").on("click", ".btnEdit", function(){
      var id = $(this).data("id");

      $.getJSON("<?= base_url('admin/transaksi/get_detail/') ?>" + id, function(res){
          $("#id_transaksi").val(res.id_transaksi);
          $("#tanggal").val(res.tanggal);
          $("#uraian").val(res.uraian);
          $("#nama_debet").val(res.nama_debet);
          $("#nama_kredit").val(res.nama_kredit);

          // jumlah dari server masih polos (mis: 1000000 atau 1000000.00)
          if (res.jumlah_debet !== null) {
              var jd = res.jumlah_debet.toString().replace(/,/g,"");
              $("#jumlah_debet").val(jd);
              formatRupiahInput(document.getElementById("jumlah_debet"));
          }
          if (res.jumlah_kredit !== null) {
              var jk = res.jumlah_kredit.toString().replace(/,/g,"");
              $("#jumlah_kredit").val(jk);
              formatRupiahInput(document.getElementById("jumlah_kredit"));
          }

          // set select2 debet
          var optDebet = new Option(
              res.kode_debet + " - " + res.nama_debet,
              res.kode_debet,
              true,
              true
          );
          $("#kode_debet").append(optDebet).trigger('change');

          // set select2 kredit
          var optKredit = new Option(
              res.kode_kredit + " - " + res.nama_kredit,
              res.kode_kredit,
              true,
              true
          );
          $("#kode_kredit").append(optKredit).trigger('change');

          $("#formTitle").text("Edit Transaksi");
      });
  });

  // =====================================
  // DELETE
  // =====================================
  $("#tblTransaksi").on("click", ".btnDelete", function(){
      if (!confirm("Hapus transaksi ini?")) return;

      var id = $(this).data("id");
      $.getJSON("<?= base_url('admin/transaksi/delete/') ?>" + id, function(res){
          if(res.status){
              table.ajax.reload(null, false);
          }
      });
  });

});
</script>
