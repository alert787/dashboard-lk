
<div class="container mb-4">
  <div class="row" id="statistik">

    <div class="col-12">
     <div class="card">
      <div class="card-body row g-4" align="center">
        <div class="card-title header-elements">
          <h5 class="m-0 me-2">Statistik Beasiswa</h5>
          <div class="card-title-elements ms-auto">
            <form action="" id="form-filter">
              <select name="select" class="form-control" id="dropdownYear" >
              </select>
            </form>

          </div>

        </div>
        <h5>Data Beasiswa yang berjalan/dalam proses pembiayaan</h5>
        <div class="col-md-6 pe-md-6 card-separator" >

          <div class="card-title  align-items-start justify-content-between">
            <h5 class="mb-0">Beasiswa</h5>
          </div>
          <div class=" justify-content-between">
            <div class="mt-auto">
             <a href="#" id="bsa_href" title="Lihat Data Beasiswa">
              <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
              <h2 class="mb-2" id="beasiswa">0</h2>
              <small class="text-primary text-wrap fw-semibold"
              >Jumlah Beasiswa</small></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 pe-md-6" >
          <div class="card-title  justify-content-between">
            <h5 class="mb-0">Jumlah Penerima Beasiswa</h5>
          </div>
          <div class=" justify-content-between">
            <div class="mt-auto">
             <a href="#" id="pbsa_href" title="Lihat Pemohon Data Beasiswa">
              <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
              <h2 class="mb-2" id="permohonan">0</h2>
              <small class="text-primary text-wrap fw-semibold"
              >Jumlah Permohonan </small></a>
            </div>
          </div>
        </div>
        <h5>Data Beasiswa yang dibuka</h5>
        <div class="col-md-6 pe-md-6 card-separator" >
          <div class="card-title  justify-content-between">
            <h5 class="mb-0">Beasiswa</h5>
          </div>
          <div class=" justify-content-between">
            <div class="mt-auto">
             <a href="#" id="bs_href" title="Lihat Data Beasiswa">
              <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
              <h2 class="mb-2" id="beasiswaOpen">0</h2>
              <small class="text-primary text-wrap fw-semibold"
              >Jumlah Beasiswa</small></a>
            </div>
          </div>
        </div>
        <div class="col-md-6 pe-md-6" >
          <div class="card-title  justify-content-between">
            <h5 class="mb-0">Jumlah Pendaftar Beasiswa</h5>
          </div>
          <div class=" justify-content-between">
            <div class="mt-auto">
             <a href="#" id="pbs_href" title="Lihat Pemohon Data Beasiswa">
              <i class='bx bx-chat bx-md bx-burst-hover border-circle' ></i>
              <h2 class="mb-2" id="permohonanOpen">0</h2>
              <small class="text-primary text-wrap fw-semibold"
              >Jumlah Permohonan</small></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <hr/>
  <small class="text-light fw-semibold">Grafik Data Beasiswa</small>
  <div class="col-md-6 mb-4 mb-md-0">
    <div class="accordion accordion-popout mt-3" id="accordionPopout">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingPopoutOne">
          <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutOne" aria-expanded="true" aria-controls="accordionPopoutOne">
            Beasiswa 1 Tahun Terakhir
          </button>
        </h2>

        <div id="accordionPopoutOne" class="accordion-collapse collapse" aria-labelledby="headingPopoutOne" data-bs-parent="#accordionPopout" style="">
          <div class="accordion-body">
            <div id="chart1thn">
            </div>

          </div>
        </div>
      </div>
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingPopoutTwo">
          <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutTwo" aria-expanded="false" aria-controls="accordionPopoutTwo">
           Jenis Beasiswa
         </button>
       </h2>
       <div id="accordionPopoutTwo" class="accordion-collapse collapse" aria-labelledby="headingPopoutTwo" data-bs-parent="#accordionPopout" style="">
        <div class="accordion-body">
          <div id="chartbjb">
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
          Donatur Beasiswa
        </button>
      </h2>

      <div id="accordionPopoutIcon-1" class="accordion-collapse collapse" data-bs-parent="#accordionPopoutIcon" style="">
        <div class="accordion-body">
         <div id="donatur">
          <table id="table2" class="display" cellspacing="0" width="100%" align="center">
            <thead>
              <tr>
                <th>Nama Donatur</th>
                <th>Jumlah Donasi</th>
              </tr>
            </thead>
            <tbody>
            </tbody>

            <tfoot>
              <tr>
                <th>Nama Beasiswa</th>
                <th>Jumlah Donasi</th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="accordion-item card">
    <h2 class="accordion-header text-body d-flex justify-content-between" id="accordionPopoutIconTwo">
      <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionPopoutIcon-2" aria-controls="accordionPopoutIcon-2" aria-expanded="false">
        <i class="bx bx-heart me-2"></i>
        Jumlah Pemohon berdasarkan beasiswa
      </button>
    </h2>
    <div id="accordionPopoutIcon-2" class="accordion-collapse collapse" data-bs-parent="#accordionPopoutIcon" style="">
      <div class="accordion-body">

        <table id="table" class="display" cellspacing="0" width="100%" align="center">
          <thead>
            <tr>
              <th>Nama Beasiswa</th>
              <th>Jumlah Pemohon</th>
            </tr>
          </thead>
          <tbody>
          </tbody>

          <tfoot>
            <tr>
              <th>Nama Beasiswa</th>
              <th>Jumlah Pemohon</th>
            </tr>
          </tfoot>
        </table>

      </div>
    </div>
  </div>


</div>
</div>
<!-- <div class="col-12 mb-2" style="padding-top: 25px;" align="center">
  <a href="<?= site_url('Beasiswa/data_list') ?>" class="btn btn-outline-primary col-3" title="List Beasiswa">Lihat List Beasiswa</a>
</div> -->
</div>
</div>
<!-- ApexCharts -->
<script src="<?php echo base_url('assets/apexchart/apexchart.js') ?>"></script>
<script>
  let nf = new Intl.NumberFormat('en-US');

  $(document).ready(function() {
    $.ajax({
      url : "<?php echo base_url('Beasiswa/beasiswa') ?>",
      type: "post",
      data: {"tahun":'2022'},
      success : function(data){
      //alert(data);
      getkDataBeasiswa(data);
      $('#bsa_href').attr("href","<?php echo base_url('Beasiswa/data_list/').date('Y')."/pembiayaan"; ?>");  
      $('#pbsa_href').attr("href","<?php echo base_url('Beasiswa/data_list_permohonan/').date('Y') ?>");  
      $('#bs_href').attr("href","<?php echo base_url('Beasiswa/data_list/').date('Y')."/pembukaan" ?>");  
      $('#pbs_href').attr("href","<?php echo base_url('Beasiswa/data_list_permohonan/').date('Y') ?>");  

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
      url : "<?php echo base_url('Beasiswa/beasiswa') ?>",
      type: "post",
      data: {"tahun":tahun},
      success : function(data){
      //alert(data);
      getkDataBeasiswa(data);
      $('#bsa_href').attr("href","<?php echo base_url('Beasiswa/data_list/'); ?>"+tahun+"/pembiayaan");  
      $('#pbsa_href').attr("href","<?php echo base_url('Beasiswa/data_list_permohonan/'); ?>"+tahun);  
      $('#bs_href').attr("href","<?php echo base_url('Beasiswa/data_list/'); ?>"+tahun+"/pembukaan");  
      $('#pbs_href').attr("href","<?php echo base_url('Beasiswa/data_list_permohonan/'); ?>"+tahun);  
    }
  });
  });

  function getkDataBeasiswa(beasiswa)
  {
    var obj = JSON.parse(beasiswa);
    document.getElementById("beasiswa").innerHTML = nf.format(obj['beasiswa']['beasiswa']);
    document.getElementById("permohonan").innerHTML = nf.format(obj['permohonan']['permohonan']);
    document.getElementById("beasiswaOpen").innerHTML = nf.format(obj['beasiswaOpen']['beasiswaOpen']);
    document.getElementById("permohonanOpen").innerHTML = nf.format(obj['permohonanOpen']['permohonanOpen']);

  }
  function generateRandomColor()
  {
    var randomColor = '#'+Math.floor(Math.random()*16777215).toString(16);
    return randomColor;
    //random color will be freshly served
  }
  // var optionsTry = {
  //   series: [{
  //     name: 'Inflation',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   },{
  //     name: 'Inflation 2',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   },{
  //     name: 'Inflation 3',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   },{
  //     name: 'Inflation',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   },{
  //     name: 'Inflation',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   },{
  //     name: 'Inflation',
  //     data: [2.3, 3.1, 4.0, 10.1, 4.0, 3.6, 3.2, 2.3, 1.4, 0.8, 0.5, 0.2]
  //   }],
  //   chart: {
  //     height: 350,
  //     type: 'bar',
  //   },
  //   plotOptions: {
  //     bar: {
  //       borderRadius: 10,
  //       dataLabels: {
  //             position: 'top', // top, center, bottom
  //           },
  //         }
  //       },
  //       dataLabels: {
  //         enabled: true,
  //         formatter: function (val) {
  //           return val + "%";
  //         },
  //         offsetY: -20,
  //         style: {
  //           fontSize: '12px',
  //           colors: ["#304758"]
  //         }
  //       },

  //       xaxis: {
  //         categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
  //         position: 'top',
  //         axisBorder: {
  //           show: false
  //         },
  //         axisTicks: {
  //           show: false
  //         },
  //         crosshairs: {
  //           fill: {
  //             type: 'gradient',
  //             gradient: {
  //               colorFrom: '#D8E3F0',
  //               colorTo: '#BED1E6',
  //               stops: [0, 100],
  //               opacityFrom: 0.4,
  //               opacityTo: 0.5,
  //             }
  //           }
  //         },
  //         tooltip: {
  //           enabled: true,
  //         }
  //       },
  //       yaxis: {
  //         axisBorder: {
  //           show: false
  //         },
  //         axisTicks: {
  //           show: false,
  //         },
  //         labels: {
  //           show: false,
  //           formatter: function (val) {
  //             return val + "%";
  //           }
  //         }

  //       },
  //       title: {
  //         text: '',
  //         floating: true,
  //         offsetY: 330,
  //         align: 'center',
  //         style: {
  //           color: '#444'
  //         }
  //       }
  //     };

  //     var chartTry = new ApexCharts(document.querySelector("#chartTry"), optionsTry);
  //     chartTry.render();

  var options1thn = {
    series: [{
      name: 'Beasiswa',
      data: [
      <?php 
      foreach($beasiswaJumlah1thn as $val){
        echo $val['jumlah'].',';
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
            colors: ["#304758"]
          }
        },
        
        xaxis: {
          categories: [
          <?php
          foreach($beasiswaJumlah1thn as $val){
            echo "'".$val['namabulan']."',";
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
                colorFrom: '#D8E3F0',
                colorTo: '#BED1E6',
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
          text: 'Beasiswa 1 Tahun Terakhier',
          floating: true,
          offsetY: 330,
          align: 'center',
          style: {
            color: '#444'
          }
        }
      };



      var chart1thn = new ApexCharts(document.querySelector("#chart1thn"), options1thn);
      chart1thn.render();


      var optionsbjb = {
        series: [
        <?php 
        foreach ($beasiswaJenisBeasiswa as $key) {
          echo $key['jumlah'].",";
        }
        ?>
        ],
        chart: {
          width: 380,
          type: 'pie',
        },
        labels: [
        <?php 
        foreach ($beasiswaJenisBeasiswa as $key) {
          echo "'".$key['jenis_beasiswa']."',";
        }
        ?>
        ],
        colors:[
        <?php 
        foreach($beasiswaJenisBeasiswa as $key){
          ?>
          generateRandomColor(),
          <?php
        }
        ?>
        ],    responsive: [{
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

      var chartbjb = new ApexCharts(document.querySelector("#chartbjb"), optionsbjb);
      chartbjb.render();

      $(document).ready(function() {

    //datatables
    var table = $('#table').DataTable({ 
      "pageLength" : 5,
      "lengthMenu": [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
        "processing": true, //Feature control the processing indicator.
        "serverSide": false, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('Beasiswa/permohonan')?>",
          "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ 0 ], //first column / numbering column
            "orderable": false, //set not orderable
          },
          ],

        });


    //datatables
    var table2 = $('#table2').DataTable({ 
      "pageLength" : 5,
      "lengthMenu": [[5, 10, 20, -1], [5, 10, 20, 'Todos']],
        "processing": true, //Feature control the processing indicator.
        "serverSide": false, //Feature control DataTables' server-side processing mode.
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('Beasiswa/donatur')?>",
          "type": "POST"
        },

        //Set column definition initialisation properties.
        "columnDefs": [
        { 
            "targets": [ 0 ], //first column / numbering column
            "orderable": false, //set not orderable
          },
          ],

        });

    
  });
</script>


