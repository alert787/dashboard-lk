
<div class="container mb-4">
  <div class="card mb-4">
    <div class="row">
      <div class="">
        <h5 class="card-header">
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#collapseFilter" aria-expanded="true" aria-controls="collapseFilter">
            <?php echo $title; ?>
            <span class="badge">Filter :</span>
          </button> 
        </h5>
      </div>
      <div class="card-body">
        <div class="collapse" id="collapseFilter" style="">
          <div class="d-grid d-sm-flex p-3 border">
            <div class="row">
              <div class="col-md-4">
                <label for="nama_pisikolog" class="form-label">Nama Pisikolog</label>
                <input type="text" class="form-control" id="nama_pisikolog" name="nama_pisikolog"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="pendidikan" class="form-label">Pendidikan</label>
                <input type="text" class="form-control" id="pendidikan" name="pendidikan"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="spesialis" class="form-label">Spesialis</label>
                <input type="text" class="form-control" id="spesialis" name="spesialis"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="pengalaman" class="form-label">Pengalaman</label>
                <input type="text" class="form-control" id="pengalaman" name="pengalaman"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>

              <div class="col-md-4">
                <label for="nama_beasiswa" class="form-label">Check Data</label>

                <button type="button" class="btn rounded-pill btn-outline-info">Lihat Perubahan</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <!-- Table -->
      <div class="table-responsive text-nowrap">

        <table id='table_jk' class='table table table-responsive'>

          <thead>
            <tr>
              <th>Nama</th>
              <th>Status</th>
              <th>Pengajuan Tanggal</th>
              <th>Daring/Luring</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Nama</th>
              <th>Status</th>
              <th>Pengajuan Tanggal</th>
              <th>Daring/Luring</th>
              <th>Detail</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
  $(function() {
    var table_jk = $('#table_jk').DataTable({
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('BimKon/jadwalkonselingList')?>",
          "type": "POST"
        },
        columns: [
        { data: 'display_name', name: 'display_name'},
        { data: 'status', name: 'status' },
        { data: 'tanggal_diajukan', name: 'tanggal_diajukan' },
        { data: 'venue', name: 'venue' },
        { 
          data: 'id_konseling', name: 'aksi', searchable: false, orderable: false,
          render: function (data, type, row, meta) {
            return `
            <div class="">
              <a href="<?php echo site_url('pisikolog/') ?>" class="btn btn-sm btn-outline-warning" title="Detail"><i class='bx bxs-folder-open'></i></i><br/>
              </a>
            </div>
            `; 

          }
        }
        ]

        //Set column definition initialisation properties.
        
        
      });
  });
</script>

