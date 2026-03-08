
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
						<th>Nama Kompetisi</th>
						<td><?= $data['nama_kompetisi'] ?></td>
				</tr>
				<tr>
						<th>Tanggal Kompetisi</th>
						<td><?php echo date('d-m-Y', strtotime($data['waktu_mulai'])).' - '.date('d-m-Y', strtotime($data['waktu_akhir'])) ?></td>
				</tr>
				<tr>
						<th>Tempat</th>
						<td><?= $data['tempat'] ?></td>
				</tr>
				<tr>
						<th>Tingkat Kompetisi</th>
						<td><?= $data['nama_lingkup'] ?></td>
				</tr>
				<tr>
						<th>Divisi</th>
						<td><?= $data['divisi'] ?></td>
				</tr>
				<tr>
						<th>Deskripsi</th>
						<td><?= $data['deskripsi'] ?></td>
				</tr>
				<tr>
						<th>Penyelenggara</th>
						<td><?= $data['penyelenggara'] ?></td>
				</tr>
				<tr>
						<th>Penanggung Jawab</th>
						<td><?php echo $data['nim_pic'].' - '.$data['nama_pic']?></td>
				</tr>
				<tr>
						<th>Email Penanggung Jawab</th>
						<td><?= $data['email_pic'] ?></td>
				</tr>
				<tr>
						<th>Rekening Tujuan</th>
						<td><?php echo $data['namabank_pic'].' - '.$data['norek_pic'] ?></td>
				</tr>
				<tr>
						<th>Nominal Diajukan</th>
						<td><?php echo 'Rp. ',number_format($data['dana_diajukan'], 0, '', ',');?></td>
				</tr>
				<tr>
						<th>Nominal Disetujui</th>
						<td><?php echo 'Rp. ',number_format($data['dana_disetujui'], 0, '', ',');?></td>
				</tr>
				<tr>
						<th>Status</th>
						<td><?= $data['status'] ?></td>
				</tr>
				<tr>
						<th>Diketahui Oleh</th>
						<td><?php echo $data['diketahui_oleh_jenis'].' - '.$data['diketahui_oleh_nip_nim'].' - '.$data['diketahui_oleh_nama'] ?></td>
				</tr>
				<tr>
						<th>Disetujui Oleh</th>
						<td><?php echo $data['disetujui_oleh_nip'].' - '.$data['disetujui_oleh_nama'] ?></td>
				</tr>
			</tbody>
		
		</table>
		</div>

  </div>

