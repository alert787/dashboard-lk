<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive text-nowrap">
			<form action="<?php echo site_url('SiPrestasi/exportDatabyFilter')?>" id="form-filter" method="post">
				<input type="text" name="id" value="<?php echo $id;?>" hidden />
				<input type="text" name="lingkup" value="<?php echo $lingkup;?>" hidden />
				<input type="text" name="tipe" value="<?php echo $tipe;?>" hidden />
				<input type="text" name="date" value="<?php echo $date;?>" hidden />
				<input type="text" name="eq" value="<?php echo $eq;?>" hidden />
				<button type="submit" name="export" class="btn btn-label-primary mb-3" ><i class='bx bxs-download'></i> Export</button>
			</form>
			<table id='table_kegiatan' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Event Penghargaan</th>
						<th>Penyelenggara</th>
						<th>Tanggal Penghargaan</th>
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
						<th>Tanggal Penghargaan</th>
						<th>Created</th>
              			<th>Lampiran</th>
						<th>Detail</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>
<div class="modal fade" id="dataModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="" id="your_modal_detail2">  
				
				</div> 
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
		$('#table_kegiatan').dataTable().fnClearTable();
		$('#table_kegiatan').dataTable().fnDestroy();
	table_kegiatan = $('#table_kegiatan').DataTable({
	  "order": [[3, 'desc']],
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "serverSide" : false,
	  "processing": true,
      "deferRender": true,
      "scroller": true,
      "data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('SiPrestasi/statList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.id = <?php echo $id;?>;
			data.lingkup = `<?php echo $lingkup;?>`;
			data.tipe = `<?php echo $tipe;?>`;
			data.date = `<?php echo $date;?>`;
			data.eq = `<?php echo $eq;?>`;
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
			{ data: 'penghargaan_tanggal_berakhir', 
				render: function (data, type, row) {
				$.fn.dataTable.moment( 'DD-MM-YYYY' );
				return moment(new Date(data).toString()).format('DD-MM-YYYY');
					}
			},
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
			target: 3,
			visible: false,
		}
		,
		{
			"targets": 4,
			"className": "text-center",
		}
	]

//Set column definition initialisation properties.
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
				$('#your_modal_detail2').html(data);  
				$('#dataModal2').modal("show");  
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
