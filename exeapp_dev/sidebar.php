<!-- screen loader -->
   <!--  <div class="container-fluid h-100 loader-display">
        <div class="row h-100">
            <div class="align-self-center col">
                <div class="logo-loading">
                    <div class="icon icon-100 mb-4 rounded-circle">
                        <img src="img/favicon144.png" alt="" class="w-100">
                    </div>
                    <h4 class="text-default">Near By Store</h4>
                    <p class="text-secondary">Find Best Service Near By You</p>
                    <div class="loader-ellipsis">
                        <div></div>
                        <div></div>
                        <div></div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
 -->

<?php 
$UserId = $_SESSION['User']['id'];
$user_id = $_SESSION['User']['id'];
$sql110 = "SELECT * FROM tbl_users WHERE id='$UserId'";
$row110 = getRecord($sql110);
$Name = $row110['Fname']." ".$row110['Lname'];
$Phone = $row110['Phone'];
$EmailId = $row110['EmailId'];
$AccName = $row110['AccName'];
$Roll = $row110['Roll'];
$Member = $row110['Member'];
$PkgDate = $row110['PkgDate'];
$Validity = $row110['Validity'];
$ExpDate = date("d/m/Y", strtotime(str_replace('-', '/',$row110['Validity'])));
$Lattitude = $row110['Lattitude'];
$Longitude = $row110['Longitude'];
$MgrCheckpoint = $row110['MgrCheckpoint'];
$BdmCheckpoint = $row110['BdmCheckpoint'];
$NsoVedPay = $row110['NsoVedPay'];
$PettyCash = $row110['PettyCash'];
$PettyAmount = $row110['PettyAmount'];
$VendorExpSecOpt = $row110['VendorExpSecOpt'];
$LoginStatus = $row110['Status'];
$EmpAppDashboard = $row110['EmpAppDashboard'];
$DisabledAttPhoto = $row110['DisabledAttPhoto'];
$CurrDate = date('Y-m-d');
$diff = strtotime($Validity) - strtotime($CurrDate);
$Days = ($diff / 86400);
$RemainDays2 = $Days + 1;
if($RemainDays2 == 1){
    $RemainDays = "Today";
}
else{
$RemainDays = $RemainDays2." days";
}

$sql111 = "SELECT * FROM tbl_users2 WHERE UserId='$UserId'";
$row111 = getRecord($sql111);
$grade = $row111['Grade'];
$Cl = $row111['Cl'];
$El = $row111['El'];

$sql11x = "select sum(debit) as debit,sum(credit) as credit from (SELECT (case when Status='Cr' then sum(Amount) else 0 end) as credit,(case when Status='Dr' then sum(Amount) else 0 end) as debit FROM wallet WHERE UserId='$user_id' group by Status) as a";
                        $res11x = $conn->query($sql11x);
                        $row11x = $res11x->fetch_assoc();
$mybalance = $row11x['credit'] - $row11x['debit'];

$sql12x = "select sum(debit) as debit,sum(credit) as credit from (SELECT (case when CrDr='cr' then sum(Points) else 0 end) as credit,(case when CrDr='dr' then sum(Points) else 0 end) as debit FROM tbl_points WHERE UserId='$user_id' group by CrDr) as a";
$res12x = $conn->query($sql12x);
$row12x = $res12x->fetch_assoc();
$mybalancepnts = $row12x['credit'] - $row12x['debit'];

/*$sql55 = "SELECT * FROM tbl_offer_percentage WHERE AccountId='7'";
$row55 = getRecord($sql55);
$DiscPer = $row55['Percentage'];

  $Location = $row110['Location'];*/

/*$sql_33 = "SELECT * FROM city WHERE id='$Location'";
$row_33 = getRecord($sql_33);
$FieldName = $row_33['Name'];*/
 ?>
    <!-- menu main -->
    <div class="main-menu">
        <div class="row mb-4 no-gutters">
            <div class="col-auto"><button class="btn btn-link btn-40 btn-close " ><span class="material-icons" style="color: #e2982d;">chevron_left</span></button></div>
            <?php if(isset($_SESSION['User'])) {?>
            <div class="col-auto">
                <div class="avatar avatar-40 rounded-circle position-relative">
                    <figure class="background">
                       <?php 
                        if($row110['Photo'] == ''){
                     ?>
                    <img src="user.jpg" alt="" style="width: 140px;height: 140px;">
                <?php } else  {?>
                     <img src="<?php echo $Uploadurl;?>/uploads/<?php echo $row110['Photo']; ?>" alt="" style="width: 140px;height: 140px;">
                
                 <?php } ?>
                    </figure>
                </div>
            </div>
            <div class="col pl-3 text-left align-self-center">
                <h6 class="mb-1"><?php echo $Name; ?></h6>
                
                <p class="small text-default-secondary" style="color:#e2982d;font-weight:bold;"> Wallet : &#8377;<?php echo number_format($mybalance,2);?> </p>
 
            </div>
        <?php } else{?>
             <div class="col-auto">
                
            </div>
            <div class="col pl-3 text-left align-self-center">
                <h6 class="mb-1"><?php echo $Proj_Title; ?></h6>
                <p class="small text-default-secondary"></p>
            </div>
        <?php } ?>
        </div>
        <div class="menu-container">
              <?php
                if($WallMsg == 'NotShow'){} else{
                    if(isset($_SESSION['User'])){
                    ?>
          <!--  <div class="row">
                <div class="col">
                    <h4 class="mb-1 font-weight-normal">&#8377;<?php echo number_format($mybalance,2);?></h4>
                    <p class="text-default-secondary" style="color:#fff;">Wallet Balance</p>
                </div>
                <div class="col-auto">
                    <a href="add-money.php" class="btn btn-default btn-40 rounded-circle"><i class="material-icons">add</i></a>
                </div>
            </div> -->
        <?php } } ?>
           <ul class="nav nav-pills flex-column">

            <!-- HOME -->
            <li class="nav-item">
                <a class="nav-link active" href="home.php">
                    <div><span class="material-icons icon">home</span> Home</div>
                </a>
            </li>

            <!-- ATTENDANCE -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=attendance">
                    <div><span class="material-icons icon">event_available</span> Attendance</div>
                </a>
            </li>

            <!-- EXPENSES -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=expenses">
                    <div><span class="material-icons icon">receipt_long</span> Expenses</div>
                </a>
            </li>

            <!-- ADVANCE -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=advance">
                    <div><span class="material-icons icon">account_balance_wallet</span> Advance</div>
                </a>
            </li>

            <!-- LEAVE & RESIGN -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=leave">
                    <div><span class="material-icons icon">beach_access</span> Leave & Resign</div>
                </a>
            </li>

            <!-- VENDORS -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=vendors">
                    <div><span class="material-icons icon">store</span> Vendors</div>
                </a>
            </li>

            <!-- MANAGER DUTIES -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=manager">
                    <div><span class="material-icons icon">assignment</span> Manager Duties</div>
                </a>
            </li>

            <!-- TASKS -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=tasks">
                    <div><span class="material-icons icon">task</span> Tickets & Tasks</div>
                </a>
            </li>

            <!-- EMPLOYEE -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=employee">
                    <div><span class="material-icons icon">groups</span> Employee</div>
                </a>
            </li>

            <!-- COMPANY -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=company">
                    <div><span class="material-icons icon">business_center</span> Company</div>
                </a>
            </li>

            <!-- CONTROL ROOM -->
            <li class="nav-item">
                <a class="nav-link" href="sub-menu.php?group=controlroom">
                    <div><span class="material-icons icon">support_agent</span> Control Room</div>
                </a>
            </li>

            <!-- LOGOUT -->
            <!--<li class="nav-item">
                <a class="nav-link text-danger" href="javascript:void(0)" onclick="logout()">
                    <div><span class="material-icons icon text-danger">logout</span> Logout</div>
                </a>
            </li>-->

        </ul>
            <?php if(isset($_SESSION['User'])){?>
            <div class="text-center">
                <a href="JavaScript:Void(0);" onclick="logout()" class="btn btn-outline-danger  rounded my-3 mx-auto">Sign out</a>
            </div>
             <?php } ?>
        </div>

    </div>
    <div class="backdrop"></div>
    
        
    <script>
        function shareApplication(msg){
            //alert(msg);
             Android.shareApplication(''+msg+'','Maha Connect');
             //Android.shareApplication('test','Daily Door Services');
        }
        function logout(){
       Android.logout();
       window.location.href="logout.php";
  }
    </script>
