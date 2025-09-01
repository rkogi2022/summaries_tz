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

    function refresh(){
        location.reload();
    }
      
    function populateMonths() {
        const months = [
            "January", "February", "March", "April", "May", "June", 
            "July", "August", "September", "October", "November", "December"
        ];

        const currentMonthIndex = new Date().getMonth();
        const titleMonthSelect = document.getElementById('dist_reporting_month'); // Titles section month dropdown
        const monthSelect_pastSubm = document.getElementById('monthSelectPastSub'); // Month dropdown for past submissions
        // const monthSelect = document.getElementById('modal_reporting_month'); // Modal month dropdown
        
        // // Add a default "Select a Month" option for modal dropdown
        // const defaultOption = document.createElement('option');
        // defaultOption.value = "";
        // defaultOption.text = "-- MONTH --";
        // defaultOption.selected = true;
        // defaultOption.disabled = true;

        // monthSelect.appendChild(defaultOption);

        // //Set dropdown selection for modal dropdown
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
        // $('#modal_reporting_year').val(currentYear)
        // $('#dist_reporting_year').val(currentYear); // Set current year in titles section
        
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

//------------POPULATE THE HFS LIST 

    function select_reporting_monthYear(changedElement) {
        let selectedMonth, selectedYear;

        if (changedElement === 'titles') {
            // Get the selected month and year from the titles section
            selectedMonth = document.getElementById('dist_reporting_month').value;
            selectedYear = document.getElementById('dist_reporting_year').value;         
        }
        // else if (changedElement === 'modal') {
        //     // Get the selected month and year from the modal
        //     selectedMonth = document.getElementById('modal_reporting_month').value;
        //     selectedYear = document.getElementById('modal_reporting_year').value;

        //     const currentYear = new Date().getFullYear();
        //     const currentMonthIndex = new Date().getMonth();

        //     // Validation: Ensure a month is selected
        //     if (!selectedMonth) {
        //         showErrorAlert("Please select a valid month.", 3000);
        //         return; // Prevent further execution
        //     }

        //     // Ensure year is 4 digits and not greater than the current year
        //     if (!/^\d{4}$/.test(selectedYear)) {
        //         showErrorAlert("Please enter a valid year", 3000);
        //         return; // Prevent further execution
        //     } else if (parseInt(selectedYear, 10) > currentYear) {
        //         showErrorAlert("Please enter a year that is not beyond the current year.", 3000);
        //         return; // Prevent further execution
        //     }

        //     // Ensure month is not greater than the current month or the current month itself
        //     const months = [
        //         "January", "February", "March", "April", "May", "June", 
        //         "July", "August", "September", "October", "November", "December"
        //     ];

        //     const selectedMonthIndex = months.indexOf(selectedMonth);

        //     if (parseInt(selectedYear, 10) === currentYear && selectedMonthIndex >= currentMonthIndex) {
        //         showErrorAlert("Reporting is only allowed for past months, not the current or future months.", 3000);
        //         return; // Prevent further execution
        //     }

        //     // Update the titles section
        //     document.getElementById('dist_reporting_month').value = selectedMonth;
        //     document.getElementById('dist_reporting_year').value = selectedYear;

        //     // Close the modal
        //     document.getElementById('reporting-month-modal').style.display = 'none';
        // }

        if (selectedMonth && selectedYear) {
            // Hide instructions
            $("#instructions").hide();

            // Remove disabled attribute from empty inputs if month and year are selected
            const formContainer = document.getElementById("form-container");
            const inputs = formContainer.querySelectorAll("input");
            const excludedIds = ["dist_sch_side_eff_perc", "dist_comm_side_eff_perc"]; // Inputs to be excluded

            inputs.forEach((input) => {
                if (!excludedIds.includes(input.id)  && input.value.trim() === "") {
                    input.removeAttribute("disabled");
                }
            });

            // 1. List the unsubmitted HFs 
            $.ajax({
                url: get_hfs_url,
                type: 'POST',
                data: {
                    month: selectedMonth,  
                    year: selectedYear    
                },
                success: function(response) {
                   // console.log('Unsubmitted health facilities:', response);
    
                    // Check if the response contains unsubmitted health facilities
                    if (response.length > 0) {
                        // Call the function to show the alert and populate the HF list
                        checkUnsubmittedHFs(response);
                    } else {
                        // Call the function to hide the alert
                        checkUnsubmittedHFs([]);
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    showErrorAlert("Failed to save data", 3000);
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.log('Server Response:', jqXHR.responseText);
                }
            });
    
            // 2. Get and populate the aggregated HF data (pre-fill)
            $.ajax({
                url: district_data_url,
                type: 'POST',
                data: {
                    month: selectedMonth,  
                    year: selectedYear    
                },
                success: function(response) {
                    console.log('Submitted District Data:', response);
    
                    //when there is district data, it is pre-filling the data in the respective fields
                     // Check if the response contains any data
                    if (response.length > 0) {
                        
                        const districtData = response[0]; // Use the first object in the array                    
    
                        // Update form details section
                        $('#dist_schools_tot').val(districtData.d_schools_tot || '').prop('disabled', !!districtData.d_schools_tot);
                        $('#hf_submitted_no').val(districtData.hf_submitted_no || '').prop('disabled', !!districtData.hf_submitted_no);
                       
                        // update ifa-consumption section
                        $('#sch_girls_tot').val(districtData.d_sch_girls_tot || '').prop('disabled', !!districtData.d_sch_girls_tot);
                        $('#comm_girls_tot').val(districtData.d_comm_girls_tot || '').prop('disabled', !!districtData.d_comm_girls_tot);
    
                        $('#sch_girls_reg_tot').val(districtData.d_sch_girls_reg_tot || '').prop('disabled', !!districtData.d_sch_girls_reg_tot);
                        $('#comm_girls_reg_tot').val(districtData.d_comm_girls_reg_tot || '').prop('disabled', !!districtData.d_comm_girls_reg_tot);
    
                        $('#sch_girls_cov_tot').val(districtData.d_sch_girls_cov_tot || '').prop('disabled', !!districtData.d_sch_girls_cov_tot);
                        $('#comm_girls_cov_tot').val(districtData.d_comm_girls_cov_tot || '').prop('disabled', !!districtData.d_comm_girls_cov_tot);
    
                        $('#sch_girls_comp_tot').val(districtData.d_sch_girls_comp_tot || '').prop('disabled', !!districtData.d_sch_girls_comp_tot);
                        $('#comm_girls_comp_tot').val(districtData.d_comm_girls_comp_tot || '').prop('disabled', !!districtData.d_comm_girls_comp_tot);
    
                        // Update education section
                        $('#dist_sch_edu_sessions_planned').val(districtData.d_sch_edu_sessions_planned || '').prop('disabled', !!districtData.d_sch_edu_sessions_planned);
                        $('#dist_comm_edu_sessions_planned').val(districtData.d_comm_edu_sessions_planned || '').prop('disabled', !!districtData.d_comm_edu_sessions_planned);
                        $('#dist_sch_edu_sessions_conducted').val(districtData.d_sch_edu_sessions_conducted || '').prop('disabled', !!districtData.d_sch_edu_sessions_conducted);
                        $('#dist_comm_edu_sessions_conducted').val(districtData.d_comm_edu_sessions_conducted || '').prop('disabled', !!districtData.d_comm_edu_sessions_conducted);
    
                        // Update Adverse Effects Section
                        $('#sch_side_eff_tot').val(districtData.d_sch_side_effects_tot || '').prop('disabled', !!districtData.d_sch_side_effects_tot);
                        $('#comm_side_eff_tot').val(districtData.d_comm_side_effects_tot || '').prop('disabled', !!districtData.d_comm_side_effects_tot);
    
                        setSchCovPercentage();
                        setSchCompPercentage();
                        setCommCovPercentage();
                        setCommCompPercentage();
                        setSchEffectsPercentage();
                        setCommEffectsPercentage();
    
                    } else {
                        console.error('No data found for the selected month and year.');
                        $('#submit-button-id').prop('disabled', true);
                    }
    
                },
                error: function(jqXHR, textStatus, errorThrown) {
                      showErrorAlert("Failed to save data", 3000);
                      console.error('AJAX Error:', textStatus, errorThrown);
                      console.log('Server Response:', jqXHR.responseText);
                }
            });
        }
    }

    function checkUnsubmittedHFs(unsubmittedHFs) {
        const alertTitle = document.getElementById('alert-title');
        const unsubmittedContainer = document.getElementById('unsubmitted-hfs-container');
        const unsubmittedList = document.getElementById('unsubmitted-hfs-list');

        if (unsubmittedHFs.length > 0) {
           // Show the alert title and container
           alertTitle.style.display = 'inline'; // Title inline with the button
           unsubmittedContainer.style.display = 'block';

           // Populate the list of unsubmitted health facilities as a numbered list
           unsubmittedList.innerHTML = ''; // Clear existing content
           const ol = document.createElement('ol'); // Create an ordered list
           unsubmittedHFs.forEach((hf) => {
               const listItem = document.createElement('li');
               listItem.textContent = hf.hfacility_name;; 
               ol.appendChild(listItem);
           });

           unsubmittedList.appendChild(ol); // Add the ordered list to the container
        } else {
            // Hide the alert title and container if no unsubmitted HFs
            alertTitle.style.display = 'none';
            unsubmittedContainer.style.display = 'none';
        }
    }

    function closeValidationModal(){
        $('#validation-modal').css('display', 'none');
    }

//------------AUTOCALCULATE FIELDS

    //formats phone number
    var phoneInputs = document.querySelectorAll('.phoneInput');

    // Loop through each phone input and attach the input event listener
    phoneInputs.forEach(function(input) {
        input.addEventListener('input', function(event) {
            /// let value = event.target.value;

            let value = input.value.replace(/\D/g, ''); // Remove non-digit characters

            // Format the value according to the desired pattern
            let formattedValue = '';

            if (value.length > 0) {
              formattedValue += value.substring(0, Math.min(4, value.length));
            }
            if (value.length > 4) {
              formattedValue += '-' + value.substring(4, Math.min(7, value.length));
            }
            if (value.length > 7) {
              formattedValue += '-' + value.substring(7, Math.min(10, value.length));
            }

            // Update the input value with the formatted value
            input.value = formattedValue;

            // Check if the formatted value matches the pattern 01 or 07 followed by 8 digits
            const phoneRegex = /^(08|09)\d{2}-\d{3}-\d{3}$/;
            if (!phoneRegex.test(formattedValue)) {
              input.setCustomValidity('Invalid phone number format. Number must start with 08 or 09 and have 10 digits.');
            } else {
              input.setCustomValidity('');
            }
      });
    });

    function setSchCovPercentage(){      
        var sch_cov_percentage =  ($('#sch_girls_cov_tot').val() / $('#sch_girls_tot').val() ) * 100
        if(sch_cov_percentage>-1){
            $('#dist_sch_cov_perc').val(sch_cov_percentage.toFixed(2) + '%')       
        }
    }

    function setSchCompPercentage(){        
        var sch_comp_percentage =  ($('#sch_girls_comp_tot').val() / $('#sch_girls_tot').val() ) * 100
        if(sch_comp_percentage>-1){
            $('#dist_sch_comp_perc').val(sch_comp_percentage.toFixed(2) + '%') 
        }
    }

    function setCommCovPercentage(){        
        var comm_cov_percentage =  ($('#comm_girls_cov_tot').val() / $('#comm_girls_tot').val() ) * 100
        if(comm_cov_percentage>-1){
            $('#dist_comm_cov_perc').val(comm_cov_percentage.toFixed(2) + '%') 
        }
    }

    function setCommCompPercentage(){            
        var comm_comp_percentage =  ($('#comm_girls_comp_tot').val() / $('#comm_girls_tot').val() ) * 100
        if(comm_comp_percentage>-1){        
            $('#dist_comm_comp_perc').val(comm_comp_percentage.toFixed(2) + '%') 
        }
    }

    function setSchEffectsPercentage(){        
        var sch_effects_percentage =  ($('#sch_side_eff_tot').val() / $('#sch_girls_tot').val() ) * 100
        if(sch_effects_percentage>-1){
            $('#dist_sch_side_eff_perc').val(sch_effects_percentage.toFixed(2) + '%') 
        }
    }

    function setCommEffectsPercentage(){        
        var comm_effects_percentage =  ($('#comm_side_eff_tot').val() / $('#comm_girls_tot').val() ) * 100
        if(comm_effects_percentage>-1){
            $('#dist_comm_side_eff_perc').val(comm_effects_percentage.toFixed(2) + '%') 
        }
    }

//------------VALIDATE THE FORM
        
    var validationMessages = [];
    var isValid = true;

    function validate(){

        isValid = true;
        validationMessages=[]

        // Remove invalid-field class from all fields at the start of validation to cater for various validation attempts
        $('.invalid-field').removeClass('invalid-field');

        //Validation 1: Check for blanks
        let divElem = document.getElementById("form-container");
        let inputElements = divElem.querySelectorAll("input, select");
        inputElements.forEach((one)=>{
            if (one.value ==''){
                isValid = false;
                if(!validationMessages.includes('Fields cannot be empty. Please insert data')){
                    validationMessages.push('Fields cannot be empty. Please insert data');
                }
                one.classList.add("invalid-field")
            }
        });

        // Validation 2: Year should be 4 digits and not greater than current year
        const currentYear = new Date().getFullYear();
        const formYearInput = parseInt($('#dist_reporting_year').val());

        // if (!/^\d{4}$/.test(formYearInput)) {
        //     isValid = false;
        //     if (!validationMessages.includes('Year should contain 4 digits.')) {
        //         validationMessages.push('Year should contain 4 digits.');
        //     }
        //     $('#dist_reporting_year').addClass('invalid-field');
        // }

        // if (parseInt(formYearInput, 10) > currentYear) {
        //     isValid = false;
        //     if (!validationMessages.includes('Year cannot be greater than the current year.')) {
        //         validationMessages.push('Year cannot be greater than the current year.');
        //     }
        //     $('#dist_reporting_year').addClass('invalid-field');
        // }

        // Validation 3: User can only report backwards. Reporting month can only be a month before the current month not after and not the current month itself.
        const months = [
            "January", "February", "March", "April", "May", "June", 
            "July", "August", "September", "October", "November", "December"
        ];

        const reportingMonthIndex = months.indexOf($('#dist_reporting_month').val());
        const currentMonthIndex = new Date().getMonth();

        if (formYearInput === currentYear && reportingMonthIndex >= currentMonthIndex) {
            isValid = false;
            if (!validationMessages.includes('Reporting is only allowed for past months, not the current or future months.')) {
                validationMessages.push('Reporting is only allowed for past months, not the current or future months.');
            }
            $('#dist_reporting_month').addClass('invalid-field');
        }

        return isValid;        
    }

//------------SUBMIT THE FORM

    function submit(){ //since submit is an edit in the database, the same function will be used for insert and update
        
        if (validate()){

            let data={
                dist_dno_name:$('#dist_dno_name').val(),
                dist_sch_cov_perc:$('#dist_sch_cov_perc').val(),
                dist_comm_cov_perc: $('#dist_comm_cov_perc').val(),
                dist_sch_comp_perc: $('#dist_sch_comp_perc').val(),
                dist_comm_comp_perc: $('#dist_comm_comp_perc').val(),
                dist_sch_side_eff_perc: $('#dist_sch_side_eff_perc').val(),
                dist_comm_side_eff_perc: $('#dist_comm_side_eff_perc').val(),
                dist_dn_name: $('#dist_dn_name').val(),
                dist_dn_phone: $('#dist_dn_phone').val(),
                dist_dn_date: formatDate(new Date($('#dist_dn_date').val())),
                dist_dho_name: $('#dist_dho_name').val(),
                dist_dho_phone: $('#dist_dho_phone').val(),
                dist_dho_date: formatDate(new Date($('#dist_dho_date').val())),
            }

            console.log(data);

            $.ajax({
                url: submitURL,
                type: 'POST',
                data: { data, year: $('#dist_reporting_year').val(), month:$('#dist_reporting_month').val()  },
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
                //showErrorAlert("Failed to save data", 3000);
                console.error('AJAX Error:', textStatus, errorThrown);
                console.log('Server Response:', jqXHR.responseText);
                }
            }); 

        } else {
            var $modal = $('#validation-modal');
            var $alertContent = $('#validation-alert-content');
            var $messageContent = $('#validation-message');
    
            if (!isValid) {
                $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
                $alertContent.text('Validation Errors:');
                $modal.show(); // Show the modal
            }
        }
    }

//------------EDIT FORM

    function openInputsForEditing(){
       // console.log("here");
        
        const inputs = document.querySelectorAll('input');
        let includeIds = ["dist_dno_name","health_facility_incharge_name","dist_dho_name","dist_dho_phone","dist_dho_date","dist_dn_name","dist_dn_phone","dist_dn_date"]
        inputs.forEach(input => {
            // If the input's id is not in the excluded ids
            if (includeIds.includes(input.id)) {
                input.removeAttribute('readonly');
                input.removeAttribute('disabled');
                input.classList.remove("readonly");
            }
        });
    }   

//------------PAST FORMS

    function openPastForms(){
        $('#instructions').css('display', 'none');
        $('#district_submit').css('display', 'none');
        //console.log(data);

        $.ajax({
            url: getReportURL,
            type: 'POST',
            data: { month:$('#monthSelectPastSub').val() , year:$('#yearPastSub').val()},
            dataType: 'json',
            success: function(res) {
               // console.log(res);
                if(res && res.length > 0){
                    //console.log(res);
                    
                    // Set the input values from the reportData object and make them readonly
                    $('#form-container').css('display', 'block');
                    $('#edit-past-sub').css('display', 'block');
                    $('#hf_edit_submit').css('display', 'block');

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
                                element.prop('disabled', true);
                            }
                             
                             // Make the element readonly if it's an input
                             if (!element.is('select')) {
                                element.prop('readonly', true); // Make the input readonly
                                element.prop('disabled', true);
                             }
                         
                             element.addClass('readonly'); // Add readonly class for styling
                         } else {
                             console.log(`No element found for key: ${key}, skipping...`); // Skip missing elements
                         }
                    }
                    
                    setSchCovPercentage();
                    setSchCompPercentage();
                    setCommCovPercentage();
                    setCommCompPercentage();
                    setSchEffectsPercentage();
                    setCommEffectsPercentage();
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

//------------DOCUMENT.READY FUNCTION

    $(document).ready(function() {
     
        populateMonths(); // Populate month dropdowns
        populateYear();   // Set year in both modal and titles section

        // Close modals when clicking on the close button or X span
        $('#span-close-modal, #bt-close-modal').on('click', function() {
            $('#validation-modal').hide(); // Hide the validation modal
        });

        $('#sch_girls_cov_tot, #sch_girls_tot').on('input', setSchCovPercentage);
        $('#sch_girls_comp_tot, #sch_girls_tot').on('input', setSchCompPercentage);
        $('#comm_girls_cov_tot, #comm_girls_tot').on('input', setCommCovPercentage);
        $('#comm_girls_comp_tot, #comm_girls_tot').on('input', setCommCompPercentage);
        
        setSchCovPercentage();
        setSchCompPercentage();
        setCommCovPercentage();
        setCommCompPercentage();
        setSchEffectsPercentage();
        setCommEffectsPercentage();

        $('#past-submissions').on('click', function() {
            $('#form-container').css('display', 'none');
            $('.timeframe').css('display', 'block');
        });
        
        $('#past-submissions-modal').on('click', function() {
            $('#form-container').css('display', 'none');
            $('.timeframe').css('display', 'block');
            $('#hf-check-modal').css('display', 'none');
        });

        $('#subm-timeframe').on('click', function() {         
            openPastForms();
        });

        $('#edit-past-sub').on('click', function() {
            openInputsForEditing()
        });
    })