function showErrorAlert(message) {
    var alertDiv = document.createElement('div');
    alertDiv.className = 'alert_error';
    alertDiv.textContent = message;

    document.body.appendChild(alertDiv);
    alertDiv.style.display = 'block';

    setTimeout(function() {
        alertDiv.style.display = 'none';  // Hide the alert
        alertDiv.parentNode.removeChild(alertDiv); // Remove the alert from the DOM
    }, 3000);
}

//------------ HANDLES LOGIC FOR THE VIEW SUBMISSION BUTTON
function viewSubmission(button) {
    // Get data attributes from the button
    const region = button.dataset.region;
    const district = button.dataset.district;
    const hf = button.dataset.hf;
  
    // Get selected year
    const selectedYear = document.getElementById("year_selection").value;

    $.ajax({
        url: pastSubmissionsURL,
        type: "GET",
        data: { hf: hf, selectedYear: selectedYear},
        dataType: "json",
        success: function (response) {
            console.log("Response", response);

            // Show error messages
            if (response.message) {
                showErrorAlert(response.message);
                return;
            }

            // Redirect to view submissions page
            const url = `${baseURL}submissions_dtw/view_submissions?region=${region}&district=${district}&hf=${hf}&year=${selectedYear}`;
            window.location.href = url;
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error:', textStatus, errorThrown);
            console.log('Server Response:', jqXHR.responseText);
        }
    });
}