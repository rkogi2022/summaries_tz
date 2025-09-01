<link href="<?php echo URL; ?>css/summaries_dtw.css" rel="stylesheet">
<div class="main-container">
  <div class="secondary-container">
    <!--CENTER REGION CARD-->
    <div class="region">
      <div class="region-header" onclick="toggleRegion(this)" data-region="CENTRAL">
        <b style="font-size:15px;">
          <h3>CENTRAL REGION</h3>
        </b>
        <span style="margin-right: 20px;" id="central-summary-data"><!--Summary Data?--></span>
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="" style="text-decoration-line: underline;" onclick="download_Region('CENTRAL')">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
          <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="4" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="16" rowspan="2" style="font-size: 1.2em;">SUMMARY DATA</th>
            </tr>
            <tr></tr>
            <tr>
              <th rowspan="2" style="border:none;">Submitted?</th>
              <th rowspan="2"># of reporting TAs</th>
              <th rowspan="2"># of reporting Health Facilities</th>
              <th rowspan="2"># of Communities/Schools - STH</th>
              <th rowspan="2"># of Communities/Schools - SCH</th>
              <th rowspan="2">Total Registered</th>
              <th colspan="5" style=" text-align: center;">SOIL TREATED HELMINTHS</th>
              <th colspan="6" style=" text-align: center;">SCHISTOSOMIASIS</th>
            </tr>
            <tr class="row3-headers">
              <!-- STH Columns -->
              <th>5-14 Treated STH</th>
              <th>15+ Treated STH</th>
              <th>STH Total Treated</th>
              <th>5-14 STH Coverage % <i>(*population-based)</i></th>
              <th>STH Total Coverage % <i>(*registration-based)</i></th>
              <!-- SCH Columns -->
              <th>5-14 Treated SCH</th>
              <th>15+ Treated SCH</th>
              <th>SCH Total Treated</th>
              <th>5-14 SCH Coverage % <i>(*population-based)</i></th>
              <th>15+ SCH Coverage % <i>(*population-based)</i></th>
              <th>SCH Total Coverage % <i>(*registration-based)</i></th>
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
        <span style="margin-right: 20px;" id="northern-summary-data"><!--Summary Data?--></span>
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="#" style="text-decoration-line: underline;" onclick="download_Region('NORTHERN')">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
          <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="4" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="16" rowspan="2" style="font-size: 1.2em;">SUMMARY DATA</th>
            </tr>
            <tr></tr>
            <tr>
              <th rowspan="2" style="border:none;">Submitted?</th>
              <th rowspan="2"># of reporting TAs</th>
              <th rowspan="2"># of reporting Health Facilities</th>
              <th rowspan="2"># of Communities/Schools - STH</th>
              <th rowspan="2"># of Communities/Schools - SCH</th>
              <th rowspan="2">Total Registered</th>
              <th colspan="5" style=" text-align: center;">SOIL TREATED HELMINTHS</th>
              <th colspan="6" style=" text-align: center;">SCHISTOSOMIASIS</th>
            </tr>
            <tr class="row3-headers">
              <!-- STH Columns -->
              <th>5-14 Treated STH</th>
              <th>15+ Treated STH</th>
              <th>STH Total Treated</th>
              <th>5-14 STH Coverage % <i>(*population-based)</i></th>
              <th>STH Total Coverage % <i>(*registration-based)</i></th>
              <!-- SCH Columns -->
              <th>5-14 Treated SCH</th>
              <th>15+ Treated SCH</th>
              <th>SCH Total Treated</th>
              <th>5-14 SCH Coverage % <i>(*population-based)</i></th>
              <th>15+ SCH Coverage % <i>(*population-based)</i></th>
              <th>SCH Total Coverage % <i>(*registration-based)</i></th>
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
        <span style="margin-right: 20px;" id="southern-summary-data"><!--Summary Data?--></span>
      </div>
      <div class="region-content">
        <div style="display: flex; justify-content: flex-end; width: 80%; margin-bottom: 10px;">
          <span><a href="#" style="text-decoration-line: underline;" onclick="download_Region('SOUTHERN')">Download All</a></span>
        </div>
        <br>
        <table class="districts-table" border="1" style="width: 80%; margin: auto;">
          <thead>
            <tr>
              <th rowspan="2" style="border:none; "></th>
              <th rowspan="4" style="font-size: 1.5em;vertical-align: middle;">District Name</th>
              <th colspan="16" rowspan="2" style="font-size: 1.2em;">SUMMARY DATA</th>
            </tr>
            <tr></tr>
            <tr>
              <th rowspan="2" style="border:none;">Submitted?</th>
              <th rowspan="2"># of reporting TAs</th>
              <th rowspan="2"># of reporting Health Facilities</th>
              <th rowspan="2"># of Communities/Schools - STH</th>
              <th rowspan="2"># of Communities/Schools - SCH</th>
              <th rowspan="2">Total Registered</th>
              <th colspan="5" style=" text-align: center;">SOIL TREATED HELMINTHS</th>
              <th colspan="6" style=" text-align: center;">SCHISTOSOMIASIS</th>
            </tr>
            <tr class="row3-headers">
              <!-- STH Columns -->
              <th>5-14 Treated STH</th>
              <th>15+ Treated STH</th>
              <th>STH Total Treated</th>
              <th>5-14 STH Coverage % <i>(*population-based)</i></th>
              <th>STH Total Coverage % <i>(*registration-based)</i></th>
              <!-- SCH Columns -->
              <th>5-14 Treated SCH</th>
              <th>15+ Treated SCH</th>
              <th>SCH Total Treated</th>
              <th>5-14 SCH Coverage % <i>(*population-based)</i></th>
              <th>15+ SCH Coverage % <i>(*population-based)</i></th>
              <th>SCH Total Coverage % <i>(*registration-based)</i></th>
            </tr>
          </thead>
          <tbody>
              <!-- Table body rows go here -->
          </tbody>
        </table>
      </div>
    </div> <!--end region card-->

  </div> <!--end secondary container-->
</div> <!--end main container-->

<script type="text/javascript">

  //for showing the regional summary data
  /*function set_regional_summaries(){

    //need to find a way to get all the regions
    
    $.ajax({
        url: url,
        type: 'POST',
        data: { region }, 
        dataType: 'json',
        success: function(data) {
          console.log('Region data', data);

          //const regions = ['NORTHERN', 'CENTRAL', 'SOUTHERN'];

            // Loop through each expected region
            regions.forEach(function(region) {
                // Find the corresponding region data in the data array
                const regionData = data.find(item => item.region.toLowerCase() === region); //??should this be lowercase or uppercase?

                // Find the element using the region ID
                const summaryElement = document.getElementById(`${region}-summary-data`);

                // If region data exists, update the content; otherwise, set "awaiting submission"
                if (summaryElement) {
                    if (regionData) {
        

                        // Update the summary element with the desired format
                        summaryElement.textContent = `${regionData.num_facilities} communities and schools reached | ${regionData.sch_total_coverage}% SCH Coverage | ${regionData.sth_total_coverage}% STH Coverage`;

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
  } */

  // Function to toggle the visibility of the region content
  function toggleRegion(element) {
    const contentDiv = $(element).next('.region-content');

    // Toggle the visibility of the region content
    contentDiv.slideToggle();

    // Declare debugData locally
    const debugData = [];

    // If the content is being shown, send region data to the controller
    if (contentDiv.is(':visible')) {
      const selectedRegion = $(element).data('region');

      const tbody = contentDiv.find('tbody');
      tbody.empty();

      $.ajax({
          url: '<?php echo URL; ?>summaries_dtw/populate_Districts',
          type: 'POST',
          data: { selectedRegion }, 
          dataType: 'json',
          success: function(data) {
              data.forEach(function(district) {
                //console.log(data);

                if(district.district){

                  const utcTimestamp = district.date_submitted_utc; 
                  const utcDate = new Date(utcTimestamp + ' UTC'); 

                  const day = utcDate.getDate().toString().padStart(2, '0');
                  const month = (utcDate.getMonth() + 1).toString().padStart(2, '0'); // Months are 0-based
                  const year = utcDate.getFullYear();
                  const hours = utcDate.getHours().toString().padStart(2, '0');
                  const minutes = utcDate.getMinutes().toString().padStart(2, '0');

                  const localDate = `${day}/${month}/${year} ${hours}:${minutes}`;
                  const isSubmitted = district.date_submitted_utc ? 'Yes' : 'No';

                  //calculate percentage coverages
                  const sth_total_coverage_children_pop = isSubmitted === 'Yes' && district.abz_treated > 0 
                      ? ((district.abz_children_treated / district.target_sac_sth) * 100).toFixed(2) + '%' : '0';

                  const sth_total_coverage_reg = isSubmitted === 'Yes' && district.abz_treated > 0 
                      ? ((district.abz_treated / district.total_registered) * 100).toFixed(2) + '%' : '0';
                  
                  const sch_total_coverage_children_pop = isSubmitted === 'Yes' && district.pzq_treated > 0 
                      ? ((district.pzq_children_treated / district.target_sac_sch) * 100).toFixed(2) + '%' : '0';
                  
                  const sch_total_coverage_adult_pop = isSubmitted === 'Yes' && district.target_adult > 0 
                      ? ((district.pzq_adult_treated / district.target_adult) * 100).toFixed(2) + '%' : '0';

                  const sch_total_coverage_reg = isSubmitted === 'Yes' && district.pzq_treated > 0 
                      ? ((district.pzq_treated / district.total_registered) * 100).toFixed(2) + '%' : '0';

                  
                  // Push data for debugging
                  debugData.push({
                      district: district.district,
                      sthTotalCoverageChildrenPop: {
                          pzq_children_treated: district.abz_children_treated,
                          target_sac: district.target_sac_sth,
                          percentage: sth_total_coverage_children_pop
                      },
                      sthTotalCoverageReg: {
                          pzq_total_treated: district.abz_treated,
                          total_registered: district.total_registered,
                          percentage: sth_total_coverage_reg
                      },
                      schTotalCoverageChildrenPop: {
                          abz_children_treated: district.pzq_children_treated,
                          target_sac: district.target_sac_sch,
                          percentage: sch_total_coverage_children_pop
                      },
                      schTotalCoverageAdultPop: {
                          pzq_adult_treated: district.pzq_adult_treated,
                          target_adult: district.target_adult,
                          percentage: sch_total_coverage_adult_pop
                      },
                      schTotalCoverageReg: {
                          abz_total_treated: district.pzq_treated,
                          total_registered: district.total_registered,
                          percentage: sch_total_coverage_reg
                      }
                  });

                  console.log(debugData);
                  /*       <td>${isSubmitted === 'Yes' ? sch_total_coverage_children_pop: ''}</td>
                          <td>${isSubmitted === 'Yes' ? sth_total_coverage_children_pop: ''}</td>
                          <td>${isSubmitted === 'Yes' ? sth_total_coverage_adult_pop: ''}</td> */


                  const row = `<tr>
                                <td>${isSubmitted === 'Yes' ? `Yes<br><small><i>(on ${localDate})</i></small>` : 'No'}</td>
                                <td class="district_name">${district.district}<span class="material-symbols-outlined download" onclick="download_district('${selectedRegion}','${district.district}')" >${isSubmitted === 'Yes' ? 'download ': ''}</span></td>
                                <td>${isSubmitted === 'Yes' ? district.reporting_tas : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.num_health_facilities : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.sth_facilities : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.sch_facilities : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.total_registered : ''}</td>

                                <td style="border-left: 2px solid black;">${isSubmitted === 'Yes' ? district.abz_children_treated : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.abz_adult_treated: ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.abz_treated : ''}</td>
                                <td>${isSubmitted === 'Yes' ? sth_total_coverage_children_pop: ''}</td> 
                                <td>${isSubmitted === 'Yes' ? sth_total_coverage_reg: ''}</td>

                                <td style="border-left: 2px solid black;">${isSubmitted === 'Yes' ? district.pzq_children_treated : ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.pzq_adult_treated: ''}</td>
                                <td>${isSubmitted === 'Yes' ? district.pzq_treated : ''}</td>
                                <td>${isSubmitted === 'Yes' ? sch_total_coverage_children_pop: ''}</td>
                                <td>${isSubmitted === 'Yes' ? sch_total_coverage_adult_pop: ''}</td> 
                                <td style="border-right: 2px solid black;">${isSubmitted === 'Yes' ? sch_total_coverage_reg : ''}</td>
                            </tr>`;
                  tbody.append(row); // Append each district row to the tbody
                }

             });    
          },
          error: function(jqXHR, textStatus, errorThrown) {
              console.error('AJAX Error:', textStatus, errorThrown);
              console.log('Server Response:', jqXHR.responseText);
          }
      });

    }
  }

  //Function to download regional CSV data
  function download_Region(region){
    event.preventDefault();
    var url = '<?php echo URL; ?>summaries_dtw/download_region?region=' + encodeURIComponent(region);
    window.location.href = url;
  }

  //Function to download district CSV data
  function download_district(region,district){
    event.preventDefault();
    var url = '<?php echo URL; ?>summaries_dtw/download_district?region=' + encodeURIComponent(region)+ '&district=' + encodeURIComponent(district);;
    window.location.href = url;
  }

</script>
<script src="<?php echo URL; ?>/js/utils.js"><
