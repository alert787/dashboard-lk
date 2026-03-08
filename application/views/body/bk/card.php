<?php 
foreach($databytgl as $data) { ?>
	<div class="card mt-4 shadow-sm lift mb-3" style="display: flex; opacity: 1;">
		<div class="card-body">
			<div class="d-flex align-items-center">
				<div class="mr-lg-4 mr-3 flex-shrink-0">
					<h5 class="card-title"><?= $data['jam_disetujui'] ?></h5>
					<h5 class="card-title"><?= $data['venue'] ?></h5>

				</div>
				<div class="col-lg-4 col border-start ms-2 ps-2">
					<h5 class="card-title">Ditangani : <?= $data['nama_lengkap'] ?></h5>
					<h5 class="card-title">Waktu Konseling : <?= $data['waktu_mulai_konseling'] ?> - <?= $data['waktu_akhir_konseling'] ?></h5>
					<h5 class="card-title btn-info"><?= $data['status'] ?></h5>

				</div>
				<div class="col-lg-4 col border-start ms-2 ps-2">
					<h5 class="card-title">Jadwal <?= $data['tanggal'] ?> </h5>
					<h5 class="card-title">Waktu Konseling : <?= $data['jam_mulai'] ?> - <?= $data['jam_akhir'] ?></h5>
				</div>
				<div class="col-lg-4 col border-start ms-2 ps-2">
					<ul>
						<?php
						$result = str_replace('[', '', $data['id_kategori_masalah']);
						$result = str_replace('"', '', $result);
						$result = str_replace(']', '', $result);
						$result = explode(",",$result);

						foreach($result as $key){
							foreach($master as $value){
							// print_r($value);
								if($value['id_kategori_masalah'] == $key){
									echo '<li>'.$value['kategori_masalah'].'</li>';
								}
							}
						}
						?>
					</ul>					
				</div>


			</div>
		</div>

	</div>
	<?php } ?>