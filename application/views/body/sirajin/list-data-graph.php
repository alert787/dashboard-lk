<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive text-nowrap">
			<form action="<?php echo site_url('SiRajin/exportDataGraph')?>" id="form-filter" method="post">
				<input type="text" name="date" value="<?php echo date('Y-m-d', strtotime('01 - '.$date));?>" hidden />
				<input type="text" name="ukm" value="<?php echo $date;?>" hidden />
				<button type="submit" name="export" class="btn btn-label-primary mb-3" ><i class='bx bxs-download'></i> Export</button>
			</form>
			<table id='table_kegiatan2' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Nama Organisasi</th>
						<th>Nama Kegiatan</th>
						<th>Nama Event</th>
						<th>Tanggal Event</th>
						<th>Detail</th>
					</tr>
				</thead>
				<tbody>

				</tbody>
				<tfoot>
					<tr>
						<th>Nama Organisasi</th>
						<th>Nama Kegiatan</th>
						<th>Nama Event</th>
						<th>Tanggal Event</th>
						<th>Detail</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>
<div class="modal fade" id="dataModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="" id="your_modal_detail3">  
				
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
	var table_kegiatan = $('#table_kegiatan2').DataTable({
	order: [[3, 'desc'], [ 0, 'asc' ]],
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
		"url": "<?php echo site_url('SiRajin/graphList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.date = '<?php echo date('Y-m-d', strtotime('01 - '.$date));?>';
			data.ukm = '<?php echo $date ?>';
		}
	},
	columns: [
			{ data: 'singkatan', name: 'singkatan'
			},
			{ data: 'nama_kegiatan', name: 'nama_kegiatan',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,40);
				return res;
				}
			},
			{ data: 'nama_event', name: 'nama_event',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,40);
				return res;
				}
			},
			{ data: 'waktu_kegiatan_event', 
					render: function (data, type, row) {
					$.fn.dataTable.moment( 'DD-MM-YYYY' );
          return moment(new Date(data).toString()).format('DD-MM-YYYY');
        	}
				},
			{ 
				data: 'id', name: 'aksi', searchable: false, orderable: false,
				"render": function ( data, type, full, meta ) {
					return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
				}
			}
	],
	

//Set column definition initialisation properties.
	});
});

function myfunction(id_kegiatan) {  
	var id = id_kegiatan;  
	$.ajax({  
			url : "<?php echo base_url('SiRajin/get_Full_data') ?>",
			type:"POST",  
			data:{id:id},  
			success:function(data){
			//alert(data);  
			$('#your_modal_detail3').html(data);  
			$('#dataModal3').modal("show");  
			}  
	}); 
}
</script>
