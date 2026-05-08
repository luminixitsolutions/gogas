<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "My Profile";
$UserId = $_SESSION['User']['id'];
$sql11 = "SELECT * FROM tbl_users WHERE id='$UserId'";
$row11 = getRecord($sql11);
$Name = $row11['Fname']." ".$row11['Lname'];
$Phone = $row11['Phone'];
$EmailId = $row11['EmailId']; ?>
<!doctype html>
<html lang="en" class="h-100">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">
      <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include_once 'back-header.php'; ?> 
        
        <div class="main-container">
            <div class="container">
               
                <div class="card">
                     
                  <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">

<div class="card-body">
    <div class="alert alert-danger" role="alert" id="danger_message" style="display:none;"></div>

    <!-- ================= BASIC INFORMATION ================= -->
    <h6 class="text-primary mb-2">Basic Information</h6>
    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group float-label active">
                <input type="text" class="form-control" name="Fname" id="Fname"
                       value="<?php echo $row11['Fname']; ?>" readonly>
                <label class="form-control-label">Full Name</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group float-label active">
                <input type="number" class="form-control" name="Phone" id="Phone"
                       value="<?php echo $row11['Phone']; ?>" readonly>
                <label class="form-control-label">Phone Number</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group float-label active">
                <input type="number" class="form-control" name="Phone2" id="Phone2"
                       value="<?php echo $row11['Phone2']; ?>">
                <label class="form-control-label">WhatsApp Number</label>
            </div>
        </div>
    </div>

    <div class="form-group float-label active">
        <input type="email" class="form-control" name="EmailId" id="EmailId"
               value="<?php echo $row11['EmailId']; ?>">
        <label class="form-control-label">Email ID</label>
    </div>

    <!-- ================= PERSONAL DETAILS ================= -->
    <h6 class="text-primary mt-4 mb-2">Personal Details</h6>
    <hr>

    <div class="row">
        <div class="col-md-3">
            <div class="form-group float-label active">
                <select class="form-control" name="Gender" required>
                    <option disabled>Select Gender</option>
                    <option value="Male" <?php if($row11['Gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($row11['Gender']=='Female') echo 'selected'; ?>>Female</option>
                    <option value="Transgender" <?php if($row11['Gender']=='Transgender') echo 'selected'; ?>>Transgender</option>
                </select>
                <label class="form-control-label">Gender</label>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group float-label active">
                <input type="date" class="form-control" name="Dob"
                       value="<?php echo $row11['Dob'] ?? ''; ?>">
                <label class="form-control-label">Date of Birth</label>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group float-label active">
                <input type="date" class="form-control" name="AnniversaryDate"
                       value="<?php echo $row11['AnniversaryDate'] ?? ''; ?>">
                <label class="form-control-label">Marriage Anniversary</label>
            </div>
        </div>

        <div class="col-md-3">
            <div class="form-group float-label active">
                <input type="text" class="form-control" name="BloodGroup"
                       value="<?php echo $row11['BloodGroup'] ?? ''; ?>">
                <label class="form-control-label">Blood Group</label>
            </div>
        </div>
    </div>

    <!-- ================= EDUCATION & EXPERIENCE ================= -->
    <h6 class="text-primary mt-4 mb-2">Education & Experience</h6>
    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group float-label active">
                <input type="text" class="form-control" name="Education"
                       value="<?php echo $row11['Education'] ?? ''; ?>">
                <label class="form-control-label">Education</label>
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group float-label active">
                <input type="text" class="form-control" name="Experience"
                       value="<?php echo $row11['Experience'] ?? ''; ?>">
                <label class="form-control-label">Experience</label>
            </div>
        </div>
    </div>

    <!-- ================= LOCATION DETAILS ================= -->
    <h6 class="text-primary mt-4 mb-2">Location Details</h6>
    <hr>

    <div class="row">
        <div class="col-md-4">
            <div class="form-group float-label active">
                <select class="form-control" name="CountryId" id="CountryId">
                    <?php
                    $q = "SELECT * FROM tbl_country ORDER BY Name";
                    $r = $conn->query($q);
                    while($rw = $r->fetch_assoc()){
                    ?>
                    <option value="<?php echo $rw['id']; ?>"
                        <?php if(($row11['CountryId'] ?? 1) == $rw['id']) echo 'selected'; ?>>
                        <?php echo $rw['Name']; ?>
                    </option>
                    <?php } ?>
                </select>
                <label class="form-control-label">Country</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group float-label active">
                <select class="form-control" name="StateId" id="StateId">
                    <?php
                    $q = "SELECT * FROM tbl_state WHERE CountryId='".($row11['CountryId'] ?? 1)."' ORDER BY Name";
                    $r = $conn->query($q);
                    while($rw = $r->fetch_assoc()){
                    ?>
                    <option value="<?php echo $rw['id']; ?>"
                        <?php if($row11['StateId']==$rw['id']) echo 'selected'; ?>>
                        <?php echo $rw['Name']; ?>
                    </option>
                    <?php } ?>
                </select>
                <label class="form-control-label">State</label>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group float-label active">
                <select class="form-control" name="CityId" id="CityId">
                    <?php
                    if(!empty($row11['StateId'])){
                        $q = "SELECT * FROM tbl_city WHERE StateId='".$row11['StateId']."' ORDER BY Name";
                        $r = $conn->query($q);
                        while($rw = $r->fetch_assoc()){
                    ?>
                    <option value="<?php echo $rw['id']; ?>"
                        <?php if($row11['CityId']==$rw['id']) echo 'selected'; ?>>
                        <?php echo $rw['Name']; ?>
                    </option>
                    <?php }} ?>
                </select>
                <label class="form-control-label">City</label>
            </div>
        </div>
    </div>

    <!-- ================= ADDRESS ================= -->
    <h6 class="text-primary mt-4 mb-2">Address</h6>
    <hr>

    <div class="form-group float-label active">
        <input type="text" class="form-control" name="Address"
               value="<?php echo $row11['Address']; ?>">
        <label class="form-control-label">Address</label>
    </div>

    <div class="form-group float-label active">
        <input type="text" class="form-control" name="Pincode"
               value="<?php echo $row11['Pincode']; ?>">
        <label class="form-control-label">Pincode</label>
    </div>

    <!-- ================= PROFILE PHOTO ================= -->
    <h6 class="text-primary mt-4 mb-2">Profile Photo</h6>
    <hr>

    <div class="form-group float-label active">
        <input type="file" class="form-control" name="Photo">
        <label class="form-control-label">Upload Photo</label>
    </div>

    <input type="hidden" name="OldPhoto" value="<?php echo $row11['Photo']; ?>">
    <?php if($row11['Photo']!=''){ ?>
        <img src="../uploads/<?php echo $row11['Photo']; ?>" width="100">
    <?php } ?>

    <!-- ================= DOCUMENTS ================= -->
    <h6 class="text-primary mt-4 mb-2">Documents & Attachments</h6>
    <hr>

    <div class="form-group">
        <label class="form-control-label">Images / Files (Multiple)</label>
        <input type="file" class="form-control" name="Files[]" multiple>
    </div>

    <div class="form-group">
        <label class="form-control-label">Attach Files (Max 2MB)</label>
        <input type="file" class="form-control" name="Files2[]" multiple>
    </div>

</div>

<input type="hidden" name="id" value="<?php echo $_SESSION['User']['id']; ?>">
<input type="hidden" name="action" value="Edit">

<div class="card-footer">
    <button type="submit" class="btn btn-block btn-default rounded" id="submit">
        Update Profile
    </button>
</div>

</form>

                </div>
            </div>
        </div>
    </main>

    <!-- footer-->
    


    <!-- Required jquery and libraries -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>


    <!-- page level custom script -->
    <script src="js/app.js"></script>
    
    <script type="text/javascript">
    $(document).ready(function() {

             $('#validation-form').on('submit', function(e){
      e.preventDefault();    
      var Fname = $('#Fname').val();
       var Mname = $('#Mname').val();
                var Lname = $('#Lname').val();
                var Phone = $('#Phone').val();

                var EmailId = $('#EmailId').val();
                var CountryId = $('#CountryId').val();
                var StateId = $('#StateId').val();
                var CityId = $('#CityId').val();
                var AreaId = $('#AreaId').val();
                var Pincode = $('#Pincode').val();
                var Address = $('#Address').val();
                if(Fname.trim() == ''){
                   $('#danger_message').css('display','block').html("Please Enter Name");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#Fname').focus();
                }
               /* else if(Lname.trim() == ''){
                   $('#danger_message').css('display','block').html("Please Enter Last Name");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#Lname').focus();
                }*/
                else if(Phone.trim() == ''){
                      $('#danger_message').css('display','block').html("Please Enter Phone No");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#Phone').focus();
                }
                else if(! /^([0-9]{10})+$/.test(Phone)) {
                 $('#danger_message').css('display','block').html("Mobile Number must be 10 Digit!");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                  $('#Phone').focus();
                }
               /* else if(EmailId.trim() == ''){
                    alert("Please Enter Email Id");
                    $('#EmailId').focus();
                }*/
               /* else if(CountryId == null){
                     $('#danger_message').css('display','block').html("Please Select Country");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                 
                    $('#CountryId').focus();
                }
                else if(StateId == null){
                   $('#danger_message').css('display','block').html("Please Select State");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#StateId').focus();
                }
                else if(CityId == null){
                     $('#danger_message').css('display','block').html("Please Select City");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#CityId').focus();
                }
                else if(AreaId == null){
                    $('#danger_message').css('display','block').html("Please Select Area");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#AreaId').focus();
                }*/
                else if(Pincode.trim() == ''){
                   $('#danger_message').css('display','block').html("Please Enter Pincode");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#Pincode').focus();
                }
                else if(Address.trim() == ''){
                    $('#danger_message').css('display','block').html("Please Enter Address");
                        setTimeout(function(){  
                        $('#danger_message').fadeOut("Slow"); 
                    }, 2000); 
                    $('#Address').focus();
                }
               
    else { 
      
         $.ajax({  
                url :"ajax_files/ajax_customers.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                  //console.log(data);exit();
                     if(data == 0){
                        toastr.error('EmailId / Phone Already Exist', 'Error', {timeOut: 1000}); 
                     
                     }
                     else{
                    toastr.success('Profile Update Successfully!', 'Success', {timeOut: 5000}); 
                    //window.location.href="profile.php";
                     }
                      $('#submit').attr('disabled',false);
                    $('#submit').text('Update');
                }  
           })  



    }

  });

           $(document).on("change", "#CountryId", function(event){
  var val = this.value;
   var action = "getState";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {

      $('#StateId').html(data);
    }
    });

 });


     $(document).on("change", "#StateId", function(event){
  var val = this.value;
   var action = "getCity";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#CityId').html(data);
    }
    });
 });

     $(document).on("change", "#CityId", function(event){
  var val = this.value;
   var action = "getArea";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:val},
    success:function(data)
    {
      $('#AreaId').html(data);
    }
    });
    });
});
</script>
</body>

</html>
