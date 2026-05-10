<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = 'Gogass-Connect';
$Page = 'Gogass-Connect-Videos';
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | Gogass Connect Videos</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php include_once 'top_header.php';
include_once 'sidebar.php'; ?>


<div class="layout-container">





<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Gogass Connect Videos
<?php if (in_array('175', $Options)) {?>
  <span style="float: right;">
<button type="button" class="btn btn-secondary btn-round" data-toggle="modal" data-target="#modals-default" id="add_button"><i class="ion ion-md-add mr-2"></i> Add More</button></span><?php } ?></h4><br>
<div class="modal fade insert_frm" id="modals-default">
<div class="modal-dialog modal-lg">
<form class="modal-content" id="validation-form" method="post" novalidate="novalidate" autocomplete="off">
<div class="modal-header">
<h5 class="modal-title">Add
<span class="font-weight-light">Gogass Connect Video</span>
</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
</div>
<div class="modal-body">
  <input type="hidden" name="action" id="action" value="Add">
   <input type="hidden" name="id" id="id" />

   <div class="form-row">
<div class="form-group col">
<label class="form-label">Title<span class="text-danger">*</span></label>
<input type="text" name="title" class="form-control" id="title" placeholder="Title" required>
<div class="clearfix"></div>
</div>
</div>

<div class="form-row">
<div class="form-group col">
<label class="form-label">Detail</label>
<textarea name="detail" class="form-control" id="detail" rows="4" placeholder="Detail"></textarea>
<div class="clearfix"></div>
</div>
</div>

  <div class="form-row">
<div class="form-group col">
<label class="form-label">Video (full YouTube link or video ID)<span class="text-danger">*</span></label>
<input type="text" name="video" class="form-control" id="video" placeholder="https://www.youtube.com/watch?v=… or r8Jf6EIilcE" required>
<div class="clearfix"></div>
</div>
</div>

<div class="form-row">
<div class="form-group col-md-6">
<label class="form-label">Status <span class="text-danger">*</span></label>
  <select class="form-control" id="status" name="status" required="">
<option value="1" selected="">Active</option>
<option value="0">Inactive</option>
</select>
<div class="clearfix"></div>
</div>
<div class="form-group col-md-6">
<label class="form-label">Order</label>
<input type="number" name="sort_order" class="form-control" id="sort_order" value="0" min="0">
<div class="clearfix"></div>
</div>
</div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
<button type="submit" class="btn btn-danger" id="submit" name="submit">Submit</button>
</div>
</form>
</div>
</div>
<div class="card">
<div class="card-datatable table-responsive" id="custresult">
</div>
</div>
</div>


<?php include_once 'footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>


<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>


<script type="text/javascript">
function category_lists(){
  var action = 'view';
      $.ajax({
  type: "POST",
  url: "ajax_files/ajax_gogass_connect_videos.php",
   data:{action:action},
  success: function(data){
      $('#custresult').html(data);
  }
  });
    }

  $(document).ready(function() {
      category_lists();

      $('#add_button').click(function(){
           $('.modal-title').html("Add <span class='font-weight-light'>Gogass Connect Video</span>");
           $('#action').val("Add");
           $('#id').val('');
      $('#title').val('');
      $('#detail').val('');
      $('#video').val('');
      $('#status').attr("selected","selected").val(1);
      $('#sort_order').val(0);
       $('#submit').text('Submit');

      })
      $('#validation-form').on('submit', function(e){
      e.preventDefault();
      var action = $('#action').val();
    if ($('#validation-form').valid()){
         $.ajax({
                url :"ajax_files/ajax_gogass_connect_videos.php",
                method:"POST",
                data:$(this).serialize(),
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){
                    if(data == 1){
                      if(action == 'Edit'){
                        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Updated successfully!',
      location: isRtl ? 'tl' : 'tr'
    });
                      }
                      else{
                      var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Added successfully!',
      location: isRtl ? 'tl' : 'tr'
    });
                      }
                      $('.insert_frm').modal('hide');
                    }
                  category_lists();
                      $('#submit').attr('disabled',false);
                       $('#submit').text('Submit');
                        $('#action').val("Add");
                }
           })

  }
else{
    return false;
}
  });


      $(document).on("click", ".update", function(event){
 event.preventDefault();
 event.stopPropagation();
 var id = $(this).attr("data-id");
 var act = "fetch_record";
 $.ajax({
                url:"ajax_files/ajax_gogass_connect_videos.php",
                method:"POST",
                data:{action:act,id:id},
                dataType:"json",
                success:function(data){

                     $('#title').val(data.title);
                     $('#detail').val(data.detail);
                    $('#video').val(data.video);

                    $('#status').val(data.status).attr("selected",true);
                    $('#sort_order').val(data.sort_order);

                     $('#action').val('Edit');

                       $('#id').val(id);
                       $('#submit').text("Update");
                       $('.insert_frm').modal('show');
                         $('.modal-title').html("Update <span class='font-weight-light'>Gogass Connect Video</span>");

                }
           });
});


 $(document).on("click", ".delete", function(event){
 event.preventDefault();
 var id = $(this).attr("data-id");
 var act = "delete";
   swal({
            title: "Are you sure?",
            text: "You will not be able to recover this record!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete",
            cancelButtonText: "No, cancel",
            closeOnConfirm: false,
            closeOnCancel: false
        }, function(isConfirm) {
            if (isConfirm) {
                 $.ajax({
                url:"ajax_files/ajax_gogass_connect_videos.php",
                method:"POST",
                data:{action:act,id:id},

                success:function(data){
              swal("Deleted!", "Record has been deleted.", "success");

              category_lists();

                     }
           });

            } else {
                swal("Cancelled", "Record is safe :)", "error");
            }
        });


 });


} );
</script>
</body>
</html>
