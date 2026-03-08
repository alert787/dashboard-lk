
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
		<table class="table table-hover table-responsive">
			<tbody>
				<tr>
						<th>Nama Event</th>
						<td><?= $data['nama_event'] ?></td>
				</tr>
				<tr>
						<th>Nama Kegiatan</th>
						<td><?= $data['nama_kegiatan'] ?></td>
				</tr>
				<tr>
						<th>Penyelnggara</th>
						<td><?= $data['nama_organisasi'] ?></td>

				</tr>
				<tr>
						<th>Venue</th>
						<td><?= $data['venue_name'] ?></td>

				</tr>
				<tr>
						<th>Tempat</th>
						<td><?= $data['tempat_kegiatan_event'] ?></td>

				</tr>
				<tr>
						<th>Tanggal Event</th>
						<td><?= date("d-M-Y", strtotime($data['waktu_kegiatan_event'])) ?></td>

				</tr>
				<tr>
						<th>Waktu Event</th>
						<td><?= date("H:i", strtotime($data['waktu_mulai_event'])), " - ", date("H:i", strtotime($data['waktu_akhir_event'])) ?></td>

				</tr>
			</tbody>
		</table>
		</div>

  </div>
</div>

