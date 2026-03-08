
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
  <div class="card">
    <div class="card-body">
      <!-- Table -->
      <div class="table-responsive text-nowrap">

        <table id='table_kegiatan_event' class='table table table-responsive'>

          <thead>
            <tr>
							<th>Nama Event</th>
              <th>Kegiatan</th>
              <th>Tempat</th>
							<th>Waktu</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
							<th>Nama Event</th>
              <th>Kegiatan</th>
              <th>Tempat</th>
							<th>Waktu</th>
              <th>Detail</th>
            </tr>
          </tfoot>
        </table>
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

<script>
  $(function() {
		var table_kegiatan_event = $('#table_kegiatan_event').DataTable({
			"order": [[3, 'desc'], [ 0, 'asc' ]],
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
					"url": "<?php echo site_url('sirajin/kegiataneventList')?>",
					"type": "POST",
					"data": function ( data ) {
								data.tgl_awal = $('#tgl_awal').val();
								data.tgl_akhir = $('#tgl_akhir').val();
						}
				},
				columns: [
				{ data: 'nama_event', name: 'nama_event',
				render: function(data,type,row,meta){
					var str = data;
					var res = str.substring(0,40);
					return res;
				} },
				{ data: 'nama_kegiatan', name: 'nama_kegiatan'},
				{ data: 'tempat_kegiatan_event', name: 'tempat_kegiatan_event',
				render: function(data,type,row,meta){
					var str = data;
					var res = str.substring(0,50);
					return res;
				}},
				{ data: 'waktu_kegiatan_event', name: 'waktu_kegiatan_event'    },
				{ 
					data: 'id_kegiatan_mahasiswa_event', name: 'aksi', searchable: false, orderable: false,
					"render": function ( data, type, full, meta ) {
						return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
					}
				}
				],
				columnDefs: [
						{
								target: 3,
								visible: false,
						},
				],

    //Set column definition initialisation properties.


  	});
		$('#btn-filter').click(function(){ //button filter event click
			table_kegiatan_event.ajax.reload();  //just reload table
		});
		$('#btn-reset').click(function(){ //button reset event click
			$('#form-filter')[0].reset();
			table_kegiatan_event.ajax.reload();  //just reload table
		});
  });
  function myfunction(id_kegiatan_event) {  
    var id = id_kegiatan_event;  
    $.ajax({  
      url : "<?php echo base_url('sirajin/getDetailEvent') ?>", 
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

