<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>District Summary Data Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
    }

    .form-container {
      width: 100%;
      margin: 0 auto;
      border-collapse: collapse;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td, th {
      border: 1px solid #000;
      padding: 6px;
      text-align: left;
      vertical-align: middle;
      font-weight: bold;
    }

    .no-border {
      border: none !important;
    }

    .section-header {
      background-color: #9B8E5C;
      color: white;
      font-weight: bold;
      text-align: center;
      padding: 8px;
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
      border-bottom: 1px solid #000;
      background: transparent;
      padding: 2px;
    }
  </style>
</head>
<body>




</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>District Summary Data Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
      background-color:#fff;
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

    .no-border {
      border: none !important;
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
      border-bottom: 1px solid #000;
      background: transparent;
      padding: 2px;
    }

    .submit-btn {
      display: block;
      margin: 20px auto 0 auto;
      padding: 10px 25px;
      background-color: #90EE90; /* light green */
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
  </style>
</head>
<body>

  <div class="form-box">
    <form>
        <div class="title">MINISTRY OF HEALTH<br>NEGLECTED TROPICAL DISEASES CONTROL PROGRAM - NTDCP</div>
        <div class="subtitle">DISTRICT SUMMARY DATA FORM</div>

        <table>
          <tr>
            <td colspan="2"><b>Diseases for MDA:</b> (Put "√" where applicable)</td>
            <td><b>LF</b> <input type="text"></td>
            <td><b>ONCHO </b><input type="text"></td>
            <td><b>STH </b><input type="text"></td>
            <td><b>SCHISTO </b><input type="text"></td>
          </tr>
          <tr>
            <td colspan="2"><b>Name of Council: </b><input type="text"></td>
            <td><b>Council # </b><input type="text"></td>
            <td colspan="2"><b>Name of Region:</b> <input type="text"></td>
            <td></td>
          </tr>
          <tr>
            <td colspan="2"><b>MDA Start Date: </b><input type="date"></td>
            <td colspan="2"><b>MDA End Date: </b><input type="date"></td>
            <td colspan="2"></td>
          </tr>
        </table>

      <!-- GENERAL STATISTICS -->
      <div class="section-header">GENERAL STATISTICS</div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:30%">
          <col style="width:70%">
        </colgroup>
        <tr style="background-color:#BFCFE0;"><td colspan="2">&nbsp;</td></tr>
        <tr><td>Number of Hospitals</td><td></td></tr>
        <tr><td>Number of Health Centers</td><td></td></tr>
        <tr><td>Number of Dispensaries</td><td></td></tr>
        <tr><td>Number of Zones</td><td></td></tr>
        <tr><td>Number of Wards</td><td></td></tr>
        <tr><td>Number of Mitaa</td><td></td></tr>
        <tr><td>Number of Hamlets (Vitongoji)</td><td></td></tr>
        <tr><td>Number of posts</td><td></td></tr>
        <tr><td>Number of Primary Schools</td><td></td></tr>
      </table>

        <!-- ADVOCACY AND SOCIAL MOBILIZATION -->
        <div class="section-header">ADVOCACY AND SOCIAL MOBILIZATION</div>
        <table>
          <tr>
            <th rowspan="2"> </th>
            <th colspan="3" class="sub-header">CMT/CHMT</th>
            <th colspan="3" class="sub-header">PHC</th>
            <th colspan="3" class="sub-header">WDC</th>
            <th colspan="3" class="sub-header">Other Groups</th>
            <th colspan="3" class="sub-header">TOTAL</th>
          </tr>
          <tr class="sub-header">
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
          </tr>
          <tr>
            <td>Number of People Reached</td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
          </tr>
          <tr>
            <td>Number of Meetings</td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
          </tr>
          <tr>
            <td colspan="16">Other advocacy and sensitization, mobilization activities done. Explain in details in the space provided next page</td>
          </tr>
        </table>

      <!-- TRAINING -->
      <div class="section-header">TRAINING</div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:22%">
          <col style="width:26%">
          <col style="width:26%">
          <col style="width:26%">
        </colgroup>
        <tr class="sub-header">
          <td></td>
          <td>Female</td>
          <td>Male</td>
          <td>Total</td>
        </tr>
        <tr><td>Number of NTD Related Staff</td><td></td><td></td><td></td></tr>
        <tr><td>Number of District TOT - Newly Trained</td><td></td><td></td><td></td></tr>
        <tr><td>Number District TOT - Retrained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of Frontline Health Workers - Newly Trained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of Frontline Health Workers - Retrained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of CDDs - Newly Trained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of CDDs - Retrained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of Teachers - Newly Trained</td><td></td><td></td><td></td></tr>
        <tr><td>Number of Teachers - Retrained</td><td></td><td></td><td></td></tr>
        <tr><td>IEC Materials</td><td></td><td></td><td></td></tr>
      </table>

      <!-- POPULATION DATA -->
      <div class="section-header">POPULATION DATA</div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:22%">
          <col style="width:26%">
          <col style="width:26%">
          <col style="width:26%">
        </colgroup>
        <tr class="sub-header">
          <td></td>
          <td>Female</td>
          <td>Male</td>
          <td>Total</td>
        </tr>
        <tr><td>Total Population (NTD Census) (A)</td><td></td><td></td><td></td></tr>
        <tr><td>Number of Children aged (0 months - 5 years)</td><td></td><td></td><td></td></tr>
        <tr><td>Number of enrolled school-aged children (B)</td><td></td><td></td><td></td></tr>
        <tr><td>Number of non-enrolled school-aged children (C)</td><td></td><td></td><td></td></tr>
        <tr><td>Total Number of school-aged children (B+C) (D)</td><td></td><td></td><td></td></tr>
      </table>

        <!-- COVERAGE -->
        <div class="section-header">COVERAGE</div>
        <table>
          <tr class="sub-header">
            <th rowspan="2"> </th>
            <th colspan="3" class="sub-header">IVM</th>
            <th colspan="3" class="sub-header">ALB</th>
            <th colspan="3" class="sub-header">PZQ</th>
          </tr>
          <tr class="sub-header">
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
            <td>Fem.</td><td>Male</td><td>Total</td>
          </tr>
          <tr>
            <td>Number of People Treated (E)</td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
          </tr>
          <tr>
          <td>% Coverage (E x 100/A) or (E x 100/D)</td>
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          </tr>
          <tr>
            <td>Number of Serious Adverse Effects (SAE) (F)</td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
          </tr>
          <tr>
          <td>% With SAE (=Fx100/E)</td>
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          </tr>
          <tr>
            <td>Number of People Inked (G)</td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
            <td></td><td></td><td></td>
          </tr>
          <tr>
          <td>% of People with Inked (=Gx100/E)</td>
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          <td colspan="3"></td> 
          </tr>
        </table>

        <!-- Medicines -->
      <div class="section-header">MEDICINES</div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:22%">
          <col style="width:26%">
          <col style="width:26%">
          <col style="width:26%">
        </colgroup>
        <tr class="sub-header">
          <td></td>
          <td>IVM</td>
          <td>ALB</td>
          <td>PZQ</td>
        </tr>
        <tr><td>Opening Balance (H)</td><td></td><td></td><td></td></tr>
        <tr><td>Number of tablets received (I)</td><td></td><td></td><td></td></tr>
        <tr style="background-color:#e0e0e0;"><td style="text-align: right; padding-right: 10px;">Total Number of Tablets (=H + I)</td><td></td><td></td><td></td></tr>
        <tr><td>Number of tablets used</td><td></td><td></td><td></td></tr>
        <tr><td>Number of damaged/Lost drugs</td><td></td><td></td><td></td></tr>
        <tr><td>Number of remaining drugs</td><td></td><td></td><td></td></tr>
        <tr>
        <td>Batch Number of remaining drugs<br><span style="font-style: italic; font-size: smaller;">(use sheet provided for more space if needed)</span>
        </td>
        <td></td><td></td><td></td>
        </tr>
        <tr><td>Expiration Date of remaining drugs (Month/Year)</td><td></td><td></td><td></td></tr>
      </table>

      <!-- Finanncial status -->
      <div class="section-header">FINANCIAL STATUS</div>
      <table class="fixed-table">
        <colgroup>
          <col style="width:18%">
          <col style="width:14%">
          <col style="width:14%">
          <col style="width:14%">
          <col style="width:14%">
          <col style="width:14%">
        </colgroup>
        <tr class="sub-header">
          <td></td>
          <td>RTI</td>
          <td>Crown Agents</td>
          <td>SCI</td>
          <td>Council</td>
          <td>Other</td>
          <td>Total</td>
        </tr>
        <tr><td>1. Balance Brought Forward</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>2. Cash Received</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr style="background-color:#e0e0e0;"><td style="text-align: right; padding-right: 10px;">Sub Total (J)</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>3. Funds Used by Activity</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.1 Advocacy & Social Mobilization</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.2 Training</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.3 MDA</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.4 M&E: Supervision & Data Collection</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.5 Other</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr style="background-color:#e0e0e0;"><td style="text-align: right; padding-right: 10px;">Total Cost (K)</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        <tr style="background-color:#e0e0e0;"><td style="text-align: right; padding-right: 10px;">Balance Remaining (=J-K)</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
      </table>

      <!-- Instructions -->
      <p style="font-weight: bold; margin-bottom: 0.5rem;">
        Instructions: IVM=Ivermectin, PZQ=Praziquantel, ALB=Albendazole, IMA-WH = IMA World Health, CNTD = Center for Neglected Tropical Diseases, SCI = Schistosomiasis Control Initiative
      </p>

      <!-- Table with descriptions -->
      <table style="width: 100%; border-collapse: collapse; margin-top: 0.5rem;">
        <tr>
          <td style="text-align: center; padding: 5px;">
            Coverage % is calculated as follows: IVM, ALB (Community), PZQ (Community) = Ex100/A;  while PZQ and ALB (School)= Ex100 /D 
          </td>
        </tr>
        <tr>
          <td style="text-align: center; padding: 5px;">
            All drugs are counted and reported as TABLETS
          </td>
        </tr>
        <tr>
          <td style="text-align: left; font-size: 1.1rem; padding: 5px;">
            Remarks
          </td>
        </tr>
      </table>


      <!-- submit button -->
      <button type="submit" class="submit-btn">Submit</button>
    </form>
  </div>

</body>
</html>
