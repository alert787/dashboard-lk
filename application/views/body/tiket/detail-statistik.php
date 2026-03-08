<div class="container mb-4">
  <div class="nav-align-top mb-4">
    <div class="table-responsive text-nowrap">
      <table id='tabel_tiket' class='table table table-responsive'>

        <thead>
          <tr>
            <th>Perihal <?= $id ?> <?= $tahun ?></th>
          </tr>
        </thead>
        <tbody>

        </tbody>
        <tfoot>
          <tr>
            <th>Perihal</th>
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
  var tabel_tiket = $('#tabel_tiket').DataTable({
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
    "url": "<?php echo site_url('Tiket/tiketList')?>",
    "type": "POST",
    "data": function ( data ) {
      data.id = '<?php echo $id;?>';
      data.tahun = '<?php echo $tahun;?>';
    }
  },
  columns: [
      { data: 'perihal', name: 'perihal',
        render: function(data,type,row,meta){
        var str = data;
        if (str == null) {
          str = '-'
        } 
        var res = str.substring(0,100);
        return res;
        }
      }
  ],
  
  });
});


</script>
