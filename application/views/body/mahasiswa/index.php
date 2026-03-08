<div class="container">
  <div class="accordion mb-4" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button type="button" class="accordion-button show" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
          Masukkan Data yang ingin dicari : 
        </button>
      </h2>
      <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample" style="" align="center">
        <div class="accordion-body">
          <small>Pencarian akan membutuhkan waktu sedikit lebih lama</small>
          <form action="" id="form-filter">
            <div class="row mb-3" align="center">
              <div class="col-3">
                <div class="input-group">
                  <input type="text" class="form-control" placeholder="NIM" aria-label="NIM" aria-describedby="button-addon2" name="nim" id="nim">
                  <button class="btn btn-outline-info" type="button" id="search" name="search">Cari</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="data"></div>
</div>

<script type="text/javascript">
  $(document).ready(function(){
      $("#search").click(function(){
        var nim = $("#nim").val();
        $.ajax({
              type: 'POST',
              url: "<?php echo base_url('Mahasiswa/getDataByNIM'); ?>",
              data: {nim:nim},
              success: function(hasil) {
                  $('.data').html(hasil);
              }
          });
      });
  });
</script>

