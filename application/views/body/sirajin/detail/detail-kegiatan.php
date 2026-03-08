<style>
th{
	width: 5%;
}
</style>
	<div class="nav-align-top mb-4">
		<div class="">
		<table class="table table-hover ">
		<tbody>
				
				<?php 
					
					foreach($fullData as $data) { ?>
				<?php } ?>
				<tr>
						<th>Nama Kegiatan</th>
						<td><?= $data['nama_kegiatan'] ?></td>
				</tr>
				<tr>
						<th>Tujuan</th>
						<td><?= $data['tujuan'] ?></td>
				</tr>
				<tr>
						<th>Deskripsi</th>
						<td><?= $data['deskripsi_k'] ?></td>
				</tr>
				<tr>
						<th>Penanggung Jawab</th>
						<td><?= $data['responsible_nim'] ?> - <?= $data['responsible_name'] ?></td>
				</tr>
				
			</tbody>
		</table>
		<h5 class="mt-4">Rincian Data</h5>
		<table class="table table-bordered">
		<tr>
			<th>No</th>
			<th>Nama Event</th>
			<th>Tanggal</th>
			<th>Waktu</th>
			<th>Tempat</th>
			
		</tr>
		<?php
			$no = 1;
			setlocale(LC_ALL, 'id_ID');
			foreach($fullData as $data) { ?>
			<tr>
				<td><?= $no ?></td>
				<td><?= $data['nama_event'] ?></td>
				<td><?= date("d-M-Y", strtotime($data['waktu_kegiatan_event'])), " - ", date("d-M-Y", strtotime($data['waktu_kegiatan_event_akhir'])) ?></td>
				<td><?= date("H:i", strtotime($data['waktu_mulai_event'])), " - ", date("H:i", strtotime($data['waktu_akhir_event'])) ?></td>
				<td><?= $data['tempat_kegiatan_event'] ?></td>
			</tr>
		<?php $no++; } ?>
		
		</table>
		</div>
  </div>

