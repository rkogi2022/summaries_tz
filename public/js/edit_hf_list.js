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
        alertDiv.style.whiteSpace = 'pre-line'; // Ensures \n is treated as a line break
        alertDiv.style.lineHeight = '2'; // Adds space between lines of text
        alertDiv.textContent = message;

        document.body.appendChild(alertDiv);
        alertDiv.style.display = 'block';
        setTimeout(function() {
            alertDiv.style.display = 'none';  // Hide the alert
            alertDiv.parentNode.removeChild(alertDiv); // Remove the alert from the DOM
        }, duration);
    
    }

//------------REGION CARD, DISTRICT DROPDOWN AND FILLING THE FACILITY LIST

  // Function to toggle the visibility of the region content
  function toggleRegion(element) {
    const contentDiv = $(element).next('.region-content');

    // Toggle the visibility of the region content
    contentDiv.slideToggle();

    // If the content is being shown, send region data to the controller
    if (contentDiv.is(':visible')) {
      const selectedRegion = $(element).data('region');
      populateDistricts(selectedRegion, contentDiv);
    }
  }

  function populateDistricts(region, regionElement) {
    // Find the specific district dropdown within the region element
    const districtDropdown = $(regionElement).find('.district-dropdown');

    // Clear existing options and add default
    districtDropdown.empty();
    districtDropdown.append('<option selected disabled>--SELECT DISTRICT--</option>');

    // Perform AJAX request
    $.ajax({
        url: districtURL,
        type: 'POST',
        data: { selectedRegion: region },
        dataType: 'json',
        success: function (data) {
            // Append districts to dropdown
            data.forEach(function (district) {
                const option = `<option value="${district.district}">${district.district}</option>`;
                districtDropdown.append(option);
            });

            // Add event listener for onchange to populate facilities
            districtDropdown.off('change'); // Remove previous listeners to avoid duplication
            districtDropdown.on('change', function () {
              const selectedDistrict = $(this).val();

              if (regionElement) {
                // Find the .facility-table within this specific region element
                const $facilityTable = regionElement.find('.facility-table');
                const $tbody = $facilityTable.find(`#facility-list-${region.toLowerCase()}`);

                // Convert jQuery objects to plain DOM elements
                const facilityTable = $facilityTable[0];
                const tbody = $tbody[0];

                //console.log(tbody);
                
                if (selectedDistrict) {
                  populateFacilities(selectedDistrict, facilityTable, tbody);
                }
              }
            });
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
        }
    });
  }

  function populateFacilities(district, facilityTable, tbody) {
    tbody.innerHTML = ''; // Clear existing rows before adding new ones

    if (!tbody || !facilityTable) {
      console.error('Facility table or tbody not found.');
      return;
    }
          
    $.ajax({
      url: facilitiesURL,
      type: 'POST',
      data: { selectedDistrict: district },
      dataType: 'json',
      success: function(data) {
        console.log(data);

        facilityTable.style.display = 'table';

        // Populate facilities
        data.forEach((facility, index) => {
          const row = document.createElement('tr');
          row.id = `facility-${facility.no}`; // Assign unique id to the row

          // Create table cells
          const numberCell = document.createElement('td');
          numberCell.textContent = (index + 1) + '.';
          numberCell.style.fontWeight = 'bold';
          numberCell.style.textAlign = 'right';

          const nameCell = document.createElement('td');
          nameCell.textContent = facility.hfacility_name;
          nameCell.classList.add('name-editable');

          const typeCell = document.createElement('td');
          typeCell.textContent = facility.hsector_type;
          typeCell.classList.add('type-editable');

          const taCell = document.createElement('td');
          taCell.textContent = facility.ta_name || "";
          taCell.classList.add('ta-editable');

          const actionsCell = document.createElement('td');
          actionsCell.innerHTML = `
            <div style="display: flex">
              <button class="bt-black edit-btn">EDIT</button>
              <button class="bt-red remove-btn">REMOVE</button>
            </div>
          `;
          actionsCell.style.paddingLeft = '10px';

          // Append cells to the row
          row.appendChild(numberCell);
          row.appendChild(nameCell);
          row.appendChild(typeCell);
          row.appendChild(taCell);
          row.appendChild(actionsCell);

          // Append the row to the tbody
          tbody.appendChild(row);
        });

        //TODO: Postion add facility and save changes button better (styling)

      },
      error: function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX Error:', textStatus, errorThrown);
        console.log('Server Response:', jqXHR.responseText);
      }
    });
  }

//------------ HANDLES EDIT BUTTON

  function makeCellsEditable(row) {
    // Select the cells
    const nameCell = row.querySelector('.name-editable');
    const typeCell = row.querySelector('.type-editable');
    const taCell = row.querySelector('.ta-editable');

    // Store original values in data attributes so they can be restored later
    row.dataset.originalName = nameCell.textContent;
    row.dataset.originalType = typeCell.textContent;
    row.dataset.originalTa = taCell.textContent;

    let nameInput = document.createElement('input');
    nameInput.type = 'text';
    nameInput.value = nameCell.textContent; // Set value to the current content in the name cell
    nameInput.classList.add('name-input');
    nameInput.required = true;
    nameCell.innerHTML = ''; // Remove existing content
    nameCell.appendChild(nameInput); // Add name input
    console.log("Name cell:", nameCell);
    console.log("Name input:", nameInput);

    const typeSelect = document.createElement('select');
    typeSelect.innerHTML = `
      <option value="Public">Public</option>
      <option value="Private">Private</option>
      <option value="Other">Other</option>
    `;
    typeSelect.value = typeCell.textContent; // Set value to the current content in the type cell
    typeSelect.classList.add('type-dropdown');
    typeSelect.required = true;
    typeCell.innerHTML = ''; // Remove existing content
    typeCell.appendChild(typeSelect); // Add type dropdown

    let taInput = document.createElement('input');
    taInput.type = 'text';
    taInput.value = taCell.textContent; // Set value to the current content in the ta cell
    taInput.classList.add('ta-input');
    taInput.required = true;
    taCell.innerHTML = ''; // Remove existing content
    taCell.appendChild(taInput); // Add name input
    console.log("Name cell:", taCell);
    console.log("Name input:", taInput);

    // Change button text
    const editButton = row.querySelector('.edit-btn');
    editButton.textContent = 'UNDO EDIT';

    row.dataset.edited = "true"; // Mark the row as edited
  }

  function undoEdit(row) {
    // Select cells
    const nameCell = row.querySelector('.name-editable');
    const typeCell = row.querySelector('.type-editable');
    const taCell = row.querySelector('.ta-editable');

    // Restore original values
    nameCell.textContent = row.dataset.originalName;
    typeCell.textContent = row.dataset.originalType;
    taCell.textContent = row.dataset.originalTa;

    // Change button text back
    const editButton = row.querySelector('.edit-btn');
    editButton.textContent = 'EDIT';

    delete row.dataset.edited; // Delete edited attribute

    // Clean up temporary original value attributes
    delete row.dataset.originalName;
    delete row.dataset.originalType;
    delete row.dataset.originalTa;
  }

  
//------------ HANDLES REMOVE BUTTON

  function removeRow(row) {
    // Store original attributes in dataset before removing so that they can be restored later
    row.dataset.prevEdited = row.dataset.edited || "";
    row.dataset.prevAdded = row.dataset.added || "";

    // Remove edited and added attributes
    row.removeAttribute('data-edited');
    row.removeAttribute('data-added');

    row.classList.add('deleted'); // Add deleted class that changes the color of the row

    // Disable the edit button for the row
    const editButton = row.querySelector('.edit-btn');
    editButton.disabled = true;

    // Disable input and fropdown
    const nameInput = row.querySelector('.name-editable input');
    if (nameInput) {
      nameInput.disabled = true;
    }

    const typeSelect = row.querySelector('.type-editable select');
    if (typeSelect) {
      typeSelect.disabled = true;
    }
  }

  function undoRemove(row) {
    row.classList.remove('deleted'); // Remove deleted class

    // Restore previously stored attributes
    if (row.dataset.prevEdited) {
      row.dataset.edited = row.dataset.prevEdited;
    }

    if (row.dataset.prevAdded) {
      row.dataset.added = row.dataset.prevAdded;
    }

    // Enable the edit button for the row
    const editButton = row.querySelector('.edit-btn');
    editButton.disabled = false;

    // Enable input and dropdown
    const nameInput = row.querySelector('.name-editable input');
    if (nameInput) {
      nameInput.disabled = false;
    }

    const typeSelect = row.querySelector('.type-editable select');
    if (typeSelect) {
      typeSelect.disabled = false;
    }

    // Clean up stored attributes
    delete row.dataset.prevEdited;
    delete row.dataset.prevAdded;
  }

//------------ HANDLES ADD FACILITY BUTTON

    function addRow(tbody) {
      // Get the current number of rows in the table to determine the new row number
      const rowCount = tbody.querySelectorAll('tr').length;
      const newRowNumber = rowCount + 1;

      // Create the new row
      const row = document.createElement('tr');

      // Create table cells
      const numberCell = document.createElement('td');
      numberCell.textContent = (newRowNumber) + '.';
      numberCell.style.fontWeight = 'bold';
      numberCell.style.textAlign = 'right';

      const nameCell = document.createElement('td');
      const nameInput = document.createElement('input');
      nameInput.type = 'text';
      nameInput.placeholder = 'Enter Facility Name';
      nameInput.classList.add('name-input');
      nameInput.required = true;
      nameCell.appendChild(nameInput);
      nameCell.classList.add('name-editable');

      const typeCell = document.createElement('td');
      const typeSelect = document.createElement('select');
      typeSelect.innerHTML = `
        <option value="">Select Type</option>
        <option value="Public">Public</option>
        <option value="Private">Private</option>
        <option value="Other">Other</option>
      `;
      typeSelect.classList.add('type-dropdown');
      typeSelect.required = true;
      typeCell.appendChild(typeSelect);
      typeCell.classList.add('type-editable');

      const taCell = document.createElement('td');
      const taInput = document.createElement('input');
      taInput.type = 'text';
      taInput.placeholder = 'Enter TA Name';
      taInput.classList.add('ta-input');
      taInput.required = true;
      taCell.appendChild(taInput);
      taCell.classList.add('ta-editable');

      const actionsCell = document.createElement('td');
      actionsCell.innerHTML = `
        <div style="display: flex">
          <button class="bt-black edit-btn">EDIT</button>
          <button class="bt-red remove-btn">REMOVE</button>
        </div>
      `;
      actionsCell.style.paddingLeft = '10px';

      // Append cells to the row
      row.appendChild(numberCell);
      row.appendChild(nameCell);
      row.appendChild(typeCell);
      row.appendChild(taCell);
      row.appendChild(actionsCell);

      // Append the row to the tbody
      tbody.appendChild(row);

      row.dataset.added = "true"; // Mark the row as added
    }

//------------ HANDLES SAVE CHANGES BUTTON

  // Stores responses of the AJAX calls
  let allResponses = {
    additionResponse: null,
    editResponse: null,
    deletionResponse: null,
  };

  function saveChanges(regionElement, tbody) {
    // Store edited, removed and added rows
    const editedRows = [];
    const deletedRows = [];
    const addedRows = [];

    let valuesMissing = false; // Flag to track if any required field is missing

    // Retrive the region name
    const regionHeader = regionElement.querySelector('.region-header h3').textContent.split(' ');
    const region = regionHeader[0];

    // Retrieve the district
    const districtDropdown = regionElement.querySelector(".region-content h4 select");
    const district = districtDropdown.value;
    
    // Iterate through all rows in the table body
    tbody.querySelectorAll('tr').forEach((row) => {
      const id = Number(row.id?.split('-')[1]) || ''; // Retrieve row id or set id to empty string if not provided

      // Retrieve hf name, TA name and type dropdown
      const nameInput = row.querySelector('.name-input');
      const taInput = row.querySelector('.ta-input');
      const typeDropdown = row.querySelector('.type-dropdown');

      if (nameInput && typeDropdown && taInput) {
        // Remove any leading/trailing spaces
        const hfName = nameInput.value.trim();  
        const taName = taInput.value.trim();
        const sectorType = typeDropdown.value;

        // Reset any previous custom validity messages
        nameInput.setCustomValidity(''); 
        taInput.setCustomValidity('');

        // Add event listener to clear validity messages on user input
        nameInput.addEventListener('input', () => {
          nameInput.setCustomValidity('');
        });

        taInput.addEventListener('input', () => {
          taInput.setCustomValidity('');
        });

        // Check hf name and sector type values
        if (!hfName || !sectorType) {
          if (!hfName) {
            nameInput.setCustomValidity('Health Facility Name cannot be empty'); // Set a custom validity message
            nameInput.reportValidity(); // Trigger validity message
          }

          if (!sectorType) {
            typeDropdown.reportValidity(); // Trigger validity message 
          }

          valuesMissing = true; // Set values missing to true

        } else {
          if (row.dataset.added === "true") {
            if (!taName) {
              taInput.setCustomValidity('TA Name cannot be empty'); // Set a custom validity message
              taInput.reportValidity(); // Trigger validity message
              valuesMissing = true; // Set values missing to true
            } else {
              // Only push to the respective array if ta name is filled/valid
              addedRows.push({ region, district, hfName, sectorType, taName });
            }

          } else if (row.dataset.edited === "true") {
            editedRows.push({ id, hfName, sectorType, taName });
          }
        }
      }

      // Check if the row is removed (has a deleted class)
      if (row.classList.contains('deleted')) {
        deletedRows.push(id);
      }
    });

    if (valuesMissing) {
      console.log("Values missing");
      return; // Exit early if values are missing
    }
    
    console.log("Added Rows:", addedRows);
    console.log("Edited Rows:", editedRows);
    console.log("Deleted Rows:", deletedRows);
    
    if (addedRows.length === 0 && editedRows.length === 0 && deletedRows.length === 0) {
      console.log("No changes to save");
      showErrorAlert("No changes to save");
      return; // Exit early if there are no changes
    }

    /* Push the AJAX requests to the promises array so we can wait for all requests to complete before proceeding.
      This allows handling of multiple AJAX requests simultaneously and ensures we can check all responses 
      once all the operations (e.g., addition, editing, deletion) are finished. */

    const promises = [];

    if (addedRows.length > 0) {
      promises.push(
        $.ajax({
          url: addURL,
          type: 'POST',
          data: { addedFacilities: addedRows },
          dataType: 'json',
          success: function(response) {
            console.log("Addition response", response);
            allResponses.additionResponse = response;
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        })
      );
    } else {
      allResponses.additionResponse = { success: true }; // If no rows, mark as successful by default
    }

    if (editedRows.length > 0) {
      promises.push(
        $.ajax({
          url: editURL,
          type: 'POST',
          data: { updatedFacilities: editedRows },
          dataType: 'json',
          success: function(response) {
            console.log("Edit response", response);
            allResponses.editResponse = response;
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        })
      );
    } else {
      allResponses.editResponse = { success: true }; // If no rows, mark as successful by default
    }

    if (deletedRows.length > 0) {
      promises.push(
        $.ajax({
          url: deleteURL,
          type: 'POST',
          data: { deletedFacilities: deletedRows },
          dataType: 'json',
          success: function(response) {
            console.log("Deletion response", response);
            allResponses.deletionResponse = response;
          },
          error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
          }
        })
      );
    } else {
      allResponses.deletionResponse = { success: true }; // If no rows, mark as successful by default
    }

    // Wait for all AJAX calls to complete
    Promise.all(promises)
          .then(() => {
            checkAllResponses(regionElement);
          })
          .catch((error) => {
            console.log(error);
          });
  }

  function checkAllResponses (regionElement) {
    const { additionResponse, editResponse, deletionResponse } = allResponses;

    // Check if all responses have been received
    if (additionResponse && editResponse && deletionResponse) {
      if (additionResponse.success && editResponse.success && deletionResponse.success) {
        // If all are successful, display success message and reload the page to show the changes
        showSuccessAlert("All changes were saved successfully", 3000);
        setTimeout(function() {
            location.reload();
        }, 3000);

        
      } else {
        // TODO: Possibly find a better way to handle error messages
        let errorMessages = []; // For storing error messages

        if (additionResponse.message) errorMessages.push(additionResponse.message);
        if (editResponse.message) errorMessages.push(editResponse.message);
        if (deletionResponse.message) errorMessages.push(deletionResponse.message);

        if (errorMessages.length > 0) {
          showErrorAlert(errorMessages.join('\n'), 5000); // Show a single alert with multiple error messages
        }
      }
    } else {
      console.log("Some responses are still undefined.");
    }
  }

//------------DOCUMENT READY FUNCTION

  $(document).ready(function() {
    // Add event listener to handle button clicks
    document.addEventListener('click', (e) => {

      // Handle edit button click
      if (e.target.classList.contains('edit-btn')) {
        const row = e.target.closest('tr'); // Find the specific row that was clicked

        if (!row) return; // Ignore clicks outside rows
        if (row.dataset.added) return; // Ignore click because the fields are already editable

        if (row.dataset.edited || e.target.textContent === "UNDO EDIT") {
          undoEdit(row);
        } else {
          makeCellsEditable(row);
        }
      }

      // Handle remove button click
      if (e.target.classList.contains('remove-btn')) {
        const row = e.target.closest('tr'); // Find the specific row that was clicked
        if (!row) return; // Ignore clicks outside rows

        if (row.classList.contains('deleted')) {
          e.target.textContent = 'REMOVE'; // Change button text back
          undoRemove(row);
        } else {
          e.target.textContent = 'UNDO REMOVE'; // Change button text
          removeRow(row);
        }
      }

      // Handle add facility button click
      if (e.target.classList.contains('add-button')) {
        // Find the specific table where the add facility button was clicked
        const table =  e.target.closest('table');
        const tbody = table.querySelector("tbody");
        
        addRow(tbody);
      }

      // Handle save changes button click
      if (e.target.classList.contains('save-button')) {
        const regionElement =  e.target.closest(".region");

        // Find the specific table where the add facility button was clicked
        const table =  e.target.closest('table');
        const tbody = table.querySelector("tbody");
        
        saveChanges(regionElement, tbody);
      }
    });

  });
  