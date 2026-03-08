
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
      <div class="card-body pt-0 pb-2">
        <div class="collapse" id="collapseFilter" style="">
          <div class="d-grid d-sm-flex p-2 border">
					<form action="" id="form-filter">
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
									<label for="status" class="form-label">Status</label>
									<select id='sel_status' class="form-control" >
									<?php 
									foreach($status as $liststatus){
										echo "<option value='".$liststatus."'>".$liststatus."</option>";
									}
									?>
									</select>
									<div id="defaultFormControlHelp" class="form-text">
										We'll never share your details with anyone else.
									</div>
								</div>
								<div class="col">
									<label for="kategori" class="form-label">Kategori</label>
									<select id='sel_kategori' class="form-control" >
									<option value=""></option>
									<?php 
									foreach($kategori as $listkategori){
										echo "<option value='".$listkategori."'>".$listkategori."</option>";
									}
									?>
									</select>
									<div id="defaultFormControlHelp" class="form-text">
										We'll never share your details with anyone else.
									</div>
								</div>
							<div class="mt-4">
                <button type="button" class="btn rounded-pill btn-outline-info" id="btn-filter">Lihat Perubahan</button>
								<button type="button" class="btn rounded-pill btn-outline-danger" id="btn-reset">Reset</button>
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
              <th>Judul</th>
              <th>Status</th>
              <th>Kategori</th>
              <th>Tanggal Publish</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Judul</th>
              <th>Status</th>
              <th>Kategori</th>
              <th>Tanggal Publish</th>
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
			order: [[3, 'desc'], [ 0, 'asc' ]],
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
          "url": "<?php echo site_url('cms/CMSList')?>",
          "type": "POST",
					"data": function ( data ) {
                data.status = $('#sel_status').val();
                data.kategori = $('#sel_kategori').val();
                data.tgl_awal = $('#tgl_awal').val();
                data.tgl_akhir = $('#tgl_akhir').val();
            }
        },
        columns: [
        { data: 'judul', name: 'judul',
        render: function(data,type,row,meta){
          var str = data;
          var res = str.substring(0,50);
          return res;
        } },
        { data: 'status', name: 'status' },
        { data: 'nama_kategori', name: 'nama_kategori' },
        { data: 'tgl_publish', 
					render: function (data, type, row) {
					$.fn.dataTable.moment( 'DD-MM-YYYY' );
          return moment(new Date(data).toString()).format('DD-MM-YYYY');
        	}
				},
        { 
          data: 'id_cms', name: 'id_cms', searchable: false, orderable: false,
          "targets": 0,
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
		function myfunction(id_cms) {  
		var id = id_cms;  
       $.ajax({  
            url : "<?php echo base_url('cms/get_Full_data') ?>", 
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

