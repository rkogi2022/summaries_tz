//global vars 
let pzq_treat_global;
let abz_treat_global;

//------------GEOGRAPHIES DROPDOWN AND FILLING THE FACILITY LIST

    function  populateRegions(){
        var regionDropdown = document.getElementById('region-dropdown');
        regionDropdown.innerHTML = ''; 

        let regions = ['CENTRAL', 'NORTHERN','SOUTHERN'];
    
        if(region){ // is declared in the view
            const option = document.createElement("option");
            option.text = region;
            option.value = region;
            regionDropdown.add(option);
            populateDistricts() //if the region is set, populate districts
        } else{
            const optionDef = document.createElement("option");
            optionDef.text = '--SELECT REGION--';
            optionDef.value = '';
            optionDef.selected =true;
            optionDef.disabled =true;
            regionDropdown.add(optionDef);
            regions.forEach(function(region) {
                const option = document.createElement("option");
                option.text = region;
                option.value = region;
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
        
        $.ajax({
          url: districtURL,
          type: 'POST',
          data: { selectedRegion },
          dataType: 'json',
          success: function(data) {
            console.log(data);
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

            populateFacilities();
            updateDrugsRowView();
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        });
    }

    function populateFacilities() {
        var districtDropdown = document.getElementById('district-dropdown');
        var facilityDropdown = document.getElementById('facility-dropdown');
        var facilityInput = document.getElementById('facility-name'); // The site name input field
        var selectedDistrict = districtDropdown.value;
        facilityDropdown.innerHTML = '';
        //console.log(selectedDistrict);
        
        $.ajax({
          url: facilitiesURL,
          type: 'POST',
          data: { selectedDistrict },
          dataType: 'json',
          success: function(data) {

            //console.log(data);
            const optionDef = document.createElement("option");
            optionDef.text = '--SELECT HEALTH FACILITY--';
            optionDef.value = '';
            optionDef.selected = true;
            optionDef.disabled = true;
            facilityDropdown.add(optionDef);
            
            data.forEach(function(facility) {
                const option = document.createElement("option");
                option.text = facility.hfacility_name;
                option.value = facility.hfacility_name;
                facilityDropdown.add(option);
            });

            updateDrugsRowView();

            // Add an event listener to update the site ame input when a facility is selected
            facilityDropdown.addEventListener('change', function() {
                facilityInput.value = facilityDropdown.value; 
            });

 
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        });
    }

    //TODO: This function needs to be changed such that when the user has selected that they are submititng schools, this function populates the school names in the rows.
    function populateSchools() {
        var districtDropdown = document.getElementById('district-dropdown');
        var selectedDistrict = districtDropdown.value;
        
        $.ajax({
          url: facilitiesURL,
          type: 'POST',
          data: { selectedDistrict },
          dataType: 'json',
          success: function(data) {
            // Function to clear the tbodies for the 3 tables
            $('#registration tbody').empty();
            $('#treatment-PZQ tbody').empty();
            $('#treatment-ABZ tbody').empty();

            if (data.length === 0) {
                console.warn('No facilities found for this district.');
                return;
            }

            // Add a row for each facility
            data.forEach(function(facility) {
                             
               
                var registrationRow = $('<tr></tr>');
                var treatmentPZQRow = $('<tr></tr>');
                var treatmentABZRow = $('<tr></tr>');

                registrationRow.append('<td><input type="text" class="school-or-village-name" value="' + facility.facility_name + '"></td>');
                registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>');
                registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>');
                registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>');
                registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>');
                registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_tot autofill_fields" readonly></td>');

                if (pzq_treat_global==1){
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_tot autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_cover autofill_fields" readonly></td>');
                }else{
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_tot autofill_fields" readonly></td>');
                    treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_cover autofill_fields" readonly></td>');    
                }
                
                if (abz_treat_global==1){
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_tot autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_cover autofill_fields" readonly></td>');
                }else{
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_tot autofill_fields" readonly></td>');
                    treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_cover autofill_fields" readonly></td>');
                }
               
                
                $('#registration tbody').append(registrationRow);
                $('#treatment-PZQ tbody').append(treatmentPZQRow);
                $('#treatment-ABZ tbody').append(treatmentABZRow);
            });
            updateDrugsRowView()
            // Recalculate totals for the newly added rows
            setTotalsRegistration();
            setTotalsPraziquantel();
            setTotalsAlbendazole();

          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        });
    }

    //clears drug row when district/facility is changed
    function updateDrugsRowView(){
        const drugsRowsPZQ = document.querySelectorAll('.drugs-row-pzq');
        const drugsRowsABZ = document.querySelectorAll('.drugs-row-abz');
     //  console.log(pzq_treat_global,abz_treat_global);
       drugsRowsPZQ.forEach(row => {
          const inputs = row.querySelectorAll('input');
          inputs.forEach(input => {
               input.value = ''
            });
         });
       drugsRowsABZ.forEach(row => {
           const inputs = row.querySelectorAll('input');
           inputs.forEach(input => {
            input.value = ''
              });
             });
    } 
    
    //TO DO:AUTOPOPULATING THE FACILITIES LIST MEANS WE HAVE TO ENABLE REMOVE FUNCTIONS. POSSIBLY MOVE???!?!

//------------AUTOFILL TOTAL FIELDS/MAKE PZQ_ABZ INPUTS READ ONLY

    function setTotalsRegistration() {

        var table = $('#registration');
        var totalMale5to14 = 0;
        var totalFemale5to14 = 0;
        var totalMale15plus = 0;
        var totalFemale15plus = 0;
        var grandTotal = 0;

        table.find('tr').each(function(index) {
            var $row = $(this);
            // Skip the first two rows (headers)
            if (index >= 3) {       
                var male_5to14 = parseInt($row.find('.reg_5to14_male').val()) || 0;
                var female_5to14 = parseInt($row.find('.reg_5to14_female').val()) || 0;
                var male_15plus = parseInt($row.find('.reg_15plus_male').val()) || 0;
                var female_15plus = parseInt($row.find('.reg_15plus_female').val()) || 0;
                var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;

                if (male_5to14 !== 0 || female_5to14 !== 0 || male_15plus !== 0 || female_15plus !== 0) {
                    var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;
                    $row.find('.reg_tot').val(sum);

                    // Update the totals
                    totalMale5to14 += male_5to14;
                    totalFemale5to14 += female_5to14;
                    totalMale15plus += male_15plus;
                    totalFemale15plus += female_15plus;
                    grandTotal += sum;
                } else {
                    $row.find('.reg_tot').val('');
                }
            }
        });

        // Set the totals in the last row
        table.find('.reg_5to14_male_total').val(totalMale5to14);
        table.find('.reg_5to14_female_total').val(totalFemale5to14);
        table.find('.reg_15plus_male_total').val(totalMale15plus);
        table.find('.reg_15plus_female_total').val(totalFemale15plus);
        table.find('.reg_tot_total').val(grandTotal);
    }

    function setTotalsPraziquantel() {
        var table = $('#treatment-PZQ');
        var regTable = $('#registration');
        var totalMale5to14 = 0;
        var totalFemale5to14 = 0;
        var totalMale15plus = 0;
        var totalFemale15plus = 0;
        var totalCoverage = 0;
        var grandTotal = 0;
        var grandCoverage = 0;

        // Get the total registered value from the registration table
        var regTotalTreated = parseInt(regTable.find('.reg_tot_total').val()) || 0;

        table.find('tr').each(function(index) {
            var $row = $(this);
            var $regRow = regTable.find('tr').eq(index); // Corresponding row in the registration table

            // Skip the first three rows (headers)
            if (index >= 3) {       
                var male_5to14 = parseInt($row.find('.pzq_5to14_male').val()) || 0;
                var female_5to14 = parseInt($row.find('.pzq_5to14_female').val()) || 0;
                var male_15plus = parseInt($row.find('.pzq_15plus_male').val()) || 0;
                var female_15plus = parseInt($row.find('.pzq_15plus_female').val()) || 0;
                var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;

                if (male_5to14 !== 0 || female_5to14 !== 0 || male_15plus !== 0 || female_15plus !== 0) {
                    var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;
                    $row.find('.pzq_tot').val(sum);

                    // Update the totals
                    totalMale5to14 += male_5to14;
                    totalFemale5to14 += female_5to14;
                    totalMale15plus += male_15plus;
                    totalFemale15plus += female_15plus;
                    grandTotal += sum;

                    var regTotal = parseInt($regRow.find('.reg_tot').val()) || 0;
                    if (regTotal > 0) {
                        var coverage = (sum / regTotal * 100).toFixed(1);
                        $row.find('.pzq_cover').val(coverage);
                    } else {
                        $row.find('.pzq_cover').val('');
                    }

                } else {
                    $row.find('.pzq_tot').val('');
                    $row.find('.pzq_cover').val('');
                }
            }
        });

       
        // Set the totals in the last row
        if(pzq_treat_global ==1){
        
        table.find('.pzq_5to14_male_total').val(totalMale5to14);
        table.find('.pzq_5to14_female_total').val(totalFemale5to14);
        table.find('.pzq_15plus_male_total').val(totalMale15plus);
        table.find('.pzq_15plus_female_total').val(totalFemale15plus);
        table.find('.pzq_tot_total').val(grandTotal);
        }else{
        table.find('.pzq_5to14_male_total').val(null);
        table.find('.pzq_5to14_female_total').val(null);
        table.find('.pzq_15plus_male_total').val(null);
        table.find('.pzq_15plus_female_total').val(null);
        table.find('.pzq_tot_total').val(null);
        }
       
        // Calculate and set the total coverage based on the overall registration total
        if (regTotalTreated > 0 && grandTotal > 0) {
            var grandCoverage = (grandTotal / regTotalTreated * 100).toFixed(1);
            $('.pzq_cover_total').val(grandCoverage);
        } else {
            $('.pzq_cover_total').val('');
        }
    }

    function setTotalsAlbendazole() {
        var table = $('#treatment-ABZ');
        var regTable = $('#registration');
        var totalMale5to14 = 0;
        var totalFemale5to14 = 0;
        var totalMale15plus = 0;
        var totalFemale15plus = 0;
        var totalCoverage = 0;    
        var grandTotal = 0;
        var grandCoverage = 0;

        // Get the total registered value from the registration table
        var regTotalTreated = parseInt(regTable.find('.reg_tot_total').val()) || 0;

        table.find('tr').each(function(index) {
            var $row = $(this);
            var $regRow = regTable.find('tr').eq(index); // Corresponding row in the registration table

            // Skip the first three rows (headers)
            if (index >= 3) {       
                var male_5to14 = parseInt($row.find('.abz_5to14_male').val()) || 0;
                var female_5to14 = parseInt($row.find('.abz_5to14_female').val()) || 0;
                var male_15plus = parseInt($row.find('.abz_15plus_male').val()) || 0;
                var female_15plus = parseInt($row.find('.abz_15plus_female').val()) || 0;
                var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;

                if (male_5to14 !== 0 || female_5to14 !== 0 || male_15plus !== 0 || female_15plus !== 0) {
                    var sum = male_5to14 + female_5to14 + male_15plus + female_15plus;
                    $row.find('.abz_tot').val(sum);

                    // Update the totals
                    totalMale5to14 += male_5to14;
                    totalFemale5to14 += female_5to14;
                    totalMale15plus += male_15plus;
                    totalFemale15plus += female_15plus;
                    grandTotal += sum;

                    var regTotal = parseInt($regRow.find('.reg_tot').val()) || 0;
                    if (regTotal > 0) {
                        var coverage = (sum / regTotal * 100).toFixed(1);
                        $row.find('.abz_cover').val(coverage);
                    } else {
                        $row.find('.abz_cover').val('');
                    }

                } else {
                    $row.find('.abz_tot').val('');
                    $row.find('.abz_cover').val('');
                }
            }
        });

        // Set the totals in the last row
        if(abz_treat_global ==1){
            table.find('.abz_5to14_male_total').val(totalMale5to14);
            table.find('.abz_5to14_female_total').val(totalFemale5to14);
            table.find('.abz_15plus_male_total').val(totalMale15plus);
            table.find('.abz_15plus_female_total').val(totalFemale15plus);
            table.find('.abz_tot_total').val(grandTotal);
        } else{
            table.find('.abz_5to14_male_total').val(null);
            table.find('.abz_5to14_female_total').val(null);
            table.find('.abz_15plus_male_total').val(null);
            table.find('.abz_15plus_female_total').val(null);
            table.find('.abz_tot_total').val(null);
        }

        // Calculate and set the total coverage based on the overall registration total
        if (regTotalTreated > 0 && grandTotal > 0) {
            var grandCoverage = (grandTotal / regTotalTreated * 100).toFixed(1);
            $('.abz_cover_total').val(grandCoverage);
        } else {
            $('.abz_cover_total').val('');
        }
    }

    function setDrugTotals() {

        // Praziquantel inputs
        const pzqReceived = parseInt(document.getElementById('drugs_pzq_received').value) || 0;
        const pzqStock = parseInt(document.getElementById('drugs_pzq_stock').value) || 0;
        const pzqUsed = parseInt(document.getElementById('drugs_pzq_used').value) || 0;
        const pzqWasted = parseInt(document.getElementById('drugs_pzq_wasted').value) || 0;

        // Albendazole inputs
        const abzReceived = parseInt(document.getElementById('drugs_abz_received').value) || 0;
        const abzStock = parseInt(document.getElementById('drugs_abz_stock').value) || 0;
        const abzUsed = parseInt(document.getElementById('drugs_abz_used').value) || 0;
        const abzWasted = parseInt(document.getElementById('drugs_abz_wasted').value) || 0;

        // Praziquantel Side Effects Totals
        const pzqVomiting = parseInt(document.getElementById('drugs_pzq_vomiting').value) || 0;
        const pzqFainting = parseInt(document.getElementById('drugs_pzq_fainting').value) || 0;
        const pzqReferral = parseInt(document.getElementById('drugs_pzq_referral').value) || 0;
        const pzqHospitalised = parseInt(document.getElementById('drugs_pzq_hospitalised').value) || 0;
        const pzqOthers = parseInt(document.getElementById('drugs_pzq_others_numb').value) || 0;

        // Albendazole Side Effects Totals
        const abzVomiting = parseInt(document.getElementById('drugs_abz_vomiting').value) || 0;
        const abzFainting = parseInt(document.getElementById('drugs_abz_fainting').value) || 0;
        const abzReferral = parseInt(document.getElementById('drugs_abz_referral').value) || 0;
        const abzHospitalised = parseInt(document.getElementById('drugs_abz_hospitalised').value) || 0;
        const abzOthers = parseInt(document.getElementById('drugs_abz_others_numb').value) || 0;

        // Calculate totals
        const pzqTotal = pzqReceived + pzqStock;
        const pzqUsedWasted = pzqUsed + pzqWasted;
        const pzqLeft = pzqTotal - pzqUsedWasted;
        const pzqEffects = pzqVomiting + pzqFainting + pzqReferral + pzqHospitalised + pzqOthers;

        const abzTotal = abzReceived + abzStock;
        const abzUsedWasted = abzUsed + abzWasted;
        const abzLeft = abzTotal - abzUsedWasted;
        const abzEffects = abzVomiting + abzFainting + abzReferral + abzHospitalised + abzOthers;

        document.getElementById('drugs_pzq_total').value = pzqTotal;
        document.getElementById('drugs_pzq_usedWasted').value = pzqUsedWasted;
        document.getElementById('drugs_pzq_left').value = pzqLeft;
        document.getElementById('drugs_pzq_sideEffects').value = pzqEffects;

        document.getElementById('drugs_abz_total').value = abzTotal;
        document.getElementById('drugs_abz_usedWasted').value = abzUsedWasted;
        document.getElementById('drugs_abz_left').value = abzLeft;
        document.getElementById('drugs_abz_sideEffects').value = abzEffects;
    }

    function makePzqInputsReadonly() {
        // Get all input elements with class names containing 'pzq'
        const inputs = document.querySelectorAll('input[class*="pzq"]');

        // Loop through each input
        inputs.forEach(input => {
            // Make the input read-only
            input.readOnly = true;

            // Add the 'readonly' class - for styling
            input.classList.add('readonly');
        });
    }   

    function makeAbzInputsReadonly() {
        // Get all input elements with class names containing 'abz'
        const inputs = document.querySelectorAll('input[class*="abz"]');
    
        // Loop through each input
        inputs.forEach(input => {
            // Make the input read-only
            input.readOnly = true;
    
            // Add the 'readonly' class - for styling
            input.classList.add('readonly');
        });
    }

//------------ADD ROW

   function addRow(){

       // Add a row for each table  
        var registrationRow = $('<tr></tr>');
        var treatmentPZQRow = $('<tr></tr>');
        var treatmentABZRow = $('<tr></tr>');

        registrationRow.append('<td><input type="text" class="school-or-village-name" ></td>');
        registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_male"></td>');
        registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_5to14_female"></td>');
        registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_male"></td>');
        registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_15plus_female"></td>');
        registrationRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="reg_tot autofill_fields" readonly></td>');

        if (pzq_treat_global==1){
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male"></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female"></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male"></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female"></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_tot autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_cover autofill_fields" readonly></td>');
        } else{
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_male autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_5to14_female autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_male autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_15plus_female autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_tot autofill_fields" readonly></td>');
            treatmentPZQRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="pzq_cover autofill_fields" readonly></td>');    
        }
        
        if (abz_treat_global==1){
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male"></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female"></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male"></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female"></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_tot autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_cover autofill_fields" readonly></td>');
        } else{
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_male autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_5to14_female autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_male autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_15plus_female autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_tot autofill_fields" readonly></td>');
            treatmentABZRow.append('<td><input onkeypress="return /[0-9]/.test(event.key)" type="text" class="abz_cover autofill_fields" readonly></td>');
        }
       

        $('#registration tbody').append(registrationRow);
        $('#treatment-PZQ tbody').append(treatmentPZQRow);
            $('#treatment-ABZ tbody').append(treatmentABZRow);
        

        // Recalculate totals for the newly added rows
        // setTotalsRegistration();
        // setTotalsPraziquantel();
        // setTotalsAlbendazole();
   }
   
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

//------------SUBMIT THE FORM

    function submitForm(){

        //if a protocol is not being treated .e.g a table is empty, the abz or pzq values should be null
        //where there is a school name, treatment, registration vaues should be zero
    
        // form titles details. decided to go with forms, no reason, just trying :)
        const form = document.getElementById('form_titles');
        let data = new FormData(form);
        let form_titles = {};
        for (let [key, value] of data) {
            form_titles[key] = value;
        }
        
        console.log(form_titles);
        const allFormData = [];

        const $registrationRows = $('#registration tbody tr');
        const $pzqTreatmentRows = $('#treatment-PZQ tbody tr');
        const $abzTreatmentRows = $('#treatment-ABZ tbody tr');
        
        $registrationRows.each(function(index) {
            var regRow = $(this);
            var pzqRow = $pzqTreatmentRows.eq(index); // Get the corresponding row in the treatment table
            var abzRow = $abzTreatmentRows.eq(index);

            var schoolOrVillageName =  regRow.find('.school-or-village-name').val().trim();        
            
            var rowObj = {
                'facility_name': regRow.find(".school-or-village-name").val() , //validation rules cater for when facility name is blank yet you click submit. So the others below default to 0 directly
                'reg_5to14_m': parseInt(regRow.find(".reg_5to14_male").val(), 10) || 0,
                'reg_5to14_f': parseInt(regRow.find(".reg_5to14_female").val(), 10) || 0,
                'reg_15plus_m': parseInt(regRow.find(".reg_15plus_male").val(), 10) || 0,
                'reg_15plus_f': parseInt(regRow.find(".reg_15plus_female").val(), 10) || 0,
                'reg_tot': parseInt(regRow.find(".reg_tot").val(), 10) ||0,
            
                'pzq_5to14_m': pzq_treat_global==1?parseInt(pzqRow.find(".pzq_5to14_male").val(), 10) ||  0 :null,
                'pzq_5to14_f': pzq_treat_global==1?parseInt(pzqRow.find(".pzq_5to14_female").val(), 10) ||  0 :null,
                'pzq_15plus_m':pzq_treat_global==1? parseInt(pzqRow.find(".pzq_15plus_male").val(), 10) ||  0 :null,
                'pzq_15plus_f':pzq_treat_global==1? parseInt(pzqRow.find(".pzq_15plus_female").val(), 10) ||  0 :null,
                'pzq_tot':pzq_treat_global==1? parseInt(pzqRow.find(".pzq_tot").val(), 10) ||  0 :null,
                'pzq_cov': pzq_treat_global==1?parseFloat(pzqRow.find(".pzq_cover").val(), 10) ||  0 :null,
            
                'abz_5to14_m': abz_treat_global==1?parseInt(abzRow.find(".abz_5to14_male").val(), 10) ||  0 :null,
                'abz_5to14_f': abz_treat_global==1?parseInt(abzRow.find(".abz_5to14_female").val(), 10) ||  0 :null,
                'abz_15plus_m': abz_treat_global==1?parseInt(abzRow.find(".abz_15plus_male").val(), 10) ||  0 :null,
                'abz_15plus_f': abz_treat_global==1?parseInt(abzRow.find(".abz_15plus_female").val(), 10) ||  0 :null,
                'abz_tot': abz_treat_global==1?parseInt(abzRow.find(".abz_tot").val(), 10) ||  0 :null,
                'abz_cov': abz_treat_global==1?parseFloat(abzRow.find(".abz_cover").val(), 10) ||  0 :null,
            };
        
            allFormData.push(rowObj);
        });
        
        // Extract footer data and add it to each row object
        const $regFooterRow = $('#registration tfoot tr');
        const footerObj = {
                'reg_5to14_m_tot': parseInt($regFooterRow.find(".reg_5to14_male_total").val(), 10) || 0,
                'reg_5to14_f_tot': parseInt($regFooterRow.find(".reg_5to14_female_total").val(), 10) || 0,
                'reg_15plus_m_tot': parseInt($regFooterRow.find(".reg_15plus_male_total").val(), 10) || 0,
                'reg_15plus_f_tot': parseInt($regFooterRow.find(".reg_15plus_female_total").val(), 10) || 0,
                'reg_tot_total': parseInt($regFooterRow.find(".reg_tot_total").val(), 10) || 0,
            
                'drugs_pzq_rec': pzq_treat_global==1?parseInt($regFooterRow.find(".drugs_pzq_received").val(), 10) ||  0 :null,
                'drugs_pzq_stock':pzq_treat_global==1? parseInt($regFooterRow.find(".drugs_pzq_stock").val(), 10) ||  0 :null,
                'drugs_pzq_tot':pzq_treat_global==1? parseInt($regFooterRow.find(".drugs_pzq_total").val(), 10) ||  0 :null,
                'drugs_pzq_used': pzq_treat_global==1?parseInt($regFooterRow.find(".drugs_pzq_used").val(), 10) ||  0 :null,
                'drugs_pzq_wasted':pzq_treat_global==1? parseInt($regFooterRow.find(".drugs_pzq_wasted").val(), 10) ||  0 :null,
            
                'drugs_abz_rec': abz_treat_global==1?parseInt($regFooterRow.find(".drugs_abz_received").val(), 10) ||  0 :null,
                'drugs_abz_stock':abz_treat_global==1? parseInt($regFooterRow.find(".drugs_abz_stock").val(), 10) ||  0 :null,
                'drugs_abz_tot': abz_treat_global==1?parseInt($regFooterRow.find(".drugs_abz_total").val(), 10) ||  0 :null,
                'drugs_abz_used': abz_treat_global==1?parseInt($regFooterRow.find(".drugs_abz_used").val(), 10) ||  0 :null,
                'drugs_abz_wasted': abz_treat_global==1?parseInt($regFooterRow.find(".drugs_abz_wasted").val(), 10) ||  0 :null
        };
        
        // Merge footer data into each row object
        allFormData.forEach(data => {
            Object.assign(data, footerObj);
        });
        
        // Extract footer data from treatment table
        const $pzqFooterRow = $('#treatment-PZQ tfoot tr');
        const pzqFooterObj = {
            'pzq_5to14_m_tot': pzq_treat_global==1? parseInt($pzqFooterRow.find(".pzq_5to14_male_total").val(), 10) || 0 :null,
            'pzq_5to14_f_tot': pzq_treat_global==1?  parseInt($pzqFooterRow.find(".pzq_5to14_female_total").val(), 10) || 0 :null,
            'pzq_15plus_m_tot': pzq_treat_global==1?  parseInt($pzqFooterRow.find(".pzq_15plus_male_total").val(), 10) || 0 :null,
            'pzq_15plus_f_tot': pzq_treat_global==1?  parseInt($pzqFooterRow.find(".pzq_15plus_female_total").val(), 10) || 0 :null,
            'pzq_tot_total':  pzq_treat_global==1?  parseInt($pzqFooterRow.find(".pzq_tot_total").val(), 10) || 0 :null,
            'pzq_cov_tot': pzq_treat_global==1?  parseFloat($pzqFooterRow.find(".pzq_cover_total").val(), 10) || 0 :null,
            'drugs_pzq_usedWasted': pzq_treat_global==1?  parseInt($pzqFooterRow.find(".drugs_pzq_usedWasted").val(), 10) || 0 :null,
            'drugs_pzq_left': pzq_treat_global==1?  parseInt($pzqFooterRow.find(".drugs_pzq_left").val(), 10) || 0 :null,
            'drugs_pzq_sideEffects':pzq_treat_global==1?   parseInt($pzqFooterRow.find(".drugs_pzq_sideEffects").val(), 10) || 0 :null,
            'drugs_abz_usedWasted': abz_treat_global==1?  parseInt($pzqFooterRow.find(".drugs_abz_usedWasted").val(), 10) || 0 :null,
            'drugs_abz_left': abz_treat_global==1?  parseInt($pzqFooterRow.find(".drugs_abz_left").val(), 10) || 0 :null,
            'drugs_abz_sideEffects': abz_treat_global==1?  parseInt($pzqFooterRow.find(".drugs_abz_sideEffects").val(), 10) || 0:null,
        };

        // Add treatment footer data to each row object
        allFormData.forEach(data => {
            Object.assign(data, pzqFooterObj);
        });
                  
        const $abzFooterRow = $('#treatment-ABZ tfoot tr');
        const abzFooterObj = {
            'abz_5to14_m_tot': abz_treat_global==1?  parseInt($abzFooterRow.find(".abz_5to14_male_total").val(), 10) || 0:null,
            'abz_5to14_f_tot': abz_treat_global==1?  parseInt($abzFooterRow.find(".abz_5to14_female_total").val(), 10) || 0:null,
            'abz_15plus_m_tot': abz_treat_global==1?  parseInt($abzFooterRow.find(".abz_15plus_male_total").val(), 10) || 0:null,
            'abz_15plus_f_tot': abz_treat_global==1?  parseInt($abzFooterRow.find(".abz_15plus_female_total").val(), 10) || 0:null,
            'abz_tot_total': abz_treat_global==1?  parseInt($abzFooterRow.find(".abz_tot_total").val(), 10) || 0:null,
            'abz_cov_tot': abz_treat_global==1?  parseFloat($abzFooterRow.find(".abz_cover_total").val(), 10) || 0:null,
            'drugs_pzq_vom': pzq_treat_global==1? parseInt($abzFooterRow.find(".drugs_pzq_vomiting").val(), 10) || 0:null,
            'drugs_pzq_fai': pzq_treat_global==1?parseInt($abzFooterRow.find(".drugs_pzq_fainting").val(), 10) || 0:null,
            'drugs_pzq_ref': pzq_treat_global==1?parseInt($abzFooterRow.find(".drugs_pzq_referral").val(), 10) || 0:null,
            'drugs_pzq_hos':pzq_treat_global==1?  parseInt($abzFooterRow.find(".drugs_pzq_hospitalised").val(), 10) || 0:null,
            'drugs_pzq_other_numb': pzq_treat_global==1?parseInt($abzFooterRow.find(".drugs_pzq_others_numb").val(), 10) || 0:null,
            'drugs_pzq_other_effect': pzq_treat_global==1? $abzFooterRow.find(".drugs_pzq_others_effect").val() || 0:null,
            'drugs_abz_vom': abz_treat_global==1?  parseInt($abzFooterRow.find(".drugs_abz_vomiting").val(), 10) || 0:null,
            'drugs_abz_fai': abz_treat_global==1?  parseInt($abzFooterRow.find(".drugs_abz_fainting").val(), 10) || 0:null,
            'drugs_abz_ref':abz_treat_global==1?  parseInt($abzFooterRow.find(".drugs_abz_referral").val(), 10) || 0:null,
            'drugs_abz_hos': abz_treat_global==1? parseInt($abzFooterRow.find(".drugs_abz_hospitalised").val(), 10) || 0:null,
            'drugs_abz_other_numb': abz_treat_global==1? parseInt($abzFooterRow.find(".drugs_abz_others_numb").val(), 10) || 0:null,
            'drugs_abz_other_effect': abz_treat_global==1? $abzFooterRow.find(".drugs_abz_others_effect").val() || 0:null
                    
        };
             
        // Add treatment footer data to each row object
        allFormData.forEach(data => {
            Object.assign(data, abzFooterObj);
        });

        //Add form data from top of form as formtitles
        allFormData.forEach(data => {
            Object.assign(data, form_titles);
        });

        console.log(allFormData);

        $.ajax({
            url: submitURL,
            type: 'POST',
            data: { data:allFormData },
            dataType: 'json',
            success: function(res) {
                console.log(res);
                if(res.success){
                    showSuccessAlert(res.message, 3000);
                    setTimeout(function() {
                        window.location.href = submissionsURL; 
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
    }

//------------VALIDATE THE FORM
  
    function validateForm() {

        var validationMessages = [];
        var isValid = true;
        let hasData = false; // Flag to check if any data is present, preventing empty submissions

        // Remove invalid-field class from all fields at the start of validation to cater for various validation attempts
        $('.invalid-field').removeClass('invalid-field');



        // Flags to ensure each validation message is added only once
        var facilityNameMissingFlag = false; // For empty school/village name when regTotal > 0
        var facilityNameExistsFlag = false;    // For providing school/village name when regTotal == 0
        var treatedWithoutRegistered = false;
        var pzqExceedsRegistered = false;
        var abzExceedsRegistered = false;
        var pzqMaleTotalsMismatch = false;
        var pzqFemaleTotalsMismatch = false;
        var abzMaleTotalsMismatch = false;
        var abzFemaleTotalsMismatch = false;
        var drugInfoMissingFlag = false;


        //ADD: NO BLANK TREATMENT/REGISTRATION INFO
        //ADD: NO BLANK DRUGS INFO

        // Step 1: Check for empty registration table
            var isRegistrationEmpty = true;
            
            $('#registration tr').each(function(index) {
                if (index >= 3) { // Assuming the first few rows are headers
                    var $row = $(this);
                    var regMaleTotal = (parseInt($row.find('.reg_5to14_male').val()) || 0) +
                                       (parseInt($row.find('.reg_15plus_male').val()) || 0);
                    var regFemaleTotal = (parseInt($row.find('.reg_5to14_female').val()) || 0) +
                                         (parseInt($row.find('.reg_15plus_female').val()) || 0);
                    var regTotal = regMaleTotal + regFemaleTotal;

                    if (regTotal > 0) {
                        isRegistrationEmpty = false; // Registration table is not empty
                    }
                }
            });

            // If the registration table is completely empty, stop validation
            if (isRegistrationEmpty) {
                isValid = false;
                validationMessages.push('Registration Data must be submitted.');
                $('#registration tbody').addClass('invalid-field'); // Highlight the whole table or specific rows
            }

        // Step 2: Proceed with other validations only if the registration table has data
            if (!isRegistrationEmpty) {

                //Validation 0: Check that TA, Reported By, and Verified By are not blank
                 var ta = $('input[name="ta"]').val().trim();
                 var reportedBy = $('input[name="reported_by"]').val().trim();
                 var verifiedBy = $('input[name="verified_by"]').val().trim();
                
                 if (ta === '' || ta.length < 4) {
                    isValid = false;
                    validationMessages.push('TA field cannot be blank and must be a reasonable value..');
                    $('input[name="ta"]').addClass('invalid-field');
                 }

                 if (reportedBy === '' || reportedBy.length < 4) {
                    isValid = false;
                    validationMessages.push('REPORTED BY field cannot be blank and must be a reasonable value.');
                    $('input[name="reported_by"]').addClass('invalid-field');
                 }

                 if (verifiedBy === '' || verifiedBy.length < 4) {
                    isValid = false;
                    validationMessages.push('VERIFIED BY field cannot be blank and must be a reasonable value.');
                    $('input[name="verified_by"]').addClass('invalid-field');
                 }
                
                //Validation 1: Check if treated totals are less than or equal to registered totals
                 $('#registration tr').each(function(index) {
                    if (index >= 3) {
                        var $row = $(this);

                        //Get the gender totals across the tables
                        var regMaleTotal = (parseInt($row.find('.reg_5to14_male').val()) || 0) +
                                           (parseInt($row.find('.reg_15plus_male').val()) || 0);
                        var regFemaleTotal = (parseInt($row.find('.reg_5to14_female').val()) || 0) +
                                             (parseInt($row.find('.reg_15plus_female').val()) || 0);

                        var pzqMaleTotal = (parseInt($('#treatment-PZQ tr').eq(index).find('.pzq_5to14_male').val()) || 0) +
                                           (parseInt($('#treatment-PZQ tr').eq(index).find('.pzq_15plus_male').val()) || 0);
                        var pzqFemaleTotal = (parseInt($('#treatment-PZQ tr').eq(index).find('.pzq_5to14_female').val()) || 0) +
                                             (parseInt($('#treatment-PZQ tr').eq(index).find('.pzq_15plus_female').val()) || 0);

                        var abzMaleTotal = (parseInt($('#treatment-ABZ tr').eq(index).find('.abz_5to14_male').val()) || 0) +
                                           (parseInt($('#treatment-ABZ tr').eq(index).find('.abz_15plus_male').val()) || 0);
                        var abzFemaleTotal = (parseInt($('#treatment-ABZ tr').eq(index).find('.abz_5to14_female').val()) || 0) +
                                             (parseInt($('#treatment-ABZ tr').eq(index).find('.abz_15plus_female').val()) || 0);

                        // Declare the 3 totals
                        var regTotal = regMaleTotal + regFemaleTotal;
                        var pzqTotal = pzqMaleTotal + pzqFemaleTotal;
                        var abzTotal = abzMaleTotal + abzFemaleTotal;


                        // 1.1 Check if registration totals are present and school-or-village-name is not empty
                         if (regTotal > 0) {//Message flag is facilityNameMissingFlag

                            var schoolOrVillageName = $row.find('.school-or-village-name').val().trim();
                            // 1.1.1 Check if registration numbers are present without school or village names
                            if (schoolOrVillageName === '' && !facilityNameMissingFlag) {
                                //Ensures the message is pushed once to the array
                                isValid = false;
                                facilityNameMissingFlag = true;
                                validationMessages.push('School or village name is missing where registration numbers are present');
                            }

                            if (schoolOrVillageName === '') {
                                $row.find('.school-or-village-name').addClass('invalid-field');
                            }
                         } else {//Message flag is facilityNameExistsFlag
                            // 1.1.2 Check if school or village name is provided when registration total is zero

                            if (schoolOrVillageName === '' && !facilityNameExistsFlag) {
                                //Ensures the message is pushed once to the array
                                isValid = false;
                                facilityNameExistsFlag = true;
                                validationMessages.push('School or village name cannot be provided without corresponding registration numbers.');
                            }

                            if (schoolOrVillageName === '') {
                                $row.find('.school-or-village-name').addClass('invalid-field');
                            }
                         }

                        // 1.2.1 Check if there are treated numbers without registered numbers
                         if (regTotal === 0 && (pzqTotal > 0 || abzTotal > 0)) {
                            isValid = false;

                            if (!treatedWithoutRegistered) {
                                //Ensures the message is pushed once to the array
                                treatedWithoutRegistered = true;
                                validationMessages.push('Persons treated numbers present without corresponding persons registered numbers.');
                            }

                            if (pzqTotal > 0) {
                                //Apply formatting
                                $('#treatment-PZQ tr').eq(index).find('.pzq_tot').addClass('invalid-field');
                                $row.find('.reg_tot, .reg_5to14_male, .reg_15plus_male, .reg_5to14_female, .reg_15plus_female').addClass('invalid-field');
                            }

                            if (abzTotal > 0) {
                                //Apply formatting
                                $('#treatment-ABZ tr').eq(index).find('.abz_tot').addClass('invalid-field');
                                $row.find('.reg_tot, .reg_5to14_male, .reg_15plus_male, .reg_5to14_female, .reg_15plus_female').addClass('invalid-field');
                            }
                         } /*else { // 1.2.2 Check if treatment totals exceed registration totals
                            if (pzqTotal > regTotal) {
                                isValid = false;

                                if (!pzqExceedsRegistered) {
                                    //Ensures the message is pushed once to the array
                                    pzqExceedsRegistered = true;
                                    validationMessages.push('Praziquantel treated total exceeds registration total. Treatment coverage cannot exceed 100%');
                                }

                                //Apply formatting
                                $('#treatment-PZQ tr').eq(index).find('.pzq_tot, .pzq_cover').addClass('invalid-field');
                                $row.find('.reg_tot').addClass('invalid-field');
                            }
                            if (abzTotal > regTotal) {
                                isValid = false;

                                if (!abzExceedsRegistered) {
                                    //Ensures the message is pushed once to the array
                                    abzExceedsRegistered = true;
                                    validationMessages.push('Albendazole treated total exceeds registration total. Treatment coverage cannot exceed 100%');
                                }

                                $('#treatment-ABZ tr').eq(index).find('.abz_tot, .abz_cover').addClass('invalid-field');
                                $row.find('.reg_tot').addClass('invalid-field');
                            }
                         } */

                        // 1.3 Check if there is treatment data, drugs row cannot be empty
                         // Check for treatment data presence based on totals
                         var isTreatmentDataPresent = (pzqTotal > 0 || abzTotal > 0);

                         // Validate treated drugs information if treatment data is present
                         if (isTreatmentDataPresent && !drugInfoMissingFlag) {
                            
                            // Get the treated drugs info in the registration tfoot
                            var treatedDrugsRow = $('#registration tfoot'); // Adjust selector to target the specific drugs row
                            
                            var totalPZQ = treatedDrugsRow.find('.drugs_pzq_total').val().trim();
                            var usedPZQ = treatedDrugsRow.find('.drugs_pzq_used').val().trim();
                            var totalABZ = treatedDrugsRow.find('.drugs_abz_total').val().trim();
                            var usedABZ = treatedDrugsRow.find('.drugs_abz_used').val().trim();
   
                            // Check if any of the relevant inputs are empty
                            if (usedPZQ === '' && totalPZQ === '' || usedABZ === '' && totalABZ === '') {
                                
                                isValid = false; 
                                validationMessages.push('All drug-related information must be filled when treatment data is present.');

                                // Highlight the footers for registration and treatments
                                $('#registration tfoot').addClass('invalid-footer');
                                $('#treatment-ABZ tfoot').addClass('invalid-footer');
                                $('#treatment-PZQ tfoot').addClass('invalid-footer');
                            }
                         }

                    } // End index >= 3
                }); // End registration row loop

               //Validation 2: Check for drug totals

                // Validate Praziquantel
                 var pzqTotal = parseInt($('#drugs_pzq_total').val()) || 0;
                 var pzqUsedWasted = parseInt($('#drugs_pzq_usedWasted').val()) || 0;

                 if (pzqUsedWasted > pzqTotal) {
                    isValid = false;
                    validationMessages.push('Total Praziquantel used and wasted exceeds the total Praziquantel available (received + stock at hand).');

                    // Apply formatting
                    $('#drugs_pzq_total').addClass('invalid-field');
                    $('#drugs_pzq_usedWasted').addClass('invalid-field');
                    $('#drugs_pzq_left').addClass('invalid-field');
                 }

                // Validate Albendazole
                 var abzTotal = parseInt($('#drugs_abz_total').val()) || 0;
                 var abzUsedWasted = parseInt($('#drugs_abz_usedWasted').val()) || 0;

                 if (abzUsedWasted > abzTotal) {
                    isValid = false;
                    validationMessages.push('Total Albendazole used and wasted exceeds the total Albendazole available (received + stock at hand).');

                    // Apply formatting
                    $('#drugs_abz_total').addClass('invalid-field');
                    $('#drugs_abz_usedWasted').addClass('invalid-field');
                    $('#drugs_abz_left').addClass('invalid-field')
                 }

                 //Validate Praziquantel Side Effects
                 var pzqUsedWasted = parseInt($('#drugs_pzq_usedWasted').val()) || 0;
                 var pzqSideEffects = parseInt($('#drugs_pzq_sideEffects').val()) || 0;

                 if (pzqSideEffects > pzqUsedWasted) {
                    isValid = false;
                    validationMessages.push('Total with SAEs with Praziquantel exceed total Praziquantel used and wasted.');

                    // Apply formatting
                    $('#drugs_pzq_usedWasted').addClass('invalid-field');
                    $('#drugs_pzq_sideEffects').addClass('invalid-field');
                 }

                 //Validate Albedanzole Side Effects
                 var abzUsedWasted = parseInt($('#drugs_abz_usedWasted').val()) || 0;
                 var abzSideEffects = parseInt($('#drugs_abz_sideEffects').val()) || 0;

                 if (abzSideEffects > abzUsedWasted) {
                    isValid = false;
                    validationMessages.push('Total with SAEs with Albendazole exceed total Albendazole used and wasted.');

                    // Apply formatting
                    $('#drugs_abz_usedWasted').addClass('invalid-field');
                    $('#drugs_abz_sideEffects').addClass('invalid-field');
                 }
            }

        // Display validation messages in the modal
        var $modal = $('#validation-modal');
        var $closemodal = $('#span-close-modal');
        var $alertContent = $('#alert-content');
        var $messageContent = $('#message');

        if (!isValid) {
            $messageContent.html('<ol><li>' + validationMessages.join('</li><li>') + '</li></ol> <p>Please correct the highlighted fields and submit again.</p>');
            $alertContent.text('Validation Errors:');
            $modal.show(); // Show the modal
        } else {
            submitForm()
        }

        return isValid;        
    }

                    // Commented to ease the validation
                    /* // 1.3 Check gender totals consistency
                        if (regMaleTotal !== pzqMaleTotal) {
                            isValid = false;

                            if (!pzqMaleTotalsMismatch){
                                pzqMaleTotalsMismatch = true;
                                validationMessages.push('Male registered totals do not match male treated for Praziquantel totals.');
                            }
                            
                            // Apply formatting
                            $row.find('.reg_5to14_male, .reg_15plus_male').addClass('invalid-field');
                            $('#treatment-PZQ tr').eq(index).find('.pzq_5to14_male, .pzq_15plus_male').addClass('invalid-field');
                        }

                        if (regFemaleTotal !== pzqFemaleTotal) {
                            isValid = false;

                            if (!pzqFemaleTotalsMismatch){
                               pzqFemaleTotalsMismatch = true;
                               validationMessages.push('Female registered totals do not match female treated for Praziquantel totals.');
                            }

                            // Apply formatting
                            $row.find('.reg_5to14_female, .reg_15plus_female').addClass('invalid-field');
                            $('#treatment-PZQ tr').eq(index).find('.pzq_5to14_female, .pzq_15plus_female').addClass('invalid-field');
                        }

                        if (regMaleTotal !== abzMaleTotal) {
                            isValid = false;

                            if (!abzMaleTotalsMismatch){
                                abzMaleTotalsMismatch = true;
                                validationMessages.push('Male registered totals do not match male treated for Albendazole totals.');
                            }

                            // Apply formatting
                            $row.find('.reg_5to14_male, .reg_15plus_male').addClass('invalid-field');
                            $('#treatment-ABZ tr').eq(index).find('.abz_5to14_male, .abz_15plus_male').addClass('invalid-field');
                        }

                        if (regFemaleTotal !== abzFemaleTotal) {
                            isValid = false;
                            
                            if (!abzFemaleTotalsMismatch){
                               abzFemaleTotalsMismatch = true;
                               validationMessages.push('Female registered totals do not match female treated for Albendazole totals.');
                            }
                            // Apply formatting
                            $row.find('.reg_5to14_female, .reg_15plus_female').addClass('invalid-field');
                            $('#treatment-ABZ tr').eq(index).find('.abz_5to14_female, .abz_15plus_female').addClass('invalid-field');
                        } */

//------------PAST SUBMISSIONS

    function openPastSubmission() {
        // Step 1: Clean the data
        let submissions = cleanData(pastSubmissions);

        // Step 2: Handle title inputs
        let inputNames = ['ta', 'reported_by', 'verified_by']; // Array of input names to be updated
        
        for (let name of inputNames) {
            const input = document.querySelector(`input[name="${name}"]`); // Select input by name

            // Check if input exists
            if (input) {
                let values = new Set(); // Set doesn't allow duplicates so values will contain only unique values

                // Loop through all submissions to collect values
                submissions.forEach(submission => {
                    // If value isn't already in values, add the value
                    if (submission[name] && !values.has(submission[name])) {
                        values.add(submission[name]);
                    }
                });

                // Set the input value as a comma-separated string of unique values
                input.value = Array.from(values).join(', ');

                input.readOnly = true; // Make input readonly
                input.classList.add('readonly'); // Add readonly class
            } else {
                console.log(`Input with name '${name}' not found`);
            }
        }

        // Step 3: Handle table row inputs
        // Filter submissions based on site type
        const schoolSubmissions = submissions.filter(submission =>  submission.site_type === 'healthFacility-school');
        const villageSubmissions = submissions.filter(submission =>  submission.site_type === 'healthFacility-village');
        
        // Select all tables in the div containing the tables (registration, treatment-PZQ and treatment-ABZ tables)
        const tableContainer = document.querySelector(".reg-pzq-abz");
        const tables = tableContainer.querySelectorAll("table");

        // If there are no village submisssions, change header to display school name instead of village name
        if (villageSubmissions.length === 0) {
            const villageOrSchoolHeader = document.getElementById("villageOrSchool");
            villageOrSchoolHeader.textContent = "SCHOOL NAME"

        } else {
            // If village submissions are available, iterate through tables and display village submissions
            tables.forEach((table) => {
                //  Select table body
                const tableBody = table.querySelector("tbody");
    
                // Display village submissions
                villageSubmissions.forEach((submission, index) => {
                    let row = tableBody.querySelector(`tr:nth-child(${index + 1})`); // Get corresponding row for the current submission
    
                    // If there is no matching row, add a new row
                    if (!row) {
                        addRow(); // Adds a new row
                        row = tableBody.querySelector(`tr:nth-child(${index + 1})`);
                    }
    
                    populateTableRows(row, submission); // Populates row inputs
                    
                });
    
                // Add school header row
                const schoolHeaderRow = document.createElement("tr");
                schoolHeaderRow.id = "school-header-row";
                schoolHeaderRow.style.height = "50px"; // Set the height for the entire row
    
                if (table.id === "registration") {
                    schoolHeaderRow.innerHTML = `<th id="school-header">SCHOOL NAME</th>`;
                }
    
                tableBody.append(schoolHeaderRow);
            });
        }
        
        // If there are no school submissions available, change header to display no submissions message
        if (schoolSubmissions.length === 0) {
            const schoolHeader = document.getElementById("school-header");
            schoolHeader.textContent = "NO SCHOOL SUBMISSIONS AVAILABLE";

        } else {
            // If school submissions are available, iterate through tables and display school submissions
            tables.forEach((table) => {
                //  Select table body
                const tableBody = table.querySelector("tbody");
    
                // Display school submissions
                schoolSubmissions.forEach((submission, index) => {
                    let rowIndex = villageSubmissions.length > 0 ? index + 2 + villageSubmissions.length : index + 1; // Calculate row index
                    let row = tableBody.querySelector(`tr:nth-child(${rowIndex})`); // Get corresponding row for the current submission
    
                    // If there is no matching row, add a new row
                    if (!row) {
                        addRow(); // Adds a new row
                        row = tableBody.querySelector(`tr:nth-child(${rowIndex})`);
                    }
    
                    populateTableRows(row, submission); // Populates row inputs
                });
            });
        }

        // Step 4: Recalculate the totals by calling autofill functions
        setTotalsRegistration();
        setTotalsPraziquantel();
        setTotalsAlbendazole();

        // Step 5: Update drug rows and recalculate drug totals 
        // Assuming all school submissions contain the same drug values, use values of the first school submission object, and do the same for village submissions
        const school = schoolSubmissions[0];
        const village = villageSubmissions[0];
        
        /** Calculate the total Praziquantel drug values by safely summing values from both the 'school' and 'village' objects.
            Uses optional chaining (?.) to handle cases where either object or property might be undefined.
            Nullish coalescing (?? 0) ensures that if a value is undefined or NaN, it defaults to 0, preventing any calculation errors. **/
        let pzqReceived = (parseInt(school?.drugs_pzq_rec ?? 0)) + (parseInt(village?.drugs_pzq_rec ?? 0));
        let pzqStock = (parseInt(school?.drugs_pzq_stock ?? 0)) + (parseInt(village?.drugs_pzq_stock ?? 0));
        let pzqUsed = (parseInt(school?.drugs_pzq_used ?? 0)) + (parseInt(village?.drugs_pzq_used ?? 0));
        let pzqWasted = (parseInt(school?.drugs_pzq_wasted ?? 0)) + (parseInt(village?.drugs_pzq_wasted ?? 0));
        let pzqVomiting = (parseInt(school?.drugs_pzq_vom ?? 0)) + (parseInt(village?.drugs_pzq_vom ?? 0));
        let pzqFainting = (parseInt(school?.drugs_pzq_fai ?? 0)) + (parseInt(village?.drugs_pzq_fai ?? 0));
        let pzqReferrals = (parseInt(school?.drugs_pzq_ref ?? 0)) + (parseInt(village?.drugs_pzq_ref ?? 0));
        let pzqHospitalized = (parseInt(school?.drugs_pzq_hos ?? 0)) + (parseInt(village?.drugs_pzq_hos ?? 0));
        let pzqOthersNum = (parseInt(school?.drugs_pzq_other_numb ?? 0)) + (parseInt(village?.drugs_pzq_other_numb ?? 0));

        let pzqOthersEffect = "";

        // Handles "0" values and uses optional chaining (?.) to handle cases where either object or property might be undefined.
        if ((school?.drugs_pzq_other_effect ?? "0") !== "0" && (village?.drugs_pzq_other_effect ?? "0") !== "0") {
            pzqOthersEffect = `${school?.drugs_pzq_other_effect}, ${village?.drugs_pzq_other_effect}`;
        } else if ((school?.drugs_pzq_other_effect ?? "0") !== "0") {
            pzqOthersEffect = school.drugs_pzq_other_effect;
        } else if ((village?.drugs_pzq_other_effect ?? "0") !== "0") {
            pzqOthersEffect = village.drugs_pzq_other_effect;
        } else {
            pzqOthersEffect = "No Effects";
        }

        // Set Pzq drug values
        document.getElementById("drugs_pzq_received").value = pzqReceived;
        document.getElementById("drugs_pzq_stock").value = pzqStock;
        document.getElementById("drugs_pzq_used").value = pzqUsed;
        document.getElementById("drugs_pzq_wasted").value = pzqWasted;
        document.getElementById("drugs_pzq_vomiting").value = pzqVomiting;
        document.getElementById("drugs_pzq_fainting").value = pzqFainting;
        document.getElementById("drugs_pzq_referral").value = pzqReferrals;
        document.getElementById("drugs_pzq_hospitalised").value = pzqHospitalized;
        document.getElementById("drugs_pzq_others_numb").value = pzqOthersNum;
        document.getElementById("drugs_pzq_others_effect").value = pzqOthersEffect;

        /** Calculate the total Albendazole drug values by safely summing values from both the 'school' and 'village' objects.
            Uses optional chaining (?.) to handle cases where either object or property might be undefined.
            Nullish coalescing (?? 0) ensures that if a value is undefined or NaN, it defaults to 0, preventing any calculation errors. **/
        let abzReceived = (parseInt(school?.drugs_abz_rec ?? 0)) + (parseInt(village?.drugs_abz_rec ?? 0));
        let abzStock = (parseInt(school?.drugs_abz_stock ?? 0)) + (parseInt(village?.drugs_abz_stock ?? 0));
        let abzUsed = (parseInt(school?.drugs_abz_used ?? 0)) + (parseInt(village?.drugs_abz_used ?? 0));
        let abzWasted = (parseInt(school?.drugs_abz_wasted ?? 0)) + (parseInt(village?.drugs_abz_wasted ?? 0));
        let abzVomiting = (parseInt(school?.drugs_abz_vom ?? 0)) + (parseInt(village?.drugs_abz_vom ?? 0));
        let abzFainting = (parseInt(school?.drugs_abz_fai ?? 0)) + (parseInt(village?.drugs_abz_fai ?? 0));
        let abzReferrals = (parseInt(school?.drugs_abz_ref ?? 0)) + (parseInt(village?.drugs_abz_ref ?? 0));
        let abzHospitalized = (parseInt(school?.drugs_abz_hos ?? 0)) + (parseInt(village?.drugs_abz_hos ?? 0));
        let abzOthersNum = (parseInt(school?.drugs_abz_other_numb ?? 0)) + (parseInt(village?.drugs_abz_other_numb ?? 0));

        let abzOthersEffect = "";

        // Handles "0" values and uses optional chaining (?.) to handle cases where either object or property might be undefined.
        if ((school?.drugs_abz_other_effect ?? "0") !== "0" && (village?.drugs_abz_other_effect ?? "0") !== "0") {
            abzOthersEffect = `${school.drugs_abz_other_effect}, ${village.drugs_abz_other_effect}`;
        } else if ((school?.drugs_abz_other_effect ?? "0") !== "0") {
            abzOthersEffect = school.drugs_abz_other_effect;
        } else if ((village?.drugs_abz_other_effect ?? "0") !== "0") {
            abzOthersEffect = village.drugs_abz_other_effect;
        } else {
            abzOthersEffect = "No Effects";
        }

        // Set Abz drug values
        document.getElementById("drugs_abz_received").value = abzReceived;
        document.getElementById("drugs_abz_stock").value = abzStock;
        document.getElementById("drugs_abz_used").value = abzUsed;
        document.getElementById("drugs_abz_wasted").value = abzWasted;
        document.getElementById("drugs_abz_vomiting").value = abzVomiting;
        document.getElementById("drugs_abz_fainting").value = abzFainting;
        document.getElementById("drugs_abz_referral").value = abzReferrals;
        document.getElementById("drugs_abz_hospitalised").value = abzHospitalized;
        document.getElementById("drugs_abz_others_numb").value = abzOthersNum;
        document.getElementById("drugs_abz_others_effect").value = abzOthersEffect;

        // Calculate drug totals
        setDrugTotals();

        // Step 6: Make all table inputs to be readonly
        tables.forEach((table) => {
            const inputs = table.querySelectorAll("input");
            inputs.forEach((input) => {
                input.readOnly = true; // Make input readonly
                input.classList.add('readonly'); // Add readonly class
            });
        });

        // Step 7: Hide buttons (add new row button and submit button)
        document.getElementById("add-row-btn").style.display = "none";
        document.getElementById("validate-button").style.display = "none";
    }

    function cleanData(pastSubmissions) {
        console.log('Past Submissions', pastSubmissions);

        // Filter the pastSubmissions array to include only objects with facility_name not null
        let filteredSubmissions = pastSubmissions.filter(submission => submission.facility_name !== null);
        console.log("Filtered submissions", filteredSubmissions);

        // Object to keep track of the submission with the earliest datetime stamp for each facility name (school/village name)
        const uniqueSubmissions = {};

        // Iterate through the filtered submissions to check for duplicates
        filteredSubmissions.forEach(submission => {
            const { facility_name, date_submitted } =  submission; // Retrieve facility name and date submitted  from submission

            // If facility name is not already in uniqueSubmissions object, or the datetime stamp of the current submission is earlier, update the object
            if (!uniqueSubmissions[facility_name] || new Date(date_submitted) < new Date(uniqueSubmissions[facility_name].date_submitted)) {
                uniqueSubmissions[facility_name] = submission;
            }
        });

        console.log("Unique data map", uniqueSubmissions);

        // Convert values from the uniqueSubmissions object into an array
        const submissions = Object.values(uniqueSubmissions);
        console.log("Unique submissions", submissions);

        return submissions;
    }

    function populateTableRows(row, submission) {
        // Define a key-to-class name mapping for the table row inputs to populate
        const keyToClassMap = {
            facility_name: "school-or-village-name",
            reg_5to14_m: "reg_5to14_male",
            reg_5to14_f: "reg_5to14_female",
            reg_15plus_m: "reg_15plus_male",
            reg_15plus_f: "reg_15plus_female",
            reg_tot: "reg_tot",

            // Add properties conditionally depending on whether district is treating using pzq
            ...(pzq_treat_global === "1" && {
                pzq_5to14_m: "pzq_5to14_male",
                pzq_5to14_f: "pzq_5to14_female",
                pzq_15plus_m: "pzq_15plus_male",
                pzq_15plus_f: "pzq_15plus_female",
                pzq_tot: "pzq_tot",
                pzq_cov: "pzq_cover"
            }),

            // Add properties conditionally depending on whether district is treating using abz
            ...(abz_treat_global === "1" && {
                abz_5to14_m: "abz_5to14_male",
                abz_5to14_f: "abz_5to14_female",
                abz_15plus_m: "abz_15plus_male",
                abz_15plus_f: "abz_15plus_female",
                abz_tot: "abz_tot",
                abz_cov: "abz_cover",
            })
        };

        // Populate the row's input columns
        for (const key in submission) {
            if (keyToClassMap.hasOwnProperty(key)) {
                const input = row.querySelector(`.${keyToClassMap[key]}`); // Select the input by its class

                if (input) {
                    // Nullish coalescing (?? 0) ensures that if a value is null or undefined, it defaults to an empty string
                    input.value = submission[key] ?? ""
                }
            }
        }
    }

//------------DOCUMENT READY FUNCTION
    $(document).ready(function() {
       
        if (!region){
            populateRegions()
        }

        if(pzq_treat || abz_treat){
            pzq_treat_global = pzq_treat //pzq_treat is a db call in submissions_dtw/open_summary_form then initialized in the html
            abz_treat_global = abz_treat //abz_treat is a db call in submissions_dtw/open_summary_form then initialized in the html

            if(pzq_treat_global!=1){
                makePzqInputsReadonly()
            }
            if(abz_treat_global!=1){
                makeAbzInputsReadonly()
            }

        } else{
            pzq_treat_global = 1
            abz_treat_global = 1
        }

        // Populate geographies dropdowns
        $('#region-dropdown').on('change', populateDistricts);
        $('#district-dropdown').on('change', populateFacilities);
        
        /*
        //Using something called event delegation? 
        Event Delegation: This is a method where you attach the event handler to a parent element that is already present in the DOM. This parent element can listen for events on its child elements, even if they are added dynamically. Event delegation uses event bubbling to capture the event.
        Using event delegation ensures that the event handlers will apply to any future dynamically added elements. By attaching the handlers to a static parent element (such as the table itself), you ensure that the inputs added later will also trigger the event handlers. This approach simplifies the code and ensures consistent behavior regardless of when the elements are added to the DOM.
        */

        // Registration Table totals
        $('#registration').on('input', 'input[type="text"]', function() {
            setTotalsRegistration();
            //Added the treatment tables for the purpose of them updating the coverage values on any input change on registration table
            setTotalsPraziquantel(); 
            setTotalsAlbendazole();
        });

        // Praziquantel Totals
        $('#treatment-PZQ').on('input', 'input[type="text"]', function() {
            setTotalsPraziquantel();
        });

        // Albendazole Totals
        $('#treatment-ABZ').on('input', 'input[type="text"]', function() {
            setTotalsAlbendazole();
        });

        // For Drug Totals
        $('#registration tfoot input, #treatment-PZQ tfoot input, #treatment-ABZ tfoot input').on('input', setDrugTotals);

        //For validating the form and opening validation modal
        $('#validate-button').on('click', function(event) {
            event.preventDefault(); // Prevent form from submitting
            validateForm();
        });

        // Close modals when clicking on the close button or X span
        $('#span-close-modal, #bt-close-modal').on('click', function() {
            $('#validation-modal').hide(); // Hide the validation modal
            $('#instructions-modal').hide(); // Hide the instructions modal
        });

        // Close modals when clicking outside the modal content
        $(window).on('click', function(event) {
            if ($(event.target).is('#validation-modal')) {
                $('#validation-modal').hide(); // Hide the validation modal
            }
            if ($(event.target).is('#instructions-modal')) {
                $('#instructions-modal').hide(); // Hide the instructions modal
            }
        });

        // If form is a past submission, call openPastSubmission function
        if (isPastSubmission) {
            openPastSubmission();
        }

    });




