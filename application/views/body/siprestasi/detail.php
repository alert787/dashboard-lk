<div class="nav-align-top mb-4">
	<div class="container m-2">
		<div class="table-responsive">
		<table class="table table-hover table-responsive">
			<tbody>
				<?php 
					foreach(array_slice($fullData,0,1) as $data) { ?>
				<?php } ?>
				<tr>
						<th>Event Penghargaan</th>
						<td><?= $data['penghargaan_event'] ?></td>
				</tr>
				<tr>
						<th>Penyelenggara</th>
						<td><?= $data['penghargaan_penyelenggara'] ?></td>
				</tr>
				<tr>
						<th>Tempat</th>
						<td><?= $data['penghargaan_tempat'] ?></td>
				</tr>
				<tr>
						<th>Nama Penghargaan</th>
						<td><?= $data['penghargaan_nama'] ?></td>
				</tr>
				
				<tr>
						<th>jenis penghargaan</th>
						<td><?php if($data['penghargaan_jenis_penghargaan'] == 0)
						{echo $data['penghargaan_jenis_equivalensi'];}
						else
						{echo $data['nama_ekui'];} ?></td>
				</tr>
				<tr>
						<th>Tingkat Penghargaan</th>
						<td><?= $data['nama_lingkup'] ?></td>
				</tr>
				<tr>
						<th>Tanggal Penghargaan</th>
						<td><?= date("d-m-Y", strtotime($data['penghargaan_tanggal_berakhir'])); ?></td>
				</tr>
				<tr>
						<th>Status Penghargaan</th>
						<td><?= $data['status_name'] ?></td>
				</tr>
			</tbody>
		</table>
		<h5 class="mt-4">Daftar Peserta</h5>
		<table class="table table-bordered">
		<tr>
			<th>No</th>
			<th>Nama Peserta</th>
			<th>NIM Peserta</th>
			
		</tr>
		<?php
			$no = 1;
			foreach($fullData as $data) { ?>
			<tr>
				<td><?= $no ?></td>
				<td><?php if($data['is_ketua'] == 1) 
				{echo $data['nama_peserta'], " (Ketua)";}
				else
				{echo $data['nama_peserta'];} ?></td>
				<td><?= $data['nim_peserta'] ?></td>
			</tr>
		<?php $no++; } ?>
		
		</table>
		<br>
		<?php
			$no = 1;
			foreach($lampiran as $data) {
				if($data['original_name'] == null && $data['foto_kegiatan'] == '') { ?>
					<div class="accordion mt-3 mb-4" id="panelsStayOpen-heading99">
						<div class=" accordion-item active">
							<h2 class="accordion-header" id="headingPopout99">
								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopout99" aria-expanded="true" aria-controls="accordionPopout99">
									Lampiran Penghargaan
								</button>
							</h2>
							<div id="accordionPopout99" class="accordion-collapse collapse" aria-labelledby="headingPopout99" style="">
								<div class="accordion-body">
									<br>
									<h5>TIDAK ADA DATA</h5>
								</div>
							</div>
						</div>
					</div>
				<?php break; }
				else
				{ 
					if($no == 1 && $data['foto_kegiatan'] != '')
					{ ?>
						<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingZero">
						<div class=" accordion-item active">
							<h2 class="accordion-header" id="headingPopoutZero">
								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutZero" aria-expanded="true" aria-controls="accordionPopoutZero">
									Foto Kegiatan
								</button>
							</h2>
							<div id="accordionPopoutZero" class="accordion-collapse collapse" aria-labelledby="headingPopoutZero"  style="">
								<div class="accordion-body">
								<iframe src="<?= $data['foto'] ?>" style="width:100%; height:650px;" frameborder="0"></iframe>
								</div>
							</div>
						</div>
						</div>
			<?php	}
					if($data['original_name'] != null){ ?>
					
					<div class="accordion mt-3 mb-4" id="panelsStayOpen-heading<?php echo $no ?>">
						<div class=" accordion-item active">
							<h2 class="accordion-header" id="headingPopout<?php echo $no ?>">
								<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopout<?php echo $no ?>" aria-expanded="true" aria-controls="accordionPopout<?php echo $no ?>">
									Sertifikat Penghargaan
								</button>
							</h2>
							<div id="accordionPopout<?php echo $no ?>" class="accordion-collapse collapse" aria-labelledby="headingPopout<?php echo $no ?>"  style="">
								<div class="accordion-body">
								<iframe src="<?= $data['lampiran'] ?>" style="width:100%; height:650px;" frameborder="0"></iframe>
								</div>
							</div>
						</div>
					</div>
		<?php $no++; }}} ?>
	</div>
</div>
