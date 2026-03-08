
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
						<form action="<?php echo site_url('SiPrestasi/exportData')?>" id="form-filter" method="post">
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
							<label for="kategori" class="form-label">Tingkat Penghargaan</label><br>
							<?php 
							foreach($lingkup as $listlingkup){
								echo "<div class='form-check form-check-inline'>";
								echo "<input type='checkbox' name='lingkup[]' class='form-check-input lingkup' value='".$listlingkup."'>".$listlingkup."</input>";
								echo "</div>";
							}
							?>
							
							<div id="defaultFormControlHelp" class="form-text">
								We'll never share your details with anyone else.
							</div>
						</div>
						<div class="mt-4">
							<label for="kategori" class="form-label">jenis Penghargaan</label><br>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='juara[]' class='form-check-input juara' value='1'>Juara 1</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='juara[]' class='form-check-input juara' value='2'>Juara 2</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='juara[]' class='form-check-input juara' value='3'>Juara 3</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='juara[]' class='form-check-input juara' value='4'>Juara Harapan 1</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='juara[]' class='form-check-input juara' value='5'>Juara Harapan 2</input>
							</div>
						</div>
						<div class="mt-4">
							<label for="kategori" class="form-label">Status Penghargaan</label><br>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='status[]' class='form-check-input status' value='0'>Belum Disetujui</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='status[]' class='form-check-input status' value='1'>Disetujui</input>
							</div>
							<div class='form-check form-check-inline'>
								<input type='checkbox' name='status[]' class='form-check-input status' value='2'>Ditolak</input>
							</div>
						</div>
						<div class="mt-4">
							<button type="button" class="btn btn-label-info" id="btn-filter">Lihat Perubahan</button>
							<button type="button" class="btn btn-label-danger" id="btn-reset">Reset</button>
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

        <table id='table_id' class='table table table-responsive'>

          <thead>
            <tr>
              <th>Event Penghargaan</th>
              <th>Penyelenggara</th>
              <th>Tempat</th>
              <th>Tingkat Penghargaan</th>
              <th>Created</th>
              <th>Lampiran</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Event Penghargaan</th>
              <th>Penyelenggara</th>
              <th>Tempat</th>
              <th>Tingkat Penghargaan</th>
              <th>Created</th>
              <th>Lampiran</th>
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
      <div class="modal-body" id="your_modal_detail">
				
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="lampiranModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Lampiran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="lampiranDetail">
				
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(function() {
    var table_id = $('#table_id').DataTable({
	  "order": [[4, 'desc'], [ 0, 'asc' ]],
      "paging": true,
      "searching": false,
	  "processing": true,
      "ordering": true,
      "serverSide" : false,
      "autoWidth": true,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('SiPrestasi/prestasiList')?>",
          "type": "POST",
				"data": function ( data ) {
				var lingkup = [];
				$('.lingkup:checkbox:checked').each(function () {
					lingkup.push($(this).val());
				});
				data.lingkup = lingkup;
				var juara = [];
				$('.juara:checkbox:checked').each(function () {
					juara.push($(this).val());
				});
				data.juara = juara;
				var status = [];
				$('.status:checkbox:checked').each(function () {
					status.push($(this).val());
				}); 
				data.status = status;
				data.tgl_awal = $('#tgl_awal').val();
				data.tgl_akhir = $('#tgl_akhir').val();
				}
        },
        columns: [
			{ data: 'penghargaan_event', name: 'penghargaan_event',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,40);
				return res;
			}},
			{ data: 'penghargaan_penyelenggara', name: 'penghargaan_penyelenggara',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,40);
				return res;
			}},
			{ data: 'penghargaan_tempat', name: 'penghargaan_tempat',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,40);
				return res;
			}},
			{ data: 'nama_lingkup', name: 'nama_lingkup' },
			{ data: 'created', name: 'created' },
			{ 
				data: 'id', name: 'aksi', searchable: false, orderable: false,
				"render": function ( data, type, full, meta ) {
					return '<button onclick="lampiran('+data+')" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bx bxs-file-blank"></i></button>';   
				}
			},
			{ 
				data: 'id', name: 'aksi', searchable: false, orderable: false,
				"render": function ( data, type, full, meta ) {
					return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
				}
			}
			],
		columnDefs: [
			{
				target: 4,
				visible: false,
			},
			{
				"targets": 5,
				"className": "text-center",
			}
        ],

        //Set column definition initialisation properties.
        
        
      });
			$('#btn-filter').click(function(){ //button filter event click
				
				table_id.ajax.reload(); //just reload table
			});
			$('#btn-reset').click(function(){ //button reset event click
				$('#form-filter')[0].reset();
				table_id.ajax.reload();  //just reload table
			});
  });

	function myfunction(id_prestasi) {  
		var id = id_prestasi;  
		$.ajax({  
				url : "<?php echo base_url('SiPrestasi/get_Full_data') ?>", 
				type:"POST",  
				data:{id:id},  
				success:function(data){
				//alert(data);  
				$('#your_modal_detail').html(data);  
				$('#dataModal').modal("show");  
				}  
		}); 
	}

	function lampiran(id_prestasi) {  
		var id = id_prestasi;  
		$.ajax({  
				url : "<?php echo base_url('SiPrestasi/getLampiran') ?>", 
				type:"POST",  
				data:{id:id},  
				success:function(data){
				//alert(data);  
				$('#lampiranDetail').html(data);  
				$('#lampiranModal').modal("show");  
				}  
		}); 
	}
</script>

