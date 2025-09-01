<link href="<?php echo URL; ?>css/home.css" rel="stylesheet">

<style>
  @font-face {
    font-family: ArchivoBlack;
    src: url("<?php echo URL;?>/fonts/ArchivoBlack-Regular.ttf");
  }
  
   .card-img {
    background-image: url("<?php echo URL;?>/img/dtw_girl.png");
    height: 100%;
    width: 40%; 
    box-shadow:5px 0 3px -3px white inset;
    background-size: cover;
  }
</style>

<div class="grey-bc " >
  <div class="container">
    
    <div class="card" style="background-color:#05545a;" 
         onClick="to_url(`<?php echo $role === 'district' ? URL.'/submissions_dtw/index' : URL.'/treatment_summary/index'; ?>`)">
        <div class="card-img ">
          <!-- <img src="<?php echo URL;?>/img/dtw_girl.png" alt="dtw" style=""> -->
        </div>
        <b style=" color: #fff; margin-left:4rem; font-family: ArchivoBlack; font-size:20px;">Deworm the World <br> (DtW)</b>
    </div>

    <?php if($treating_ifa==1 || $role=='program' || $role == 'admin' || $role == 'region'){ ?>
      <div class="card two" style="background-color:#20253a;" onClick="to_url(`<?php echo URL;?>/ifa_reports/health_facility`)">
        <div class="card-img">
          <!-- <img src="<?php echo URL;?>/img/dtw_girl.png" alt="ifa" > -->
        </div>
        <b style=" color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">IFA Supplementation</b>
      </div>
    <?php }?>

    <?php if($role == 'program' || $role == 'admin'){?>
      <div class="card three" style="background-color:#e600a0;" onClick="to_url(`<?php echo URL;?>/commodity_report/index`)">
        <div class="card-img">
          <!-- <img src="<?php echo URL;?>/img/dtw_girl.png" alt="facility commodity report" > -->
        </div>
        <b style=" color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">Facility Commodity<br/>Stock Report</b>
      </div>
    <?php }?>

    <?php if($role=='admin'){ ?>
      <div class="card four" style="background-color:#5c5161;"onClick="to_url(`<?php echo URL;?>/user_management/index`)">
        <div class="card-img"></div>
        <b style=" color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">User Management</b>
      </div>
    <?php }?>

  </div>
</div>

<script src="<?php echo URL;?>/js/utils.js"></script>
