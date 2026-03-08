<div class="container mb-4">
	<div class="nav-align-top mb-4">
	<?php
		$no = 1;
		foreach($lampiran as $data) {
			if($data['original_name'] == null && $data['foto_kegiatan'] == '') { ?>
				<div class="accordion mt-3 mb-4" id="panelsStayOpen-heading1">
					<div class=" accordion-item active">
						<h2 class="accordion-header" id="headingPopout1">
							<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopout1" aria-expanded="true" aria-controls="accordionPopout1">
								Lampiran Penghargaan
							</button>
						</h2>
						<div id="accordionPopout1" class="accordion-collapse collapse" aria-labelledby="headingPopout1" data-bs-parent="#accordionPopout1" style="">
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
					<div class="accordion mt-3 mb-4" id="panelsStayOpen-heading0">
					<div class=" accordion-item active">
						<h2 class="accordion-header" id="headingPopout0">
							<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopout0" aria-expanded="true" aria-controls="accordionPopout0">
								Foto Kegiatan
							</button>
						</h2>
						<div id="accordionPopout0" class="accordion-collapse collapse" aria-labelledby="headingPopout0" data-bs-parent="#accordionPopout0" style="">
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
						<div id="accordionPopout<?php echo $no ?>" class="accordion-collapse collapse" aria-labelledby="headingPopout<?php echo $no ?>" data-bs-parent="#accordionPopout<?php echo $no ?>" style="">
							<div class="accordion-body">
							<iframe src="<?= $data['lampiran'] ?>" style="width:100%; height:650px;" frameborder="0"></iframe>
							</div>
						</div>
					</div>
				</div>
	<?php $no++; }}} ?>
  </div>
</div>

