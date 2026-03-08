
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
			<table class="table table-hover table-responsive border">
				<tbody>
					<tr>
						<td>Tanggal Daftar - Tanggal Habis</td>
						<td><?= $fullData['registration_date'] ?> s/d <?= $fullData['expiry_date'] ?></td>
						<td>Kategori Perusahaan</td>
						<td><?= $fullData['specialist_industry'] ?></td>
					</tr>
					<tr>
						<td>Dari Perusahaan</td>
						<td><?= $fullData['company_name'] ?></td>
						<td>Tipe Perusahaan</td>
						<td><?php if($fullData['company_type']==1){ echo "Badan Usaha Milik Pemerintah"; } else {echo "Badan Usaha Milih Swasta"; } ?></td>
					</tr>
					<tr>
						<td>Website Perusahaan</td>
						<td><?= $fullData['website'] ?></td>
						<td>Fax Perusahaan</td>
						<td><?= $fullData['fax'] ?></td>
					</tr>
					<tr>
						<td>Kontak Person</td>
						<td><?= $fullData['cp_name'] ?> - <?= $fullData['cp_position'] ?> </td>
						<td>Kontak Email - Telp</td>
						<td><?= $fullData['cp_email'] ?> - <?= $fullData['phone'] ?></td>
					</tr>
					<tr>
						<td>Deskripsi Perusahaan</td>
						<td colspan="3"><?= $fullData['company_desc'] ?></td>
					</tr>
					<tr>
						<td>Alamat Perusahaan</td>
						<td colspan="3"><?= $fullData['address'] ?></td>
					</tr>
				</tbody>
			</table>
		</div>

	</div>
</div>

