<div class="container mb-4">
  <div class=" mb-4">
      <div class="tab-pane fade active show" id="navs-pills-justified-home" role="tabpanel">
        <div class="container mb-4">
         <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="internasional" role="tabpanel">
                <div class="d-block">
                    <div class="row card">
                        <div class="card-body " align="center">
                            <div class="col-md-8">
                                <div class="d-block">
                                   <canvas id="myChart2" width="400" height="250"></canvas>
                               </div>
                           </div>
                           <div class="col-md-4">
                            <div class="table-responsive">
                                <table class="table table-bordered text-sm">
                                    
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  end of tab -->
    </div>
</div>
</div>
</div>
</div>
<?php 
$barlegend = '`'.implode('`, `', array_column(array_slice($bar2, 0, 12), 'fakultas')).'`';
$barval1 = implode(', ', array_column(array_slice($bar2, 0, 12), 'jumlah'));
$barval2 = implode(', ', array_column(array_slice($bar2, 12, 24), 'jumlah'));
$barval3 = implode(', ', array_column(array_slice($bar2, 24, 36), 'jumlah'));
$barval4 = implode(', ', array_column(array_slice($bar2, 36, 48), 'jumlah'));
$barval5 = implode(', ', array_column(array_slice($bar2, 48, 60), 'jumlah'));
?>
<script>
    before = new Date();
    yearnow = before.toLocaleDateString();
    before.setFullYear(before.getFullYear()-1);
    var ctx = document.getElementById('myChart2').getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [<?php echo $barlegend; ?>],
            datasets: [
            {
                label: 'Juara 1',
                data: [<?php echo $barval5; ?>],
                backgroundColor: 'orange'
            },
            {
                label: 'Juara 2',
                data: [<?php echo $barval4; ?>],
                backgroundColor: 'green'
            },
            {
                label: 'Juara 3',
                data: [<?php echo $barval3; ?>],
                backgroundColor: 'red'
            },
            {
                label: 'Juara Harapan 1',
                data: [<?php echo $barval2; ?>],
                backgroundColor: 'skyblue'
            },
            {
                label: 'Juara Harapan 2',
                data: [<?php echo $barval1; ?>],
                backgroundColor: 'pink'
            }
            ]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: `Grafik Perolehan Penghargaan Mahasiswa ITB Tingkat Regional ${before.toLocaleDateString()} s.d ${yearnow}`
                }
            }
        }
    });
</script>
