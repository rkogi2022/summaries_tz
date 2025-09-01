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

//------------YEAR, MONTH AND DAY MODAL POPULATION

function populateYear(){
    const currentYear = new Date().getFullYear();
    // $('#modal_reporting_year').val(currentYear); // Modal year input field
    // $('#reporting_year').val(currentYear); // Form year input field default value

    const month = document.getElementById('monthSelectPastSub').value; // Retrieve past submissions month

    const months = [
        "January", "February", "March", "April", "May", "June", 
        "July", "August", "September", "October", "November", "December"
    ];
    const monthIndex = months.indexOf(month);
    const currentMonthIndex = new Date().getMonth();

    // If month index is greater than currentMonthIndex, its probably a month from the previous year, so set year to the previous year
    const year = monthIndex > currentMonthIndex ? currentYear - 1 : currentYear;

    $('#yearPastSub').val(year); // Past submissions year input field
}

function populateMonth(){
    const months = [
        "January", "February", "March", "April", "May", "June", 
        "July", "August", "September", "October", "November", "December"
    ];

    const currentMonthIndex = new Date().getMonth();
    const formMonthSelect = document.getElementById('reporting_month'); // Form month dropdown
    const pastSubmissionsMonthSelect = document.getElementById('monthSelectPastSub'); // Month dropdown for past submissions
    //const monthSelect = document.getElementById('modal_reporting_month'); // Modal month dropdown

    // Add a default "Select a Month" option for modal dropdown
    // const defaultOption = document.createElement('option');
    // defaultOption.value = "";
    // defaultOption.text = "-- MONTH --";
    // defaultOption.selected = true;
    // defaultOption.disabled = true;

    // monthSelect.appendChild(defaultOption);

    //Set dropdown selection for modal dropdown
    // months.forEach((month) => {
    //     const option = document.createElement('option');
    //     option.value = month; 
    //     option.text = month;
    //     monthSelect.appendChild(option); // Populate month modal section
    // });

    //Set dropdown selection for form month dropdown
    months.forEach((month) => {
        const option = document.createElement('option');
        option.value = month; 
        option.text = month;
        formMonthSelect.appendChild(option); // Populate form month 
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

        pastSubmissionsMonthSelect.appendChild(option);
    });
}

function populateDay(month){
    // const daySelect = document.getElementById('modal_reporting_day'); // Modal day dropdown
    const formDaySelect = document.getElementById('reporting_date'); // Form day dropdown

    //daySelect.innerHTML = ''; // Clear existing options
    formDaySelect.innerHTML = '';

    // Add a default "Select a Day" option for both dropdowns
    // const defaultOptionModal = document.createElement('option');
    // defaultOptionModal.value = "";
    // defaultOptionModal.text = "-- SELECT DAY --";
    // defaultOptionModal.selected = true;
    // defaultOptionModal.disabled = true;
    // daySelect.appendChild(defaultOptionModal);

    const defaultOptionForm = document.createElement('option');
    defaultOptionForm.value = "";
    defaultOptionForm.text = "-- SELECT DAY --";
    defaultOptionForm.selected = true;
    defaultOptionForm.disabled = true;
    formDaySelect.appendChild(defaultOptionForm);

    // Get number of days in the selected month
    const daysInMonth = getDaysInMonth(month);

    // Populate modal and form dropdowns based on days in the selected month
    for (let i = 1; i <= daysInMonth; i++) {
        // const optionModal = document.createElement('option');
        // optionModal.value = i;
        // optionModal.text = i;
        // daySelect.appendChild(optionModal); // Populate modal day dropdown

        const optionForm = document.createElement('option');
        optionForm.value = i;
        optionForm.text = i;
        formDaySelect.appendChild(optionForm); // Populate form day dropdown
    }
}

function getDaysInMonth(month){
    const monthIndex = [
        "January", "February", "March", "April", "May", "June", 
        "July", "August", "September", "October", "November", "December"
    ].indexOf(month);

    if (monthIndex === -1) return 0; // Invalid month

    const year = new Date().getFullYear();

    /*
        For example; month = "February" monthIndex = 1
        new Date(2024, 2, 0) returns -> March 0, 2024 which will be interpreted as Feb 29, 2024 the last day of Feb
        therefore returned value will be 29 which is the number of days in Feb 2024
    */
    return new Date(year, monthIndex + 1, 0).getDate();
}

// Get reporting date using form day, month and year fields
function getReportingDate() {
    // Get values from the form fields
    const day = document.getElementById('reporting_date').value;
    const month = document.getElementById('reporting_month').value;
    const year = document.getElementById('reporting_year').value;

    const monthIndex = [
        "January", "February", "March", "April", "May", "June", 
        "July", "August", "September", "October", "November", "December"
    ].indexOf(month);

    // Create a new Date object
    const date = new Date(year, monthIndex, day);

    // Format the date using formatDate function and return the formatted date
    return formatDate(date);
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = (date.getMonth() + 1).toString().padStart(2, '0');
    const day = date.getDate().toString().padStart(2, '0');

    // Format the date using the format YYYY-MM-DD
    return `${year}-${month}-${day}`;
}

//------------POPULATE THE HFS LISTS

// Retrieve selected month & year to use them as parameters to get unsubmitted health facilities
function select_reporting_dayMonthYear(changedElement) {
    console.log("Select reporting day, month, year function");
    let selectedDay, selectedMonth, selectedYear;

    if (changedElement === "form") {
        // Get selected day, month and year from the form
        selectedMonth = document.getElementById('reporting_month').value;
        selectedYear = document.getElementById('reporting_year').value;
        selectedDay = document.getElementById('reporting_date').value;

        console.log("Month: ", selectedMonth);
        console.log("Year: ", selectedYear);
        console.log("Day: ", selectedDay);
    }
    // else if (changedElement === 'modal') {
    //     // Get selected day and month from the modal
    //     selectedDay = document.getElementById('modal_reporting_day').value;
    //     selectedMonth = document.getElementById('modal_reporting_month').value;
    //     selectedYear = document.getElementById('modal_reporting_year').value;

    //     const currentYear = new Date().getFullYear();
    //     const currentMonthIndex = new Date().getMonth();

    //     // Validations
    //     // Ensure a month is selected
    //     if (!selectedMonth) {
    //         showErrorAlert("Please select a valid month.", 3000);
    //         return; // Prevent further execution
    //     }

    //     // Ensure a day is selected
    //     if (!selectedDay) {
    //         showErrorAlert("Please select a valid day.", 3000);
    //         return; // Prevent further execution
    //     }

    //     // Ensure year is 4 digits and not grater than the current year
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

    //     // Update form day, month and year
    //     document.getElementById('reporting_date').value = selectedDay;
    //     document.getElementById('reporting_month').value = selectedMonth;
    //     document.getElementById('reporting_year').value = selectedYear;

    //     //Close the modal
    //     document.getElementById('reporting-date-modal').style.display = 'none';
    // }
    
    if (selectedMonth && selectedYear && selectedDay) {
        // Hide instructions
        $("#instructions").hide();

        // Remove disabled attribute and readonly class from inputs if day, month and year are selected
        const formContainer = document.getElementById("form-container");
        const inputs = formContainer.querySelectorAll("input");

        console.log(inputs);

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

        // Fetch and populate the unsubmitted HFs
        $.ajax({
            url: get_hfs_url,
            type: 'POST',
            data: {
                month: selectedMonth,
                year: selectedYear,
            },
            success: function(response) {
                console.log('Unsubmitted health facilities:', response);
    
                // Call function to populate the unsubmitted HFs dropdown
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

// For dynamically changing the list of unsubmitted HFs when working on a submission
function setHFs(health_facilities_unsubmitted) {
    if (isPastSubmission) {
        return; // Prevent resetting the select options if it's a past submission
    } else {
        const hfSelect = document.getElementById('health_facility_name');
    
        // Clear existing options first
        hfSelect.innerHTML = '';

        // Add the default option
        const defaultOption = document.createElement('option');
        if (health_facilities_unsubmitted.length === 0) {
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
    
        if (health_facilities_unsubmitted.length > 0) {
            // Populate with unsubmitted health facilities
            health_facilities_unsubmitted.forEach(hf => {
                const option = document.createElement('option');
                option.value = hf.hfacility_name;
                option.text = hf.hfacility_name;
                hfSelect.appendChild(option);
            });
        }
    }
}

// For populating the full list of HFs for the past submissions
function listHfs() {
    const pastSubm_select = document.getElementById('hfSelectPastSub');
    pastSubm_select.innerHTML = ""; // Clear existing options first in case button is clicked again
    console.log(hfacilities);

    // Add the default option
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = "-- SELECT HEALTH FACILITY --";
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

//------------AUTOCALCULATE FIELDS

// Calculate Stock on the last day of the month
function setStockOnLastDay() {
    var firstDayStock = parseInt($('#first_day_stock').val()) || 0;
    var quantityReceived = parseInt($('#quantity_received_in_month').val()) || 0;
    var quantityDistributed = parseInt($('#quantity_distributed').val()) || 0;
    var quantityDamaged = parseInt($('#quantity_damaged').val()) || 0;

    var lastDayStock = (firstDayStock + quantityReceived) - (quantityDistributed + quantityDamaged);
    $('#last_day_stock').val(lastDayStock);
}

// Calculate % HSAs picking up IFA for non-school going girls this month
function setHSAPercentage() {
    var hsaNonSchoolGoingGirls = parseInt($('#hsa_for_non_school_going_girls').val()) || 0;
    var totalHSAs = parseInt($('#total_hsas').val()) || 0;

    var hsaPercentage = (hsaNonSchoolGoingGirls / totalHSAs) * 100;
    $('#percentage_hsa_for_non_school_going_girls').val(hsaPercentage.toFixed(2) + '%');
}

// Calculate % Schools receiving IFA for this month
function setSchoolPercentage() {
    var schoolsReceivingIFA = parseInt($('#schools_receiving_ifa').val()) || 0;
    var totalSchools = parseInt($('#total_schools').val()) || 0;

    var schoolPercentage = (schoolsReceivingIFA / totalSchools) * 100;
    $('#percentage_schools_receiving_ifa').val(schoolPercentage.toFixed(2) + '%');
}

//------------VALIDATE THE FORM

var validationMessages = [];
var isValid = true;

function validate() {
    isValid = true;
    validationMessages = [];

    // Remove invalid-field class from all fields at the start of validation to cater for various validation attempts
    $('.invalid-field').removeClass('invalid-field');

    // Validation 1: Check for blanks
    let divElement = document.getElementById("form-container");
    let inputElements = divElement.querySelectorAll("input, select");

    inputElements.forEach((inputElement) => {
        if (inputElement.type === "radio") {
            let radioGroup = document.getElementsByName(inputElement.name);
            let isChecked = Array.from(radioGroup).some(radio => radio.checked); // Check if radio button is checked

            if (!isChecked) {
                isValid = false;
                if (!validationMessages.includes('At least one option should be selected for Stock out within month.')) {
                    validationMessages.push('At least one option should be selected for Stock out within month.');
                }
                document.getElementById("yes_no_container").classList.add("invalid-field");
            }
        } else if (inputElement.value.trim() == '') { // Trim spaces before validation to check for values that contain only whitespaces
            isValid = false;
            if (!validationMessages.includes('Fields cannot be empty.')) {
                validationMessages.push('Fields cannot be empty.');
            }
            inputElement.classList.add("invalid-field");
        }
    });

    // Validation 2: Stock on the last day of the month >= 0
    let lastDayStock = parseInt($('#ifa_last_day_stock').val());

    if (lastDayStock < 0) {
        isValid = false;
        if (!validationMessages.includes('Stock on the last day of the month should not be less than 0.')) {
            validationMessages.push('Stock on the last day of the month should not be less than 0.');
        }
        $('#ifa_last_day_stock').addClass('invalid-field');
        $('#ifa_quantity_damaged').addClass('invalid-field');
        $('#ifa_quantity_distributed').addClass('invalid-field');
        $('#ifa_first_day_stock').addClass('invalid-field');
        $('#ifa_quantity_received_in_month').addClass('invalid-field');
    }

    //TODO: To confirm
    // Validation 3: HSAs picking up IFA for non-school going girls <= totals HSAs in catchment area
    let hsaNonSchoolGoingGirls = parseInt($('#hsa_non_school').val());
    let totalHSAsCatchmentArea = parseInt($('#area_hsa_total').val());

    if (hsaNonSchoolGoingGirls > totalHSAsCatchmentArea) {
        isValid = false;
        if (!validationMessages.includes('HSAs picking up IFA for non-school going girls cannot be greater than Total HSAs in catchment area.')) {
            validationMessages.push('HSAs picking up IFA for non-school going girls cannot be greater than Total HSAs in catchment area.');
        }
        $('#hsa_non_school').addClass('invalid-field');
    }

    //TODO: To confirm
    // Validation 4: Schools receiving IFA for this month <= total schools in catchment area
    let schoolsReceivingIFA = parseInt($('#schools_receiving_ifa').val());
    let totalSchoolsCatchmentArea = parseInt($('#area_school_total').val());

    if (schoolsReceivingIFA > totalSchoolsCatchmentArea) {
        isValid = false;
        if (!validationMessages.includes('Schools receiving IFA for this month cannot be greater than Total schools in catchment area.')) {
            validationMessages.push('Schools receiving IFA for this month cannot be greater than Total schools in catchment area.');
        }
        $('#schools_receiving_ifa').addClass('invalid-field');
    }

    // Validation 5: Prepared by, Checked by and position input fields should have valid string values
    let table = document.getElementById("prepared-by-checked-by");
    let tableInputs = table.querySelectorAll("input");

    // Check for invalid characters (only alphabetic characters allowed)
    const nameRegex = /^[a-zA-Z\s]+$/; // Allow letters and spaces only

    tableInputs.forEach((inputElement) => {
        const value = inputElement.value.trim(); // Trim spaces before validation

        if (value) {
            if (!nameRegex.test(value)) {
                isValid = false;
                if (!validationMessages.includes('Field can only contain a combination alphabetic characters and spaces.')) {
                    validationMessages.push('Field can only contain a combination alphabetic characters and spaces.');
                }
                inputElement.classList.add("invalid-field");
            }
        }
    });

    // Validation 6: Year should be 4 digits and not greater than current year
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

    // Validation 7: User can only report backwards. Reporting month can only be a month before the current month not after and not the current month itself.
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

function closeValidationModal() {
    //Close the modal
    document.getElementById('validation-modal').style.display = 'none';
}

//------------SUBMIT THE FORM

function submit() {
    if (validate()) {
        // Retrieve field values from the form
        let data = {
            health_facility_name: $('#health_facility_name').val(),
            reporting_date: getReportingDate(),
            reporting_month: $('#reporting_month').val(),
            reporting_year: $('#reporting_year').val(),
            prepared_by: $('#prepared_by').val(),
            prepared_by_position: $('#prepared_by_position').val(),
            checked_by: $('#checked_by').val(),
            checked_by_position: $('#checked_by_position').val(),
            packaging_unit: $('#packaging_unit').val(),
            first_day_stock: $('#first_day_stock').val(),
            quantity_received_in_month: $('#quantity_received_in_month').val(),
            quantity_distributed: $('#quantity_distributed').val(),
            quantity_damaged: $('#quantity_damaged').val(),
            last_day_stock: $('#last_day_stock').val(),
            stock_out_within_month: $('input[name="stock_out_within_month"]:checked').val(),
            following_month_request: $('#following_month_request').val(),
            total_hsas: $('#total_hsas').val(),
            hsa_for_non_school_going_girls: $('#hsa_for_non_school_going_girls').val(),
            percentage_hsa_for_non_school_going_girls: $('#percentage_hsa_for_non_school_going_girls').val(),
            total_schools: $('#total_schools').val(),
            schools_receiving_ifa: $('#schools_receiving_ifa').val(),
            percentage_schools_receiving_ifa: $('#percentage_schools_receiving_ifa').val(),
        };

        console.log(data);

        $.ajax({
            url: submitURL,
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
        var $alertContent = $('#alert-content');
        var $messageContent = $('#message');

        if (!isValid) {
            $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
            $alertContent.text('Validation Errors:');
            $modal.show(); // Show the validation modal
        }
    }
}

//------------PAST FORMS

function openPastForms() {
    $('#submit_report').css('display', 'none');
    $('#instructions').css('display', 'none');

    // Retrive month, year and health facility values
    let selectedMonth = $('#monthSelectPastSub').val();
    let year = $('#yearPastSub').val();
    let healthFacility = $('#hfSelectPastSub').val();

    // Populating the hf select with all hfs to replace the call that only populates it with unsubmitted ones, otherwise the hfname will not be displayed in the form.
    const hf_select =  document.getElementById('health_facility_name');

    hfacilities.forEach((hf) => {
        const option = document.createElement('option');
        option.value = hf.hfacility_name; 
        option.text = hf.hfacility_name;
        hf_select.appendChild(option);
    });

    if (!healthFacility) {
        showErrorAlert("Please select a Health Facility", 3000);
        return; // Exit early if no health facility has been selected
    }

    $.ajax({
        url: getReportURL,
        type: 'POST',
        data: {
            month: selectedMonth,
            year: year,
            healthFacility: healthFacility
        },
        dataType: 'json',
        success: function(res) {
            console.log(res);

            if (res && res.length > 0) {
                global_form_id = res[0].id;

                // Display the form container and the edit button
                $('#form-container').css('display', 'block');
                $('#edit-past-sub').css('display', 'block');

                // Populate days dropdown
                populateDay(selectedMonth);
                
                // Set the input values from the reportData object and make them readonly
                const data = res[0];

                for (let key in data) {
                    // Element id
                    let element = $(`#${key}`);

                    // Check if the element with the corresponding element id exists
                    if (element.length > 0) {
                        if (element.is('select')) {
                            // For select elements, set the selected option
                            let value;

                            if (element.attr('id') === 'reporting_date') {
                                // Convert reporting date string to Date object
                                const reportingDate = new Date(data[key]);
                                const day = reportingDate.getDate(); // Retrieve day of the month
                                value = day;
    
                            } else {
                                value = data[key];
                            }
                            
                            element.val(value).change(); // Set value and trigger change event
                            element.prop('disabled', true); // Disable the element

                        } else {
                            // For other inputs, set the value
                            element.val(data[key]);
                        }

                        // Make the element readonly if it's an input
                        if (element.is('input')) {
                            element.prop('readonly', true); // Make the input readonly
                        }

                        // Add readonly class for styling
                        element.addClass('readonly');

                    } else if (key === 'stock_out_within_month') {
                        // For the radio button element, retrieve element by name instead of id
                        const radioElement = $(`input[name="${key}"]`);
         
                        $(`input[name="${key}"][value="${data[key]}"]`).prop('checked', true); // Set the correct radio button as checked
                        radioElement.prop('disabled', true); // Disable all radio buttons in the group

                    } else {
                        console.log(`No element found for key: ${key}, skipping...`); // Skip missing elements
                    }
                }
            } else {
                // Hide the form container and the edit button
                $('#form-container').css('display', 'none');
                $('#edit-past-sub').css('display', 'none');

                showErrorAlert('No submissions found for the selected period ', 3000);
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
        }
    });
}

//------------EDIT FORMS

function openInputsForEditing() {
    const divElement = document.getElementById("form-container");
    let inputs = divElement.querySelectorAll("input");
    let excludeIds = ["health_facility_name", "reporting_year", "last_day_stock", "percentage_hsa_for_non_school_going_girls", "percentage_schools_receiving_ifa"];

    // Make all inputs editable except those with the specified ids
    inputs.forEach(input => {
        // If the input is not in the excludeIds array, make it editable
        if (!excludeIds.includes(input.id)) {
            input.removeAttribute('readonly'); // Remove the readonly attribute
            input.classList.remove('readonly'); // Remove readonly class
        }
    });

    // Make all select elements editable except those with the specified ids
    let selectElements = divElement.querySelectorAll("select");

    selectElements.forEach(selectElement => {
        if (!excludeIds.includes(selectElement.id)) {
            selectElement.disabled = false; // Remove the disabled property
            selectElement.classList.remove('readonly'); // Remove readonly class
        }
    });

    // Make radio buttons editable
    let radioButtons = divElement.querySelectorAll('input[type="radio"][name="stock_out_within_month"]');
    
    radioButtons.forEach(radio => {
        radio.removeAttribute('disabled'); // Remove the 'disabled' attribute to enable the radio button
    });

    // Display the edit button
    $('#hf_edit_submit').css('display', 'block');
}

function submitEditedForm() {
    if (validate()) {
        // Retrieve field values from the form
        let data = {
            id: global_form_id,
            health_facility_name: $('#health_facility_name').val(),
            reporting_date: getReportingDate(),
            reporting_month: $('#reporting_month').val(),
            reporting_year: $('#reporting_year').val(),
            prepared_by: $('#prepared_by').val(),
            prepared_by_position: $('#prepared_by_position').val(),
            checked_by: $('#checked_by').val(),
            checked_by_position: $('#checked_by_position').val(),
            packaging_unit: $('#packaging_unit').val(),
            first_day_stock: $('#first_day_stock').val(),
            quantity_received_in_month: $('#quantity_received_in_month').val(),
            quantity_distributed: $('#quantity_distributed').val(),
            quantity_damaged: $('#quantity_damaged').val(),
            last_day_stock: $('#last_day_stock').val(),
            stock_out_within_month: $('input[name="stock_out_within_month"]:checked').val(),
            following_month_request: $('#following_month_request').val(),
            total_hsas: $('#total_hsas').val(),
            hsa_for_non_school_going_girls: $('#hsa_for_non_school_going_girls').val(),
            percentage_hsa_for_non_school_going_girls: $('#percentage_hsa_for_non_school_going_girls').val(),
            total_schools: $('#total_schools').val(),
            schools_receiving_ifa: $('#schools_receiving_ifa').val(),
            percentage_schools_receiving_ifa: $('#percentage_schools_receiving_ifa').val(),
        };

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
        var $alertContent = $('#alert-content');
        var $messageContent = $('#message');

        if (!isValid) {
            $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
            $alertContent.text('Validation Errors:');
            $modal.show(); // Show the validation modal
        }
    }
}

//------------DOCUMENT.READY FUNCTION

$(document).ready(function() {
    populateMonth(); // Populate month dropdowns
    populateYear(); // Populate year inputs

    // Event listener for modal month selection change
    // document.getElementById('modal_reporting_month').addEventListener('change', function() {
    //     const selectedMonth = this.value;
    //     console.log('Selected month: ' + selectedMonth);
    //     if (selectedMonth) {
    //         populateDay(selectedMonth); // Update day dropdowns based on the selected month
    //     }
    // });

    // Event listener for form month selection change
    document.getElementById('reporting_month').addEventListener('change', function() {
        const selectedMonth = this.value;
        console.log('Selected form month: ' + selectedMonth);
        if (selectedMonth) {
            populateDay(selectedMonth); // Update day dropdowns based on the selected month
        }
    });

    // Auto-calculate fields using input event listeners that dynamically call the auto-calculate functions
    $('#first_day_stock, #quantity_received_in_month, #quantity_distributed, #quantity_damaged').on('input', setStockOnLastDay);
    $('#total_hsas, #hsa_for_non_school_going_girls').on('input', setHSAPercentage);
    $('#total_schools, #schools_receiving_ifa').on('input', setSchoolPercentage);
    
    // Opening past submissions
    $('#past-submissions').on('click', function() {
        // Hide the form
        $('#form-container').css('display', 'none');
        $('.timeframe').css('display', 'block');
    });

    $('#subm-timeframe').on('click', function() {
        isPastSubmission = true; // Set flag to true to indicate that the form is a past submission
        openPastForms();
    });

    // Reload the page when cancel is clicked
    $('#cancel-view-sub').on('click', function() {
        location.reload();
    });

    // Opening inputs for editing
    $('#edit-past-sub').on('click', function() {
        openInputsForEditing()
    });

})