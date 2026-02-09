<div class="app-content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h4>Buku Besar Belanja</h4>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Buku Besar Belanja</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    
    <!-- FILTER PERIODE & AKUN -->
    <div class="card mb-3">
      <div class="card-body">
        <form id="formFilter">
          <div class="row">
            <div class="col-md-3 mb-2">
              <label>Periode Dari</label>
              <input type="date" class="form-control" name="periode_dari" id="periode_dari" value="2025-01-01">
            </div>
            <div class="col-md-3 mb-2">
              <label>Periode Sampai</label>
              <input type="date" class="form-control" name="periode_sampai" id="periode_sampai" value="2025-12-31">
            </div>
            <div class="col-md-4 mb-2">
              <label>Pilih Akun</label>
              <select class="form-control" name="no_akun" id="no_akun" style="width:100%;"></select>
            </div>
            <div class="col-md-2 mb-2">
              <label>&nbsp;</label>
              <button type="submit" class="btn btn-primary btn-block w-100">Tampilkan</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- HEADER BUKU BESAR -->
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col-md-8">
            <h5 class="mb-1">RSD xxxxxxxxxxxxxxxx</h5>
            <h6 class="mb-0">PERIODE : Januari s.d Desember 2025</h6>
          </div>
        </div>
      </div>
      <div class="card-body">
        <!-- INFO AKUN -->
        <div class="row mb-3">
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <td width="120"><strong>No Akun</strong></td>
                <td width="10">:</td>
                <td>5.1.01.01.01.0001</td>
              </tr>
              <tr>
                <td><strong>Nama Akun</strong></td>
                <td>:</td>
                <td>Belanja Gaji Pokok PNS</td>
              </tr>
            </table>
          </div>
          <div class="col-md-6">
            <table class="table table-sm table-borderless">
              <tr>
                <td width="150"><strong>Anggaran</strong></td>
                <td width="10">:</td>
                <td class="text-end">11,000,000.00</td>
              </tr>
              <tr>
                <td><strong>Realisasi Belanja</strong></td>
                <td>:</td>
                <td class="text-end">1,250,000.00</td>
              </tr>
              <tr>
                <td><strong>Sisa Anggaran</strong></td>
                <td>:</td>
                <td class="text-end"><strong>9,750,000.00</strong></td>
              </tr>
            </table>
          </div>
        </div>

        <!-- TABEL MUTASI -->
        <div class="table-responsive">
          <table class="table table-bordered table-striped table-sm">
            <thead class="table-light">
              <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Ref</th>
                <th class="text-end">Debet</th>
                <th class="text-end">Kredit</th>
                <th class="text-end">Sisa Anggaran</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>-</td>
                <td>Saldo Awal</td>
                <td>-</td>
                <td class="text-end">11,000,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">11,000,000.00</td>
              </tr>
              <tr>
                <td>01/01/2025</td>
                <td>Belanja Gaji PNS an.xxxx</td>
                <td>-</td>
                <td class="text-end">1,250,000.00</td>
                <td class="text-end">-</td>
                <td class="text-end">9,750,000.00</td>
              </tr>
            </tbody>
            <tfoot class="table-secondary">
              <tr>
                <th colspan="3" class="text-center">JUMLAH</th>
                <th class="text-end">1,250,000.00</th>
                <th class="text-end">-</th>
                <th class="text-end">9,750,000.00</th>
              </tr>
            </tfoot>
          </table>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="mt-3">
          <button class="btn btn-success btn-sm">
            <i class="fas fa-print"></i> Cetak
          </button>
          <button class="btn btn-primary btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
          </button>
        </div>
      </div>
    </div>

  </div>
</div>