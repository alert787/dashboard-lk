
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="row">
			<div class="col-md-5">
				<label for="nama_beasiswa" class="form-label">Nama Mahasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['display_name']) ? $data['display_name'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Jurusan</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_prodi']) ? $data['nama_prodi'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Fakultas</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_fakultas']) ? $data['nama_fakultas'] : '' ?>" >
			</div>
			<div class="col-md-9">
				<label for="nama_beasiswa" class="form-label">Periode</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_periode']) ? $data['nama_periode'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Status</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['status']) ? $data['status'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Waktu Pembiayaan</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['awal_periode_pembiayaan']) ? $data['awal_periode_pembiayaan'] : '' ?> s/d <?= ($data['akhir_periode_pembiayaan']) ? $data['akhir_periode_pembiayaan'] : '' ?>" >
			</div>
		</div>
		
	</div>

	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutThree">
						<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutThree" aria-expanded="true" aria-controls="accordionPopoutThree">
							Beasiswa
						</button>
					</h2>
					<div id="accordionPopoutThree" class="accordion-collapse collapse" aria-labelledby="headingPopoutThree" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body">
						<div class="table-responsive text-nowrap">
							<table id='table_permohonan_beasiswa' class='table table table-responsive'>

								<thead>
									<tr>
										<th>Tanggal</th>
										<th>Nama Beasiswa</th>
										<th>Anggaran</th>
									</tr>
								</thead>
								<tbody>

								</tbody>
								<tfoot>
									<tr>
										<th>Tanggal</th>
										<th>Nama Beasiswa</th>
										<th>Anggaran</th>
									</tr>
								</tfoot>
							</table>
						</div>

						</div>
					</div>
				</div>
			</div>
		</div>
</div>
<script>
	$(function() {
	var table_permohonan_beasiswa = $('#table_permohonan_beasiswa').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "autoWidth": false,
      "data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('Beasiswa/beasiswa1List/'.$data['userid_pemohon'])?>",
		"type": "POST",
	},
	columns: [
		{ data: 'tgl_input',name: 'tgl_input'},
		{ data: 'nama_beasiswa', name: 'nama_beasiswa'},
		{ data: 'anggaran', name: 'anggaran'},
	]

//Set column definition initialisation properties.
	});
});
</script>

