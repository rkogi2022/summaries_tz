<link href="<?php echo URL; ?>css/ifa_health.css" rel="stylesheet">

<div class="main-container">
    <div class="secondary-container">

        <?php if ($role == 'program' || $role == 'admin') { ?>
            <div class="region-toggle-container">
                <!-- Toggle label and slider on the same line -->
                <div class="switch-wrapper">
                    <span class="toggle-label"><b>Enable Region Data Entry</b></span>
                    <label class="switch">
                        <input type="checkbox" id="regionDataToggle">
                        <span class="slider round">
                            <span class="switch-text switch-on">ON</span>
                            <span class="switch-text switch-off">OFF</span>
                        </span>
                    </label>
                </div>

                <!-- Dropdowns shown inline under toggle -->
                <div id="region-district-selector" class="toggle-section" style="display:none;">
                    <span class="left-label">Region:</span>
                    <span>
                        <select id="region-dropdown" name="region" style="height:2rem; text-align: center;">
                            <option value="" disabled selected>-- SELECT REGION --</option>
                        </select>
                    </span>

                    <span class="left-label">District:</span>
                    <span>
                        <select id="district-dropdown" name="district" style="height:2rem; text-align: center;">
                            <option value="" disabled selected>-- SELECT DISTRICT --</option>
                        </select>
                    </span>
                </div>

            <!-- Divider line -->
            <hr id="toggle-divider" class="toggle-divider" style="display: none;">    
            </div>
            
        <?php } ?> 

        <button class="bt-green" id="past-submissions" onclick="listHfs()">View Past Submissions</button>
        <br/><br/>
        <div class="timeframe" style="display:none;">
            <p><b>Select the health facility, reporting month and year of the submission: </b></p>
            <select id="hfSelectPastSub" style="height:2rem;"></select>
            <select id="monthSelectPastSub" style="height:2rem;"></select>
            <input type="text" style=" width:100px; height:2rem; float:center;" id="yearPastSub">
            <button id="subm-timeframe" style="height:2rem;" class="bt-blue">View submission</button>
            <button id="cancel-view-sub" style="height:2rem;" class="bt-pink">Cancel</button>
            <button id="edit-past-sub" style="display:none;height:2rem; margin-left: auto;" class="bt-green">Edit Submission</button>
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
                <table class="titles">
                    <tr style="background-color:white;">
                        <th style="text-align:left; "> <b>MONTHLY HEALTH FACILITY REPORT</b></th>
                        <th style="text-align:left;">
                            <b>TREATING MONTH & YEAR:</b>
                            <select id="reporting_month" name='title_reporting_month'  style="height: 2rem; border: 2px solid black; font-weight: bold; font-size: 1.025rem; letter-spacing: 0.05em" onchange="select_reporting_monthYear('titles')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT MONTH --</option>
                            </select>
                            <select id="reporting_year" name='title_reporting_year'  style="height: 2rem; border: 2px solid black; font-weight: bold; font-size: 1.025rem; letter-spacing: 0.05em" onchange="select_reporting_monthYear('titles')">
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
                        <th class="left-aligned-text" colspan=2 >Name of Health Facility:</th>
                        <th class="left-aligned-text" colspan=3 >
                            <select  style=" height:2rem;" id="health_facility_name" class="readonly" disabled>
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT HEALTH FACILITY --</option>
                            </select>
                        </th>
                        <th class="left-aligned-text" colspan=1>District:</th>
                        <th colspan=2> 
                            <input type="text" id="district_name" value="<?php if (isset($district)) echo htmlspecialchars($district, ENT_QUOTES, 'UTF-8'); ?>" <?php echo isset($district) ? 'class="readonly" readonly' : 'class="readonly" readonly'; ?> >
                        </th>
                        <th class="left-aligned-text" colspan=2  >Health Facility in-charge:</th>
                        <th  colspan=2> <input type="text" id="health_facility_incharge" class="readonly optional-field" disabled></th>
                        <!-- <th style="display:none;"> <input type="text" id="id" value='-999'></th> -->
                    </tr>
                    <tr>
                        <th class="left-aligned-text" colspan=2 >Total schools in catchment area:</th>
                        <th colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="schools_no_tot" class="readonly" disabled></th>
                        <th class="left-aligned-text" colspan=2 >Total schools submitting Monthly School Reports:</th>
                        <th colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="schools_submitting_tot" class="readonly" disabled></th>
                        <th class="left-aligned-text" colspan=2 >% of schools submitting Monthly School Reports:</th>
                        <th colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="schools_submitting_percentage"class="readonly" readonly ></th>
                    </tr>
                    <tr>
                <th class="left-aligned-text" colspan=2 >Total HSAs in catchment area:</th>
                        <th  colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="hsa_tot" class="readonly" disabled></th>
                        <th class="left-aligned-text" colspan=2 >Total HSAs submitting Monthly Community Platform Reports:</th>
                        <th  colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="hsa_submitting_tot" class="readonly" disabled></th>
                        <th class="left-aligned-text" colspan=2 >% of HSAs submitting Monthly Community Platform Reports:</th>
                        <th  colspan=2> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="hsa_submitting_percentage" class="readonly" readonly ></th>
                    </tr>
                </table>
                <table class="ifa-consumption">
                    <tr>
                        <th colspan=2 class="table-title"> IFA Consumption</th>
                        <th class="table-title" style="text-align:center">School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"><b><u>For school report: </u></b>Total number of adolescent girls (10-19 years) enrolled in all schools under health facility (a) <br> 
                        <b><u>For Community Platform Report:</u></b> Total number of non-school going adolescent girls (10-19 years) under health facility (a)</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="sch_girls_tot" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_girls_tot" class="readonly" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"> Total number of adolescent girls (10-19 years) registered in the program (b)</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)"  id="sch_girls_reg_tot" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_girls_reg_tot" class="readonly" disabled></td>
                    </tr>
                 
                    <tr>
                        <td colspan=2 class="left-aligned-text">Total number of adolescent girls (10-19 years) consuming 1+ IFA tablet in the month (c)</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="sch_girls_cov_tot" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_girls_cov_tot" class="readonly" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Total number of adolescent girls (10-19 years) consuming 4-5 IFA tablets in the month (d)</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="sch_girls_comp_tot" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_girls_comp_tot" class="readonly" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"> <b>Coverage % (c)/(a) * 100 =</b></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly id="sch_girls_cov_perc"></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly id="comm_girls_cov_perc"></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text"><b>Compliance % (d)/(a) * 100 =</b></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly id="sch_girls_comp_perc"></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly id="comm_girls_comp_perc"></td>
                    </tr>
                </table>
                <table class="education">
                    <tr>
                        <th colspan=2 class="table-title">Nutrition and Health Education</th>
                        <th class="table-title" style="text-align:center">School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of Nutrition and Health Education sessions planned in the month</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="sch_edu_sessions_planned" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)"   id="comm_edu_sessions_planned" class="readonly" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of Nutrition and Health Education sessions conducted</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)"id="sch_edu_sessions_conducted" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_edu_sessions_conducted" class="readonly" disabled></td>
                    </tr>
                </table>
                <table class="effects">
                    <tr>
                        <th colspan=2 class="table-title"> Adverse Effects</th>
                        <th class="table-title" style="text-align:center" >School Report</th>
                        <th class="table-title" style="text-align:center">Community Platform Report</th>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Number of adolescent girls (10-19 years) who experienced adverse effects following IFA consumption (f)</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="sch_side_effects_tot" class="readonly" disabled></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" id="comm_side_effects_tot" class="readonly" disabled></td>
                    </tr>
                    <tr>
                        <td colspan=2 class="left-aligned-text">Percentage of adolescent girls (10-19 years) who experienced adverse effects following IFA consumption (f)/(a) * 100</td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly  id="sch_side_effects_perc"></td>
                        <td> <input type="text" onkeypress="return /[0-9]/.test(event.key)" class="readonly" readonly id="comm_side_effects_perc"></td>
                    </tr>
                </table>
                <table class="hf-contacts">
                    <tr>
                        <th rowspan=2 class="left-aligned-text">Health Facility In-charge Signature</th>
                        <th>FULL NAME</th>
                        <!-- <th>SIGNATURE</th> -->
                        <th>DATE(DD/MM/YYYY)</th>
                    <tr>
                        <td><input type="text" id="health_facility_incharge_name" class="readonly optional-field" disabled></td>
                        <!-- <td><input type="text"></td> -->
                        <td><input type="date" id="reporting_date" class="readonly optional-field" disabled></td>
                    </tr>
                </table>
            </div>
        <button id="hf_submit" class="bt-blue" style="margin-top:1rem;">SUBMIT</button>
        <button id="hf_edit_submit" class="bt-blue" style="margin-top:2rem;display:none;" onclick="submitEditedForm()">Save changes</button>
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
            <h4 style="color:black;" id='alert-content'><u>Validation Errors:</u></h4>
            <p id="message">This is the content of the modal.</p>
            <button class="bt-close-modal" id="bt-close-modal" onclick="closeValidationModal()">Close</button>
        </div>
    </div>

<script src="<?php echo URL; ?>/js/ifa_health_report.js"></script>
<script>
    var districtURL = '<?php echo URL; ?>ifa_reports/populate_Districts';
    var hfacilities = <?php echo json_encode($health_facilities, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    var submitURL = '<?php echo URL; ?>ifa_reports/submit_hf_report';
    var getReportURL = '<?php echo URL; ?>ifa_reports/get_past_hf_reports';
    var editURL = '<?php echo URL; ?>ifa_reports/edit_form';
    var get_hfs_url = '<?php echo URL; ?>ifa_reports/get_hfs_list';
</script>