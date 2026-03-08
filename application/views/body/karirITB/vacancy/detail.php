
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
			<table class="table table-hover table-responsive border">
				<tbody>
					<tr>
						<td>Dari Perusahaan</td>
						<td><?= $fullData['company_name'] ?></td>
						<td>Tipe Perusahaan</td>
						<td><?php if($fullData['company_type']==1){ echo "Badan Usaha Milik Pemerintah"; } else {echo "Badan Usaha Milih Swasta"; } ?></td>
					</tr>
					<tr>
						<td>Job Position</td>
						<td><?= $fullData['job_position'] ?></td>
						<td>Lulusan yang dicari</td>
						<td>
							<?php
							if($fullData['looking_for']!=null){
								$result = str_replace('[', '', $fullData['looking_for']);
								$result = str_replace('"', '', $result);
								$result = str_replace(']', '', $result);
								$result = explode(",",$result);

								foreach($result as $key){
									echo "<li>".$key."</li>";
								}
							}else{
								echo "Tidak ada Kategori Lulusan";
							}
							?>
						</td>
					</tr>
					<tr>
						<td>Job Category</td>
						<td colspan="3">
							<?php
							if($fullData['category_id']!=null){
								$result = str_replace('[', '(', $fullData['category_id']);
								$result = str_replace('"', '', $result);
								$result = str_replace(']', ')', $result);
								$result = explode(",",$result);
								
								$CI =& get_instance();
								$CI->load->model('MMaster',"m");
								foreach($result as $row){ 

								$results= $CI->m->getJobCategory($row);   
									echo $results['category_name']."<br/>";                      
								}

							}else{
								echo "Tidak ada Kategori Lowongan";
							}
							?>
						</td>
					</tr>
					<tr>
						<td>Job Description</td>
						<td colspan="3"><?= $fullData['job_desc'] ?></td>
					</tr>
					<tr>
						<td>Job Qualification</td>
						<td colspan="3"><?= $fullData['job_qualifications'] ?></td>
					</tr>
					<tr>
						<td>Job Responsibility</td>
						<td colspan="3"><?= $fullData['job_responsibilities'] ?></td>
					</tr>
					<tr>
						<td>Job Location</td>
						<td colspan="3"><?= $fullData['job_location'] ?></td>
					</tr>
					<tr>
						<td>Other Information</td>
						<td colspan="3"><?= $fullData['other_information'] ?></td>
					</tr>
					<tr>
						<td>Tanggal Lowongan</td>
						<td><?= $fullData['start_date'] ?> s/d <?= $fullData['expiry_date'] ?></td>
						<td>Quota</td>
						<td><?= $fullData['quota'] ?></td>
					</tr>

				</tbody>
			</table>
		</div>

	</div>
</div>

