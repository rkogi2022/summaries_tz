<link href="<?php echo URL; ?>css/treatment_summary.css" rel="stylesheet">
<div class="main-container">

  <div class="secondary-container">
  <?php if ($role == 'district') { ?>
    <button class="bt-blue" onclick="to_url('<?php echo URL; ?>submissions_dtw/index')">BACK</button>
 <?php } ?> 
  
  <br><br>
    <!-- titles table -->
    <div class="table-container">
        <table style="width:100%">
            <thead >
             <form id="form_titles">
                <tr>
                    <th colspan=4 >
                        <div class="form-images">
                        <img src="<?php echo URL; ?>img/who_logo.png" alt="logo" style="padding-left:1rem;width: 150px; height: auto;">
                        <img src="<?php echo URL; ?>img/malawi_coa.png" alt="logo" style=" width: 100px; height: 100px;">
                        <img src="<?php echo URL; ?>img/ea_logo.png" alt="logo" style="padding-right:1rem; width: 150px; height: auto;">
                        </div>
                    </th>
                </tr>
                <tr>
                    <th colspan=4 style="font-size:14px">SCHISTOSOMISASIS AND SOIL TRANSMITTED HELMINTHS CONTROL PROGRAMME <br> 
                        <span style="font-size:12px">TREATMENT SUMMARY FORM</span>
                    </th> 
                </tr>
                <tr style="text-align:left;">
                    <th colspan=4 > SITE (SELECT ONE):
                        <select name="site_type" id="site-dropdown" style="margin-right: 30px" class="styled-select"> 
                            <option value="healthFacility-<?php echo htmlspecialchars($villageOrSchool); ?>" selected>HEALTH FACILITY</option>
                        </select>

                        SITE NAME:
                        <input type="text" class="site-name-inp" id="facility-name" name="site_name"
                            value="<?php echo htmlspecialchars($hf ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly disabled>
                    </th>
                </tr>
                <tr class="longer-inputs" style="text-align:left;"> 
                    <th>REGION: 
                         <select id="region-dropdown" name="region" class="styled-select">
                            <option value="<?php echo htmlspecialchars($region ?? ''); ?>" selected>
                                <?php echo htmlspecialchars($region ?? ''); ?>
                            </option>
                         </select>
                     </th>
                     <th>DISTRICT: 
                         <select id="district-dropdown" name="district" class="styled-select district-dropdown">
                            <option value="<?php echo htmlspecialchars($district ?? ''); ?>" selected>
                                <?php echo htmlspecialchars($district ?? ''); ?>
                            </option>
                         </select>
                     </th> 
                     <th>HEALTH FACILITY: 
                         <select id="facility-dropdown" name="health_facility" class="styled-select facility-dropdown">
                            <option value="<?php echo htmlspecialchars($hf ?? ''); ?>" selected>
                                <?php echo htmlspecialchars($hf ?? ''); ?>
                            </option>

                         </select>
                     </th> 
                    <th>TA: 
                        <input type="text" name="ta" class="ta" style="border-top: none; border-right: none; border-left: none; ">
                    </th> 
                </tr>
                <tr class="longer-inputs" style="text-align:left; border-top: none; border-right: none; border-left: none;">
                    <th colspan=2>REPORTED BY: <input type="text" name="reported_by" class="reported_by"></th>
                    <th colspan=2>VERIFIED BY: <input type="text" name="verified_by" class="verified_by"></th>
                </tr>
             </form> <!-- end titles form -->
            </thead>
        </table>
    </div> <!-- end titles table -->
    <!-- registration, pzq, abz tables  -->
    <div class="reg-pzq-abz table-container" >
        
        <table id="registration" style="width: 36%; text-align: center;">
            <thead>
                <tr>
                    <th rowspan=3 id="villageOrSchool">
                        <?php
                            if ($villageOrSchool == 'school') {
                                echo 'SCHOOL NAME ';
                            } elseif ($villageOrSchool == 'village') {
                                echo 'VILLAGE NAME ';
                            } else {
                                echo 'SCHOOL NAME / <br>VILLAGE NAME'; // Default if neither value is provided
                            }
                        ?>
                    </th>
                    <th colspan=5>REGISTRATION</th> 
                </tr>
                <tr>
                    <th colspan=2>5-14 YRS</th>
                    <th colspan=2>15+ YRS</th>
                    <th rowspan=2 style="width: 43.586px">TOTAL</th></tr>
                <tr>
                    <th style="width: 43.586px">MALE</th>
                    <th style="width: 43.586px">FEMALE</th>
                    <th style="width: 43.586px">MALE</th>
                    <th style="width: 43.586px">FEMALE</th>
                </tr>
            </thead>
            <tbody><!-- data inputs rows -->
                <tr>
                    <td ><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td ><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td ><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td ><input type="text" class="school-or-village-name"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>
                    <td><input type="text" class="reg_tot autofill_fields" readonly></td>
                </tr>
            </tbody>    
            <tfoot>
                <!-- totals row -->
                <tr style="border-bottom: 2px solid black; border-top: 2px solid black; margin: 10px 10px; "> <!--Lillian to space out the row so that it is more distinctive as a totals rows -->
                    <td ><b>TOTALS</b></td>
                    <td><input type="text" class="reg_5to14_male_total autofill_fields" readonly></td>
                    <td><input type="text" class="reg_5to14_female_total autofill_fields" readonly></td>
                    <td><input type="text" class="reg_15plus_male_total autofill_fields" readonly></td>
                    <td><input type="text" class="reg_15plus_female_total autofill_fields" readonly></td>
                    <td><input type="text" class="reg_tot_total autofill_fields" readonly></td>
                </tr>
                <tr class="drugs-title" ><!-- drugs title row -->
                    <th><b>DRUGS</b></th>
                    <th><b>RECIEVED</b></th>
                    <th><b>STOCK <br>AT HAND</b></th>
                    <th><b>TOTAL</b></th>
                    <th><b>USED</b></th>
                    <th><b>WASTED</b></th>
                </tr>
                <tr class="drugs-row-pzq"><!-- PZQ row -->
                    <td style="vertical-align: bottom; text-align: left; padding-left: 5px;"><b>PRAZIQUANTEL</b></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_received" class="drugs_pzq_received"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_stock" class="drugs_pzq_stock"></td>
                    <td><input class="drugs_pzq_total autofill_fields" type="text" id="drugs_pzq_total" readonly></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_used" class="drugs_pzq_used"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_wasted" class="drugs_pzq_wasted"></td>
                </tr> 
                <tr class="drugs-row-abz"> <!-- ABZ row -->
                    <td style="vertical-align: bottom; text-align: left; padding-left: 5px;"><b>ALBENDAZOLE</b></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_received" class="drugs_abz_received"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_stock" class="drugs_abz_stock"></td>
                    <td><input class="drugs_abz_total autofill_fields" type="text" id="drugs_abz_total" readonly></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_used" class="drugs_abz_used"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_wasted" class="drugs_abz_wasted"></td>
                </tr>
            </tfoot>    
        </table>
        <table id="treatment-PZQ" style="width: 32%; ">
            <thead>
                <tr><th colspan=5>TREATMENT - PRAZIQUANTEL</th> <th rowspan=3>%COVERAGE <br>(Praziquantel)</th> </tr>
                <tr><th colspan=2>5-14 YRS</th><th colspan=2>15+ YRS</th><th rowspan=2>TOTAL</th></tr>
                <tr><th>MALE</th><th>FEMALE</th><th>MALE</th><th>FEMALE</th></tr>
            </thead>
            <tbody><!-- data inputs rows -->
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>
                    <td><input type="text" class="pzq_tot autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover autofill_fields" readonly></td>
                </tr>
            </tbody>
            <tfoot>
                <!-- totals row -->
                <tr style="border-bottom: 2px solid black; border-top: 2px solid black; padding: 10px;">
                    <td><input type="text" class="pzq_5to14_male_total autofill_fields"></td>
                    <td><input type="text" class="pzq_5to14_female_total autofill_fields"></td>
                    <td><input type="text" class="pzq_15plus_male_total autofill_fields"></td>
                    <td><input type="text" class="pzq_15plus_female_total autofill_fields"></td>
                    <td><input type="text" class="pzq_tot_total autofill_fields" readonly></td>
                    <td><input type="text" class="pzq_cover_total autofill_fields" readonly></td>
                </tr>
                <!-- drugs title row -->
                <tr class="drugs-title" >
                    <th><b>USED & <br> WASTED</b></th>
                    <th><b>LEFT</b></th>
                    <th colspan=3 rowspan=3 style="background-color: var(--background-darker-grey);border:none; position:relative;">
                        <button onclick="addRow()" style=" background-color:#e600a0; border:none; color:white;position:absolute;top:0;width:80%;margin-top:1rem;height:2rem">ADD NEW ROW</button>
                    </th>
                    <th><b>TOTAL WITH <br> SIDE EFFECTS</b></th>
                </tr>
                <!-- PZQ row -->
                <tr class="drugs-row-pzq">
                    <td><input class="drugs_pzq_usedWasted autofill_fields" type="text" id="drugs_pzq_usedWasted" readonly></td>
                    <td><input class="drugs_pzq_left autofill_fields" type="text" id="drugs_pzq_left" readonly></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_sideEffects" class="drugs_pzq_sideEffects autofill_fields" readonly></td>
                </tr>
                <!-- ABZ row -->
                <tr class="drugs-row-abz">
                    <td><input class="drugs_abz_usedWasted autofill_fields" type="text" id="drugs_abz_usedWasted" readonly></td>
                    <td><input class="drugs_abz_left autofill_fields" type="text" id="drugs_abz_left" readonly></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_sideEffects" class="drugs_abz_sideEffects autofill_fields" readonly></td>
                </tr>    
            </tfoot>
        </table>
        <table id="treatment-ABZ" style="width: 32%; ">
            <thead>
                <tr><th colspan=5>TREATMENT - ALBENDAZOLE</th> <th rowspan=3>%COVERAGE <br>(Albendazole)</th> </tr>
                <tr><th colspan=2>5-14 YRS</th><th colspan=2>15+ YRS</th><th rowspan=2>TOTAL</th></tr>
                <tr><th>MALE</th><th>FEMALE</th><th>MALE</th><th>FEMALE</th></tr>
            </thead>
            <tbody><!-- data inputs rows  -->
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
                <tr>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>
                    <td><input type="text" class="abz_tot autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover autofill_fields" readonly></td>
                </tr>
            </tbody>
            <tfoot>
                <tr style="border-bottom: 2px solid black; border-top: 2px solid black; padding: 10px;"> <!-- totals row -->
                    <td><input type="text" class="abz_5to14_male_total autofill_fields" readonly></td>
                    <td><input type="text" class="abz_5to14_female_total autofill_fields" readonly></td>
                    <td><input type="text" class="abz_15plus_male_total autofill_fields" readonly></td>
                    <td><input type="text" class="abz_15plus_female_total autofill_fields" readonly></td>
                    <td><input type="text" class="abz_tot_total autofill_fields" readonly></td>
                    <td><input type="text" class="abz_cover_total autofill_fields" readonly></td>
                </tr>
                <tr class="drugs-title" ><!-- drugs  title rows -->
                    <th><b>VOMITING</b></th>
                    <th><b>FAINTING</b></th>
                    <th><b>REFERRALS</b></th>
                    <th><b>HOSPITALISED</b></th>
                    <th colspan=2 style="text-align: center;">OTHERS <br>(SPECIFY)</th>
                </tr>
                <tr class="drugs-row-pzq"><!-- PZQ row -->
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_vomiting" class="drugs_pzq_vomiting"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_fainting"class="drugs_pzq_fainting"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_referral" class="drugs_pzq_referral"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_hospitalised"class="drugs_pzq_hospitalised"></td>
                    <td style="width: 30%;"><input  maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_pzq_others_numb"class="drugs_pzq_others_numb"></td>
                    <td style="width: 70%;"><input  type="text" id="drugs_pzq_others_effect" class="drugs_pzq_others_effect"></td>
                </tr>
                <tr class="drugs-row-abz"> <!-- ABZ row -->
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_vomiting" class="drugs_abz_vomiting"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_fainting" class="drugs_abz_fainting"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_referral" class="drugs_abz_referral"></td>
                    <td><input maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_hospitalised" class="drugs_abz_hospitalised"></td>
                    <td style="width: 30%;"><input  maxlength=6 onkeypress="return /[0-9]/.test(event.key)" type="text" id="drugs_abz_others_numb" class="drugs_abz_others_numb"></td>
                    <td style="width: 70%;"><input  type="text" id="drugs_abz_others_effect" class="drugs_abz_others_effect"></td>
                </tr>
            </tfoot>
        </table>
    </div><!-- end registration, pzq, abz tables  -->
    <!-- notes table -->
    <div class="table-container">
        <table style="width:100%">
            <thead style="width:100%">
            <tr style="width:100%">
                <th style="width:100%;text-align:left;"> 
                    <div class="reg-pzq-abz">
                       <p >NOTES</p> 
                        <div style="margin-left:4rem;font-size:11px">
                            <p> For school treatment summary foms, fill 1 treatment summary row for each class in the school</p>
                            <p> For the HSA catchment area summary forms, fill 1 treatment summary row for each village in your catchment area</p>
                            <p> For the health facility summary forms, fill 1 treatment summary row for each catchment area under the health facility AND 1 treatment summary for each school under the health facility</p>
                            <p> For the TA summary forms, fill 1 treatment summary row for each health facility in the TA</p>
                            <p> For the District summary forms, fill 1 treatment summary row for each TA in the District</p>
                            <p> In schools, ensure treatment summary Form is done as a team by teachers and HSAs</p>
                            <p> Ensure you leave the yellow copy of the treatment summary form at each summary level</p>
                            <p> Ensure you submit 2 copies of the summary form to the next reporting level within five days of the MDA/Mop-Up conclusion</p>
                        </div>
                    </div>
                </th>
            </tr>
            </thead>
        </table>
    </div> <!-- end notes table -->

    <?php if ($role == 'district' || $role == 'admin') { ?>
        <div>
            <button type="button" class="bt-validate" id="validate-button">SUBMIT</button>
            <!-- <button type="button" class="bt-submit" id="submit-button" style="display:none" onclick="submitForm()"><u>SUBMIT</u></button> -->
        </div>
    <?php } ?>

  </div>  <!-- end secondary container -->

   <!-- Modal for Instruction Messagea
    <div id="instructions-modal" class="modal-selection" style="display:none;">
        <div class="modal-content" style="padding: 20px;">
            <span class="span-close-modal" id="span-close-modal">&times;</span>
            <h2 style="color:black;" id='alert-content'>Page Instructions:</h2>
            <ol>
                <li>When you first load the page, you will be able to select a district within your region, and a pre-populated list of health facilities will appear.</li>
                <li>Districts not targetted for treatment will not appear in the dropdown. If a protocol is not treating i.e. not targetted for either SCH or STH treatment, you will not be able to enter data for the protocol/</li>
                <li>All the data entry fields in <input type="text" class="autofill_fields" style="display: inline-block; text-align: center;" value="grey" readonly> are auto-calculated fields that update on any changes by the users for that row or table.</li>
                <li>As you proceed to do data entry per TA/Health Facility, please take careful note of the following:</li>
                    <ul class="validation-rules">
                        <li>As you fill in registration data, you must also fill in the name of the TA/Health Facility.</li>
                        <li>If you fill in treatment data for either of the protocols, the corresponding row <i>MUST</i> have registration data.</li>
                        <li>Treatment data totals must not exceed registration data totals (and coverage values above 100% will not be accepted), as everyone treated must also be registered.</li>
                        <li>Male and female registration totals must equal male and female treatment totals for each protocol.</li>
                        <li>The totals for drugs - either PZQ or ABZ - used and wasted cannot exceed the totals (recieved + stock at hand).</li>
                        <li>The totals for drugs - either PZQ or ABZ - with side effects cannot exceed the corresponding used and wasted figures.</li>
                    </ul>
                <li>In case of a validation error, you will be prompted on the entries that have failed validation. You will need to correct the errors in order to successfully complete data entry.</li>
                <li>You must complete all data entry and submit data successfull in order for your data to be saved. If you do not click submit data, all progress on data entry <b><i>will be lost</i></b> and you will need to start entering data again.</li>
                <li>You will not be able to edit your entry once you click submit. <b>Please ensure to review the data before you click submit!</b></li>
            </ol>
            <button class="bt-close-modal" id="bt-close-modal">I UNDERSTAND.</button>
        </div>
    </div> -->

   <!-- Modal for Validation Messages -->
    <div id="validation-modal" class="modal-selection" style="display:none;">
        <div class="modal-content" style="padding: 20px;">
            <span class="span-close-modal" id="span-close-modal">&times;</span>
            <h4 style="color:black;" id='alert-content'><u>Validation Errors:</u></h4>
            <p id="message">This is the content of the modal.</p>
            <button class="bt-close-modal" id="bt-close-modal">Close</button>
        </div>
    </div>
  
</div> <!-- end main container -->

<script>
    var districtURL = '<?php echo URL; ?>treatment_summary/populate_Districts';
    var facilitiesURL = '<?php echo URL; ?>treatment_summary/populate_Faciities';
    var submitURL = '<?php echo URL; ?>treatment_summary/submit';
    var submissionsURL = '<?php echo URL; ?>submissions_dtw/index';

    var region = '<?php echo $region ? htmlspecialchars($region) : ''; ?>';
    var district = '<?php echo $district ? htmlspecialchars($district) : ''; ?>';
    var hf = "<?php echo $hf ? htmlspecialchars($hf) : ''; ?>";
    var villageOrSchool = '<?php echo $villageOrSchool ? htmlspecialchars($villageOrSchool) : ''; ?>'
    var pzq_treat = '<?php echo  htmlspecialchars($pzq_treat) ?>'
    var abz_treat = '<?php  echo  htmlspecialchars($abz_treat)  ?>'

    // Declare and Initialize a isPastSubmission flag.
    var isPastSubmission = false;

</script>
<script src="<?php echo URL; ?>/js/utils.js"></script>
<script src="<?php echo URL; ?>/js/treatment_summary.js"></script>

