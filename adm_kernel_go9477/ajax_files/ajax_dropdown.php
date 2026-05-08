<?php 
session_start();
include_once '../config.php';
$user_id = $_SESSION['Admin']['id'];
if($_POST['action'] == 'getState'){?>
    <option value="" selected="selected" disabled="">Select State</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_state WHERE CountryId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getCity'){?>
    <option value="" selected="selected" disabled="">Select City</option>
<?php 
    $StateId = $_POST['id'];
        $q = "select * from tbl_city WHERE StateId = '$StateId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getArea'){?>
    <option value="" selected="selected" disabled="">Select Area</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_area WHERE CityId = '$CityId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getCourse'){?>
    <option value="" selected="selected" disabled="">Select Course</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_courses WHERE ColgId = '$CityId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getCourse'){?>
    <option value="" selected="selected" disabled="">Select Course</option>
<?php 
    $DeptId = $_POST['id'];
        $q = "select * from tbl_courses WHERE DeptId = '$DeptId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }




if($_POST['action'] == 'getPartners'){?>
    <option value="" selected="selected" disabled="">Select Partner</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_users WHERE CatId = '$CityId' AND Status='1' AND Roll=3";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['Fname']; ?>"><?php echo $rw['Fname']; ?></option>
<?php } } 


if($_POST['action'] == 'getServicesDetails'){
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_courses WHERE id='$id'";
    $row = getRecord($sql);
    echo $row['Details'];


 }

 if($_POST['action'] == 'getServices'){?>
    <option value="all" selected="selected">All</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_courses WHERE CatId = '$CityId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

 if($_POST['action'] == 'getServices2'){?>
    <option value="" selected="selected" disabled>Select Service</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_courses WHERE CatId = '$CityId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['Name']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 


if($_POST['action'] == 'getBranch'){?>
    <option value="" selected="selected" disabled="">Select Branch</option>
<?php 
    $CityId = $_POST['id'];
        $q = "select * from tbl_users WHERE PartnerName = '$CityId' AND Status='1' AND Roll=6";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['Fname']; ?>"><?php echo $rw['Fname']; ?></option>
<?php } } 

if($_POST['action'] == 'getDiapostion'){?>
    <option value="all" selected="selected" >All</option>
<?php 
    $DeptId = $_POST['id'];
        $q = "select * from tbl_diapostion WHERE CatId = '$DeptId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['Name']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }



if($_POST['action'] == 'getProd'){?>
    <option value="" selected="selected" disabled>Select Product</option>
<?php 
    $DeptId = $_POST['id'];
        $q = "select * from tbl_products WHERE BrandId = '$DeptId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['ProductName']." (".$rw['PrdNo'].")"; ?></option>
<?php } }


if($_POST['action'] == 'getModelNo'){?>
    <option value="all" selected="selected" >All</option>
<?php 
    $DeptId = $_POST['id'];
        $q = "select * from tbl_stocks WHERE ModelNo = '$DeptId' AND BuyStatus='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['ProductNo']; ?>"><?php echo $rw['ProductNo']; ?></option>
<?php } } 

//shop 
if($_POST['action'] == 'getSubCat'){?>
  <option value="" selected="selected" disabled="">Select Sub Category</option>
<?php 
    $CatId = $_POST['id'];
        $q = "select * from sub_category WHERE CatId ='$CatId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }

if($_POST['action'] == 'getAttrValue'){?>
  <option value="" selected="selected" disabled="">--Select--</option>
<?php 
    $id = $_POST['id'];
        $q = "select * from attribute_value WHERE AttrNameId ='$id' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }

if($_POST['action'] == 'getAttrName'){?>
  <option value="" selected="selected" disabled="">Select Attribute Name</option>
<?php 
    $id = $_POST['id'];
        $q = "select * from attribute_name WHERE CatId ='$id' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }

if($_POST['action'] == 'getBrands'){?>
  <option value="" selected="selected" disabled="">Select Brand</option>
<?php 
    $CatId = $_POST['id'];
        $q = "select * from brands WHERE CatId ='$CatId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }

if($_POST['action'] == 'getMoreAttributes'){
    $i = $_POST['id'];?>
<tr id="row<?php echo $i;?>">
<td>
<select class="form-control" name="AttrName" id="AttrName<?php echo $i;?>" onchange="getAttrValue(<?php echo $i;?>,this.value);">
<option selected="" disabled="" value="">--Select--</option>
<?php 
        $q = "select * from attribute_name WHERE Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
</td>
<td>
<select class="form-control" name="AttrValue" id="AttrValue<?php echo $i;?>">
<option selected="" disabled="" value="">--Select--</option>
</select>
</td>
<td>
<input type="text" class="form-control" value="" onKeyPress="return isNumberKey(event)">
</td>
<td>
<input type="file" class="form-control">
</td>
<td>
<label class="switcher switcher-success">
<input type="checkbox" class="switcher-input" checked="">
<span class="switcher-indicator">
<span class="switcher-yes">
<span class="ion ion-md-checkmark"></span>
</span>
<span class="switcher-no">
<span class="ion ion-md-close"></span>
</span>
</span>
</label>
</td>
<td>
    <td><a href="javascript:void(0)" id="<?php echo $i;?>" class="btn btn-default md-btn-flat icon-btn btn-sm btn_remove"><i class="ion ion-md-close"></i></a></td>
</td>
</tr>
<?php } 
if($_POST['action'] == 'deletePhoto'){
    $id = $_POST['id'];
    $Photo = $_POST['Photo'];
        $q = "UPDATE tbl_users SET Photo='' WHERE id=$id";
        $conn->query($q);
        $src = "../../uploads/$Photo";
        unlink($src);

    echo "Profile Photo Delete Successfully";
}

if($_POST['action'] == 'getMembers'){
    $Roll = $_POST['id'];?>
  <!--   <option selected="" disabled="">Select Account</option> -->

 <?php 
     $sql4 = "SELECT * FROM tbl_users WHERE Status=1 AND Roll!=1 AND Tokens!=''";
     if($Roll == 'all'){
        $sql4.="";
     }
     else{
        $sql4.=" AND Roll='$Roll'";
     }
     $row4 = getList($sql4);
     $rncnt = getRow($sql4);
     if($rncnt > 0){?>
     <option value="all" selected="">All</option>
     <?php 
     if($Roll != 'all'){
     foreach($row4 as $result)
      {
      ?>
    <option value="<?php echo $result['id']; ?>"><?php echo $result['Fname']." ".$result['Lname']." (".$result['AccName'].")"; ?></option>
<?php } } } }   

if($_POST['action'] == 'getCommissionList'){
    $Oid = $_POST['Oid'];
    $UserId = $_POST['UserId'];
    $TotAmt = $_POST['Amount'];
  
$sql11 = "SELECT UnderBy FROM tbl_users WHERE id='$UserId'";
        $row11 = getRecord($sql11);
        $rncnt11 = getRow($sql11);
        $UnderUserId1 = $row11['UnderBy'];
        if($rncnt11 > 0){
            $sql_11 = "SELECT * FROM tbl_set_percentage WHERE Roll=2";
            $row_11 = getRecord($sql_11);
            //$Per = $row_11['Percentage'];
            $Per = 20;
            $Commision = $TotAmt*($Per/100);
            $sql11_2 = "SELECT Fname,Lname,Phone FROM tbl_users WHERE id='$UnderUserId1'";
            $row11_2 = getRecord($sql11_2);
            $rncnt11_2 = getRow($sql11_2);
            if($rncnt11_2 > 0){
?>
<input type="hidden" id="UnderUserId1" name="UnderUserId1" value="<?php echo $UnderUserId1;?>">
<div class="form-group col-md-4">
<label class="form-label">Customer Name <span class="text-danger">*</span></label>
<input type="text" name="CustName" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row11_2["Fname"]." ".$row11_2["Lname"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Conact No <span class="text-danger">*</span></label>
<input type="text" name="OrderNo" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row11_2["Phone"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">Percentage <span class="text-danger">*</span></label>
<input type="text" name="Per1" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Per; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Amount <span class="text-danger">*</span></label>
<input type="text" name="Amount1" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Commision; ?>" readonly>
<div class="clearfix"></div>
</div>
<?php } } ?>

<?php
$sql22 = "SELECT UnderBy FROM tbl_users WHERE id='$UnderUserId1'";
        $row22 = getRecord($sql22);
        $UnderUserId2 = $row22['UnderBy'];
        if($UnderUserId2 != 0){
             $Per2 = 5;
            $Commision2 = $TotAmt*($Per2/100);
            $sql22_2 = "SELECT Fname,Lname,Phone FROM tbl_users WHERE id='$UnderUserId2'";
            $row22_2 = getRecord($sql22_2);
            $rncnt22_2 = getRow($sql22_2);
            if($rncnt22_2 > 0){
?>
<input type="hidden" id="UnderUserId2" name="UnderUserId2" value="<?php echo $UnderUserId2;?>">
<div class="form-group col-md-4">
<label class="form-label">Customer Name <span class="text-danger">*</span></label>
<input type="text" name="CustName" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row22_2["Fname"]." ".$row11_2["Lname"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Conact No <span class="text-danger">*</span></label>
<input type="text" name="OrderNo" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row22_2["Phone"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">Percentage <span class="text-danger">*</span></label>
<input type="text" name="Per2" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Per2; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Amount <span class="text-danger">*</span></label>
<input type="text" name="Amount2" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Commision2; ?>" readonly>
<div class="clearfix"></div>
</div>
<?php } } ?>

<?php
 $sql33 = "SELECT UnderBy FROM tbl_users WHERE id='$UnderUserId2'";
        $row33 = getRecord($sql33);
        $UnderUserId3 = $row33['UnderBy'];
        if($UnderUserId3 != 0){
            $Per3 = 3;
            $Commision3 = $TotAmt*($Per3/100);
            $sql33_2 = "SELECT Fname,Lname,Phone FROM tbl_users WHERE id='$UnderUserId2'";
            $row33_2 = getRecord($sql33_2);
            $rncnt33_2 = getRow($sql33_2);
            if($rncnt33_2 > 0){
?>
<input type="hidden" id="UnderUserId3" name="UnderUserId3" value="<?php echo $UnderUserId3;?>">
<div class="form-group col-md-4">
<label class="form-label">Customer Name <span class="text-danger">*</span></label>
<input type="text" name="CustName" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row33_2["Fname"]." ".$row11_2["Lname"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Conact No <span class="text-danger">*</span></label>
<input type="text" name="OrderNo" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row33_2["Phone"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">Percentage <span class="text-danger">*</span></label>
<input type="text" name="Per3" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Per3; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Amount <span class="text-danger">*</span></label>
<input type="text" name="Amount3" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Commision2; ?>" readonly>
<div class="clearfix"></div>
</div>
<?php } } ?>

<?php
 $sql44 = "SELECT UnderBy FROM tbl_users WHERE id='$UnderUserId3'";
        $row44 = getRecord($sql44);
        $UnderUserId4 = $row44['UnderBy'];
        if($UnderUserId4 != 0){
            $Per4 = 2;
            $Commision4 = $TotAmt*($Per4/100);
            $sql44_2 = "SELECT Fname,Lname,Phone FROM tbl_users WHERE id='$UnderUserId2'";
            $row44_2 = getRecord($sql44_2);
            $rncnt44_2 = getRow($sql44_2);
            if($rncnt44_2 > 0){
?>
<input type="hidden" id="UnderUserId4" name="UnderUserId4" value="<?php echo $UnderUserId4;?>">
<div class="form-group col-md-4">
<label class="form-label">Customer Name <span class="text-danger">*</span></label>
<input type="text" name="CustName" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row44_2["Fname"]." ".$row11_2["Lname"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Conact No <span class="text-danger">*</span></label>
<input type="text" name="OrderNo" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $row44_2["Phone"]; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">Percentage <span class="text-danger">*</span></label>
<input type="text" name="Per4" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Per4; ?>" readonly>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">Amount <span class="text-danger">*</span></label>
<input type="text" name="Amount4" class="form-control" placeholder="" autocomplete="off" required value="<?php echo $Commision2; ?>" readonly>
<div class="clearfix"></div>
</div>
<?php } } 
}

if($_POST['action'] == 'changeStatus'){
    $id = $_POST['id'];
    $Status = $_POST['Status'];
    $UserId = $_POST['UserId'];
    $Price = $_POST['Price'];
    $CreatedDate = date('Y-m-d');
    $CreatedTime = date('h:i a');
    $sql = "UPDATE tbl_donate_cow SET Status='$Status',ApprovePrice='$Price' WHERE id='$id'";
    $conn->query($sql);
    if($Status == 1){
        $sql2 = "INSERT INTO wallet SET UserId='$UserId',Amount='$Price',Narration='Amount Added via Donate Cow',Status='Cr',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime'";
        $conn->query($sql2);
        echo "Approved Successfully!";
    }
    else{
        $sql2 = "INSERT INTO wallet SET UserId='$UserId',Amount='$Price',Narration='Amount Deducted via Donate Cow Request Cancel',Status='Dr',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime'";
        $conn->query($sql2);
         echo "Request Rejected/Pending!";
    }
    
    
}

if($_POST['action'] == 'get_Areas'){?>
     <div class="form-group col-md-12">
      <label class="form-label">Area <span class="text-danger">*</span></label>
      </div>
       <?php 
       $sql = "SELECT GROUP_CONCAT(AreaId) As AreaId FROM `tbl_allocate_areas`";
       $row = getRecord($sql);
       $AreaId = $row['AreaId'];
 $CityId = $_POST['id'];
        $q = "select * from area WHERE CityId='$CityId' AND id NOT IN($AreaId) ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
      <div class="form-group col-lg-3">
<label class="custom-control custom-checkbox m-0">
<input type="checkbox" name="Areas[]" value="<?php echo $rw['id'];?>" class="custom-control-input">
<span class="custom-control-label"><?php echo $rw['Name'];?></span>
</label>
</div>
     <?php } } 
     
     if($_POST['action'] == 'getProduct'){?>
  <option value="" selected="selected" disabled="">Select Product</option>
<?php 
    $CatId = $_POST['catid'];
        $q = "select * from products WHERE CatId ='$CatId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['ProductName']; ?></option>
<?php } } 


if($_POST['action'] == 'getProdDetails'){
    $id = $_POST['prdid'];
    $sql = "SELECT * FROM products WHERE id=$id";
    $row = getRecord($sql);
    echo json_encode($row);
}


if($_POST['action'] == 'getSubZone'){?>
<?php 
    list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);
    $extraSub = buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds);
    $ids = $_POST['id'] ?? array();
    if (!is_array($ids)) {
        $ids = explode(',', (string)$ids);
    }
    $zoneIds = array();
    foreach ($ids as $oneId) {
        $oneId = (int)$oneId;
        if ($oneId > 0) {
            $zoneIds[] = $oneId;
        }
    }
    if (!empty($zoneIds)) {
        $zoneList = implode(',', $zoneIds);
        $q = "select * from tbl_sub_zone WHERE CatId IN ($zoneList) AND Status='1' $extraSub ORDER BY Name";
        $r = $conn->query($q);
?>
<option selected="" disabled="" value="">Select</option>
<?php
        if ($r) {
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo htmlspecialchars($rw['Name']); ?></option>
<?php } } } else { ?>
<option selected="" disabled="" value="">Select</option>
<?php } }

if($_POST['action'] == 'getWorkLocationPumps'){
    list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);
    $zoneId = isset($_POST['zoneId']) ? $_POST['zoneId'] : '';
    $subZoneId = isset($_POST['subZoneId']) ? $_POST['subZoneId'] : '';
    $q = "SELECT id, ShopName, Phone FROM tbl_users WHERE Status='1' AND Roll=5";
    $q .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
    if ($zoneId !== '' && $zoneId !== '0' && $zoneId !== 'all') {
        $q .= " AND ZoneId='" . $conn->real_escape_string((string)$zoneId) . "'";
    }
    if ($subZoneId !== '' && $subZoneId !== 'all') {
        $q .= " AND SubZoneId='" . $conn->real_escape_string((string)$subZoneId) . "'";
    }
    $q .= " ORDER BY ShopName";
    $r = $conn->query($q);
    if ($r) {
        while ($rw = $r->fetch_assoc()) {
            echo '<option value="' . (int)$rw['id'] . '">' . htmlspecialchars($rw['ShopName'] . ' (' . $rw['Phone'] . ')', ENT_QUOTES, 'UTF-8') . '</option>';
        }
    }
}

if($_POST['action'] == 'getZone'){?>
    <option value="" selected="selected" disabled="">Select Zone</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_zone WHERE MainZoneId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getSubZone3'){?>
    <option value="" selected="selected">All Sub Zone</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_sub_zone WHERE CatId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 

if($_POST['action'] == 'getZone2'){?>
    <option value="" selected="selected">All Zone</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_zone WHERE MainZoneId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }


if($_POST['action'] == 'getBankDetails'){
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_bank_details WHERE id=$id";
    $row = getRecord($sql);
    echo json_encode($row);
}

    if($_POST['action'] == 'getSubZone2'){?>
     <option value="all" selected="selected" >All</option>
<?php 
    $DeptId = $_POST['id'];
     if($DeptId == 'all'){
        $q = "select * from tbl_sub_zone WHERE Status='1' ORDER BY Name ";  
     }
     else{
         $q = "select * from tbl_sub_zone WHERE CatId = '$DeptId' AND Status='1' ORDER BY Name ";
     }
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
    <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } }    

if($_POST['action'] == 'getProductList'){
        
        $ProductName = $_POST['ProductName'];
        $FrId = $_POST['FrId'];
        $NewProd = $_POST['NewProd'];
        $sql110 = "SELECT AllocateRawProd FROM tbl_users WHERE id='$FrId'";
        $row110 = getRecord($sql110);
        $AllocateRawProd = $row110['AllocateRawProd'];
    $data = [];
    /*if($NewProd == 'Yes'){
       $q = "SELECT id,ProductName,Unit FROM tbl_cust_products_2025 WHERE Status='1' AND CreatedBy='$FrId' AND ProdType2!=2
    AND checkstatus=1 AND Status=1 AND ProductName LIKE '%$ProductName%' ORDER BY ProductName"; 
    }
    else{
    if($AllocateRawProd!=''){
    $q = "SELECT ProdId AS id,ProductName,Unit FROM tbl_cust_products_2025 WHERE Status='1' AND CreatedBy='$FrId' AND ProdType=0 AND ProdType2 IN (1,3) 
    AND checkstatus=1 AND ProductName LIKE '%$ProductName%' UNION ALL SELECT id,ProductName,Unit FROM tbl_cust_products2 WHERE id IN ($AllocateRawProd) AND ProductName LIKE '%$ProductName%' ORDER BY ProductName ";
    }
    else{
        $q = "SELECT ProdId AS id,ProductName,Unit FROM tbl_cust_products_2025 WHERE Status='1' AND CreatedBy='$FrId' AND ProdType=0 AND ProdType2 IN (1,3) 
    AND checkstatus=1 AND ProductName LIKE '%$ProductName%' ORDER BY ProductName";
    }
    }*/
    if($NewProd == 'No'){
     $q = "SELECT ProdId AS id,ProductName,Unit FROM tbl_cust_products_2025 WHERE Status='1' AND CreatedBy='$FrId' AND ProdType=0 AND ProdType2 IN (1,3) 
    AND checkstatus=1 AND ProductName LIKE '%$ProductName%' UNION ALL SELECT id,ProductName,Unit FROM tbl_cust_products2 WHERE id IN ($AllocateRawProd) AND ProductName LIKE '%$ProductName%' ORDER BY ProductName ";  
    }
    else{
    $q = "SELECT id,ProductName,Unit FROM tbl_cust_products_2025 WHERE Status='1' AND CreatedBy='$FrId' AND ProdType2!=2 AND checkstatus=1 AND ProductName LIKE '%$ProductName%' ORDER BY ProductName"; 
    }
    $r = $conn->query($q);
   

   while ($rw = $r->fetch_assoc()) {
        $data[] = [
            'id' => $rw['id'],
            'ProductName' => $rw['ProductName']
           
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
    }
    
    
    if($_POST['action'] == 'getVedList'){
        
        $VedName = $_POST['VedName'];
    $data = [];

    $q = "SELECT * FROM tbl_users WHERE Status=1 AND Roll=3 AND (Fname LIKE '%$VedName%' OR TradeName LIKE '%$VedName%')";
    $r = $conn->query($q);

   while ($rw = $r->fetch_assoc()) {
        $data[] = [
            'id' => $rw['id'],
            'Fname' => $rw['Fname'],
            'TradeName' => $rw['TradeName'],
            'Phone' => $rw['Phone']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
    } 
    
    if($_POST['action'] == 'getFrLocationList'){
        
        $FrLocations = $_POST['FrLocations'];
    $data = [];

    $q = "SELECT * FROM tbl_users_bill WHERE Status=1 AND Roll=5 AND ShopName!='' AND ShopName LIKE '%$FrLocations%' ORDER BY ShopName ";
    $r = $conn->query($q);

   while ($rw = $r->fetch_assoc()) {
        $data[] = [
            'id' => $rw['id'],
            'ShopName' => $rw['ShopName'],
            'Phone' => $rw['Phone']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
    } 
    
    
    if($_POST['action'] == 'getEmpLocationList'){
        
        $FrLocations = $_POST['EmployeeName'];
    $data = [];

    $q = "SELECT * FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) AND Fname!='' AND Fname LIKE '%$FrLocations%' ORDER BY Fname ";
    $r = $conn->query($q);

   while ($rw = $r->fetch_assoc()) {
        $data[] = [
            'id' => $rw['id'],
            'Fname' => $rw['Fname'],
            'Phone' => $rw['Phone']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
    }
    
     if($_POST['action'] == 'getNewFrLocationList'){
        
        $FrLocations = $_POST['FrLocations'];
    $data = [];

    $q = "SELECT * FROM tbl_users_bill WHERE Status=1 AND Roll=5 AND ShopName!=''  AND ShopName LIKE '%$FrLocations%' ORDER BY ShopName ";
    $r = $conn->query($q);

   while ($rw = $r->fetch_assoc()) {
        $data[] = [
            'id' => $rw['id'],
            'ShopName' => $rw['ShopName'],
            'Phone' => $rw['Phone']
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
    } 
    
    
    if($_POST['action'] == 'getUserDetails'){
    $id = $_POST['id'];
    $sql = "SELECT tu.* FROM tbl_users tu WHERE tu.id='$id'";
    $row = getRecord($sql);
    echo json_encode($row);
    }
    
     if($_POST['action'] == 'getUserDetails2'){
    $CellNo = $_POST['CellNo'];
    $sql = "SELECT tu.* FROM tbl_users tu WHERE tu.Phone='$CellNo' AND tu.Roll=55";
    $rncnt = getRow($sql);
    if($rncnt > 0){
    $row = getRecord($sql);
    echo json_encode($row);
    }
    else{
        echo 0;
    }
    } 
    
 

if($_POST['action'] == 'getFranchises'){?>
    <option value="all" selected="selected">All</option>
<?php 
    $CountryId = $_POST['id'];
    if($CountryId == 'all'){
       $q = "select id,ShopName from tbl_users WHERE Status='1' AND Roll=5 AND id!=8757 AND OwnFranchise NOT IN(2,4)";  
    }
    else{
        $q = "select id,ShopName from tbl_users WHERE SubZoneId = '$CountryId' AND Status='1' AND Roll=5 AND id!=8757 AND OwnFranchise NOT IN(2,4)";
    }
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['ShopName']; ?></option>
<?php } }  

if($_POST['action'] == 'getOutlets'){?>
    <option value="all" selected="selected">All</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select id,ShopName from tbl_users WHERE SubZoneId = '$CountryId' AND Status='1' AND Roll=5 AND id!=8757";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['ShopName']; ?></option>
<?php } } 

   
   if($_POST['action'] == 'getEmployee'){?>
    <option value="all" selected="selected">All</option>
<?php 
    $CountryId = $_POST['id'];
    if($CountryId == 'all'){
        $q = "select id,Fname from tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND cofofr=0";
    }
    else{
        $q = "select id,Fname from tbl_users WHERE UnderFrId = '$CountryId' AND Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND cofofr=0";
    }
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Fname']; ?></option>
<?php } } 

if($_POST['action'] == 'getSubZones'){
$zoneIds = $_POST['zoneIds'];

if(!empty($zoneIds)) {
    // Convert array to comma-separated string
    $zoneIds = implode(",", $zoneIds);

    $sql = "SELECT id, Name FROM tbl_sub_zone WHERE CatId IN ($zoneIds)";
    $rows = getList($sql);

    foreach($rows as $r){
        echo '<option value="'.$r['id'].'">'.$r['Name'].'</option>';
    }
}

}


if($_POST['action'] == 'getSubCompany'){?>
    <option value="" selected="selected" disabled="">Select Sub Company</option>
<?php 
    $CountryId = $_POST['id'];
        $q = "select * from tbl_sub_company WHERE CatId = '$CountryId' AND Status='1'";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
<?php } } 
?>


