let global_form_id;
let isPastSubmission = false; // Checks if the form is a past submission form or not.

//------------SUCCESS AND ERROR ALERTS
  
        function showSuccessAlert(message, duration) {
            var alertDiv = document.createElement('div');
            alertDiv.className = 'alert';
            alertDiv.textContent = message;

            document.body.appendChild(alertDiv);

            alertDiv.style.display = 'block';
            setTimeout(function() {
                alertDiv.style.display = 'none';  // Hide the alert
                alertDiv.parentNode.removeChild(alertDiv); // Remove the alert from the DOM
            }, duration);
        }

        function showErrorAlert(message, duration) {
            var alertDiv = document.createElement('div');
            alertDiv.className = 'alert_error';
            alertDiv.textContent = message;

            document.body.appendChild(alertDiv);
            alertDiv.style.display = 'block';
            setTimeout(function() {
                alertDiv.style.display = 'none';  // Hide the alert
                alertDiv.parentNode.removeChild(alertDiv); // Remove the alert from the DOM
            }, duration);
        }

//------------MONTH YEAR AND DATE POPULATION

    function formatDate(date) {
        const year = date.getFullYear();
        const month = (date.getMonth() + 1).toString().padStart(2, '0');
        const day = date.getDate().toString().padStart(2, '0');
        return `${year}-${month}-${day}`;     
    }

    function populateMonths() {
        const months = [
            "January", "February", "March", "April", "May", "June", 
            "July", "August", "September", "October", "November", "December"
        ];

        const currentMonthIndex = new Date().getMonth();
        const titleMonthSelect = document.getElementById('reporting_month'); // Title section month dropdown
        const monthSelect_pastSubm = document.getElementById('monthSelectPastSub'); // Month dropdown for past submissions
        //const monthSelect = document.getElementById('modal_reporting_month'); // Modal month dropdown
        
        // Add a default "Select a Month" option for modal dropdown
        // const defaultOption = document.createElement('option');
        // defaultOption.value = "";
        // defaultOption.text = "-- MONTH --";
        // defaultOption.selected = true;
        // defaultOption.disabled = true;

        //monthSelect.appendChild(defaultOption);

        //Set dropdown selection for modal dropdown
        // months.forEach((month) => {
        //     const option = document.createElement('option');
        //     option.value = month; 
        //     option.text = month;
        //     monthSelect.appendChild(option); // Populate modal section month
        // });

        //Set dropdown selection for titles section dropdown
        months.forEach((month) => {
            const option = document.createElement('option');
            option.value = month; 
            option.text = month;
            titleMonthSelect.appendChild(option); // Populate title section month
        });

        //Set dropdown selection for past submissions month dropdown
        months.forEach((month, index) => {
            const option = document.createElement('option');
            option.value = month; 
            option.text = month;

            // Select the previous month as the default option
            if (index === (currentMonthIndex - 1 + 12) % 12) {
                option.selected = true;
            }

            monthSelect_pastSubm.appendChild(option);
        });
    }
  
    function populateYear(){
        const currentYear = new Date().getFullYear();
        // $('#modal_reporting_year').val(currentYear);
        // $('#reporting_year').val(currentYear); // Set current year in titles section

        const month = document.getElementById('monthSelectPastSub').value; // Retrieve past submissions month

        const months = [
            "January", "February", "March", "April", "May", "June", 
            "July", "August", "September", "October", "November", "December"
        ];
        const monthIndex = months.indexOf(month);
        const currentMonthIndex = new Date().getMonth();

        // If month index is greater than currentMonthIndex, its probably a month from the previous year, so set year to the previous year
        const year = monthIndex > currentMonthIndex ? currentYear - 1 : currentYear;
        $('#yearPastSub').val(year)
    }  
     
    //date population
    const today = new Date();
    const day = String(today.getDate()).padStart(2, '0'); 
    const month = String(today.getMonth() + 1).padStart(2, '0'); 
    const year = today.getFullYear();

    // Format the date as dd/mm/yyyy
    const formattedDate = `${day}/${month}/${year}`;

   
   // $('#reporting_date').val(formattedDate);

//------------POPULATE THE REGION, DISTRICT, HFS LIST 

    function populateRegions(preselectedRegion = null) {
        const regionDropdown = document.getElementById('region-dropdown');
        regionDropdown.innerHTML = '';

        const regions = ['CENTRAL', 'NORTHERN', 'SOUTHERN'];

        if (preselectedRegion) {
            const option = document.createElement("option");
            option.text = preselectedRegion;
            option.value = preselectedRegion;
            option.selected = true;
            regionDropdown.add(option);

            populateDistricts(); // load districts for selected region
        } else {
            const optionDef = document.createElement("option");
            optionDef.text = '--SELECT REGION--';
            optionDef.value = '';
            optionDef.selected = true;
            optionDef.disabled = true;
            regionDropdown.add(optionDef);

            regions.forEach(function (r) {
                const option = document.createElement("option");
                option.text = r;
                option.value = r;
                regionDropdown.add(option);
            });
        }
    }

    function populateDistricts() {
        //TODO: FIND OUT if districts/regions should be populated according to the person logged in (sessions)
        var regionDropdown = document.getElementById('region-dropdown');
        var districtDropdown = document.getElementById('district-dropdown');
        var selectedRegion = regionDropdown.value;
        
        districtDropdown.innerHTML = ''; // Clear existing options and add default
        //console.log(selectedRegion);
        
        //Reset the health facilities list
        setHFs([]); // This will trigger the "ALL FACILITIES SUBMITTED" message or clear the list

        $.ajax({
          url: districtURL,
          type: 'POST',
          data: { selectedRegion },
          dataType: 'json',
          success: function(data) {
            //console.log(data);
            const optionDef = document.createElement("option");
            optionDef.text = '--SELECT DISTRICT--';
            optionDef.value = '';
            optionDef.selected = true;
            optionDef.disabled = true;
            districtDropdown.add(optionDef);
            
            data.forEach(function(district) {
                const option = document.createElement("option");
                option.text = district.district;
                option.value = district.district;
                districtDropdown.add(option);
            });
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        });
    }

    // else if (changedElement === 'modal') {
            // // Get the selected month and year from the modal
            // selectedMonth = document.getElementById('modal_reporting_month').value;
            // selectedYear = document.getElementById('modal_reporting_year').value;

            // const currentYear = new Date().getFullYear();
            // const currentMonthIndex = new Date().getMonth();

            // // Validation: Ensure a month is selected
            // if (!selectedMonth) {
            //     showErrorAlert("Please select a valid month.", 3000);
            //     return; // Prevent further execution
            // }

            // // Ensure year is 4 digits and not greater than the current year
            // if (!/^\d{4}$/.test(selectedYear)) {
            //     showErrorAlert("Please enter a valid year", 3000);
            //     return; // Prevent further execution
            // } else if (parseInt(selectedYear, 10) > currentYear) {
            //     showErrorAlert("Please enter a year that is not beyond the current year.", 3000);
            //     return; // Prevent further execution
            // }

            // // Ensure month is not greater than the current month or the current month itself
            // const months = [
            //     "January", "February", "March", "April", "May", "June", 
            //     "July", "August", "September", "October", "November", "December"
            // ];

            // const selectedMonthIndex = months.indexOf(selectedMonth);

            // if (parseInt(selectedYear, 10) === currentYear && selectedMonthIndex >= currentMonthIndex) {
            //     showErrorAlert("Reporting is only allowed for past months, not the current or future months.", 3000);
            //     return; // Prevent further execution
            // }

            // // Update the titles section
            // document.getElementById('reporting_month').value = selectedMonth;
            // document.getElementById('reporting_year').value = selectedYear;

            // // Close the modal
            // document.getElementById('reporting-month-modal').style.display = 'none';
        // }


    function select_reporting_monthYear(changedElement) {
        //console.log("Select reporting day, month, year function");
        let selectedMonth, selectedYear;

        if (changedElement === 'titles') {
            // Get the selected month and year from the titles section
            selectedMonth = document.getElementById('reporting_month').value;
            selectedYear = document.getElementById('reporting_year').value;
        } 
        
        if (selectedMonth && selectedYear) {
            // Hide instructions
            $("#instructions").hide();
            
            // Remove disabled attribute and readonly class from inputs if both month and year are selected
            const formContainer = document.getElementById("form-container");
            const inputs = formContainer.querySelectorAll("input");

            inputs.forEach(input => {
                if (input.disabled) {
                    input.removeAttribute("disabled");
                    input.classList.remove("readonly");
                }
            });
            
            if (!isPastSubmission) {
                const healthFacilitySelection = document.getElementById("health_facility_name");
                healthFacilitySelection.removeAttribute("disabled");
                healthFacilitySelection.classList.remove("readonly");
            }

            // Capture district name based on user type
            let district_name = null;
            const isRegionToggleOn = document.getElementById('regionDataToggle')?.checked;

            if (isRegionToggleOn) {
                // For program/admin
                district_name = document.getElementById('district-dropdown')?.value;
                
                if (!district_name) {
                    showErrorAlert("Please select a district to continue.", 3000);
                    return;
                }
            } else {
                // For district-level users — read from readonly input populated via session
                district_name = document.getElementById('district_name')?.value;
            }

            //Validation if no district is selected when Regional Data Entry toggle is on. Force selection from user.
            if (isRegionToggleOn && !district_name) {
                showErrorAlert("Please select a district to continue.", 3000);
                return;
            }

            // Fetch and populate the unsubmitted HFs
            $.ajax({
                url: get_hfs_url,
                type: 'POST',
                data: {
                    month: selectedMonth,  
                    year: selectedYear,
                    district: district_name   
                },
                success: function(response) {
                    console.log('Unsubmitted health facilities:', response);
    
                    // Calling the function to populate the unsubmitted HFs dropdown
                    setHFs(response);
                },
                error: function(jqXHR, textStatus, errorThrown) {
                      showErrorAlert("Failed to save data", 3000);
                      console.error('AJAX Error:', textStatus, errorThrown);
                      console.log('Server Response:', jqXHR.responseText);
                }
            });
        }
    }

    //for dynamically changing the list of unsubmitted HFs when working on a submission
    function setHFs(hfacilities_unsubmitted){
        if (isPastSubmission) {
            return; // Prevent resetting the select options if it's a past submission
        } else {
            const hfSelect =  document.getElementById('health_facility_name');
    
            // Clear existing options first
            hfSelect.innerHTML = '';

            // Add the default option
            const defaultOption = document.createElement('option');
            if (hfacilities_unsubmitted.length === 0) {
                // If no unsubmitted facilities, add a default message
                defaultOption.value = '';
                defaultOption.text = "ALL FACILITIES SUBMITTED";
                defaultOption.selected = true;
                defaultOption.disabled = false; // Make message default selected
            } else {
                // Add a regular default option for selection
                defaultOption.value = '';
                defaultOption.text = "-- SELECT HEALTH FACILITY --";
                defaultOption.selected = true;
                defaultOption.disabled = true; // Prevent selection
            }

            hfSelect.appendChild(defaultOption);

            if (hfacilities_unsubmitted.length > 0) {
                // Populate with unsubmitted health facilities
                hfacilities_unsubmitted.forEach(hf => {
                    const option = document.createElement('option');
                    option.value = hf.hfacility_name;
                    option.text = hf.hfacility_name;
                    hfSelect.appendChild(option);
                });
            }
        }       
    }

    //for settling the full list of HFs for the past submissions
    function listHfs() {
        const pastSubm_select = document.getElementById('hfSelectPastSub');
        pastSubm_select.innerHTML = ""; // Clear existing options first in case button is clicked again
        console.log(hfacilities);

        // Add the default option
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.text = "--SELECT HEALTH FACILITY--";
        defaultOption.selected = true;
        defaultOption.disabled = true;
        pastSubm_select.appendChild(defaultOption);

        // Populate the dropdown with all facilities
        hfacilities.forEach((hf) => {
            const option = document.createElement('option');
            option.value = hf.hfacility_name;
            option.text = hf.hfacility_name;
            pastSubm_select.appendChild(option);
        });
    }

    function closeValidationModal(){
        $('#validation-modal').css('display', 'none');
    }

//------------AUTOCALCULATE FIELDS


    //Ensures no division by 0 to avoid NaN error
    function safePercentage(numerator, denominator) {
        if (!denominator || isNaN(denominator) || denominator == 0) {
            return '0%';
        }
        const percentage = (numerator / denominator) * 100;
        return percentage.toFixed(2) + '%';
    }


    function setSchoolPercentage(){        
        var sch_percentage =  ($('#schools_submitting_tot').val() / $('#schools_no_tot').val() ) * 100
        $('#schools_submitting_percentage').val(sch_percentage.toFixed(2) + '%') 
    }

    function setHSAPercentage(){        
        var hsa_percentage =  ($('#hsa_submitting_tot').val() / $('#hsa_tot').val() ) * 100
        $('#hsa_submitting_percentage').val(hsa_percentage.toFixed(2) + '%') 
    }

    function setSchCovPercentage() {
        const numerator = parseFloat($('#sch_girls_cov_tot').val()) || 0;
        const denominator = parseFloat($('#sch_girls_tot').val()) || 0;
        $('#sch_girls_cov_perc').val(safePercentage(numerator, denominator));
    }

    function setSchCompPercentage() {
        const numerator = parseFloat($('#sch_girls_comp_tot').val()) || 0;
        const denominator = parseFloat($('#sch_girls_tot').val()) || 0;
        $('#sch_girls_comp_perc').val(safePercentage(numerator, denominator));
    }

    function setCommCovPercentage() {
        const numerator = parseFloat($('#comm_girls_cov_tot').val()) || 0;
        const denominator = parseFloat($('#comm_girls_tot').val()) || 0;
        $('#comm_girls_cov_perc').val(safePercentage(numerator, denominator));
    }

    function setCommCompPercentage() {
        const numerator = parseFloat($('#comm_girls_comp_tot').val()) || 0;
        const denominator = parseFloat($('#comm_girls_tot').val()) || 0;
        $('#comm_girls_comp_perc').val(safePercentage(numerator, denominator));
    }

    function setSchEffectsPercentage() {
        const numerator = parseFloat($('#sch_side_effects_tot').val()) || 0;
        const denominator = parseFloat($('#sch_girls_tot').val()) || 0;
        $('#sch_side_effects_perc').val(safePercentage(numerator, denominator));
    }

    function setCommEffectsPercentage() {
        const numerator = parseFloat($('#comm_side_effects_tot').val()) || 0;
        const denominator = parseFloat($('#comm_girls_tot').val()) || 0;
        $('#comm_side_effects_perc').val(safePercentage(numerator, denominator));
    }

//------------VALIDATE THE FORM

        var validationMessages = [];
        var isValid = true;

        function validate() {

            isValid = true;
            validationMessages=[]
           /* TODO : Validations  
                . no empty input 
                . in table 1 total schools submitting <= total schools in catchment area?
                .
           */

            // Remove invalid-field class from all fields at the start of validation to cater for various validation attempts
            $('.invalid-field').removeClass('invalid-field');

          //Validation 1: Check for blanks
            let divElem = document.getElementById("form-container");
            let inputElements = divElem.querySelectorAll("input, select");

            inputElements.forEach((one)=>{

                // Skip fields with class 'optional-field'
                if (one.classList.contains('optional-field')) return;

                if (one.value ==''){
                    isValid = false;
                    if(!validationMessages.includes('Fields cannot be empty.')){
                        validationMessages.push('Fields cannot be empty.');
                    }
                    one.classList.add("invalid-field")
                    console.log(one)
                }
            })

          //Validation 2: total schools submitting <= total schools in catchment area
           
            let schTot = document.getElementById("schools_no_tot");
            let schSubmTot = document.getElementById("schools_submitting_tot");
            let hsaTot= document.getElementById("hsa_tot");
            let hsaSubmTot = document.getElementById("hsa_submitting_tot");

            if(Number(schTot.value)< Number(schSubmTot.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of schools submitting reports must be less than or equal to Total schools in the catchment area')){
                    validationMessages.push('Number of schools submitting reports must be less than or equal to Total schools in the catchment area');
                }
                schSubmTot.classList.add("invalid-field")
            }

            if(Number(hsaTot.value)< Number(hsaSubmTot.value) ){
                isValid = false;
                if(!validationMessages.includes("Number of HSAs submitting reports must be less than or equal to Total HSAs in the catchment area")){
                    validationMessages.push("Number of HSAs submitting reports must be less than or equal to Total HSAs in the catchment area");
                }
                hsaSubmTot.classList.add("invalid-field")
            }

          //Validation 3: a > b,c,d,f
            //TODO:Find Out: If comm_reg_tot and sch_reg_tot are 0, then the number of schools submitting the reports should be 0, or? Would need to add validation.
            //TODO:Find Out: If number of girls consuming 4-5 tablets a month can be more than those consuming 1+ tablet. Would need to add validation. 
            let schA = document.getElementById("sch_girls_tot");
            let commA = document.getElementById("comm_girls_tot");
            let schB= document.getElementById("sch_girls_reg_tot");
            let commB = document.getElementById("comm_girls_reg_tot");
            let schC= document.getElementById("sch_girls_cov_tot");
            let commC = document.getElementById("comm_girls_cov_tot");
            let schD= document.getElementById("sch_girls_comp_tot");
            let commD = document.getElementById("comm_girls_comp_tot");
            let schF= document.getElementById("sch_side_effects_tot");
            let commF = document.getElementById("comm_side_effects_tot");

            if(Number(schA.value)< Number(schB.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls registered (b) must be less than or equal to number of girls enrolled (a).' )){
                    validationMessages.push('Number of girls registered (b) must be less than or equal to number of girls enrolled (a).');
                }
                schB.classList.add("invalid-field")
            }

            if(Number(schA.value)< Number(schC.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls consuming 1+ IFA tablet in the month (c) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls consuming 1+ IFA tablet in the month (c) must be less than or equal to number of girls enrolled (a).');
                }
                schC.classList.add("invalid-field")
            }

            if(Number(schA.value)< Number(schD.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls consuming 4-5 IFA tablets in the month (d) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls consuming 4-5 IFA tablets in the month (d) must be less than or equal to number of girls enrolled (a).');
                }
                schD.classList.add("invalid-field")
            }

            if(Number(schA.value)< Number(schF.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls who experienced adverse effects following IFA consumption (f) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls who experienced adverse effects following IFA consumption (f) must be less than or equal to number of girls enrolled (a).');
                }
                schF.classList.add("invalid-field")
            }

            if(Number(commA.value)< Number(commB.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls registered (b) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls registered (b) must be less than or equal to number of girls enrolled (a).');
                }
                commB.classList.add("invalid-field")
            }

            if(Number(commA.value)< Number(commC.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls consuming 1+ IFA tablet in the month (c) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls consuming 1+ IFA tablet in the month (c) must be less than or equal to number of girls enrolled (a).');
                }
                commC.classList.add("invalid-field")
            }

            if(Number(commA.value)< Number(commD.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls consuming 4-5 IFA tablets in the month (d) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls consuming 4-5 IFA tablets in the month (d) must be less than or equal to number of girls enrolled (a).');
                }
                commD.classList.add("invalid-field")
            }

            if(Number(commA.value)< Number(commF.value) ){
                isValid = false;
                if(!validationMessages.includes('Number of girls who experienced adverse effects following IFA consumption (f) must be less than or equal to number of girls enrolled (a).')){
                    validationMessages.push('Number of girls who experienced adverse effects following IFA consumption (f) must be less than or equal to number of girls enrolled (a).');
                }
                commF.classList.add("invalid-field")
            }

            // Validation 4: Year should be 4 digits and not greater than current year
            const currentYear = new Date().getFullYear();
            const formYearInput = parseInt($('#reporting_year').val());

            // if (!/^\d{4}$/.test(formYearInput)) {
            //     isValid = false;
            //     if (!validationMessages.includes('Year should contain 4 digits.')) {
            //         validationMessages.push('Year should contain 4 digits.');
            //     }
            //     $('#reporting_year').addClass('invalid-field');
            // }

            // if (parseInt(formYearInput, 10) > currentYear) {
            //     isValid = false;
            //     if (!validationMessages.includes('Year cannot be greater than the current year.')) {
            //         validationMessages.push('Year cannot be greater than the current year.');
            //     }
            //     $('#reporting_year').addClass('invalid-field');
            // }

            // Validation 5: User can only report backwards. Reporting month can only be a month before the current month not after and not the current month itself.
            const months = [
                "January", "February", "March", "April", "May", "June", 
                "July", "August", "September", "October", "November", "December"
            ];

            const reportingMonthIndex = months.indexOf($('#reporting_month').val());
            const currentMonthIndex = new Date().getMonth();

            if (formYearInput === currentYear && reportingMonthIndex >= currentMonthIndex) {
                isValid = false;
                if (!validationMessages.includes('Reporting is only allowed for past months, not the current or future months.')) {
                    validationMessages.push('Reporting is only allowed for past months, not the current or future months.');
                }
                $('#reporting_month').addClass('invalid-field');
            }

          
            return isValid;        
        }

//------------SUBMIT THE FORM

    function submit(){

        if (validate()){

            let region = null;
           
            let data={
                reporting_month:$('#reporting_month').val(),
                reporting_year:$('#reporting_year').val(),
                health_facility_name: $('#health_facility_name').val(),
                district_name: $('#district_name').val(),
                health_facility_incharge: $('#health_facility_incharge').val() || null,
                schools_no_tot: $('#schools_no_tot').val(),
                schools_submitting_tot: $('#schools_submitting_tot').val(),
                schools_submitting_percentage: $('#schools_submitting_percentage').val(),
                hsa_tot: $('#hsa_tot').val(),
                hsa_submitting_tot: $('#hsa_submitting_tot').val(),
                hsa_submitting_percentage: $('#hsa_submitting_percentage').val(),
                sch_girls_tot: $('#sch_girls_tot').val(),
                comm_girls_tot: $('#comm_girls_tot').val(),
                sch_girls_reg_tot: $('#sch_girls_reg_tot').val(),
                comm_girls_reg_tot: $('#comm_girls_reg_tot').val(),
                sch_girls_cov_tot: $('#sch_girls_cov_tot').val(),
                comm_girls_cov_tot: $('#comm_girls_cov_tot').val(),
                sch_girls_comp_tot: $('#sch_girls_comp_tot').val(),
                comm_girls_comp_tot: $('#comm_girls_comp_tot').val(),
                sch_girls_cov_perc: $('#sch_girls_cov_perc').val(),
                comm_girls_cov_perc: $('#comm_girls_cov_perc').val(),
                sch_girls_comp_perc: $('#sch_girls_comp_perc').val(),
                comm_girls_comp_perc: $('#comm_girls_comp_perc').val(),
                sch_side_effects_tot: $('#sch_side_effects_tot').val(),
                comm_side_effects_tot: $('#comm_side_effects_tot').val(),
                sch_side_effects_perc: $('#sch_side_effects_perc').val(),
                comm_side_effects_perc: $('#comm_side_effects_perc').val(),
                health_facility_incharge_name: $('#health_facility_incharge_name').val() || null,
                reporting_date: $('#reporting_date').val() ? formatDate(new Date($('#reporting_date').val())) : null,
                sch_edu_sessions_planned: $('#sch_edu_sessions_planned').val(),
                sch_edu_sessions_conducted: $('#sch_edu_sessions_conducted').val(),
                comm_edu_sessions_planned: $('#comm_edu_sessions_planned').val(),
                comm_edu_sessions_conducted: $('#comm_edu_sessions_conducted').val(),
            }

            if ($('#regionDataToggle').is(':checked')) {
                region = $('#region-dropdown').val(); // include region name as part of post data in
                data.district_name = $('#district-dropdown').val(); // override district too
            }

            console.log(data);
            
            $.ajax({
                url: submitURL,
                type: 'POST',
                data: { data, region_name: region },
                dataType: 'json',
                success: function(res) {
                    console.log(res);
                    if(res.success){
                        console.log(res.message);
                        
                        showSuccessAlert(res.message, 3000);
                        setTimeout(function() {
                            location.reload();
                        }, 3000);    

                    } else {
                         showErrorAlert(res.message, 3000);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                  showErrorAlert("Failed to save data", 3000);
                  console.error('AJAX Error:', textStatus, errorThrown);
                  console.log('Server Response:', jqXHR.responseText);
                }
            });

        } else {
            
            var $modal = $('#validation-modal');
            var $closemodal = $('#span-close-modal');
            var $alertContent = $('#alert-content');
            var $messageContent = $('#message');
    
            if (!isValid) {
                $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
                $alertContent.text('Validation Errors:');
                $modal.show(); // Show the modal
            }
        }
    }

//------------PAST FORMS

    function openPastForms(){
        $('#hf_submit').css('display', 'none');
        $('#instructions').css('display', 'none');

        let data= { month:$('#monthSelectPastSub').val() , year:$('#yearPastSub').val(), hf:$('#hfSelectPastSub').val()}
        //console.log(data);
        const hf_select =  document.getElementById('health_facility_name'); //populating the hf select with all hfs to replace the call that only populates it with unsubmitted ones, otherwise the hfname will not be displayed in the form.
        hfacilities.forEach((hf, index) => {
            const option = document.createElement('option');
            option.value = hf.hfacility_name; 
            option.text = hf.hfacility_name;
            hf_select.appendChild(option);
    
        });

        $.ajax({
            url: getReportURL,
            type: 'POST',
            data: { month:$('#monthSelectPastSub').val() , year:$('#yearPastSub').val(),hf:$('#hfSelectPastSub').val()},
            dataType: 'json',
            success: function(res) {
                //console.log(res[0].id);
             
                if(res && res.length > 0){
                    global_form_id = res[0].id
                   // Set the input values from the reportData object and make them readonly
                   $('#form-container').css('display', 'block');
                   $('#edit-past-sub').css('display', 'block');
                   const data = res[0]; 
                   for (let key in data) {
                    let element = $(`#${key}`);
                        
                        // Check if the element with the corresponding ID exists
                        if (element.length > 0) {
                            if (element.is('select')) {
                                // For select elements, set the selected option
                                element.val(data[key]).change(); // Set value and trigger change event
                                element.prop('disabled', true);
                            } else {
                                // For other inputs, set the value
                                element.val(data[key]);
                            }
                            
                            // Make the element readonly if it's an input
                            if (!element.is('select')) {
                                element.prop('readonly', true); // Make the input readonly
                            }
                        
                            element.addClass('readonly'); // Add readonly class for styling
                        } else {
                            console.log(`No element found for key: ${key}, skipping...`); // Skip missing elements
                        }
                    }
                   
                } else {
                    $('#form-container').css('display', 'none');
                    showErrorAlert('No submissions found for the selected period ', 3000);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
             // showErrorAlert("Failed to save data", 3000);
              console.error('AJAX Error:', textStatus, errorThrown);
              console.log('Server Response:', jqXHR.responseText);
            }
          });    
    }

//------------EDIT FORMS
 
    function openInputsForEditing(){
        const inputs = document.querySelectorAll('input');
        let excludeIds = ["health_facility_name","district_name","reporting_year","sch_girls_cov_perc","comm_girls_cov_perc","sch_girls_comp_perc","comm_girls_comp_perc","sch_side_effects_perc","comm_side_effects_perc"]
        inputs.forEach(input => {
            // If the input's id is not in the excluded ids
            if (!excludeIds.includes(input.id)) {
                input.removeAttribute('readonly');
                input.classList.remove("readonly");
            }
        });
        $('#hf_edit_submit').css('display', 'block');
    }    

    function submitEditedForm(){
        if ( validate()){
        //console.log($('#reporting_date').val());

        let data={
            id:global_form_id,
            reporting_month:$('#reporting_month').val(),
            reporting_year:$('#reporting_year').val(),
            health_facility_name: $('#health_facility_name').val(),
            district_name: $('#district_name').val(),
            health_facility_incharge: $('#health_facility_incharge').val(),
            schools_no_tot: $('#schools_no_tot').val(),
            schools_submitting_tot: $('#schools_submitting_tot').val(),
            schools_submitting_percentage: $('#schools_submitting_percentage').val(),
            hsa_tot: $('#hsa_tot').val(),
            hsa_submitting_tot: $('#hsa_submitting_tot').val(),
            hsa_submitting_percentage: $('#hsa_submitting_percentage').val(),
            sch_girls_tot: $('#sch_girls_tot').val(),
            comm_girls_tot: $('#comm_girls_tot').val(),
            sch_girls_reg_tot: $('#sch_girls_reg_tot').val(),
            comm_girls_reg_tot: $('#comm_girls_reg_tot').val(),
            sch_girls_cov_tot: $('#sch_girls_cov_tot').val(),
            comm_girls_cov_tot: $('#comm_girls_cov_tot').val(),
            sch_girls_comp_tot: $('#sch_girls_comp_tot').val(),
            comm_girls_comp_tot: $('#comm_girls_comp_tot').val(),
            sch_girls_cov_perc: $('#sch_girls_cov_perc').val(),
            comm_girls_cov_perc: $('#comm_girls_cov_perc').val(),
            sch_girls_comp_perc: $('#sch_girls_comp_perc').val(),
            comm_girls_comp_perc: $('#comm_girls_comp_perc').val(),
            sch_side_effects_tot: $('#sch_side_effects_tot').val(),
            comm_side_effects_tot: $('#comm_side_effects_tot').val(),
            sch_side_effects_perc: $('#sch_side_effects_perc').val(),
            comm_side_effects_perc: $('#comm_side_effects_perc').val(),
            health_facility_incharge_name: $('#health_facility_incharge_name').val(),
            reporting_date: formatDate(new Date($('#reporting_date').val())),
            sch_edu_sessions_planned: $('#sch_edu_sessions_planned').val(),
            sch_edu_sessions_conducted: $('#sch_edu_sessions_conducted').val(),
            comm_edu_sessions_planned: $('#comm_edu_sessions_planned').val(),
            comm_edu_sessions_conducted: $('#comm_edu_sessions_conducted').val(),
        }

        console.log(data);
        
        $.ajax({
            url: editURL,
            type: 'POST',
            data: { data },
            dataType: 'json',
            success: function(res) {
                console.log(res);
                if(res.success){
                    console.log(res.message);
                    
                    showSuccessAlert(res.message, 3000);
                   setTimeout(function() {
                        location.reload();
                   }, 3000);                   
                }else {
                     showErrorAlert(res.message, 3000);
                 }
            },
            error: function(jqXHR, textStatus, errorThrown) {
              showErrorAlert("Failed to save data", 3000);
              console.error('AJAX Error:', textStatus, errorThrown);
              console.log('Server Response:', jqXHR.responseText);
            }
          });  
        }   else{
            var $modal = $('#validation-modal');
            var $closemodal = $('#span-close-modal');
            var $alertContent = $('#alert-content');
            var $messageContent = $('#message');
    
            if (!isValid) {
                $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
                $alertContent.text('Validation Errors:');
                $modal.show(); // Show the modal
            }
        }
    }

//------------DOCUMENT.READY FUNCTION

    $(document).ready(function() {

        populateMonths(); // Populate month dropdowns
        populateYear();   // Set year in both modal and titles section

       // Close modals when clicking on the close button or X span
        $('#span-close-modal, #bt-close-modal').on('click', function() {
            $('#validation-modal').hide(); // Hide the validation modal
        });

        // Check if regionDataToggle exists before adding event listener (only for program/admin)
        const regionToggle = document.getElementById("regionDataToggle");

        if (regionToggle) {
            regionToggle.addEventListener("change", function () {
                const regionSection = document.getElementById("region-district-selector");
                const divider = document.getElementById("toggle-divider");

                if (this.checked) {
                    regionSection.style.display = "flex";
                    divider.style.display = "block";
                    populateRegions();
                } else {
                    regionSection.style.display = "none";
                    divider.style.display = "none";


                    // Reset region, district dropdowns and any dependent fields
                    $('#region-dropdown').val('');
                    $('#district-dropdown').empty().append('<option disabled selected>-- SELECT DISTRICT --</option>');

                    // Clear and disable health facility dropdown
                    //$('#health_facility_name').val('').prop('disabled', true).addClass('readonly');

                    // Clear district name field
                    $('#district_name').val('');

                    // Optional: Reset the rest of the form if needed
                 
                    const formContainer = document.getElementById("form-container");
                    if (formContainer) {
                        const inputs = formContainer.querySelectorAll("input, select, textarea");
                        inputs.forEach(input => {
                            input.value = "";
                        });
                    }

                }
            });

            // Attach district change handler only when region toggle is present
            $('#region-dropdown').on('change', populateDistricts);

            $('#district-dropdown').on('change', function () {
                select_reporting_monthYear('titles');

                if ($('#regionDataToggle').is(':checked')) {
                    const selectedDistrict = $(this).val();
                    $('#district_name').val(selectedDistrict);
                }
            });
        }

        //console.log(hfacilities);
        // $('#hf_submit').css('display', 'block');
        //    setHFs();
      
        // Percentage calculations   
        $('#schools_no_tot').on('input', function() {
            setSchoolPercentage();
        });

        $('#hsa_tot').on('input', function() {
            setHSAPercentage();
        });

        $('#schools_submitting_tot').on('input', function() {
            setSchoolPercentage();
        });

        $('#hsa_submitting_tot').on('input', function() {
            setHSAPercentage();
        });

        $('#sch_girls_tot').on('input', function() {
            setSchCovPercentage();
            setSchCompPercentage();
            setSchEffectsPercentage();
        });

        $('#comm_girls_tot').on('input', function() {
            setCommCovPercentage();
            setCommCompPercentage();
            setCommEffectsPercentage();
        });

        $('#sch_girls_cov_tot').on('input', function() {
            setSchCovPercentage();
        });

        $('#sch_girls_comp_tot').on('input', function() {
            setSchCompPercentage();
        });

        $('#comm_girls_cov_tot').on('input', function() {
            setCommCovPercentage();
        });

        $('#comm_girls_comp_tot').on('input', function() {
            setCommCompPercentage();
        });

        $('#sch_side_effects_tot').on('input', function() {
            setSchEffectsPercentage();
        });

        $('#comm_side_effects_tot').on('input', function() {
            setCommEffectsPercentage();
        });

      //calling the submit function on submit
        $('#hf_submit').on('click', function() {
            submit();
        });

      //opening past submissions
        $('#past-submissions').on('click', function() {
            $('#form-container').css('display', 'none');
            $('.timeframe').css('display', 'block');
        });

        $('#subm-timeframe').on('click', function() {
            openPastForms();
        });
        $('#cancel-view-sub').on('click', function() {
            location.reload();
        });
        $('#edit-past-sub').on('click', function() {
            openInputsForEditing()
        });

        $('#subm-timeframe').on('click', function() {
            isPastSubmission = true; // Set flag to true to indicate that the form is a past submission
            openPastForms();
        });
        
    })