
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
		<table class="table table-hover table-responsive">
			<tbody>
				<tr>
						<th>Judul</th>
						<td><?= $fullData['judul'] ?></td>
				</tr>
				<tr>
						<th>Judul (Inggris)</th>
						<td><?= $fullData['judul_eng'] ?></td>
				</tr>
				<tr>
						<th>Kategori</th>
						<td><?= $fullData['nama_kategori'] ?></td>
				</tr>
				<tr>
						<th>Tanggal Kirim</th>
						<td><?= date('d-m-Y', strtotime($fullData['tgl_kirim'])) ?></td>
				</tr>
				<tr>
						<th>Status</th>
						<td><?= $fullData['status'] ?></td>
				</tr>
				<tr>
						<th>Tanggal Publish</th>
						<td><?= date('d-m-Y', strtotime($fullData['tgl_publish'])) ?></td>
				</tr>
				<tr>
						<th class="align-baseline">Isi</th>
						<td>
						<div class="description ellipsis"><?= $fullData['isi'] ?></div>
						</td>
				</tr>
			</tbody>
		</table>
		</div>

  </div>
</div>

