<style>
.chart-wrapper {
  min-height: 250px;
}
.set-pointer {
	cursor: pointer;
}
</style>
<div class="container mb-4">
  <div class="row">
	<div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout5">
				<div class=" accordion-item active">
					<h2 class="accordion-header" id="headingPopoutFive">
						<button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutFive" aria-expanded="true" aria-controls="accordionPopoutFive">
							Angka Statistik Bansos
						</button>
					</h2>
					<div id="accordionPopoutFive" class="accordion-collapse collapse show" aria-labelledby="headingPopoutFive" data-bs-parent="#accordionPopout5" style="">
						<div class="accordion-body">
							<div class="card-title row mb-2">
								<div class="col">
									<form action="" id="form-filter">
									<select name="select" class="form-control form-select text-center" id="dropdownYear" >
									</select>
									</form>
								</div>
							</div>
							<div class="row g-3">
								<div class="col-md-4 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-3">
												<h5 class="mb-0">Pendanaan SKPJK</h5>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-wallet-alt bx-md bx-burst-hover border-circle text-primary' ></i>
														<h4 class="mb-2 mt-2" id="skpjk1">Rp. </h4>
														<small class="text-primary text-wrap fw-semibold">Jumlah Pendanaan</small>
													</a>
													<div class="row row-bordered mt-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td id="skpjk2" class="text-end set-pointer text-primary" onclick="listDataBansos('skpjk','1')">Rp. </td>
																</tr>
																<tr>
																	<th>Proses</th>
																	<td id="skpjk3" class="text-end set-pointer text-primary" onclick="listDataBansos('skpjk','2')">Rp. </td>
																</tr>
																<tr>
																	<th>Selesai</th>
																	<td id="skpjk4" class="text-end set-pointer text-primary" onclick="listDataBansos('skpjk','3')">Rp. </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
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
																	<td class="set-pointer text-primary " id="skpjk6" onclick="listDataBansos('skpjk','1')"></td>
																</tr>
																<tr>
																	<th>Proses</th>
																	<td class="set-pointer text-primary " id="skpjk7" onclick="listDataBansos('skpjk','2')"></td>
																</tr>
																<tr>
																	<th>Selesai</th>
																	<td class="set-pointer text-primary " id="skpjk8" onclick="listDataBansos('skpjk','3')"></td>
																</tr>
																<tr>
																	<th>Total</th>
																	<td id="skpjk5"></td>
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
								<div class="col-md-4 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-3">
												<h5 class="mb-0">Pendanaan UKM</h5>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-group bx-md bx-burst-hover border-circle text-primary' ></i>
														<h4 class="mb-2 mt-2" id="ukm1">Rp. </h4>
														<small class="text-primary text-wrap fw-semibold">Jumlah Pendanaan</small>
													</a>
													<div class="row row-bordered mt-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td id="ukm2" class="text-end set-pointer text-primary" onclick="listDataBansos('ukm','1')">Rp. </td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td id="ukm3" class="text-end set-pointer text-primary" onclick="listDataBansos('ukm','2')">Rp. </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
																</tr>
																<tr>
																	<th> </th>
																	<td> </td>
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
																	<td class="set-pointer text-primary " id="ukm4" onclick="listDataBansos('ukm','1','1')"></td>
																</tr>
																<tr>
																	<th>Direvisi</th>
																	<td class="set-pointer text-primary " id="ukm5" onclick="listDataBansos('ukm','1','2')"></td>
																</tr>
																<tr>
																	<th>Direview</th>
																	<td class="set-pointer text-primary " id="ukm6" onclick="listDataBansos('ukm','1','3')"></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " id="ukm7" onclick="listDataBansos('ukm','2','4')"></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " id="ukm8" onclick="listDataBansos('ukm','1','5')"></td>
																</tr>
																<tr>
																	<th>pengajuan LPJ</th>
																	<td class="set-pointer text-primary " id="ukm9" onclick="listDataBansos('ukm','1','6')"></td>
																</tr>
																<tr>
																	<th>LPJ Direvisi</th>
																	<td class="set-pointer text-primary " id="ukm10" onclick="listDataBansos('ukm','1','7')"></td>
																</tr>
																<tr>
																	<th>LPJ Ditolak</th>
																	<td class="set-pointer text-primary " id="ukm11" onclick="listDataBansos('ukm','1','8')"></td>
																</tr>
																<tr>
																	<th>LPJ Disetujui</th>
																	<td class="set-pointer text-primary " id="ukm12" onclick="listDataBansos('ukm','2','9')"></td>
																</tr>
																<tr>
																	<th>Total</th>
																	<td id="ukm13"></td>
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
								<div class="col-md-4 col-sm-12">
									<div class="card overflow-hidden border" align="center">
											<div class="card-title  align-items-start justify-content-between mt-3">
												<h5 class="mb-0">Pendanaan Kompetisi</h5>
											</div>
											<div class="mt-1 justify-content-between">
												<div class="mt-2">
													<a class="btn-link disabled" >
														<i class='bx bx-medal bx-md bx-burst-hover border-circle text-primary' ></i>
														<h4 class="mb-2 mt-2" id="komp1">Rp. </h4>
														<small class="text-primary text-wrap fw-semibold">Jumlah Pendanaan</small>
													</a>
													<div class="row row-bordered mt-1">
														<div class="col">
															<table class="table table-borderless">
																<tr>
																	<th>Pengajuan</th>
																	<td id="komp2" class="text-end set-pointer text-primary"  onclick="listDataBansos('komp','1')">Rp. </td>
																</tr>
																<tr>
																	<th>Diproses</th>
																	<td id="komp3" class="text-end set-pointer text-primary" onclick="listDataBansos('komp','2')">Rp. </td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td id="komp4" class="text-end set-pointer text-primary" onclick="listDataBansos('komp','3')">Rp. </td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td id="komp5" class="text-end set-pointer text-primary" onclick="listDataBansos('komp','4')">Rp. </td>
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
																	<td class="set-pointer text-primary " id="komp7" onclick="listDataBansos('komp','1')"></td>
																</tr>
																<tr>
																	<th>Diproses</th>
																	<td class="set-pointer text-primary " id="komp8" onclick="listDataBansos('komp','2')"></td>
																</tr>
																<tr>
																	<th>Disetujui</th>
																	<td class="set-pointer text-primary " id="komp9" onclick="listDataBansos('komp','3')"></td>
																</tr>
																<tr>
																	<th>Ditolak</th>
																	<td class="set-pointer text-primary " id="komp10" onclick="listDataBansos('komp','4')"></td>
																</tr>
																<tr>
																	<th>Total</th>
																	<td id="komp6"></td>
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
    <small class="text-light fw-semibold">Grafik Data Bansos</small>
    <div class="col-md-6 mb-4 mb-md-0">
      <div class="accordion accordion-popout mt-3" id="accordionPopout">
        <div class="card accordion-item">
          <h2 class="accordion-header" id="headingPopoutOne">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
              Sumber Dana
            </button>
          </h2>

          <div id="accordionPopoutOne" class="accordion-collapse collapse" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout" style="">
            <div class="accordion-body">
              <div id="chartSumber">
              </div>

            </div>
          </div>
        </div>
        <div class="card accordion-item">
          <h2 class="accordion-header" id="headingPopoutTwo">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutTwo" aria-expanded="false" aria-controls="accordionPopoutTwo">
              Status
            </button>
          </h2>
          <div id="accordionPopoutTwo" class="accordion-collapse collapse" aria-labelledby="headingPopoutTwo" data-bs-parent="#accordionPopout" style="">
            <div class="accordion-body">
              <div id="chartStatus">
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div id="accordionPopoutIcon" class="accordion mt-3 accordion-popout">
        <div class="accordion-item card">
          <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionPopoutIconOne">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutIcon-1" aria-controls="accordionPopoutIcon-1" aria-expanded="true">
              <i class="bx bx-trending-up me-2"></i>
              Diagram Fakultas
            </button>
          </h2>

          <div id="accordionPopoutIcon-1" class="accordion-collapse collapse" data-bs-parent="#accordionPopoutIcon" style="">
            <div class="accordion-body">
             <div id="chartfak">
             </div>
           </div>
         </div>
       </div>

       <div class="accordion-item card">
        <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionPopoutIconTwo">
          <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutIcon-2" aria-controls="accordionPopoutIcon-2" aria-expanded="false">
            <i class="bx bx-heart me-2"></i>
            Diagram pengajuan bansos 1 tahun
          </button>
        </h2>
        <div id="accordionPopoutIcon-2" class="accordion-collapse collapse" data-bs-parent="#accordionPopoutIcon" style="">
          <div class="accordion-body">
           <div id="chartbansos1thn">
           </div>
         </div>
       </div>
     </div>

     
   </div>
 </div>
 <div class="col-12 mb-2" style="padding-top: 25px;" align="center">
  <a href="<?= site_url('Bansos/data_list') ?>" class="btn btn-outline-primary col-3" title="List Beasiswa">Lihat List Bansos</a>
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
<!-- ApexCharts -->
<script src="<?php echo base_url('assets/apexchart/apexchart.js') ?>"></script>
<script>
  function generateRandomColor()
  {
    var randomColor = '#'+Math.floor(Math.random()*16777215).toString(16);
    return randomColor;
    //random color will be freshly served
  }
  var optionsSumber = {
    series: [
    <?php
    foreach($sumber as $s){

      echo $s['jumlah'].',';

    } ?>
    
    ],
    chart: {
      width: '100%',
      type: 'pie',
    },
    labels: [
    <?php 
    foreach ($sumber as $key ) {
      echo "'".$key['nama_sumber']."',";
    }
    ?>
    ],
    
    colors:[
    <?php 
    foreach($sumber as $key){
      ?>
      generateRandomColor(),
      <?php
    }
    ?>
    ],
    responsive: [{
      breakpoint: 480,
      options: {
        chart: {
          width: 200
        },
        legend: {
          position: 'bottom'
        }
      }
    }]
  };

  var chartSumber = new ApexCharts(document.querySelector("#chartSumber"), optionsSumber);
  chartSumber.render();



  var optionsStatus = {
    series: [
    <?php
    foreach ($status as $key ) {
      echo $key['jumlah'],",";
    }
    ?>
    ],
    chart: {
      width: '100%',
      type: 'donut',
    },
    labels: [
    <?php 
    foreach ($status as $key) {
      echo "'".$key['nama']."',";
    }

    ?>
    ],

    responsive: [{
      breakpoint: 480,
      options: {
        chart: {
          width: 200
        },
        legend: {
          position: 'bottom'
        }
      }
    }]
  };

  var chartStatus = new ApexCharts(document.querySelector("#chartStatus"), optionsStatus);
  chartStatus.render();


  var optionsfak = {
    series: [{
      data: [
      <?php
      foreach ($fakultas as $key) {
        echo $key['jumlah'].",";
      }
      ?>
      ]
    }],
    chart: {
      type: 'bar',
      height: 350
    },
    plotOptions: {
      bar: {
        borderRadius: 4,
        horizontal: true,
      }
    },
    dataLabels: {
      enabled: true
    },
    colors: [
    <?php 
    foreach ($fakultas as $key ) {
      ?>
      generateRandomColor(),
      <?php
    }
    ?>
    ],

    xaxis: {
      categories: [
      <?php
      foreach ($fakultas as $key) {
        echo "'".$key['nama_fakultas']."',";
      }
      ?>
      ],
    }
  };

  var chartfak = new ApexCharts(document.querySelector("#chartfak"), optionsfak);
  chartfak.render();


  //Data Bansos 1 tahun
  var optionsbansos1thn = {
    series: [{
      name: 'Data',
      data: [
      <?php 
      foreach ($bansos1thn as $key) {
        echo $key['jumlah'].',';
      }
      ?>
    ]
  }],
  chart: {
    height: 350,
    type: 'bar',
  },
  plotOptions: {
    bar: {
      borderRadius: 10,
      dataLabels: {
              position: 'top', // top, center, bottom
            },
          }
        },
        dataLabels: {
          enabled: true,
          formatter: function (val) {
            return val;
          },
          offsetY: -20,
          style: {
            fontSize: '12px',
            colors: [generateRandomColor()]
          }
        },
        
        xaxis: {
          categories: [
            <?php 
            foreach ($bansos1thn as $key) {
              echo "'".$key['namabulan']."',";
            }
            ?>
            ],
            position: 'top',
            axisBorder: {
              show: false
            },
            axisTicks: {
              show: false
            },
            crosshairs: {
              fill: {
                type: 'gradient',
                gradient: {
                  colorFrom: generateRandomColor(),
                  colorTo: generateRandomColor(),
                  stops: [0, 100],
                  opacityFrom: 0.4,
                  opacityTo: 0.5,
                }
              }
            },
            tooltip: {
              enabled: true,
            }
          },
          yaxis: {
            axisBorder: {
              show: false
            },
            axisTicks: {
              show: false,
            },
            labels: {
              show: false,
              formatter: function (val) {
                return val;
              }
            }

          },
          title: {
            text: 'Grafik Bansos',
            floating: true,
            offsetY: 330,
            align: 'center',
            style: {
              color: '#444'
            }
          }
        };

        var chartbansos1thn = new ApexCharts(document.querySelector("#chartbansos1thn"), optionsbansos1thn);
        chartbansos1thn.render();

      </script>

//angka statistik
<script>
let nf = new Intl.NumberFormat('en-US');

$(document).ready(function() {
	var datenow = new Date().getFullYear() 
	getStatistik(datenow);

});

$('#dropdownYear').each(function() {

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

$("#dropdownYear").on("change",function(){
	var tahun = $(this).val();
	getStatistik(tahun);
	
});

function getStatistik(tahun)
{
	selectedYear = tahun
	$.ajax({
		url : "<?php echo base_url('Bansos/bansos_statistik_angka') ?>",
		type: "post",
		data: {"tahun":selectedYear},
		success : function(data){
			//alert(data);
			tampilDataBansos(data)
		}
	});
}

function tampilDataBansos(bansos)
	{
		var obj = JSON.parse(bansos);
		//skpjk
		for (let i = 1; i <=4; i++) 
		{
		document.getElementById(`skpjk${i}`).innerHTML = "Rp. "+nf.format(obj[`skpjk${i}`].a);
		}
		for (let i = 5; i <=8; i++) 
		{
		document.getElementById(`skpjk${i}`).innerHTML = nf.format(obj[`skpjk${i}`].a);
		}

		//ukm
		document.getElementById("ukm1").innerHTML = "Rp. "+nf.format(obj['ukm1'].ab);
		document.getElementById("ukm2").innerHTML = "Rp. "+nf.format(obj['ukm2'].a);
		document.getElementById("ukm3").innerHTML = "Rp. "+nf.format(obj['ukm3'].a);
		for (let i = 4; i <=13; i++) 
		{
		document.getElementById(`ukm${i}`).innerHTML = nf.format(obj[`ukm${i}`].a);
		}

		//kompetisi
		for (let i = 1; i <=5; i++) 
		{
		document.getElementById(`komp${i}`).innerHTML = "Rp. "+nf.format(obj[`komp${i}`].a);
		}
		for (let i = 6; i <=10; i++) 
		{
		document.getElementById(`komp${i}`).innerHTML = nf.format(obj[`komp${i}`].a);
		}
	}

</script>
<script>
	function listDataBansos(tipe,id_status,status=false) {  
	var tipe_bansos = tipe;
	var id = id_status; 
	var status = status;
	var tahun = $("#dropdownYear").val();
	$.ajax({
		url : "<?php echo base_url('Bansos/get_list_stat') ?>",
		type:"POST",  
		data:{tipe_bansos:tipe_bansos,id:id,status:status,tahun:tahun},  
		success:function(data){
			$('#your_modal_detail').html(data);  
			$('#dataModal').modal("show");
		}  
	}); 
}
</script>
