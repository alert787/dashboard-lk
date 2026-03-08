<?php
if(count($profile)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutThree">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
					Profile Mahasiswa
				</button>
			</h2>
			<div id="accordionPopoutOne" class="accordion-collapse collapse" aria-labelledby="headingPopoutThree" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>NIM</th>
									<th>Nama</th>
									<th>Email</th>
									<th>MedSos</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($profile as $pu => $value){
									?>

									<tr>
										<td><?= $pu+1 ?></td>
										<td>
											<li>TPB <?= $value['nim_tpb'] ?></li>
											<li>Prodi <?= $value['nim'] ?></li>
										</td>
										<td><?= $value['display_name']; ?></td>
										<td>
											<li>eMail <?= $value['email'] ?></li>
											<li>eMail Non ITB <?= $value['email_non_itb'] ?></li>
										</td>
										<td>
											<li>Telp <?= $value['telp'] ?></li>
											<li>Wa <?= $value['whatsapp'] ?></li>
											<li>FB <?= $value['facebook'] ?></li>
											<li>Twitter <?= $value['twitter'] ?></li>
											<li>LINE <?= $value['line'] ?></li>
											<li>IG <?= $value['instagram'] ?></li>

										</td>
									</tr>
								</tr>
							<?php }
							?>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>
<?php
}else{
	echo "<h3>Data Profile Tidak Tersedia</h3><hr/>";
}
?>
<?php
if(count($BansosKompetisi)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutBansosKompetisi">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutBansosKompetisi" aria-expanded="true" aria-controls="accordionPopoutBansosKompetisi">
					Bansos Kompetesi
				</button>
			</h2>
			<div id="accordionPopoutBansosKompetisi" class="accordion-collapse collapse" aria-labelledby="headingPopoutBansosKompetisi" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>Kompetisi</th>
									<th>Tingkat</th>
									<th>Jenis</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($BansosKompetisi as $bks => $value){
									?>

									<tr>
										<td><?= $bks+1 ?></td>
										<td>
											<?= $value['nama_kompetisi'] ?>
										</td>
										<td><?= $value['tingkat']; ?></td>
										<td>
											<?php 
											if($value['jenis_lomba']==1){
												echo "Kelompok";
											}else{
												echo "Individu";
											}
											?>
										</td>
										<td>
											<?= $value['status'] ?>
										</td>
									</tr>
								</tr>
							<?php }
							?>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>
<?php
}else{
	echo "<h3>Data Bansos Kompetisi Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($BansosOrmawa)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutBansosOrmawa">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutBansosOrmawa" aria-expanded="true" aria-controls="accordionPopoutBansosOrmawa">
					Bansos Kompetesi
				</button>
			</h2>
			<div id="accordionPopoutBansosOrmawa" class="accordion-collapse collapse" aria-labelledby="headingPopoutBansosOrmawa" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>Judul</th>
									<th>Jenis Bantuan</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($BansosOrmawa as $bo => $value){
									?>

									<tr>
										<td><?= $bo+1 ?></td>
										<td>
											<?= $value['judul'] ?>
										</td>
										<td><?= $value['jenis_bantuan']; ?></td>
										<td>
											<?= $value['status'] ?>
										</td>
									</tr>
								</tr>
							<?php }
							?>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>
<?php
}else{
	echo "<h3>Data Bansos Organisasi Mahasiswa Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($Prestasi)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutPrestasi">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutPrestasi" aria-expanded="true" aria-controls="accordionPopoutPrestasi">
					Prestasi
				</button>
			</h2>
			<div id="accordionPopoutPrestasi" class="accordion-collapse collapse" aria-labelledby="headingPopoutPrestasi" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<form action="<?php echo site_url('Mahasiswa/exportData')?>" id="form-filter" method="post">
						<input type="text" name="nim" value="<?php echo $nim;?>" hidden />
							<button type="submit" name="export" class="btn btn-label-primary mb-3" ><i class='bx bxs-download'></i> Export</button>
						</form>
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>Event</th>
									<th>Penyelenggara</th>
									<th>Tingkat</th>
									<th>Penghargaan</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($Prestasi as $pe => $value){
									?>

									<tr>
										<td><?= $pe+1 ?></td>
										<td>
											<?= $value['penghargaan_event']; ?>
										</td>
										<td>
											<?= $value['penghargaan_penyelenggara'] ?>
										</td>
										<td><?= $value['nama_lingkup'] ?></td>
										<td><?= $value['nama_ekui'] ?></td>
										<td><?= $value['status_name']; ?></td>
										
									</tr>
								</tr>
							<?php }
							?>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>
<?php
}else{
	echo "<h3>Data Prestasi Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($BeasiswaBatam)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutBB">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutBB" aria-expanded="true" aria-controls="accordionPopoutBB">
					Beasiswa Batam
				</button>
			</h2>
			<div id="accordionPopoutBB" class="accordion-collapse collapse" aria-labelledby="headingPopoutBB" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<h5 class="text-info">Mendapatkan Beasiswa Batam</h5>
					</div>

				</div>
			</div>
		</div>
	</div>
	<?php
}else{
	echo "<h3>Data Beasiswa Batam Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($BeasiswaUmum)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutBU">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutBU" aria-expanded="true" aria-controls="accordionPopoutBU">
					Beasiswa Umum
				</button>
			</h2>
			<div id="accordionPopoutBU" class="accordion-collapse collapse" aria-labelledby="headingPopoutBU" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>Nama Beasiswa</th>
									<th>Tanggal Pendaftaran</th>
									<th>Tanggal Pembayaran</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($BeasiswaUmum as $bu => $value){
									?>

									<tr>
										<td><?= $bu+1 ?></td>
										<td>
											<?= $value['nama_beasiswa'] ?>
										</td>
										<td><?= $value['awal_periode_beasiswa'] ?> s/d <?= $value['akhir_periode_beasiswa'] ?></td>
										<td>
											<?= $value['awal_periode_pembiayaan'] ?> s/d <?= $value['akhir_periode_pembiayaan'] ?>
										</td>
										<td><?= $value['status'] ?></td>
									</tr>
								</tr>
							<?php }
							?>
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>
<?php
}else{
	echo "<h3>Data Beasiswa Umum Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($Kewirausahaan)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutKewirausahaan">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutKewirausahaan" aria-expanded="true" aria-controls="accordionPopoutKewirausahaan">
					Kewirausahaan
				</button>
			</h2>
			<div id="accordionPopoutKewirausahaan" class="accordion-collapse collapse" aria-labelledby="headingPopoutKewirausahaan" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<table class="table table-responsive border table-hover ">
							<thead>
								<tr>
									<th>No</th>
									<th>Nama Usaha</th>
									<th>Jabatan</th>
									<th>Nama Pembimbing</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								foreach($Kewirausahaan as $ke => $value){
									?>

									<tr>
										<td><?= $ke+1 ?></td>
										<td>
											<?= $value['nama_usaha'] ?>
										</td>
										<td><?php
										if($value['is_ketua']==0){
											echo "Ketua";
										}else{
											echo "Anggota";
										}
									?></td>
									<td>
										<?php if(empty($value['nama_pembimbing'])){
											echo "Kolom Pembimbing tidak diisi";
										}else{
											echo $value['nama_pembimbing'];
										} ?>
									</td>
								</tr>
							</tr>
						<?php }
						?>
					</tbody>
				</table>
			</div>

		</div>
	</div>
</div>
</div>
<?php
}else{
	echo "<h3>Data Kewirausahaan Tidak Tersedia</h3><hr/>";
}
?>

<?php
if(count($Karir)>0){
	?>
	<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
		<div class=" accordion-item active">
			<h2 class="accordion-header" id="headingPopoutKarir">
				<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutKarir" aria-expanded="true" aria-controls="accordionPopoutKarir">
					Karir ITB
				</button>
			</h2>
			<div id="accordionPopoutKarir" class="accordion-collapse collapse" aria-labelledby="headingPopoutKarir" data-bs-parent="#accordionPopout" style="">
				<div class="accordion-body">
					<div class="table-responsive text-nowrap">
						<h5 class="text-info">NIM terdaftar di aplikasi Karir ITB</h5>
					</div>

				</div>
			</div>
		</div>
	</div>
	<?php
}else{
	echo "<h3>Data Karir Tidak Tersedia</h3><hr/>";
}
?>
