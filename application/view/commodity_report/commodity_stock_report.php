<link href="<?php echo URL; ?>css/ifa_commodity.css" rel="stylesheet">

<div class="main-container">
    <div class="secondary-container">
        <!-- Past submissions -->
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
                <h3 style="margin-left: 10px">Please select the Reporting Day, Month and Year first before proceeding with data entry. Data entry will only be allowed once a Reporting Day, Month and Year are selected.</h3>
            </div>
            <!-- Name and date table -->
            <div class="table-container" style="padding-bottom: 20px;">
                <table id="name-date-details">
                    <tr>
                        <th class="details" colspan=2>Name of Health Facility</th>
                        <td class="left-aligned-text" colspan=3>
                            <select name="health_facility" id="health_facility_name" style="height: 2rem; width: 98%; margin: 5px; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" class="readonly" disabled>
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT HEALTH FACILITY --</option>
                            </select>
                        </td>
                        <th class="details" colspan=1>Date</th>
                        <td colspan=2>
                            <select name="form_date" id="reporting_date" style="height: 2rem; width: 90%; margin: 7px; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" onchange="select_reporting_dayMonthYear('form')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT DAY --</option>
                            </select>
                        </td>
                        <th class="details" colspan=1>Month</th>
                        <td colspan=2>
                            <select name="form_month" id="reporting_month" style="height: 2rem; width: 90%; margin: 7px; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" onchange="select_reporting_dayMonthYear('form')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT MONTH --</option>
                            </select>
                        </td>
                        <th class="details" colspan=1>Year</th>
                        <td colspan=2>
                            <select name="form_year" id="reporting_year" style="height: 2rem; width: 90%; margin: 7px; border: 2px solid black; font-weight: bold; font-size: 1rem; letter-spacing: 0.05em" onchange="select_reporting_dayMonthYear('form')">
                                <!-- Set a default selected disabled option -->
                                <option value="" disabled selected>-- SELECT YEAR --</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                            </select>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Prepared and checked by table -->
            <div class="table-container" style="padding-bottom: 20px;">
                <table id="prepared-by-checked-by">
                    <tr class="longer-inputs">
                        <th class="details" colspan=1>Prepared by</th>
                        <td colspan=5><input type="text" id="prepared_by" class="readonly" disabled></td>
                        <th class="details" colspan=1>Position</th>
                        <td colspan=4><input type="text" id="prepared_by_position" class="readonly" disabled></td>
                    </tr>
                    <tr class="longer-inputs">
                        <th class="details" colspan=1>Checked by</th>
                        <td colspan=5><input type="text" id="checked_by" class="readonly" disabled></td>
                        <th class="details" colspan=1>Position</th>
                        <td colspan=4><input type="text" id="checked_by_position" class="readonly" disabled></td>
                    </tr>
                </table>
            </div>

            <!-- Commodity stock table -->
            <div class="table-container" style="padding-bottom: 20px;">
                <table id="commodity">
                    <tr>
                        <th class="details" colspan=2>Commodity</th>
                        <th class="details" colspan=2>Packaging unit (e.g. 100 ct bottles)</th>
                        <th class="details" colspan=2>Stock on the first day of the month (A)</th>
                        <th class="details" colspan=2>Quantity received in the month (B)</th>
                        <th class="details" colspan=2>Quantity distributed (C)</th>
                        <th class="details" colspan=2>Quantity lost or damaged (D)</th>
                        <th class="details" colspan=2>Stock on the last day of the month E=(A+B)-(C+D)</th>
                        <th class="details" colspan=2>Stock out within the month (Yes/No)</th>
                        <th class="details" colspan=2>Request for the following month (quarterly quantity)</th>
                    </tr>
                    <tr>
                        <th class="sub-category" colspan=2>Iron and Folic acid tablets</th>
                        <!-- ifa data input rows -->
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="packaging_unit" class="readonly" disabled></td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="first_day_stock" class="readonly" disabled></td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="quantity_received_in_month" class="readonly" disabled></td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="quantity_distributed" class="readonly" disabled></td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="quantity_damaged" class="readonly" disabled></td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="last_day_stock" class="readonly" readonly></td>
                        <td colspan="2">
                            <!-- Radio button options -->
                            <div id="yes_no_container" style="display: flex; gap: 20px; margin:7px; align-items: center;">
                                <label class="radio-label"><input type="radio" name="stock_out_within_month" value="yes" required class="readonly" disabled>Yes</label>
                                <label class="radio-label"><input type="radio" name="stock_out_within_month" value="no" required class="readonly" disabled>No</label>
                            </div>
                        </td>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="following_month_request" class="readonly" disabled></td>
                    </tr>
                    <!--albendazole data input rows -->
                    <!-- <tr>
                        <th class="sub-category" colspan=2>Albendazole tablets</th>
                        <td colspan="2"><input type="text" id="abz_packaging_unit"/></td>
                        <td colspan="2"><input type="text" id="abz_first_day_stock"/></td>
                        <td colspan="2"><input type="text" id="abz_quantity_received_in_month"/></td>
                        <td colspan="2"><input type="text" id="abz_quantity_distributed"/></td>
                        <td colspan="2"><input type="text" id="abz_quantity_damaged"/></td>
                        <td colspan="2"><input type="text" id="abz_last_day_stock"/></td>
                        <td colspan="2">
                            <select name="stock_out" id="yes_no_dropdown">
                                <option value="" disabled selected>Choose an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </td>
                        <td colspan="2"><input type="text" id="abz_request_for_following_month"/></td>
                    </tr> -->
                </table>
            </div>

            <!-- Totals table -->
            <div class="table-container">
                <table id="totals">
                    <tr>
                        <th class="details" colspan=3>Total HSAs in catchment area (F)</th>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="total_hsas" class="readonly" disabled></td>
                        <th class="details" colspan=3>HSAs picking up IFA for non-school going girls 10-19 years this month (from Monthly Community Platform Reports) (H)</th>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="hsa_for_non_school_going_girls" class="readonly" disabled></td>
                        <th class="details" colspan=3>% HSAs picking up IFA for non-school going girls 10-19 years this month: (H)/(F)*100</th>
                        <td colspan="2"><input type="text" id="percentage_hsa_for_non_school_going_girls" class="readonly" readonly></td>
                    </tr>
                    <tr>
                        <th class="details" colspan=3>Total schools in catchment area (G)</th>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="total_schools" class="readonly" disabled></td>
                        <th class="details" colspan=3>Schools received IFA for this month (from Monthly School Reports) (I)</th>
                        <td colspan="2"><input type="text" onkeypress="return /[0-9]/.test(event.key)" id="schools_receiving_ifa" class="readonly" disabled></td>
                        <th class="details" colspan=3>% Schools receiving IFA for this month: (I)/(G)*100</th>
                        <td colspan="2"><input type="text" id="percentage_schools_receiving_ifa" class="readonly" readonly></td>
                    </tr>
                </table>
            </div>
            
            <!-- Buttons -->
            <button id="submit_report" class="bt-blue" style="margin-top: 1rem;" onclick="submit()">SUBMIT</button>
            <button id="hf_edit_submit" class="bt-blue" style="margin-top:2rem;display:none;" onclick="submitEditedForm()">Save changes</button>
        </div>
    </div>
</div>

<!-- Modal for reporting month, day and year selection -->
<!-- <div id="reporting-date-modal" class="modal-selection" style="display: block; box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2); border-radius: 10px; padding: 30px; ">
    <div class="modal-content" style="padding: 20px; padding-right: 5px; position: relative; width: 50%;">
        <h3 id='alert-content' style="margin-bottom: 20px; color: darkred; font-size: 20px; font-weight: bold; text-decoration: underline; font-stretch: semi-condensed;">SELECT THE REPORTING MONTH DAY & YEAR</h3>
        <div style="color:black; margin-top: 20px; margin-bottom: 20px;">
            <label for="modal_reporting_dayMonthYear" style="font-weight: bold;font-size: 17px; font-stretch: expanded;" >Reporting Month, Day & Year:</label>
            <select id="modal_reporting_month" style="height: 2.5rem; width: 20%; font-size: 17px; padding: 5px;  border: none; border-bottom: 3px solid #888; outline: none; text-align: justify;"></select>
            <select id="modal_reporting_day" style="height: 2.5rem; width: 15%; font-size: 17px; padding: 5px;  border: none; border-bottom: 3px solid #888; outline: none; text-align: justify;"></select>
            <input type="text" id="modal_reporting_year" style="height: 2.5rem; width: 15%; font-size:17px; padding: 5px; border: none; border-bottom: 3px solid #888; outline: none; text-align: center; float: center;">
            <button class="bt-close-modal" id="bt-close-modal" style="margin-left:20px; padding: 10px 20px; background-color: #20253a; color: #ffffff; border: none; font-size: 16px; font-weight: bold; font-stretch:expanded; border-radius: 5px; cursor: pointer;" onclick="select_reporting_dayMonthYear('modal')">OK!</button>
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

<script>
    var hfacilities = <?php echo json_encode($health_facilities, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    var get_hfs_url = '<?php echo URL; ?>commodity_report/get_hfs_list';
    var submitURL = '<?php echo URL; ?>commodity_report/submit_stock_report';
    var getReportURL = '<?php echo URL; ?>commodity_report/get_past_stock_reports';
    var editURL = '<?php echo URL; ?>commodity_report/edit_stock_report';
</script>
<script src="<?php echo URL; ?>/js/ifa_commodity_report.js"></script>