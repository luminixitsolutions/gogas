<?php include 'loader.php';?>
<?php
if (!isset($Options) || !is_array($Options)) {
    $optStr = '';
    if (!empty($_SESSION['Admin']['Options2'])) {
        $optStr = (string)$_SESSION['Admin']['Options2'];
    } elseif (!empty($_SESSION['Admin']['Options'])) {
        $optStr = (string)$_SESSION['Admin']['Options'];
    }
    $Options = array();
    foreach (explode(',', $optStr) as $op) {
        $op = trim($op);
        if ($op !== '') {
            $Options[] = $op;
        }
    }
}
?>

<div class="sidenav bg-dark">
<div id="layout-sidenav" class="layout-sidenav-horizontal sidenav-horizontal flex-grow-0 bg-dark" style="padding-left:15px;padding-right:15px;">
     <div class="app-brand demo">
                    <span class="app-brand-logo demo">
                        <a href="dashboard.php"><img src="logo5.png" alt="Brand Logo" class="img-fluid" style="width: 60px;"></a> 
                    </span>
                    <h3 style="font-size:18px; padding-left:10px;padding-top:10px;">Maha Chai</h3>
                    <a href="javascript:" class="layout-sidenav-toggle sidenav-link text-large ml-auto">
                        <i class="ion ion-md-menu align-middle"></i>
                    </a>
                </div>
                <div class="sidenav-divider mt-0"></div>
    <ul class="sidenav-inner">
       <?php if(in_array("108", $Options) || in_array("109", $Options) || in_array("110", $Options) || in_array("111", $Options) || in_array("112", $Options) || in_array("113", $Options)) {?>
        <li class="sidenav-item <?php if($MainPage=='Pretty-Cash-Ho') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Dashboards</div>
</a>
<ul class="sidenav-menu">
    <?php if(in_array("108", $Options) || in_array("169", $Options)){?>
    <li class="sidenav-item">
            <a href="../api/client_visits_report.php" class="sidenav-link">
                <div>Client Visit Report</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
    <?php } if(in_array("110", $Options)){?>
         <li class="sidenav-item">
            <a href="../api/location_history.php" class="sidenav-link">
                <div>Employee Location History</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
    <?php } if(in_array("111", $Options)){?>
         <li class="sidenav-item">
            <a href="../api/live_tracking.php" class="sidenav-link">
                <div>Employee Live Tracking</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
    <?php } if(in_array("109", $Options)){?>
 <li class="sidenav-item">
            <a href="hr-dashboard.php" class="sidenav-link">
                <div>HR Dashboard</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
    <?php } if(in_array("112", $Options)){?>
        <li class="sidenav-item">
            <a href="attendance-dashboard.php" class="sidenav-link">
                <div>Attendance Dashboard</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
    <?php } ?>
 
 </ul>
</li> 
       <?php } ?> 
     
<?php if(in_array("131", $Options) || in_array("132", $Options) || in_array("133", $Options) || in_array("134", $Options) || in_array("135", $Options) || in_array("136", $Options) || in_array("137", $Options) || in_array("138", $Options) || in_array("139", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='Masters') {?> open active <?php } ?>">
            <a href="javascript:" class="sidenav-link sidenav-toggle">
                <div>Setup &amp; Masters</div>
            </a>
            <ul class="sidenav-menu">
	<?php if(in_array("131", $Options)) {?><li class="sidenav-item">
	<a href="country.php" class="sidenav-link">
	<div>Country</div>
	<?php if($Page2=='Country') {?>
	<div class="pl-1 ml-auto">
	<span class="badge badge-dot badge-primary"></span>
	</div>
	<?php } ?>
	</a>
	</li><?php } ?>
	<?php if(in_array("132", $Options)) {?><li class="sidenav-item">
	<a href="state.php" class="sidenav-link">
	<div>State</div>
	<?php if($Page2=='State') {?>
	<div class="pl-1 ml-auto">
	<span class="badge badge-dot badge-primary"></span>
	</div>
	<?php } ?>
	</a>
	</li><?php } ?>
	<?php if(in_array("133", $Options)) {?><li class="sidenav-item">
	<a href="city.php" class="sidenav-link">
	<div>City</div>
	<?php if($Page2=='City') {?>
	<div class="pl-1 ml-auto">
	<span class="badge badge-dot badge-primary"></span>
	</div>
	<?php } ?>
	</a>
	</li><?php } ?>

	<?php if(in_array("134", $Options)) {?><li class="sidenav-item">
<a href="user-type.php" class="sidenav-link">
<div>Designation</div> 
<?php if($Page=='UserType') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li><?php } ?>
	<?php if(in_array("135", $Options)) {?><li class="sidenav-item">
<a href="departments.php" class="sidenav-link">
<div>Departments</div> 
<?php if($Page=='Departments') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
	<?php if(in_array("136", $Options)) {?><li class="sidenav-item">
<a href="employee-shift.php" class="sidenav-link">
<div>Employee Shift</div> 
<?php if($Page=='Employee-Shift') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li><?php } ?>
	<?php if(in_array("137", $Options)) {?><li class="sidenav-item">
<a href="payroll-series.php" class="sidenav-link">
<div>Payroll Series</div> 
<?php if($Page=='UserType') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li><?php } ?>
	<?php if(in_array("138", $Options)) {?><li class="sidenav-item">
<a href="company.php" class="sidenav-link">
<div>Company</div> 
<?php if($Page=='UserType') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li><?php } ?>
	<?php if(in_array("139", $Options)) {?><li class="sidenav-item">
<a href="sub-company.php" class="sidenav-link">
<div>Sub Company</div> 
<?php if($Page=='UserType') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li><?php } ?>
	
	 <?php if(in_array("52", $Options) || in_array("145", $Options)){?>
   
 <li class="sidenav-item">
<a href="zones.php" class="sidenav-link">
<div>Divisions</div>
<?php if($Page=='Zone') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("53", $Options) || in_array("146", $Options)){?>
 <li class="sidenav-item">
<a href="sub-zones.php" class="sidenav-link">
<div>Sub Divisions</div>
<?php if($Page=='Sub-Zone') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li> 
<?php } ?>
</ul>
</li>
<?php } ?>

<?php if(in_array("130", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='Assets-Management') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Assets Management</div>
</a>
<ul class="sidenav-menu">
    <?php if(in_array("166", $Options)) {?><li class="sidenav-item">
        <a href="assets-category.php" class="sidenav-link">
            <div>Asset Categories</div>
            <?php if($Page=='Assets-Category') {?>
            <div class="pl-1 ml-auto">
                <span class="badge badge-dot badge-primary"></span>
            </div>
            <?php } ?>
        </a>
    </li><?php } ?>
    <?php if(in_array("167", $Options)) {?><li class="sidenav-item">
        <a href="assets-product-category-wise.php" class="sidenav-link">
            <div>Products by Category</div>
            <?php if($Page=='Assets-Product-Category-Wise') {?>
            <div class="pl-1 ml-auto">
                <span class="badge badge-dot badge-primary"></span>
            </div>
            <?php } ?>
        </a>
    </li><?php } ?>
</ul>
</li>
<?php } ?>

<?php  if(in_array("115", $Options) || in_array("183", $Options)) {?>
 <li class="sidenav-item <?php if($MainPage=='Manager-Vendor-Expenses') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Attendance</div>
</a>
<ul class="sidenav-menu">
 <?php if(in_array("115", $Options)) {?>
 <li class="sidenav-item">
            <a href="update-attendance-mult.php" class="sidenav-link">
                <div>Bulk Update Attendance</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
 <?php } ?>
 <?php if(in_array("183", $Options)) {?>
        <li class="sidenav-item">
            <a href="today-attendance.php?from=<?php echo date('Y-m-d');?>&to=<?php echo date('Y-m-d');?>" class="sidenav-link">
                <div>Today Attendance</div>
                <?php if($Page=='') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
 <?php } ?>

    
 </ul>
</li>   

<?php } if(in_array("56", $Options) || in_array("94", $Options) || in_array("173", $Options) || in_array("174", $Options)){?>
<li class="sidenav-item <?php if($MainPage=='Employee') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Employees</div>
</a>
<ul class="sidenav-menu">
 <?php if(in_array("56", $Options)) {?>  
<li class="sidenav-item">
<a href="add-employee.php" class="sidenav-link">
<div>Add Employee</div>
<?php if($Page=='Add-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>

<?php if(in_array("140", $Options) || in_array("171", $Options)) {?><li class="sidenav-item">
<a href="view-employee.php" class="sidenav-link">
<div>All Employees</div>
<?php if($Page=='View-Employee' && !isset($_GET['ZoneId'])) {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<li class="sidenav-item">
<a href="employee-requests.php" class="sidenav-link">
<div>Employee requests (field)</div>
<?php if($Page=='Employee-Requests') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>

<?php if(in_array("141", $Options)) {?><li class="sidenav-item">
<a href="view-inactive-employee.php" class="sidenav-link">
<div>Inactive Employees</div>
<?php if($Page=='View-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>


</ul>
</li>

<?php } if(in_array("173", $Options) || in_array("174", $Options)) {?>
 <li class="sidenav-item <?php if($MainPage=='Manager-Vendor-Expenses') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>User Account</div>
</a>
<ul class="sidenav-menu">
 <?php if(in_array("173", $Options)) {?>
<li class="sidenav-item">
<a href="add-ho-employee.php" class="sidenav-link">
<div>Create User Account</div>
<?php if($Page=='Add-HO-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("174", $Options)) {?>
<li class="sidenav-item">
<a href="view-ho-employee.php" class="sidenav-link">
<div>View User Account</div>
<?php if($Page=='View-HO-Employee') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
    
 </ul>
</li>  

<?php } if(in_array("52", $Options) || in_array("53", $Options) || in_array("54", $Options) || in_array("55", $Options) || in_array("144", $Options) || in_array("145", $Options) || in_array("146", $Options) || in_array("172", $Options) || in_array("176", $Options) || in_array("178", $Options) || in_array("181", $Options) || in_array("182", $Options)){?>
<li class="sidenav-item <?php if($MainPage=='Customers') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Pumps,Offices &amp; Plants</div>
</a>
<ul class="sidenav-menu">
   
<?php if(in_array("181", $Options) || in_array("144", $Options)) {?>
<li class="sidenav-item">
<a href="view-alds-pumps.php" class="sidenav-link">
<div>All ALDS Pumps</div>
<?php if($Page=='View-Customers' && !isset($_GET['ZoneId'])) {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("182", $Options) || in_array("144", $Options)) {?>
<li class="sidenav-item">
<a href="view-cng-pump.php" class="sidenav-link">
<div>All CNG Pumps</div>
<?php if($Page=='View-Customers' && !isset($_GET['ZoneId'])) {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>


<?php if(in_array("176", $Options) || in_array("172", $Options)) {?>
<li class="sidenav-item">
<a href="view-offices.php" class="sidenav-link">
<div>All Offices</div>
<?php if($Page=='View-Offices') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("178", $Options) || in_array("172", $Options)) {?>
<li class="sidenav-item">
<a href="view-plants.php" class="sidenav-link">
<div>All Plants</div>
<?php if($Page=='View-Offices') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>

</ul>
</li>
<?php } ?>


<?php if(in_array("154", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Attendance Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-attendance-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-attendance-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-attendance-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>


<?php if(in_array("179", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Assets Approval</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="state-head-assets-approval.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="state-head-assets-approval.php?filter=approve" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="state-head-assets-approval.php?filter=reject" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } if(in_array("180", $Options)) {?>

<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Finance Assets Approval</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="finance-assets-approval.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="finance-assets-approval.php?filter=approve" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="finance-assets-approval.php?filter=reject" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li> 
<?php } ?>
  
    
<?php if(in_array("155", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Leave Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-leave-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-leave-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-leave-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>
<?php if(in_array("156", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Advance Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-advance-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-advance-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-advance-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>
<?php if(in_array("157", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Resignation Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-resign-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-resign-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-resign-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>
<?php if(in_array("158", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Expense Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-expense-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-expense-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-expense-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>
<?php if(in_array("159", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>State Head Petty Cash Requests</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="manager-pending-pretty-cash-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-approve-pretty-cash-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="manager-reject-pretty-cash-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>

<?php if(in_array("64", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>HR Resignation Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="hr-pending-resign-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-approve-resign-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-reject-resign-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>   
<?php } ?>
<?php if(in_array("65", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Advance') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Finance Advance Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="hr-pending-advance-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='HR-Peding-Advance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-approve-advance-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Advance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-reject-advance-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Advance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>   
<?php } ?>
<?php if(in_array("66", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Attendance') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>HR Attendance Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="hr-pending-attendance-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='Hr-Pending-Attendance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-approve-attendance-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Attendance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-reject-attendance-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Attendance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>  
<?php } ?>
<?php if(in_array("67", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Leave') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>HR Leave Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="hr-pending-leave-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='Hr-Pending-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-approve-leave-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="hr-reject-leave-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>
<?php } ?>

<?php if(in_array("160", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Leave') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Finance Expense Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="account-pending-expense-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='Hr-Pending-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="account-approve-expense-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="account-reject-expense-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>
<?php } ?>
<?php if(in_array("161", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Leave') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Finance Petty Cash Request</div>
</a>
<ul class="sidenav-menu">
 <li class="sidenav-item">
<a href="account-pending-pretty-cash-request.php" class="sidenav-link">
<div>Pending Requests</div>
<?php if($Page=='Hr-Pending-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="account-approve-pretty-cash-request.php" class="sidenav-link">
<div>Approved Requests</div>
<?php if($Page=='HR-Approve-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="account-reject-pretty-cash-request.php" class="sidenav-link">
<div>Rejected Requests</div>
<?php if($Page=='HR-Reject-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 </ul>
</li>
<?php } ?>

<?php if(in_array("4", $Options) || in_array("5", $Options) || in_array("8", $Options)) {?>
         <li class="sidenav-item <?php if($MainPage=='Petty-Expenses') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Pending Requests</div>
</a>
<ul class="sidenav-menu">
    <?php if(in_array("4", $Options)) {?>
     <li class="sidenav-item">
            <a href="all-pending-expenses.php" class="sidenav-link">
                <div>Expenses</div>
                <?php if($Page=='All-Pending-Expenses') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
        <?php } if(in_array("5", $Options)) {?>
        <li class="sidenav-item">
<a href="all-pending-pretty-cash-request.php" class="sidenav-link">
<div>Petty Cash</div>
<?php if($Page=='All-Pending-Pretty-Cash-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("8", $Options)) {?>
 <li class="sidenav-item">
            <a href="all-pending-attendance-request.php" class="sidenav-link">
                <div>Attendance</div>
                <?php if($Page=='All-Pending-Expenses') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>

        <li class="sidenav-item">
            <a href="all-pending-attendance-request.php" class="sidenav-link">
                <div>Leave</div>
                <?php if($Page=='All-Pending-Expenses') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>

        <li class="sidenav-item">
            <a href="all-pending-attendance-request.php" class="sidenav-link">
                <div>Resignation</div>
                <?php if($Page=='All-Pending-Expenses') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
        <?php } ?>
 </ul>
</li>  



<?php } if(in_array("89", $Options) || in_array("90", $Options) || in_array("93", $Options) || in_array("64", $Options) || in_array("67", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='Petty-Expenses') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Approved Requests</div>
</a>
<ul class="sidenav-menu">
    <?php if(in_array("89", $Options)) {?>
     <li class="sidenav-item">
            <a href="all-approve-expenses.php?FromDate=<?php echo date('Y-m-d');?>&ToDate=<?php echo date('Y-m-d');?>&Search=Search" class="sidenav-link">
                <div>Expenses</div>
                <?php if($Page=='All-Pending-Expenses') {?>
                <div class="pl-1 ml-auto">
                    <span class="badge badge-dot badge-primary"></span>
                </div>
                <?php } ?>
            </a>
        </li>
        <?php } if(in_array("90", $Options)) {?>
        <li class="sidenav-item">
<a href="all-approve-pretty-cash-request.php" class="sidenav-link">
<div>Petty Cash</div>
<?php if($Page=='All-Pending-Pretty-Cash-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("93", $Options)) {?>
<li class="sidenav-item">
<a href="all-approve-attendance-request.php" class="sidenav-link">
<div>Attendance</div>
<?php if($Page=='All-Approve-Attendance-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("67", $Options)) {?>
<li class="sidenav-item">
<a href="hr-approve-leave-request.php" class="sidenav-link">
<div>Leave</div>
<?php if($Page=='HR-Approve-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("64", $Options)) {?>
<li class="sidenav-item">
<a href="hr-approve-resign-request.php" class="sidenav-link">
<div>Resignation</div>
<?php if($Page=='HR-Approve-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

        <?php } ?>
 </ul>
</li>  


<?php } if(in_array("64", $Options) || in_array("67", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='HR-Leave' || $MainPage=='HR-Resign') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Rejected Requests</div>
</a>
<ul class="sidenav-menu">
<?php if(in_array("67", $Options)) {?>
<li class="sidenav-item">
<a href="hr-reject-leave-request.php" class="sidenav-link">
<div>Leave</div>
<?php if($Page=='HR-Reject-Leave-Request' || $Page=='Hr-Reject-Leave-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("64", $Options)) {?>
<li class="sidenav-item">
<a href="hr-reject-resign-request.php" class="sidenav-link">
<div>Resignation</div>
<?php if($Page=='HR-Reject-Resign-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
 </ul>
</li>  
<?php } ?>

<?php if(in_array("19", $Options) || in_array("87", $Options)) {?>
        <li class="sidenav-item <?php if($MainPage=='Cash-Book') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">

<div>Cash Book</div>
</a>
<ul class="sidenav-menu">
    <?php if(in_array("85", $Options)) {?>
     <li class="sidenav-item">
<a href="add-cash-book.php" class="sidenav-link">

<div>Add Cash Book</div>
<?php if($Page=='Add-Cash-Book') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("147", $Options)) {?><li class="sidenav-item">
<a href="view-cash-book.php?FromDate=<?php echo date('Y-m-d');?>&ToDate=<?php echo date('Y-m-d');?>" class="sidenav-link"> 

<div>View Cash Book</div>
<?php if($Page=='View-Cash-Book') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("148", $Options)) {?> <li class="sidenav-item">
<a href="pending-cash-report.php" class="sidenav-link">

<div>Pending Cash Report</div>
<?php if($Page=='Franchise-Outstanding') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("149", $Options)) {?>    <li class="sidenav-item">
<a href="fr-bill-outstanding.php" class="sidenav-link">

<div>Cash & Online Collection Report</div>
<?php if($Page=='Franchise-Outstanding') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("87", $Options) || in_array("168", $Options)) {?>
 <li class="sidenav-item">
<a href="pending-cash-book-request.php" class="sidenav-link">

<div>Pending Cash Book Request</div>
<?php if($Page=='Pending-Cash-Book-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("150", $Options)) {?><li class="sidenav-item">
<a href="approve-cash-book-request.php" class="sidenav-link">

<div>Approved Cash Book</div>
<?php if($Page=='Approve-Cash-Book-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("151", $Options)) {?><li class="sidenav-item">
<a href="reject-cash-book-request.php" class="sidenav-link">

<div>Rejected Cash Book</div>
<?php if($Page=='Reject-Cash-Book-Request') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
    <?php } ?>
 </ul>
</li>   
<?php } ?>

<?php if(in_array("77", $Options) || in_array("79", $Options) || in_array("81", $Options) || in_array("82", $Options) || in_array("83", $Options) || in_array("84", $Options) || in_array("96", $Options) || in_array("97", $Options) || in_array("102", $Options)){?>
<li class="sidenav-item <?php if($MainPage=='Report') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Reports</div>
</a>
<ul class="sidenav-menu"> 
<?php  if(in_array("120", $Options)){?>
 <li class="sidenav-item">
<a href="generate-salary-sheet.php" class="sidenav-link">
<div>Generate Salary Sheet</div>
<?php if($Page=='Employee-Wallet-Outstanding-2') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>

<?php } if(in_array("81", $Options)){?>
<li class="sidenav-item">
<a href="pump-attendance-report.php" class="sidenav-link">
<div>Employee Pump Attendance Report</div>
<?php if($Page=='Attendance-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="attendance-report-new.php" class="sidenav-link">
<div>Employee Attendance Report</div>
<?php if($Page=='Attendance-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<li class="sidenav-item">
<a href="attendance-report-month-wise.php" class="sidenav-link">
<div>Employee Attendance Report (Month Wise)</div>
<?php if($Page=='Attendance-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("98", $Options)){?>
<li class="sidenav-item">
<a href="attendance-report-percentage.php" class="sidenav-link">
<div>Employee Attendance Report (Percentage)</div>
<?php if($Page=='Attendance-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("82", $Options)){?>
<li class="sidenav-item">
<a href="employee-wallet-report.php" class="sidenav-link">
<div>Employee Wallet Report</div>
<?php if($Page=='Employee-Wallet-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("83", $Options)){?>

 <li class="sidenav-item">
<a href="employee-wallet-outstanding.php" class="sidenav-link">
<div>Employee Wallet Outstanding</div>
<?php if($Page=='Employee-Wallet-Outstanding') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("84", $Options)){?>
 <li class="sidenav-item">
<a href="employee-wallet-outstanding-2.php" class="sidenav-link">
<div>Employee Wallet Outstanding 2</div>
<?php if($Page=='Employee-Wallet-Outstanding-2') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("96", $Options)){?>
 <li class="sidenav-item">
<a href="daily-mis-joining.php" class="sidenav-link">
<div>Daily MIS – Joining</div>
<?php if($Page=='Employee-Wallet-Outstanding-2') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("97", $Options)){?>
 <li class="sidenav-item">
<a href="daily-mis-attrition.php" class="sidenav-link">
<div>Daily MIS – Attrition</div>
<?php if($Page=='Employee-Wallet-Outstanding-2') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } if(in_array("26", $Options)){?>
 <li class="sidenav-item">
<a href="expenses-report.php" class="sidenav-link">
<div>Expense Report</div>
<?php if($Page=='Expense-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 <?php } if(in_array("27", $Options)){?>
 <li class="sidenav-item">
<a href="expense-summary-report.php" class="sidenav-link">
<div>Expense Summary Report</div>
<?php if($Page=='Expense-Summary-Report') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
 


</ul>
</li> 
<?php } ?>

   
<?php if(in_array("162", $Options) || in_array("163", $Options) || in_array("164", $Options) || in_array("165", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='Maintenance-Report' || $MainPage=='Cleanliness-Report' || $MainPage=='Housekeeping-Report') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Pump Reports</div>
</a>
<ul class="sidenav-menu">
 <?php if(in_array("163", $Options)) {?><li class="sidenav-item">
<a href="admin-view-maintenance.php" class="sidenav-link">
<div>View Maintenance</div>
<?php if($Page=='View-Maintenance') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 <?php } if(in_array("164", $Options)) {?><li class="sidenav-item">
<a href="admin-view-cleanliness.php" class="sidenav-link">
<div>View Cleanliness</div>
<?php if($Page=='View-Cleanliness') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
 <?php } if(in_array("165", $Options)) {?><li class="sidenav-item">
<a href="admin-view-housekeeping.php" class="sidenav-link">
<div>View Housekeeping</div>
<?php if($Page=='View-Housekeeping') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
</ul>
</li>
<?php } ?>
      <?php if(in_array("36", $Options) || in_array("63", $Options) || in_array("74", $Options) || in_array("75", $Options) || in_array("114", $Options)){?>
        <li class="sidenav-item <?php if($MainPage=='Financial-Management') {?> open active <?php } ?>">
            <a href="javascript:" class="sidenav-link sidenav-toggle">
                <div>Financial Management</div>
            </a>
            <ul class="sidenav-menu">
                <?php if(in_array("36", $Options)){?>
                <li class="sidenav-item">
                    <a href="view-advance-salary.php" class="sidenav-link">
                        <div>Advance Salary</div>
                        <?php if($Page=='Advance-Salary') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <?php } if(in_array("63", $Options)){?>
                <li class="sidenav-item">
                    <a href="advance-request.php" class="sidenav-link">
                        <div>Admin Advance Request</div>
                        <?php if($Page=='Advance-Request') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <?php } if(in_array("114", $Options)){?>
                <li class="sidenav-item">
                    <a href="add-salary-slip.php" class="sidenav-link">
                        <div>Salary Slip</div>
                        <?php if($Page=='Amount-Request') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <?php } if(in_array("74", $Options)){?>
                <li class="sidenav-item">
                    <a href="amount-request.php" class="sidenav-link">
                        <div>Withdraw Amount Request</div>
                        <?php if($Page=='Amount-Request') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <?php } if(in_array("75", $Options)){?>
                <li class="sidenav-item">
                    <a href="wallet.php" class="sidenav-link">
                        <div>Wallet</div>
                        <?php if($Page=='Wallet') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>
<?php if(in_array("14", $Options) || in_array("153", $Options)) {?>
<li class="sidenav-item <?php if($MainPage=='Task') {?> open active <?php } ?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div>Tasks</div>
</a>
<ul class="sidenav-menu">
   <?php if(in_array("14", $Options)) {?>  
<li class="sidenav-item">
<a href="add-task2.php" class="sidenav-link">
<div>Add Task</div>
<?php if($Page=='Add-Task') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>
<?php if(in_array("153", $Options)) {?><li class="sidenav-item">
<a href="view-task2.php" class="sidenav-link">
<div>View Tasks</div>
<?php if($Page=='View-Task') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>

</ul>
</li>
<?php } ?>

<?php if(in_array("175", $Options)) {?>
<li class="sidenav-item">
<a href="gogass-connect-videos.php" class="sidenav-link">
<div>Gogass Connect Videos</div>
<?php if($Page=='Gogass-Connect-Videos') {?>
<div class="pl-1 ml-auto">
<span class="badge badge-dot badge-primary"></span>
</div>
<?php } ?>
</a>
</li>
<?php } ?>

        <li class="sidenav-item <?php if($MainPage=='Account') {?> open active <?php } ?>">
            <a href="javascript:" class="sidenav-link sidenav-toggle">
                
                <div><?php echo $row77['Fname']." ".$row77['Lname']; ?></div>
            </a>
            <ul class="sidenav-menu">

                <li class="sidenav-item ">
                    <a href="change-password.php" class="sidenav-link">
                        <div><i class="feather icon-unlock text-muted"></i> Change Password</div>
                        <?php if($Page=='Change-Password') {?>
                        <div class="pl-1 ml-auto">
                            <span class="badge badge-dot badge-primary"></span>
                        </div>
                        <?php } ?>
                    </a>
                </li>
                <li class="sidenav-item ">
                    <a href="logout.php" class="sidenav-link">
                        <div><i class="feather icon-power text-danger"></i> Log Out</div>
                    </a>
                </li>
                
            </ul>
        </li>

    </ul>
</div>
</div>


