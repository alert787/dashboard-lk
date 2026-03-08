
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="row">
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Nama Usaha</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_usaha']) ? $data['nama_usaha'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Kategori Kelompok</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_kategori_kelompok']) ? $data['nama_kategori_kelompok'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Periode</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_periode']) ? $data['nama_periode'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Kategori Produk</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['kategori_produk']) ? $data['kategori_produk'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Kategori Sub Produk</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['sub_kategori_produk']) ? $data['sub_kategori_produk'] : '' ?>" >
			</div>
			<div class="col-md-4">
				<label for="nama_beasiswa" class="form-label">Kondisi Produk</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['kondisi_produk']) ? $data['kondisi_produk'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Nama Pembimbing</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_pembimbing']) ? $data['nama_pembimbing'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">NIP/NIDN Pembimbing</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nip_pembimbing']) ? $data['nip_pembimbing'] : $data['nidn'] ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Lama Usaha</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['lama_usaha_tahun']) ? $data['lama_usaha_tahun'] : '0' ?> Tahun <?= ($data['lama_usaha_bulan']) ? $data['lama_usaha_bulan'] : '0' ?> Bulan <?= ($data['lama_usaha_hari']) ? $data['lama_usaha_hari'] : '0' ?> Hari" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Nama Mahasiswa</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['display_name']) ? $data['display_name'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Nilai Rata Rata</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nilai_average']) ? $data['nilai_average'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Nilai Pameran</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nilai_average_pameran']) ? $data['nilai_average_pameran'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Nilai Rata Rata TA</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nilai_AverageTA']) ? $data['nilai_AverageTA'] : '' ?>" >
			</div>


			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Kebutuhan Dana</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['kebutuhan_dana']) ? $data['kebutuhan_dana'] : $data['nidn'] ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Rekomendasi Anggaran</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['rekomendasi_anggaran']) ? $data['rekomendasi_anggaran'] : $data['nidn'] ?>" >
			</div>
			
			<div class="col-md-6">
				<label for="nama_beasiswa" class="form-label">Deskripsi Usaha</label>
				<div id="full-editor" class="border" style="padding: 10px;">
					<?= ($data['deskripsi_usaha']) ? $data['deskripsi_usaha'] : '' ?>
				</div>
			</div>
			<div class="col-md-6">
				<label for="nama_beasiswa" class="form-label">Alamat</label>
				<div id="full-editor" class="border" style="padding: 10px;">
					<?= ($data['alamat']) ? $data['alamat'] : '' ?>
				</div>
			</div>

			<div class="col-md-6">
				<label for="nama_beasiswa" class="form-label">Latar Belakang</label>
				<div id="full-editor" class="border" style="padding: 10px;">
					<?= ($data['latar_belakang']) ? $data['latar_belakang'] : '' ?>
				</div>
			</div>
			<div class="col-md-6">
				<label for="nama_beasiswa" class="form-label">Ringkasan Eksekutif</label>
				<div id="full-editor" class="border" style="padding: 10px;">
					<?= ($data['ringkasan_eksekutif']) ? $data['ringkasan_eksekutif'] : '' ?>
				</div>
			</div>
		</div>
		
	</div>

</div>

