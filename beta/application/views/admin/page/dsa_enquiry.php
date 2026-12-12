<div class="container-fluid p-0">
    <nav aria-label="breadcrumb">
    <ol class="breadcrumb ">
        <li class="breadcrumb-item "><a href="<?php echo base_url("admin/Dashboard/");?>" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">DSA Enquiry</li>
    </ol>
    </nav>
</div>
<div class="container-fluid px-0">
    <?php if ($this->session->userdata('role') == 1) {?>
	<div class="row m-0">
		<div class="col-md-12 px-0">
		<?php echo form_open_multipart('admin/Slider/heading_update');?>
            
            <div class="card p-3 mb-0" style="box-shadow:unset;">
				<div class="cart-b">
            <div class="row align-items-end">
                <div class="col-md-3 mt-2">
                    <label for="Image Alt Description" class="form-label">Title <span class="text-danger">*</span></label>
                      <input type="text" name="title" id="title" class="form-control" value="<?= (isset($heading->title)) ? $heading->title : '' ; ?>" required placeholder="Add Title">
					  <input type="hidden" name="id" value="<?= (isset($heading->id)) ? $heading->id : '' ; ?>">
                    <?php echo form_error('title','<span class="text-danger mt-1">','</span>') ;?>
					 
               </div>
              
                 <div class="col-md-6">
                    
                      <input type="hidden" name="type" value="dsa_enquiry">
                    <label for="color" class="form-label"> Color</label>
                    <div class="input-group">
                        <input type="text" name="color" id="color" class="form-control" placeholder="Add button color" value="<?= (isset($heading->color)) ? $heading->color : '' ; ?>">
                        <input type="color" id="color_picker" class="form-control form-control-color" value="<?= (isset($heading->color)) ? $heading->color : '' ; ?>">
                    </div>
                    <?php echo form_error('color','<span class="text-danger mt-1">','</span>'); ?>
                </div>
                 <div class=" col-md-12  mt-2">
                 
                 <label for="description" class=" form-label">Description</label>
                 <textarea type="description" name="description" id="description" class="form-control" placeholder="Add description" ><?= (isset($heading->description)) ? $heading->description : '' ; ?></textarea>
                <script>
                         CKEDITOR.replace( 'description' );
                        </script>
                </div>
				 <?php
					$selected_domain_id = isset($_GET['domain_id']) ? (int)$_GET['domain_id'] : null;
					
					if ($selected_domain_id) {
						$website_id = $selected_domain_id;
					} else {
						$website_id = domain_id_get();
					}

					if ($this->session->userdata('type') == 'admin') { ?>
						<!-- <div class="col-md-3 mt-2">
							<label for="domain_id_main" class="form-label">Domain</label>
							<select class="form-control" id="domain_id_main" required name="domain_id" onchange="window.location.href = window.location.pathname + '?domain_id=' + this.value;">
								<?php foreach ($domains as $domain) { ?>
									<option <?= ($website_id == $domain['id']) ? 'selected' : ''; ?> value="<?= $domain['id'] ?>"> <?= $domain['url'] ?></option>
								<?php } ?>
							</select>
						</div> -->
                        <input type="hidden" name="domain_id"  class="form-control" value="3" >
				<?php }else{?>
					<input type="hidden" name="domain_id"  class="form-control" value="<?= $website_id ?>" >
				<?php }?>
				<div class=" col-md-3  mt-3">
					   <input type="submit" name="submit" id="submit" value="Submit" class="btn btn-info mt-4">
				</div>
			<?php echo form_close();?>
            </div>
		</div>
	</div>
    <?php  }?>
	<div class="row m-0">
        <div id="message" class="text-primary text-center"></div>
        <div class="table-responsive shadow-lg">
           
            <table class="table table-bordered text-center table-hover">
				<span class="text-center text-info mb-2" id="susid"> <?php echo $this->session->flashdata('success');?></span>
                <span class="text-center text-danger mb-2" id="errid"> <?php echo $this->session->flashdata('error');?></span>				
				<thead>
					<tr>
						<th class=''>Sl No.</th>
						<th class=''>Name</th>                                            
						<th class=''>Phone</th>                                            
						<th class=''>Email</th>                                          
						<th class=''>Address</th>                                            
						<th class=''>State</th>                                            
						<th class=''>City</th>                                            
						<th class=''>Pincode</th>                                        
						<th class=''>Date</th> 
					</tr>
				</thead>
				<tbody>
					<?php
					if(!empty($datas)) {
					 $num = 1 ; 
                    //  print_r($datas);die;
					foreach($datas as $data) {
                        $domain_name = $this->db->select('url')->where('id', $data->domain_id)->get('domains')->row();
						$state = $this->db->select('name')->where('id', $data->state)->get('states')->row();
						$assigned_admin = '';
						$parent_name = '';
						if(!empty($data->assigned_to)) {
							$admin = $this->db->select('name')->where('id', $data->assigned_to)->get('user_master')->row();
							$assigned_admin = $admin ? $admin->name : '';
						}
                        if(!empty($data->parent_user)) {
                        $parent = $this->db->select('name')->where('id', $data->parent_user)->get('user_master')->row();
                        $parent_name = $parent ? $parent->name : '';
                        }
                        ?>
					<tr>
						<td class=''><?php echo $num; ?></td>						
						<td class=''><?php echo $data->name; ?></td>                                               
						<td class=''><?php echo $data->mobile; ?></td>                                               
						<td class=''><?php echo $data->email; ?></td>                                                  
						<td class=''><?php echo $data->address; ?></td>                                               
						<td class=''><?php echo $state->name ?? $data->state; ?></td>                                               
						<td class=''><?php echo $data->city; ?></td>                                               
						<td class=''><?php echo $data->pincode; ?></td>                                          
						<td class=''><?php echo date('d-m-Y', strtotime($data->created_at)); ?></td>                   
					</tr>
				   <?php $num++;  } }?>
				</tbody>
			</table>
			</div>
		</div>
	</div>
</div>




<script>
document.addEventListener("DOMContentLoaded", function () {

    const textInput = document.getElementById("color");
    const colorPicker = document.getElementById("color_picker");

    // Initial Sync
    if (textInput.value) {
        colorPicker.value = textInput.value;
    } else {
        textInput.value = colorPicker.value;
    }

    // Text → Color Picker
    textInput.addEventListener("input", function () {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            colorPicker.value = this.value;
        }
    });

    // Color Picker → Text
    colorPicker.addEventListener("input", function () {
        textInput.value = this.value;
    });

});
</script>
