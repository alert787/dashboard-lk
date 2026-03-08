
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
			<table class="table table-hover table-responsive border">
				<tbody>
					<tr>
						<td>Nama Konselor</td>
						<td colspan="3"><?= $fullData['gelar_depan'] ?> <?= $fullData['nama_lengkap'] ?>, <?= $fullData['gelar_belakang'] ?></td>
					</tr>
					<tr>
						<td>Penugasan</td>
						<td><?= $fullData['penugasan'] ?></td>
						<td>Role</td>
						<td><?php if($fullData['id_role']==1){echo "Superadmin";}elseif($fullData['id_role']==2){echo "Admin";}elseif($fullData['id_role']==3){echo "Pisikolog";}elseif($fullData['id_role']==4){echo "Staf Ahli";} ?></td>
					</tr>
					<tr>
						<td>Spesialis</td>
						<td>
							<?php
							if($fullData['spesialis']!=null){
								$result = str_replace('[', '', $fullData['spesialis']);
								$result = str_replace('"', '', $result);
								$result = str_replace(']', '', $result);
								$result = explode(",",$result);

								foreach($result as $key){
									echo "<li>".$key."</li>";
								}
							}else{
								echo "Tidak ada Spesialis";
							}
						?></td>
					</tr>
				</tbody>
			</table>
			<small>Data Pendidikan</small>
			<hr/>
			<?php if($pendidikan!=null){ ?>
				<table class="table table-hover table-responsive border">
					<tbody>
						<?php 
						foreach($pendidikan as $pend)
							{ ?>
								<tr>
									<td>Tingkat</td>
									<td><?= $pend['tingkat'] ?></td>
									<td>Deskripsi Pendidikan</td>
									<td><?= $pend['deskripsi_pendidikan'] ?></td>
								</tr>
								<?php 
							}

						}else{
							echo "Data Pendidikan Tidak ditemukan";
						}?>
					</tbody>
				</table>
				<small>Data Pengalaman</small>
				<hr/>
				<?php if($pengalaman!=null){ ?>
					<table class="table table-hover table-responsive border">
						<tbody>
							<?php 
							foreach($pengalaman as $pen)
								{ ?>
									<tr>
										<td>Pertanggal</td>
										<td><?= $pen['tgl_mulai'] ?> - <?= $pen['tgl_akhir'] ?></td>
										<td>Deskripsi Pendidikan</td>
										<td><?= $pen['pengalaman'] ?></td>
									</tr>
									<tr>
										<td>Deskripsi Pengalaman</td>
										<td colspan="3"><?= $pen['deskripsi_pengalaman'] ?></td>
									</tr>
									<?php 
								}

							}else{
								echo "Data Pengalaman Tidak ditemukan";
							}?>
						</tbody>
					</table>

				</div>

			</div>
		</div>

