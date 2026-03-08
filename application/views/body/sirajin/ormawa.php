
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
					<form action="<?php echo site_url('SiRajin/exportData')?>" id="form-filter" method="post">
						<div class="row">
						<div class="col">
							<label for="kategori" class="form-label">Kategori</label>
							<select id='sel_kategori1' class="form-control form-select" name='kategori'>
							<option value=""></option>
							<?php 
							foreach($kategori_ormawa as $listkategori){
								echo "<option value='".$listkategori."'>".$listkategori."</option>";
							}
							?>
							</select>
							<div id="defaultFormControlHelp" class="form-text">
								We'll never share your details with anyone else.
							</div>
						</div>
						<div class="col">
							<label for="status" class="form-label">Jenis Ormawa</label>
							<select id='sel_jenis1' class="form-control form-select" name='jenis'>
							<option value=""></option>
							<?php 
							foreach($jenis_ormawa as $listjenis){
								echo "<option value='".$listjenis."'>".$listjenis."</option>";
							}
							?>
							</select>
							<div id="defaultFormControlHelp" class="form-text">
								We'll never share your details with anyone else.
							</div>
						</div>
						<div class="mt-4">
							<button type="button" class="btn btn-label-info" id="btn-filter1">Lihat Perubahan</button>
							<button type="button" class="btn btn-label-danger" id="btn-reset1">Reset</button>
							<button type="submit" name="export" class="btn btn-label-primary" ><i class='bx bxs-download'></i> Export</button>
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

				<table id='table_ormawa' class='table table table-responsive'>

					<thead>
						<tr>
							<th>Kategori</th>
							<th>Nama Organisasi</th>
							<th>Tahun Berdiri</th>
							<th>Anggota</th>
							<th>Detail</th>
						</tr>
					</thead>
					<tbody>

					</tbody>
					<tfoot>
						<tr>
							<th>Kategori</th>
							<th>Nama Organisasi</th>
							<th>Tahun Berdiri</th>
							<th>Anggota</th>
							<th>Detail</th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="orgmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="modalorg">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="orgkegiatan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Kegiatan Ormawa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="modalorgkegiatan">  
				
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
	var table_ormawa = $('#table_ormawa').DataTable({
		"order": [[ 1, 'asc' ]],
		"paging": true,
		"searching": false,
		"ordering": true,
     	"serverSide" : false,
		"autoWidth": true,
	  	"processing": true,
		"deferRender": true,
		"scroller": true,
		"data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('SiRajin/ormawaList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.status = $('#sel_status1').val();
			data.kategori = $('#sel_kategori1').val();
			data.jenis_ormawa = $('#sel_jenis1').val();
		}
	},
	columns: [
		{ data: 'kategori', name: 'kategori' },
		{ data: 'nama_organisasi', name: 'nama_organisasi'},
		{ data: 'tahun_berdiri', name: 'tahun_berdiri' },
		{ data: 'jumlah_anggota', name: 'jumlah_anggota' },
		{ 
		data: 'id', name: 'id', searchable: false, orderable: false,
		"render": function ( data, type, full, meta ) {
			return '<button onclick="detailOrg('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
		}
		}
	]

//Set column definition initialisation properties.
	});
	$('#btn-filter1').click(function(){ //button filter event click
        table_ormawa.ajax.reload();  //just reload table
	});
	$('#btn-reset1').click(function(){ //button reset event click
        $('#form-filter1')[0].reset();
        table_ormawa.ajax.reload();  //just reload table
	});
});
function detailOrg(id_org) {  
	var id = id_org;  
	$.ajax({  
		url : "<?php echo base_url('SiRajin/get_org_data') ?>", 
		type:"POST",  
		data:{id:id},  
		success:function(data){
		//alert(data);  
			$('#modalorg').html(data);  
			$('#orgmodal').modal("show");  
		}  
	}); 
}

function detailOrgKegiatan(id_org) {  
	var id = id_org;  
	$.ajax({  
		url : "<?php echo base_url('SiRajin/get_org_kegiatan') ?>", 
		type:"POST",  
		data:{id:id},  
		success:function(data){
		//alert(data);  
			$('#modalorgkegiatan').html(data);
			$('#orgkegiatan').modal("show");  
			localStorage.setItem("org",id);
		}  
	}); 
}

</script>

