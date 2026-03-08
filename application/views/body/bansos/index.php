
<div class="container mb-4">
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
          <form action="<?php echo site_url('Bansos/exportData')?>" id="form-filter" method="post">
            <div class="row mb-3">
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Status</label>
                <select class="form-control" id="status" name="status">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($bansosStatus as $jb){ ?>
                    <option value="<?= $jb['id']; ?>"> <?= $jb['nama']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Sumber</label>
                <select class="form-control" id="id_bansos_sumber" name="id_bansos_sumber">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($bansosSumber as $don){ ?>
                    <option value="<?= $don['id_bansos_sumber']; ?>"> <?= $don['nama_sumber']; ?></option>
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
    <div class="card-body">
      <!-- Table -->
      <div class="table-responsive text-nowrap">

        <table id='table_id' class='table table table-responsive'>

          <thead>
            <tr>
              <th>Judul</th>
              <th>Jumlah Dana</th>
              <th>Status</th>
              <th>Tanggal Pembuatan</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Judul</th>
              <th>Jumlah Dana</th>
              <th>Status</th>
              <th>Tanggal Pembuatan</th>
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
    var table_id = $('#table_id').DataTable({
      "paging": true,
      "processing":true,
      "searching": false,
      "ordering": false,
      "autoWidth": true,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('Bansos/bansosList')?>",
          "type": "POST",
          "data": function ( data ) {
            data.id_bansos_sumber = $('#id_bansos_sumber').val();
            data.status = $('#status').val();
            data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
            console.log(data);
          } 

        },
        columns: [
        { data: 'judul', name: 'judul',
        render: function(data,type,row,meta){
          var str = data;
          var res = str.substring(0,70);
          return res;
        } },
        { data: 'jumlah_dana', name: 'jumlah_dana',
        render: function(data,type,row,meta){
          var bilangan = data;

          var number_string = bilangan.toString(),
          sisa  = number_string.length % 3,
          rupiah  = number_string.substr(0, sisa),
          ribuan  = number_string.substr(sisa).match(/\d{3}/g);

          if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
          }
          return "Rp. "+rupiah; }
        },
        { data: 'nama', name: 'nama'
      },
      { data: 'created_date', name: 'created_date',
      render: function(data,type,row,meta){
        var tgl = new Date(data);
        var day = tgl.getDate();
        var year = tgl.getFullYear();
        const monthNames = ["January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
        ];
        return day+'-'+monthNames[tgl.getMonth()]+'-'+year;}
      },
      { 
        data: 'id_bansos', name: 'id_bansos', searchable: false, orderable: false,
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
  function myfunction(id_bansos) {  
    var id = id_bansos;  
    $.ajax({  
      url : "<?php echo base_url('Bansos/getDetail') ?>", 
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
