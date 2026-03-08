<?php 
	foreach($databytgl as $data) { ?>
<div class="card mt-4 shadow-sm lift mb-3" style="display: flex; opacity: 1;">
	<div class="card-body">
		<div class="d-flex align-items-center">
			<div class="mr-lg-4 mr-3 flex-shrink-0">
				<img src="https://kemahasiswaan.itb.ac.id/assets/berkas_kegiatan/<?= $data['logo'] ?>" alt="" width="80">
			</div>
			<div class="col col border-start ms-2 ps-2">
				<p class="card-text"><?= $data['waktu_kegiatan_event'] ?></p>	
				<h5 class="card-title"><?= $data['nama_kegiatan'] ?></h5>
				<div class="row justify-content-between">
					<div class="col-4 align-self-center mt-1">
					<a onclick="detailOrgFromCard(<?= $data['id_org'] ?>)" style="cursor: pointer; color: #5f61e6;"><?= $data['singkatan'] ?></a>
					</div>
					<div class="col-5 text-end">
					<button onclick="detailFromCard(<?= $data['id'] ?>)" type="button" class="btn rounded-pill btn-outline-info" id="btn-filter">Lihat Detail</button>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>
<?php } ?>

<!-- Modal -->
<div class="modal fade" id="detailmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="modaldetail">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="orgmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="" id="modalorg">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<script>
function detailFromCard(id_kegiatan) {  
var id = id_kegiatan;  
$.ajax({  
	url : "<?php echo base_url('SiRajin/get_Full_data') ?>", 
	type:"POST",  
	data:{id:id},  
	success:function(data){
	//alert(data);  
		$('#modaldetail').html(data);  
		$('#detailmodal').modal("show");  
	}  
}); 
}

function detailOrgFromCard(id_org) {  
var id = id_org;  
$.ajax({  
	url : "<?php echo base_url('SiRajin/get_org_data') ?>", 
	type:"POST",  
	data:{id:id},  
	success:function(data){
	//alert(data);  
		$('#modalorg').html(data);  
		$('#orgmodal').modal("show");  
	}  
}); 
}
</script>





