
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
			<table class="table table-hover table-responsive border">
				<tbody>
					<tr>
						<td>Tanggal Konseling</td>
						<td colspan="3"><?= $fullData['waktu_mulai_konseling'] ?> s/d <?= $fullData['waktu_akhir_konseling'] ?></td>
					</tr>
					<tr>
						<td>Dari Fakultas</td>
						<td><?= $fullData['nama_fakultas'] ?></td>
						<td>Jurusan</td>
						<td><?= $fullData['nama_prodi'] ?></td>
					</tr>
					<tr>
						<td>Ditangani</td>
						<td><?= $fullData['nama_lengkap'] ?>,<?= $fullData['gelar_belakang'] ?></td>
						<td>Penugasan</td>
						<td><?= $fullData['penugasan'] ?></td>
					</tr>
					<tr>
						<td>Kategori Kasus</td>
						<td>
							<?php
							if($fullData['kategori_kasus']!=null){
								$result = str_replace('[', '', $fullData['kategori_kasus']);
								$result = str_replace('"', '', $result);
								$result = str_replace(']', '', $result);
								$result = explode(",",$result);

								foreach($result as $key){
									echo "<li>".$key."</li>";
								}
							}else{
								echo "Tidak ada Kategori Kasus";
							}
						?></td>
						<td>Level Kasus</td>
						<td><?= $fullData['level_kasus'] ?></td>
					</tr>
					<tr>
						<td>Media Konsultasi</td>
						<td colspan="3"><?= $fullData['media_konsultasi'] ?></td>
					</tr>
					<tr>
						<td>Status Kesimpulan</td>
						<td colspan="3"><?= $fullData['kesimpulan'] ?></td>
					</tr>

				</tbody>
			</table>
		</div>

	</div>
</div>

