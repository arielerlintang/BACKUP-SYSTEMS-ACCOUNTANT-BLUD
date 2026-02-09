<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Rekening</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Rekening</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <!-- TOMBOL TAMBAH -->
    <div class="mb-2">
      <button id="btnTambah" class="btn btn-success btn-sm">
        + Tambah Rekening
      </button>
    </div>

    <!-- TABEL -->
    <div class="card">
      <div class="card-body">
        <table id="tblRekening" class="table table-bordered table-striped" width="100%">
          <thead>
            <tr>
              <th>No Urut</th>
              <th>Kode</th>
              <th>Nama Rekening</th>
              <th>Akun Utama</th>
              <th>Akun Kelompok</th>
              <th>Akun Jenis</th>
              <th>Saldo</th>
              <th>Posting</th>
              <th>Jurnal</th>
              <th nowrap>Aksi</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>

  </div>
</div>

<!-- =========================
     MODAL FORM
========================= -->
<div class="modal fade" id="modalRekening" tabindex="-1" data-bs-focus="false">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="formTitle">Tambah Rekening</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form id="formRekening">
        <div class="modal-body">

          <input type="hidden" name="id_rekening" id="id_rekening">

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>No Urut</label>
              <input type="text" class="form-control" name="no_urut" id="no_urut">
            </div>
            <div class="col-md-3 mb-3">
              <label>Kode</label>
              <input type="text" class="form-control" name="kode" id="kode">
            </div>
            <div class="col-md-6 mb-3">
              <label>Nama Rekening</label>
              <input type="text" class="form-control" name="nm_rek" id="nm_rek">
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Kode Akun Utama</label>
              <input type="text" class="form-control" name="kd_akun_u" id="kd_akun_u">
            </div>
            <div class="col-md-3 mb-3">
              <label>Nama Akun Utama</label>
              <input type="text" class="form-control" name="nm_akun_u" id="nm_akun_u">
            </div>
            <div class="col-md-3 mb-3">
              <label>Kode Akun Kelompok</label>
              <input type="text" class="form-control" name="kd_akun_k" id="kd_akun_k">
            </div>
            <div class="col-md-3 mb-3">
              <label>Nama Akun Kelompok</label>
              <input type="text" class="form-control" name="nm_akun_k" id="nm_akun_k">
            </div>
          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Kode Akun Jenis</label>
              <input type="text" class="form-control" name="kd_akun_j" id="kd_akun_j">
            </div>
            <div class="col-md-3 mb-3">
              <label>Nama Akun Jenis</label>
              <input type="text" class="form-control" name="nm_akun_j" id="nm_akun_j">
            </div>
            <div class="col-md-3 mb-3">
              <label>Saldo Normal</label>
              <select class="form-control" name="saldo_n" id="saldo_n">
                <option value="">- pilih -</option>
                <option value="Db">Db</option>
                <option value="Cr">Cr</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <label>Posting</label>
              <input type="text" class="form-control" name="post_r" id="post_r">
            </div>
          </div>

          <div class="row">
            <div class="col-md-3 mb-3">
              <label>Jurnal</label>
              <input type="text" class="form-control" name="jurnal" id="jurnal">
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
            Batal
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- =========================
     CSS & JS
========================= -->
<link rel="stylesheet"
      href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- WAJIB -->

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){

  var modal = new bootstrap.Modal(document.getElementById('modalRekening'), {
      backdrop: 'static',
      keyboard: false
  });

  // ===============================
  // DATATABLE
  // ===============================
  var table = $("#tblRekening").DataTable({
      processing: true,
      serverSide: true,
      ajax: "<?= base_url('admin/rekening/get_data') ?>",
      order: []
  });

  // ===============================
  // TAMBAH
  // ===============================
  $("#btnTambah").on("click", function(){
      resetForm();
      $("#formTitle").text("Tambah Rekening");
      modal.show();
  });

  // ===============================
  // SUBMIT
  // ===============================
  $("#formRekening").on("submit", function(e){
      e.preventDefault();

      var id  = $("#id_rekening").val();
      var url = id
          ? "<?= base_url('admin/rekening/update') ?>"
          : "<?= base_url('admin/rekening/save') ?>";

      $.post(url, $(this).serialize(), function(res){
          if(res.status){
              table.ajax.reload(null, false);
              modal.hide();
          }
      }, "json");
  });

  function resetForm(){
      $("#formRekening")[0].reset();
      $("#id_rekening").val("");
  }

  // ===============================
  // EDIT
  // ===============================
  $("#tblRekening").on("click", ".btnEdit", function(){
      var id = $(this).data("id");

      $.getJSON("<?= base_url('admin/rekening/get_detail/') ?>" + id, function(res){
          $.each(res, function(key, val){
              $("#" + key).val(val);
          });
          $("#formTitle").text("Edit Rekening");
          modal.show();
      });
  });

  // ===============================
  // DELETE
  // ===============================
  $("#tblRekening").on("click", ".btnDelete", function(){
      if (!confirm("Hapus rekening ini?")) return;

      var id = $(this).data("id");
      $.getJSON("<?= base_url('admin/rekening/delete/') ?>" + id, function(res){
          if(res.status){
              table.ajax.reload(null, false);
          }
      });
  });

  // ===============================
  // RESET SAAT MODAL TUTUP
  // ===============================
  $('#modalRekening').on('hidden.bs.modal', function () {
      resetForm();
      $("#formTitle").text("Tambah Rekening");
  });

});
</script>
