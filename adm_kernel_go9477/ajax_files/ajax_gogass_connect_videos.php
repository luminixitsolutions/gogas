<?php
session_start();
include_once '../config.php';
include_once 'incuserdetails.php';

/**
 * Accept full YouTube URLs or a bare 11-char video id; return id for embed.
 */
function gogass_youtube_video_id($raw)
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }
    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $raw)) {
        return $raw;
    }
    if (preg_match('#^(?:https?://)?(?:www\.)?youtu\.be/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/embed/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/shorts/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    if (preg_match('#youtube\.com/live/([a-zA-Z0-9_-]{11})#i', $raw, $m)) {
        return $m[1];
    }
    $parts = parse_url($raw);
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $q);
        if (!empty($q['v']) && preg_match('/^([a-zA-Z0-9_-]{11})/', $q['v'], $m)) {
            return $m[1];
        }
    }

    return $raw;
}

$user_id = $_SESSION['Admin']['id'];

if ($_POST['action'] == 'Add') {
    $title = addslashes(trim($_POST['title']));
    $detail = addslashes(trim($_POST['detail']));
    $video = addslashes(gogass_youtube_video_id($_POST['video']));
    $status = (int)$_POST['status'];
    $sort_order = (int)$_POST['sort_order'];

    $qx = "INSERT INTO tbl_gogass_connect_videos SET title='$title', detail='$detail', video='$video', status='$status', sort_order='$sort_order'";
    $conn->query($qx);
    echo 1;
}

if ($_POST['action'] == 'fetch_record') {
    $id = (int)$_POST['id'];
    $query = "SELECT * FROM tbl_gogass_connect_videos WHERE id = '$id'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    echo json_encode($row);
}

if ($_POST['action'] == 'Edit') {
    $id = (int)$_POST['id'];
    $title = addslashes(trim($_POST['title']));
    $detail = addslashes(trim($_POST['detail']));
    $video = addslashes(gogass_youtube_video_id($_POST['video']));
    $status = (int)$_POST['status'];
    $sort_order = (int)$_POST['sort_order'];

    $query2 = "UPDATE tbl_gogass_connect_videos SET title='$title', detail='$detail', video='$video', status='$status', sort_order='$sort_order' WHERE id = '$id'";
    $conn->query($query2);
    echo 1;
}

if ($_POST['action'] == 'delete') {
    $id = (int)$_POST['id'];
    $query = "DELETE FROM tbl_gogass_connect_videos WHERE id = '$id'";
    $conn->query($query);
    echo 'Delete Successfully';
}

if ($_POST['action'] == 'view') { ?>
<table id="example" class="table table-striped table-bordered dt-responsive nowrap" style="width:100%">
        <thead>
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Detail</th>
              <th>Video</th>
              <th>Status</th>
              <th>Order</th>
               <?php if (in_array('175', $Options)) { ?>
               <th>Action</th>
               <?php } ?>
            </tr>
        </thead>
        <tbody>
          <?php
            $srno = 1;
            $sql = 'SELECT * FROM tbl_gogass_connect_videos ORDER BY sort_order ASC, id DESC';
            $rx = $conn->query($sql);
while ($nx = $rx->fetch_assoc()) {
    $detail_short = strip_tags($nx['detail']);
    if (strlen($detail_short) > 80) {
        $detail_short = substr($detail_short, 0, 80) . '…';
    }
    ?>
           <tr>
             <td><?php echo $srno; ?></td>
             <td><?php echo htmlspecialchars($nx['title']); ?></td>
             <td><?php echo htmlspecialchars($detail_short); ?></td>
             <td>
                 <?php
                    $embed_id = gogass_youtube_video_id($nx['video']);
                 if ($embed_id !== '') { ?>
                 <iframe width="280" height="158" src="https://www.youtube.com/embed/<?php echo htmlspecialchars($embed_id); ?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                 <?php } else {
                     echo '—';
                 } ?>
             </td>
             <td><?php if ($nx['status'] == '1') {
                 echo "<span style='color:green;'>Active</span>";
             } else {
                 echo "<span style='color:red;'>Inactive</span>";
             } ?></td>
             <td><?php echo (int)$nx['sort_order']; ?></td>
             <?php if (in_array('175', $Options)) { ?>
             <td>
                  <a data-id="<?php echo $nx['id']; ?>" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" class="update"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;
                  <a data-id="<?php echo $nx['id']; ?>" href='javascript:void(0);' data-toggle="tooltip" data-placement="top" title="Delete" data-original-title="Delete" class="delete" id="bootbox-confirm"><i class="lnr lnr-trash text-danger"></i></a>
             </td><?php } ?>
            </tr>
             <?php $srno++;
} ?>
        </tbody>
    </table>
    <script type="text/javascript">
      $(document).ready(function() {
      $('#example').DataTable( {
        responsive: true
      });
      });
    </script>
 <?php
}
?>
