
<div class="container mb-4">
  <div class="card mb-4">
    <div class="row">
      <div class="">
        <h5 class="card-header">
          <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#collapseFilter" aria-expanded="true" aria-controls="collapseFilter">
            <?php echo $title; ?>
            <span class="badge">Filter :</span>
          </button> 
        </h5>
      </div>
      <div class="card-body">
        <div class="collapse" id="collapseFilter" style="">
          <div class="d-grid d-sm-flex p-3 border">
					<form action="<?php echo site_url('BimKon/exportData/Psikolog')?>" id="form-filter" method="post">
            <div class="row">
              <div class="col-md-4">
                <label for="nama_pisikolog" class="form-label">Nama Pisikolog</label>
                <input type="text" class="form-control" id="nama_pisikolog" name="nama_pisikolog"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="pendidikan" class="form-label">Pendidikan</label>
                <input type="text" class="form-control" id="pendidikan" name="pendidikan"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="spesialis" class="form-label">Spesialis</label>
                <input type="text" class="form-control" id="spesialis" name="spesialis"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>
              <div class="col-md-4">
                <label for="pengalaman" class="form-label">Pengalaman</label>
                <input type="text" class="form-control" id="pengalaman" name="pengalaman"placeholder="ITB Goes to JAPAN" aria-describedby="defaultFormControlHelp">
                <div id="defaultFormControlHelp" class="form-text">
                  We'll never share your details with anyone else.
                </div>
              </div>

              <div class="col-md-4">
                <label for="nama_beasiswa" class="form-label">Check Data</label>

                <button type="button" class="btn rounded-pill btn-outline-info">Lihat Perubahan</button>
								<button type="submit" name="export" class="btn rounded-pill btn-label-primary" ><i class='bx bxs-download'></i> Export</button>
							</div>
						</div>
					</form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <!-- Table -->
      <div class="table-responsive text-nowrap">

        <table id='table_pisikolog' class='table table table-responsive'>

          <thead>
            <tr>
              <th>Nama Pisikolog</th>
              <th>Spesialis</th>
              <th>Penugasan</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Nama Pisikolog</th>
              <th>Spesialis</th>
              <th>Penugasan</th>
              <th>Detail</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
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

<script>
  $(function() {
    var table_pisikolog = $('#table_pisikolog').DataTable({
      "paging": true,
      "searching": false,
      "ordering": true,
      "autoWidth": true,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('BimKon/pisikologList')?>",
          "type": "POST"
        },
        columns: [
        { data: 'nama_lengkap', name: 'nama_lengkap' },
        { data: 'spesialis', name: 'spesialis', searchable: false, orderable: false,
        "render": function ( data, type, full, meta ) {
          let res = data.replace("[", "");
          res = res.replace("]", "");
          res = res.replaceAll("\"", "");
          res = res.replaceAll(",", ", ");

          return (data==='null') ? '-' : res;   
        } },
        { data: 'penugasan', name: 'penugasan' },
        { 
          data: 'id_user', name: 'id_user', searchable: false, orderable: false,
          "render": function ( data, type, full, meta ) {
            return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
          }
        }
        ]

        //Set column definition initialisation properties.
        
        
      });
  });
  function myfunction(id_pisikolog) {  
    var id = id_pisikolog;  
    $.ajax({  
      url : "<?php echo base_url('BimKon/getDetailPisikolog') ?>", 
      type:"POST",  
      data:{id:id},  
      success:function(data){
            //alert(data);  
            $('#your_modal_detail').html(data);  
            $('#dataModal').modal("show");  
          }  
        }); 
  }
</script>

