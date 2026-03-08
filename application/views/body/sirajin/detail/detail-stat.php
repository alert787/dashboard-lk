<style>
th{
	width: 5%;
}
</style>
	<div class="nav-align-top mb-4">
		<div class="">
		<table class="table table-hover">
			<tbody>
				<?php 
					foreach($fullData as $data) { ?>
				<?php } ?>
				<tr>
						<th>Tanggal Pengajuan</th>
						<td><?= date('d-m-Y', strtotime($data['created_date'])) ?></td>
				</tr>
				<tr>
						<th>Nama Kegtiatan</th>
						<td><?= $data['judul'] ?></td>
				</tr>
				<tr>
						<th>Nama Event</th>
						<td><?= $data['nama_kegiatan'] ?></td>
				</tr>
				<tr>
						<th>Deskripsi</th>
						<td><?= $data['deskripsi'] ?></td>
				</tr>
				<tr>
						<th>Status</th>
						<td><?= $data['status'] ?></td>
				</tr>
				<tr>
						<th>Jenis Bantuan</th>
						<td><?= $data['jenis_bantuan'] ?></td>
				</tr>
				<tr>
						<th>Nominal Pengajuan</th>
						<td><?php echo 'Rp. ',number_format($data['nominal_pengajuan'], 0, '', ',');?></td>
				</tr>
				<tr>
						<th>Nominal Disetujui</th>
						<td><?php echo 'Rp. ',number_format($data['nominal_disetujui'], 0, '', ',');?></td>
				</tr>
				<tr>
						<th>Rekening tujuan</th>
						<td><?php echo $data['nama_bank'].' - '. $data['no_rekening']?></td>
				</tr>
			</tbody>
		
		</table>
		</div>

  </div>
