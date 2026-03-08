<style>
th{
	width: 5%;
	margin: 0;
}
</style>
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="accordion mt-3 mb-4" id="accordionPanelsStayOpenExample">
			<div class=" accordion-item active">
				<h2 class="accordion-header" id="headingPopoutTwo">
					<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutTwo" aria-expanded="true" aria-controls="accordionPopoutTwo">
						Profil Organisasi
					</button>
				</h2>
				<div id="accordionPopoutTwo" class="accordion-collapse collapse" aria-labelledby="headingPopoutTwo" data-bs-parent="#accordionPanelsStayOpenExample" style="">
					<div class="">
						<div class="table-responsive">
						<table class="table table-hover">
						<tbody>
								
								<tr>
										<th>Jenis Organisasi</th>
										<td><?= $fullData['tipe_organisasi'] ?></td>
										<th>Email Organisasi</th>
										<td><?= $fullData['email_ormawa'] ?></td>
								</tr>
								<tr>
										<th>Nama Organisasi</th>
										<td><?= $fullData['nama_organisasi'] ?></td>
										<th>Website</th>
										<td><?= $fullData['website'] ?></td>
								</tr>
								<tr>
										<th>Visi</th>
										<td><?= $fullData['visi'] ?></td>
										<th>Misi</th>
										<td><?= $fullData['misi_unit'] ?></td>
								</tr>
								<tr>
										<th>Nama Ketua</th>
										<td><?php 
											if($fullData['pengurus'] == 'null' or $fullData['pengurus'] === NULL){
												echo "";
											}else {
											$arr = json_decode($fullData['pengurus'], true);
											echo $arr['nim'][0].' - '.$arr['nama'][0];	} ?></td>
										<th>Facebook</th>
										<td><?= $fullData['facebook'] ?></td>
								</tr>
								<tr>
										<th>Pembimbing</th>
										<td><?= $fullData['pembimbing'] ?></td>
										<th>Instagram</th>
										<td><?= $fullData['instagram'] ?></td>
								</tr>
								<tr>
										<th>Jumlah Anggota</th>
										<td><?= $fullData['jumlah_anggota'].' Mahasiswa' ?></td>
										<th>Twitter</th>
										<td><?= $fullData['twitter'] ?></td>
										
								</tr>
								<tr>
										<th>Jumlah Anggota Aktif</th>
										<td><?= $fullData['anggota_aktif'].' Mahasiswa' ?></td>
										<th>Line</th>
										<td><?= $fullData['line'] ?></td>
										
								</tr>
								<tr>
										<th>Telepon</th>
										<td><?= $fullData['telp'] ?></td>
										<th>Alamat Surat/Dihubungi</th>
										<td><?= $fullData['alamat_surat'] ?></td>
								</tr>
								<tr>
										<th>Tahun Berdiri</th>
										<td><?= date('d-m-Y', strtotime($fullData['tahun_berdiri'])) ?></td>
										<th>Alamat Sekretariat</th>
										<td><?= $fullData['alamat_sekretariat'] ?></td>
										
								</tr>
								<tr>
										<th>Jadwal Kegiatan/Latihan</th>
										<td><?= $fullData['jadwal_kegiatan'] ?></td>
										<th>Bentuk/Ukuran Ruang Sekretariat</th>
										<td><?= $fullData['bentuk_sekretariat'] ?></td>
								</tr>
								<tr>
										<th>Tempat Kegiatan/Latihan</th>
										<td><?= $fullData['tempat_kegiatan'] ?></td>
										<th>Rencana Kegiatan Tahun Berikutnya</th>
										<td><?= $fullData['rencana_kegiatan'] ?></td>
								</tr>
								<tr>
										<th>Kegiatan Besar Tahun Sebelumnya</th>
										<td><?= $fullData['kegiatan_sebelum'] ?></td>
										<th>Kegiatan Rutin</th>
										<td><?= $fullData['rutin'] ?></td>
								</tr>
								<tr>
										<th>Logo</th>
										<td><img src="https://kemahasiswaan.itb.ac.id/assets/berkas_kegiatan/<?= $fullData['logo'] ?>" alt="" width="80"></td>
										<th>Kegiatan Non Rutin</th>
										<td><?= $fullData['non_rutin'] ?></td>
								</tr>
							</tbody>
						</table>
						</div>
							
					</div>
				</div>
			</div>
		</div>  	
		<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingTwo">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutOne">
						<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
							Pengurus Organisasi
						</button>
					</h2>
					<div id="accordionPopoutOne" class="accordion-collapse collapse" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body table-responsive">
							<table class="table table-bordered table-responsive">
							<tr>
								<th>Jabatan</th>
								<th>Nama</th>
								<th>Program Studi</th>
								<th>Email</th>
								
							</tr>
							<?php 
							$i=0;
							if($fullData['pengurus'] == 'null' or $fullData['pengurus'] === NULL){ ?>
								<tr>
									<td><?php echo "Tidak ada Data" ?></td>
									<td><?php echo "Tidak ada Data" ?></td>
									<td><?php echo "Tidak ada Data" ?></td>
									<td><?php echo "Tidak ada Data" ?></td>
								</tr>
							<?php }else {
							foreach($arr['jabatan'] as $value) { ?>
								<tr>
									<td><?php echo (isset($value) ? $value : '') ?></td>
									<td><?php echo (isset($arr['nim'][$i]) ? $arr['nim'][$i] : '').' - '.(isset($arr['nama'][$i]) ? $arr['nama'][$i] : '') ?></td>
									<td><?php echo (isset($arr['prodi'][$i]) ? $arr['prodi'][$i] : '') ?></td>
									<td><?php echo (isset($arr['email'][$i]) ? $arr['email'][$i] : '') ?></td>
								</tr>
								<?php $i++; } }?>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="accordion mt-3 mb-4" id="panelsStayOpen-headingThree">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutThree">
						<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutThree" aria-expanded="true" aria-controls="accordionPopoutThree">
							Kegiatan Organisasi
						</button>
					</h2>
					<div id="accordionPopoutThree" class="accordion-collapse collapse" aria-labelledby="headingPopoutThree" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body">
						<form action="" id="form-filter">
						<div class="row mb-4">
							<div class="col">
								<label for="nama_beasiswa" class="form-label">Tanggal Awal</label>
								<input type="date" class="form-control" id="tgl_awal" name="tgl_awal"  aria-describedby="defaultFormControlHelp">
								<div id="defaultFormControlHelp" class="form-text">
									We'll never share your details with anyone else.
								</div>
							</div>
							<div class="col">
								<label for="nama_beasiswa" class="form-label">Tanggal Akhir</label>
								<input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" aria-describedby="defaultFormControlHelp">
								<div id="defaultFormControlHelp" class="form-text">
									We'll never share your details with anyone else.
								</div>
							</div>
							<div class="col align-self-center">
								<button type="button" class="btn rounded-pill btn-outline-info" id="btn-filter">Lihat Perubahan</button>
								<button type="button" class="btn rounded-pill btn-outline-danger" id="btn-reset">Reset</button>
							</div>
						</div>
						</form>
						<div class="table-responsive text-nowrap">
							<table id='table_kegiatan' class='table table table-responsive'>

								<thead>
									<tr>
										<th>Tanggal Kegiatan</th>
										<th>Nama Kegiatan</th>
										<th>Nama Event</th>
									</tr>
								</thead>
								<tbody>

								</tbody>
								<tfoot>
									<tr>
										<th>Tanggal Kegiatan</th>
										<th>Nama Kegiatan</th>
										<th>Nama Event</th>
									</tr>
								</tfoot>
							</table>
						</div>

						</div>
					</div>
				</div>
			</div>
		</div>
  </div>
</div>
<script>
	$(function() {
	var table_kegiatan = $('#table_kegiatan').DataTable({
		"order": [[ 0, 'desc' ]],
		"paging": false,
		"searching": false,
		"ordering": true,
     	"serverSide" : false,
		"autoWidth": true,
		"deferRender": true,
		"scroller": true,
		"data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('SiRajin/orgKegiatanList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.org = <?php echo $_POST['id'];?>;
			data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
		}
	},
	columns: [
		{ data: 'waktu_kegiatan_event', 
			render: function (data, type, row) {
			$.fn.dataTable.moment( 'DD-MM-YYYY' );
			date = moment(new Date(data).toString()).format('DD-MM-YYYY')
			var str = date;
			var res = str.substring(0,15);
			return res;
        	}
				},
		{ data: 'nama_kegiatan', name: 'nama_kegiatan'},
		{ data: 'nama_event', name: 'nama_event'},
	]

//Set column definition initialisation properties.
	});
	$('#btn-filter').click(function(){ //button filter event click
        table_kegiatan.ajax.reload();  //just reload table
	});
	$('#btn-reset').click(function(){ //button reset event click
        $('#form-filter')[0].reset();
        table_kegiatan.ajax.reload();  //just reload table
	});
});
</script>
