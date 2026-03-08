<style>
.chart-wrapper {
  min-height: 250px;
}
.set-pointer {
  cursor: pointer;
}
</style>
<div class="container">
  <div class="row">
    <div class="card">
      <div class="card-body row g-4" align="center">
        <div class="card-title header-elements">
          <h3 class="m-0 me-2">Statistik Karir ITB</h3>
          <div class="card-title-elements ms-auto">
            <form action="" id="form-filter">
              <select name="select" class="form-control" id="dropdownYear" >
              </select>

            </form>

          </div>

        </div>
      </div>
    </div>
  </div>
</div>     
<div class="container mb-4">
  <div class=" mb-4">
    <div class="row">
      <div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout">
        <div class=" accordion-item active">
          <h2 class="accordion-header" id="headingPopoutOne">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
              <?= $title ?>
            </button>
          </h2>
          <div id="accordionPopoutOne" class="accordion-collapse collapse show" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout" style="">
            <div class="accordion-body">
              
              <div class="col-lg-12 mb-4">
                <div class="card">
                  <div class="card-body row g-4" align="center">
                    <div class="col-md-4 pe-md-4 card-separator" >
                      <div class="card-title  align-items-start justify-content-between">
                        <h5 class="mb-0">Jobseeker</h5>
                      </div>
                      <div class=" justify-content-between">
                        <div class="mt-auto">
                          <a href="#" id="kj_href" title="Lihat Data Konseling">
                            <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
                            <h2 class="mb-2" id="jobseeker">0</h2>
                            <small class="text-primary text-wrap fw-semibold"
                            >Jumlah Data Pelamar Kerja</small>
                          </a>
                          <div class="row row-bordered">
                            <div class="col-6">
                              <table class="table table-borderless">
                                <tr>
                                  <td>ITB Aktif</td>
                                  <td id="jobseekerITBActive" class="text-end set-pointer text-success" onclick="listDataJobseeker('1','1')"  style="text-align:right" >0</td>
                                </tr>
                                <tr>
                                  <td>ITB Inactive</td>
                                  <td id="jobseekerITBInActive"  class="text-end set-pointer text-success" onclick="listDataJobseeker('0','1')"  style="text-align:right">0</td>
                                </tr>
                              </table>
                            </div>
                            <div class="col-6">
                              <table class="table table-borderless">
                                <tr>
                                  <td>Non ITB Aktif</td>
                                  <td id="jobseekerNonITBActive"  class="text-end set-pointer text-success" onclick="listDataJobseeker('1','0')" style="text-align:right">0</td>
                                </tr>
                                <tr>
                                  <td>Non ITB InAktif</td>
                                  <td id="jobseekerNonITBInActive" class="text-end set-pointer text-success" onclick="listDataJobseeker('0','0')"  style="text-align:right">0</td>
                                </tr>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 ps-md-4 card-separator">
                      <div class="card-title  align-items-start justify-content-between">
                        <h5 class="mb-0">Employer</h5>
                      </div>
                      <div class=" justify-content-between">
                        <div class="mt-auto">
                          <a href="#" id="ke_href">
                            <i class='bx bx-calendar bx-md bx-burst-hover border-circle ' ></i>
                            <h2 class="mb-2" id="employer">0</h2>  
                            <small class="text-danger text-wrap fw-semibold"
                            >Jumlah Data Perusahaan</small>
                          </a>
                          <div class="row row-bordered">
                            <div class="col-12">
                              <table class="table table-borderless">
                                <tr>
                                  <td>Aktif</td>
                                  <td id="employerActive" style="text-align: right;"  class="text-end set-pointer text-danger" onclick="listDataEmployer('=')">0</td>
                                </tr>
                                <tr>
                                  <td>Tidak Aktif</td>
                                  <td id="employerInActive" style="text-align:right;" class="text-end set-pointer text-danger" onclick="listDataEmployer('>')" valign="right">0</td>
                                </tr>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 ps-md-4">
                      <div class="card-title  align-items-start justify-content-between">
                        <h5 class="mb-0">Vacancy</h5>
                      </div>
                      <div class=" justify-content-between">
                        <div class="mt-auto">
                          <a href="#" id="kv_href">
                            <i class='bx bx-user-circle bx-md bx-burst-hover border-circle ' ><br/></i>
                            <h2 class="mb-2" id="vacancy">0</h2>
                            <small class="text-warning text-wrap fw-semibold"
                            >Jumlah Data Lowongan</small>
                          </a>
                          <div class="row row-bordered">
                            <div class="col-12">
                              <table class="table table-borderless">
                                <tr>
                                  <td>Lowongan Yang Tersedia/Aktif</td>
                                  <td id="vacancyActive"  style="text-align:right"  class="text-end set-pointer text-warning" onclick="listDataVacancy('=')">0</td>
                                </tr>
                                <tr>
                                  <td>Lowongan Yang Sudah Tersedia Hingga Tahun Depan</td>
                                  <td id="vacancyNextYear" style="text-align:right"  class="text-end set-pointer text-warning" onclick="listDataVacancy('>')">0</td>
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



      <div class="col-12">
        <div class="card card-action mb-4">
          <div class="card-header">
            <h5 class="card-action-title">Data Aplikasi Karir ITB</h5>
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
              <div class="col-md-4">
                <h6 align="center">Grafik Pendaftar ITB/NonITB</h6>
                <div class="collapse show" id='chartRITBNonITB'>
                  <div id="chartRITBNonITB">
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <h6 align="center">Grafik Pendaftar Baru Employer</h6>
                <div class="collapse show" id='chartEmployer'>
                  <div id="chartEmployers">
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <h6 align="center">Grafik Lowongan baru 1 Tahun Terkakhir</h6>
                <div class="collapse show" id='chartVacancie'>
                  <div id="chartVacancies">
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

<!-- ApexCharts -->
<script src="<?php echo base_url('assets/apexchart/apexchart.js') ?>"></script>
<script type="text/javascript">
  let nf = new Intl.NumberFormat('en-US');

  $(document).ready(function() {
    $.ajax({
      url : "<?php echo base_url('KarirITB/karir_statistik') ?>",
      type: "post",
      data: {"tahun":'2022'},
      success : function(data){
      //alert(data);
      getkarirITB(data);
      $('#kj_href').attr("href","<?php echo base_url('KarirITB/jobseeker/').date('Y') ?>");  
      $('#ke_href').attr("href","<?php echo base_url('KarirITB/employer/').date('Y') ?>");  
      $('#kv_href').attr("href","<?php echo base_url('KarirITB/vacancy/').date('Y') ?>");  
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
      url : "<?php echo base_url('KarirITB/karir_statistik') ?>",
      type: "post",
      data: {"tahun":tahun},
      success : function(data){
      //alert(data);
      getkarirITB(data);
      $('#kj_href').attr("href","<?php echo base_url('KarirITB/jobseeker/') ?>"+tahun);  
      $('#ke_href').attr("href","<?php echo base_url('KarirITB/employer/') ?>"+tahun);  
      $('#kv_href').attr("href","<?php echo base_url('KarirITB/vacancy/') ?>"+tahun);  

    }
  });
  });

  function getkarirITB(karir)
  {
    var obj = JSON.parse(karir);
    document.getElementById("jobseeker").innerHTML = nf.format(obj['jobseeker']['Register']);
    document.getElementById("jobseekerITBActive").innerHTML = nf.format(obj['jobseekerITBActive']['ITB_Aktif']);
    document.getElementById("jobseekerITBInActive").innerHTML = nf.format(obj['jobseekerITBInActive']['ITB_InAktif']);
    document.getElementById("jobseekerNonITBActive").innerHTML = nf.format(obj['jobseekerNonITBActive']['Non_ITB_Aktif']);
    document.getElementById("jobseekerNonITBInActive").innerHTML = nf.format(obj['jobseekerNonITBInActive']['Non_ITB_InAktif']);

    document.getElementById("employer").innerHTML = nf.format(obj['employer']['employer']);
    document.getElementById("employerActive").innerHTML = nf.format(obj['employerActive']['aktif']);
    document.getElementById("employerInActive").innerHTML = nf.format(obj['employerInActive']['inactive']);

    document.getElementById("vacancy").innerHTML = nf.format(obj['vacancy']['lowongan']);
    document.getElementById("vacancyActive").innerHTML = nf.format(obj['vacancyActive']['lowongan_baru']);
    document.getElementById("vacancyNextYear").innerHTML = nf.format(obj['vacancyNextYear']['lowongan_tahundepan']);

  }

  var optionsRITBNonITB = {
    series: [{
      name: 'Data All',

      data: [
      <?php
      $temp='';
      foreach($dataGrafikJobseekerRegister as $dgjr)
      {
        if($temp!=''){
          echo ",'".$dgjr['jumlah']."'";
        }else{
          $temp = $dgjr['jumlah'];
          echo "'".$dgjr['jumlah']."'";
        }
      }
      ?>   
      ]

    }, {
      name: 'ITB',
      data: [
      <?php
      $temp='';
      foreach($dataGrafikJobseekerRegisterITB as $dgjri)
      {
        if($temp!=''){
          echo ",'".$dgjri['jumlah']."'";
        }else{
          $temp = $dgjri['jumlah'];
          echo "'".$dgjri['jumlah']."'";
        }
      }
      ?>   
      ]
    }, {
      name: 'Non ITB',
      data: [
      <?php
      $temp='';
      foreach($dataGrafikJobseekerRegisterNonITB as $dgjrini)
      {
        if($temp!=''){
          echo ",'".$dgjrini['jumlah']."'";
        }else{
          $temp = $dgjrini['jumlah'];
          echo "'".$dgjrini['jumlah']."'";
        }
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
      foreach($dataGrafikJobseekerRegisterITB as $dgjr)
      {
        if($temp!=''){
          echo ",'".$dgjr['namabulan']."'";
        }else{
          $temp = $dgjr['namabulan'];
          echo "'".$dgjr['namabulan']."'";
        }
      }
      ?>   
      ],
    },
    yaxis: {
      title: {
        text: 'Data Pendaftar 1 Tahun Terakhir'
      }
    },
    fill: {
      opacity: 1
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return val
        }
      }
    }
  };

  var chartRITBNonITB = new ApexCharts(document.querySelector("#chartRITBNonITB"), optionsRITBNonITB);
  chartRITBNonITB.render();


  var optionVacancy = {
    series: [
    <?php
    $temp1='';
    foreach($dataGrafikVacancy as $bkgd){
      if($temp1!=''){
        echo ",'".$bkgd['jumlah']."'";
      }else{
        $temp1 = $bkgd['tahun'];
        echo "{ name: 'Data', data: ['".$bkgd['jumlah'] ."'";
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
      foreach($dataGrafikVacancy as $bkg)
      {
        if($temp!=''){
          echo ",'".$bkg['namabulan']."'";
        }else{
          $temp = $bkg['namabulan'];
          echo "'".$bkg['namabulan']."'";
        }
      }
      ?>    
      ]
    },
    yaxis: {
      title: {
        text: 'Lowongan 1 Tahun Terakhir'
      }
    },
    fill: {
      opacity: 1
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return val + " Lowongan"
        }
      }
    }
  };

  var chartVacancies = new ApexCharts(document.querySelector("#chartVacancies"), optionVacancy);
  chartVacancies.render();

  var optionEmployer = {
    series: [
    <?php
    $temp1='';
    foreach($dataGrafikEmployerRegister as $dge){
      if($temp1!=''){
        echo ",'".$dge['jumlah']."'";
      }else{
        $temp1 = $dge['tahun'];
        echo "{ name: 'Employer', data: ['".$dge['jumlah'] ."'";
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
      foreach($dataGrafikEmployerRegister as $dge)
      {
        if($temp!=''){
          echo ",'".$dge['namabulan']."'";
        }else{
          $temp = $dge['namabulan'];
          echo "'".$dge['namabulan']."'";
        }
      }
      ?>    
      ]
    },
    yaxis: {
      title: {
        text: 'Perusahaan Baru 1 Tahun Terakhir'
      }
    },
    fill: {
      opacity: 1
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return val + " Perusahaan Baru"
        }
      }
    }
  };

  var chartEmployers = new ApexCharts(document.querySelector("#chartEmployers"), optionEmployer);
  chartEmployers.render();

//jobseeker
function listDataJobseeker(value1,value2) {  
  var value1 = value1;
  var value2 = value2; 
  var tahun = $("#dropdownYear").val();
  $.ajax({
    url : "<?php echo base_url('karirITB/getDetailStatistikJobseeker') ?>",
    type:"POST",
    data:{value1:value1,value2:value2,tahun:tahun},  
    success:function(data){
      $('#your_modal_detail').html(data);  
      $('#dataModal').modal("show");
    }  
  }); 
}
//Employer
function listDataEmployer(tipe) {  
  var kategori = kategori;
  var value = value; 
  var tahun = $("#dropdownYear").val();
  $.ajax({
    url : "<?php echo base_url('karirITB/getDetailStatistikEmployer') ?>",
    type:"POST",  
    data:{kategori:kategori,value:value,tahun:tahun},  
    success:function(data){
      $('#your_modal_detail').html(data);  
      $('#dataModal').modal("show");
    }  
  }); 
}

  //vacancy
  function listDataVacancy(tipe) {  
    var kategori = kategori;
    var tahun = $("#dropdownYear").val();
    $.ajax({
      url : "<?php echo base_url('karirITB/getDetailStatistikVacancy') ?>",
      type:"POST",  
      data:{kategori:kategori,tahun:tahun},  
      success:function(data){
        $('#your_modal_detail').html(data);  
        $('#dataModal').modal("show");
      }  
    }); 
  }
</script>