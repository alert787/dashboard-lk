
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
		<table class="table table-hover table-responsive">
			<tbody>
			<?php 
					foreach($fullData as $data) { ?>
				<?php } ?>
				<tr>
						<th>Tanggal Pengajuan</th>
						<td><?= date('d-m-Y', strtotime($data['created_date'])) ?></td>
				</tr>
				<tr>
						<th>Nama Bansos</th>
						<td><?= $data['judul'] ?></td>
				</tr>
				<tr>
						<th>Jumlah Dana</th>
						<td><?php echo 'Rp. ',number_format($data['jumlah_dana'], 0, '', ',');?></td>
				</tr>
				<tr>
						<th>Sumber Dana</th>
						<td><?= $data['nama_sumber'] ?></td>
				</tr>
				<tr>
						<th>Status</th>
						<td><?= $data['nama'] ?></td>
				</tr>
				<tr>
						<th>Fakultas</th>
						<td><?= $data['nama_fakultas'] ?></td>
				</tr>
				<tr>
						<th>DiSubmit Oleh</th>
						<td><?= $data['created_by'].' - '.$data['created_email'] ?></td>
				</tr>
			</tbody>
		
		</table>
		</div>

  </div>
