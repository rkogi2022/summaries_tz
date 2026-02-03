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

<div class="grey-bc">
  <div class="container">
    
    <!-- Deworm the World Card -->
    <div class="card" style="background-color:#05545a;" 
         onClick="to_url('<?php echo URL;?>/healthfacility/index')">
        <div class="card-img"></div>
        <b style="color: #fff; margin-left:4rem; font-family: ArchivoBlack; font-size:20px;">
          Deworm the World <br> (DtW)
        </b>
    </div>

    <!-- User Management Card-->
    <?php 
    // Get the user role
    $userRole = $_SESSION['role'] ?? '';
    
    // Check ONLY for 'admin' role
    if($userRole === 'admin'){ ?>
      <div class="card four" style="background-color:#5c5161;" 
           onClick="to_url('<?php echo URL;?>user_management/index')">
        <div class="card-img"></div>
        <b style="color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">
          User Management
        </b>
      </div>
    <?php } ?>

  </div>
</div>

<script src="<?php echo URL;?>/js/utils.js"></script>