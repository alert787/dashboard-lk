
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="row">
			<div class="col-md-7">
				<label for="nama_beasiswa" class="form-label">Nama Beasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_beasiswa']) ? $data['nama_beasiswa'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Jenis Beasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['jenis_beasiswa']) ? $data['jenis_beasiswa'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Status Keaktifan</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['is_aktif']) ? 'Aktif' : 'Tidak Aktif' ?>" >
			</div>

			<div class="col-md-6">
				<label for="nama_beasiswa" class="form-label">Donatur</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_donatur']) ? $data['nama_donatur'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Periode Beasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['awal_periode_beasiswa']) ? $data['awal_periode_beasiswa'] : '' ?> s/d <?= ($data['akhir_periode_beasiswa']) ? $data['akhir_periode_beasiswa'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Periode Pembayaran</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['awal_periode_pembiayaan']) ? $data['awal_periode_pembiayaan'] : '' ?> s/d <?= ($data['akhir_periode_pembiayaan']) ? $data['akhir_periode_pembiayaan'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Jumlah Kuota</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['kuota']) ? $data['kuota'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Anggaran</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="Rp. <?= ($data['anggaran']) ? $data['anggaran'] : '' ?>" >
			</div>	
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Tanggal Pembuatan Beasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['tgl_input']) ? $data['tgl_input'] : $data['nidn'] ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Status Validasi</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['is_valid']) ? 'Valid' : 'Tidak Valid' ?>" >
			</div>
			<div class="col-md-12">
				<label for="nama_beasiswa" class="form-label">Deskripsi Usaha</label>
				<div id="full-editor" class="border" style="padding: 10px;">
					<?= ($data['deskripsi']) ? $data['deskripsi'] : '' ?>
				</div>
			</div>
		</div>
		
	</div>

	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutThree">
						<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutThree" aria-expanded="true" aria-controls="accordionPopoutThree">
							Pemohon
						</button>
					</h2>
					<div id="accordionPopoutThree" class="accordion-collapse collapse" aria-labelledby="headingPopoutThree" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body">
						<div class="table-responsive text-nowrap">
							<table id='table_permohonan_beasiswa' class='table table table-responsive'>

								<thead>
									<tr>
										<th>Fakultas</th>
										<th>Jurusan</th>
										<th>Nama</th>
									</tr>
								</thead>
								<tbody>

								</tbody>
								<tfoot>
									<tr>
										<th>Fakultas</th>
										<th>Jurusan</th>
										<th>Nama</th>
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
		"url": "<?php echo site_url('Beasiswa/beasiswaPermohonanList/'.$data['id_beasiswa'])?>",
		"type": "POST",
	},
	columns: [
		{ data: 'nama_fakultas',name: 'nama_fakultas'},
		{ data: 'nama_prodi', name: 'nama_prodi'},
		{ data: 'display_name', name: 'display_name'},
	]

//Set column definition initialisation properties.
	});
});
</script>

