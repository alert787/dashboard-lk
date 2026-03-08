
<div class="container mb-4">
	<div class="nav-align-top mb-4">
		<div class="table-responsive">
			<table class="table table-hover table-responsive border">
				<tbody>
					<tr>
						<td>Jobseeker Name</td>
						<td><?= $fullData['full_name'] ?></td>
						<td>Gender</td>
						<td><?php if($fullData['gender']=="M"){ echo "Male"; } else {echo "Female"; } ?></td>
					</tr>
					<tr>
						<td>NIK</td>
						<td><?= $fullData['nik'] ?></td>
						<td>NIM</td>
						<td><?= $fullData['nim'] ?></td>
					</tr>
					<tr>
						<td>Birth Place</td>
						<td><?= $fullData['birth_place'] ?></td>
						<td>Birth Date</td>
						<td><?= $fullData['birth_date'] ?></td>
					</tr>
					<tr>
						<td>Religion</td>
						<td><?= $fullData['religion'] ?></td>
						<td>Marital Status</td>
						<td><?= $fullData['marital_status'] ?></td>
					</tr>
					<tr>
						<td>Phone 1</td>
						<td><?= $fullData['phone'] ?></td>
						<td>Phone 2</td>
						<td><?= $fullData['phone2'] ?></td>
					</tr>
					<tr>
						<td>Website</td>
						<td><?= $fullData['website'] ?></td>
						<td>Alternate eMail</td>
						<td><?= $fullData['alternate_email'] ?></td>
					</tr>
					<tr>
						<td>Address</td>
						<td colspan="3"><?= $fullData['address'] ?></td>
					</tr>
					<tr>
						<td>City</td>
						<td><?= $fullData['city'] ?></td>
						<td>Province</td>
						<td><?= $fullData['province'] ?></td>
					</tr>
					<tr>
						<td>Nationality</td>
						<td><?= $fullData['nationality'] ?></td>
						<td>Postal Code</td>
						<td><?= $fullData['postal_code'] ?></td>
					</tr>
					<tr>
						<td>Permanent Address</td>
						<td colspan="3"><?= $fullData['permanent_address'] ?></td>
					</tr>
					<tr>
						<td>Permanent City</td>
						<td><?= $fullData['permanent_address_city'] ?></td>
						<td>Permanent Province</td>
						<td><?= $fullData['permanent_address_province'] ?></td>
					</tr>
					<tr>
						<td>Pemanent Phone</td>
						<td><?= $fullData['permanent_address_phone'] ?></td>
						<td>ZIP</td>
						<td><?= $fullData['zip'] ?></td>
					</tr>
					<tr>
						<td>Identity Card</td>
						<td><?= $fullData['id_number'] ?></td>
						<td>Driver License</td>
						<td><?= $fullData['license_drive_number'] ?></td>
					</tr>
					<tr>
						<td>Total Working Experience</td>
						<td><?= $fullData['total_working_experience'] ?></td>
						<td>Is ITB</td>
						<td><?= $fullData['is_itb'] ?></td>
					</tr>
					<tr>
						<td>Emergency Contact</td>
						<td><?= $fullData['emergency_contact_person'] ?></td>
						<td>Emergency Relationship</td>
						<td><?= $fullData['emergency_relationship'] ?></td>
					</tr>
					<tr>
						<td>Emergency Occupation</td>
						<td><?= $fullData['emergency_occupation'] ?></td>
						<td>Emergency Phone</td>
						<td><?= $fullData['emergency_phone'] ?></td>
					</tr>
					<tr>
						<td>Emergency Address</td>
						<td colspan="3"><?= $fullData['emergency_address'] ?></td>
					</tr>
					<tr>
						<td>Emergency City</td>
						<td><?= $fullData['emergency_city'] ?></td>
						<td>Emergency Province</td>
						<td><?= $fullData['emergency_province'] ?></td>
					</tr>
				</tbody>
			</table>
			<hr/>
			<small>Academic</small>
			<?php
			if($academic==null){
				echo "[ Jobseekers do not fill out the form provided ]";
			}else{
				?>
				<table class="table table-hover table-responsive border">
					<tbody>
						<?php
						foreach($academic as $ac){
							?>
							<tr>
								<td>
									Degree
								</td>
								<td><?= $ac['degree'] ?></td>
								<td>
									Graduation Year
								</td>
								<td><?= $ac['graduation_year'] ?></td>

								<td>University</td>
								<td><?= $ac['university'] ?></td>
							</tr>
							<tr>
								<td>Faculty</td>
								<td><?= $ac['faculty'] ?></td>
								<td>Mayor</td>
								<td><?= $ac['mayor'] ?></td>
								<td>GPA</td>
								<td><?= $ac['gpa'] ?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>

			<?php } ?>
			<hr/>
			<small>Additional Information</small>
			<?php
			if($additional==null){
				echo "[ Jobseekers do not fill out the form provided ]";
			}else{
				?>
				<table class="table table-hover table-responsive border">
					<?php
					foreach($additional as $ac){
						?>
						<tr>
							<td>
								Addiotional Information
							</td>
							<td><?= $ac['additional_information'] ?></td>
						</tr>
						<?php
					}
					?>
				</table>

			<?php } ?>

			<!-- <?php
			print_r($award);
			print_r($committee);
			print_r($employment);
			print_r($family);
			print_r($family_condition);
			print_r($foreign_lang);
			print_r($health);
			print_r($health_accident);
			print_r($health_alergic);
			print_r($health_matter);
			print_r($interest);
			print_r($live_status);
			print_r($organization);
			print_r($paper);
			print_r($practical);
			print_r($profile);
			print_r($reference);
			print_r($scholarship);
			print_r($skill);
			print_r($toefl);
			print_r($training);
			print_r($work_situated);
		?> -->
	</div>

</div>
</div>

