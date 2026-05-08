<?php
session_start();
require_once 'config.php';
include_once 'auth.php';

$ExpId = $_GET['id'];

// Fetch all items under this Expense ID
$sql = "SELECT eri.*, 
        cat.Name AS CategoryName
        FROM tbl_expense_request_items eri
        LEFT JOIN tbl_expenses_category cat ON cat.id = eri.ExpCatId
        WHERE eri.ExpId='$ExpId'
        ORDER BY eri.srno ASC";
$items = getList($sql);

?>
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <link href="css/toastr.min.css" rel="stylesheet">
      <script type="text/javascript" src="js/toastr.min.js"></script>
      <!-- Font Awesome CDN -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<style>
.page-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
}

.exp-item-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 18px;
    box-shadow: 0 5px 14px rgba(0,0,0,0.08);
    border-left: 5px solid #005ac2;
}

.label {
    font-size: 13px;
    font-weight: 600;
    color: #444;
}

.value {
    font-size: 15px;
    font-weight: 500;
    color: #222;
}

.image-thumb {
    width: 100%;
    border-radius: 10px;
    object-fit: cover;
    max-height: 180px;
    margin-bottom: 8px;
}

.pdf-box {
    border: 1px dashed #777;
    padding: 12px;
    border-radius: 10px;
    background: #f9f9f9;
    text-align: center;
}

.pdf-box i {
    font-size: 28px;
    color: #d9534f;
}

.status-badge {
    padding: 8px 10px;
    border-radius: 8px;
    display: inline-block;
    font-size: 14px;
    margin-top: 5px;
}
.success { background:#e8f9e9; color:#1f7a1f; }
.reject { background:#fde6e6; color:#b30707; }
.pending { background:#fff4cf; color:#947000; }
.detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}

.detail-label {
    font-weight: 600;
    color: #444;
    width: 48%;
}

.detail-value {
    width: 48%;
    text-align: right;
    color: #000;
}

#loading-overlay2 .spinner-border {
    animation: spinner-border 0.75s linear infinite;
}
</style>
</head>

<body class="bg-light">

<div class="container mt-4">
    <a href="view-expenses-mult-prod.php" class="btn btn-dark btn-sm mb-3">⬅ Back</a>
    <div class="page-title">Expense ID: <?= $ExpId ?></div>

<?php if(count($items)==0): ?>
    <div class="alert alert-warning">No items found!</div>

<?php else: 
    foreach($items as $row):
?>
    <div class="exp-item-card">

        <div class="row mb-2">
            <div class="col-12">
                <div class="label">Category</div>
                <div class="value"><?= $row['CategoryName'] ?></div>
            </div>

            
        </div>

        <div class="row mb-2">
            <div class="col-6 text-end">
                <div class="label">Amount</div>
                <div class="value" style="color:#005ac2;font-weight:700;">
                    ₹ <?= number_format($row['Amount'],2) ?>
                </div>
            </div>
            <div class="col-6">
                <div class="label">Payment Mode</div>
                <div class="value"><?= $row['PaymentMode'] ?></div>
            </div>

            
        </div>
        
        <div class="row mb-2">
            <div class="col-6">
                <div class="label">Expense Date</div>
                <div class="value"><?= date("d M Y", strtotime($row['ExpenseDate'])); ?></div>
            </div>
            <div class="col-6">
                <div class="label">GST</div>
            <div class="value"><?= $row['Gst'] ?></div>
            </div>

           
        </div>
        
        <div class="row mb-2">
             <div class="col-6">
              <div class="label">Vendor Phone</div>
            <div class="value"><?= $row['VedPhone'] ?></div>
            </div>
            <div class="col-6">
                <div class="label">Invoice No</div>
            <div class="value"><?= $row['InvoiceNo'] ?></div>
            </div>
        </div>

        <div class="mb-2">
            <div class="label">Narration</div>
            <div class="value"><?= $row['Narration'] ?></div>
        </div>
        
        <?php if($row['AdminStatus'] != 1): ?>
<hr>
<form method="post"
      action="upload-expense-docs.php"
      enctype="multipart/form-data">

    <input type="hidden" name="ExpItemId" value="<?= $row['id'] ?>">
    <input type="hidden" name="ExpId" value="<?= $ExpId ?>">

    <div class="row">

        <!-- Receipt Image -->
        <!--<div class="col-12 mb-3">
            <label class="label">Upload Receipt</label>
            <input type="file" name="Photo" class="form-control" accept=".jpg,.jpeg,.png">
            <?php if($row['Photo']): ?>
                <a href="../uploads/employee_expenses/<?= $row['Photo'] ?>" target="_blank">View Existing</a>
            <?php endif; ?>
        </div>-->

        <!-- Payment Receipt -->
        <div class="col-12 mb-3">
            <label class="label">Upload Pdf</label>
            <input type="file" name="Photo3" class="form-control" accept=".pdf">
            <?php if($row['Photo3']): ?>
                <a href="../uploads/employee_expenses/<?= $row['Photo3'] ?>" target="_blank">View Existing</a>
            <?php endif; ?>
        </div>

        <!-- PDF -->
       <div class="form-group float-label active col-12">
    <input type="file"
           class="form-control"
           id="Photo5<?= $row['id'] ?>"
           accept=".png,.jpg,.jpeg"
           multiple
           onchange="convertToPDF(<?= $row['id'] ?>)">
    <label class="form-control-label">
        Upload Multiple Photos For Making PDF
    </label>
</div>

<input type="hidden" class="form-control"
       name="PdfLink"
       id="PdfLink<?= $row['id'] ?>"
       value="https://kwickfoods.in/pdffiles/<?= $row['PdfLink'] ?>" readonly>
       
        <!-- PDF -->
        <?php if(!empty($row['PdfLink'])): ?>
        <div class="pdf-box mt-2">
            <a href="../pdffiles/<?= $row['PdfLink'] ?>" target="_blank">
                <i class="fa fa-file-pdf-o"></i><br>
                View PDF
            </a>
        </div>
        <?php endif; ?>
        


<br><br>
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary btn-sm">
                Upload / Update Documents
            </button>
        </div>
    </div>
</form>
<?php endif; ?>


        <!-- Images -->
       <!-- <div class="row">
            
            <?php 
$photos = ['Photo','Photo2','Photo3','Photo4'];

foreach ($photos as $ph) {
    if (!empty($row[$ph])) {
        echo "
        <div class='col-6 mb-3'>
            <a href='../uploads/employee_expenses/{$row[$ph]}' 
               target='_blank' 
               class='file-link'>
               View File
            </a>
        </div>";
    }
}
?>

        </div>-->

       

        <hr>

        <!-- Status -->
        <div class="row">
            <div class="col-6">
                <div class="label">Station head</div>
                <?php
                    if($row['MgrStatus']==1)
                        echo "<div class='status-badge success'>Approved</div>";
                    elseif($row['MgrStatus']==2)
                        echo "<div class='status-badge reject'>Rejected</div>";
                    else
                        echo "<div class='status-badge pending'>Pending</div>";
                ?>
            </div>

            <div class="col-6">
                <div class="label">Finance department</div>
                <?php
                    if($row['AdminStatus']==1)
                        echo "<div class='status-badge success'>Approved</div>";
                    elseif($row['AdminStatus']==2)
                        echo "<div class='status-badge reject'>Rejected</div>";
                    else
                        echo "<div class='status-badge pending'>Pending</div>";
                ?>
            </div>
        </div>

    </div>

<?php endforeach; endif; ?>
<br><br><br><br><br>

<div id="loading-overlay2" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7); z-index:9999; backdrop-filter: blur(4px);">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); text-align:center;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
        <p id="loading-percentage2" style="margin-top:10px; font-weight:bold; font-size:18px;">0%</p>
        <p style="font-size:16px;">Converting your photos into pdf. Please wait</p>
    </div>
</div>


</div>
<?php include 'footer.php';?>
    <!--  jquery and libraries -->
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    
    
let intervalId2;

function simulateProgress2() {
    let percent = 0;
    $('#loading-overlay2').show();
    intervalId = setInterval(function () {
        percent += Math.floor(Math.random() * 10) + 1;
        if (percent >= 100) percent = 99;
        $('#loading-percentage2').text(percent + "%");
    }, 200);
}

function stopProgress2() {
    clearInterval(intervalId2);
    $('#loading-percentage2').text("100%");
    setTimeout(function () {
        $('#loading-overlay2').fadeOut();
    }, 500);
}


         const uploadForm = document.getElementById('uploadForm');
    const progressContainer = document.getElementById('progress-container');
    const progressBar = document.querySelector('#progress-bar div');
    const progressText = document.getElementById('progress-text');
    const mainContent = document.getElementById('main-content');
    const submitButton = document.getElementById('submit');

  

    document.getElementById('photos').addEventListener('change', function (event) {
        const fileList = event.target.files;
        const infoDiv = document.getElementById('photo-info');
        if (fileList.length > 0) {
            const fileDetails = Array.from(fileList).map(file => `<li><span>${file.name}</span> - ${(file.size / 1024).toFixed(2)} KB</li>`).join('');
            infoDiv.innerHTML = `<ul>${fileDetails}</ul>`;
        } else {
            infoDiv.innerHTML = '';
        }
    });
    
    
    async function convertToPDF(srno) {
        //alert(srno)
        simulateProgress2();
                        $('#makepdf'+srno).attr('disabled', 'disabled');
                        $('#makepdf'+srno).text('Please Wait...');
                    
      const input = document.getElementById('Photo5'+srno);
      const files = input.files;

      if (files.length === 0) return alert("Please upload at least one image.");

      const { jsPDF } = window.jspdf;
      const pdf = new jsPDF();

      for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const imgData = await readFileAsDataURL(file);
        const img = new Image();
        img.src = imgData;

        await new Promise(resolve => {
          img.onload = () => {
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();

            let imgWidth = img.width;
            let imgHeight = img.height;

            // Calculate scaling
            const widthScale = pageWidth / imgWidth;
            const heightScale = pageHeight / imgHeight;
            const scale = Math.min(widthScale, heightScale);

            const finalWidth = imgWidth * scale;
            const finalHeight = imgHeight * scale;

            // Center image
            const x = (pageWidth - finalWidth) / 2;
            const y = (pageHeight - finalHeight) / 2;

            if (i !== 0) pdf.addPage();
            pdf.addImage(imgData, 'JPEG', x, y, finalWidth, finalHeight);
            resolve();
          };
        });
      }
    const randomDecimal = Math.random();
      // Save to user's device
      //pdf.save("pdffiles/converted-images"+randomDecimal+".pdf");

      // Upload to server
      const pdfBlob = pdf.output("blob");
      const formData = new FormData();
      formData.append("file", pdfBlob, "converted-images"+randomDecimal+".pdf");

      fetch("uploadmultphotos.php", {
        method: "POST",
        body: formData
      })
      .then(response => response.text())
      .then(data => {
          console.log(data);
          $('#PdfLink'+srno).val('https://kwickfoods.in/pdffiles/converted-images'+randomDecimal+'.pdf');
          $('#makepdf'+srno).attr('disabled', false);
                        $('#makepdf'+srno).text('Make Pdf Link');
                        stopProgress2();
        // alert("PDF uploaded successfully.");
       // window.location.href="create-pdf.php?action=download&filename=converted-images"+randomDecimal+".pdf";
        // const viewer = document.getElementById('pdfViewer');
        // viewer.src = "pdffiles/converted-images"+randomDecimal+".pdf";  // show uploaded PDF
        // viewer.style.display = 'block';
      })
      .catch(error => {
        console.error("Upload Error:", error);
       // alert("PDF upload failed.");
      });
    }

function readFileAsDataURL(file) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onload = () => resolve(reader.result);
        reader.onerror = error => reject(error);
        reader.readAsDataURL(file);
      });
    }
    </script>
</body>
</html>
