<link href="<?php echo URL; ?>css/user_management.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
  

<div class="main-container">
  <div class="secondary-container">
    <div style="margin-bottom:5rem">
        <button class="bt-green" style="float:left; margin-bottom:3rem;" onclick="showModal()">Add User <br> (for one user)</button>
        <button class="bt-purple" id="multi" style="float:left; margin-bottom:3rem;" onclick="multisubmit()">Download Template <br>(for multiple users)</button>
        <form style="float:left ;" id="upload_form"  method="POST" enctype="multipart/form-data">
            <label for="multiple_users_template"><b>Upload Filled CSV Template:</b></label>
            <div>
            <input type="file" placeholder="Insert file here" name="multiple_users_template" id="multiple_users_template" style="height:2rem;">
            <button type="submit" style=" padding:5px 7px" class="bt-blue" id="upload_file">Upload</button>
            </div>
        </form>
    </div>
     <!-- error messages -->
     <div id="error-msg-div"style="width:90%; margin-left:2rem; margin-top:2rem; outline:none; box-shadow: 0 0 3px 2px red; display:none;">
            <p id="error_msg_upload" style="padding:1rem; align-text:left;"></p>
        </div>
    
    <table id="users-table" class="display" style="margin-top:2rem;">
        <thead>
            <tr>
                <!-- <th>Id</th> -->
                <th>Email</th>
                <th>Region</th>
                <th>Council</th>
                <th>Role</th>
                <th>Edit</th>
            </tr>
        </thead>
    </table>

      
   </div>
</div>

<!-- modal  -->
<div class="modal" id="add-user">
    <div class="modal-content">
        <span class="span-close-modal" id="span-close-modal">&times;</span>
        <div id='form' >
            <h3>ADD NEW USER</h3>
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" id="email">
                <p class="error email"> Please enter user email</p>
            </div>
            <div>
                <label for="region">Region</label>
                <select name="region" id="region">
                    <option value="" disabled selected>--SELECT REGION --</option>
                    <option value="NORTHERN">NORTHERN</option>
                    <option value="SOUTHERN">SOUTHERN</option>
                    <option value="CENTRAL">CENTRAL</option>
                    <option value="NULL">NONE</option>
                </select>
                <p class="error region"> Please select a region</p>
            </div>
            <div>
                <label for="council">Council</label>
                <select name="council" id="council">
                    <option value="" disabled selected>--SELECT COUNCIL --</option>
                </select>
                <p class="error council"> Please select a council</p>
            </div>
            <div>
                <label for="role">Role</label>
                <select name="role" id="role">
                    <option value="" disabled selected>--SELECT ROLE --</option>
                    <option value="program">PROGRAM</option>
                    <option value="region">REGION</option>
                    <option value="council">COUNCIL</option>
                    <option value="admin">ADMIN</option>
                </select>
                <p class="error role"> Please select a role</p>
            </div>
            <button  class="bt-green"  onclick="submitOneUser(event)">SUBMIT</button>
        </div>
    </div>
</div>

<!-- edit modal -->
<div class="modal" id="edit-user-modal" style="display:none">
    <div class="modal-content">
        <span class="span-close-modal" id="edit-span-close-modal">&times;</span>
        <div id='edit-form'>
            <h3>EDIT USER</h3>
            <div>
                <label for="edit-email">ID</label>
                <input type="text" name="edit-id" id="edit-id" readonly style="background-color:var(--background-grey)">                
            </div>
            <div>
                <label for="edit-email">Email</label>
                <input type="email" name="edit-email" id="edit-email">
                <p class="error edit-email"> Please enter user email</p>
            </div>
            <div>
                <label for="edit-region">Region</label>
                <select name="edit-region" id="edit-region">
                    <option value="" disabled selected>--SELECT REGION --</option>
                    <option value="NORTHERN">NORTHERN</option>
                    <option value="SOUTHERN">SOUTHERN</option>
                    <option value="CENTRAL">CENTRAL</option>
                    <option value="null">NONE</option>
                </select>
                <p class="error edit-region"> Please select a region</p>
            </div>
            <div>
                <label for="edit-council">Council</label>
                <select name="edit-council"  id="edit-council">
                    <option value="" disabled selected>--SELECT COUNCIL --</option>
                </select>
                <p class="error edit-council"> Please select a council</p>
            </div>
            <div>
                <label for="edit-role">Role</label>
                <select name="edit-role" id="edit-role" >
                    <option value="" disabled selected>--SELECT ROLE --</option>
                    <option value="program">PROGRAM</option>
                    <option value="region">REGION</option>
                    <option value="council">COUNCIL</option>
                    <option value="admin">ADMIN</option>
                </select>
                <p class="error edit-role"> Please select a role</p>
            </div>
            <button class="bt-green" onclick="updateUser(event)">UPDATE</button>
        </div>
    </div>
</div>

<div class="modal" id="edit-user-modal" style="display:none">
    <div class="modal-content">
       <div>
        <p>Confirm action</p>
        <div>
            <p>delete user <span id='delete-email'>email</span></p>
        </div>
       </div>
    </div>
</div>

<!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>   

<script>
     var councilURL = '<?php echo URL; ?>treatment_summary/populate_Councils';
     var addUserURL = '<?php echo URL; ?>user_management/insert_one_user';
     var editUserURL = '<?php echo URL; ?>user_management/edit_user';
     var users=<?php echo json_encode($users); ?>;

     function showModal(){
        $('#add-user').show(); 
    }

    function councilToPrettyFormat(data){
        if (typeof data === 'string' && data.startsWith('[') && data.endsWith(']')) {
                        try {
                            data = JSON.parse(data); // Parse the JSON string into an array
                        } catch (e) {
                            console.error('Failed to parse JSON:', e);
                            return data; // Return as-is if parsing fails
                        }
                    }
                    
                    if (Array.isArray(data)) {
                        return data.join(", "); // Join array elements with commas
                    }

                    return data; // If it's not an array, return as-is
    } 
        
    
    function populateCouncilsEdit(){
        // in case during edit, the user region is edited, repopulate the council select input with councils in the newly selected region
        var regionDropdown = document.getElementById('edit-region');
        var councilDropdown = document.getElementById('edit-council');
        var selectedRegion = regionDropdown.value;
        $.ajax({
            url: councilURL,
            type: 'POST',
            data: { selectedRegion },
            dataType: 'json',
            success: function(data) {
                councilDropdown.innerHTML = ''; 
                const optionDef = document.createElement("option");
                optionDef.text = '--SELECT COUNCIL--';
                optionDef.value = '';
                optionDef.selected =true;
                optionDef.disabled =true;
                councilDropdown.add(optionDef);
                data.forEach(function(council) {
                    const option = document.createElement("option");
                    option.text = council.council;
                    option.value = council.council;
                    councilDropdown.add(option);
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
                console.log('Server Response:', jqXHR.responseText);
            }
            });
    }
     function editUser(element) {
        // Get the user data from the data attribute
        const user = JSON.parse(element.getAttribute('data-user'));
        
        let council = councilToPrettyFormat(user.council)
        document.getElementById('edit-id').value = user.id;
        document.getElementById('edit-email').value = user.email;
        document.getElementById('edit-region').value = user.region;
        document.getElementById('edit-council').value = council;
        document.getElementById('edit-role').value = user.role;
        var regionDropdown = document.getElementById('edit-region');
        var councilDropdown = document.getElementById('edit-council');
        var roleDropdown = document.getElementById('edit-role');
        var selectedRegion = regionDropdown.value;
        $('#edit-region').on('change', populateCouncilsEdit);
        $.ajax({
            url: councilURL,
            type: 'POST',
            data: { selectedRegion },
            dataType: 'json',
            success: function(data) {
                console.log(data);
                councilDropdown.innerHTML = ''; 
                const optionDef = document.createElement("option");
                optionDef.text = council;
                optionDef.value = council;
                optionDef.selected =true;
                councilDropdown.add(optionDef);
                data.forEach(function(council) {
                    const option = document.createElement("option");
                    option.text = council.council;
                    option.value = council.council;
                    councilDropdown.add(option);
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
                console.log('Server Response:', jqXHR.responseText);
            }
            });
        document.getElementById('edit-user-modal').style.display = 'block';
        //NOTE: The button that is clicked to trigger edit is in document.ready function
      }

      function deleteUser(userId){
        console.log(userId);
        
        $.ajax({
                url: '<?php echo URL; ?>user_management/delete_user',
                type: 'POST',
                data: {id:userId},
                dataType: 'json',
                success: function(response) {
                                    
                   console.log(response);
                   if (!response.toLowerCase().includes('error')){
                    event.preventDefault();
                    var url = '<?php echo URL; ?>user_management/index';
                    window.location.href = url;
                            
               } else{
                    $('#error_msg_upload').text('Failed to delete data');
                    $('#error-msg-div').show()
                    
               }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                        console.error('AJAX Error:', textStatus, errorThrown);
                        console.log('Server Response:', jqXHR.responseText);
                    }

            })
      }

    let table = new DataTable('#users-table', {
        data: users,
        columns: [
            //{ data: 'id' },
            { data: 'email' }, 
            { data: 'ou_region' },
            { data: 'ou_council', 
                render: function (data, type, row) {
                    if (typeof data === 'string' && data.startsWith('[') && data.endsWith(']')) {
                        try {
                            data = JSON.parse(data); // Parse the JSON string into an array
                        } catch (e) {
                            console.error('Failed to parse JSON:', e);
                            return data; // Return as-is if parsing fails
                        }
                    }
                    
                    if (Array.isArray(data)) {
                        return data.join(", "); // Join array elements with commas
                    }

                    return data; // If it's not an array, return as-is
                } 
            }, 
            { data: 'role' },
            {
                data: null,
                render: function(data, type, row) {
                    // Create a user object
                    var user = {
                        id: data.id,
                        region: data.ou_region,
                        council: data.ou_council,
                        role: data.role,
                        email: data.email
                    };

                    // Convert the user object to a JSON string
                    var userJson = JSON.stringify(user);

                    return `
                        <span class="material-symbols-outlined edit" title="Edit" data-toggle="tooltip" data-user='${userJson}' onclick="editUser(this)">edit</span>
                        <span class="material-symbols-outlined delete" title="Delete" data-toggle="tooltip" onclick="deleteUser('${data.id}')">delete</span>
                        `;
                }
            }
        ],
    });
    function multisubmit(){
      event.preventDefault();
      var url = '<?php echo URL; ?>user_management/download_users_template';
      window.location.href = url;
    }
   
    function populateCouncils() {
        var regionDropdown = document.getElementById('region');
        var councilDropdown = document.getElementById('council');
        var roleDropdown = document.getElementById('role');
        var selectedRegion = regionDropdown.value;
        councilDropdown.innerHTML = ''; // Clear existing options and add default
        if (selectedRegion == 'null'){
            const optionDef = document.createElement("option");
            optionDef.text = 'NONE';
            optionDef.value = 'null';
            optionDef.selected =true;
            optionDef.disabled =true;
            councilDropdown.add(optionDef);
            roleDropdown.innerHTML = ''; 
            const optionDefault = document.createElement("option");
            optionDefault.text = 'PROGRAM';
            optionDefault.value = 'program';
            optionDefault.selected =true;
            optionDefault.disabled =true;
            roleDropdown.add(optionDefault);
           
        }else{
        
            $.ajax({
            url: councilURL,
            type: 'POST',
            data: { selectedRegion },
            dataType: 'json',
            success: function(data) {
                console.log(data);
                const optionDef = document.createElement("option");
                optionDef.text = '--SELECT COUNCIL--';
                optionDef.value = '';
                optionDef.selected =true;
                optionDef.disabled =true;
                councilDropdown.add(optionDef);
                data.forEach(function(council) {
                    const option = document.createElement("option");
                    option.text = council.council;
                    option.value = council.council;
                    councilDropdown.add(option);
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
                console.log('Server Response:', jqXHR.responseText);
            }
            });
        }
    }

    function submitOneUser(event){
        event.preventDefault();

        let email = document.getElementById('email').value.trim();
        let region = document.getElementById('region').value.trim();
        let council = document.getElementById('council').value.trim();
        let role = document.getElementById('role').value.trim();

        if(email == '') { $('.email').show(); }
        if(region == ''){ $('.region').show(); }
        if(role == '') { $('.role').show(); }

        // only validate council if region is NOT null
        if(region.toLowerCase() != 'null' && council == ''){
            $('.council').show();
        }

        if(email != '' && region != '' && role != '' && (region.toLowerCase() == 'null' || council != '')){
            $.ajax({
                url: addUserURL,
                type: 'POST',
                data: { email, region, council, role },
                dataType: 'json',
                success: function(data) {
                    if (data.includes('successfully')){
                        window.location.href = '<?php echo URL; ?>user_management/index';
                    } else {
                        $('#error_msg_upload').text(data);
                        $('#error-msg-div').show()
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.log('Server Response:', jqXHR.responseText);
                }
            });
        }
    }

    function updateUser(event) {
        event.preventDefault();

        let email = document.getElementById('edit-email').value.trim();
        let region = document.getElementById('edit-region').value.trim();
        let council = document.getElementById('edit-council').value.trim();
        let role = document.getElementById('edit-role').value.trim();

        // --- Frontend Validation ---
        if (email === '') {
            $('.edit-email').show();
        }
        if (region === '') {
            $('.edit-region').show();
        }
        if (role === '') {
            $('.edit-role').show();
        }

        // only require council if region is not "null"
        if (region.toLowerCase() !== 'null' && council === '') {
            $('.edit-council').show();
        }

        // Only proceed if minimum requirements are met
        if (email !== '' && region !== '' && role !== '' && (region.toLowerCase() === 'null' || council !== '')) {

            // convert empty strings to null
            region = region !== '' ? region : null;
            council = council !== '' ? council : null;

            // if region is "null" → force council to null
            if (region && region.toLowerCase() === 'null') {
                region = null;
                council = null;
            }

            $.ajax({
                url: editUserURL,
                type: 'POST',
                data: {
                    id: document.getElementById('edit-id').value,
                    email: email,
                    region: region,
                    council: council,  // send as null if needed
                    role: role
                },
                dataType: 'json',
                success: function(data) {
                    console.log("Server response:", data);

                    if (typeof data === 'string' && data.includes('successfully')) {
                        var url = '<?php echo URL; ?>user_management/index';
                        window.location.href = url;
                    } else {
                        $('#error_msg_upload').text(data);
                        $('#error-msg-div').show();
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.log('Server Response:', jqXHR.responseText);
                }
            });
        }
    }


    $('#span-close-modal, #bt-close-modal').on('click', function() {
            
            $('#add-user').hide(); 
        });
        $('#edit-span-close-modal').on('click', function() {
            
            $('#edit-user-modal').hide(); 
        });
 
    $(document).ready(function() {
 
        $('#users-table').DataTable();

        $('#region').on('change', populateCouncils);

        $("#upload_form").submit(function(event) {
            event.preventDefault();
            // Serialize the form data
            var formData = new FormData($(this)[0]);
          console.log(formData);
            
            $.ajax({
                url: '<?php echo URL; ?>user_management/upload_users',
                type: 'POST',
                data: formData,
                async: true,
                cache: false,
                contentType: false,
                processData: false,
                success: function(response) {
                                    
                   console.log(response);
                   if (!response.toLowerCase().includes('error')){
                    event.preventDefault();
                    var url = '<?php echo URL; ?>user_management/index';
                    window.location.href = url;
                            
               } else{
                    $('#error_msg_upload').text(response);
                    $('#error-msg-div').show()
                    
               }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                        console.error('AJAX Error:', textStatus, errorThrown);
                        console.log('Server Response:', jqXHR.responseText);
                    }

            })
        });
      
    });

</script>