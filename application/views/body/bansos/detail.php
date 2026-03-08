
<div class="container mb-4">
	<div class="nav-align-top mb-4 pb-1">
		<div class="row">
			<div class="col-md-12">
				<h3 align="center"><?= ($data['judul']) ? $data['judul'] : '' ?></h3>
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Sumber Dana</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_sumber']) ? $data['nama_sumber'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Jumlah Dana</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= "Rp " . number_format((($data['jumlah_dana']) ? $data['jumlah_dana'] : '0'),2,',','.') ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Status</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama']) ? $data['nama'] : '' ?>" >
			</div>
			<div class="col-md-2">
				<label for="nama_beasiswa" class="form-label">Fakultas</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['nama_fakultas']) ? $data['nama_fakultas'] : '' ?>" >
			</div>
			<div class="col-md-3">
				<label for="nama_beasiswa" class="form-label">Pembuat</label>
				<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($data['created_by']) ? $data['created_by'] : '' ?>" >
			</div>
			<div class="col-12">
				<hr/>
			</div>
			<div class="row border">
				<h5>Mashasiswa</h5>
				<?php 
				foreach ($dataMhs as $key) {
					?>
					<div class="col-md-3">
						<label for="nama_beasiswa" class="form-label">NIM</label>
						<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($key['nim']) ? $key['nim'] : '' ?>" >
					</div>
					<div class="col-md-6">
						<label for="nama_beasiswa" class="form-label">Nama Mahasiswa</label>
						<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= ($key['nama']) ? $key['nama'] : '' ?>" >
					</div>
					<div class="col-md-3">
						<label for="nama_beasiswa" class="form-label">Nominal</label>
						<input type="text" readonly class="form-control" placeholder="ITB Goes to JAPAN" value="<?= "Rp " . number_format((($key['nominal']) ? $key['nominal'] : '0'),2,',','.') ?>" >
					</div>
					<div class="col-md-12">
						<label for="nama_beasiswa" class="form-label">Sub Judul</label>
						<textarea class="form-control" readonly><?= ($key['sub_judul']) ? $key['sub_judul'] : '' ?></textarea>
						<hr/>
					</div>

					<?php
				}
				?>
			</div>
		</div>
		
	</div>

</div>

