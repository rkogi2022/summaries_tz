<link href="<?php echo URL; ?>css/edit_hf_list.css" rel="stylesheet">
<div class="main-container">
	<div class="secondary-container">
		<!--CENTRAL REGION CARD-->
		<div class="region">
	       <div class="region-header" onclick="toggleRegion(this)" data-region="CENTRAL">
	           <b style="font-size:16px;">
	               <h3>CENTRAL REGION</h3>
	           </b>
	       </div>
	       <div class="region-content">
	           <h4>DISTRICT :
	               <select class="styled-select district-dropdown">
	                   <option selected disabled>--Select District--</option>
	               </select>
	           </h4>
	           <table class="facility-table">
	               <thead class="facility-header">
	                   <tr>
							<th colspan="2" style="width:40%; text-align: justify">HEALTH FACILITY NAME</th>
							<th style="width:20%">HEALTH FACILITY TYPE</th>
							<th style="width:20%">TA NAME</th>
							<th style="width:20%">ACTIONS</th>
	                   </tr>
	               </thead>
	               <tbody class="facility-list" id="facility-list-central">
	                   <!-- Dynamically populated rows will appear here -->
	               </tbody>
	               <tfoot class="facility-footer" id="facility-footer-central" style="padding-top: 15px;">
	                   <td colspan="2" style="width: 34%"></td>
	                   <td style="width: 33%; align-content: center;">
	                       <button class="bt-blue add-button">ADD FACILITY</button>
	                   </td>
	                   <td style="width: 33%;">
	                       <button class="bt-green save-button">SAVE CHANGES</button>
	                   </td>
	               </tfoot>
	           </table>
	       </div>
		</div><!--end region card-->

		<!--NORTHERN REGION CARD-->
		<div class="region">
			<div class="region-header" onclick="toggleRegion(this)" data-region="NORTHERN">
				<b style="font-size:16px;">
				  <h3>NORTHERN REGION</h3>
				</b>
			</div>

		   <div class="region-content">
		       <h4>DISTRICT :
		           <select class="styled-select district-dropdown">
		               <option selected disabled>--Select District--</option>
		           </select>
		       </h4>
		       <table class="facility-table">
		           <thead class="facility-header">
				   		<tr>
							<th colspan="2" style="width:40%; text-align: justify">HEALTH FACILITY NAME</th>
							<th style="width:20%">HEALTH FACILITY TYPE</th>
							<th style="width:20%">TA NAME</th>
							<th style="width:20%">ACTIONS</th>
	                   </tr>
		           </thead>
		           <tbody class="facility-list" id="facility-list-northern">
		               <!-- Dynamically populated rows will appear here -->
		           </tbody>
		           <tfoot class="facility-footer" id="facility-footer-northern" style="padding-top: 15px;">
		               <td colspan="2" style="width: 34%"></td>
		               <td style="width: 33%; align-content: center;">
		                   <button class="bt-blue add-button">ADD FACILITY</button>
		               </td>
		               <td style="width: 33%;">
		                   <button class="bt-green save-button">SAVE CHANGES</button>
		               </td>
		           </tfoot>
		       </table>
		   </div>
  	  	</div><!--end region card-->

		<!--SOUTHERN REGION CARD-->
		<div class="region">
		  	<div class="region-header" onclick="toggleRegion(this)" data-region="SOUTHERN">
			    <b style="font-size:16px;">
			      <h3>SOUTHERN REGION</h3>
			    </b>
		  	</div>
		  	<div class="region-content">
		  	    <h4>DISTRICT :
		  	        <select class="styled-select district-dropdown">
		  	            <option selected disabled>--Select District--</option>
		  	        </select>
		  	    </h4>
		  	    <table class="facility-table">
		  	        <thead class="facility-header">
					  	<tr>
							<th colspan="2" style="width:40%; text-align: justify">HEALTH FACILITY NAME</th>
							<th style="width:20%">HEALTH FACILITY TYPE</th>
							<th style="width:20%">TA NAME</th>
							<th style="width:20%">ACTIONS</th>
	                   </tr>
		  	        </thead>
		  	        <tbody class="facility-list" id="facility-list-southern">
		  	            <!-- Dynamically populated rows will appear here -->
		  	        </tbody>
		  	        <tfoot class="facility-footer" id="facility-footer-southern" style="padding-top: 15px;">
		  	            <td colspan="2" style="width: 34%"></td>
		  	            <td style="width: 33%; align-content: center;">
		  	                <button class="bt-blue add-button">ADD FACILITY</button>
		  	            </td>
		  	            <td style="width: 33%;">
		  	                <button class="bt-green save-button">SAVE CHANGES</button>
		  	            </td>
		  	        </tfoot>
		  	    </table>
		  	</div>
  		</div><!--end region card-->

	</div><!--end secondary container-->
</div>

<script type="text/javascript">
	var districtURL = '<?php echo URL; ?>home/populate_Districts';
	var facilitiesURL = '<?php echo URL; ?>home/list_Facilities';
	var editURL = '<?php echo URL; ?>home/update_facilities';
	var deleteURL = '<?php echo URL; ?>home/delete_facilities';
	var addURL = '<?php echo URL; ?>home/add_facilities';
</script>
<script src="<?php echo URL; ?>/js/edit_hf_list.js"></script>