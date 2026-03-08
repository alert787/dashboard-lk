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
    <div class="card">
      <div class="card-body row g-4" align="center">
        <div class="card-title header-elements">
          <h3 class="m-0 me-2"><i class='fa-sharp fa-solid fa-ticket bx-md bx-burst-hover border-circle text-success' ></i>
          Statistik Tiket</h3>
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
<div class="accordion accordion-popout mt-3 mb-4" id="accordionPopout5">
  <div class=" accordion-item active">
    <div id="accordionPopoutFive" class="accordion-collapse collapse show" aria-labelledby="headingPopoutFive" data-bs-parent="#accordionPopout5" style="">
      <div class="accordion-body">
        <div class="row">
          <div class="col-md-8 col-sm-12 row" style="margin:auto">
            <div class="col-md-6">
              <div class="card overflow-hidden border" align="center">
                <div class="card-title  align-items-start justify-content-between mt-3">
                  <h5 class="mb-0">Status Tiket Kemahasiswaan</h5>
                </div>
                <div class="mt-1 justify-content-between">
                  <div class="mt-2">
                    <div class="row row-bordered">
                      <div class="col">
                        <table class="table table-borderless border">
                          <tr>
                            <th>Tiket Baru</th>
                            <td class="set-pointer text-primary " id="tiket0" onclick="listDataTiket('0')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Dikembalikan</th>
                            <td class="set-pointer text-primary " id="tiket1" onclick="listDataTiket('1')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Pengajuan</th>
                            <td class="set-pointer text-primary " id="tiket2" onclick="listDataTiket('2')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Diproses</th>
                            <td class="set-pointer text-primary " id="tiket3" onclick="listDataTiket('3')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Pihak Ke 3</th>
                            <td class="set-pointer text-primary " id="tiket4" onclick="listDataTiket('4')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Selesai</th>
                            <td class="set-pointer text-primary " id="tiket5" onclick="listDataTiket('5')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Ditolak</th>
                            <td class="set-pointer text-primary " id="tiket6" onclick="listDataTiket('6')" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Total</th>
                            <td id="tiketTotal" style="text-align:right">0</td>
                          </tr>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card overflow-hidden border" align="center">
                <div class="card-title  align-items-start justify-content-between mt-3">
                  <h5 class="mb-0">Status Tiket Antrian</h5>
                </div>
                <div class="mt-1 justify-content-between">
                  <div class="mt-2">
                    <div class="row row-bordered">
                      <div class="col">
                        <table class="table table-borderless border">
                          <tr>
                            <th>Tiket Kategori Beasiswa</th>
                            <td class="text-primary " id="queue0"  style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Tiket Kategori Kegiatan Kemahasiswaan dan Kompetisi</th>
                            <td class="text-warning " id="queue1" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Tiket Kategori Lain-Lain</th>
                            <td class="text-success " id="queue2" style="text-align:right">0</td>
                          </tr>
                          <tr>
                            <th>Total Tiket Antrian</th>
                            <td id="queueTotal" style="text-align:right">0</td>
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
<div class="col-md-12">
  <div id="accordionPopoutIcon" class="accordion mt-3 accordion-popout">
    <div class="accordion-item card">
      <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionPopoutIconOne">
        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionPopoutIcon-1" aria-controls="accordionPopoutIcon-1" aria-expanded="false">
          <i class="bx bx-trending-up me-2"></i>
          Statistik Antrian 
        </button>
      </h2>

      <div id="accordionPopoutIcon-1" class="accordion-collapse collapse" data-bs-parent="#accordionPopoutIcon" style="">
        <div class="accordion-body">
          <div class="row">
           <div class="col-md-6">
            <h4>Data Statistik 1</h4>
            <div id="chartTiket">

            </div>
          </div>
          <div class="col-md-6">
            <h4>Data Statistik 2</h4>
            <div id="chartQueue">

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
<script>
  let nf = new Intl.NumberFormat('en-US');

  $(document).ready(function() {
    $.ajax({
      url : "<?php echo base_url('Tiket/tiket') ?>",
      type: "post",
      data: {"tahun":'2022'},
      success : function(data){
      //alert(data);
      getkDataTiket(data);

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
      url : "<?php echo base_url('Tiket/tiket') ?>",
      type: "post",
      data: {"tahun":tahun},
      success : function(data){
      //alert(data);
      getkDataTiket(data);
    }
  });
  });

  function getkDataTiket(tiket)
  {
    console.log(tiket);
    var obj = JSON.parse(tiket);
    document.getElementById("tiket0").innerHTML = nf.format(obj['tiket0']);
    document.getElementById("tiket1").innerHTML = nf.format(obj['tiket1']);
    document.getElementById("tiket2").innerHTML = nf.format(obj['tiket2']);
    document.getElementById("tiket3").innerHTML = nf.format(obj['tiket3']);

    document.getElementById("tiket4").innerHTML = nf.format(obj['tiket4']);
    document.getElementById("tiket5").innerHTML = nf.format(obj['tiket5']);
    document.getElementById("tiket6").innerHTML = nf.format(obj['tiket6']);
    document.getElementById("tiketTotal").innerHTML = nf.format(obj['tiketTotal']);

    document.getElementById("queue0").innerHTML = nf.format(obj['queue0']['beasiswa']);
    document.getElementById("queue1").innerHTML = nf.format(obj['queue1']['kegiatan']);
    document.getElementById("queue2").innerHTML = nf.format(obj['queue2']['lainlain']);
    document.getElementById("queueTotal").innerHTML = nf.format(obj['queueTotal']['total']);

  }
  function generateRandomColor()
  {
    var randomColor = '#'+Math.floor(Math.random()*16777215).toString(16);
    return randomColor;
    //random color will be freshly served
  }

  function listDataTiket(id_status_tiket) {  
    var id = id_status_tiket;
    var tahun = $("#dropdownYear").val();
    console.log(id,tahun);
    $.ajax({
      url : "<?php echo base_url('Tiket/getListData') ?>",
      type:"POST",  
      data:{id:id,tahun:tahun},  
      success:function(data){
        $('#your_modal_detail').html(data);  
        $('#dataModal').modal("show");
      }  
    }); 
  }

  // Statistik Queue
  var optionsQueue = {
    series: [{
      name: 'Beasiswa',
      type: 'area',
      data: [
      <?php
      foreach ($LKqueueBeasiswa as $b) {
        echo $b.",";
      }
      ?>
      ]
    }, {
      name: 'Kegiatan Kemahasiswaan dan Kompetisi',
      type: 'line',
      data: [
      <?php
      foreach($LKqueueKegiatan as $k){
        echo $k.",";
      }
      ?>
      ]
    },{
      name: 'Lain-Lain',
      type: 'bar',
      data: [
      <?php
      foreach($LKqueueLain as $l){
        echo $l.",";
      }
      ?>
      ]  
    }],

    chart: {
      height: 350,
      type: 'line',
    },
    stroke: {
      curve: 'smooth'
    },
    fill: {
      type:'solid',
      opacity: [0.35, 1],
    },
    labels: [
    <?php
    foreach($date as $d){
      echo "'".$d."',";
    }
    ?>
    ],
    markers: {
      size: 0
    },
    yaxis: [
    {
      title: {
        text: 'Jumlah Antrian',
      },
    },
    ],
    tooltip: {
      shared: true,
      intersect: false,
      y: {
        formatter: function (y) {
          if(typeof y !== "undefined") {
            return  y.toFixed(0) + " Antrian";
          }
          return y;
        }
      }
    }
  };

  var chartQueue = new ApexCharts(document.querySelector("#chartQueue"), optionsQueue);
  chartQueue.render();

    // Statistik Queue
    var optionsTiket = {
      series: [{
        name: 'Tiket',
        type: 'bar',
        data: [
        <?php
        foreach ($ts as $b) {
          echo $b.",";
        }
        ?>
        ]
      }],

      chart: {
        height: 350,
        type: 'line',
      },
      stroke: {
        curve: 'smooth'
      },
      fill: {
        type:'solid',
        opacity: [0.35, 1],
      },
      labels: [
      <?php
      foreach($date as $d){
        echo "'".$d."',";
      }
      ?>
      ],
      markers: {
        size: 0
      },
      yaxis: [
      {
        title: {
          text: 'Jumlah Tiket Baru',
        },
      },
      ],
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function (y) {
            if(typeof y !== "undefined") {
              return  y.toFixed(0) + " Tiket";
            }
            return y;
          }
        }
      }
    };

    var chartTiket = new ApexCharts(document.querySelector("#chartTiket"), optionsTiket);
    chartTiket.render();
  </script>

