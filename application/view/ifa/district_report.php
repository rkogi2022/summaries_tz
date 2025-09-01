<link href="<?php echo URL; ?>css/ifa_district.css" rel="stylesheet">

<div class="main-container">
    <div class="secondary-container">
        <!-- Button and Title Section -->
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <button class="bt-green" id="past-submissions">View past submissions</button>
            <h3 id="alert-title" style="color: red; display: none; margin: 0; text-decoration: underline;">INCOMPLETE HEALTH FACILITY REPORT SUBMISSIONS</h3>
        </div>
        <!-- Unsubmitted Health Facilities Section -->
        <div id="unsubmitted-hfs-container" style="display: none; margin-top: 1rem; width:275%; margin-left: 4.5rem;">
            <p id="message" style="font-weight:bold;">The following Health Facilities have not submitted their reports:</p>
            <div id="unsubmitted-hfs-list" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;"></div>
            <p id="message" style="font-weight: bold;">Kindly submit these Health Facility Reports before filling in the District Report. You will not able to submit data otherwise.</p>
        </div>
        <br/>
        <div class="timeframe" style="display:none;">
            <p><b>Select the reporting month and year of the form:</b></p>
            <select id="monthSelectPastSub" style="height:2rem;"></select>
            <input type="text" style=" width:100px; height:2rem; float:center;" id="yearPastSub">
            <button id="subm-timeframe" style="height:2rem;" class="bt-blue">View submission</button>
            <button id="cancel-view-sub" style="height:2rem; " class="bt-pink" onclick="refresh()">Cancel</button>
            <button id="edit-past-sub" style="display:none;height:2rem;margin-left: auto;" class="bt-green" >Edit Submission</button>
            <br/>
        </div>

        <div id="form-container">
            <div id="instructions">
                <div style="display: flex; align-items: center">
                    <img src="<?php echo URL; ?>img/risk-icon.png" alt="warning-icon" style="width: 25px; height:25px;  margin-right: 5px">
                    <h2 style="color: #FFAA33; margin: 0; text-decoration: underline; font-size: 1.2rem">INSTRUCTIONS</h2>
                </div>
                <h3 style="margin-left: 10px">Please select the Treating Month and Year first before proceeding with data entry. Data entry will only be allowed once a Treating Month and Year are selected.</h3>
            </div>
            <div class="table-container">
                <table class="titles" >
                    <tr style="background-color:white;">
                        <th style="text-align:left;"> <b>MONTHLY DISTRICT REPORT</b></th>
                        <th style="text-align:left;">
                            <b>TREATING MONTH & YEAR:</b>
                            <select id="dist_reporting_month" name='title_reporting_month'  style="height: 2rem; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" onchange="select_reporting_monthYear('titles')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT MONTH --</option>
                            </select>
                            <select id="dist_reporting_year" name='title_reporting_year'  style="height: 2rem; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" onchange="select_reporting_monthYear('titles')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT YEAR --</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                            </select>                            
                        </th>
                    </tr>
                </table>
                <table class="form-details">
                    <tr>
                        <th class="left-aligned-text"  colspan=2 >Name of District:</th>
                        <th colspan=2> <input type="text" id="district-dist" value="<?php if(isset($district)) echo htmlspecialchars($district, ENT_QUOTES, 'UTF-8');?>" disabled></th>
                    </tr>
                    <tr>
                        <th class="left-aligned-text"  colspan=2 >Name of District Nutrition Officer:</th>
                        <th colspan=2> <input type="text" id="dist_dno_name" disabled></th>
                    </tr>
                    <tr>
                        <th class="left-aligned-text"  colspan=2 >Total number of Health Facilities in the District: </th>
                        <th colspan=2> <input type="text" id="" value="<?php echo isset($no_of_hf_in_district) ? htmlspecialchars($no_of_hf_in_district, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></th>

                    </tr>
                    <tr>
                        <th class="left-aligned-text"  colspan=2 >Total number of Schools in the District:</th>
                        <th colspan=2> <input type="text" id="dist_schools_tot" value="<?php echo isset($district_data[0]->d_schools_tot) ? htmlspecialchars($district_data[0]->d_schools_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></th>
                    </tr>
                    <tr>
                        <th class="left-aligned-text"  colspan=2 >Total number of Health Facilities submitting monthly report: </th>
                        <th colspan=2> <input type="text" id="hf_submitted_no" value="<?php echo isset($district_data[0]->hf_submitted_no) ? htmlspecialchars($district_data[0]->hf_submitted_no, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></th>
                    </tr>
                </table>
                <table class="ifa-consumption">
                    <tr>
                        <th colspan=2 class="table-title"> IFA Consumption</th>
                        <th class="table-title" style="text-align:center">School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"><b>For school report: </b>Total number of adolescent girls (10-19 years) enrolled in all schools in District (a) <br> 
                        <b>For Community Platform Report:</b> Total number of non-school going adolescent girls (10-19 years) in the District (a)</td>
                        <td><input type="text" id="sch_girls_tot" value="<?php echo isset($district_data[0]->d_sch_girls_tot) ? htmlspecialchars($district_data[0]->d_sch_girls_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td> <input type="text" id="comm_girls_tot" value="<?php echo isset($district_data[0]->d_comm_girls_tot) ? htmlspecialchars($district_data[0]->d_comm_girls_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"> Total number of adolescent girls (10-19 years) registered in the program in the District (b)</td>
                        <td><input type="text" id="sch_girls_reg_tot" value="<?php echo isset($district_data[0]->d_sch_girls_reg_tot) ? htmlspecialchars($district_data[0]->d_sch_girls_reg_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td> <input type="text" id="comm_girls_reg_tot" value="<?php echo isset($district_data[0]->d_comm_girls_reg_tot) ? htmlspecialchars($district_data[0]->d_comm_girls_reg_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Total number of adolescent girls (10-19 years) consuming 1+ IFA tablet in the month (c)</td>
                        <td><input type="text" id="sch_girls_cov_tot" value="<?php echo isset($district_data[0]->d_sch_girls_cov_tot) ? htmlspecialchars($district_data[0]->d_sch_girls_cov_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td><input type="text" id="comm_girls_cov_tot"value="<?php echo isset($district_data[0]->d_comm_girls_cov_tot) ? htmlspecialchars($district_data[0]->d_comm_girls_cov_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Total number of adolescent girls (10-19 years) consuming 4-5 IFA tablets in the month (d)</td>
                        <td><input type="text"  id="sch_girls_comp_tot" value="<?php echo isset($district_data[0]->d_sch_girls_comp_tot) ? htmlspecialchars($district_data[0]->d_sch_girls_comp_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td><input type="text" id="comm_girls_comp_tot" value="<?php echo isset($district_data[0]->d_comm_girls_comp_tot) ? htmlspecialchars($district_data[0]->d_comm_girls_comp_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"><b>Coverage % (c)/(a) * 100 =</b></td>
                        <td> <input type="text" id="dist_sch_cov_perc" readonly disabled></td>
                        <td> <input type="text" id="dist_comm_cov_perc" readonly disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"><b>Compliance % (d)/(a) * 100 =</b></td>
                        <td> <input type="text" id="dist_sch_comp_perc" readonly disabled></td>
                        <td> <input type="text" id="dist_comm_comp_perc" readonly disabled></td>
                    </tr>
                </table>
                <table class="education">
                    <tr>
                        <th colspan=2 class="table-title">Education</th>
                        <th class="table-title" style="text-align:center">School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of Nutrition and Health Education sessions planned in the month</td>
                        <td><input type="text" id="dist_sch_edu_sessions_planned" value="<?php echo isset($district_data[0]->d_sch_edu_sessions_planned) ? htmlspecialchars($district_data[0]->d_sch_edu_sessions_planned, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td><input type="text" id="dist_comm_edu_sessions_planned" value="<?php echo isset($district_data[0]->d_comm_edu_sessions_planned) ? htmlspecialchars($district_data[0]->d_comm_edu_sessions_planned, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of Nutrition and Health Education sessions conducted</td>
                        <td>  <input type="text" id="dist_sch_edu_sessions_conducted" value="<?php echo isset($district_data[0]->d_sch_edu_sessions_conducted) ? htmlspecialchars($district_data[0]->d_sch_edu_sessions_conducted, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td>  <input type="text" id= "dist_comm_edu_sessions_conducted" value="<?php echo isset($district_data[0]->d_comm_edu_sessions_conducted) ? htmlspecialchars($district_data[0]->d_comm_edu_sessions_conducted, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                </table>
                <table class="effects">
                    <tr>
                        <th colspan=2 class="table-title"> Adverse Effects</th>
                        <th class="table-title" style="text-align:center">School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of adolescent girls (10-19 years) who experienced common adverse effects following IFA consumption (f)</td>
                        <td><input type="text" id="sch_side_eff_tot"value="<?php echo isset($district_data[0]->d_sch_side_effects_tot) ? htmlspecialchars($district_data[0]->d_sch_side_effects_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                        <td><input type="text" id="comm_side_eff_tot"value="<?php echo isset($district_data[0]->d_comm_side_effects_tot) ? htmlspecialchars($district_data[0]->d_comm_side_effects_tot, ENT_QUOTES, 'UTF-8') : ' '; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Percentage of adolescent girls (10-19 years) who experienced common adverse effects following IFA consumption (f)/(a) * 100</td>
                        <td><input type="text" id="dist_sch_side_eff_perc" disabled></td>
                        <td><input type="text" id="dist_comm_side_eff_perc" disabled></td>
                    </tr>
                </table>
                <table class="district-contacts">
                    <tr>
                        <th rowspan=2 class="left-aligned-text">District Nutritionist</th>
                        <th>FULL NAME</th>
                        <th>PHONE NO.</th>
                        <th>DATE(DD/MM/YYYY)</th>
                    <tr>
                        <td><input type="text" id="dist_dn_name" disabled></td>
                        <td><input type="text" class="phoneInput" maxlength="10" minlength="10" id="dist_dn_phone" disabled></td>
                        <td><input type="date" id="dist_dn_date" disabled></td>
                    </tr>
                        <th rowspan=2 class="left-aligned-text">District Health Officer</th>
                        <th>FULL NAME</th>
                        <th>PHONE NO.</th>
                        <th>DATE(DD/MM/YYYY)</th>
                    </tr>
                    <tr>
                        <td><input type="text" id="dist_dho_name" disabled></td>
                        <td><input type="text"  class="phoneInput" maxlength="10" minlength="10" id="dist_dho_phone" disabled></td>
                        <td><input type="date" id="dist_dho_date" disabled></td>
                    </tr>
                </table>
            </div>
            <button id="district_submit" class="bt-blue" style="margin-top:2rem;" onclick="submit()">SUBMIT</button>
            <button id="hf_edit_submit" class="bt-blue" style="margin-top:2rem;display:none;" onclick="submit()">Save changes</button>
        </div>

    </div>
</div>

<!-- Modal for Reporting Month, Year selection -->
   <!-- <div id="reporting-month-modal" class="modal-selection" style="display: block; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); border-radius: 10px; padding: 30px; ">
        <div class="modal-content" style="padding: 20px; padding-right: 5px; position: relative; width: 40%;">
            <h3 id='alert-content' style="margin-bottom: 20px; color: darkred; font-size: 20px; font-weight: bold; text-decoration: underline; font-stretch: semi-condensed;">SELECT THE REPORTING MONTH & YEAR</h3>
            <div style="color:black; margin-left: 5px; margin: 20px;">
                <label for="modal_reporting_monthYear" style="font-weight: bold;font-size: 17px; font-stretch: expanded;" >Reporting Month & Year:</label>
                <select id="modal_reporting_month" style="height: 2.5rem; width: 25%; font-size: 17px; padding: 5px;  border: none; border-bottom: 3px solid #888; outline: none; text-align: justify;"></select>
                <input type="text" id="modal_reporting_year" style="height: 2.5rem; width: 15%; font-size:17px; padding: 5px; border: none; border-bottom: 3px solid #888; outline: none; text-align: center; float: center;" >
                <button class="bt-close-modal" id="bt-close-modal" style="margin-left:20px; padding: 10px 20px; background-color: #20253a; color: #ffffff; border: none; font-size: 16px; font-weight: bold; font-stretch:expanded; border-radius: 5px; cursor: pointer;" onclick="select_reporting_monthYear('modal')">OK!</button>
            </div>
        </div>
    </div> -->

<!-- Modal for Validation Messages -->
    <div id="validation-modal" class="modal-selection" style="display:none;">
        <div class="modal-content" style="padding: 20px; position: relative;">
            <span class="span-close-modal" id="span-close-modal" onclick="closeValidationModal()">&times;</span>
            <h4 style="color:black;" id='validation-alert-content'><u>Validation Errors:</u></h4>
            <p id="validation-message">This is the content of the modal.</p>
            <button class="bt-close-modal" id="bt-close-modal" onclick="closeValidationModal()">Close</button>
        </div>
    </div>

<!-- Modal for Health facilities submitted check 
   <div id="hf-check-modal" class="modal-selection" >
        <div class="modal-content" style="padding: 20px; position: relative;">
            <h3 style="color:red;" id='alert-content'>INCOMPLETE HEALTH FACILITY REPORT SUBMISSIONS</h3>
            <p id="message">The following Health Facilities have not submitted their reports:</p>
            <ol id="unsubmitted-hfs">
               
            </ol>
            <p id="message">Kindly submit these Health Facility Reports before filling in the District Report</p>
            <div style="display:flex; gap:1rem;">
                <button class="bt-close-modal" id="past-submissions-modal" >View past submissions</button> 
                <button class="bt-close-modal" style="background-color:#5dd9be;"  onClick="to_url(`<?php echo URL;?>/ifa_reports/health_facility`)"  >Back to Health Facility Report</button> 
            </div>  
        </div>
    </div>-->

<script src="<?php echo URL; ?>/js/utils.js"></script>
<script src="<?php echo URL; ?>/js/ifa_district_report.js"></script>

<script>
    var submitURL = '<?php echo URL; ?>ifa_reports/submit_district_report';
    var getReportURL = '<?php echo URL; ?>ifa_reports/get_past_district_reports';
    var noTotalHFs = '<?php echo ($no_of_hf_in_district) ?>'
    var get_hfs_url = '<?php echo URL; ?>ifa_reports/get_hfs_list';
    var district_data_url = '<?php echo URL; ?>ifa_reports/get_district_data';
    
</script>