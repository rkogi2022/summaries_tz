<!-- using the same css file as the dtw summaries -->
<link href="<?php echo URL; ?>css/summaries_dtw.css" rel="stylesheet"> 
<div class="main-container">
  <div class="secondary-container">
    <!-- summaries time frame -->
    <div class="summaries-time-frame">
      <p id="time-frame-text" style="font-size:15px; margin-right:1rem;">Currently showing summaries for: </p> 
      <select id="selectedMonth" readonly>
        <option value="September" selected>September</option>
      </select>
      <input type="text" value="2024" id="selectedYear" readonly> 
      <button class="bt-green" id="change-timeperiod" onclick="selectNewTimePeriod()">Change time period</button>
      <button class="bt-blue" id="view-summaries" style="display:none;" onclick="viewSummaries()">View summaries</button>
      <button class="bt-pink" id="cancel" style="display:none;" onclick="cancelSelection()">Cancel</button>
    </div>

  <div class="region-cards">
    <!--CENTER REGION CARD-->
    <div class="region">
      <div class="region-header" onclick="toggleRegion(this)" data-region="CENTRAL">
        <b style="font-size:15px;">
          <h3>CENTRAL REGION</h3>
        </b>
        <!--<span style="margin-right: 20px;" id="central-summary-data">Summary Data?</span> -->
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="" style="text-decoration: underline;" onclick="download_Region('CENTRAL', document.getElementById('selectedYear').value, document.getElementById('selectedMonth').value)">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
          <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="3" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="8" rowspan="2" style="font-size: 1.2em;">Summary Data</th>
            </tr>
            <tr></tr>
            <tr class="row3-headers">
                <th style="border:none;">Submitted?</th>
                <th>Expected # of Health Facilities Reporting </th>
                <th># of Health Facilities Reported</th>
                <th>Total Targeted for Program</th> 
                <th>Total Registered in Program</th> 
                <th># of Girls Taking 1+ Tablet</th> 
                <th>% of Girls Taking 1+ Tablet</th> 
                <th># of Girls Taking 4-5 Tablets</th> 
                <th>% of Girls Taking 4-5 Tablets</th> 
            </tr>
          </thead>
          <tbody>
              <!-- Table body rows go here -->
          </tbody>
        </table>
      </div>
    </div> <!--end region card-->
    <!--NORTH REGION CARD-->
    <div class="region">
      <div class="region-header" onclick="toggleRegion(this)" data-region="NORTHERN">
        <b style="font-size:15px;">
          <h3>NORTHERN REGION</h3>
        </b>
        <!--<span style="margin-right: 20px;" id="northern-summary-data">Summary Data?</span> -->
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="#" style="text-decoration: underline;" onclick="download_Region('NORTHERN', document.getElementById('selectedYear').value, document.getElementById('selectedMonth').value)">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
          <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="3" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="8" rowspan="2" style="font-size: 1.2em;">Summary Data</th>
            </tr>
            <tr></tr>
            <tr class="row3-headers">
                <th style="border:none;">Submitted?</th>
                <th>Expected # of Health Facilities Reporting </th>
                <th># of Health Facilities Reported</th>
                <th>Total Targeted for Program</th> 
                <th>Total Registered in Program</th> 
                <th># of Girls Taking 1+ Tablet</th> 
                <th>% of Girls Taking 1+ Tablet</th> 
                <th># of Girls Taking 4-5 Tablets</th> 
                <th>% of Girls Taking 4-5 Tablets</th> 
            </tr>
          </thead>
          <tbody>
              <!-- Table body rows go here -->
          </tbody>
        </table>
      </div>
    </div> <!--end region card-->
    <!--SOUTH REGION CARD-->
    <div class="region">
      <div class="region-header" onclick="toggleRegion(this)" data-region="SOUTHERN">
        <b style="font-size:15px;">
          <h3>SOUTHERN REGION</h3>
        </b>
        <!--<span style="margin-right: 20px;" id="southern-summary-data">Summary Data?</span> -->
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="#" style="text-decoration: underline;" onclick="download_Region('SOUTHERN', document.getElementById('selectedYear').value, document.getElementById('selectedMonth').value)">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
         <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="3" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="8" rowspan="2" style="font-size: 1.2em;">Summary Data</th>
            </tr>
            <tr></tr>
             <tr class="row3-headers">
                <th style="border:none;">Submitted?</th>
                <th>Expected # of Health Facilities Reporting </th>
                <th># of Health Facilities Reported</th>
                <th>Total Targeted for Program</th> 
                <th>Total Registered in Program</th> 
                <th># of Girls Taking 1+ Tablet</th> 
                <th>% of Girls Taking 1+ Tablet</th> 
                <th># of Girls Taking 4-5 Tablets</th> 
                <th>% of Girls Taking 4-5 Tablets</th> 
            </tr>
          </thead>
          <tbody>
              <!-- Table body rows go here -->
          </tbody>
        </table>
      </div>
    </div> <!--end region card-->
   </div>
  </div> <!--end secondary container-->
</div> <!--end main container-->

<script type="text/javascript">

  // Function to toggle the visibility of the region content
  function toggleRegion(element) {
    const contentDiv = $(element).next('.region-content');

    // Toggle the visibility of the region content and make the AJAX call each time it's opened
    contentDiv.slideToggle({
        complete: function() {
            // If the content is being shown, send region data to the controller
            if (contentDiv.is(':visible')) {
                const selectedRegion = $(element).data('region');
                const selectedYear = document.getElementById("selectedYear").value;
                const selectedMonth = document.getElementById("selectedMonth").value;
                
                const tbody = contentDiv.find('tbody');
                tbody.empty();

                $.ajax({
                    url: '<?php echo URL; ?>summaries_ifa/populate_Districts',
                    type: 'POST',
                    data: { 
                        selectedRegion, 
                        year: selectedYear, // Send the dynamically captured year
                        month: selectedMonth // Send the dynamically captured month
                    }, 
                    dataType: 'json',
                    success: function(data) {
                        console.log(data);
                        data.forEach(function(district) {
                            const utcTimestamp = district.dist_date_submitted;
                            const utcDate = new Date(utcTimestamp + ' UTC');

                            const day = utcDate.getDate().toString().padStart(2, '0');
                            const month = (utcDate.getMonth() + 1).toString().padStart(2, '0'); // Months are 0-based
                            const year = utcDate.getFullYear();
                            const hours = utcDate.getHours().toString().padStart(2, '0');
                            const minutes = utcDate.getMinutes().toString().padStart(2, '0');

                            const localDate = `${day}/${month}/${year} ${hours}:${minutes}`;
                            const isSubmitted = district.dist_date_submitted ? 'Yes' : 'No';

                            // Calculate reporting rate based on facilities
                            const reportingRate = isSubmitted === 'Yes' && district.num_facilities > 0
                                ? ((district.num_facilities / district.num_facilities_due) * 100).toFixed(2) + '%'
                                : '';

                            const row = `<tr>
                                            <td>
                                                ${isSubmitted === 'Yes' ? `Yes<br><small><i>(on ${localDate})</i></small>` : 'No'}
                                            </td>
                                            <td class="district_name">${district.district_name}<span class="material-symbols-outlined download" onclick="download_district('${selectedRegion}','${district.district_name}', '${selectedYear}', '${selectedMonth}')">${isSubmitted === 'Yes' ? 'download ' : ''}</span></td>
                                            <td>${isSubmitted === 'Yes' ? district.num_facilities_due : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.num_facilities : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.total_girls : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.total_registered : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.total_coverage : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.avg_coverage_perc + '%' : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.total_compliance : ''}</td>
                                            <td>${isSubmitted === 'Yes' ? district.avg_compliance_perc + '%' : ''}</td>
                                        </tr>`;
                            tbody.append(row); // Append each district row to the tbody
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('AJAX Error:', textStatus, errorThrown);
                        console.log('Server Response:', jqXHR.responseText);
                    }
                });
            }
        }
    });
  }

  //Function to download regional CSV data
  function download_Region(region, year, month){

    event.preventDefault();
    var url = '<?php echo URL; ?>summaries_ifa/download_region?region=' + encodeURIComponent(region)+ '&year=' + encodeURIComponent(year)+ '&month=' + encodeURIComponent(month);
    window.location.href = url;
  }

  //Function to download district CSV data
  function download_district(region,district, year, month){
    event.preventDefault();
    var url = '<?php echo URL; ?>summaries_ifa/download_district?region=' + encodeURIComponent(region)+ '&district=' + encodeURIComponent(district)+ '&year=' + encodeURIComponent(year)+ '&month=' + encodeURIComponent(month);
    window.location.href = url;
  }

  function selectNewTimePeriod() {
    $('.region-content:visible').slideUp({  //closing the cards that might still be open when the change time period button is clicked 
      complete: function() {
        $(this).find('tbody').empty();
      }
    });

    $('.region-cards').css('display','none')
      // Enable the select and input fields for editing
      document.getElementById("selectedMonth").removeAttribute("readonly");
      document.getElementById("selectedYear").removeAttribute("readonly");

      // Add all months to the select dropdown
      const months = [
          'Whole year',"January", "February", "March", "April", "May", "June", 
          "July", "August", "September", "October", "November", "December"
      ];
      const monthSelect = document.getElementById("selectedMonth");
      monthSelect.innerHTML = ""; // Clear the existing options
      months.forEach((month) => {
          const option = document.createElement("option");
          option.value = month;
          option.textContent = month;
          monthSelect.appendChild(option);
    });

    // Update the text of the <p> tag
    document.getElementById("time-frame-text").textContent = "Select month and year:";

    // Replace the "Change time period" button with the "View summaries" and "Cancel" buttons
    document.getElementById("change-timeperiod").style.display = "none";
    document.getElementById("view-summaries").style.display = "inline-block";
    document.getElementById("cancel").style.display = "inline-block";
  }

  function viewSummaries() {
    $('.region-content:visible').slideUp({  //closing the region cards that might still be open when the change time period button is clicked 
        complete: function() {
          $(this).find('tbody').empty();
        }
      });
      
      const selectedMonth = document.getElementById("selectedMonth").value;
      const selectedYear = document.getElementById("selectedYear").value;
      
      // alert(`Viewing summaries for ${selectedMonth} ${selectedYear}`);
      set_regional_summaries()
      $('.region-cards').css('display','block')
  }

  function cancelSelection() {
    // Refresh the page to reset everything
    location.reload();
  }

  //for showing the regional summary data
  function set_regional_summaries(){
    const selectedYear = document.getElementById("selectedYear").value;
    const selectedMonth = document.getElementById("selectedMonth").value;

    let url='<?php echo URL; ?>summaries_ifa/get_regional_summaries'
    if (selectedMonth == 'whole year'){
      url = '<?php echo URL; ?>summaries_ifa/get_regional_summaries_annual'
    }

    $.ajax({
        url: url,
        type: 'POST',
        data: { year: selectedYear, // Send the dynamically captured year 
                month: selectedMonth  // Send the dynamically captured month
              }, 
        dataType: 'json',
        success: function(data) {
          console.log('Region data', data);

          const regions = ['northern', 'central', 'southern'];

            // Loop through each expected region
            regions.forEach(function(region) {
                // Find the corresponding region data in the data array
                const regionData = data.find(item => item.region.toLowerCase() === region);

                // Find the element using the region ID
                const summaryElement = document.getElementById(`${region}-summary-data`);

                // If region data exists, update the content; otherwise, set "awaiting submission"
                if (summaryElement) {
                    if (regionData) {
                        // Calculate percentage coverage
                        const percentageCoverage = regionData.tot_registered > 0
                            ? ((regionData.tot_coverage / regionData.tot_registered) * 100).toFixed(2) + '%'
                            : '';

                        // Calculate reporting rate based on facilities
                        const reportingRate = regionData.num_facilities > 0
                            ? ((regionData.num_facilities / regionData.num_facilities_due) * 100).toFixed(2) + '%'
                            : '';

                        // Update the summary element with the desired format
                        summaryElement.textContent = `${regionData.tot_regional_covered} girls in the region consuming 1+ IFA tablets | ${percentageCoverage} Coverage | ${reportingRate} Facility Reporting Rate`;

                        // Apply styles only if regional data exists
                        summaryElement.style.color = 'green';  // Set text color to green
                        summaryElement.style.fontWeight = 'bold';  // Set text to bold
                        summaryElement.style.fontSize = '16px';  // Increase text size

                    } else {
                        summaryElement.innerHTML = "<em>...awaiting submission...</em>";

                        // Reset styles in case they were applied previously if any
                        summaryElement.style.color = '';  // Reset color
                        summaryElement.style.fontWeight = '';  // Reset bold
                        summaryElement.style.fontSize = '';  // Reset font size
                    }
                }
            });                
        },
        error: function(jqXHR, textStatus, errorThrown) {
          console.error('AJAX Error:', textStatus, errorThrown);
          console.log('Server Response:', jqXHR.responseText);
        }
      });
  }

  $(document).ready(function() {
      const currentDate = new Date();
      const currentYear = currentDate.getFullYear();
      const currentMonthIndex = currentDate.getMonth(); 

      // Month names array
      const monthNames = [
          "January", "February", "March", "April", "May", "June", 
          "July", "August", "September", "October", "November", "December"
      ];

      // Set the current year in the input field
      document.getElementById('selectedYear').value = currentYear;

      // Get the select element for the month
      const selectedMonth = document.getElementById('selectedMonth');

      // Clear any existing options and set the current month as the only option
      selectedMonth.innerHTML = '';

      const option = document.createElement('option');
      option.value = monthNames[currentMonthIndex];
      option.text = monthNames[currentMonthIndex];
      option.selected = true;

      selectedMonth.appendChild(option);
      
      set_regional_summaries()
  });

</script>
<script src="<?php echo URL; ?>/js/utils.js"><
