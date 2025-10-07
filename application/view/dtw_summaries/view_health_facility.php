<?php
$details = $generalDetails;
$stats = $generalStats;
$adv = $advocacy; 
$train = $training;
$pop = $population;
$m = $mda;
$d = $meds;
?>
<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success']; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Health Facility Summary Data Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
      background-color: #fff;
    }

    .form-box {
      width: 95%;
      margin: 20px auto;
      padding: 20px;
      border: 2px solid #000;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 1rem;
    }

    td, th {
      border: 1px solid #000;
      padding: 6px;
      text-align: left;
      vertical-align: middle;
      font-weight: bold;
    }
        td input {
        display: block;
        width: 100%;
        border: none;      
        outline: none;      
        background: transparent;
        padding: 4px 6px;   
        box-sizing: border-box;
    }

    /* Remove number input spinners in Chrome, Safari, Edge */
    td input[type=number]::-webkit-outer-spin-button,
    td input[type=number]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Remove number input spinners in Firefox */
    td input[type=number] {
        -moz-appearance: textfield;
}


    .section-header {
      background-color: #9B8E5C;
      color: white;
      font-weight: bold;
      text-align: center;
      padding: 8px;
      margin-top: 1rem;
    }

    .sub-header {
      background-color: #BFCFE0;
      font-weight: bold;
      text-align: center;
    }

    .title {
      text-align: center;
      font-weight: bold;
      font-size: 16px;
      margin-bottom: 10px;
    }

    .subtitle {
      text-align: center;
      font-size: 14px;
      margin-bottom: 15px;
    }
    .fixed-table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
    }


    input[type="text"], input[type="date"] {
      width: 95%;
      border: none;
      background: transparent;
      padding: 2px;
    }

    .submit-btn {
      display: block;
      margin: 20px auto 0 auto;
      padding: 10px 25px;
      background-color: #90EE90;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #77dd77;
    }

    .edit-btn {
      background-color: #90EE90;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s ease;
    }

    .edit-btn:hover {
      background-color: #77dd77;
    }

    .lang-toggle {
      float: right;
      margin-bottom: 10px;
      padding: 5px 10px;
      background: #0077cc;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
  </style>
</head>
<body>
<form method="get" action="<?= URL ?>healthfacility/edit/<?= $details['id'] ?>">
    <div style="text-align: right; margin-top: 20px;">
        <button type="submit"
                class="btn btn-primary lang edit-btn"
                data-en="Edit" data-sw="Hariri">
            Hariri
        </button>
    </div>
</form>
  <div class="form-box">
    <!-- Language toggle -->
    <button type="button" class="lang-toggle" onclick="toggleLanguage()">Swahili</button>

      <div class="title">
        <span class="lang" data-en="MINISTRY OF HEALTH<br>NEGLECTED TROPICAL DISEASES CONTROL PROGRAM - NTDCP" 
              data-sw="WIZARA YA AFYA<br>MPANGO WA TAIFA WA KUDHIBITI MAGONJWA YALIYOKUWA HAYAPEWI KIPAUMBELE">
        </span>
      </div>

      <div class="subtitle">
        <span class="lang" data-en="HEALTH FACILITY SUMMARY DATA FORM" 
              data-sw="FOMU YA MAJUMUISHO: KITUO CHA TIBA"></span>
      </div>

    <table>
        <tr>
            <td colspan="2">
                <b class="lang" data-en="Diseases for MDA: (Put √ where applicable)" 
                data-sw="Ugawaji wa dawa kwa magonjwa ya:<br> (Weka alama ya √ panapo husika )">
                Diseases for MDA:
                </b>
            </td>
            <td>
                <b class="lang" data-en="LF" data-sw="Matende na Mabusha">LF</b>
                <input type="checkbox" name="disease" value="LF" <?= ($details['disease'] == 'LF') ? 'checked' : '' ?>>
            </td>
            <td>
                <b class="lang" data-en="ONCHO" data-sw="Usubi">ONCHO</b>
                <input type="checkbox" name="disease" value="ONCHO" <?= ($details['disease'] == 'ONCHO') ? 'checked' : '' ?>>
            </td>
            <td>
                <b class="lang" data-en="STH" data-sw="Minyoo ya tumbo">STH</b>
                <input type="checkbox" name="disease" value="STH" <?= ($details['disease'] == 'STH') ? 'checked' : '' ?>>
            </td>
            <td>
                <b class="lang" data-en="SCHISTO" data-sw="Kichocho">SCHISTO</b>
                <input type="checkbox" name="disease" value="SCHISTO" <?= ($details['disease'] == 'SCHISTO') ? 'checked' : '' ?>>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b class="lang" data-en="Health Facility Name:" data-sw="Jina la Kituo cha Afya:"></b>
                    <select id="hfacility" name="hfacility_name" required>
                    <option value="">-- Select Facility --</option>
                    <?php if (!empty($facilities)): ?>
                        <?php foreach ($facilities as $f): ?>
                            <option 
                                value="<?= htmlspecialchars($f['hfacility_name']) ?>"
                                data-district="<?= htmlspecialchars($f['district']) ?>"
                                data-province="<?= htmlspecialchars($f['province'] ?? '') ?>">
                                <?= htmlspecialchars($f['hfacility_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option disabled>No facilities found for this district</option>
                    <?php endif; ?>
                    </select>
            </td>
            <td>
                <b class="lang" data-en="Ward" data-sw="Kata"></b>
                <input type="text" name="ward" value="<?= $details['ward'] ?>" readonly>
            </td>
            <td>
                <b class="lang" data-en="District" data-sw="Wilaya"></b>
                <input type="text" id="district" name="district" value="<?= $details['district'] ?>" style="background-color:#e0e0e0;" readonly>
            </td>
            <td>
                <b class="lang" data-en="Name of Region" data-sw="Jina la Mkoa">Name of Region</b>
                <input type="text" id="province" name="region" value="<?= $details['region'] ?>" style="background-color:#e0e0e0;" readonly>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b class="lang" data-en="Facility Level:" data-sw="Ngazi ya kituo:">Facility Level:</b>
                <label style="display:inline-block; margin-left:10px;">
                    <input type="checkbox" name="facility_level" value="Hospital" onclick="onlyOne(this)" <?= ($details['facility_level'] == 'Hospital') ? 'checked' : '' ?>> Hospital
                </label>
                <label style="display:inline-block; margin-left:15px;">
                    <input type="checkbox" name="facility_level" value="Health Center" onclick="onlyOne(this)" <?= ($details['facility_level'] == 'Health Center') ? 'checked' : '' ?>> Health Center
                </label>
                <label style="display:inline-block; margin-left:15px;">
                    <input type="checkbox" name="facility_level" value="Dispensary" onclick="onlyOne(this)" <?= ($details['facility_level'] == 'Dispensary') ? 'checked' : '' ?>> Dispensary
                </label>
            </td>

            <td colspan="2">
                <b class="lang" data-en="Registration Number" data-sw="Namba ya Usajili">Registration Number</b>
                <input type="text" name="registration_number" value="<?= $details['registration_number'] ?>" readonly>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <b class="lang" data-en="MDA Start Date:" data-sw="Tarehe Ya Kuanza Ugawaji Dawa:">MDA Start Date:</b>
                <input type="date" name="mda_start_date" value="<?= $details['mda_start_date'] ?>"readonly>
            </td>
            <td colspan="2">
                <b class="lang" data-en="MDA End Date:" data-sw="Tarehe Ya Kumaliza Ugawaji Dawa:">MDA End Date:</b>
                <input type="date" name="mda_end_date" value="<?= $details['mda_end_date'] ?>"readonly>
            </td>
        </tr>
    </table>

      <!-- GENERAL STATISTICS -->
      <div class="section-header">
        <span class="lang" data-en="GENERAL STATISTICS" data-sw="TAKWIMU ZA JUMLA"></span>
      </div>
    <table class="fixed-table">
        <colgroup>
            <col style="width:22%">
            <col style="width:78%">
        </colgroup>

        <tr style="background-color:#BFCFE0;">
            <td colspan="2">&nbsp;</td>
        </tr>

        <tr>
            <td>
                <span class="lang" data-en="Number of Villages" data-sw="Idadi ya Vijiji"></span>
            </td>
            <td>
                <input type="number" name="number_of_villages" min="0" required value="<?= $stats['number_of_villages'] ?>"readonly>
            </td>
        </tr>

        <tr>
            <td>
                <span class="lang" data-en="Number of Hamlets(Vitongoji)" data-sw="Idadi ya Vitongoji/Mitaa"></span>
            </td>
            <td>
                <input type="number" name="number_of_hamlets" min="0" required value="<?= $stats['number_of_hamlets'] ?>"readonly>
            </td>
        </tr>

        <tr>
            <td>
                <span class="lang" data-en="Number of Households" data-sw="Idadi ya Kaya"></span>
            </td>
            <td>
                <input type="number" name="number_of_households" min="0" required value="<?= $stats['number_of_households'] ?>"readonly>
            </td>
        </tr>

        <tr>
            <td>
                <span class="lang" data-en="Number of Primary Schools" data-sw="Idadi ya Shule za Msingi"></span>
            </td>
            <td>
                <input type="number" name="number_of_primary_schools" min="0" required value="<?= $stats['number_of_primary_schools'] ?>"readonly>
            </td>
        </tr>
    </table>

      <!-- ADVOCACY AND SOCIAL MOBILIZATION -->
      <div class="section-header lang" 
          data-en="ADVOCACY AND SOCIAL MOBILIZATION" 
          data-sw="USHAWISHI NA UHAMASISHAJI">
        ADVOCACY AND SOCIAL MOBILIZATION
      </div>
    <table>
        <colgroup>
            <col style="width:22%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
            <col style="width:5.2%">
        </colgroup>

        <tr>
            <th rowspan="2"></th>
            <th colspan="3" class="sub-header lang" data-en="Village/Sub-village Leaders" data-sw="Viongozi wa Vijiji/Vitongoji">Village/Sub-village Leaders</th>
            <th colspan="3" class="sub-header lang" data-en="Ward Leaders" data-sw="Viongozi wa Kata">Ward Leaders</th>
            <th colspan="3" class="sub-header lang" data-en="Councilors" data-sw="Madiwani">Councilors</th>
            <th colspan="3" class="sub-header lang" data-en="Citizens" data-sw="Wananchi">Citizens</th>
            <th colspan="3" class="sub-header lang" data-en="TOTAL" data-sw="JUMLA">TOTAL</th>
        </tr>

        <tr class="sub-header">
            <?php
            $cols = ['Fem.', 'Male', 'Total'];
            for ($i=0; $i<5; $i++) {
                foreach ($cols as $c) {
                    echo "<td class='lang' data-en='$c' data-sw='$c'>$c</td>";
                }
            }
            ?>
        </tr>

        <tr>
            <td>Number of People Reached</td>
            <td><input type="number" name="villages_fem" min="0" value="<?= $adv['villages_fem'] ?>"readonly></td>
            <td><input type="number" name="villages_male" min="0" value="<?= $adv['villages_male'] ?>"readonly></td>
            <td><input type="number" name="villages_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['villages_total'] ?>"></td>

            <td><input type="number" name="ward_fem" min="0" value="<?= $adv['ward_fem'] ?>"readonly></td>
            <td><input type="number" name="ward_male" min="0" value="<?= $adv['ward_male'] ?>"readonly></td>
            <td><input type="number" name="ward_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['ward_total'] ?>"></td>

            <td><input type="number" name="councilors_fem" min="0" value="<?= $adv['councilors_fem'] ?>"readonly></td>
            <td><input type="number" name="councilors_male" min="0" value="<?= $adv['councilors_male'] ?>"readonly></td>
            <td><input type="number" name="councilors_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['councilors_total'] ?>"></td>

            <td><input type="number" name="citizens_fem" min="0" value="<?= $adv['citizens_fem'] ?>"readonly></td>
            <td><input type="number" name="citizens_male" min="0" value="<?= $adv['citizens_male'] ?>"readonly></td>
            <td><input type="number" name="citizens_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['citizens_total'] ?>"></td>

            <td><input type="number" name="total_fem" style="background-color:#e0e0e0;" readonly value="<?= $adv['total_fem'] ?>"></td>
            <td><input type="number" name="total_male" style="background-color:#e0e0e0;" readonly value="<?= $adv['total_male'] ?>"></td>
            <td><input type="number" name="total_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['total_total'] ?>"></td>
        </tr>

        <tr>
            <td>Number of Meetings</td>
            <td colspan="3"><input type="number" name="meetings_villages" min="0" value="<?= $adv['meetings_villages'] ?>"readonly></td>
            <td colspan="3"><input type="number" name="meetings_ward" min="0" value="<?= $adv['meetings_ward'] ?>"readonly></td>
            <td colspan="3"><input type="number" name="meetings_councilors" min="0" value="<?= $adv['meetings_councilors'] ?>"readonly></td>
            <td colspan="3"><input type="number" name="meetings_citizens" min="0" value="<?= $adv['meetings_citizens'] ?>"readonly></td>
            <td colspan="3"><input type="number" name="meetings_total" style="background-color:#e0e0e0;" readonly value="<?= $adv['meetings_total'] ?>"></td>
        </tr>

        <tr>
            <td colspan="1" class="lang"
                data-en="Other advocacy and sensitization, mobilization activities done. Explain in details in the space provided next page"
                data-sw="Matukio/Shughuli nyingize za Uhamasishaji na ushawishi  zilizofanyika.<br> (Elezea zaidi nyuma ya ukurasa hii)">
                Other advocacy and sensitization, mobilization activities done. Explain in details in the space provided next page
            </td>
            <td colspan="15"><input type="text" name="other_advocacy_activities" value="<?= $adv['other_advocacy_activities'] ?>"readonly></td>
        </tr>
    </table>

            <!-- TRAINING -->
      <div class="section-header lang" 
          data-en="TRAINING" 
          data-sw="MAFUNZO">TRAINING</div>
        <table class="fixed-table">
            <colgroup>
                <col style="width:22%">
                <col style="width:26%">
                <col style="width:26%">
                <col style="width:26%">
            </colgroup>
            <tr class="sub-header">
                <td></td>
                <td class="lang" data-en="Female" data-sw="Wanawake">Female</td>
                <td class="lang" data-en="Male" data-sw="Wanaume">Male</td>
                <td class="lang" data-en="Total" data-sw="Jumla">Total</td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Frontline Health Workers - Newly Trained" 
                    data-sw="Idadi ya watumishi wa Afya waliofundishwa kwa Mara ya kwanza">
                    Number of Frontline Health Workers - Newly Trained
                </td>
                <td><input type="number" name="frontline_hw_new_fem" min="0" value="<?= $train['frontline_hw_new_fem'] ?>"readonly></td>
                <td><input type="number" name="frontline_hw_new_male" min="0" value="<?= $train['frontline_hw_new_male'] ?>"readonly></td>
                <td><input type="number" name="frontline_hw_new_total" style="background-color:#e0e0e0;" readonly value="<?= $train['frontline_hw_new_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Frontline Health Workers - Retrained" 
                    data-sw="Idadi Ya Watumishi wa Afya waliofundishwa kwa marudio">
                    Number of Frontline Health Workers - Retrained
                </td>
                <td><input type="number" name="frontline_hw_retrained_fem" min="0" value="<?= $train['frontline_hw_retrained_fem'] ?>"readonly></td>
                <td><input type="number" name="frontline_hw_retrained_male" min="0" value="<?= $train['frontline_hw_retrained_male'] ?>"readonly></td>
                <td><input type="number" name="frontline_hw_retrained_total" style="background-color:#e0e0e0;" readonly value="<?= $train['frontline_hw_retrained_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Teachers - Newly Trained" 
                    data-sw="Idadi ya WALIMU waliopata mafunzo kwa mara ya kwanza">
                    Number of Teachers - Newly Trained
                </td>
                <td><input type="number" name="teachers_new_fem" min="0" value="<?= $train['teachers_new_fem'] ?>"readonly></td>
                <td><input type="number" name="teachers_new_male" min="0" value="<?= $train['teachers_new_male'] ?>"readonly></td>
                <td><input type="number" name="teachers_new_total" style="background-color:#e0e0e0;" readonly value="<?= $train['teachers_new_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Teachers - Retrained" 
                    data-sw="Idadi ya WALIMU  waliopata mafunzo kwa  Marudio">
                    Number of Teachers - Retrained
                </td>
                <td><input type="number" name="teachers_retrained_fem" min="0" value="<?= $train['teachers_retrained_fem'] ?>"readonly></td>
                <td><input type="number" name="teachers_retrained_male" min="0" value="<?= $train['teachers_retrained_male'] ?>"readonly></td>
                <td><input type="number" name="teachers_retrained_total" style="background-color:#e0e0e0;" readonly value="<?= $train['teachers_retrained_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Drug Distributors - Newly Trained" 
                    data-sw="Idadi ya Wagawa Dawa waliofundishwa kwa Mara ya Kwanza">
                    Number of Drug Distributors - Newly Trained
                </td>
                <td><input type="number" name="drug_distributors_new_fem" min="0" value="<?= $train['drug_distributors_new_fem'] ?>"readonly></td>
                <td><input type="number" name="drug_distributors_new_male" min="0" value="<?= $train['drug_distributors_new_male'] ?>"readonly></td>
                <td><input type="number" name="drug_distributors_new_total" style="background-color:#e0e0e0;" readonly value="<?= $train['drug_distributors_new_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Drug Distributors - Retrained" 
                    data-sw="Idadi ya Wagawa  Dawa waliofundishwa kwa Marudio">
                    Number of Drug Distributors - Retrained
                </td>
                <td><input type="number" name="drug_distributors_retrained_fem" min="0" value="<?= $train['drug_distributors_retrained_fem'] ?>"readonly></td>
                <td><input type="number" name="drug_distributors_retrained_male" min="0" value="<?= $train['drug_distributors_retrained_male'] ?>"readonly></td>
                <td><input type="number" name="drug_distributors_retrained_total" style="background-color:#e0e0e0;" readonly value="<?= $train['drug_distributors_retrained_total'] ?>"></td>
            </tr>
        </table>


      <!-- POPULATION DATA -->
      <div class="section-header lang" 
          data-en="POPULATION DATA" 
          data-sw="TAKWIMU ZA WATU">POPULATION DATA</div>
        <table class="fixed-table">
            <colgroup>
                <col style="width:22%">
                <col style="width:26%">
                <col style="width:26%">
                <col style="width:26%">
            </colgroup>
            <tr class="sub-header">
                <td></td>
                <td class="lang" data-en="Female" data-sw="Wanawake">Female</td>
                <td class="lang" data-en="Male" data-sw="Wanaume">Male</td>
                <td class="lang" data-en="Total" data-sw="Jumla">Total</td>
            </tr>

            <tr>
                <td class="lang" data-en="Total Population (NTD Census) (A)" 
                    data-sw="Idadi ya Watu (A) <br> (Kutokana na Sensa Kaya Zote)">
                    Total Population (NTD Census) (A)
                </td>
                <td><input type="number" name="total_population_fem" min="0" value="<?= $pop['total_population_fem'] ?>"readonly></td>
                <td><input type="number" name="total_population_male" min="0" value="<?= $pop['total_population_male'] ?>"readonly></td>
                <td><input type="number" name="total_population_total" style="background-color:#e0e0e0;" readonly value="<?= $pop['total_population_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Children aged (0 months - 5 years)" 
                    data-sw="Idadi ya Watoto (Miezi 0-Miaka 5)">
                    Number of Children aged (0 months - 5 years)
                </td>
                <td><input type="number" name="children_0_5_fem" min="0" value="<?= $pop['children_0_5_fem'] ?>"readonly></td>
                <td><input type="number" name="children_0_5_male" min="0" value="<?= $pop['children_0_5_male'] ?>"readonly></td>
                <td><input type="number" name="children_0_5_total" style="background-color:#e0e0e0;" readonly value="<?= $pop['children_0_5_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of enrolled school-aged children (B)" 
                    data-sw="Idadi ya Watoto walioandikishwa Shule (B)">
                    Number of enrolled school-aged children (B)
                </td>
                <td><input type="number" name="enrolled_children_fem" min="0" value="<?= $pop['enrolled_children_fem'] ?>"readonly></td>
                <td><input type="number" name="enrolled_children_male" min="0" value="<?= $pop['enrolled_children_male'] ?>"readonly></td>
                <td><input type="number" name="enrolled_children_total" style="background-color:#e0e0e0;" readonly value="<?= $pop['enrolled_children_total'] ?>"></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of non-enrolled school-aged children (C)" 
                    data-sw="Idadi ya Watoto wasioandikishwa Shule (C)">
                    Number of non-enrolled school-aged children (C)
                </td>
                <td><input type="number" name="non_enrolled_children_fem" min="0" value="<?= $pop['non_enrolled_children_fem'] ?>"readonly></td>
                <td><input type="number" name="non_enrolled_children_male" min="0" value="<?= $pop['non_enrolled_children_male'] ?>"readonly></td>
                <td><input type="number" name="non_enrolled_children_total" style="background-color:#e0e0e0;" readonly value="<?= $pop['non_enrolled_children_total'] ?>"></td>
            </tr>

            <tr style="background-color:#e0e0e0;">
                <td class="lang" data-en="Total Number of school-aged children (B+C) (D)" 
                    data-sw="Jumla ya Watoto wenye umri wa kwenda shule (B+C) (D)">
                    Total Number of school-aged children (B+C) (D)
                </td>
                <td><input type="number" name="school_age_total_fem" readonly value="<?= $pop['school_age_total_fem'] ?>"readonly></td>
                <td><input type="number" name="school_age_total_male" readonly value="<?= $pop['school_age_total_male'] ?>"readonly></td>
                <td><input type="number" name="school_age_total_total" readonly value="<?= $pop['school_age_total_total'] ?>"readonly></td>
            </tr>
        </table>

      <!-- COVERAGE -->
      <div class="section-header lang" 
          data-en="COVERAGE" 
          data-sw="UMEZAJI DAWA">COVERAGE</div>
        <table>
            <colgroup>
                <col style="width:22%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
                <col style="width:8.6667%">
            </colgroup>

            <tr class="sub-header">
                <th rowspan="2"></th>
                <th colspan="3" class="sub-header lang" data-en="IVM" data-sw="IVM">IVM</th>
                <th colspan="3" class="sub-header lang" data-en="ALB" data-sw="ALB">ALB</th>
                <th colspan="3" class="sub-header lang" data-en="PZQ" data-sw="PZQ">PZQ</th>
            </tr>

            <tr class="sub-header">
                <td class="lang" data-en="Fem." data-sw="Wanawake">Fem.</td>
                <td class="lang" data-en="Male" data-sw="Wanaume">Male</td>
                <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

                <td class="lang" data-en="Fem." data-sw="Wanawake">Fem.</td>
                <td class="lang" data-en="Male" data-sw="Wanaume">Male</td>
                <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

                <td class="lang" data-en="Fem." data-sw="Wanawake">Fem.</td>
                <td class="lang" data-en="Male" data-sw="Wanaume">Male</td>
                <td class="lang" data-en="Total" data-sw="Jumla">Total</td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of People Treated (E)" data-sw="Idadi Ya Waliomeza Dawa (E)">
                    Number of People Treated (E)
                </td>
                <td><input type="number" name="ivm_fem" min="0" value="<?= $m['ivm_fem'] ?>"></td>
                <td><input type="number" name="ivm_male" min="0" value="<?= $m['ivm_male'] ?>"></td>
                <td><input type="number" name="ivm_total" style="background-color:#e0e0e0;" readonly value="<?= $m['ivm_total'] ?>"></td>

                <td><input type="number" name="alb_fem" min="0" value="<?= $m['alb_fem'] ?>"></td>
                <td><input type="number" name="alb_male" min="0" value="<?= $m['alb_male'] ?>"></td>
                <td><input type="number" name="alb_total" style="background-color:#e0e0e0;" readonly value="<?= $m['alb_total'] ?>"></td>

                <td><input type="number" name="pzq_fem" min="0" value="<?= $m['pzq_fem'] ?>"></td>
                <td><input type="number" name="pzq_male" min="0" value="<?= $m['pzq_male'] ?>"></td>
                <td><input type="number" name="pzq_total" style="background-color:#e0e0e0;" readonly value="<?= $m['pzq_total'] ?>"></td>
            </tr>

            <tr style="background-color:#e0e0e0;">
                <td class="lang" data-en="% Coverage (E x 100/A) or (E x 100/D)" data-sw="Asilimia ya Umezaji Dawa  (E x 100/ A) or (E x 100/ D)">
                    % Coverage (E x 100/A) or (E x 100/D)
                </td>
                <td colspan="3" data-coverage-ivm></td>
                <td colspan="3" data-coverage-alb></td>
                <td colspan="3" data-coverage-pzq></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of Serious Adverse Effects (SAE) (F)" data-sw="Idadi ya Waliopata Madhara Makubwa (F)">
                    Number of Serious Adverse Effects (SAE) (F)
                </td>
                <td><input type="number" name="sae_ivm_fem" min="0" value="<?= $m['sae_ivm_fem'] ?>"readonly></td>
                <td><input type="number" name="sae_ivm_male" min="0" value="<?= $m['sae_ivm_male'] ?>"readonly></td>
                <td><input type="number" name="sae_ivm_total" style="background-color:#e0e0e0;" readonly value="<?= $m['sae_ivm_total'] ?>"></td>

                <td><input type="number" name="sae_alb_fem" min="0" value="<?= $m['sae_alb_fem'] ?>"readonly></td>
                <td><input type="number" name="sae_alb_male" min="0" value="<?= $m['sae_alb_male'] ?>"readonly></td>
                <td><input type="number" name="sae_alb_total" style="background-color:#e0e0e0;" readonly value="<?= $m['sae_alb_total'] ?>"></td>

                <td><input type="number" name="sae_pzq_fem" min="0" value="<?= $m['sae_pzq_fem'] ?>"readonly></td>
                <td><input type="number" name="sae_pzq_male" min="0" value="<?= $m['sae_pzq_male'] ?>"readonly></td>
                <td><input type="number" name="sae_pzq_total" style="background-color:#e0e0e0;" readonly value="<?= $m['sae_pzq_total'] ?>"></td>
            </tr>

            <tr style="background-color:#e0e0e0;">
                <td class="lang" data-en="% With SAE (=F x 100/E)" data-sw="Asilimia ya Madhara Makubwa (= Fx100/E)">
                    % With SAE (=F x 100/E)
                </td>
                <td colspan="3" data-sae-ivm></td>
                <td colspan="3" data-sae-alb></td>
                <td colspan="3" data-sae-pzq></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of People Inked (G)" data-sw="Idadi ya Waliowekewa Wino Kwenye Kidole (G)">
                    Number of People Inked (G)
                </td>
                <td><input type="number" name="inked_ivm_fem" min="0" value="<?= $m['inked_ivm_fem'] ?>"readonly></td>
                <td><input type="number" name="inked_ivm_male" min="0" value="<?= $m['inked_ivm_male'] ?>"readonly></td>
                <td><input type="number" name="inked_ivm_total" style="background-color:#e0e0e0;" readonly value="<?= $m['inked_ivm_total'] ?>"></td>

                <td><input type="number" name="inked_alb_fem" min="0" value="<?= $m['inked_alb_fem'] ?>"readonly></td>
                <td><input type="number" name="inked_alb_male" min="0" value="<?= $m['inked_alb_male'] ?>"readonly></td>
                <td><input type="number" name="inked_alb_total" style="background-color:#e0e0e0;" readonly value="<?= $m['inked_alb_total'] ?>"></td>

                <td><input type="number" name="inked_pzq_fem" min="0" value="<?= $m['inked_pzq_fem'] ?>"readonly></td>
                <td><input type="number" name="inked_pzq_male" min="0" value="<?= $m['inked_pzq_male'] ?>"readonly></td>
                <td><input type="number" name="inked_pzq_total" style="background-color:#e0e0e0;" readonly value="<?= $m['inked_pzq_total'] ?>"></td>
            </tr>

            <tr style="background-color:#e0e0e0;">
                <td class="lang" data-en="% of People with Inked (=G x 100/E)" data-sw="Asilimia ya Waliowekewa Wino kwenye Kidole  (= Gx100/E)">
                    % of People with Inked (=G x 100/E)
                </td>
                <td colspan="3" data-inked-ivm></td>
                <td colspan="3" data-inked-alb></td>
                <td colspan="3" data-inked-pzq></td>
            </tr>
        </table>

      <!-- MEDICINES -->
      <div class="section-header lang" 
          data-en="MEDICINES" 
          data-sw="IDADI YA DAWA">MEDICINES</div>

        <table class="fixed-table">
            <colgroup>
                <col style="width:22%">
                <col style="width:26%">
                <col style="width:26%">
                <col style="width:26%">
            </colgroup>

            <tr class="sub-header">
                <td></td>
                <td class="lang" data-en="IVM" data-sw="IVM">IVM</td>
                <td class="lang" data-en="ALB" data-sw="ALB">ALB</td>
                <td class="lang" data-en="PZQ" data-sw="PZQ">PZQ</td>
            </tr>

            <tr>
                <td class="lang" data-en="Opening Balance (H)" data-sw="Idadi Ya dawa zilivyokuwepo Mwanzo (H)">Opening Balance (H)</td>
                <td><input type="number" name="ivm_opening" min="0" value="<?= $d['ivm_opening'] ?>"readonly></td>
                <td><input type="number" name="alb_opening" min="0" value="<?= $d['alb_opening'] ?>"readonly></td>
                <td><input type="number" name="pzq_opening" min="0" value="<?= $d['pzq_opening'] ?>"readonly></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of tablets received (I)" data-sw="Idadi Ya dawa zilizopokelewa (I)">Number of tablets received (I)</td>
                <td><input type="number" name="ivm_received" min="0" value="<?= $d['ivm_received'] ?>"readonly></td>
                <td><input type="number" name="alb_received" min="0" value="<?= $d['alb_received'] ?>"readonly></td>
                <td><input type="number" name="pzq_received" min="0" value="<?= $d['pzq_received'] ?>"readonly></td>
            </tr>

            <tr style="background-color:#e0e0e0;">
                <td class="lang" data-en="Total Number of Tablets (=H + I)" data-sw="Jumla ya Dawa (H + I)" style="text-align: right; padding-right: 10px;">Total Number of Tablets (=H + I)</td>
                <td><span id="ivm_total"><?= $d['ivm_opening'] + $d['ivm_received'] ?></span></td>
                <td><span id="alb_total"><?= $d['alb_opening'] + $d['alb_received'] ?></span></td>
                <td><span id="pzq_total"><?= $d['pzq_opening'] + $d['pzq_received'] ?></span></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of tablets used" data-sw="Vidonge vilivyotumika">Number of tablets used</td>
                <td><input type="number" name="ivm_used" min="0" value="<?= $d['ivm_used'] ?>"readonly></td>
                <td><input type="number" name="alb_used" min="0" value="<?= $d['alb_used'] ?>"readonly></td>
                <td><input type="number" name="pzq_used" min="0" value="<?= $d['pzq_used'] ?>"readonly></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of damaged/Lost drugs" data-sw="Dawa zilizoharibika/Potea ">Number of damaged/Lost drugs</td>
                <td><input type="number" name="ivm_damaged" min="0" value="<?= $d['ivm_damaged'] ?>"readonly></td>
                <td><input type="number" name="alb_damaged" min="0" value="<?= $d['alb_damaged'] ?>"readonly></td>
                <td><input type="number" name="pzq_damaged" min="0" value="<?= $d['pzq_damaged'] ?>"readonly></td>
            </tr>

            <tr>
                <td class="lang" data-en="Number of remaining drugs" data-sw="Idadi Ya Dawa zilizobaki (Vidonge)">Number of remaining drugs</td>
                <td><input type="number" name="ivm_remaining" readonly value="<?= $ivm_remaining ?>"readonly></td>
                <td><input type="number" name="alb_remaining" readonly value="<?= $alb_remaining ?>"readonly></td>
                <td><input type="number" name="pzq_remaining" readonly value="<?= $pzq_remaining ?>"readonly></td>
            </tr>

            <tr>
                <td class="lang" data-en="Batch Number of remaining drugs (use sheet provided for more space if needed)" data-sw="'Batch' Namba ya Dawa zilizobaki (Vidonge/Chupa)">
                    Batch Number of remaining drugs<br>
                    <span style="font-style: italic; font-size: 0.85em;">(use sheet provided for more space if needed)</span>
                </td>
                <td><input type="text" name="ivm_batch" value="<?= $d['ivm_batch'] ?>"readonly></td>
                <td><input type="text" name="alb_batch" value="<?= $d['alb_batch'] ?>"readonly></td>
                <td><input type="text" name="pzq_batch" value="<?= $d['pzq_batch'] ?>"readonly></td>
            </tr>

            <tr>
                <td class="lang" data-en="Expiration Date of remaining drugs (Month/Year)" data-sw="Tarehe ya kuisha muda wa kutumika kwa Dawa zilizobaki (Mwezi/Mwaka)">
                    Expiration Date of remaining drugs (Month/Year)
                </td>
                <td><input type="text" name="ivm_expiry" value="<?= $d['ivm_expiry'] ?>"readonly></td>
                <td><input type="text" name="alb_expiry" value="<?= $d['alb_expiry'] ?>"readonly></td>
                <td><input type="text" name="pzq_expiry" value="<?= $d['pzq_expiry'] ?>"readonly></td>
            </tr>
        </table>

      
      <!-- Instructions -->
      <p class="lang" 
        data-en="Instructions: IVM=Ivermectin, PZQ=Praziquantel, ALB=Albendazole, IMA-WH = IMA World Health, CNTD = Center for Neglected Tropical Diseases, SCI = Schistosomiasis Control Initiative"
        data-sw=" Maelekezo:  IVM= Ivermectin, PZQ= Praziquantel, ALB= Albendazole"
        style="font-weight: bold; margin-bottom: 0.5rem;">
        Instructions: IVM=Ivermectin, PZQ=Praziquantel, ALB=Albendazole, IMA-WH = IMA World Health, CNTD = Center for Neglected Tropical Diseases, SCI = Schistosomiasis Control Initiative
      </p>

      <!-- Table with descriptions -->
      <table style="width: 100%; border-collapse: collapse; margin-top: 0.5rem;">
        <tr>
          <td class="lang" 
              data-en="Coverage % is calculated as follows: IVM, ALB (Community), PZQ (Community) = Ex100/A; while PZQ and ALB (School)= Ex100 /D"
              data-sw="Asilimia ya  Umezaji Wa IVM na ALB (jamii) = E x 100/A, Asilimia ya Umezaji wa  PZQ na ALB (shuleni)= Ex 100/ D"
              style="text-align: center; padding: 5px;">
            Coverage % is calculated as follows: IVM, ALB (Community), PZQ (Community) = Ex100/A; while PZQ and ALB (School)= Ex100 /D
          </td>
        </tr>
        <tr>
          <td class="lang" 
              data-en="All drugs are counted and reported as TABLETS"
              data-sw="Dawa zote zinahesabiwa na kuripotiwa kama VIDONGE"
              style="text-align: center; padding: 5px;">
            All drugs are counted and reported as TABLETS
          </td>
        </tr>
        <tr>
          <td class="lang" 
              data-en="Remarks"
              data-sw="Maelezo"
              style="text-align: left; font-size: 1.1rem; padding: 5px;">
            Remarks
          </td>
        </tr>
      </table>
  </div>

  <script>
    //changing the language
    let currentLang = "en";

    function toggleLanguage() {
      const elements = document.querySelectorAll(".lang");
      currentLang = currentLang === "en" ? "sw" : "en";
      elements.forEach(el => {
        el.innerHTML = el.getAttribute("data-" + currentLang);
      });
      // Change button text
      document.querySelector(".lang-toggle").textContent = currentLang === "en" ? "Swahili" : "English";
    }

    // Initialize page with English
    window.onload = () => toggleLanguage();

    //populating the facility list 
    document.getElementById('hfacility').addEventListener('change', function() {
    let option = this.options[this.selectedIndex];
    document.getElementById('district').value = option.getAttribute('data-district');
    document.getElementById('province').value = option.getAttribute('data-province');
    });

    //enforcing 1 selction for checkboxes
    function onlyOne(checkbox) {
      let checkboxes = document.getElementsByName('facility_level');
      for (let i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i] !== checkbox) {
          checkboxes[i].checked = false;
        }
      }
    }

    //calculating advocacy totals
    document.addEventListener('DOMContentLoaded', () => {
        // Function to calculate total for a row
        const calculateRowTotal = (femInput, maleInput, totalInput) => {
            const fem = parseInt(femInput.value) || 0;
            const male = parseInt(maleInput.value) || 0;
            totalInput.value = fem + male;
        };

        // Map each row of your table
        const rows = [
            {fem: 'villages_fem', male: 'villages_male', total: 'villages_total'},
            {fem: 'ward_fem', male: 'ward_male', total: 'ward_total'},
            {fem: 'councilors_fem', male: 'councilors_male', total: 'councilors_total'},
            {fem: 'citizens_fem', male: 'citizens_male', total: 'citizens_total'},
        ];

        // Add event listeners for each row
        rows.forEach(r => {
            const femInput = document.querySelector(`input[name="${r.fem}"]`);
            const maleInput = document.querySelector(`input[name="${r.male}"]`);
            const totalInput = document.querySelector(`input[name="${r.total}"]`);

            const handler = () => calculateRowTotal(femInput, maleInput, totalInput);

            femInput.addEventListener('input', handler);
            maleInput.addEventListener('input', handler);
        });

        // Calculate grand totals
        const totalFem = document.querySelector('input[name="total_fem"]');
        const totalMale = document.querySelector('input[name="total_male"]');
        const totalTotal = document.querySelector('input[name="total_total"]');

        const calculateGrandTotals = () => {
            const sum = (arr) => arr.reduce((acc, val) => acc + (parseInt(val.value) || 0), 0);
            const fems = rows.map(r => document.querySelector(`input[name="${r.fem}"]`));
            const males = rows.map(r => document.querySelector(`input[name="${r.male}"]`));
            const totals = rows.map(r => document.querySelector(`input[name="${r.total}"]`));

            totalFem.value = sum(fems);
            totalMale.value = sum(males);
            totalTotal.value = sum(totals);
        };

        // Add listener to all fem/male inputs to update grand totals
        rows.forEach(r => {
            const femInput = document.querySelector(`input[name="${r.fem}"]`);
            const maleInput = document.querySelector(`input[name="${r.male}"]`);
            femInput.addEventListener('input', calculateGrandTotals);
            maleInput.addEventListener('input', calculateGrandTotals);
        });

        // Initialize totals on load
        calculateGrandTotals();
    });

    // calculating training totals
    document.addEventListener('DOMContentLoaded', () => {
        const rows = [
            { fem: 'frontline_hw_new_fem', male: 'frontline_hw_new_male', total: 'frontline_hw_new_total' },
            { fem: 'frontline_hw_retrained_fem', male: 'frontline_hw_retrained_male', total: 'frontline_hw_retrained_total' },
            { fem: 'teachers_new_fem', male: 'teachers_new_male', total: 'teachers_new_total' },
            { fem: 'teachers_retrained_fem', male: 'teachers_retrained_male', total: 'teachers_retrained_total' },
            { fem: 'drug_distributors_new_fem', male: 'drug_distributors_new_male', total: 'drug_distributors_new_total' },
            { fem: 'drug_distributors_retrained_fem', male: 'drug_distributors_retrained_male', total: 'drug_distributors_retrained_total' },
        ];

        rows.forEach(r => {
            const femInput = document.querySelector(`input[name="${r.fem}"]`);
            const maleInput = document.querySelector(`input[name="${r.male}"]`);
            const totalInput = document.querySelector(`input[name="${r.total}"]`);

            const calculate = () => {
                const fem = parseInt(femInput.value) || 0;
                const male = parseInt(maleInput.value) || 0;
                totalInput.value = fem + male;
            };

            femInput.addEventListener('input', calculate);
            maleInput.addEventListener('input', calculate);
        });
    });
    document.addEventListener('DOMContentLoaded', () => {
    const fields = [
        'meetings_villages',
        'meetings_ward',
        'meetings_councilors',
        'meetings_citizens'
    ];

    const totalField = document.querySelector('input[name="meetings_total"]');

    const calculateTotal = () => {
        let sum = 0;
        fields.forEach(name => {
            const input = document.querySelector(`input[name="${name}"]`);
            sum += parseInt(input.value) || 0;
        });
        totalField.value = sum;
    };

    // Attach listeners
    fields.forEach(name => {
        const input = document.querySelector(`input[name="${name}"]`);
        input.addEventListener('input', calculateTotal);
    });

    // Initialize on page load
    calculateTotal();
    });

    //calculating population totals
    document.addEventListener('DOMContentLoaded', () => {
        const rows = [
            { fem: 'total_population_fem', male: 'total_population_male', total: 'total_population_total' },
            { fem: 'children_0_5_fem', male: 'children_0_5_male', total: 'children_0_5_total' },
            { fem: 'enrolled_children_fem', male: 'enrolled_children_male', total: 'enrolled_children_total' },
            { fem: 'non_enrolled_children_fem', male: 'non_enrolled_children_male', total: 'non_enrolled_children_total' },
        ];

        rows.forEach(r => {
            const femInput = document.querySelector(`input[name="${r.fem}"]`);
            const maleInput = document.querySelector(`input[name="${r.male}"]`);
            const totalInput = document.querySelector(`input[name="${r.total}"]`);

            const calculate = () => {
                const fem = parseInt(femInput.value) || 0;
                const male = parseInt(maleInput.value) || 0;
                totalInput.value = fem + male;
            };

            femInput.addEventListener('input', calculate);
            maleInput.addEventListener('input', calculate);
        });

        // Auto-calculate school-age total (B+C)
        const updateSchoolAgeTotal = () => {
            const enrolledF = parseInt(document.querySelector('input[name="enrolled_children_fem"]').value) || 0;
            const enrolledM = parseInt(document.querySelector('input[name="enrolled_children_male"]').value) || 0;
            const nonEnrolledF = parseInt(document.querySelector('input[name="non_enrolled_children_fem"]').value) || 0;
            const nonEnrolledM = parseInt(document.querySelector('input[name="non_enrolled_children_male"]').value) || 0;

            document.querySelector('input[name="school_age_total_fem"]').value = enrolledF + nonEnrolledF;
            document.querySelector('input[name="school_age_total_male"]').value = enrolledM + nonEnrolledM;
            document.querySelector('input[name="school_age_total_total"]').value = enrolledF + enrolledM + nonEnrolledF + nonEnrolledM;
        };

        ['enrolled_children_fem','enrolled_children_male','non_enrolled_children_fem','non_enrolled_children_male'].forEach(name => {
            document.querySelector(`input[name="${name}"]`).addEventListener('input', updateSchoolAgeTotal);
        });
    });

    //calculating coverage totals and percentages
    document.addEventListener('DOMContentLoaded', () => {
        const drugs = ["ivm", "alb", "pzq"];

        // Helper: sum fem + male
        const calculateTotal = (femName, maleName, totalName) => {
            const fem = parseInt(document.querySelector(`input[name="${femName}"]`).value) || 0;
            const male = parseInt(document.querySelector(`input[name="${maleName}"]`).value) || 0;
            document.querySelector(`input[name="${totalName}"]`).value = fem + male;
            return fem + male;
        };

        // Function to update all totals
        const updateTotals = () => {
            drugs.forEach(d => {
                // Number treated totals
                calculateTotal(`${d}_fem`, `${d}_male`, `${d}_total`);

                // SAE totals
                calculateTotal(`sae_${d}_fem`, `sae_${d}_male`, `sae_${d}_total`);

                // Inked totals
                calculateTotal(`inked_${d}_fem`, `inked_${d}_male`, `inked_${d}_total`);
            });
        };

        // Function to update percentages
        const updatePercentages = () => {
            const totalPopulation = parseInt(document.querySelector('input[name="school_age_total_total"]').value) || 1;

            drugs.forEach(d => {
                const treatedTotal = parseInt(document.querySelector(`input[name="${d}_total"]`).value) || 0;
                const saeTotal = parseInt(document.querySelector(`input[name="sae_${d}_total"]`).value) || 0;
                const inkedTotal = parseInt(document.querySelector(`input[name="inked_${d}_total"]`).value) || 0;

                // Coverage % = treated / total_population * 100
                const coveragePct = ((treatedTotal / totalPopulation) * 100).toFixed(2);
                document.querySelector(`[data-coverage-${d}]`).textContent = coveragePct + "%";

                // SAE % = sae_total / treated_total * 100
                const saePct = treatedTotal ? ((saeTotal / treatedTotal) * 100).toFixed(2) : "0.00";
                document.querySelector(`[data-sae-${d}]`).textContent = saePct + "%";

                // Inked % = inked_total / treated_total * 100
                const inkedPct = treatedTotal ? ((inkedTotal / treatedTotal) * 100).toFixed(2) : "0.00";
                document.querySelector(`[data-inked-${d}]`).textContent = inkedPct + "%";
            });
        };

        // Add input listeners for all relevant fields
        const allInputs = [];
        drugs.forEach(d => {
            allInputs.push(`${d}_fem`, `${d}_male`);
            allInputs.push(`sae_${d}_fem`, `sae_${d}_male`);
            allInputs.push(`inked_${d}_fem`, `inked_${d}_male`);
        });
        allInputs.push("school_age_total_total"); // recalc coverage if population changes

        allInputs.forEach(name => {
            const input = document.querySelector(`input[name="${name}"]`);
            if(input){
                input.addEventListener('input', () => {
                    updateTotals();
                    updatePercentages();
                });
            }
        });

        // Initialize totals & percentages on load
        updateTotals();
        updatePercentages();
    });

    //medicine calculations
    document.addEventListener('DOMContentLoaded', () => {
        const drugs = ['ivm', 'alb', 'pzq'];

        drugs.forEach(drug => {
            const opening = document.querySelector(`input[name="${drug}_opening"]`);
            const received = document.querySelector(`input[name="${drug}_received"]`);
            const total = document.getElementById(`${drug}_total`); // now span
            const used = document.querySelector(`input[name="${drug}_used"]`);
            const damaged = document.querySelector(`input[name="${drug}_damaged"]`);
            const remaining = document.querySelector(`input[name="${drug}_remaining"]`);

            if (!opening || !received || !total || !used || !damaged || !remaining) return;

            const calculateTotal = () => {
                const op = parseInt(opening.value) || 0;
                const rec = parseInt(received.value) || 0;
                const tot = op + rec;
                total.textContent = tot; // update span
                calculateRemaining(tot);
            };

            const calculateRemaining = (totVal = parseInt(total.textContent) || 0) => {
                const u = parseInt(used.value) || 0;
                const d = parseInt(damaged.value) || 0;
                remaining.value = totVal - (u + d);
            };

            opening.addEventListener('input', calculateTotal);
            received.addEventListener('input', calculateTotal);
            used.addEventListener('input', () => calculateRemaining());
            damaged.addEventListener('input', () => calculateRemaining());

            calculateTotal();
        });
    });


  </script>

</body>
</html>
