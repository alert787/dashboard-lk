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
          <form action="<?php echo site_url('Beasiswa/exportData/'.$this->uri->segment(3)).'/'.$this->uri->segment(4).'/Beasiswa'?>" id="form-filter" method="post">
            <div class="row mb-3">
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Jenis Beasiswa</label>
                <select class="form-control" id="id_jenis_beasiswa" name="id_jenis_beasiswa">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($jenisBeasiswa as $jb){ ?>
                    <option value="<?= $jb['id']; ?>"> <?= $jb['jenis_beasiswa']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Nama Doantur</label>
                <select class="form-control" id="id_donatur" name="id_donatur">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($donatur as $don){ ?>
                    <option value="<?= $don['id_donatur']; ?>"> <?= $don['nama_donatur']; ?></option>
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
      <?php       echo include APPPATH.'third_party/PHPExcel.php';
 ?>
      <table id='table_id' class='table table table-responsive'>

        <thead>
          <tr>
            <th>Nama Beasiswa</th>
            <th>Donatur</th>
            <th>Tanggal</th>
            <th>Detail</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
          <tr>
            <th>Nama Beasiswa</th>
            <th>Donatur</th>
            <th>Tanggal</th>
            <th>Detail</th>
          </tr>
        </tfoot>

      </table>
    </div>
  </div>
</div>

<script>
  $(function() {
    var table_id = $('#table_id').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "autoWidth": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('Beasiswa/beasiswaList/'.$this->uri->segment(3)."/".$this->uri->segment(4))?>",
          "type": "POST",
          "data": function ( data ) {
            data.id_jenis_beasiswa = $('#id_jenis_beasiswa').val();
            data.id_donatur = $('#id_donatur').val();
            data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
            console.log(data);
          } 
        },
        columns: [
        { data: 'nama_beasiswa', name: 'nama_beasiswa',
        "render": function(data,row,full,meta){
          var str = data;
          var res = str.substring(0,50);
          return res; } 
        },
        { data: 'nama_donatur', name: 'nama_donatur',
        "render": function(data,row,full,meta){
          var str = data;
          var res = str.substring(0,50);
          return res; }
        },
        { data: 'tgl_input', name: 'tgl_input',searchable:false,orderable:false, "render" : function (data,type,full,meta){
          var tgl = new Date(data);
          var day = tgl.getDate();
          var year = tgl.getFullYear();
          const monthNames = ["January", "February", "March", "April", "May", "June",
          "July", "August", "September", "October", "November", "December"
          ];
          return day+'-'+monthNames[tgl.getMonth()]+'-'+year;
        } },
        {  data: 'id_beasiswa', name: 'id_beasiswa', searchable: false, orderable: false,
        "render": function ( data, type, full, meta ) {
          return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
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
  function myfunction(id_beasiswa) {  
    var id = id_beasiswa;  
    $.ajax({  
      url : "<?php echo base_url('beasiswa/getDetail') ?>", 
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
