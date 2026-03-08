<style>
.chart-wrapper {
  min-height: 500px;
}
.set-pointer {
	cursor: pointer;
}
</style>

<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="row">
			<div class="card">
				<div class="card-header header-elements">
					<div class="mb-4">
						<h5 class="card-title mb-0 mt-1">Grafik Berita</h5>
						<small class="text-muted"><span id="jumlah"></span> Berita</small>
					</div>
				</div>
				<div class="chart-wrapper card-body">
					<canvas id="linechart"></canvas>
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
<?php
	$linelegend = '`'.implode('`, `', array_column($line, 'mon')).'`';
	for ($i=0;$i<=6;$i++)
	{
		$lineval["{$i}"] = implode(', ', array_column($line, "b{$i}"));
	}
?>
<script>
const yellowColor = '#ffe800';
let borderColor, gridColor, tickColor;
borderColor = '#f0f0f0';
gridColor = '#f0f0f0';
tickColor = 'rgba(0, 0, 0, 0.75)'; // x & y axis tick color

var lineval = []

var lineval = [[<?php echo $lineval["0"]; ?>],[<?php echo $lineval["1"]; ?>],[<?php echo $lineval["2"]; ?>],[<?php echo $lineval["3"]; ?>],[<?php echo $lineval["4"]; ?>],[<?php echo $lineval["5"]; ?>],[<?php echo $lineval["6"]; ?>]]

var xValues = [<?php echo $linelegend; ?>]

const lineChart = document.getElementById('linechart');
const lineChartVar = new Chart(lineChart, {
	type: 'line',
	data: {
		labels: xValues,
		datasets: [
        {
		  label: "Berita Umum",
          data: lineval['0'],
          borderColor: '#e60049',
          pointStyle: 'circle',
          backgroundColor: '#e60049',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#e60049'
        },
		{
		  label: "Pengumuman",
          data: lineval['1'],
		  borderColor: '#0bb4ff',
          pointStyle: 'circle',
          backgroundColor: '#0bb4ff',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#0bb4ff'
        },
		{
		  label: "Cerita Inspiratif",
          data: lineval['2'],
          borderColor: '#50e991',
          pointStyle: 'circle',
          backgroundColor: '#50e991',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#50e991'
        },
		{
		  label: "Berita Karir",
          data: lineval['3'],
          borderColor: '#e6d800',
          pointStyle: 'circle',
          backgroundColor: '#e6d800',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#e6d800'
        },
		{
		  label: "Berita Kewirausahaan",
          data: lineval['4'],
          borderColor: '#9b19f5',
          pointStyle: 'circle',
          backgroundColor: '#9b19f5',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#9b19f5'
        },
		{
		  label: "Berita Konseling",
          data: lineval['5'],
          borderColor: '#ffa300',
          pointStyle: 'circle',
          backgroundColor: '#ffa300',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#ffa300'
        },
		{
		  label: "Berita Prestasi",
          data: lineval['6'],
          borderColor: '#b3d4ff',
          pointStyle: 'circle',
          backgroundColor: '#b3d4ff',
          fill: false,
          pointBorderColor: 'transparent',
          pointHoverBackgroundColor: '#b3d4ff'
        },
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
				stepSize: 10
				},
				grid: {
				color: borderColor,
				drawBorder: false,
				borderColor: borderColor
				}
			}
		},
		plugins: {
			title: {
				display: true,
				text: '',
				font: {
                    size: 15
                }
			},
			legend: {
				labels: {
						boxWidth: 13
					},
				display: true,
				position: 'bottom'
			},
			datalabels: {
				anchor: 'end',
				align: 'end',
			}
		},
		onClick: (event, elements, chart) => {
			if (elements[0]) {     
				var dataset2 = []
				const datapoint = elements[0].index
				const clickedLabel = xValues[datapoint]
				
				for(var i = 0; i < elements.length; i++)
				{
					dataset2.push(elements[i].datasetIndex)
				}
				var text = dataset2.toString();

				$.ajax({
					url : "<?php echo base_url('cms/get_list_stat') ?>", 
					type:"POST",  
					data:{date:clickedLabel,cat:text},  
					success:function(data){
						$('#your_modal_detail').html(data);  
						$('#dataModal').modal("show");
					}  
				}); 
			}
		}
	}
});

var jumlah_berita = 0

for(i=0;i<=6;i++)
{
	jumlah_berita += lineval[`${i}`].reduce((a, b) => a + b, 0)
}


document.getElementById("jumlah").innerHTML = jumlah_berita

</script>
