<?php include 'loader.php';

$appName = 'control_panel_maha'; // or 'billsoftappadmin2025'
$sessionId = session_id();
$conn->query("DELETE FROM tbl_active_admin WHERE session_id='$user_id'");
$conn->query("INSERT INTO tbl_active_admin (app_name, session_id, last_login)
              VALUES ('$appName', '$user_id', NOW())");

$sql = "SELECT * FROM tbl_active_admin WHERE app_name='$appName' AND session_id='$user_id' LIMIT 1";
$rncnt = getRow($sql);
if($rncnt>0){}else{
   unset($_SESSION['UserId']);
unset($_SESSION['Admin']);
unset($_SESSION['Roll']);?>
<script language="javascript">
window.location.href="index.php";
</script>
<?php }
?>
<?php
function hasOpt($id, $Options){
    return in_array((string)$id, $Options);
}

function isActive($page, $Page){
    return $page === $Page;
}

function openMenu($key, $MainPage){
    return $key === $MainPage ? 'open active' : '';
}
?>
<?php
$MENU = [

/* ================= COMPANY DASHBOARDS ================= */
'Company-Dashboard' => [
    'title' => 'Company Dashboards',
    'options' => [108,109,110,111,112,113],
    'items' => [
        ['opt'=>108,'title'=>'Feedback Dashboard','url'=>'feedback-dashboard.php'],
        ['opt'=>108,'title'=>'Sales Dashboard','url'=>'sales-dashboard.php'],
        ['opt'=>109,'title'=>'HR Dashboard','url'=>'hr-dashboard.php'],
        ['opt'=>110,'title'=>'Account Dashboard','url'=>'account-dashboard.php'],
        ['opt'=>111,'title'=>'Franchise Dashboard','url'=>'franchise-dashboard.php'],
        ['opt'=>112,'title'=>'Project Dashboard','url'=>'project-dashboard.php'],
        ['opt'=>113,'title'=>'Stock Dashboard','url'=>'stock-dashboard.php'],
    ]
],

/* ================= MAIN DASHBOARD ================= */
'Dashboard' => [
    'title'=>'Dashboard',
    'items'=>[
        ['opt'=>null,'title'=>'Main Dashboard','url'=>'dashboard.php'],
        ['opt'=>1,'title'=>'Sub Zone Expense vs Sale','url'=>'expense-sale-dashboard.php'],
        ['opt'=>2,'title'=>'Zone Expense vs Sale','url'=>'expense-sale-dashboard.php?value=zone'],
        ['opt'=>3,'title'=>'Franchise Expense vs Sale','url'=>'expense-sale-report.php'],
        ['opt'=>95,'title'=>'Employee Dashboard','url'=>'employee-dashboard.php'],
    ]
],

/* ================= ATTENDANCE ================= */
'Attendance' => [
    'title'=>'Attendance',
    'options'=>[35,115],
    'items'=>[
        ['opt'=>115,'title'=>'Mark / Update Attendance','url'=>'update-attendance.php'],
        ['opt'=>35,'title'=>'Day Attendance','url'=>'add-attendance.php'],
        ['opt'=>35,'title'=>'Night Attendance','url'=>'night-attendance.php'],
        ['opt'=>35,'title'=>'Day End Attendance','url'=>'end-attendance.php'],
        ['opt'=>35,'title'=>'Night End Attendance','url'=>'night-end-attendance.php'],
    ]
],

/* ================= ALL PENDING REQUESTS ================= */
'Pending-Requests' => [
    'title'=>'All Pending Requests',
    'options'=>[4,5,6,7,8],
    'items'=>[
        ['opt'=>4,'title'=>'Pending Employee Expenses','url'=>'all-pending-expenses.php'],
        ['opt'=>5,'title'=>'Pending Petty Cash Requests','url'=>'all-pending-pretty-cash-request.php'],
        ['opt'=>6,'title'=>'Pending Vendor Expense Requests','url'=>'all-pending-vendor-exepense-request.php'],
        ['opt'=>7,'title'=>'Pending NSO Vendor Expense Requests','url'=>'all-pending-nso-vendor-exepense-request.php'],
        ['opt'=>8,'title'=>'Pending Attendance Requests','url'=>'all-pending-attendance-request.php'],
    ]
],

/* ================= ALL APPROVED REQUESTS ================= */
'Approved-Requests' => [
    'title'=>'All Approved Requests',
    'options'=>[89,90,91,92,93],
    'items'=>[
        ['opt'=>89,'title'=>'Approved Employee Expenses','url'=>'all-approve-expenses.php'],
        ['opt'=>90,'title'=>'Approved Petty Cash Requests','url'=>'all-approve-pretty-cash-request.php'],
        ['opt'=>91,'title'=>'Approved Vendor Expenses','url'=>'all-approve-vendor-exepense-request.php'],
        ['opt'=>92,'title'=>'Approved NSO Vendor Expenses','url'=>'all-approve-nso-vendor-exepense-request.php'],
        ['opt'=>93,'title'=>'Approved Attendance Requests','url'=>'all-approve-attendance-request.php'],
    ]
],

/* ================= CASH BOOK ================= */
'Cash-Book' => [
    'title'=>'Cash Book',
    'options'=>[19,87],
    'items'=>[
        ['opt'=>85,'title'=>'Add Cash Book','url'=>'add-cash-book.php'],
        ['opt'=>null,'title'=>'View Cash Book','url'=>'view-cash-book.php'],
        ['opt'=>null,'title'=>'Pending Cash Report','url'=>'pending-cash-report.php'],
        ['opt'=>null,'title'=>'Cash & Online Collection','url'=>'fr-bill-outstanding.php'],
        ['opt'=>87,'title'=>'Pending Cash Book Requests','url'=>'pending-cash-book-request.php'],
        ['opt'=>87,'title'=>'Approved Cash Book Requests','url'=>'approve-cash-book-request.php'],
        ['opt'=>87,'title'=>'Rejected Cash Book Requests','url'=>'reject-cash-book-request.php'],
    ]
],

/* ================= REPORTS ================= */
'Reports' => [
    'title'=>'Reports',
    'options'=>[21,22,23,24,25,26,27,77,79,80,81,82,83,84,96,97,102,104,105,106],
    'items'=>[
        ['opt'=>21,'title'=>'Daily Sale Report','url'=>'daily-sale-report.php'],
        ['opt'=>22,'title'=>'Daily Sale Report (V2)','url'=>'daily-sale-report-2.php'],
        ['opt'=>23,'title'=>'Weekly Sale Report','url'=>'weekly-sale-report.php'],
        ['opt'=>24,'title'=>'Weekly Sale Report (V2)','url'=>'weekly-sale-report-2.php'],
        ['opt'=>25,'title'=>'Item Wise Sale Report','url'=>'item-wise-sale-report.php'],
        ['opt'=>26,'title'=>'Expense Report','url'=>'expenses-report.php'],
        ['opt'=>27,'title'=>'Expense Summary Report','url'=>'expense-summary-report.php'],
        ['opt'=>77,'title'=>'Franchise Daily Checklist','url'=>'franchise-daily-survey-report.php'],
        ['opt'=>79,'title'=>'Franchise Query Report','url'=>'franchise-query-report.php'],
        ['opt'=>80,'title'=>'Employee Task Report','url'=>'employee-daily-report.php'],
        ['opt'=>81,'title'=>'Attendance Report','url'=>'attendance-report-new.php'],
        ['opt'=>82,'title'=>'Employee Wallet Report','url'=>'employee-wallet-report.php'],
        ['opt'=>83,'title'=>'Employee Wallet Outstanding','url'=>'employee-wallet-outstanding.php'],
        ['opt'=>84,'title'=>'Employee Wallet Outstanding 2','url'=>'employee-wallet-outstanding-2.php'],
        ['opt'=>96,'title'=>'Daily MIS Joining','url'=>'daily-mis-joining.php'],
        ['opt'=>97,'title'=>'Daily MIS Attrition','url'=>'daily-mis-attrition.php'],
        ['opt'=>102,'title'=>'Cash Handover Report','url'=>'cash-handover-report.php'],
        ['opt'=>104,'title'=>'Stock Available Report','url'=>'stock-available-report.php'],
        ['opt'=>105,'title'=>'Daily Wise Sale Report','url'=>'daily-wise-sale-report.php'],
        ['opt'=>106,'title'=>'Shop Session Report','url'=>'shop-open-close-report.php'],
    ]
],
/* ================= ALL EXPENSES (VIEW) ================= */
'All-Expenses' => [
    'title'=>'All Expenses',
    'options'=>[9,12,13,15,16],
    'items'=>[
        ['opt'=>9,'title'=>'All Employee Expenses','url'=>'all-employee-expenses.php'],
        ['opt'=>12,'title'=>'All Petty Cash Requests','url'=>'all-pretty-cash-expenses.php'],
        ['opt'=>13,'title'=>'All Vendor Expense Requests','url'=>'all-vendor-exepense-request.php'],
        ['opt'=>15,'title'=>'All NSO Vendor Expense Requests','url'=>'all-nso-vendor-exepense-request.php'],
        ['opt'=>16,'title'=>'All Attendance Requests','url'=>'all-attendance-request.php'],
    ]
],

/* ================= ACCOUNT VENDOR EXPENSES ================= */
'Account-Vendor-Expenses' => [
    'title'=>'Account Vendor Expenses',
    'options'=>[17],
    'items'=>[
        ['opt'=>17,'title'=>'All Pending Expenses','url'=>'all-pending-account-vendor-expenses.php'],
        ['opt'=>17,'title'=>'Pending Expense Request','url'=>'manager-vendor-pending-expense-request.php'],
        ['opt'=>17,'title'=>'Approved Expense Requests','url'=>'manager-vendor-approve-expense-request.php'],
        ['opt'=>17,'title'=>'Rejected Expense Requests','url'=>'manager-vendor-reject-expense-request.php'],
    ]
],

/* ================= ACCOUNT NSO VENDOR EXPENSES ================= */
'Account-NSO-Vendor-Expenses' => [
    'title'=>'Account NSO Vendor Expenses',
    'options'=>[18],
    'items'=>[
        ['opt'=>18,'title'=>'Pending Expense Request','url'=>'manager-nso-vendor-pending-expense-request.php'],
        ['opt'=>18,'title'=>'Approved Expense Requests','url'=>'manager-nso-vendor-approve-expense-request.php'],
        ['opt'=>18,'title'=>'Rejected Expense Requests','url'=>'manager-nso-vendor-reject-expense-request.php'],
    ]
],

/* ================= CASH BOOK ================= */
'Cash-Book' => [
    'title'=>'Cash Book',
    'options'=>[19,85,87],
    'items'=>[
        ['opt'=>85,'title'=>'Add Cash Book','url'=>'add-cash-book.php'],
        ['opt'=>19,'title'=>'View Cash Book','url'=>'view-cash-book.php'],
        ['opt'=>19,'title'=>'Pending Cash Report','url'=>'pending-cash-report.php'],
        ['opt'=>19,'title'=>'Cash & Online Collection','url'=>'fr-bill-outstanding.php'],
        ['opt'=>87,'title'=>'Pending Cash Book Request','url'=>'pending-cash-book-request.php'],
        ['opt'=>87,'title'=>'Approved Cash Book Requests','url'=>'approve-cash-book-request.php'],
        ['opt'=>87,'title'=>'Rejected Cash Book Requests','url'=>'reject-cash-book-request.php'],
    ]
],

/* ================= PAY VENDOR AMOUNT ================= */
'Vendor-Payment' => [
    'title'=>'Pay Vendor Amount',
    'options'=>[47],
    'items'=>[
        ['opt'=>47,'title'=>'Pending Payment','url'=>'view-payable-amount-vendors.php'],
        ['opt'=>47,'title'=>'Pay All At Once','url'=>'pay-all-exp-amount-to-vendor.php'],
        ['opt'=>47,'title'=>'Payment Done','url'=>'view-payment-done-amount-vendors.php'],
    ]
],

/* ================= PAY NSO VENDOR AMOUNT ================= */
'NSO-Vendor-Payment' => [
    'title'=>'Pay NSO Vendor Amount',
    'options'=>[48],
    'items'=>[
        ['opt'=>48,'title'=>'Pending Payment','url'=>'view-payable-amount-nso-vendors.php'],
        ['opt'=>48,'title'=>'Pay All At Once','url'=>'pay-all-exp-amount-to-nso-vendor.php'],
        ['opt'=>48,'title'=>'Payment Done','url'=>'view-payment-done-amount-nso-vendors.php'],
    ]
],
/* ================= EMPLOYEE EXPENSES BELOW 2000 ================= */
'Emp-Expense-Below-2000' => [
    'title'=>'Employee Expenses Below ₹2000',
    'options'=>[116],
    'items'=>[
        ['opt'=>116,'title'=>'Pending Requests','url'=>'employee-pending-expense-request-below.php'],
        ['opt'=>116,'title'=>'Approved Requests','url'=>'employee-approve-expense-request-below.php'],
        ['opt'=>116,'title'=>'Rejected Requests','url'=>'employee-reject-expense-request-below.php'],
    ]
],

/* ================= ADMIN VENDOR EXPENSES BELOW 2000 ================= */
'Vendor-Expense-Below-2000' => [
    'title'=>'Admin Vendor Expenses Below ₹2000',
    'options'=>[119],
    'items'=>[
        ['opt'=>119,'title'=>'Pending Requests','url'=>'account-vendor-pending-expense-request-below.php'],
        ['opt'=>119,'title'=>'Approved Requests','url'=>'account-vendor-approve-expense-request-below.php'],
        ['opt'=>119,'title'=>'Rejected Requests','url'=>'account-vendor-reject-expense-request-below.php'],
    ]
],

/* ================= HR ATTENDANCE REQUEST ================= */
'HR-Attendance' => [
    'title'=>'HR Attendance Request',
    'options'=>[66],
    'items'=>[
        ['opt'=>66,'title'=>'Pending Requests','url'=>'hr-pending-attendance-request.php'],
        ['opt'=>66,'title'=>'Approved Requests','url'=>'hr-approve-attendance-request.php'],
        ['opt'=>66,'title'=>'Rejected Requests','url'=>'hr-reject-attendance-request.php'],
    ]
],

/* ================= BDM ATTENDANCE REQUEST ================= */
'BDM-Attendance' => [
    'title'=>'BDM Attendance Request',
    'options'=>[118],
    'items'=>[
        ['opt'=>118,'title'=>'Pending Requests','url'=>'bdm-pending-attendance-request.php'],
        ['opt'=>118,'title'=>'Approved Requests','url'=>'bdm-approve-attendance-request.php'],
        ['opt'=>118,'title'=>'Rejected Requests','url'=>'bdm-reject-attendance-request.php'],
    ]
],

/* ================= MANAGER ATTENDANCE REQUEST ================= */
'Manager-Attendance' => [
    'title'=>'Manager Attendance Request',
    'options'=>[70],
    'items'=>[
        ['opt'=>70,'title'=>'Pending Requests','url'=>'manager-pending-attendance-request.php'],
        ['opt'=>70,'title'=>'Approved Requests','url'=>'manager-approve-attendance-request.php'],
        ['opt'=>70,'title'=>'Rejected Requests','url'=>'manager-reject-attendance-request.php'],
    ]
],

/* ================= HR LEAVE REQUEST ================= */
'HR-Leave' => [
    'title'=>'HR Leave Request',
    'options'=>[67],
    'items'=>[
        ['opt'=>67,'title'=>'Pending Requests','url'=>'hr-pending-leave-request.php'],
        ['opt'=>67,'title'=>'Approved Requests','url'=>'hr-approve-leave-request.php'],
        ['opt'=>67,'title'=>'Rejected Requests','url'=>'hr-reject-leave-request.php'],
    ]
],

/* ================= MANAGER LEAVE REQUEST ================= */
'Manager-Leave' => [
    'title'=>'Manager Leave Request',
    'options'=>[71],
    'items'=>[
        ['opt'=>71,'title'=>'Pending Requests','url'=>'manager-pending-leave-request.php'],
        ['opt'=>71,'title'=>'Approved Requests','url'=>'manager-approve-leave-request.php'],
        ['opt'=>71,'title'=>'Rejected Requests','url'=>'manager-reject-leave-request.php'],
    ]
],

/* ================= HR ADVANCE REQUEST ================= */
'HR-Advance' => [
    'title'=>'HR Advance Request',
    'options'=>[65],
    'items'=>[
        ['opt'=>65,'title'=>'Pending Requests','url'=>'hr-pending-advance-request.php'],
        ['opt'=>65,'title'=>'Approved Requests','url'=>'hr-approve-advance-request.php'],
        ['opt'=>65,'title'=>'Rejected Requests','url'=>'hr-reject-advance-request.php'],
    ]
],

/* ================= MANAGER ADVANCE REQUEST ================= */
'Manager-Advance' => [
    'title'=>'Manager Advance Request',
    'options'=>[69],
    'items'=>[
        ['opt'=>69,'title'=>'Pending Requests','url'=>'manager-pending-advance-request.php'],
        ['opt'=>69,'title'=>'Approved Requests','url'=>'manager-approve-advance-request.php'],
        ['opt'=>69,'title'=>'Rejected Requests','url'=>'manager-reject-advance-request.php'],
    ]
],

/* ================= HR RESIGN REQUEST ================= */
'HR-Resign' => [
    'title'=>'HR Resign Request',
    'options'=>[64],
    'items'=>[
        ['opt'=>64,'title'=>'Pending Requests','url'=>'hr-pending-resign-request.php'],
        ['opt'=>64,'title'=>'Approved Requests','url'=>'hr-approve-resign-request.php'],
        ['opt'=>64,'title'=>'Rejected Requests','url'=>'hr-reject-resign-request.php'],
    ]
],

/* ================= MANAGER RESIGN REQUEST ================= */
'Manager-Resign' => [
    'title'=>'Manager Resign Request',
    'options'=>[68],
    'items'=>[
        ['opt'=>68,'title'=>'Pending Requests','url'=>'manager-pending-resign-request.php'],
        ['opt'=>68,'title'=>'Approved Requests','url'=>'manager-approve-resign-request.php'],
        ['opt'=>68,'title'=>'Rejected Requests','url'=>'manager-reject-resign-request.php'],
    ]
],

/* ================= HR SALARY EXPENSES ================= */
'HR-Salary' => [
    'title'=>'HR Salary Expenses',
    'options'=>[45],
    'items'=>[
        ['opt'=>45,'title'=>'Pending Requests','url'=>'hr-pending-expense-request.php'],
        ['opt'=>45,'title'=>'Approved Requests','url'=>'hr-approve-expense-request.php'],
        ['opt'=>45,'title'=>'Rejected Requests','url'=>'hr-reject-expense-request.php'],
    ]
],

/* ================= ADVANCE SALARY ================= */
'Advance-Salary' => [
    'title'=>'Advance Salary',
    'options'=>[36],
    'items'=>[
        ['opt'=>36,'title'=>'View Advance Salary','url'=>'view-advance-salary.php'],
    ]
],

/* ================= SALARY SLIP ================= */
'Salary-Slip' => [
    'title'=>'Salary Slip',
    'options'=>[114],
    'items'=>[
        ['opt'=>114,'title'=>'Generate / View Salary Slip','url'=>'add-salary-slip.php'],
    ]
],

/* ================= ACCOUNT / ADMIN ADVANCE REQUEST ================= */
'Account-Admin-Advance' => [
    'title'=>'Account / Admin Advance Request',
    'options'=>[63],
    'items'=>[
        ['opt'=>63,'title'=>'Advance Requests','url'=>'advance-request.php'],
    ]
],
/* ================= MASTERS ================= */
'Masters' => [
    'title'=>'Masters',
    'options'=>[51],
    'items'=>[
        ['opt'=>51,'title'=>'Country','url'=>'country.php'],
        ['opt'=>51,'title'=>'State','url'=>'state.php'],
        ['opt'=>51,'title'=>'City','url'=>'city.php'],
        ['opt'=>51,'title'=>'Popup Image','url'=>'popup-image.php'],
        ['opt'=>51,'title'=>'Type Of Vendor','url'=>'common-master.php?pageid=1'],
        ['opt'=>51,'title'=>'Designation','url'=>'user-type.php'],
        ['opt'=>51,'title'=>'Departments','url'=>'departments.php'],
        ['opt'=>51,'title'=>'Franchise Locations','url'=>'franchaise-location.php'],
        ['opt'=>51,'title'=>'Model Type','url'=>'common-master.php?pageid=2'],
        ['opt'=>51,'title'=>'Download Center','url'=>'view-upload-pdfs.php'],
        ['opt'=>51,'title'=>'MahaTube','url'=>'video-gallery.php'],
        ['opt'=>51,'title'=>'Image Gallery','url'=>'image-gallery.php'],
        ['opt'=>51,'title'=>'Cashback Amount','url'=>'cashback-amount.php'],
        ['opt'=>51,'title'=>'Shopping Cashback Price Range','url'=>'sale-price-range.php'],
        ['opt'=>51,'title'=>'Add Money Cashback Price Range','url'=>'add-money-price-range.php'],
        ['opt'=>51,'title'=>'Outlet Audit Category','url'=>'outlet-audit-category.php'],
        ['opt'=>51,'title'=>'Outlet Audit Questions','url'=>'outlet-audit-questions.php'],
    ]
],

/* ================= FRANCHISE ================= */
'Franchise' => [
    'title'=>'Franchise',
    'options'=>[52,53,54,55],
    'items'=>[
        ['opt'=>52,'title'=>'Zone','url'=>'zones.php'],
        ['opt'=>53,'title'=>'Sub Zone','url'=>'sub-zones.php'],
        ['opt'=>54,'title'=>'Assign Franchise To Zone','url'=>'view-assign-franchise-to-zone.php'],
        ['opt'=>55,'title'=>'Add Franchise','url'=>'add-customer.php'],
        ['opt'=>55,'title'=>'View Franchise','url'=>'view-customers.php'],
    ]
],

/* ================= EMPLOYEE ================= */
'Employee' => [
    'title'=>'Employee',
    'options'=>[56,94],
    'items'=>[
        ['opt'=>94,'title'=>'Employee Scheme','url'=>'employee-scheme.php'],
        ['opt'=>56,'title'=>'Add Employee','url'=>'add-employee.php'],
        ['opt'=>56,'title'=>'View Employee','url'=>'view-employee.php'],
        ['opt'=>56,'title'=>'Trainee Employee','url'=>'trainee-employee.php'],
        ['opt'=>56,'title'=>'Non Trainee Employee','url'=>'non-trainee-employee.php'],
        ['opt'=>56,'title'=>'Inactive Employees','url'=>'view-inactive-employee.php'],
        ['opt'=>56,'title'=>'Other Employee','url'=>'other-employee.php'],
        ['opt'=>56,'title'=>'Internship Employee','url'=>'internship-employee.php'],
        ['opt'=>56,'title'=>'COFO Employees','url'=>'view-cofo-employee.php'],
    ]
],

/* ================= VENDORS ================= */
'Vendors' => [
    'title'=>'Vendors',
    'options'=>[57,14],
    'items'=>[
        ['opt'=>14,'title'=>'Add Vendor','url'=>'add-vendor.php'],
        ['opt'=>57,'title'=>'View Vendors','url'=>'view-vendors.php'],
    ]
],

/* ================= BUSINESS PARTNER ================= */
'Business-Partner' => [
    'title'=>'Business Partner',
    'options'=>[58],
    'items'=>[
        ['opt'=>14,'title'=>'Add Business Partner','url'=>'add-freelancer-2.php'],
        ['opt'=>58,'title'=>'View My Partner','url'=>'view-freelancer-2.php'],
    ]
],

/* ================= FREELANCER ================= */
'Freelancer' => [
    'title'=>'Freelancer / Business Partner',
    'options'=>[59],
    'items'=>[
        ['opt'=>14,'title'=>'Add Business Partner','url'=>'add-freelancer.php'],
        ['opt'=>59,'title'=>'View Business Partner','url'=>'view-freelancer.php'],
    ]
],

/* ================= TASK ================= */
'Task' => [
    'title'=>'Task',
    'options'=>[14],
    'items'=>[
        ['opt'=>14,'title'=>'Add Task','url'=>'add-task2.php'],
        ['opt'=>14,'title'=>'View Task','url'=>'view-task2.php'],
        ['opt'=>14,'title'=>'Task Rating','url'=>'task-rating-report.php'],
    ]
],

/* ================= TICKET MANAGEMENT ================= */
'Ticket' => [
    'title'=>'Ticket Management',
    'options'=>[null],
    'items'=>[
        ['opt'=>null,'title'=>'Ticket Dashboard','url'=>'ticket_management/ticket-dashboard.php'],
    ]
],

/* ================= COMPLAINTS ================= */
'Complaints' => [
    'title'=>'Complaints',
    'options'=>[49],
    'items'=>[
        ['opt'=>49,'title'=>'Add Complaints','url'=>'add-complaints.php'],
        ['opt'=>49,'title'=>'View Complaints','url'=>'view-complaints.php'],
        ['opt'=>49,'title'=>'Allocate Complaints','url'=>'allocate-complaints.php'],
        ['opt'=>49,'title'=>'Pending Complaints','url'=>'view-complaints.php?Status=1'],
        ['opt'=>49,'title'=>'In Process Complaints','url'=>'view-complaints.php?Status=2'],
        ['opt'=>49,'title'=>'Rejected Complaints','url'=>'view-complaints.php?Status=3'],
        ['opt'=>49,'title'=>'Completed Complaints','url'=>'view-complaints.php?Status=4'],
    ]
],

/* ================= ASSET MANAGEMENT ================= */
'Asset' => [
    'title'=>'Asset Management',
    'options'=>[50],
    'items'=>[
        ['opt'=>50,'title'=>'Add Asset','url'=>'add-asset.php'],
        ['opt'=>50,'title'=>'View Assets','url'=>'view-assets.php'],
    ]
],

/* ================= WALLET ================= */
'Wallet' => [
    'title'=>'Wallet',
    'options'=>[74,75],
    'items'=>[
        ['opt'=>74,'title'=>'Withdraw Amount Request','url'=>'amount-request.php'],
        ['opt'=>75,'title'=>'Wallet','url'=>'wallet.php'],
    ]
],

/* ================= PROFIT & LOSS ================= */
'Profit-Loss' => [
    'title'=>'Profit & Loss',
    'options'=>[76],
    'items'=>[
        ['opt'=>76,'title'=>'View Profit & Loss','url'=>'view-profit-loss.php'],
    ]
],

/* ================= USER ACCOUNT ================= */
'Account' => [
    'title'=>'Account',
    'items'=>[
        ['title'=>'Company Profile','url'=>'company-information.php'],
        ['title'=>'Change Password','url'=>'change-password.php'],
        ['title'=>'Logout','url'=>'logout.php'],
    ]
],

];


?>

<!-- YOUR PAGE HTML / PHP STARTS BELOW -->

<div class="sidenav bg-dark">
<div id="layout-sidenav" class=" <!--container--> layout-sidenav-horizontal sidenav-horizontal flex-grow-0 bg-dark" style="padding-left:15px;padding-right:15px;">
     <div class="app-brand demo">
                    <span class="app-brand-logo demo">
                        <a href="dashboard.php"><img src="logo5.png" alt="Brand Logo" class="img-fluid" style="width: 60px;"></a> 
                    </span>
                    <h3 style="font-size:18px; padding-left:10px;padding-top:10px;">Maha Chai</h3>
                   <!-- <a href="dashboard.php" class="app-brand-text demo sidenav-text font-weight-normal ml-2"><?php echo $Proj_Title; ?></a>-->
                    <a href="javascript:" class="layout-sidenav-toggle sidenav-link text-large ml-auto">
                        <i class="ion ion-md-menu align-middle"></i>
                    </a>
                </div>
                <div class="sidenav-divider mt-0"></div>
  <ul class="sidenav-inner">
<?php foreach($MENU as $key=>$group){ 
    $showGroup = false;

    if(empty($group['options'])) $showGroup = true;
    else foreach($group['options'] as $op){ if(hasOpt($op,$Options)) $showGroup = true; }

    if(!$showGroup) continue;
?>
<li class="sidenav-item <?=openMenu($key,$MainPage)?>">
<a href="javascript:" class="sidenav-link sidenav-toggle">
<div><?= $group['title'] ?></div>
</a>
<ul class="sidenav-menu">
<?php foreach($group['items'] as $item){
    if($item['opt'] && !hasOpt($item['opt'],$Options)) continue;
?>
<li class="sidenav-item">
<a href="<?= $item['url'] ?>" class="sidenav-link">
<div><?= $item['title'] ?></div>
</a>
</li>
<?php } ?>
</ul>
</li>
<?php } ?>
</ul>

</div>
</div>
<script>
    setInterval(function() {
        console.log('ddd');
  fetch('ping.php'); // this can be a blank PHP file that only starts the session
}, 10000);
</script>

