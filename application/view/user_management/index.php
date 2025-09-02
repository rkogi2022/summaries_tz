<link href="<?php echo URL; ?>css/user_management.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">

<div class="main-container">
  <div class="secondary-container">
    <div style="margin-bottom:5rem">
        <button class="bt-green" style="float:left; margin-bottom:3rem;" onclick="showModal()">Add User <br> (for one user)</button>
        <button class="bt-purple" style="float:left; margin-bottom:3rem;" onclick="downloadTemplate(event)">Download Template <br>(for multiple users)</button>

        <form id="upload_form" style="float:left;" method="POST" enctype="multipart/form-data">
            <label for="multiple_users_template"><b>Upload Filled CSV Template:</b></label>
            <div>
                <input type="file" name="multiple_users_template" id="multiple_users_template" style="height:2rem;">
                <button type="submit" class="bt-blue" style="padding:5px 7px;">Upload</button>
            </div>
        </form>
    </div>

    <!-- Error Messages -->
    <div id="error-msg-div" style="width:90%; margin-left:2rem; margin-top:2rem; outline:none; box-shadow:0 0 3px 2px red; display:none;">
        <p id="error_msg_upload" style="padding:1rem; text-align:left;"></p>
    </div>

    <table id="users-table" class="display" style="margin-top:2rem;">
        <thead>
            <tr>
                <th>Email</th>
                <th>Province</th>
                <th>District</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal" id="add-user">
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

<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script>
const provinceURL = '<?php echo URL; ?>treatment_summary/populate_Provinces';
const districtURL = '<?php echo URL; ?>treatment_summary/populate_Districts';
const addUserURL = '<?php echo URL; ?>user_management/insert_one_user';
const editUserURL = '<?php echo URL; ?>user_management/edit_user';
const uploadURL = '<?php echo URL; ?>user_management/upload_users';
const downloadURL = '<?php echo URL; ?>user_management/download_users_template';
let users = <?php echo json_encode($users); ?>;

// Show Add User Modal
function showModal(){ $('#add-user').show(); }

// Populate Provinces
function populateProvinces(callback){
    $.getJSON(provinceURL, function(data){
        const provinceDropdown = $('#province');
        const editProvinceDropdown = $('#edit-province');
        provinceDropdown.empty().append('<option value="" disabled selected>--SELECT PROVINCE--</option>');
        editProvinceDropdown.empty().append('<option value="" disabled selected>--SELECT PROVINCE--</option>');
        data.forEach(p=>{
            provinceDropdown.append(`<option value="${p.province}">${p.province}</option>`);
            editProvinceDropdown.append(`<option value="${p.province}">${p.province}</option>`);
        });
        if(callback) callback();
    });
}

// Populate Districts
function populateDistricts(provinceId, districtDropdownId, selectedDistrict = null){
    const province = $(provinceId).val();
    const districtDropdown = $(districtDropdownId);
    districtDropdown.empty().append('<option value="" disabled selected>--SELECT DISTRICT--</option>');
    if(!province) return;
    $.post(districtURL, { selectedProvince: province }, function(data){
        data.forEach(d=> districtDropdown.append(`<option value="${d.district}">${d.district}</option>`));
        if(selectedDistrict) districtDropdown.val(selectedDistrict);
    }, 'json');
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
        if(data.status==='success'){
            location.reload();
        } else {
            $('#error_msg_upload').text(data.message || data).show();
        }
    }, 'json').fail(xhr=>{
        $('#error_msg_upload').text('Error: '+xhr.statusText).show();
    });
}

// Edit user
function editUser(element){
    const user = JSON.parse(element.getAttribute('data-user'));
    console.log('Editing user:', user);
    $('#edit-id').val(user.id);
    $('#edit-email').val(user.email);
    $('#edit-role').val(user.role);

    populateProvinces(function(){
        $('#edit-province').val(user.ou_province || '');
        populateDistricts('#edit-province', '#edit-district', user.ou_district || '');
    });

    $('#edit-user-modal').show();
}

// Update user
function updateUser(e){
    e.preventDefault();
    console.log('ID being sent:', $('#edit-id').val());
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
            console.log(data); // <-- Add this line to debug the response
            if(data.status === 'success'){
                location.reload();
            } else {
                $('#error_msg_upload').text(data.message || 'Update failed').show();
            }
        },
        error: function(xhr){
            $('#error_msg_upload').text('Error: '+xhr.statusText).show();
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

    // Declare formData before using it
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
            if(Array.isArray(data) || data.status==='success'){
                location.reload();
            } else {
                $('#error_msg_upload').text(data.message || data).show();
            }
        },
        error: function(xhr){
            console.log('Upload error:', xhr);
            $('#error_msg_upload').text('Upload failed: '+xhr.statusText).show();
        }
    });
});


$(document).ready(function(){
    populateProvinces();
    $('#province').change(()=> populateDistricts('#province','#district'));
    $('#edit-province').change(()=> populateDistricts('#edit-province','#edit-district'));
    $('#span-close-modal').click(()=> $('#add-user').hide());
    $('#edit-span-close-modal').click(()=> $('#edit-user-modal').hide());

    $('#users-table').DataTable({
        data: users,
        columns: [
            { data: 'email' },
            { data: 'ou_province', defaultContent:'' },
            { data: 'ou_district', defaultContent:'' },
            { data: 'role' },
            {
                data:null,
                render:function(d){
                    const userJson = JSON.stringify(d);
                    return `<span class="material-symbols-outlined edit" title="Edit" data-user='${userJson}' onclick="editUser(this)">edit</span>
                            <span class="material-symbols-outlined delete" title="Delete" onclick="deleteUser('${d.id}')">delete</span>`;
                }
            }
        ]
    });
});
// Delete user
function deleteUser(id) {
    if (!confirm('Are you sure you want to delete this user?')) return;

    $.ajax({
        url: '<?php echo URL; ?>user_management/delete_user',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            console.log('Delete response:', response);
            // Show message (optional)
            alert(response); // or use your error_msg_upload div
            // Reload table after deletion
            location.reload();
        },
        error: function(xhr){
            console.log('Delete error:', xhr);
            $('#error_msg_upload').text('Delete failed: ' + xhr.statusText).show();
        }
    });
}

</script>
