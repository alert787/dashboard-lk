<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive text-nowrap">
			<form action="<?php echo site_url('Bansos/exportDatabyFilter')?>" id="form-filter" method="post">
				<input type="text" name="id" value="<?php echo $id;?>" hidden />
				<input type="text" name="tipe_bansos" value="<?php echo $tipe_bansos;?>" hidden />
				<input type="text" name="status" value="<?php echo $status;?>" hidden />
				<input type="text" name="tahun" value="<?php echo $tahun;?>" hidden />
				<button type="submit" name="export" class="btn btn-label-primary mb-3" ><i class='bx bxs-download'></i> Export</button>
			</form>
			<table id='table_kegiatan' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Nama Bansos</th>
						<th>Jumlah Dana</th>
						<th>Status</th>
						<th>Detail</th>
					</tr>
				</thead>
				<tbody>

				</tbody>
				<tfoot>
					<tr>
						<th>Nama Bansos</th>
						<th>Jumlah Dana</th>
						<th>Status</th>
						<th>Detail</th>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
</div>
<div class="modal fade" id="dataModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen ">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<div class="" id="your_modal_detail2">  
				
				</div> 
				<div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
      </div>
    </div>
  </div>
</div>

<script>
	$(function() {
	var table_kegiatan = $('#table_kegiatan').DataTable({
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "serverSide" : false,
	  "processing": true,
      "deferRender": true,
      "scroller": true,
      "data": [],
	// Load data for the table's content from an Ajax source
	"ajax": {
		"url": "<?php echo site_url('Bansos/statList')?>",
		"type": "POST",
		"data": function ( data ) {
			data.id = '<?php echo $id;?>';
			data.tahun = '<?php echo $tahun;?>';
			data.tipe_bansos = '<?php echo $tipe_bansos;?>';
			data.status = '<?php echo $status;?>';
		}
	},
	columns: [
			{ data: 'judul', name: 'judul',
				render: function(data,type,row,meta){
				var str = data;
				if (str == null) {
					str = '-'
				} 
				var res = str.substring(0,80);
				return res;
				}
			},
			{ data: 'jumlah_dana', name: 'jumlah_dana',
				render: $.fn.dataTable.render.number(',','','0','Rp. ')
			},
			{ data: 'status', name: 'status'
			},
			{ 
				data: 'id', name: 'aksi', searchable: false, orderable: false,
				"render": function ( data, type, full, meta ) {
					return '<button onclick="selectDetail(`<?php echo $tipe_bansos;?>`,'+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
				}
			}
	],
	

//Set column definition initialisation properties.
	});
});

function selectDetail(tipe,id)
{
	if(tipe == 'ukm')
	{
		var urls = "<?php echo base_url('SiRajin/get_full_detail_stat') ?>"
	}else if(tipe == 'skpjk')
	{
		var urls = "<?php echo base_url('Bansos/get_detail_stat_skpjk') ?>"
	}else if(tipe == 'komp')
	{
		var urls = "<?php echo base_url('Bansos/get_detail_stat_komp') ?>"
	}  
	$.ajax({  
			url : urls,
			type:"POST",  
			data:{id:id},  
			success:function(data){
			//alert(data);  
			$('#your_modal_detail2').html(data);  
			$('#dataModal2').modal("show");  
			}  
	}); 
}

function detailSKPJK(id_bansos) {  
		var id = id_bansos;  
		$.ajax({  
				url : "<?php echo base_url('sirajin/get_full_detail_stat') ?>",
				type:"POST",  
				data:{id:id},  
				success:function(data){
				//alert(data);  
				$('#your_modal_detail2').html(data);  
				$('#dataModal2').modal("show");  
				}  
		}); 
	}

</script>
