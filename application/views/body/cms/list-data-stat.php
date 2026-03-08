<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive text-nowrap">
			<table id='table_id' class='table table table-responsive'>

				<thead>
					<tr>
						<th>Judul</th>
						<th>Status</th>
						<th>Kategori</th>
						<th>Tanggal Publish</th>
						<th>Detail</th>
					</tr>
				</thead>
				<tbody>

				</tbody>
				<tfoot>
					<tr>
						<th>Judul</th>
						<th>Status</th>
						<th>Kategori</th>
						<th>Tanggal Publish</th>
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
				<div class="modal-body" id="your_modal_detail2">  
				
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
    var table_id = $('#table_id').DataTable({
	  "order": [[3, 'desc'], [ 0, 'asc' ]],
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "serverSide" : false,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
			"url": "<?php echo site_url('cms/CMSList')?>",
			"type": "POST",
			"data": function ( data ) {
				data.date = `<?php echo $date;?>`;
				data.cat = `<?php echo $cat;?>`;
            }
        },
        columns: [
        { data: 'judul', name: 'judul',
        render: function(data,type,row,meta){
          var str = data;
          var res = str.substring(0,50);
          return res;
        } },
        { data: 'status', name: 'status' },
        { data: 'nama_kategori', name: 'nama_kategori' },
        { data: 'tgl_publish', 
					render: function (data, type, row) {
					$.fn.dataTable.moment( 'DD-MM-YYYY' );
          return moment(new Date(data).toString()).format('DD-MM-YYYY');
        	}
				},
        { 
          data: 'id_cms', name: 'id_cms', searchable: false, orderable: false,
          	"targets": 0,
			"render": function ( data, type, full, meta ) {
					return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
			}
        }
        ]
        //Set column definition initialisation properties.
        
      });
  });
function myfunction(id_cms) {  
	var id = id_cms;  
	$.ajax({  
		url : "<?php echo base_url('cms/get_Full_data') ?>", 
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
