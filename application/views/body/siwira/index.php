
<div class="container mb-4">
  <div class="accordion mb-4" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
          Filter : 
        </button>
      </h2>
      <div id="accordionOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample" style="">
        <div class="accordion-body">
          <small>Silahkan Isi Data sesuai yang akan difilter</small>
          <form action="<?php echo site_url('Wirausaha/exportData/')?>" id="form-filter" method="post">
            <div class="row mb-3">
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Kategori Kelompok</label>
                <select class="form-control" id="id_kategori_kelompok" name="id_kategori_kelompok">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($kategoriKelompok as $kk){ ?>
                    <option value="<?= $kk['id_kategori_kelompok']; ?>"> <?= $kk['nama_kategori_kelompok']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Periode</label>
                <select class="form-control" id="id_periode" name="id_periode">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($periode as $per){ ?>
                    <option value="<?= $per['id_periode']; ?>"> <?= $per['nama_periode']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Kategori Produk</label>
                <select class="form-control" id="id_kategori_produk" name="id_kategori_produk">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($kategoriProduk as $kp){ ?>
                    <option value="<?= $kp['id_kategori_produk']; ?>"> <?= $kp['kategori_produk']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Sub Kategori Produk</label>
                <select class="form-control" id="id_sub_kategori_produk" name="id_sub_kategori_produk">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($subKategoriProduk as $skp){ ?>
                    <option value="<?= $skp['id_sub_kategori_produk']; ?>"> <?= $skp['sub_kategori_produk']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Kondisi Produk</label>
                <select class="form-control" id="id_kondisi_produk" name="id_kondisi_produk">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($kondisiProduk as $konp){ ?>
                    <option value="<?= $konp['id_kondisi_produk']; ?>"> <?= $konp['kondisi_produk']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label select2">Fakultas</label>
                <select class="form-control" id="id_fakultas" name="id_fakultas">
                  <option value="">[ Pilih Salah Satu ]</option>
                  <?php
                  foreach($fakultas as $fk){ ?>
                    <option value="<?= $fk['kode_fakultas']; ?>"> <?= $fk['nama_fakultas']; ?></option>
                  <?php } ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Tanggal Awal</label>
                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal"  aria-describedby="defaultFormControlHelp">
              </div>
              <div class="col-md-3">
                <label for="nama_beasiswa" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" aria-describedby="defaultFormControlHelp">
              </div>
              <div class="col" style="padding-top:10px" align="right">
                <button type="button" class="btn rounded-pill btn-outline-warning" id="btn-reset">Reset</button>
                <button type="button" class="btn rounded-pill btn-outline-primary" id="btn-filter">Check</button>
								<button type="submit" name="export" class="btn rounded-pill btn-label-primary" ><i class='bx bxs-download'></i> Export</button>
              </div> 
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

<div class="card">
    <div class="card-body">
      <!-- Table -->
      <div class="table-responsive text-nowrap">

        <table id='table_id' class='table table table-responsive'>

          <thead>
            <tr>
              <th>Nama Usaha</th>
              <th>Kategori Kelompok</th>
              <th>Periode</th>
              <th>Kategori Produk</th>
              <th>Kategori Sub Produk</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>

          </tbody>
          <tfoot>
            <tr>
              <th>Nama Usaha</th>
              <th>Kategori Kelompok</th>
              <th>Periode</th>
              <th>Kategori Produk</th>
              <th>Kategori Sub Produk</th>
              <th>Detail</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
  $(function() {
    var table_id = $('#table_id').DataTable({
      "paging": true,
      "processing":true,
      "searching": false,
      "ordering": false,
      "autoWidth": true,
      "scrollY": 300,
      "deferRender": true,
      "scroller": true,
      "data": [],
        // Load data for the table's content from an Ajax source
        "ajax": {
          "url": "<?php echo site_url('Wirausaha/wirausahaList')?>",
          "type": "POST",
          "data": function ( data ) {
            data.id_kategori_kelompok = $('#id_kategori_kelompok').val();
            data.id_periode = $('#id_periode').val();
            data.id_kondisi_produk = $('#id_kondisi_produk').val();
            data.id_kategori_produk = $('#id_kategori_produk').val();
            data.id_sub_kategori_produk = $('#id_sub_kategori_produk').val();
            data.id_fakultas = $('#id_fakultas').val();
            data.tgl_awal = $('#tgl_awal').val();
            data.tgl_akhir = $('#tgl_akhir').val();
            console.log(data);
          } 
        },
        columns: [
        { data: 'nama_usaha', name: 'nama_usaha',
        render: function(data,type,row,meta){
          var str = data;
          var res = str.substring(0,20);
          return res;
        } },
        { data: 'nama_kategori_kelompok', name: 'nama_kategori_kelompok' },
        { data: 'nama_periode', name: 'nama_periode' },
        { data: 'kategori_produk', name: 'kategori_produk' },
        { data: 'sub_kategori_produk', name: 'sub_kategori_produk' },
        { 
          data: 'id_wirausaha', name: 'id_wirausaha', searchable: false, orderable: false,
          "render": function ( data, type, full, meta ) {
            return '<button onclick="myfunction('+data+')" class="btn btn-sm btn-outline-warning" title="Detail"><i class="bx bxs-folder-open"></i></button>';   
          }
        }
        ]

        //Set column definition initialisation properties.
        
        
      });

    $('#btn-filter').click(function(){ //button filter event click
        table_id.ajax.reload();  //just reload table
      });
      $('#btn-reset').click(function(){ //button reset event click
        $('#form-filter')[0].reset();
        table_id.ajax.reload();  //just reload table
      });
    });
  function myfunction(id_wirausaha) {  
    var id = id_wirausaha;  
    $.ajax({  
      url : "<?php echo base_url('wirausaha/getDetail') ?>", 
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
