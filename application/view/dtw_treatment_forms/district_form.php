<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>District Summary Data Form</title>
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

  <div class="form-box">
    <!-- Language toggle -->
    <button type="button" class="lang-toggle" onclick="toggleLanguage()">Swahili</button>

    <form action="<?= URL ?>district/addDistrictData" method="POST">
      <div class="title">
        <span class="lang" data-en="MINISTRY OF HEALTH<br>NEGLECTED TROPICAL DISEASES CONTROL PROGRAM - NTDCP" 
              data-sw="WIZARA YA AFYA<br>MPANGO WA TAIFA WA KUDHIBITI MAGONJWA YALIYOKUWA HAYAPEWI KIPAUMBELE">
        </span>
      </div>

      <div class="subtitle">
        <span class="lang" data-en="DISTRICT SUMMARY DATA FORM" 
              data-sw="FOMU YA MAJUMUISHO: WILAYA"></span>
      </div>
      <table>
          <tr>
            <td colspan="2">
              <b class="lang" 
                data-en="Diseases for MDA: (Put √ where applicable)" 
                data-sw="Ugawaji wa dawa kwa magonjwa ya:<br> (Weka alama ya √ panapo husika )">
                Diseases for MDA:
              </b>
            </td>
            <td>
              <b class="lang" data-en="LF" data-sw="Matende na Mabusha">LF</b>
              <input type="checkbox" name="disease[]" value="LF">
            </td>
            <td>
              <b class="lang" data-en="ONCHO" data-sw="Usubi">ONCHO</b>
              <input type="checkbox" name="disease[]" value="ONCHO">
            </td>
            <td>
              <b class="lang" data-en="STH" data-sw="Minyoo ya tumbo">STH</b>
              <input type="checkbox" name="disease[]" value="STH">
            </td>
            <td>
              <b class="lang" data-en="SCHISTO" data-sw="Kichocho">SCHISTO</b>
              <input type="checkbox" name="disease[]" value="SCHISTO">
            </td>
          </tr>


          <tr>
            <td colspan="2">
              <b class="lang" data-en="Name of Council:" data-sw="Jina la Halmashauri:"></b> 
              <input type="text" name="council_name">
            </td>
            <td>
              <b class="lang" data-en="Council # " data-sw="Namba ya Halmashauri "></b>
              <input type="text" name="council_number">
            </td>
            <td colspan="2">
              <b class="lang" data-en="Name of Region:" data-sw="Jina la Mkoa:"></b> 
              <input type="text" name="region_name">
            </td>
            <td></td>
          </tr>

          <tr>
            <td colspan="2">
              <b class="lang" data-en="MDA Start Date:" data-sw="Tarehe Ya Kuanza Ugawaji Dawa:">MDA Start Date:</b>
              <input type="date" name="mda_start_date">
            </td>
            <td colspan="2">
              <b class="lang" data-en="MDA End Date:" data-sw="Tarehe Ya Kumaliza Ugawaji Dawa:">MDA End Date:</b>
              <input type="date" name="mda_end_date">
            </td>
          </tr>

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
        <tr style="background-color:#BFCFE0;"><td colspan="2">&nbsp;</td></tr>
        <tr>
          <td><span class="lang" data-en="Number of Hospitals" data-sw="Idadi ya Hospitali"></span></td>
          <td><input type="number" name="num_hospitals" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Health Centers" data-sw="Idadi ya Vituo vya Afya"></span></td>
          <td><input type="number" name="num_health_centers" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Dispensaries" data-sw="Idadi ya Zahanati"></span></td>
          <td><input type="number" name="num_dispensaries" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Zones" data-sw="Idadi ya Mikoa"></span></td>
          <td><input type="number" name="num_zones" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Wards" data-sw="Idadi ya Kata"></span></td>
          <td><input type="number" name="num_wards" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Mitaa" data-sw="Idadi ya Mitaa"></span></td>
          <td><input type="number" name="num_mitaa" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Hamlets(Vitongoji)" data-sw="Idadi ya Vitongoji"></span></td>
          <td><input type="number" name="num_hamlets" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Posts" data-sw="Idadi ya Vituo"></span></td>
          <td><input type="number" name="num_posts" min="0"></td>
        </tr>
        <tr>
          <td><span class="lang" data-en="Number of Primary Schools" data-sw="Idadi ya Shule za Msingi"></span></td>
          <td><input type="number" name="num_primary_schools" min="0"></td>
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
          <th rowspan="2"> </th>
          <th colspan="3" class="sub-header lang" data-en="CMT/CHMT" data-sw="CMT/CHMT"></th>
          <th colspan="3" class="sub-header lang" data-en="PHC" data-sw="PHC"></th>
          <th colspan="3" class="sub-header lang" data-en="WDC" data-sw="WDC"></th>
          <th colspan="3" class="sub-header lang" data-en="Other Groups" data-sw="Vikundi Nyingine"></th>
          <th colspan="3" class="sub-header lang" data-en="TOTAL" data-sw="JUMLA"></th>
        </tr>

        <tr class="sub-header">
          <td class="lang" data-en="Fem." data-sw="Ke">Fem.</td>
          <td class="lang" data-en="Male" data-sw="Me">Male</td>
          <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

          <td class="lang" data-en="Fem." data-sw="Ke">Fem.</td>
          <td class="lang" data-en="Male" data-sw="Me">Male</td>
          <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

          <td class="lang" data-en="Fem." data-sw="Ke">Fem.</td>
          <td class="lang" data-en="Male" data-sw="Me">Male</td>
          <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

          <td class="lang" data-en="Fem." data-sw="Ke">Fem.</td>
          <td class="lang" data-en="Male" data-sw="Me">Male</td>
          <td class="lang" data-en="Total" data-sw="Jumla">Total</td>

          <td class="lang" data-en="Fem." data-sw="Ke">Fem.</td>
          <td class="lang" data-en="Male" data-sw="Me">Male</td>
          <td class="lang" data-en="Total" data-sw="Jumla">Total</td>
        </tr>

        <tr>
          <td class="lang" data-en="Number of People Reached" data-sw="Idadi ya watu waliohudhuria">Number of People Reached</td>
          <td><input type="number" name="people_reached_cmt_fem" min="0"></td>
          <td><input type="number" name="people_reached_cmt_male" min="0"></td>
          <td><input type="number" name="people_reached_cmt_total" min="0"></td>

          <td><input type="number" name="people_reached_phc_fem" min="0"></td>
          <td><input type="number" name="people_reached_phc_male" min="0"></td>
          <td><input type="number" name="people_reached_phc_total" min="0"></td>

          <td><input type="number" name="people_reached_wdc_fem" min="0"></td>
          <td><input type="number" name="people_reached_wdc_male" min="0"></td>
          <td><input type="number" name="people_reached_wdc_total" min="0"></td>

          <td><input type="number" name="people_reached_other_fem" min="0"></td>
          <td><input type="number" name="people_reached_other_male" min="0"></td>
          <td><input type="number" name="people_reached_other_total" min="0"></td>

          <td><input type="number" name="people_reached_total_fem" min="0"></td>
          <td><input type="number" name="people_reached_total_male" min="0"></td>
          <td><input type="number" name="people_reached_total_total" min="0"></td>
        </tr>

        <tr>
          <td class="lang" data-en="Number of Meetings" data-sw="Idadi ya Mikutano iliyofanyika">Number of Meetings</td>

          <td colspan="3"><input type="number" name="meetings_cmt" min="0"></td>
          <td colspan="3"><input type="number" name="meetings_phc" min="0"></td>
          <td colspan="3"><input type="number" name="meetings_wdc" min="0"></td>
          <td colspan="3"><input type="number" name="meetings_other" min="0"></td>
          <td colspan="3"><input type="number" name="meetings_total" min="0"></td>
        </tr>

        <tr>
          <td colspan="16" class="lang"
              data-en="Other advocacy and sensitization, mobilization activities done. Explain in details in the space provided next page"
              data-sw="Matukio/Shughuli nyingize za Uhamasishaji na ushawishi  zilizofanyika.<br> (Elezea zaidi nyuma ya ukurasa hii)">
            Other advocacy and sensitization, mobilization activities done. Explain in details in the space provided next page
          </td>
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
          <td class="lang" data-en="Number of NTD Related Staff" data-sw="Idadi ya Wafanyakazi Waliyohusiana na NTD"></td>
          <td><input type="number" name="ntd_staff_fem"></td>
          <td><input type="number" name="ntd_staff_male"></td>
          <td><input type="number" name="ntd_staff_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of District TOT - Newly Trained" data-sw="Idadi ya TOT Wilaya - Waliofunzwa Hivi Karibuni"></td>
          <td><input type="number" name="district_tot_new_fem"></td>
          <td><input type="number" name="district_tot_new_male"></td>
          <td><input type="number" name="district_tot_new_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number District TOT - Retrained" data-sw="Idadi ya TOT Wilaya - Waliofunzwa Tena"></td>
          <td><input type="number" name="district_tot_retrained_fem"></td>
          <td><input type="number" name="district_tot_retrained_male"></td>
          <td><input type="number" name="district_tot_retrained_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of Frontline Health Workers - Newly Trained" data-sw="Idadi ya Wafanyakazi wa Afya wa Mbele - Waliofunzwa Hivi Karibuni"></td>
          <td><input type="number" name="frontline_hw_new_fem"></td>
          <td><input type="number" name="frontline_hw_new_male"></td>
          <td><input type="number" name="frontline_hw_new_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of Frontline Health Workers - Retrained" data-sw="Idadi ya Wafanyakazi wa Afya wa Mbele - Waliofunzwa Tena"></td>
          <td><input type="number" name="frontline_hw_retrained_fem"></td>
          <td><input type="number" name="frontline_hw_retrained_male"></td>
          <td><input type="number" name="frontline_hw_retrained_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of CDDs - Newly Trained" data-sw="Idadi ya Wasaidizi wa Dawa - Waliofunzwa Hivi Karibuni"></td>
          <td><input type="number" name="cdd_new_fem"></td>
          <td><input type="number" name="cdd_new_male"></td>
          <td><input type="number" name="cdd_new_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of CDDs - Retrained" data-sw="Idadi ya Wasaidizi wa Dawa - Waliofunzwa Tena"></td>
          <td><input type="number" name="cdd_retrained_fem"></td>
          <td><input type="number" name="cdd_retrained_male"></td>
          <td><input type="number" name="cdd_retrained_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of Teachers - Newly Trained" data-sw="Idadi ya Walimu - Waliofunzwa Hivi Karibuni"></td>
          <td><input type="number" name="teachers_new_fem"></td>
          <td><input type="number" name="teachers_new_male"></td>
          <td><input type="number" name="teachers_new_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of Teachers - Retrained" data-sw="Idadi ya Walimu - Waliofunzwa Tena"></td>
          <td><input type="number" name="teachers_retrained_fem"></td>
          <td><input type="number" name="teachers_retrained_male"></td>
          <td><input type="number" name="teachers_retrained_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="IEC Materials" data-sw="Vifaa vya IEC"></td>
          <td><input type="number" name="iec_fem"></td>
          <td><input type="number" name="iec_male"></td>
          <td><input type="number" name="iec_total"></td>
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

        <!-- Total Population -->
        <tr>
          <td class="lang" data-en="Total Population (NTD Census) (A)" 
              data-sw="Idadi ya Watu (A) <br> (Kutokana na Sensa Kaya Zote)">
              Total Population (NTD Census) (A)
          </td>
          <td><input type="number" name="total_population_female"></td>
          <td><input type="number" name="total_population_male"></td>
          <td><input type="number" name="total_population_total"></td>
        </tr>

        <!-- Children 0-5 -->
        <tr>
          <td class="lang" data-en="Number of Children aged (0 months - 5 years)" 
              data-sw="Idadi ya Watoto (Miezi 0-Miaka 5)">
              Number of Children aged (0 months - 5 years)
          </td>
          <td><input type="number" name="children_0_5_female"></td>
          <td><input type="number" name="children_0_5_male"></td>
          <td><input type="number" name="children_0_5_total"></td>
        </tr>

        <!-- Enrolled School-aged Children -->
        <tr>
          <td class="lang" data-en="Number of enrolled school-aged children (B)" 
              data-sw="Idadi ya Watoto walioandikishwa Shule (B)">
              Number of enrolled school-aged children (B)
          </td>
          <td><input type="number" name="enrolled_children_female"></td>
          <td><input type="number" name="enrolled_children_male"></td>
          <td><input type="number" name="enrolled_children_total"></td>
        </tr>

        <!-- Non-enrolled School-aged Children -->
        <tr>
          <td class="lang" data-en="Number of non-enrolled school-aged children (C)" 
              data-sw="Idadi ya Watoto wasioandikishwa Shule (C)">
              Number of non-enrolled school-aged children (C)
          </td>
          <td><input type="number" name="non_enrolled_children_female"></td>
          <td><input type="number" name="non_enrolled_children_male"></td>
          <td><input type="number" name="non_enrolled_children_total"></td>
        </tr>

        <!-- Total School-aged Children (B+C) -->
        <tr>
          <td class="lang" data-en="Total Number of school-aged children (B+C) (D)" 
              data-sw="Jumla ya Watoto wenye umri wa kwenda shule (B+C) (D)">
              Total Number of school-aged children (B+C) (D)
          </td>
          <td><input type="number" name="total_school_children_female"></td>
          <td><input type="number" name="total_school_children_male"></td>
          <td><input type="number" name="total_school_children_total"></td>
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
          <td><input type="number" name="people_treated_fem_ivm"></td>
          <td><input type="number" name="people_treated_male_ivm"></td>
          <td><input type="number" name="people_treated_total_ivm"></td>

          <td><input type="number" name="people_treated_fem_alb"></td>
          <td><input type="number" name="people_treated_male_alb"></td>
          <td><input type="number" name="people_treated_total_alb"></td>

          <td><input type="number" name="people_treated_fem_pzq"></td>
          <td><input type="number" name="people_treated_male_pzq"></td>
          <td><input type="number" name="people_treated_total_pzq"></td>
        </tr>
        <tr>
          <td class="lang" data-en="% Coverage (E x 100/A) or (E x 100/D)" 
              data-sw="Asilimia ya Umezaji Dawa  (E x 100/ A) or (E x 100/ D)">
              % Coverage (E x 100/A) or (E x 100/D)
          </td>
          <td colspan="3"><input type="number" step="0.01" name="coverage_percent_ivm"></td> 
          <td colspan="3"><input type="number" step="0.01" name="coverage_percent_alb"></td> 
          <td colspan="3"><input type="number" step="0.01" name="coverage_percent_pzq"></td> 
        </tr>
          <tr>
          <td class="lang" data-en="Number of Serious Adverse Effects (SAE) (F)" data-sw="Idadi ya Waliopata Madhara Makubwa (F)">
            Number of Serious Adverse Effects (SAE) (F)
          </td>
          <td><input type="number" name="sae_fem_ivm"></td>
          <td><input type="number" name="sae_male_ivm"></td>
          <td><input type="number" name="sae_total_ivm"></td>

          <td><input type="number" name="sae_fem_alb"></td>
          <td><input type="number" name="sae_male_alb"></td>
          <td><input type="number" name="sae_total_alb"></td>

          <td><input type="number" name="sae_fem_pzq"></td>
          <td><input type="number" name="sae_male_pzq"></td>
          <td><input type="number" name="sae_total_pzq"></td>
        </tr>
        <tr>
          <td class="lang" data-en="% With SAE (=F x 100/E)" 
              data-sw="Asilimia ya Madhara Makubwa (= Fx100/E)">
              % With SAE (=F x 100/E)
          </td>
          <td colspan="3"><input type="number" step="0.01" name="sae_percent_ivm"></td> 
          <td colspan="3"><input type="number" step="0.01" name="sae_percent_alb"></td> 
          <td colspan="3"><input type="number" step="0.01" name="sae_percent_pzq"></td> 
        </tr>
        <tr>
          <td class="lang" data-en="Number of People Inked (G)" data-sw="Idadi ya Waliowekewa Wino Kwenye Kidole (G)">
            Number of People Inked (G)
          </td>
          <td><input type="number" name="inked_fem_ivm"></td>
          <td><input type="number" name="inked_male_ivm"></td>
          <td><input type="number" name="inked_total_ivm"></td>

          <td><input type="number" name="inked_fem_alb"></td>
          <td><input type="number" name="inked_male_alb"></td>
          <td><input type="number" name="inked_total_alb"></td>

          <td><input type="number" name="inked_fem_pzq"></td>
          <td><input type="number" name="inked_male_pzq"></td>
          <td><input type="number" name="inked_total_pzq"></td>
        </tr>
        <tr>
          <td class="lang" data-en="% of People with Inked (=G x 100/E)" 
              data-sw="Asilimia ya Waliowekewa Wino kwenye Kidole  (= Gx100/E)">
              % of People with Inked (=G x 100/E)
          </td>
          <td colspan="3"><input type="number" step="0.01" name="inked_percent_ivm"></td> 
          <td colspan="3"><input type="number" step="0.01" name="inked_percent_alb"></td> 
          <td colspan="3"><input type="number" step="0.01" name="inked_percent_pzq"></td> 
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
          <td class="lang" data-en="Opening Balance (H)" data-sw="Idadi Ya dawa zilivyokuwepo Mwanzo (H)">
            Opening Balance (H)
          </td>
          <td><input type="number" name="ivm_opening_balance"></td>
          <td><input type="number" name="alb_opening_balance"></td>
          <td><input type="number" name="pzq_opening_balance"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of tablets received (I)" data-sw="Idadi Ya dawa zilizopokelewa (I)">
            Number of tablets received (I)
          </td>
          <td><input type="number" name="ivm_received"></td>
          <td><input type="number" name="alb_received"></td>
          <td><input type="number" name="pzq_received"></td>
        </tr>
        <tr style="background-color:#e0e0e0;">
          <td class="lang" data-en="Total Number of Tablets (=H + I)" data-sw="Jumla ya Dawa (H + I)" 
              style="text-align: right; padding-right: 10px;">
            Total Number of Tablets (=H + I)
          </td>
          <td><input type="number" name="ivm_total"></td>
          <td><input type="number" name="alb_total"></td>
          <td><input type="number" name="pzq_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of tablets used" data-sw="Vidonge vilivyotumika">
            Number of tablets used
          </td>
          <td><input type="number" name="ivm_used"></td>
          <td><input type="number" name="alb_used"></td>
          <td><input type="number" name="pzq_used"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of damaged/Lost drugs" data-sw="Dawa zilizoharibika/Potea">
            Number of damaged/Lost drugs
          </td>
          <td><input type="number" name="ivm_damaged_lost"></td>
          <td><input type="number" name="alb_damaged_lost"></td>
          <td><input type="number" name="pzq_damaged_lost"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Number of remaining drugs" data-sw="Idadi Ya Dawa zilizobaki (Vidonge)">
            Number of remaining drugs
          </td>
          <td><input type="number" name="ivm_remaining"></td>
          <td><input type="number" name="alb_remaining"></td>
          <td><input type="number" name="pzq_remaining"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Batch Number of remaining drugs <br>(use sheet provided for more space if needed)" 
              data-sw=" 'Batch' Namba ya Dawa zilizobaki (Vidonge/Chupa)">
            Batch Number of remaining drugs<br>
            <span style="font-style: italic; font-size: smaller;">
              (use sheet provided for more space if needed)
            </span>
          </td>
          <td><input type="text" name="ivm_batch_number"></td>
          <td><input type="text" name="alb_batch_number"></td>
          <td><input type="text" name="pzq_batch_number"></td>
        </tr>
        <tr>
          <td class="lang" data-en="Expiration Date of remaining drugs (Month/Year)" 
              data-sw="Tarehe ya kuisha muda wa kutumika kwa Dawa zilizobaki (Mwezi/Mwaka)">
            Expiration Date of remaining drugs (Month/Year)
          </td>
          <td><input type="text" name="ivm_expiry_date"></td>
          <td><input type="text" name="alb_expiry_date"></td>
          <td><input type="text" name="pzq_expiry_date"></td>
        </tr>
      </table>

      <!-- FINANCIAL STATUS -->
      <div class="section-header lang" data-en="FINANCIAL STATUS" data-sw="HALI YA FEDHA"></div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:22%">
          <col style="width:13%">
          <col style="width:13%">
          <col style="width:13%">
          <col style="width:13%">
          <col style="width:13%">
          <col style="width:13%">
        </colgroup>
        <tr class="sub-header">
          <td></td>
          <td class="lang" data-en="RTI" data-sw="RTI"></td>
          <td class="lang" data-en="Crown Agents" data-sw="Crown Agents"></td>
          <td class="lang" data-en="SCI" data-sw="SCI"></td>
          <td class="lang" data-en="Council" data-sw="Halmashauri"></td>
          <td class="lang" data-en="Other" data-sw="Nyingine"></td>
          <td class="lang" data-en="Total" data-sw="Jumla"></td>
        </tr>
        <tr>
          <td class="lang" data-en="1. Balance Brought Forward" data-sw="1. Salio lililoletwa"></td>
          <td><input type="number" name="balance_brought_forward_rti"></td>
          <td><input type="number" name="balance_brought_forward_crown"></td>
          <td><input type="number" name="balance_brought_forward_sci"></td>
          <td><input type="number" name="balance_brought_forward_council"></td>
          <td><input type="number" name="balance_brought_forward_other"></td>
          <td><input type="number" name="balance_brought_forward_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="2. Cash Received" data-sw="2. Pesa Zilizopokelewa"></td>
          <td><input type="number" name="cash_received_rti"></td>
          <td><input type="number" name="cash_received_crown"></td>
          <td><input type="number" name="cash_received_sci"></td>
          <td><input type="number" name="cash_received_council"></td>
          <td><input type="number" name="cash_received_other"></td>
          <td><input type="number" name="cash_received_total"></td>
        </tr>
        <tr style="background-color:#e0e0e0;">
          <td class="lang" data-en="Sub Total (J)" data-sw="Jumla Ndogo (J)" style="text-align: right; padding-right: 10px;"></td>
          <td><input type="number" name="sub_total_rti"></td>
          <td><input type="number" name="sub_total_crown"></td>
          <td><input type="number" name="sub_total_sci"></td>
          <td><input type="number" name="sub_total_council"></td>
          <td><input type="number" name="sub_total_other"></td>
          <td><input type="number" name="sub_total_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3. Funds Used by Activity" data-sw="3. Fedha Zilitumika Kulingana na Shughuli"></td>
          <td><input type="number" name="activity_rti"></td>
          <td><input type="number" name="activity_crown"></td>
          <td><input type="number" name="activity_sci"></td>
          <td><input type="number" name="activity_council"></td>
          <td><input type="number" name="activity_other"></td>
          <td><input type="number" name="activity_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3.1 Advocacy & Social Mobilization" data-sw="3.1 Utetezi & Uhamasishaji wa Jamii"></td>
          <td><input type="number" name="advocacy_rti"></td>
          <td><input type="number" name="advocacy_crown"></td>
          <td><input type="number" name="advocacy_sci"></td>
          <td><input type="number" name="advocacy_council"></td>
          <td><input type="number" name="advocacy_other"></td>
          <td><input type="number" name="advocacy_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3.2 Training" data-sw="3.2 Mafunzo"></td>
          <td><input type="number" name="training_rti"></td>
          <td><input type="number" name="training_crown"></td>
          <td><input type="number" name="training_sci"></td>
          <td><input type="number" name="training_council"></td>
          <td><input type="number" name="training_other"></td>
          <td><input type="number" name="training_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3.3 MDA" data-sw="3.3 MDA"></td>
          <td><input type="number" name="mda_rti"></td>
          <td><input type="number" name="mda_crown"></td>
          <td><input type="number" name="mda_sci"></td>
          <td><input type="number" name="mda_council"></td>
          <td><input type="number" name="mda_other"></td>
          <td><input type="number" name="mda_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3.4 M&E: Supervision & Data Collection" data-sw="3.4 M&E: Usimamizi & Ukusanyaji wa Takwimu"></td>
          <td><input type="number" name="me_supervision_rti"></td>
          <td><input type="number" name="me_supervision_crown"></td>
          <td><input type="number" name="me_supervision_sci"></td>
          <td><input type="number" name="me_supervision_council"></td>
          <td><input type="number" name="me_supervision_other"></td>
          <td><input type="number" name="me_supervision_total"></td>
        </tr>
        <tr>
          <td class="lang" data-en="3.5 Other" data-sw="3.5 Nyingine"></td>
          <td><input type="number" name="other_rti"></td>
          <td><input type="number" name="other_crown"></td>
          <td><input type="number" name="other_sci"></td>
          <td><input type="number" name="other_council"></td>
          <td><input type="number" name="other_other"></td>
          <td><input type="number" name="other_total"></td>
        </tr>
        <tr style="background-color:#e0e0e0;">
          <td class="lang" data-en="Total Cost (K)" data-sw="Jumla ya Gharama (K)" style="text-align: right; padding-right: 10px;"></td>
          <td><input type="number" name="total_cost_rti"></td>
          <td><input type="number" name="total_cost_crown"></td>
          <td><input type="number" name="total_cost_sci"></td>
          <td><input type="number" name="total_cost_council"></td>
          <td><input type="number" name="total_cost_other"></td>
          <td><input type="number" name="total_cost_total"></td>
        </tr>
        <tr style="background-color:#e0e0e0;">
          <td class="lang" data-en="Balance Remaining (= J - K)" data-sw="Salio Lililobaki (= J - K)" style="text-align: right; padding-right: 10px;"></td>
          <td><input type="number" name="balance_remaining_rti"></td>
          <td><input type="number" name="balance_remaining_crown"></td>
          <td><input type="number" name="balance_remaining_sci"></td>
          <td><input type="number" name="balance_remaining_council"></td>
          <td><input type="number" name="balance_remaining_other"></td>
          <td><input type="number" name="balance_remaining_total"></td>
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

      <!-- submit button -->
      <button type="submit" class="submit-btn">
        <span class="lang" data-en="Submit" data-sw="Wasilisha"></span>
      </button>
    </form>
  </div>

  <script>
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
  </script>

</body>
</html>
