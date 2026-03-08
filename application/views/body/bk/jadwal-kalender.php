<style>
	.grade-1 {
	background-color: #FA2601 !important;
	}
	
	.grade-2 {
		background-color: #FA8A00 !important;
	}
	
	.grade-3 {
		background-color: #FFEB00 !important;
	}
</style>
<div class="container mb-4">
	<div class="table-responsive "> 
		<div class="mb-4" id="calendar">
		</div>
	</div>

	<div class="d-block" id="media-list">
		
	</div>

	<nav>
		<ul class="holder mt-4">
			
		</ul>
	</nav>
</div>
<script type="application/javascript">
$(document).ready(function () {

	myDateFunction('',true);
	$("#calendar").zabuto_calendar({
		language: "id",
		cell_border: true,
		today: true,
		weekstartson: 1,
		nav_icon: {
				prev: '<i class="fa fa-angle-left"></i>',
				next: '<i class="fa fa-angle-right"></i>'
			},
		action: function () {
			return myDateFunction(this.id, false);
		},
		ajax: {
			url: "<?php echo base_url('BimKon/countKegiatanByTgl') ?>",
			modal: true
			
		},
		legend: [
                {type: "block",label: " < 10 Konsultasi",classname: "grade-3"},
                {type: "block",label: " 10-20 Konsultasi",classname: "grade-2"},
                {type: "block",label: " > 20 Konsultasi",classname: "grade-1"}
            ]
	});
});

function myDateFunction(id, today = false) {
        
	if(today == true){
            var utc = new Date().toJSON().slice(0,10).replace(/-/g,'-');
            date = utc;
    } else {
		var date = $("#" + id).data("date");
	}
	$.ajax({
		type: "POST",
		url:"<?php echo base_url('BimKon/getKegiatanByTgl') ?>",
		dataType: 'html',
		data: {tgl: date },
		success:function(response){
			$('#media-list').html(response);
			$('.holder').jPages({
				containerID: 'media-list',
				first: false,
				previous: 'Previous',
				next: 'Next',
				last: false,
				perPage: 5,
				startRange: 1,
				midRange: 5,
				endRange: 1,
				delay: 0,
				minHeight: false,
			});
		}
	});

	return true;
}
</script>
