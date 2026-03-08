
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
          <div class="d-grid d-sm-flex p-2 border">
					<form action="<?php echo site_url('KarirITB/exportData/'.$this->uri->segment(3)).'/Employer'?>" id="form-filter" method="post">
            <div class="row">
              <div class="col">
                <label for="nama_beasiswa" class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal"  aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col">
                <label for="nama_beasiswa" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col">
               <label for="titian_karir_employer" class="form-label">Titian Karir ITB</label>
               <select id='sel_titian_karir_employer' class="form-control" name="titian_karir_employer">
                 <option>Pilih Data</option>
                 <option value="0">Tidak</option>
                 <option value="1">Ya</option>
               </select>
               <div id="defaultFormControlHelp" class="form-text">
                We'll never share your details with anyone else.
              </div>
            </div>
            <div class="mt-4">
              <button type="button" class="btn rounded-pill btn-outline-info" id="btn-filter">Lihat Perubahan</button>
              <button type="button" class="btn rounded-pill btn-outline-danger" id="btn-reset">Reset</button>
							<button type="submit" name="export" class="btn rounded-pill btn-label-primary" ><i class='bx bxs-download'></i> Export</button>
            </div>
          </form>


        </div>
      </div>
    </div>
  </div>
</div>
</div>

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

<div class="card">
  <div class="card-body">
    <!-- Table -->
    <div class="table-responsive text-nowrap">

      <table id='table_id' class='table table table-responsive'>

        <thead>
          <tr>
            <th>Nama Perusahaan</th>
            <th>Bidang Perusahaan</th>
            <th>BUMN/Swasta</th>
            <th>Tanggal Bergabung</th>
            <th>Detail</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
          <tr>
            <th>Nama Perusahaan</th>
            <th>Bidang Perusahaan</th>
            <th>BUMN/Swasta</th>
            <th>Tanggal Bergabung</th>
            <th>Detail</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>
</div>
<script type="text/javascript">
  $(function() {
    var table_id = $('#table_id').DataTable({
      "length": [[10,25, 50, 100, 250, -1], [10,25, 50, 100, 250, "All"]],
      "processing": true,
      "serverSide": true,
      "showFilters": true,
      "deferRender": true,
      "order": [],
      "info": true,

      columns: [
      { data: 'company_name', name: 'company_name',searchable: false, orderable:false,
      render: function(data,type,row,meta){
        var str = data;
        var res = str.substring(0,30);
        return res;
      }},
      { data: 'specialist_industry', name: 'specialist_industry',searchable:false, orderable:false },
      { data: 'company_type', name: 'company_type',searchable:false, orderable:false,
      "render": function ( data, type, full, meta ) {
        return (data==0)  ?  'BUMN' : 'Swasta';  }
      },
      { data: 'registration_date', searchable:false,orderable:false,
      render: function (data, type, row) {
        var  tgl= new Date(data);
        if(tgl){
          var year = tgl.getFullYear();
          var month = new Array();
          month[0] = "Januari";
          month[1] = "Februari";
          month[2] = "Maret";
          month[3] = "April";
          month[4] = "Mei";
          month[5] = "Juni";
          month[6] = "Juli";
          month[7] = "Agustus";
          month[8] = "September";
          month[9] = "Oktober";
          month[10] = "November";
          month[11] = "Desember";
          var month = month[tgl.getMonth()];
          var day = tgl.getDate();
          return  day + ' ' + month + ', ' + year; 
        }else{
          return '';
        }
      }
    },
    { 
      data: 'user_id', name: 'user_id', searchable: false, orderable: false,
      "render": function ( data, type, full, meta ) {
       return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
     }
   }
   ],
         "ajax": {
        "url": "<?php echo site_url('KarirITB/employerList/'.$this->uri->segment(3))?>",
        "type": "POST",
        "data": function ( data ) {
          data.titian_karir_employer = $('#sel_titian_karir_employer').val();
          data.tgl_awal = $('#tgl_awal').val();
          data.tgl_akhir = $('#tgl_akhir').val();
        }
      },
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
  function myfunction(user_id) {  
    var id = user_id;  
    $.ajax({  
      url : "<?php echo base_url('KarirITB/getDetailEmployer') ?>", 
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

