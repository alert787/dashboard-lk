
<div class="container mb-4">
  <div class=" mb-4">
    <div class="row">
      <h2><?= $title ?></h2>
      <hr>
      <div class="col-lg-12 mb-4">
        <div class="card">
         <div class="card-title  align-items-start justify-content" align="center">
          <div class="mt-auto mb-2 p-3">
            <form action="" id="form-filter" >
              <select name="select" class="form-control" id="dropdownYear" >
              </select>
            </form>
          </div>
        </div>
        <div class="card-body row g-4" align="center">
          <div class="col-md-4 pe-md-4 card-separator" >
            <div class="card-title  align-items-start justify-content-between">
              <h5 class="mb-0">Bimbingan Konseling</h5>
            </div>
            <div class=" justify-content-between">
              <div class="mt-auto">
                <a href="#" id="bk_href" title="Lihat Data Konseling">
                  <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
                  <h2 class="mb-2" id="bimbingan_selesai">0</h2>
                  <small class="text-primary text-wrap fw-semibold"
                  >Jumlah Data Bimbingan Konseling</small
                  >
                </a>
              </div>
            </div>
          </div>
          <div class="col-md-4 ps-md-4 card-separator">
            <div class="card-title  align-items-start justify-content-between">
              <h5 class="mb-0">Jadwal Konseling</h5>
            </div>
            <div class=" justify-content-between">
              <div class="mt-auto">
                <a href="<?php echo site_url('BimKon/bk_kalender') ?>" title="Lihat Jadwal Konseling">
                  <i class='bx bx-calendar bx-md bx-burst-hover border-circle ' ></i>
                  <h2 class="mb-2" id="jadwal_bimbingan">0</h2>  
                  <small class="text-primary text-wrap fw-semibold"
                  >Jumlah Data Jadwal Konseling</small
                  >
                </a>
                </div>
              </div>
            </div>
            <div class="col-md-4 ps-md-4">
              <div class="card-title  align-items-start justify-content-between">
                <h5 class="mb-0">Data Pisikolog</h5>
              </div>
              <div class=" justify-content-between">
                <div class="mt-auto">
                  <a href="<?php echo base_url('BimKon/pisikolog')?>">
                    <i class='bx bx-user-circle bx-md bx-burst-hover border-circle ' ><br/></i>
                    <h2 class="mb-2" ><?= ($pisiAll) ? $pisiAll : '0' ?></h2>
                    <small class="text-primary text-wrap fw-semibold"
                    >Jumlah Data Pisikolog yang tersedia</small
                    >
                  </a>
                </div>
              </div>
            </div>


          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="card card-action mb-4">
          <div class="card-header">
            <h5 class="card-action-title">Data Aplikasi BK</h5>
            <div class="card-action-element">
              <ul class="list-inline mb-0">
                <li class="list-inline-item">
                  <a href="javascript:void(0);" class="card-expand"><i class="tf-icons bx bx-fullscreen"></i></a>
                </li>
              </ul>
            </div>
          </div>
          <div class="card-body">


            <div class="col-12 row mb-2">

              <div class="col-md-4 mb-2">
                <div class="collapse show" id="datafavorit">
                  <div class="d-grid  p-3 border">
                    <ul class="p-0 m-0">
                      <?php
                      foreach($pisiFavorit as $psf )
                        { ?>
                          <li class="d-flex">
                            <div class="avatar flex-shrink-0 me-3">
                              <i class='bx bx-user-circle bx-tada-hover bx-border-circle'></i>
                            </div>
                            <div class="d-flex w-100 align-items-start gap-2">
                              <div class="d-flex justify-content-between flex-grow-1 flex-wrap">
                                <div>
                                  <h6 class="mb-1"><?= $psf['nama_lengkap']; ?></h6>
                                </div>
                                <div class="user-progress d-flex  gap-2">
                                  <h6 class="mb-1"><?= $psf['favorit'] ?></h6>
                                </div>
                              </div>
                            </div>
                          </li>
                        <?php }?>
                      </ul>
                    </div>
                  </div>   
                </div>
                <div class="col-md-4">
                  <div class="collapse show" id='chartLevelStatus'>
                    <div id="chart">
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="collapse show" id='chartDetail'>
                    <div id="chartDetails">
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
<!-- ApexCharts -->
<script src="<?php echo base_url('assets/apexchart/apexchart.js') ?>"></script>
<script type="text/javascript">
  let nf = new Intl.NumberFormat('en-US');

  $(document).ready(function() {
    $.ajax({
      url : "<?php echo base_url('BimKon/statistik') ?>",
      type: "post",
      data: {"tahun":'2022'},
      success : function(data){
      //alert(data);
      getBimbinganKonselingTahunan(data);
      $('#bk_href').attr("href","<?php echo base_url('BimKon/bk/').date('Y') ?>");  
    }
  });

  });

  $('#dropdownYear').each(function() {

    var year = (new Date()).getFullYear();
    var current = year;
    year -= 5;
    for (var i = 0; i < 6; i++) {
      if ((year+i) == current)
        $(this).append('<option selected value="' + (year + i) + '">' + (year + i) + '</option>');
      else
        $(this).append('<option value="' + (year + i) + '">' + (year + i) + '</option>');
    }

  })

  $("#dropdownYear").on("change",function(){
    var tahun = $(this).val();

    $.ajax({
      url : "<?php echo base_url('BimKon/statistik') ?>",
      type: "post",
      data: {"tahun":tahun},
      success : function(data){
      //alert(data);
      getBimbinganKonselingTahunan(data);
      $('#bk_href').attr("href","<?php echo base_url('BimKon/bk/'); ?>"+tahun);  

    }
  });
  });

  function getBimbinganKonselingTahunan(bk)
  {
    var obj = JSON.parse(bk);
    document.getElementById("bimbingan_selesai").innerHTML = nf.format(obj['bimbingan_selesai']['bimbingan_selesai']);
    document.getElementById("jadwal_bimbingan").innerHTML = nf.format(obj['jadwal_bimbingan']['jadwal_bimbingan']);

  }

  var options = {
    chart: {
      type: 'bar'
    },
    series: [{
      data: [
      <?php 
      foreach($bkLevelKasus as $bklk){
        echo "{";
        echo "x: '".($bklk['level_kasus'])."',";
        echo "y:".$bklk['jumlahkasus'];
        echo "},";
      }
      ?>
      ]
    }]
  };

  var chart = new ApexCharts(document.querySelector("#chart"), options);
  chart.render();

  var optionDetails = {
    series: [
    <?php
    $temp1='';
    $temp2='';
    foreach($bkGrafikDetail as $bkgd){
      if($bkgd['level_kasus']!=$temp1 && $bkgd['level_kasus']!=$temp2){
        if($temp1=='' && $temp2 ==''){
          $temp1 = $bkgd['level_kasus'];
          echo "{ name: '". $temp1 ."', data: [". $bkgd['jumlah'] ." , ";
        }elseif($temp1!='' && $temp2==''){
          $temp1 = '';
          $temp2 = $bkgd['level_kasus'];
          echo "]},{ name: '". $temp2 ."', data: [". $bkgd['jumlah'] ." , ";
        }elseif($temp1=='' && $temp2!=''){
          $temp1 = $bkgd['level_kasus'];
          $temp2 = $bkgd['level_kasus'];
          echo "]},{ name: '". $temp2 ."', data: [". $bkgd['jumlah'] ." , ";
        }

      }elseif($bkgd['level_kasus']==$temp1 && $bkgd['level_kasus']!=$temp2){
        echo $bkgd['jumlah'].",";
      }elseif($bkgd['level_kasus']!=$temp1 && $bkgd['level_kasus']==$temp2){
        echo $bkgd['jumlah'].",";
      }else{
        echo $bkgd['jumlah'].",";
      }
    }
    echo "]}";
    ?>
    ],
    chart: {
      type: 'bar',
      height: 350
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: '55%',
        endingShape: 'rounded'
      },
    },
    dataLabels: {
      enabled: false
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    xaxis: {
      categories: [
      <?php
      $temp='';
      foreach($bkGrafik as $bkg)
      {
        if($temp!=''){
          echo ",'".$bkg['BulanTahun']."'";
        }else{
          $temp = $bkg['BulanTahun'];
          echo "'".$bkg['BulanTahun']."'";
        }
      }
      ?>    
      ]
    },
    yaxis: {
      title: {
        text: 'Detail Chart'
      }
    },
    fill: {
      opacity: 1
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return val + " Konseling"
        }
      }
    }
  };

  var chartDetails = new ApexCharts(document.querySelector("#chartDetails"), optionDetails);
  chartDetails.render();

</script>