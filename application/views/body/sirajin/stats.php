<style>
.chart-wrapper {
  min-height: 250px;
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
					<h2 class="accordion-header" id="headingPopoutTwo">
						<button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutTwo" aria-expanded="true" aria-controls="accordionPopoutTwo">
							Grafik Organisasi Kemahasiswaan
						</button>
					</h2>
					<div id="accordionPopoutTwo" class="accordion-collapse collapse show" aria-labelledby="headingPopoutTwo" data-bs-parent="#accordionPopout" style="">
						<div class="accordion-body">
							<div class="card-body">
								<div class="col-12 row mb-2">
									<div class="col-md-5">
										<div>
										<canvas id="piechart"></canvas>
										</div>
									</div>
									<div class="col-md-1">
									</div>
									<div class="col-md-6">
									<div class="card-header header-elements">
										<div class="mb-4">
											<h5 class="card-title mb-0 mt-1">Jumlah Kegiatan Organisasi Kemahasiswaan</h5>
											<small class="text-muted"><?php echo array_sum(array_column($graph,'jumlah'));?> Kegiatan</small>
											</div>
										</div>
										<div class="chart-wrapper">
										<canvas id="linechart"></canvas>
										</div>
									</div>
								</div>
							</div>
							<!-- <div class="card mt-4"> 
								<div class="card-body ">
								<canvas id="barchart" width="400" height="150"></canvas>
								</div>
							</div> -->
						</div>
					</div>
				</div>
			</div>  	

			<div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout2">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutOne">
						<button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutThree" aria-expanded="true" aria-controls="accordionPopoutThree">
							Angka Statistik Organisasi Kemahasiswaan
						</button>
					</h2>
					<div id="accordionPopoutThree" class="accordion-collapse collapse show" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout2" style="">
						<div class="accordion-body">
							<div class="card-title row mb-2 justify-content-center">
								<div class="col-10">
									<form action="" id="form-filter">
									<select name="select" class="form-control form-select text-center" id="dropdownYear2" >
									</select>
									</form>
								</div>
							</div>
							<div class="row g-3">
								<div class="col-1">
								</div>
								<div class="col-md-5 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-4">
												<h5 class="mb-0">Bansos Dana Operasional</h5>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-wallet-alt bx-md bx-burst-hover border-circle text-primary' ></i>
														<h4 class="mb-2 mt-2" id="opr1">Rp. </h4>
														<small class="text-primary text-wrap fw-semibold">Jumlah Pendanaan</small>
													</a>
													<div class="row row-bordered mt-1 ms-1 me-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td id="opr2" class="text-end set-pointer text-primary" onclick="listDataOrmawa('1','1')">Rp. </td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td id="opr3" class="text-end set-pointer text-primary"  onclick="listDataOrmawa('1','2')">Rp. </td>
																</tr>
															</table>
														</div>
													</div>
													<hr>
													<div class="row row-bordered mt-1 ms-2">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td class="set-pointer text-primary " id="opr4" onclick="listDataOrmawa('1','1','1')"></td>
																</tr>
																<tr>
																	<th>Direvisi</th>
																	<td class="set-pointer text-primary " id="opr5" onclick="listDataOrmawa('1','1','2')"></td>
																</tr>
																<tr>
																	<th>Direview</th>
																	<td class="set-pointer text-primary " id="opr6" onclick="listDataOrmawa('1','1','3')"></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " id="opr7" onclick="listDataOrmawa('1','1','4')"></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " id="opr8" onclick="listDataOrmawa('1','1','5')"></td>
																</tr>
																<tr>
																	<th>pengajuan LPJ</th>
																	<td class="set-pointer text-primary " id="opr9" onclick="listDataOrmawa('1','1','6')"></td>
																</tr>
																<tr>
																	<th>LPJ Direvisi</th>
																	<td class="set-pointer text-primary " id="opr10" onclick="listDataOrmawa('1','1','7')"></td>
																</tr>
																<tr>
																	<th>LPJ Ditolak</th>
																	<td class="set-pointer text-primary " id="opr11" onclick="listDataOrmawa('1','1','8')"></td>
																</tr>
																<tr>
																	<th>LPJ Disetujui</th>
																	<td class="set-pointer text-primary " id="opr12" onclick="listDataOrmawa('1','1','9')"></td>
																</tr>
																<tr>
																	<th>Total</th>
																	<td id="opr13"></td>
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
								<div class="col-md-5 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-4">
												<h5 class="mb-0">Bansos Pengabdian Masyarakat</h5>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-group bx-md bx-burst-hover border-circle text-primary' ></i>
														<h4 class="mb-2 mt-2" id="pengmas1">Rp. </h4>
														<small class="text-primary text-wrap fw-semibold">Jumlah Pendanaan</small>
													</a>
													<div class="row row-bordered mt-1 ms-1 me-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td id="pengmas2" class="text-end set-pointer text-primary" onclick="listDataOrmawa('2','1')">Rp. </td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td id="pengmas3" class="text-end set-pointer text-primary" onclick="listDataOrmawa('2','2')">Rp. </td>
																</tr>
															</table>
														</div>
													</div>
													<hr>
													<div class="row row-bordered mt-1 ms-2">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td class="set-pointer text-primary " id="pengmas4" onclick="listDataOrmawa('2','1','1')"></td>
																</tr>
																<tr>
																	<th>Direvisi</th>
																	<td class="set-pointer text-primary " id="pengmas5" onclick="listDataOrmawa('2','1','2')"></td>
																</tr>
																<tr>
																	<th>Direview</th>
																	<td class="set-pointer text-primary " id="pengmas6" onclick="listDataOrmawa('2','1','3')"></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " id="pengmas7" onclick="listDataOrmawa('2','2','4')"></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " id="pengmas8" onclick="listDataOrmawa('2','1','5')"></td>
																</tr>
																<tr>
																	<th>pengajuan LPJ</th>
																	<td class="set-pointer text-primary " id="pengmas9" onclick="listDataOrmawa('2','1','6')"></td>
																</tr>
																<tr>
																	<th>LPJ Direvisi</th>
																	<td class="set-pointer text-primary " id="pengmas10" onclick="listDataOrmawa('2','1','7')"></td>
																</tr>
																<tr>
																	<th>LPJ Ditolak</th>
																	<td class="set-pointer text-primary " id="pengmas11" onclick="listDataOrmawa('2','1','8')"></td>
																</tr>
																<tr>
																	<th>LPJ Disetujui</th>
																	<td class="set-pointer text-primary " id="pengmas12" onclick="listDataOrmawa('2','2','9')"></td>
																</tr>
																<tr>
																	<th>Total</th>
																	<td id="pengmas13"></td>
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

<div class="modal fade" id="dataModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Data <span id="exampleModalLabel2"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="modal-body" id="your_modal_detail2">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>
<?php
	$i = 1;
	// $barval = implode(', ', array_column(array_slice($bar, 1, 13), 'jumlah'));
	// $barlegend = '`'.implode('`, `', array_column(array_slice($bar, 1, 13), 'bulan')).'`';
	$lineyval = implode(', ', array_column($graph, 'jumlah'));
	$pielegend = '`'.implode('`, `', array_column($pie, 'singkatan')).'`';
	$pieval = implode(', ', array_column($pie, 'jumlah'));
?>

<script>
let nf = new Intl.NumberFormat('en-US');

$(document).ready(function() {
	var datenow = new Date().getFullYear() 
	getStatistik(datenow)

});

$('#dropdownYear2').each(function() {

	var year = (new Date()).getFullYear();
	var current = year;
	year -= 4;
	for (var i = 0; i < 5; i++) {

		if ((year+i) == current)

			$(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');

		else

			$(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');

	}

})

$("#dropdownYear2").on("change",function(){
	var tahun = $(this).val();
	getStatistik(tahun);
});

function getStatistik(tahun)
{
	selectedYear = tahun
	$.ajax({
		url : "<?php echo base_url('SiRajin/get_sirajin_stats') ?>",
		type: "post",
		data: {"tahun":selectedYear},
		success : function(data){
			//alert(data);
			getDataormawa2(data)
		}
	});
}

function getDataormawa2(ormawa){
	var obj = JSON.parse(ormawa);
	
	document.getElementById(`opr1`).innerHTML = "Rp. "+nf.format(obj[`opr1`].ab);
	document.getElementById(`opr2`).innerHTML = "Rp. "+nf.format(obj['opr2'].a);
	document.getElementById(`opr3`).innerHTML = "Rp. "+nf.format(obj['opr3'].a);
	for (let i = 4; i <=13; i++) 
	{
	document.getElementById(`opr${i}`).innerHTML = nf.format(obj[`opr${i}`].a);
	}

	document.getElementById(`pengmas1`).innerHTML = "Rp. "+nf.format(obj[`pengmas1`].ab);
	document.getElementById(`pengmas2`).innerHTML = "Rp. "+nf.format(obj['pengmas2'].a);
	document.getElementById(`pengmas3`).innerHTML = "Rp. "+nf.format(obj['pengmas3'].a);
	for (let i = 4; i <=13; i++) 
	{
	document.getElementById(`pengmas${i}`).innerHTML = nf.format(obj[`pengmas${i}`].a);
	}
}

</script>

<script>
const yellowColor = '#ffe800';
let borderColor, gridColor, tickColor;

  borderColor = '#f0f0f0';
  gridColor = '#f0f0f0';
  tickColor = 'rgba(0, 0, 0, 0.75)'; // x & y axis tick color

var xValues = [<?php
			foreach ($graph as $data) {
			$dt = DateTime::createFromFormat('!m-Y', $data['bulan']);
			echo "'" . $dt->format('M - y') ."',";
			}
		?>];
var yValues = [<?php echo $lineyval; ?>];

const lineChart = document.getElementById('linechart');
const lineChartVar = new Chart(lineChart, {
	plugins: [ChartDataLabels],
	type: 'line',
	data: {
		labels: xValues,
		datasets: [
		{
			label: "Jumlah Kegiatan",
			data: yValues,
			borderColor: config.colors.primary,
			tension: 0.5,
			pointStyle: 'circle',
			backgroundColor: config.colors.primary,
			fill: false,
			pointBorderColor: 'transparent',
			pointHoverBackgroundColor: config.colors.primary
		}
		]
	},
	options: {
		onHover: (event, chartElement) => {
			event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
		},
		responsive: true,
		maintainAspectRatio: false,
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
			stepSize: 100
			},
			grid: {
			color: borderColor,
			drawBorder: false,
			borderColor: borderColor
			}
		}
		},
		plugins: {
			legend: {
				display: false
			},
			datalabels: {
				anchor: 'end',
				align: 'end',
			}
		},
		onClick: (event, elements, chart) => {
			getList(elements,xValues)
		}
	}
});

</script>

<script>
const data = {
	labels: [<?php echo $pielegend; ?>],
	datasets: [
		{
			data: [<?php echo $pieval; ?>],
	// Notice the borderColor 
			backgroundColor: [
				'rgba(255, 99, 132, 0.85)',
				'rgba(255, 159, 64, 0.85)',
				'rgba(255, 205, 86, 0.85)',
				'rgba(75, 192, 192, 0.85)',
				'rgba(54, 162, 235, 0.85)',
			],
			borderWidth: 1,
			pointStyle: 'rectRounded',
			borderColor: [
				'rgb(255, 99, 132)',
				'rgb(255, 159, 64)',
				'rgb(255, 205, 86)',
				'rgb(75, 192, 192)',
				'rgb(54, 162, 235)',
				'rgb(153, 102, 255)',
				'rgb(201, 203, 207)'
			],
		}
	]
};

const piechart = document.getElementById('piechart');
const piechartVar = new Chart(piechart, {
	plugins: [ChartDataLabels],
	type: 'doughnut',
	data: data,
	options: {
		onHover: (event, chartElement) => {
			event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
		},
		responsive: true,
		maintainAspectRatio: false,
		animation: {
			duration: 500
		},
		cutout: '64%',
		plugins: {
			legend: {
				position: 'right',
				labels: {
					boxWidth: 10
				}
			},
			title: {
				display: true,
				text: '<?php echo "Jumlah Kegiatan Per Ormawa Bulan ", date("F", strtotime(date("Y-m-d"))); ?>',
				font: {
					size: 15
				}
			},
		},
		onClick: (event, elements, chart) => {
			getList(elements,data.labels)
		}
	},
});

</script>

<script>
function getList(points,label){
	if (points[0]) {     
		const dataset = points[0].datasetIndex
		const datapoint = points[0].index
		const clickedLabel = label[datapoint]

		document.getElementById(`exampleModalLabel2`).innerHTML = clickedLabel

		$.ajax({
		url : "<?php echo base_url('SiRajin/get_list_graph') ?>",
		type:"POST",  
		data:{date:clickedLabel},  
		success:function(data){
			$('#your_modal_detail2').html(data);  
			$('#dataModal2').modal("show");
			}  
		}); 
	}
}

function listDataOrmawa(tipe,id_status,status=false) {  
	var id = id_status;  
	var id_tipe = tipe; 
	var status = status; 
	var tahun = $("#dropdownYear2").val();
	$.ajax({
		url : "<?php echo base_url('SiRajin/get_list_stat') ?>",
		type:"POST",  
		data:{id:id,tipe:id_tipe,status:status,tahun:tahun},  
		success:function(data){
			$('#your_modal_detail').html(data);  
			$('#dataModal').modal("show");
		}  
	}); 
}
</script>

<!-- 
<script>
	var bardata = [<?php echo $barval; ?>];
	const labels = [<?php echo $barlegend; ?>];
	const barchart = new Chart("barchart", {
    data: {
        datasets: [{
            type: 'bar',
			data: bardata,
			backgroundColor: [
				'rgba(255, 99, 132, 0.2)',
			],
			borderColor: [
				'rgb(255, 99, 132)',
			],
			borderWidth: 1
        }, 
		{
            type: 'line',
            data: bardata,
			borderColor: "#3e95cd",
			tension: 0.3,
        }],
        labels: labels
    },
    options: {
		scales: {
            y: {
                ticks: {
                    // Include a dollar sign in the ticks
                    callback: function(value, index, ticks) {
                        return 'Rp. ' + Chart.Ticks.formatters.numeric.apply(this, [value, index, ticks]);
                    }
                }
            }
        },
		responsive: true,
		plugins: {
			legend: {
				display: false,
			},
			title: {
				display: true,
				text: 'Pendanaan Kegiatan Ormawa'
			},
			tooltips: {
				callbacks: {
					label: function(tooltipItem, data) {
					return 'Rp. ' + bardata;
					}
				}
   			}
		}
  	},
	});

</script> -->
