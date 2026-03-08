<div class="container">
  <div class="accordion mb-4" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
          Filter : 
        </button>
      </h2>
      <div id="accordionOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample" style="">
        <div class="accordion-body">
          <small>Silahkan Isi Data sesuai yang akan difilter</small>
          <form action="<?php echo site_url('Beasiswa/exportData/'.$this->uri->segment(3)).'/Permohonan Beasiswa'?>" id="form-filter" method="post">
            <div class="row mb-3">
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Status</label>
                <select class="form-control" id="id_status" name="id_status">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($status as $sb){ ?>
                    <option value="<?= $sb['id']; ?>"> <?= $sb['status']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal"  aria-describedby="defaultFormControlHelp">
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" aria-describedby="defaultFormControlHelp">
              </div>
              <div class="col" style="padding-top:10px" align="right">
                <button type="button" class="btn rounded-pill btn-outline-warning" id="btn-reset">Reset</button>
                <button type="button" class="btn rounded-pill btn-outline-primary" id="btn-filter">Check</button>
								<button type="submit" name="export" class="btn rounded-pill btn-label-primary" ><i class='bx bxs-download'></i> Export</button>
              </div> 
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>


  <div class="card">
    <!-- Table -->
    <div class="card-body">
      <table id='table_id' class='table table table-responsive'>

        <thead>
          <tr>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Fakultas</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Detail</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
          <tr>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Fakultas</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Detail</th>
          </tr>
        </tfoot>

      </table>
    </div>
  </div>
</div>

<script>
  $(function() {
    var tahun = <?php echo $this->uri->segment(3); ?>;
    var table_id = $('#table_id').DataTable({
      "paging": true,
      "processing": true,
      "searching": true,
      "ordering": true,
      "autoWidth": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('beasiswa/PermohonanList/'.$this->uri->segment(3))?>",
          "type": "POST",
          "data": function ( data ) {
            data.id_status = $('#id_status').val();
            data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
            console.log(data);
          } 
        },
        columns: [
        { data: 'display_name', name: 'display_name'},
        { data: 'nama_prodi', name: 'nama_prodi'},
        { data: 'nama_fakultas', name: 'nama_fakultas'},
        { data: 'prioritas_ke', name: 'prioritas_ke'},
        { data: 'status', name: 'status'},
        {  data: 'id_permohonan', name: 'id_permohonan', searchable: false, orderable: false,
        "render": function ( data, type, full, meta ) {
          return '<button onclick="detailPermohonan('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
        }
      }
      ]

        //Set column definition initialisation properties.
        
        
      });

    $('#btn-filter').click(function(){ //button filter event click
        table_id.ajax.reload();  //just reload table
      });
      $('#btn-reset').click(function(){ //button reset event click
        $('#form-filter')[0].reset();
        table_id.ajax.reload();  //just reload table
      });
    });
  function detailPermohonan(id_permohonan) {  
    var id = id_permohonan;  
    $.ajax({  
      url : "<?php echo base_url('Beasiswa/getPermohonanDetail') ?>", 
      type:"POST",  
      data:{id:id},  
      success:function(data){
            //alert(data);  
            $('#your_modal_detail').html(data);  
            $('#dataModal').modal("show");  
          }  
        }); 
  }
</script>
<!-- Modal -->
<div class="modal fade" id="dataModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="modal-body" id="your_modal_detail">  

        </div> 
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
