<link href="<?php echo URL; ?>css/user_management.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="main-container">
  <div class="secondary-container">
    <!-- Header Section -->
    <div class="page-header" style="text-align: center; margin-bottom: 30px; padding-top: 10px;">
      <h1 style="color: #05545a; font-size: 28px; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; gap: 12px;">
        <i class="fas fa-users"></i> User Management
      </h1>
      <p class="page-subtitle" style="color: #20253a; font-size: 15px; opacity: 0.7;">
        Manage system users and their permissions
      </p>
    </div>

    <!-- Action Cards Container -->
    <div class="action-cards-container" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
      <!-- 1. Add Single User Card -->
      <div class="action-card card-green" style="background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); padding: 20px; text-align: center; transition: all 0.2s ease; display: flex; flex-direction: column; align-items: center; height: 220px; border-top: 3px solid #05545a;">
        <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 22px; background: #d5f4f7; color: #05545a;">
          <i class="fas fa-user-plus"></i>
        </div>
        <div class="card-content" style="flex: 1; display: flex; flex-direction: column; width: 100%; align-items: center;">
          <h3 style="color: #20253a; font-size: 16px; margin-bottom: 8px; font-weight: 600; text-align: center;">Add Single User</h3>
          <p style="color: #20253a; opacity: 0.7; margin-bottom: 15px; font-size: 13px; line-height: 1.4; text-align: center;">Add one user at a time</p>
          <button class="btn-action" onclick="showModal()" style="background: #05545a; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; max-width: 120px; margin-top: auto;">
            <i class="fas fa-plus"></i> Add
          </button>
        </div>
      </div>

      <!-- 2. Bulk Upload Card -->
      <div class="action-card card-teal" style="background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); padding: 20px; text-align: center; transition: all 0.2s ease; display: flex; flex-direction: column; align-items: center; height: 220px; border-top: 3px solid #05545a;">
        <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 22px; background: #d5f4f7; color: #05545a;">
          <i class="fas fa-upload"></i>
        </div>
        <div class="card-content" style="flex: 1; display: flex; flex-direction: column; width: 100%; align-items: center;">
          <h3 style="color: #20253a; font-size: 16px; margin-bottom: 8px; font-weight: 600; text-align: center;">Bulk Upload</h3>
          <p style="color: #20253a; opacity: 0.7; margin-bottom: 15px; font-size: 13px; line-height: 1.4; text-align: center;">Upload CSV with users</p>
          <form id="upload_form" method="POST" enctype="multipart/form-data" class="upload-form" style="width: 100%; margin-top: auto;">
            <div class="file-input-wrapper" style="margin-bottom: 10px;">
              <label for="multiple_users_template" class="file-label" style="display: flex; align-items: center; justify-content: center; gap: 8px; padding: 8px 12px; background: #d5f4f7; border: 2px dashed #05545a; border-radius: 6px; cursor: pointer; transition: all 0.2s ease; color: #05545a; font-size: 13px; font-weight: 500; margin-bottom: 8px;">
                <i class="fas fa-file-csv"></i>
                <span>Choose File</span>
              </label>
              <input type="file" name="multiple_users_template" id="multiple_users_template" 
                     accept=".csv" class="file-input" style="display: none;">
              <span class="file-name" id="file-name" style="display: block; font-size: 11px; color: #20253a; opacity: 0.7; margin-top: 4px; text-align: center;">No file selected</span>
            </div>
            <button type="submit" class="btn-upload" style="background: #05545a; color: white; border: none; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%;">
              <i class="fas fa-upload"></i> Upload
            </button>
          </form>
        </div>
      </div>

      <!-- 3. Download Template Card -->
      <div class="action-card card-blue" style="background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); padding: 20px; text-align: center; transition: all 0.2s ease; display: flex; flex-direction: column; align-items: center; height: 220px; border-top: 3px solid #20253a;">
        <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 22px; background: #ecfafb; color: #20253a;">
          <i class="fas fa-download"></i>
        </div>
        <div class="card-content" style="flex: 1; display: flex; flex-direction: column; width: 100%; align-items: center;">
          <h3 style="color: #20253a; font-size: 16px; margin-bottom: 8px; font-weight: 600; text-align: center;">Download Template</h3>
          <p style="color: #20253a; opacity: 0.7; margin-bottom: 15px; font-size: 13px; line-height: 1.4; text-align: center;">For multiple users (CSV)</p>
          <button class="btn-action" onclick="downloadTemplate(event)" style="background: #20253a; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 6px; width: 100%; max-width: 120px; margin-top: auto;">
            <i class="fas fa-file-download"></i> Download
          </button>
        </div>
      </div>
    </div>

    <!-- Error Messages -->
    <div id="error-msg-div" style="width:90%; margin-left:2rem; margin-top:2rem; outline:none; box-shadow:0 0 3px 2px red; display:none;">
        <p id="error_msg_upload" style="padding:1rem; text-align:left;"></p>
    </div>

    <!-- Users Table Card -->
    <div class="table-container" style="background: white; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); overflow: hidden; margin-top: 10px;">
      <div class="table-header" style="padding: 15px 20px; background: #05545a; color: white; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; display: flex; align-items: center; gap: 8px; font-size: 16px;">
          <i class="fas fa-list"></i> All Users
        </h3>
        <div class="table-info" style="background: rgba(255, 255, 255, 0.2); padding: 4px 10px; border-radius: 16px; font-size: 13px;">
          <span id="user-count"><?php echo count($users); ?> users</span>
        </div>
      </div>
      <div class="table-body" style="padding: 0;">
        <div class="table-responsive" style="overflow-x: auto;">
          <table id="users-table" class="display data-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <thead>
              <tr>
                <th style="background: #ecfafb; padding: 12px 15px; font-weight: 600; color: #20253a; text-align: left; border-bottom: 2px solid #d5f4f7; font-size: 13px;"><i class="fas fa-envelope"></i> Email</th>
                <th style="background: #ecfafb; padding: 12px 15px; font-weight: 600; color: #20253a; text-align: left; border-bottom: 2px solid #d5f4f7; font-size: 13px;"><i class="fas fa-map-marker-alt"></i> Province</th>
                <th style="background: #ecfafb; padding: 12px 15px; font-weight: 600; color: #20253a; text-align: left; border-bottom: 2px solid #d5f4f7; font-size: 13px;"><i class="fas fa-map-pin"></i> District</th>
                <th style="background: #ecfafb; padding: 12px 15px; font-weight: 600; color: #20253a; text-align: left; border-bottom: 2px solid #d5f4f7; font-size: 13px;"><i class="fas fa-user-tag"></i> Role</th>
                <th style="background: #ecfafb; padding: 12px 15px; font-weight: 600; color: #20253a; text-align: left; border-bottom: 2px solid #d5f4f7; font-size: 13px;"><i class="fas fa-cog"></i> Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- Data will be populated by DataTables -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal" id="add-user" style="display:none;">
    <div class="modal-content">
        <span class="span-close-modal" id="span-close-modal">&times;</span>
        <div id="form">
            <h3>ADD NEW USER</h3>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email">
                <p class="error email">Please enter user email</p>
            </div>
            <div>
                <label for="province">Province</label>
                <select id="province">
                    <option value="" disabled selected>--SELECT PROVINCE--</option>
                </select>
                <p class="error province">Please select a province</p>
            </div>
            <div>
                <label for="district">District</label>
                <select id="district">
                    <option value="" disabled selected>--SELECT DISTRICT--</option>
                </select>
                <p class="error district">Please select a district</p>
            </div>
            <div>
                <label for="role">Role</label>
                <select id="role">
                    <option value="" disabled selected>--SELECT ROLE--</option>
                    <option value="program">PROGRAM</option>
                    <option value="province">PROVINCE</option>
                    <option value="district">DISTRICT</option>
                    <option value="admin">ADMIN</option>
                </select>
                <p class="error role">Please select a role</p>
            </div>
            <button class="bt-green" onclick="submitOneUser(event)">SUBMIT</button>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal" id="edit-user-modal" style="display:none;">
    <div class="modal-content">
        <span class="span-close-modal" id="edit-span-close-modal">&times;</span>
        <div id="edit-form">
            <h3>EDIT USER</h3>
            <div>
                <label for="edit-id">ID</label>
                <input type="text" id="edit-id" readonly style="background-color:var(--background-grey)">
            </div>
            <div>
                <label for="edit-email">Email</label>
                <input type="email" id="edit-email">
                <p class="error edit-email">Please enter user email</p>
            </div>
            <div>
                <label for="edit-province">Province</label>
                <select id="edit-province">
                    <option value="" disabled selected>--SELECT PROVINCE--</option>
                </select>
                <p class="error edit-province">Please select a province</p>
            </div>
            <div>
                <label for="edit-district">District</label>
                <select id="edit-district">
                    <option value="" disabled selected>--SELECT DISTRICT--</option>
                </select>
                <p class="error edit-district">Please select a district</p>
            </div>
            <div>
                <label for="edit-role">Role</label>
                <select id="edit-role">
                    <option value="" disabled selected>--SELECT ROLE--</option>
                    <option value="program">PROGRAM</option>
                    <option value="province">PROVINCE</option>
                    <option value="district">DISTRICT</option>
                    <option value="admin">ADMIN</option>
                </select>
                <p class="error edit-role">Please select a role</p>
            </div>
            <button type="button" class="bt-green" onclick="updateUser(event)">UPDATE</button>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal" id="confirm-modal" style="display:none;">
    <div class="modal-content" style="width: 40%; height: auto; min-height: 0; margin: 10% auto;">
        <span class="span-close-modal" style="position: absolute; top: 10px; right: 20px;" onclick="$('#confirm-modal').hide()">&times;</span>
        <div style="padding: 20px; text-align: center;">
            <div style="font-size: 48px; color: #05545a; margin-bottom: 15px;">
                <i class="fas fa-question-circle"></i>
            </div>
            <h4 id="confirm-title" style="color: #20253a; margin-bottom: 10px; font-size: 18px;">Delete User</h4>
            <p id="confirm-message" style="color: #20253a; opacity: 0.8; font-size: 14px; line-height: 1.5; margin-bottom: 20px;"></p>
            <div style="display: flex; justify-content: center; gap: 10px;">
                <button class="btn-cancel" onclick="$('#confirm-modal').hide()" style="background: #20253a; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; min-width: 80px;">Cancel</button>
                <button class="btn-danger" id="confirm-action" style="background: #e60000; color: white; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; min-width: 80px;">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script>
// Debug: Log the URLs to check they're correct
console.log('Province URL:', '<?php echo URL; ?>treatment_summary/populate_Provinces');
console.log('District URL:', '<?php echo URL; ?>treatment_summary/populate_Districts');

const provinceURL = '<?php echo URL; ?>treatment_summary/populate_Provinces';
const districtURL = '<?php echo URL; ?>treatment_summary/populate_Districts';
const addUserURL = '<?php echo URL; ?>user_management/insert_one_user';
const editUserURL = '<?php echo URL; ?>user_management/edit_user';
const uploadURL = '<?php echo URL; ?>user_management/upload_users';
const downloadURL = '<?php echo URL; ?>user_management/download_users_template';
let users = <?php echo json_encode($users); ?>;

// Show Add User Modal
function showModal(){ 
    $('#add-user').show(); 
    $('.error').hide();
    // Clear form when showing modal
    $('#email').val('');
    $('#province').val('');
    $('#district').val('');
    $('#role').val('');
    
    // Make sure provinces are populated when modal opens
    console.log('showModal called - populating provinces');
    populateProvinces();
}

// Populate Provinces - SIMPLIFIED VERSION
function populateProvinces(callback){
    console.log('Calling populateProvinces from URL:', provinceURL);
    
    $.ajax({
        url: provinceURL,
        type: 'GET',
        dataType: 'json',
        success: function(data){
            console.log('Provinces data received:', data);
            
            // Check if data is valid
            if (!data || !Array.isArray(data)) {
                console.error('Invalid provinces data received:', data);
                $('#error_msg_upload').text('Invalid provinces data received from server').show();
                $('#error-msg-div').show();
                return;
            }
            
            // Populate both dropdowns
            const provinceDropdown = $('#province');
            const editProvinceDropdown = $('#edit-province');
            
            // Clear and add default option
            provinceDropdown.empty().append('<option value="" disabled selected>--SELECT PROVINCE--</option>');
            editProvinceDropdown.empty().append('<option value="" disabled selected>--SELECT PROVINCE--</option>');
            
            // Add options
            data.forEach(p=>{
                const provinceName = p.province || p.name || p.value || p;
                provinceDropdown.append(`<option value="${provinceName}">${provinceName}</option>`);
                editProvinceDropdown.append(`<option value="${provinceName}">${provinceName}</option>`);
            });
            
            console.log('Provinces populated successfully');
            
            if(callback) callback();
        },
        error: function(jqXHR, textStatus, errorThrown){
            console.error('Error loading provinces:', {
                status: textStatus,
                error: errorThrown,
                responseText: jqXHR.responseText,
                statusCode: jqXHR.status
            });
            
            let errorMsg = 'Failed to load provinces. Please try again.';
            
            // Provide more specific error messages
            if (jqXHR.status === 404) {
                errorMsg = 'Province data endpoint not found (404). Check the URL.';
            } else if (jqXHR.status === 500) {
                errorMsg = 'Server error when loading provinces.';
            } else if (textStatus === 'parsererror') {
                errorMsg = 'Invalid JSON response from server.';
            }
            
            $('#error_msg_upload').text(errorMsg).show();
            $('#error-msg-div').show();
        }
    });
}

// Populate Districts
function populateDistricts(provinceId, districtDropdownId, selectedDistrict = null){
    const province = $(provinceId).val();
    const districtDropdown = $(districtDropdownId);
    
    if(!province) {
        districtDropdown.empty().append('<option value="" disabled selected>--SELECT DISTRICT--</option>');
        return;
    }
    
    console.log('Populating districts for province:', province);
    
    $.ajax({
        url: districtURL,
        type: 'POST',
        data: { selectedProvince: province },
        dataType: 'json',
        success: function(data){
            console.log('Districts data received:', data);
            
            districtDropdown.empty().append('<option value="" disabled selected>--SELECT DISTRICT--</option>');
            
            if (data && Array.isArray(data)) {
                data.forEach(d=> {
                    const districtName = d.district || d.name || d.value || d;
                    districtDropdown.append(`<option value="${districtName}">${districtName}</option>`);
                });
                
                if(selectedDistrict) districtDropdown.val(selectedDistrict);
            }
        },
        error: function(jqXHR, textStatus, errorThrown){
            console.error('Error loading districts:', textStatus, errorThrown);
            districtDropdown.empty().append('<option value="" disabled selected>--SELECT DISTRICT--</option>');
            $('#error_msg_upload').text('Failed to load districts for ' + province).show();
            $('#error-msg-div').show();
        }
    });
}

// Add single user
function submitOneUser(e){
    e.preventDefault();
    const email = $('#email').val().trim();
    const province = $('#province').val();
    const district = $('#district').val();
    const role = $('#role').val();
    $('.error').hide();
    if(!email){ $('.email').show(); return; }
    if(!role){ $('.role').show(); return; }
    if(role.toLowerCase()==='province' && !province){ $('.province').show(); return; }
    if(role.toLowerCase()==='district' && !district){ $('.district').show(); return; }

    $.post(addUserURL, { email, province, district, role }, function(data){
        if(data.status==='success' || data.status==='partial'){
            location.reload();
        } else {
            $('#error_msg_upload').text(data.message || data).show();
            $('#error-msg-div').show();
        }
    }, 'json').fail(xhr=>{
        $('#error_msg_upload').text('Error: '+xhr.statusText).show();
        $('#error-msg-div').show();
    });
}

// Edit user
function editUser(element){
    const user = JSON.parse(element.getAttribute('data-user'));
    console.log('Editing user:', user);
    $('#edit-id').val(user.id);
    $('#edit-email').val(user.email);
    $('#edit-role').val(user.role);

    // Populate provinces first, then set the value and populate districts
    populateProvinces(function(){
        if (user.ou_province) {
            $('#edit-province').val(user.ou_province);
            // Populate districts for the selected province
            populateDistricts('#edit-province', '#edit-district', user.ou_district || '');
        } else {
            $('#edit-province').val('');
            $('#edit-district').empty().append('<option value="" disabled selected>--SELECT DISTRICT--</option>');
        }
    });

    $('.error').hide();
    $('#edit-user-modal').show();
}

// Update user
function updateUser(e){
    e.preventDefault();
    let id = $('#edit-id').val();
    let email = $('#edit-email').val().trim();
    let province = $('#edit-province').val() || '';
    let district = $('#edit-district').val() || '';
    let role = $('#edit-role').val().trim().toLowerCase();

    $('.error').hide();
    if(!email){ $('.edit-email').show(); return; }
    if(!role){ $('.edit-role').show(); return; }
    if(role==='province' && !province){ $('.edit-province').show(); return; }
    if(role==='district' && !district){ $('.edit-district').show(); return; }
    if(['admin','program'].includes(role)){ province=''; district=''; }

    $.ajax({
        url: editUserURL,
        type: 'POST',
        data: { id, email, province, district, role },
        dataType: 'json',
        success: function(data){
            console.log(data);
            if(data.status === 'success' || data.status === 'partial'){
                location.reload();
            } else {
                $('#error_msg_upload').text(data.message || 'Update failed').show();
                $('#error-msg-div').show();
            }
        },
        error: function(xhr){
            $('#error_msg_upload').text('Error: '+xhr.statusText).show();
            $('#error-msg-div').show();
        }
    });
}

// Download template
function downloadTemplate(e){
    e.preventDefault();
    window.location.href = downloadURL;
}

// Upload multiple users
$('#upload_form').on('submit', function(e){
    e.preventDefault();
    console.log('Upload form submit triggered');

    let formData = new FormData(this);

    console.log('FormData entries:');
    for (var pair of formData.entries()) {
        console.log(pair[0]+ ': ' + pair[1]);
    }

    $.ajax({
        url: uploadURL,
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json',
        success: function(data){
            console.log('Upload success:', data);
            if(Array.isArray(data) || data.status==='success' || data.status==='partial'){
                location.reload();
            } else {
                $('#error_msg_upload').text(data.message || data).show();
                $('#error-msg-div').show();
            }
        },
        error: function(xhr){
            console.log('Upload error:', xhr);
            $('#error_msg_upload').text('Upload failed: '+xhr.statusText).show();
            $('#error-msg-div').show();
        }
    });
});

// Delete user with confirmation modal
function deleteUser(id, email) {
    $('#confirm-title').text('Delete User');
    $('#confirm-message').html(`Are you sure you want to delete user <strong>${email}</strong>?<br>This action cannot be undone.`);
    
    $('#confirm-action').off('click').on('click', function(){
        $.ajax({
            url: '<?php echo URL; ?>user_management/delete_user',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                console.log('Delete response:', response);
                if(response.status === 'success' || response.status === 'partial' || response === 'success'){
                    location.reload();
                } else {
                    const errorMsg = response.message || response;
                    $('#error_msg_upload').text(errorMsg).show();
                    $('#error-msg-div').show();
                    $('#confirm-modal').hide();
                }
            },
            error: function(xhr){
                $('#error_msg_upload').text('Delete failed: ' + xhr.statusText).show();
                $('#error-msg-div').show();
                $('#confirm-modal').hide();
            }
        });
    });
    
    $('#confirm-modal').show();
}

$(document).ready(function(){
    console.log('Document ready, initializing page...');
    
    // Initialize provinces on page load
    populateProvinces();
    
    // Set up province change events
    $('#province').change(function(){
        console.log('Province changed to:', $(this).val());
        populateDistricts('#province','#district');
    });
    
    $('#edit-province').change(function(){
        console.log('Edit province changed to:', $(this).val());
        populateDistricts('#edit-province','#edit-district');
    });
    
    // Modal close events
    $('#span-close-modal').click(function(){
        $('#add-user').hide();
    });
    
    $('#edit-span-close-modal').click(function(){
        $('#edit-user-modal').hide();
    });
    
    // File input change handler
    $('#multiple_users_template').change(function(){
        const fileName = $(this).val().split('\\').pop();
        $('#file-name').text(fileName || 'No file selected');
    });
    
    // Close modals when clicking outside
    $(window).click(function(event) {
        if ($(event.target).hasClass('modal')) {
            $('.modal').hide();
        }
    });

    // Initialize DataTable
    const table = $('#users-table').DataTable({
        data: users,
        columns: [
            { 
                data: 'email',
                render: function(data) {
                    return `<div style="display: flex; align-items: center;">
                                <i class="fas fa-envelope" style="color: #05545a; margin-right: 8px; font-size: 14px;"></i>
                                <span>${data}</span>
                            </div>`;
                }
            },
            { 
                data: 'ou_province',
                defaultContent: '',
                render: function(data) {
                    return data ? `<div style="display: flex; align-items: center;">
                                    <i class="fas fa-map-marker-alt" style="color: #05545a; margin-right: 8px; font-size: 14px;"></i>
                                    <span>${data}</span>
                                </div>` : '<span style="color: #20253a; opacity: 0.5; font-size: 12px;">Not set</span>';
                }
            },
            { 
                data: 'ou_district',
                defaultContent: '',
                render: function(data) {
                    return data ? `<div style="display: flex; align-items: center;">
                                    <i class="fas fa-map-pin" style="color: #05545a; margin-right: 8px; font-size: 14px;"></i>
                                    <span>${data}</span>
                                </div>` : '<span style="color: #20253a; opacity: 0.5; font-size: 12px;">Not set</span>';
                }
            },
            { 
                data: 'role',
                render: function(data) {
                    const badgeStyle = data.toLowerCase() === 'admin' ? 'background: #20253a; color: white;' :
                                    data.toLowerCase() === 'province' ? 'background: #05545a; color: white;' :
                                    data.toLowerCase() === 'district' ? 'background: #0a7c8a; color: white;' : 
                                    'background: #5cb85c; color: white;';
                    return `<span style="display: inline-block; padding: 4px 10px; border-radius: 16px; font-size: 11px; font-weight: 600; text-transform: uppercase; ${badgeStyle}">
                                ${data.toUpperCase()}
                            </span>`;
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data) {
                    const userJson = JSON.stringify(data).replace(/'/g, "&apos;");
                    return `<div style="display: flex; gap: 8px;">
                                <span style="cursor: pointer; font-size: 14px; width: 30px; height: 30px; border-radius: 5px; display: inline-flex; align-items: center; justify-content: center; color: #05545a; background: #d5f4f7; transition: all 0.2s;" 
                                    title="Edit user" data-user='${userJson}' onclick="editUser(this)" onmouseover="this.style.background='#c4eef2'" onmouseout="this.style.background='#d5f4f7'">
                                    <i class="fas fa-edit"></i>
                                </span>
                                <span style="cursor: pointer; font-size: 14px; width: 30px; height: 30px; border-radius: 5px; display: inline-flex; align-items: center; justify-content: center; color: #e60000; background: #ffe6e6; transition: all 0.2s;" 
                                    title="Delete user" onclick="deleteUser('${data.id}', '${data.email.replace(/'/g, "\\'")}')" onmouseover="this.style.background='#ffd6d6'" onmouseout="this.style.background='#ffe6e6'">
                                    <i class="fas fa-trash-alt"></i>
                                </span>
                            </div>`;
                }
            }
        ],
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
        language: {
            search: "Search users:",
            lengthMenu: "Show _MENU_ users per page",
            info: "Showing _START_ to _END_ of _TOTAL_ users",
            infoEmpty: "No users available",
            infoFiltered: "(filtered from _MAX_ total users)"
        },
        initComplete: function() {
            const count = table.data().count();
            $('#user-count').text(`${count} user${count !== 1 ? 's' : ''}`);
        }
    });
    
    console.log('Page initialization complete');
});
</script>