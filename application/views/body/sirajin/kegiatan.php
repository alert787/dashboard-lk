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
						<form action="" id="form-filter2">
						<div class="row">
						<div class="col">
							<label for="status" class="form-label">Jenis Kegiatan</label>
							<select id='sel_jenis2' class="form-control" >
							<option value=""></option>
							<?php 
							foreach($jenis_kegiatan as $listjenis){
								echo "<option value='".$listjenis."'>".$listjenis."</option>";
							}
							?>
							</select>
							<div id="defaultFormControlHelp" class="form-text">
								We'll never share your details with anyone else.
							</div>
						</div>
							
						<div class="mt-4">
							<button type="button" class="btn rounded-pill btn-outline-info" id="btn-filter2">Lihat Perubahan</button>
							<button type="button" class="btn rounded-pill btn-outline-danger" id="btn-reset2">Reset</button>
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

				<table id='table_kegiatan' class='table table table-responsive'>

					<thead>
						<tr>
							<th>Nama Kegiatan</th>
							<th>Nama Organisasi</th>
							<th>Jenis Kegiatan</th>
							<th>Waktu</th>
							<th>Detail</th>
						</tr>
					</thead>
					<tbody>

					</tbody>
					<tfoot>
						<tr>
							<th>Nama Kegiatan</th>
							<th>Nama Organisasi</th>
							<th>Jenis Kegiatan</th>
							<th>Waktu</th>
							<th>Detail</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>	
</div>

<div class="modal fade" id="detailmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="modaldetail">  
				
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
	var table_kegiatan = $('#table_kegiatan').DataTable({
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
		"url": "<?php echo site_url('SiRajin/kegiatanList')?>",
		"type": "POST",
		"data": function ( data ) {
		data.jenis = $('#sel_jenis2').val();
		}
	},
	columns: [
	{ data: 'nama_kegiatan', name: 'nama_kegiatan',
	render: function(data,type,row,meta){
		var str = data;
		var res = str.substring(0,50);
		return res;
	}},
	{ data: 'nama_organisasi', name: 'nama_organisasi',
		render: function(data,type,row,meta){
		var str = data;
		if (str == null) {
			str = '-'
		} 
		var res = str.substring(0,40);
		return res;
	}},
	{ data: 'nama', name: 'nama' },
	{ data: 'tgl_input', name: 'tgl_input' },
	{ 
		data: 'id_kegiatan', name: 'id_kegiatan', searchable: false, orderable: false,
		"render": function ( data, type, full, meta ) {
			return '<button onclick="detailKegiatan('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
		}
	}
	],
	columnDefs: [
	{
		target: 3,
		visible: false,
	},
	],

	});
	$('#btn-filter2').click(function(){ //button filter event click
        table_kegiatan.ajax.reload();  //just reload table
	});
	$('#btn-reset2').click(function(){ //button reset event click
        $('#form-filter2')[0].reset();
        table_kegiatan.ajax.reload();  //just reload table
	});
});
	function detailKegiatan(id_kegiatan) {  
	var id = id_kegiatan;  
	$.ajax({  
		url : "<?php echo base_url('SiRajin/get_Full_data') ?>", 
		type:"POST",  
		data:{id:id},  
		success:function(data){
		//alert(data);  
			$('#modaldetail').html(data);  
			$('#detailmodal').modal("show");  
		}  
	}); 
	}
</script>


