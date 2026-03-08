<style>
.chart-wrapper {
  min-height: 300px;
}
.set-pointer {
	cursor: pointer;
}
</style>
<div class="container mb-4">
  <div class=" mb-4">
    <div class="row">
			<div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutOne">
						<button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
							Angka Statistik Prestasi
						</button>
					</h2>
					<div id="accordionPopoutOne" class="accordion-collapse collapse show" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body">
							<div class="row g-3">
								<div class="col-1">
								</div>
								<div class="col-md-5 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-3">
												<h5 class="mb-0">Prestasi</h5>
											</div>
											<div class="mt-3 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-trophy bx-md bx-burst-hover border-circle text-primary' ></i>
														<a href="<?= site_url('SiPrestasi/siprestasi_list') ?>" class="">
														<h2 class="mb-2 text-primary" ><?php print(number_format($allPrestasi)) ?></h2>
														</a>
														<small class=" text-wrap fw-semibold">Jumlah Data Prestasi</small>
													</a>
													<div class="row row-bordered mt-1 ms-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Belum Disetujui</th>
																	<td class="set-pointer text-primary " onclick="listDataPrestasi('status','0',false)"><?php print(number_format($PrestasiBelumDisetujui)) ?></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " onclick="listDataPrestasi('status','1',false)"><?php print(number_format($Prestasiisetujui)) ?></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " onclick="listDataPrestasi('status','2',false)"><?php print(number_format($PrestasiDitolak)) ?></td>
																</tr>
															</table>
														</div>
													</div>
													<hr>
													<div class="row row-bordered mt-1 ms-1">
														<div class="col">
															<table class="table table-borderless">
															<?php 
															$i = 1;
															foreach($alljenis as $alljuara){

																if ($alljuara['b'] == 4 or $alljuara['b'] == 5) { 

																echo "<tr>
																	<th>Juara Harapan {$alljuara['b']}</th>";

																}elseif (in_array($alljuara['b'], array(1,2,3))) {

																	echo "<tr>
																	<th>Juara {$alljuara['b']}</th>";
																	
																}else {
																	echo "<tr>
																	<th>Lain - Lain </th>";
																}?>
																	<td class="set-pointer text-primary " onclick="listDataPrestasi('juara','<?php echo $i ?>',false)"><?php print(number_format($alljuara['a'])) ?></td>
																</tr>
															<?php $i++;	}
															?>
																
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
								<div class="col-md-5 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title row mt-2">
												<form action="" id="form-filter">
													<select id='sel_lingkup' class="form-control  text-center form-select" >
													<?php 
														foreach($lingkup as $listtingkat){
															echo "<option value='".$listtingkat."'><h5>Tingkat ".$listtingkat."</h5></option>";
														}
													?>
													</select>
												</form>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-trophy bx-md bx-burst-hover border-circle text-primary' ></i>
														<h2 class="mb-2 set-pointer text-primary" id="jumlah_all"onclick="listDataPrestasi()"></h2>
														<small class="text-wrap fw-semibold">Jumlah Data Prestasi</small>
													</a>
													<div class="row row-bordered mt-1 ms-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Belum Disetujui</th>
																	<td class="set-pointer text-primary " id="lingkup_bs" onclick="listDataPrestasi('status','0')"></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " id="lingkup_s" onclick="listDataPrestasi('status','1')"></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " id="lingkup_t" onclick="listDataPrestasi('status','2')"></td>
																</tr>
															</table>
														</div>
													</div>
													<hr>
													<div class="row row-bordered mt-1 ms-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Juara 1</th>
																	<td class="set-pointer text-primary " id="j1" onclick="listDataPrestasi('juara','1')"></td>
																</tr>
																<tr>
																	<th>juara 2</th>
																	<td class="set-pointer text-primary " id="j2" onclick="listDataPrestasi('juara','2')"></td>
																</tr>
																<tr>
																	<th>juara 3</th>
																	<td class="set-pointer text-primary " id="j3" onclick="listDataPrestasi('juara','3')"></td>
																</tr>
																<tr>
																	<th>juara Harapan 1</th>
																	<td class="set-pointer text-primary " id="j4" onclick="listDataPrestasi('juara','4')"></td>
																</tr>
																<tr>
																	<th>juara Harapan 2</th>
																	<td class="set-pointer text-primary " id="j5" onclick="listDataPrestasi('juara','5')"></td>
																</tr>
																<tr>
																	<th>Lain - Lain</th>
																	<td class="set-pointer text-primary " id="j6" onclick="listDataPrestasi('juara','6')"></td>
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout">
				<div class=" accordion-item">
					<h2 class="accordion-header" id="headingTwo">
						<button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-2" aria-expanded="false">
							Grafik Statistik Prestasi
						</button>
					</h2>
					<div id="accordionWithIcon-2" class="accordion-collapse collapse">
						<div class="accordion-body">
							
							<div class="card-body">
								<div class="col-12 row mb-6 g-3">
									<div class="col-md-6 border-bottom">
										<div class="card-header header-elements">
											<div class="mb-4">
											<h5 class="card-title mb-0 mt-1">Perolehan Penghargaan Tingkat Internasional</h5>
											<small class="text-muted"><span id="jumlah1"></span> Penghargaan</small>
											</div>
										</div>
										<div class="chart-wrapper">
										<canvas id="linechart1"></canvas>
										</div>
									</div>
									<div class="col-md-6 border-bottom">
										<div class="card-header header-elements">
											<div class="mb-4">
											<h5 class="card-title mb-0 mt-1">Perolehan Penghargaan Tingkat Regional/Asia</h5>
											<small class="text-muted"><span id="jumlah2"></span> Penghargaan</small>
											</div>
										</div>
										<div class="chart-wrapper">
										<canvas id="linechart2"></canvas>
										</div>
									</div>
								</div>
								<div class="mt-4"></div>
								<div class="col-12 row mb-2 g-3">
									<div class="col-md-6 border-bottom">
										<div class="card-header header-elements">
											<div class="mb-4">
											<h5 class="card-title mb-0 mt-1">Perolehan Penghargaan Tingkat Nasional</h5>
											<small class="text-muted"><span id="jumlah3"></span> Penghargaan</small>
											</div>
										</div>
										<div class="chart-wrapper">
										<canvas id="linechart3"></canvas>
										</div>
									</div>
									<div class="col-md-6 border-bottom">
										<div class="card-header header-elements">
											<div class="mb-4">
											<h5 class="card-title mb-0 mt-1">Perolehan Penghargaan Tingkat Provinsi</h5>
											<small class="text-muted"><span id="jumlah4"></span> Penghargaan</small>
											</div>
										</div>
										<div class="chart-wrapper">
										<canvas id="linechart4"></canvas>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
  	</div>
	</div>
</div>

<div class="modal fade" id="dataModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="your_modal_detail">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="dataModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="your_modal_detail3">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>
<?php
	$linelegend = '`'.implode('`, `', array_column($line1, 'mon')).'`';
	for ($i=1;$i<=5;$i++)
	{
		$lineval1["{$i}"] = implode(', ', array_column($line1, "j{$i}"));
		$lineval2["{$i}"] = implode(', ', array_column($line2, "j{$i}"));
		$lineval3["{$i}"] = implode(', ', array_column($line3, "j{$i}"));
		$lineval4["{$i}"] = implode(', ', array_column($line4, "j{$i}"));
	}
?>
<script type="text/javascript">
	let nf = new Intl.NumberFormat('en-US');


	$(document).ready(function() {

		getStatistik('Internasional');

	});

	$("#sel_lingkup").on("change",function(){
		var lingkup = $(this).val();
	
		getStatistik(lingkup);
	});

	function getStatistik(lingkup)
	{
		selectedLingkup = lingkup;
		$.ajax({
			url : "<?php echo base_url('SiPrestasi/get_siprestasi_stats') ?>",
			type: "post",
			data: {"lingkup":selectedLingkup},
			success : function(data){
				//alert(data);
				getDataLingkup(data)
			}
		});
	}

	function getDataLingkup(lingkup)
	{
		var obj = JSON.parse(lingkup);
		document.getElementById("jumlah_all").innerHTML = nf.format(obj['fullData'][0].a);
		document.getElementById("lingkup_bs").innerHTML = nf.format(obj['fullData'][1].a);
		document.getElementById("lingkup_s").innerHTML = nf.format(obj['fullData'][2].a);
		document.getElementById("lingkup_t").innerHTML = nf.format(obj['fullData'][3].a);

		temp = 4
		for (let i = 1; i <= 6; i++) 
		{
		document.getElementById(`j${i}`).innerHTML = nf.format(obj['fullData'][temp].a);
		temp++;
		}
	}

</script>

<script>
function listDataPrestasi(tipe=null,id_tipe=null,lingkup=true) {  
	var id = id_tipe;  
	var tipe = tipe;
	if(lingkup == true)
	{
		var lingkup = $("#sel_lingkup").val();
	}else{
		var lingkup = null;

	}
	$.ajax({  
		url : "<?php echo base_url('SiPrestasi/get_list_stat') ?>", 
		type:"POST",  
		data:{id:id,tipe:tipe,lingkup:lingkup},  
		success:function(data){
		//alert(data);  
			$('#your_modal_detail').html(data);  
			$('#dataModal').modal("show");
		}  
	}); 
}
</script>

<script>
const yellowColor = '#ffe800';
let borderColor, gridColor, tickColor;

borderColor = '#f0f0f0';
gridColor = '#f0f0f0';
tickColor = 'rgba(0, 0, 0, 0.75)'; // x & y axis tick color

var opt = {
	onHover: (event, chartElement) => {
		event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
	},
      responsive: true,
      maintainAspectRatio: false,
	  plugins: {
			legend: {
				labels: {
					boxWidth: 13
				}
			},
		},
      scales: {
        x: {
          grid: {
            color: borderColor,
            drawBorder: false,
            borderColor: borderColor
          },
        },
        y: {
          scaleLabel: {
            display: true
          },
          ticks: {
            stepSize: 10
          },
          grid: {
            color: borderColor,
            drawBorder: false,
            borderColor: borderColor
          }
        }
      },
	  onClick: (event, elements, chart) => {
		if (elements[0]) {     
			var id = event.native.target.id

			if(id == 'linechart1')
			{
				getList(elements,'Internasional')
			}else if(id == 'linechart2')
			{
				getList(elements,'Regional/Asia')
			}else if(id == 'linechart3')
			{
				getList(elements,'Nasional')
			}else if(id == 'linechart4')
			{
				getList(elements,'Provinsi')
			}
		}
		}
	}

var lineval = [];

lineval[1] = [[<?php echo $lineval1["1"]; ?>],[<?php echo $lineval1["2"]; ?>],[<?php echo $lineval1["3"]; ?>],[<?php echo $lineval1["4"]; ?>],[<?php echo $lineval1["5"]; ?>]]
lineval[2] = [[<?php echo $lineval2["1"]; ?>],[<?php echo $lineval2["2"]; ?>],[<?php echo $lineval2["3"]; ?>],[<?php echo $lineval2["4"]; ?>],[<?php echo $lineval2["5"]; ?>]]
lineval[3] = [[<?php echo $lineval3["1"]; ?>],[<?php echo $lineval3["2"]; ?>],[<?php echo $lineval3["3"]; ?>],[<?php echo $lineval3["4"]; ?>],[<?php echo $lineval3["5"]; ?>]]
lineval[4] = [[<?php echo $lineval4["1"]; ?>],[<?php echo $lineval4["2"]; ?>],[<?php echo $lineval4["3"]; ?>],[<?php echo $lineval4["4"]; ?>],[<?php echo $lineval4["5"]; ?>]]

var xValues = [<?php echo $linelegend; ?>];
var listdata = []
for (let i = 1; i <= 4; i++) 
{
	listdata[i] = {

      labels: xValues,
      datasets: [
        {
		  label: "Juara 1",
          data: lineval[i][0],
          borderColor: '#a29bfe',
          pointStyle: 'circle',
          backgroundColor: '#a29bfe',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#a29bfe'
        },
		{
		  label: "Juara 2",
          data: lineval[i][1],
		  borderColor: '#2980b9',
          pointStyle: 'circle',
          backgroundColor: '#2980b9',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#2980b9'
        },
		{
		  label: "Juara 3",
          data: lineval[i][2],
          borderColor: '#ee5253',
          pointStyle: 'circle',
          backgroundColor: '#ee5253',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#ee5253'
        },
		{
		  label: "Juara Harapan 1",
          data: lineval[i][3],
          borderColor: '#ff9f43',
          pointStyle: 'circle',
          backgroundColor: '#ff9f43',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#ff9f43'
        },
		{
		  label: "Juara Harapan 2",
          data: lineval[i][4],
          borderColor: '#10ac84',
          pointStyle: 'circle',
          backgroundColor: '#10ac84',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#10ac84'
        },
      ]
    }
}

const lineChart1 = document.getElementById('linechart1');
lineChartVar1 = new Chart(lineChart1, {
	type: 'line',
	data: listdata[1],
	options: opt
});

const lineChart2 = document.getElementById('linechart2');
lineChartVar2 = new Chart(lineChart2, {
	type: 'line',
	data: listdata[2],
	options: opt
});

const lineChart3 = document.getElementById('linechart3');
lineChartVar3 = new Chart(lineChart3, {
	type: 'line',
	data: listdata[3],
	options: opt
});

const lineChart4 = document.getElementById('linechart4');
lineChartVar4 = new Chart(lineChart4, {
	type: 'line',
	data: listdata[4],
	options: opt
});

getJumlahPenghargaan(1)
getJumlahPenghargaan(2)
getJumlahPenghargaan(3)
getJumlahPenghargaan(4)

function getJumlahPenghargaan(tingkat)
{
	var jumlah = 0

	for(i=0;i<=4;i++)
	{
		jumlah += lineval[tingkat][`${i}`].reduce((a, b) => a + b, 0)
	}

	document.getElementById(`jumlah${tingkat}`).innerHTML = jumlah
}


function getList(points,lingkup)
{
	var lingkup = lingkup
	var dataset2 = []
	const datapoint = points[0].index
	clickedLabel = xValues[datapoint]
	for(var i = 0; i < points.length; i++)
	{
		dataset2.push(points[i].datasetIndex+1)
	}
	var text = dataset2.toString();
		

	$.ajax({
		url : "<?php echo base_url('SiPrestasi/get_list_stat') ?>", 
		type:"POST",  
		data:{date:clickedLabel,lingkup:lingkup,eq:text},  
		success:function(data){
			$('#your_modal_detail').html(data);  
			$('#dataModal').modal("show");
		}  
	}); 
}

</script>
<!-- <script>
	let values2
	var barChartData = {
	datasets: [
		{
		label: "Juara 1",
		backgroundColor: 'rgba(255, 26, 104, 0.2)',
		borderColor: 'rgba(255, 26, 104, 1)',
		borderWidth: 1,
		data: values2,
		parsing: {
			xAxisKey: 'yp',
			yAxisKey: 'jenis.juara1'
		}
		},
		{
		label: "Juara 2",
		backgroundColor: 'rgba(54, 162, 235, 0.2)',
		borderColor: 'rgba(54, 162, 235, 1)',
		borderWidth: 1,
		data: values2,
		parsing: {
			xAxisKey: 'yp',
			yAxisKey: 'jenis.juara2'
		}
		},
		{
		label: "Juara 3",
		backgroundColor: 'rgba(255, 206, 86, 0.2)',
		borderColor: 'rgba(255, 206, 86, 1)',
		borderWidth: 1,
		data: values2,
		parsing: {
			xAxisKey: 'yp',
			yAxisKey: 'jenis.juara3'
		}
		},
		{
		label: "Juara Harapan 1",
		backgroundColor: 'rgba(75, 192, 192, 0.2)',
		borderColor: 'rgba(75, 192, 192, 1)',
		borderWidth: 1,
		data: values2,
		parsing: {
			xAxisKey: 'yp',
			yAxisKey: 'jenis.juara4'
		}
		},
		{
		label: "Juara Harapan 2",
		backgroundColor: 'rgba(153, 102, 255, 0.2)',
		borderColor: 'rgba(153, 102, 255, 1)',
		borderWidth: 1,
		data: values2,
		parsing: {
			xAxisKey: 'yp',
			yAxisKey: 'jenis.juara5'
		}
		}
	]
	};
	const barconfig = {
		type: "bar",
		data: barChartData,
		options: {
     		responsive: true,
			maintainAspectRatio: false,
			plugins: {
				title: {
					display: true,
					text: 'Perolehan Penghargaan Mahasiswa ITB'
				}
			}
		}
	}

	$(document).ready(function() {
		updateChart('FITB')
	});

	const myChart = new Chart(
		document.getElementById("barchart"),barconfig
	)

	function updateChart(option){

		var values1

		if (option == 'FITB'){
			var fakultas = option;
		}else{
    		var fakultas = option.value
		}
		$.ajax({
		url:"<?php echo base_url('siprestasi/get_siprestasi_barchart') ?>",
		type: 'POST',
		async: false,
		data: {"fakultas":fakultas},
		dataType: 'JSON',
		success:function (data) {
			var values1 = data
			myChart.data.datasets[0].data = values1
			myChart.data.datasets[0].parsing.yAxisKey = `jenis.juara1`
			myChart.data.datasets[1].data = values1
			myChart.data.datasets[1].parsing.yAxisKey = `jenis.juara2`
			myChart.data.datasets[2].data = values1
			myChart.data.datasets[2].parsing.yAxisKey = `jenis.juara3`
			myChart.data.datasets[3].data = values1
			myChart.data.datasets[3].parsing.yAxisKey = `jenis.juara4`
			myChart.data.datasets[4].data = values1
			myChart.data.datasets[4].parsing.yAxisKey = `jenis.juara5`
			myChart.options.plugins.title.text = `Perolehan Penghargaan Fakultas ${fakultas}`
			myChart.update()

		}
		});

	}
</script> -->
