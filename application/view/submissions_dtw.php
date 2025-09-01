<link href="<?php echo URL; ?>css/submissions_dtw.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

<div class="main-container">
  <div class="submissions">
    <h2 style="text-align: center;">SUBMISSIONS PERIOD:
      <select id="year_selection" class="styled-select">
        <option value="2024">2024</option>
        <option value="<?php echo date('Y'); ?>" selected><?php echo date('Y'); ?></option>
      </select>
    </h2>

    <?php 
      $count=1;
      $submitted_count = 0;

      $district = $facilities[0]['district']; 
    ?>

    <!-- District Label -->
    <div class="district">
     <h3>
        <i class="fas fa-bars menu-icon"></i><?php echo ' '. htmlspecialchars($district). ' District';?>
        </h3>  <!-- This is supposed to be the district, but the first index 0 of the array -->
        <?php /* echo ''. htmlspecialchars($district). ' District'; */ ?>
      <div class="district-content">
       <!-- HF submissions -->
        <table>
          <tr>
            <th colspan="6" style="background-color: #f1f1f1;">Health Facility Summary Form</th>
          </tr>
          <tr style="background-color: #f8f8f8; font-weight: bold;">
              <td colspan="2" style="border: 1px solid black; text-align: center;"><u>HEALTH FACILITY</u></td>
              <td colspan="2"  style="border: 1px solid black;  text-align: center; border-left: none;"><u>SUBMIT FORM</u></td>
              <td style="border: 1px solid black; border-left: none;"><u>VIEW HF SUBMISSION</u></td>
              <!-- <td style="border: 1px solid black; border-left: none;"><u>SUBMISSION STATUS</u></td> -->
            </tr>
          <?php foreach($facilities as $hfacility){ ?>
            <tr>
              <td rowspan="2" style="width: 3%;"><b><?php echo $count; ?></b></td>
              <td rowspan="2"><?php echo $hfacility["hfacility_name"]; ?></td>
              <td>Communities</td>
              <td>
                <!-- <button type="button" class="bt-blue" id="submit_communities" 
                  data-district="<?php echo $district; ?>" 
                  data-hf="<?php echo $hfacility["hfacility_name"]; ?>" >Make Submission</button> -->
                <button type="button" class="bt-blue" id="submit_communities"
                  onclick="window.location.href='<?php echo URL; ?>submissions_dtw/open_summary_form?region=<?php echo urlencode($region); ?>&district=<?php echo urlencode($district); ?>&hf=<?php echo urlencode($hfacility["hfacility_name"]); ?>&villageOrSchool=village'">
                  Make Submission
                </button>
              </td>
              <td rowspan="2">
                <button type="button" class="bt-pink" id="view_hf_summary"
                  data-region="<?php echo urlencode($region); ?>"
                  data-district="<?php echo $district; ?>" 
                  data-hf="<?php echo $hfacility["hfacility_name"]; ?>"
                  onclick="viewSubmission(this)"
                >
                  View Submission
                </button>
              </td>
              <!-- <td rowspan="2">[PENDING]</td> --> 
            </tr>
            <tr>
              <td>Schools</td>
              <td>
                <!-- <button type="button" class="bt-blue" id="submit_schools" 
                  data-district="<?php echo $district; ?>" 
                  data-hf="<?php echo $hfacility["hfacility_name"]; ?>" >Make Submission</button> -->
                <button type="button" class="bt-blue" id="submit_schools"
                  onclick="window.location.href='<?php echo URL; ?>submissions_dtw/open_summary_form?region=<?php echo urlencode($region); ?>&district=<?php echo urlencode($district); ?>&hf=<?php echo urlencode($hfacility["hfacility_name"]); ?>&villageOrSchool=school'">
                  Make Submission
                </button>
              </td>
            </tr>
        <?php $count++; }?> 
        </table>

       <!-- District Submissions
        <table style="margin-top: 2rem;">
          <tr>
            <th colspan="6" style="background-color: #f1f1f1;">District Summary Form</th>
          </tr>
          <tr style="background-color: #f8f8f8; font-weight: bold;">
            <td colspan="2" style="border: 1px solid black; border-top: none; width: 25%;"><u>DISTRICT NAME/u></td>
            <td style="border: 1px solid black; border-left: none; border-top: none; width: 25%;"><u>SUBMIT FORM</u></td>
            <td style="border: 1px solid black; border-left: none; border-top: none; width: 25%;"><u>VIEW SUBMISSION</u></td>
            <td style="border: 1px solid black; border-left: none; border-top: none; width: 25%;"><u>SUBMISSION STATUS</u></td>
          </tr>
          <tr>
            <td style="width: 3%;"><b><?php echo $count; ?></b></td>
            <td><?php echo htmlspecialchars($subcounty); ?></td>
            <td><button type="button" class="bt-blue" id="submit_formMT"
                  data-subcounty_id="<?php echo $subcounty_id; ?>"
                  data-mt-submitted="<?php echo $mt_submitted; ?>"
                  data-pending-submissions="<?php echo $count - $submitted_count; ?>"
                  <?php echo $mt_submitted == 1 ? 'disabled': ''; ?>>Make Submission</button>
            </td>
            <td> <button type="button" class="bt-pink" id="view_formMT"
                  data-subcounty_id="<?php echo $subcounty_id; ?>"
                  <?php echo $mt_submitted == 1 ? '' : 'disabled'; ?>> View Submission </button>
            </td>
            <td>
                <?php echo $mt_submitted == 1 ? '[COMPLETED]' : '[PENDING]'; ?>
                <?php if ($mt_submitted==1){ $submitted_count += 1;} ?>
            </td>
              <tr colspan="6" style="background-color: #f1f1f1; border: 1px black solid;">
            <td colspan="2" style="background-color: #f1f1f1; text-align: right; font-size: 16px"><b>TOTAL SUBMISSIONS:</b></td>
            <td colspan="2" style="background-color: #f1f1f1; text-align: center;"><b>Pending: <?php echo $count - $submitted_count; ?></b></td>
            <td colspan="2" style="background-color: #f1f1f1; text-align: center;"><b>Completed: <?php echo $submitted_count; ?></b></td>
          </tr>
        </table>-->
      </div>

    </div>
  </div>
  
</div>

<script>
  var baseURL = '<?php echo URL;?>';
  var pastSubmissionsURL = '<?php echo URL; ?>submissions_dtw/get_past_submissions';
</script>
<script src="<?php echo URL; ?>/js/submissions_dtw.js"></script>
