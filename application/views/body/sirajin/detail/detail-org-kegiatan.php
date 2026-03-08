<div class="container mb-4">
	<div class="nav-align-top mb-4">
	<form action="" id="form-filter">
		<div class="row mb-4">
			<div class="col-3">
				<label for="nama_beasiswa" class="form-label">Tanggal Awal</label>
				<input type="date" class="form-control" id="tgl_awal" name="tgl_awal"  aria-describedby="defaultFormControlHelp">
				<div id="defaultFormControlHelp" class="form-text">
					We'll never share your details with anyone else.
				</div>
			</div>
			<div class="col-3">
				<label for="nama_beasiswa" class="form-label">Tanggal Akhir</label>
				<input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" aria-describedby="defaultFormControlHelp">
				<div id="defaultFormControlHelp" class="form-text">
					We'll never share your details with anyone else.
				</div>
			</div>
			<div class="col-3 align-self-center">
				<button type="button" class="btn rounded-pill btn-outline-info" id="btn-filter">Lihat Perubahan</button>
				<button type="button" class="btn rounded-pill btn-outline-danger" id="btn-reset">Reset</button>
            </div>
		</div>
	</form>
		<div class="table-responsive text-nowrap">
			<table id='table_kegiatan' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Tanggal Kegiatan</th>
						<th>Nama Kegiatan</th>
						<th>Nama Event</th>
					</tr>
				</thead>
				<tbody>

				</tbody>
				<tfoot>
					<tr>
						<th>Tanggal Kegiatan</th>
						<th>Nama Kegiatan</th>
						<th>Nama Event</th>
					</tr>
				</tfoot>
			</table>
		</div>
  </div>
</div>
<script>
	$(function() {
	var table_kegiatan = $('#table_kegiatan').DataTable({
		"order": [[ 0, 'desc' ]],
		"paging": false,
		"searching": false,
		"ordering": true,
		"autoWidth": true,
		"deferRender": true,
		"scroller": true,
		"data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('sirajin/orgKegiatanList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.org = localStorage.getItem("org");
			data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
		}
	},
	columns: [
		{ data: 'waktu_kegiatan_event', 
			render: function (data, type, row) {
			$.fn.dataTable.moment( 'DD-MM-YYYY' );
			date = moment(new Date(data).toString()).format('DD-MM-YYYY')
			var str = date;
			var res = str.substring(0,15);
			return res;
        	}
				},
		{ data: 'nama_kegiatan', name: 'nama_kegiatan'},
		{ data: 'nama_event', name: 'nama_event'},
	]

//Set column definition initialisation properties.
	});
	$('#btn-filter').click(function(){ //button filter event click
        table_kegiatan.ajax.reload();  //just reload table
	});
	$('#btn-reset').click(function(){ //button reset event click
        $('#form-filter')[0].reset();
        table_kegiatan.ajax.reload();  //just reload table
	});
});
</script>
