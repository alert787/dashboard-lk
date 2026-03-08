<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive text-nowrap">
			<table id='table_kegiatan' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Tanggal Registrasi</th>
						<th>Jumlah Dana</th>
						<th>Status</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>

				</tbody>
				<tfoot>
					<tr>
						<th>Tanggal Registrasi</th>
						<th>Jumlah Dana</th>
						<th>Status</th>
						<th>Status</th>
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

<script>
	$(function() {
	var table_kegiatan = $('#table_kegiatan').DataTable({
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "serverSide" : false,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('karirITB/statList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.value1 = '<?php echo $value1;?>';
			data.tahun = '<?php echo $tahun;?>';
			data.value2 = '<?php echo $value2;?>';
		}
	},
	columns: [
			{ data: 'registration_date', name: 'registration_date',
				
			}
	],
	

//Set column definition initialisation properties.
	});
});



</script>
