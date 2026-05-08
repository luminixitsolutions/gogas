<?php 
session_start();
include_once 'config.php';
//include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Customers";
$Page = "Add-Customers";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Customer Account
    </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />

    <?php include_once 'header_script.php'; ?>
      <link rel="stylesheet" href="example/css/slim.min.css">
</head>

<body>
    <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }

    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 20px;
        position: relative;
    }
    
     #loader {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(255, 255, 255, 0.7);
    text-align: center;
    padding-top: 20%;
    font-size: 24px;
    font-weight: bold;
    color: #333;
}
    </style>
     <style>
    .autocomplete-list3 {
            border: 1px solid #ccc;
            max-height: 150px;
            overflow-y: auto;
            position: absolute;
            background-color: white;
            z-index: 1000;
            width: 100%;
            margin-top: 35px;
        }
        
        .autocomplete-list2 {
            border: 1px solid #ccc;
            max-height: 150px;
            overflow-y: auto;
            position: absolute;
            background-color: white;
            z-index: 1000;
            width: 100%;
            margin-top: 35px;
        }

        .autocomplete-list {
            border: 1px solid #ccc;
            max-height: 150px;
            overflow-y: auto;
            position: absolute;
            background-color: white;
            z-index: 1000;
            width: 100%;
        }

        .autocomplete-item {
            padding: 8px;
            cursor: pointer;
        }

        .autocomplete-item:hover,
        .autocomplete-item.active {
            background-color: #98e6ed;
        }
    </style>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .custom-file-upload {
            position: relative;
            width: 100%;
            height: 120px;
            border: 2px dashed #6c757d;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: 0.3s ease;
            text-align: center;
            overflow: hidden;
        }

        .custom-file-upload:hover {
            background-color: #e9ecef;
            border-color: #343a40;
        }

        .upload-box-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .custom-file-upload i {
            font-size: 32px;
            color: #6c757d;
            margin-bottom: 8px;
        }

        .custom-file-upload span {
            font-size: 14px;
            color: #6c757d;
        }

        .preview-img-inside {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 8px;
        }

        .file-name {
            font-size: 13px;
            color: #333;
            font-style: italic;
            margin-top: 8px;
        }

        .old-file-link {
            display: inline-block;
            font-size: 13px;
            color: #007bff;
            text-decoration: underline;
            margin-top: 5px;
        }

        /*input[type="file"] {
            display: none;
        }*/
        
       
    </style>
    
    <style>
    .form-group {
        font-family: Arial, sans-serif;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }

    .custom-file-upload {
        position: relative;
        margin-top: 10px;
    }

    .custom-upload-label {
        display: inline-block;
        padding: 12px 25px;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        color: white;
        border-radius: 50px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        font-size: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .custom-upload-label:hover {
        background: linear-gradient(135deg, #2575fc, #6a11cb);
        transform: scale(1.05);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    }

    .custom-upload-label.video {
        background: linear-gradient(135deg, #11998e, #38ef7d);
    }

    .custom-upload-label.video:hover {
        background: linear-gradient(135deg, #38ef7d, #11998e);
        transform: scale(1.05);
        box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
    }

    .custom-file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .fa-cloud-upload,
    .fa-video {
        margin-right: 8px;
    }

    .file-info {
        margin-top: 10px;
        font-size: 14px;
        color: #555;
        padding: 10px;
        background-color: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .file-info ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .file-info ul li {
        margin-bottom: 5px;
    }

    .file-info ul li span {
        font-weight: bold;
        color: #333;
    }

    #loading {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        z-index: 1000;
        text-align: center;
        font-size: 24px;
        font-weight: bold;
        color: #000;
        line-height: 100vh;
    }

    #progress-container {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        z-index: 1001;
    }

    #progress-bar {
        width: 300px;
        height: 20px;
        background: #f3f3f3;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 10px;
    }

    #progress-bar div {
        height: 100%;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        width: 0;
    }

    #progress-text {
        font-size: 16px;
        font-weight: bold;
    }

    .screen-blur {
        filter: blur(5px);
        pointer-events: none;
    }
    
    #loading-overlay .spinner-border {
    animation: spinner-border 0.75s linear infinite;
}

#loading-overlay2 .spinner-border {
    animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
    to {
        transform: rotate(360deg);
    }
}

</style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

               

                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Edit <?php } else{?> Add
                            <?php } ?> Employee Expenses</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <div id="alert_message"></div>
<form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
    <div class="card-body">
        <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
        <input type="hidden" id="TempPrdId" name="TempPrdId" value="<?php echo rand(10000, 99999); ?>">
        <input type="hidden" id="TempPrdId2" name="TempPrdId2" value="<?php echo rand(10000, 99999); ?>">
        <input type="hidden" name="action" value="saveExpenses" id="action">

        <div class="row">
            <div class="form-group col-md-4">
                <label class="form-label">Expense Claim</label>
                <select class="form-control" name="Claims" id="Claims" required>
                    <option value="1" <?php if ($row7["Claims"] == 1) echo "selected"; ?>>Regular Claims</option>
                    <option value="2" <?php if ($row7["Claims"] == 2) echo "selected"; ?>>New Execution</option>
                </select>
            </div>

            <div class="form-group col-md-4">
                <label class="form-label">Franchise <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="FrLocations" id="FrLocations"
                       placeholder="Search Franchise..."
                       value="<?php echo $FrLocations; ?>" required 
                       onclick="this.select();" <?php if($_GET['id']!=''){?> readonly <?php } ?>>
                <div id="autocomplete-list2" class="autocomplete-list"></div>
            </div>

            <div class="form-group col-md-4">
                <label class="form-label">Location ID <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="FrId" id="FrId" 
                       value="<?php echo $UnderFrId; ?>" readonly>
            </div>
        </div>
    </div>

    <div id="expenseContainer">
        <?php 
        $i = 1;
        $sql33 = "SELECT * FROM tbl_expense_request_items WHERE ExpId='$id'";
        $row33 = getList($sql33);
        foreach ($row33 as $result33) {
            $prdsrno = $result33["srno"];
            $totamt = 0;
            if(isset($_SESSION["cart_item$prdsrno"])){
                foreach ($_SESSION["cart_item$prdsrno"] as $product){
                    $totamt += $product['Qty'] * $product['PurchasePrice'];
                }
            }
        ?>
        <div class="expense-block border p-3 mb-3">
            <input type="hidden" name="srno[]" class="srno" id="srno<?php echo $i;?>" value="<?php echo $i;?>">

            <div class="row">
                <div class="form-group col-md-4">
                    <label class="form-label">Expense Category</label>
                    <select class="form-control" name="ExpCatId[]" id="ExpCatId<?php echo $i;?>" required onchange="checkExpCatId(this.value,<?php echo $i;?>)">
                        <option value="" disabled>Select Expense Category</option>
                        <?php
                        $sqlCat = "SELECT * FROM tbl_expenses_category WHERE Status=1";
                        $rowCat = getList($sqlCat);
                        foreach ($rowCat as $result) {
                        ?>
                        <option value="<?php echo $result['id']; ?>" <?php if ($result33["ExpCatId"] == $result['id']) echo "selected"; ?>>
                            <?php echo $result['Name']; ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label class="form-label">Amount</label>
                    <input type="text" class="form-control" name="Amount[]" id="Amount<?php echo $i;?>" value="<?php echo $result33['Amount']; ?>" oninput="calTotAmt()" required>
                </div>

                <div class="form-group col-md-3">
                    <label class="form-label">Expense Date</label>
                    <input type="date" class="form-control" name="ExpenseDate[]" id="ExpenseDate<?php echo $i;?>" value="<?php echo $result33['ExpenseDate']; ?>" onchange="checkDate(this.value,<?php echo $i;?>)" required>
                </div>

                <div class="form-group col-md-2">
                    <label class="form-label">Payment Type</label>
                    <select class="form-control" name="PaymentMode[]" id="PaymentMode<?php echo $i;?>" required>
                        <option value="" disabled>Select Payment Type</option>
                        <option value="Cash" <?php if ($result33["PaymentMode"] == 'Cash') echo "selected"; ?>>Cash</option>
                        <option value="Online" <?php if ($result33["PaymentMode"] == 'Online') echo "selected"; ?>>Online</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-3">
                    <label class="form-label">Vendor Mobile No</label>
                    <input type="number" class="form-control" name="VedPhone[]" id="VedPhone<?php echo $i;?>" value="<?php echo $result33['VedPhone']; ?>" required>
                </div>

                <div class="form-group col-md-9">
                    <label class="form-label">Narration</label>
                    <input type="text" class="form-control" name="Narration[]" id="Narration<?php echo $i;?>" value="<?php echo $result33['Narration']; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label class="form-label">Upload Receipt (PNG)</label>
                    <input type="file" class="form-control" id="Photo<?php echo $i;?>" name="Photo[]" accept=".png">
                    <?php if ($result33['Photo'] != '') { ?>
                        <a href="../expense_files/<?php echo $result33['Photo']; ?>" target="_blank"><?php echo $result33['Photo']; ?></a>
                    <?php } ?>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Upload Payment Receipt (PNG)</label>
                    <input type="file" class="form-control" id="Photo2<?php echo $i;?>" name="Photo2[]" accept=".png">
                    <?php if ($result33['Photo2'] != '') { ?>
                        <a href="../expense_files/<?php echo $result33['Photo2']; ?>" target="_blank">View Existing Receipt</a>
                    <?php } ?>
                </div>
            </div>

            <div class="row">
                <div class="form-group col-md-6">
                    <label class="form-label">Upload PDF</label>
                    <input type="file" class="form-control" id="Photo3<?php echo $i;?>" name="Photo3[]" accept=".pdf">
                    <?php if ($result33['Photo3'] != '') { ?>
                        <a href="../expense_files/<?php echo $result33['Photo3']; ?>" target="_blank">View Existing PDF</a>
                    <?php } ?>
                </div>

                <div class="form-group col-md-6">
                    <label class="form-label">Upload Product Image</label>
                    <input type="file" class="form-control" id="Photo4<?php echo $i;?>" name="Photo4[]" accept=".png">
                    <?php if ($result33['Photo4'] != '') { ?>
                        <a href="../expense_files/<?php echo $result33['Photo4']; ?>" target="_blank">View Existing Product Image</a>
                    <?php } ?>
                </div>
            </div>

            <div class="form-group col-md-12">
                <label class="form-label">Upload Multiple Photos (Convert to PDF)</label>
                <input type="file" class="form-control" id="Photo5<?php echo $i;?>" accept=".png" multiple onchange="convertToPDF(<?php echo $i;?>)">
                <input type="hidden" class="form-control" name="PdfLink[]" id="PdfLink<?php echo $i;?>" value="<?php echo $result33['PdfLink']; ?>" readonly>
            </div>

            <div class="row">
                <div class="form-group col-md-3">
                    <label class="form-label">GST</label>
                    <select class="form-control" name="Gst[]" id="Gst<?php echo $i;?>" required>
                        <option value="No" <?php if ($result33["Gst"] == 'No') echo "selected"; ?>>No</option>
                        <option value="Yes" <?php if ($result33["Gst"] == 'Yes') echo "selected"; ?>>Yes</option>
                    </select>
                </div>

                <div class="form-group col-md-7">
                    <label class="form-label">Did You Purchase Inventory Product?</label>
                    <select class="form-control" name="Product[]" id="Product<?php echo $i;?>" onchange="showAddButton(<?php echo $i;?>,this.value)">
                        <option value="No" <?php if ($result33["Product"] == 'No') echo "selected"; ?>>No</option>
                        <option value="Yes" <?php if ($result33["Product"] == 'Yes') echo "selected"; ?>>Yes</option>
                    </select>
                </div>

                <div class="form-group col-md-2" id="showbutton<?php echo $i;?>" style="<?php echo ($result33["Product"] == 'Yes') ? 'display:block;' : 'display:none;'; ?>">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-info openmodal w-100" onclick="openModal(<?php echo $i;?>)">+</button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12" id="showcart2<?php echo $i;?>" style="overflow-x: auto;">
                    <?php if(isset($_SESSION["cart_item$prdsrno"])) { ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Qty</th>
                                <th>Purchase Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION["cart_item$prdsrno"] as $product){ ?>
                            <tr>
                                <td><?php echo $product['ProductName'];?></td>
                                <td><?php echo $product['Qty']." ".$product['Unit'];?></td>
                                <td><?php echo $product['PurchasePrice'];?></td>
                                <td><?php echo $product['PurchasePrice']*$product['Qty'];?></td>
                                <td><a href="javascript:void(0)" onclick="delete_prod('<?php echo $product['code'];?>')"><i class="fa fa-trash text-danger"></i></a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>
            </div>

            <input type="hidden" id="TotalAmt<?php echo $i;?>" value="<?php echo $totamt;?>" class="form-control">

            <div class="mt-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.expense-block').remove();">&times; Remove</button>
            </div>
        </div>
        <?php $i++; } ?>
    </div>

    <div class="row p-3">
        <div class="form-group col-md-6">
            <label class="form-label">Total Amount</label>
            <input type="text" class="form-control" id="TotAmt" name="TotAmt" value="<?php echo $row7['Amount']; ?>" readonly>
        </div>

        <div class="form-group col-md-6">
            <label class="form-label">Date</label>
            <input type="date" class="form-control" id="ExpDate" name="ExpDate" value="<?php echo $ExpDate; ?>" required readonly>
        </div>

        <div class="form-group col-md-12">
            <label class="form-label">Remark / Message</label>
            <input type="text" class="form-control" id="Remark" name="Remark" value="<?php echo $row7['Narration']; ?>" required>
        </div>

        <div class="form-group col-md-12">
            <label class="form-label">Send for Approval</label>
            <select class="form-control" name="SendToApproval" id="SendToApproval" required>
                <option value="Yes" <?php if ($row7["SendToApproval"] == 'Yes') echo "selected"; ?>>Yes</option>
                <option value="No" <?php if ($row7["SendToApproval"] == 'No') echo "selected"; ?>>No</option>
            </select>
        </div>
    </div>

    <input type="hidden" name="CreatedBy" value="<?php echo $_SESSION['User']['id']; ?>" id="CreatedBy">

    <div class="card-footer">
        <button class="btn btn-block btn-primary rounded" type="submit" name="submit" id="submit" disabled>Submit</button>
    </div>
</form>

                 
                            </div>
                        </div>



<div id="myModal" class="modal fade" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">

                            <h4 class="modal-title">Add Product</h4>
                        </div>
                        <div class="modal-body">

                            <div class="card">
                                <div class="row">
                                    <div class="form-group col-md-10 col-12">
                                        <label class="form-label">Product Name </label>
                                        <input type="text" class="form-control" autocomplete="off" name="ProductName" id="ProductName" placeholder="" value="" onClick="this.select();">
                                        <div id="autocomplete-list3" class="autocomplete-list" style="display: none; position: absolute;"></div>

                                    </div>

                                    <div class="form-group col-md-2 col-12">
                                        <label class="form-label">ID </label>
                                        <input type="text" class="form-control" name="ProdId" id="ProdId" value="" readonly>

                                    </div>

                                    <!--<div class="form-group col-md-3 col-6">
                                        <label class="form-label">Available Stock </label>
                                        <input type="text" name="AvailStock" id="AvailStock" class="form-control" placeholder="" value="" autocomplete="off" readonly>
                                        <div class="clearfix"></div>
                                    </div>-->
<input type="hidden" name="AvailStock" id="AvailStock" class="form-control" placeholder="" value="" autocomplete="off" readonly>
                                  <div class="form-group col-md-4 col-12">
    <label class="form-label">Stock In Qty</label>
    <div class="input-group">
        <input type="text" name="Qty" id="Qty" class="form-control" placeholder="" value="<?php echo $row7["Qty"]; ?>" autocomplete="off">
        <input type="text" name="Unit" id="Unit" class="form-control" placeholder="" value="<?php echo $row7["Unit"]; ?>" autocomplete="off" style="max-width: 60px;" readonly>
    </div>
    <div class="clearfix"></div>
</div>


                                    <div class="form-group col-md-5 col-12">
                                        <label class="form-label">Purchase Price (Per Qty) </label>
                                        <input type="text" name="PurchasePrice" id="PurchasePrice" class="form-control" placeholder="" value="" autocomplete="off" required>
                                        <div class="clearfix"></div>
                                    </div>
 <input type="hidden" name="SellPrice" id="SellPrice" class="form-control" placeholder="" value="<?php echo $row7["SellPrice"]; ?>" autocomplete="off" readonly>
                                    <!--<div class="form-group col-md-2 col-6">
                                        <label class="form-label">Sell Price </label>
                                        <input type="text" name="SellPrice" id="SellPrice" class="form-control" placeholder="" value="<?php echo $row7["SellPrice"]; ?>" autocomplete="off" readonly>
                                        <div class="clearfix"></div>
                                    </div>-->

                                    <input type="hidden" name="code" id="code" class="form-control" placeholder="" value="" autocomplete="off" readonly>
                                    <input type="hidden" name="prdsrno" id="prdsrno" class="form-control" placeholder="" value="" autocomplete="off" readonly>
                                    <div class="form-group col-md-3 col-6" style="padding-top: 30px;">
                                        <button type="button" id="add" class="btn btn-success btn-finish" onclick="addToCart()">Add</button>

                                    </div>

                                </div>

                                <div class="form-row">

                                    <div class="col-lg-12 showcart" id="showcart" style="overflow-x: auto; width: 100%;">


                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                    </div>

                </div>
            </div>


    
    <div id="loading-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7); z-index:9999; backdrop-filter: blur(4px);">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); text-align:center; width:300px;">
        <div class="progress" style="height: 25px;">
            <div id="loading-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                 role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                0%
            </div>
        </div>
        <p style="margin-top:15px; font-size:16px;">Saving your data, please wait...</p>
    </div>
</div>


<div id="loading-overlay2" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7); z-index:9999; backdrop-filter: blur(4px);">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); text-align:center;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
        <p id="loading-percentage2" style="margin-top:10px; font-weight:bold; font-size:18px;">0%</p>
        <p style="font-size:16px;">Converting your photos into pdf. Please wait</p>
    </div>
</div>

                    </div>


                    <?php include_once 'footer.php'; ?>
                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>
<div id="loader">Please wait...</div>

    <?php include_once 'footer_script.php'; ?>

  <script>
   
    function checkExpCatId(val, srno) {
    var $select = $('#Product' + srno);
    $select.empty(); // Clear all options

    if (val == 1) {
        // Add only 'Yes' option
        $select.append('<option value="Yes" selected>Yes</option>');
        showAddButton(srno, 'Yes');
    } else {
        // Add both options
        $select.append('<option value="No">No</option>');
        $select.append('<option value="Yes">Yes</option>');
        
        // Default select "No" or maintain selection logic
        $select.val('No');
        showAddButton(srno, 'No');
    }
}
        let expenseRowCount = $('#rncnt').val();
        // Initialize preview for all 4 image inputs dynamically
        showPreview('Photo' + expenseRowCount, 'PhotoPreviewBox' + expenseRowCount);
        showPreview('Photo2' + expenseRowCount, 'Photo2PreviewBox' + expenseRowCount);
        showPreview('Photo3' + expenseRowCount, 'Photo3PreviewBox' + expenseRowCount);
        showPreview('Photo4' + expenseRowCount, 'Photo4PreviewBox' + expenseRowCount);
        showPreviewMultiple('Photo5' + expenseRowCount, 'Photo5PreviewBox' + expenseRowCount);

        function showPreview(inputId, previewBoxId) {
            const input = document.getElementById(inputId);
            const box = document.getElementById(previewBoxId);

            if (!input || !box) {
                console.warn("Element not found:", inputId, previewBoxId);
                return;
            }

            input.addEventListener('change', function() {
                const file = this.files[0];
                if (!file) return;

                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        box.innerHTML = `<img src="${e.target.result}" class="preview-img-inside" alt="Preview">`;
                    };
                    reader.readAsDataURL(file);
                } else if (file.type === 'application/pdf') {
                    box.innerHTML = `<div class="upload-box-content"><i class="fas fa-file-pdf"></i><span>${file.name}</span></div>`;
                } else {
                    box.innerHTML = `<div class="upload-box-content"><i class="fas fa-file"></i><span>${file.name}</span></div>`;
                }
            });
        }

 function showPreviewMultiple(inputId, previewBoxId) {
        const input = document.getElementById(inputId);
        const box = document.getElementById(previewBoxId);

        if (!input || !box) return;

        input.addEventListener('change', function () {
        const files = this.files;
        previewBox.innerHTML = ''; // Clear existing previews

        Array.from(files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-img-inside';
                    previewBox.appendChild(img);
                };
                reader.readAsDataURL(file);
            } else {
                const div = document.createElement('div');
                div.className = 'upload-box-content';
                div.innerHTML = `<i class="fas fa-file"></i><span>${file.name}</span>`;
                previewBox.appendChild(div);
            }
        });
    });
    }
    
   function checkProdAdd(srno) {
    const action = "checkProdAdd";
    return $.ajax({
        url: "ajax_files/ajax_exp_mult_products.php",
        method: "POST",
        data: {
            action: action,
            srno: srno
        }
    });
}

 function checkDate(date, srno) {
    if (!date) return false;

    const selectedDate = new Date(date);
    const today = new Date();

    selectedDate.setHours(0, 0, 0, 0);
    today.setHours(0, 0, 0, 0);

    const timeDiff = today - selectedDate;
    const daysDiff = timeDiff / (1000 * 60 * 60 * 24);

    if (daysDiff > 20) {
        swal({
            title: "Error",
            text: "You cannot claim this expense. The expense date is more than 20 days old.",
            type: "error",
            confirmButtonText: "OK"
        });
        $('#submit').prop('disabled', true);
        return false;
    } else {
        $('#submit').prop('disabled', false);
        return true;
    }
}

function addExpenseRow() {
    console.log(expenseRowCount);
    
   const ExpenseDate = $('#ExpenseDate' + expenseRowCount).val();
if (!checkDate(ExpenseDate, expenseRowCount)) {
    return; // Will now correctly stop only if the date is invalid
}

    const Product = $('#Product' + expenseRowCount).val();
    const TotalAmt = parseFloat($('#TotalAmt' + expenseRowCount).val()) || 0;
    const Amount = parseFloat($('#Amount' + expenseRowCount).val()) || 0;

    // Always disable submit at start
    $('#submit').prop('disabled', true);

    const showMismatchAlert = () => {
        swal({
            title: "Error",
            text: "Expense Amount and Product Amount do not match",
            type: "error",
            confirmButtonText: "OK"
        });
    };

    const proceedWithLoading = () => {
        loadExpenseRow();
        $('#submit').prop('disabled', false);
    };

    // Case 1: Product is "Yes" – perform checks
    if (Product === 'Yes') {
        checkProdAdd(expenseRowCount).then(data => {
            console.log("CheckProdAdd Result:", data);

            if (parseInt(data) === 0) {
                swal({
                    title: "Error",
                    text: "Please add Purchase Inventory Product",
                    type: "error",
                    confirmButtonText: "OK"
                });
                return;
            }

            if (TotalAmt === Amount) {
                proceedWithLoading();
            } else {
                showMismatchAlert();
            }
        }).catch(error => {
            console.error("AJAX error in checkProdAdd:", error);
        });
    }

    // Case 2: Product is "No" – directly add row (skip amount match check)
    else {
        proceedWithLoading();
    }
}

function loadExpenseRow() {
    $('#submit').prop('disabled', true); // Keep disabled until next validation

    expenseRowCount++;
    const action = "getExpenseRow";

    $.ajax({
        url: "ajax_files/ajax_expenses_mult_prod.php",
        method: "POST",
        data: {
            action: action,
            id: expenseRowCount
        },
        success: function (data) {
            $('#expenseContainer').append(data);

            setTimeout(() => {
                showPreview('Photo' + expenseRowCount, 'PhotoPreviewBox' + expenseRowCount);
                showPreview('Photo2' + expenseRowCount, 'Photo2PreviewBox' + expenseRowCount);
                showPreview('Photo3' + expenseRowCount, 'Photo3PreviewBox' + expenseRowCount);
                showPreview('Photo4' + expenseRowCount, 'Photo4PreviewBox' + expenseRowCount);
                showPreviewMultiple('Photo5' + expenseRowCount, 'Photo5PreviewBox' + expenseRowCount);
            }, 100);
        }
    });
}

        /*function addExpenseRow() {
            const container = document.getElementById('expenseContainer');
            const lastBlock = container.querySelector('.expense-block:last-child');
            const newBlock = lastBlock.cloneNode(true);

            // Clear inputs except hidden srno
            newBlock.querySelectorAll('input').forEach(input => {
                if (input.type !== 'hidden') input.value = '';
            });

            newBlock.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
            newBlock.querySelectorAll('a').forEach(a => a.remove());

            // Remove old button group if any
            const existingBtnGroup = newBlock.querySelector('.btn-group-container');
            if (existingBtnGroup) existingBtnGroup.remove();

            // Add new buttons
            const btnGroup = document.createElement('div');
            btnGroup.className = 'btn-group-container';
            btnGroup.style = 'display: flex; gap: 10px; justify-content: flex-start; padding: 10px 20px;';

            const addBtn = document.createElement('button');
            addBtn.type = 'button';
            addBtn.className = 'btn btn-success';
            addBtn.innerText = '+ Add';
            addBtn.onclick = addExpenseRow;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger remove-btn';
            removeBtn.innerHTML = '&times; Remove';
            removeBtn.onclick = function () {
                newBlock.remove();
                updateSrnoFields();
            };

            btnGroup.appendChild(addBtn);
            btnGroup.appendChild(removeBtn);
            newBlock.appendChild(btnGroup);

            container.appendChild(newBlock);
            updateSrnoFields();
        }*/

        function updateSrnoFields() {
            const srnos = document.querySelectorAll('.srno');
            //const showcarts = document.querySelectorAll('.showcart');
            const productSelects = document.querySelectorAll('.product-select');
            const showbutton = document.querySelectorAll('.showbutton');
            const openmodal = document.querySelectorAll('.openmodal');
            srnos.forEach((el, i) => {
                el.value = i + 1;
            });

            // showcarts.forEach((el, i) => {
            //     el.id = 'showcart' + (i + 1);
            // });

            productSelects.forEach((el, i) => {
                el.setAttribute('onchange', `showAddButton(${i + 1}, this.value)`);
                //$(`#showbutton${i + 1}`).hide();
            });

            showbutton.forEach((el, i) => {
                el.id = 'showbutton' + (i + 1);
            });

            openmodal.forEach((el, i) => {
                el.setAttribute('onclick', `openModal(${i + 1})`);
            });

        }

        function showAddButton(srno, val) {
            if (val == 'Yes') {
                $('#showbutton' + srno).show();
                $('#submit').prop('disabled', true);
                
            } else {
                $('#showbutton' + srno).hide();
                $('#showcart2' + srno).html('');
                $('#submit').prop('disabled', false);
            }
    
        }

        function openModal(srno) {
            $('#myModal').modal('show');
            $('#prdsrno').val(srno);
            displayCart();
        }
    </script>

    <script type="text/javascript">
        let currentFocus2 = -1;

        $(document).ready(function() {
            $("#FrLocations").on("input", function() {
                let FrLocations = $(this).val();
                if (FrLocations.length === 0) {
                    $("#autocomplete-list2").hide();
                    return;
                }
                var action = "getFrLocationList";
                $.ajax({
                    url: "ajax_files/ajax_dropdown.php",
                    method: "POST",
                    data: {
                        action: action,
                        FrLocations: FrLocations
                    },
                    success: function(data) {
                        console.log(data);
                        $("#autocomplete-list2").empty().show();
                        currentFocus2 = -1;

                        if (data.length === 0) {
                            $("#autocomplete-list2").hide();
                            return;
                        }

                        data.forEach(function(item) {
                            $("#autocomplete-list2").append(`<div class="autocomplete-item" onclick="getFrDetails(${item.id})">${item.ShopName}-${item.Phone}</div>`);
                        });

                        $(".autocomplete-item").on("click", function() {
                            $("#FrLocations").val($(this).text());
                            $("#autocomplete-list2").hide();
                        });
                    }
                });
            });

            $("#FrLocations").on("keydown", function(e) {
                let items = $(".autocomplete-item");

                if (e.key === "ArrowDown") {
                    currentFocus2++;
                    if (currentFocus2 >= items.length) currentFocus2 = 0;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === "ArrowUp") {
                    currentFocus2--;
                    if (currentFocus2 < 0) currentFocus2 = items.length - 1;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === "Enter") {
                    e.preventDefault();
                    if (currentFocus2 > -1 && items[currentFocus2]) {
                        items.eq(currentFocus2).click();
                    }
                }
            });

            function setActive(items) {
                items.removeClass("active");
                if (currentFocus2 >= 0 && currentFocus2 < items.length) {
                    items.eq(currentFocus2).addClass("active");
                    items.eq(currentFocus2)[0].scrollIntoView({
                        block: "nearest"
                    });
                }
            }

            $(document).click(function(e) {
                if (!$(e.target).closest("#FrLocations, #autocomplete-list2").length) {
                    $("#autocomplete-list2").hide();
                }
            });
        });

        function getFrDetails(id) {
            $('#FrId').val(id);
        }
    </script>


    <script>
        let currentFocus3 = -1;

        $(document).ready(function() {
            $("#ProductName").on("input", function() {
                let ProductName = $(this).val();
                if (ProductName.length === 0) {
                    $("#autocomplete-list3").hide();
                    return;
                }
                var action = "getProductList";
                var FrId = $('#FrId').val();
                $.ajax({
                    url: "ajax_files/ajax_dropdown.php",
                    method: "POST",
                    data: {
                        action: action,
                        ProductName: ProductName,
                        FrId: FrId
                    },
                    success: function(data) {
                        console.log(data);
                        $("#autocomplete-list3").empty().show();
                        currentFocus3 = -1;

                        if (data.length === 0) {
                            $("#autocomplete-list3").hide();
                            return;
                        }

                        data.forEach(function(item) {
                            $("#autocomplete-list3").append(`<div class="autocomplete-item" onclick="getAvailProdStock(${item.id})">${item.ProductName}</div>`);
                        });

                        $(".autocomplete-item").on("click", function() {
                            $("#ProductName").val($(this).text());
                            $("#autocomplete-list3").hide();
                        });
                    }
                });
            });

            $("#ProductName").on("keydown", function(e) {
                let items = $(".autocomplete-item");

                if (e.key === "ArrowDown") {
                    currentFocus3++;
                    if (currentFocus3 >= items.length) currentFocus3 = 0;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === "ArrowUp") {
                    currentFocus3--;
                    if (currentFocus3 < 0) currentFocus3 = items.length - 1;
                    setActive(items);
                    e.preventDefault();
                } else if (e.key === "Enter") {
                    e.preventDefault();
                    if (currentFocus3 > -1 && items[currentFocus3]) {
                        items.eq(currentFocus3).click();
                    }
                }
            });

            function setActive(items) {
                items.removeClass("active");
                if (currentFocus3 >= 0 && currentFocus3 < items.length) {
                    items.eq(currentFocus3).addClass("active");
                    items.eq(currentFocus3)[0].scrollIntoView({
                        block: "nearest"
                    });
                }
            }

            $(document).click(function(e) {
                if (!$(e.target).closest("#ProductName, #autocomplete-list3").length) {
                    $("#autocomplete-list3").hide();
                }
            });
        });

        function addToCart() {
            var action = "addToCart";
            var code = $('#code').val();
            var ProdId = $('#ProdId').val();
            var quantity = $('#Qty').val();
            var Unit = $('#Unit').val();
            var PurchasePrice = $('#PurchasePrice').val();
            var SellPrice = $('#SellPrice').val();
            var prdsrno = $('#prdsrno').val();
            if (ProdId == '') {
                alert("Please Select Product");
            } else if (quantity == '') {
                alert("Please Enter Qty");
            } else {
                $.ajax({
                    url: "ajax_files/ajax_exp_mult_products.php",
                    method: "POST",
                    data: {
                        action: action,
                        code: code,
                        quantity: quantity,
                        id: ProdId,
                        PurchasePrice: PurchasePrice,
                        SellPrice: SellPrice,
                        prdsrno: prdsrno,
                        Unit:Unit
                    },
                    beforeSend: function() {
                        $('#add').attr('disabled', 'disabled');
                        $('#add').text('Please Wait...');
                    },
                    success: function(data) {
                        //alert(data);
                        console.log(data);
                        displayCart();
                        $('#add').attr('disabled', false);
                        $('#add').text('Add');
                        $('#code').val('');
                        $('#ProductName').val('');
                        $('#ProdId').val(0).attr("selected", true);
                        $('#Qty').val('');
                        $('#Unit').val('');
                        $('#PurchasePrice').val('');
                        $('#SellPrice').val('');
                        $('#AvailStock').val('');
                        
                    }
                });
            }
        }

        function displayCart() {
            var action = "displayCart";
            var prdsrno = $('#prdsrno').val();
            $.ajax({
                url: "ajax_files/ajax_exp_mult_products.php",
                type: "POST",
                data: {
                    action: action,
                    prdsrno: prdsrno
                },
                success: function(data) {
                    console.log(data);
                    $('#showcart').html(data);
                    $('#showcart2' + prdsrno).html(data);
                    calTotalQty();
                    calTotal_Amt();
                    calTotAmt();
                },

            });
        }

        function calTotalQty() {
             var prdsrno = $('#prdsrno').val();
            var action = "calTotalQty";
            $.ajax({
                url: "ajax_files/ajax_exp_mult_products.php",
                type: "POST",
                data: {
                    action: action,
                    prdsrno:prdsrno
                },
                success: function(data) {
                    console.log(data);
                    if(data <= 0){
                        $('#submit').prop('disabled', true);
                    }
                    else{
                        $('#submit').prop('disabled', false);
                    }
                    //$('#TotQty').val(data);
                },

            });
        }
        
        function calTotal_Amt() {
             var prdsrno = $('#prdsrno').val();
            var action = "calTotalAmt";
            $.ajax({
                url: "ajax_files/ajax_exp_mult_products.php",
                type: "POST",
                data: {
                    action: action,
                    prdsrno:prdsrno
                },
                success: function(data) {
                   //alert(data);
                   $('#TotalAmt'+ prdsrno).val(data);
                },

            });
        }
        
        

        function delete_prod(code) {
            var prdsrno = $('#prdsrno').val();
            if (confirm("Are you sure you want to delete Record?")) {
                var action = "delete_cart_prod";
                $.ajax({
                    url: "ajax_files/ajax_exp_mult_products.php",
                    type: "POST",
                    data: {
                        action: action,
                        code: code,
                        prdsrno: prdsrno
                    },
                    success: function(data) {
                        console.log(data);
                        displayCart();

                    },

                });
            }
        }

        function getProdDetails(id) {
            var action = "getProdDetails";
            $.ajax({
                url: "ajax_files/ajax_exp_mult_products.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                success: function(data) {
                    //alert(data);
                    console.log(data);
                    var res = JSON.parse(data);
                    $('#PurchasePrice').val(res.PurchasePrice);
                    $('#SellPrice').val(res.MinPrice);
                    $('#code').val(res.code);
                    $('#Unit').val(res.Unit);

                }
            });
        }

        function getAvailProdStock(id) {
            $('#ProdId').val(id);
            getProdDetails(id);
            var action = "getAvailProdStock";
            $.ajax({
                url: "ajax_files/ajax_exp_mult_products.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                success: function(data) {
                    //alert(data);
                    console.log(data);
                    $('#AvailStock').val(data);

                }
            });
        }
    </script>
    <script>
        function calTotAmt() {
    var prdsrno = $('#prdsrno').val();
    var prdamt = parseFloat($('#TotalAmt' + prdsrno).val()) || 0;
    var Amount = parseFloat($('#Amount' + prdsrno).val()) || 0;

    console.log("SR No:", prdsrno, "TotalAmt:", prdamt, "Amount:", Amount);

    if (prdamt === Amount) {
        $('#submit').prop('disabled', false);
    } else {
        $('#submit').prop('disabled', true);
    }

    getSubTotal(); 
}


        function getSubTotal() {
            var sum = 0;
            $(".txt").each(function() {
                if (!isNaN(this.value) && this.value.length != 0) {
                    sum += parseFloat(this.value);
                }
            });
            $('#TotAmt').val(sum);

        }

        function getExpId(id) {
            $('#myModal').modal('show');
            $('.Exp_Id').val(id);
        }

        function uploadImageSingle(prdid) {
            //alert(prdid);
            var action = "save";
            var pageval = "expenses";
            //Android.uploadImageSingle(''+prdid+'',''+action+'',''+pageval+'');
        }

        function uploadImageSingle2(prdid) {
            //alert(prdid);
            var action = "saveexpimg2";
            var pageval = "expenses";
            // Android.uploadImageSingle(''+prdid+'',''+action+'',''+pageval+'');
        }

let progressInterval;

function simulateProgressBar() {
    let percent = 0;
    $('#loading-overlay').show();

    progressInterval = setInterval(function () {
        percent += Math.floor(Math.random() * 10) + 1;
        if (percent >= 95) percent = 95; // prevent hitting 100% too early

        $('#loading-progress-bar')
            .css('width', percent + '%')
            .attr('aria-valuenow', percent)
            .text(percent + '%');
    }, 200);
}

function completeProgressBar() {
    clearInterval(progressInterval);
    $('#loading-progress-bar')
        .css('width', '100%')
        .attr('aria-valuenow', 100)
        .text('100%');

    setTimeout(function () {
        $('#loading-overlay').fadeOut();
    }, 500);
}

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

      $(document).ready(function () {
    $('#validation-form').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: "ajax_files/ajax_expenses_mult_prod.php",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,
            beforeSend: function () {
                $('#submit').attr('disabled', true).text('Please Wait...');
                simulateProgressBar();
            },
            success: function (data) {
                 completeProgressBar();
                $('#submit').attr('disabled', false).text('Submit');

                if (data == 1) {
                    setTimeout(function () {
                        swal({
                            title: "Thank you",
                            text: "Your expenses request successfully submitted.",
                            type: "success",
                            confirmButtonText: "OK"
                        }, function (isConfirm) {
                            if (isConfirm) {
                                window.location.href = "view-employee-expenses.php";
                            }
                        });
                    }, 500);
                } else if (data == 0) {
                    setTimeout(function () {
                        swal({
                            title: "Error",
                            text: "Today same amount expenses request already exists!",
                            type: "error",
                            confirmButtonText: "OK"
                        });
                    }, 500);
                }
            }
        });
    });
});
        
        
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