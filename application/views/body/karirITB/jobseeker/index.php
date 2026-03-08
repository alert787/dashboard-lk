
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
					<form action="<?php echo site_url('KarirITB/exportData/'.$this->uri->segment(3)).'/Jobseeker'?>" id="form-filter" method="post">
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
               <label for="is_itb" class="form-label">ITB/Non ITB</label>
               <select id='sel_is_itb' class="form-control" name="is_itb">
                 <option>Pilih Data</option>
                 <option value="0">Non ITB</option>
                 <option value="1">ITB</option>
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
            <th>Nama Lengkap</th>
            <th>ITB/Non ITB</th>
            <th>Universitas</th>
            <th>Tanggal Daftar</th>
            <th>Detail</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
          <tr>
            <th>Nama Lengkap</th>
            <th>ITB/Non ITB</th>
            <th>Universitas</th>
            <th>Tanggal Daftar</th>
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
     "length": [[10,25, 50, 100, 250, -1], [10,25, 50, 100, 250, "All"]],
     "processing": true,
     "serverSide": true,
     "showFilters": true,
     "deferRender": true,
     "searching":false,
     "orderable":false,
     "order": [],
     "info": true,
     columns: [
     { data: 'full_name', name: 'full_name',searchable: false,orderable:false},
     { data: 'is_itb', name: 'is_itb',searchable:false,orderable:false,
     render: function (data, type, row) {
      return (data==1) ? "ITB" : "Non-ITB" ;} 
    },
    { data: 'university', name: 'university',searchable:false,orderable:false },
    { data: 'registration_date', searchable:false,orderable:false ,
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
    data: 'jobseeker_cv_profile_id', name: 'jobseeker_cv_profile_id', searchable: false, orderable: false,
    "targets": 0,
    "render": function ( data, type, full, meta ) {
     return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
   }
 }
 ],
 "ajax": {
  "url": "<?php echo site_url('KarirITB/jobseekerList/'.$this->uri->segment(3)); ?>",
  "dataType": 'JSON',
  "type": "POST",
  "data": function ( data ) {
    data.is_itb = $('#sel_is_itb').val();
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
  function myfunction(jobseeker_cv_profile_id) {  
    var id = jobseeker_cv_profile_id;  
    $.ajax({  
      url : "<?php echo base_url('KarirITB/getDetailJobseeker') ?>", 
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

