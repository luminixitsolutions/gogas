<?php
session_start();
require_once 'config.php';
require_once 'dbcontroller.php';
$db_handle = new DBController();
require_once 'auth.php';

$PageName = "PR Request";
$UserId = $_SESSION['User']['id'];
$FrId = $UserId;
$today = date('Y-m-d');

$rowUser = getRecord("SELECT UnderFrId FROM tbl_users WHERE id='$UserId'");
$UnderFrId = isset($rowUser['UnderFrId']) ? $rowUser['UnderFrId'] : 0;
$Locations = $UnderFrId;
$FrLocations = '';
if ($UnderFrId) {
    $rowLoc = getRecord("SELECT ShopName, Phone FROM tbl_users_bill WHERE id='$UnderFrId'");
    if ($rowLoc) $FrLocations = trim($rowLoc['ShopName'] . '-' . $rowLoc['Phone'], '-');
}
?>
<!doctype html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $Proj_Title; ?> - PR Request</title>
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        /* App colors: green #1a7f5c - no blue, no purple */
        :root { --pr-green: #1a7f5c; --pr-green-hover: #156b4a; }
        .page-title-pr { font-size:1.15rem; font-weight:700; color:#1a7f5c; margin-bottom:14px; word-break:break-word; }
        @media (min-width: 576px) { .page-title-pr { font-size:1.3rem; } }
        .pr-franchise-block { margin-bottom:16px; }
        .pr-request-card .form-control,
        .pr-request-card .form-control:focus {
            border-color: #a8d5b8 !important;
            outline: none !important;
        }
        .pr-request-card .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(26, 127, 92, 0.2) !important;
        }
        .pr-franchise-block .form-control { border-radius:10px; border:1px solid #a8d5b8; }
        .pr-table-wrap .form-control { border: 1px solid #a8d5b8; }
        .pr-franchise-list { position:absolute; left:0; right:0; max-height:180px; overflow-y:auto; background:#fff; border:1px solid #ddd; border-radius:8px; z-index:1050; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        .pr-franchise-item { padding:10px 12px; cursor:pointer; border-bottom:1px solid #f0f0f0; font-size:14px; }
        .pr-franchise-item:hover, .pr-franchise-item.active { background:#e8f5e9; }
        .pr-table-wrap { overflow-x:auto; -webkit-overflow-scrolling:touch; margin-bottom:12px; }
        .pr-table-wrap .table { min-width:720px; margin-bottom:0; }
        .table thead th {
            background:#1a7f5c; color:#fff; font-size:11px; text-align:center; font-weight:700; text-transform:uppercase;
            border:1px solid #156b4a; vertical-align:middle; white-space:nowrap; padding:8px 4px;
        }
        @media (min-width: 768px) { .table thead th { font-size:12px; padding:9px 6px; } }
        .table td { font-size:12px; text-align:center; vertical-align:middle; padding:6px 4px; }
        @media (min-width: 768px) { .table td { font-size:13px; padding:8px 6px; } }
        .table input, .table select { font-size:12px; max-width:100%; }
        @media (min-width: 768px) { .table input, .table select { font-size:13px; } }
        .qty-input { width:70px; text-align:center; }
        @media (min-width: 576px) { .qty-input { width:80px; } }
        .rate-input { width:85px; text-align:center; }
        @media (min-width: 576px) { .rate-input { width:100px; } }
        .total-box-pr { background:#e8f5e9; border:1px solid #c8e6c9; padding:10px 14px; border-radius:12px; font-weight:700; text-align:right; color:#1a7f5c; }
        .btn-add-row-pr { background:#1a7f5c; color:#fff; border:none; border-radius:10px; padding:10px 20px; font-weight:600; }
        .btn-add-row-pr:hover { color:#fff; background:#156b4a; }
        .btn-remove-row-pr { background:#dc3545; color:#fff; border:none; width:32px; height:32px; border-radius:8px; padding:0; line-height:1; cursor:pointer; }
        .btn-remove-row-pr:hover { color:#fff; background:#c82333; }
        .btn-request-stock { background:#1a7f5c; color:#fff; border:none; border-radius:10px; padding:10px 20px; font-weight:600; }
        .btn-request-stock:hover { color:#fff; background:#156b4a; }
        .btn-view-pr-list { background:#5a6268; color:#fff; border-radius:10px; padding:10px 20px; font-weight:600; }
        .btn-view-pr-list:hover { color:#fff; background:#545b62; }
        .ui-autocomplete { font-size:13px; max-height:220px; overflow-y:auto; z-index:1050 !important; }
        #prItemModal .ui-autocomplete { z-index: 1100 !important; max-height:200px; }
        .card-body { padding:1rem; }
        @media (min-width: 576px) { .card-body { padding:1.25rem; } }
        .pr-empty-row { text-align:center; color:#6c757d; padding:24px; font-size:14px; }
        .btn-edit-row { background:#1a7f5c; color:#fff; border:none; border-radius:6px; padding:4px 10px; font-size:12px; margin-right:4px; }
        .btn-edit-row:hover { color:#fff; background:#156b4a; }
        .btn-delete-row { background:#dc3545; color:#fff; border:none; border-radius:6px; padding:4px 10px; font-size:12px; }
        .btn-delete-row:hover { color:#fff; background:#c82333; }
        #prItemModal { z-index: 1060 !important; }
        #prItemModal.show { display: block !important; }
        #prItemModal .modal-content { border-radius:12px; border:1px solid #a8d5b8; }
        #prItemModal .modal-header { background:#1a7f5c; color:#fff; border-radius:12px 12px 0 0; }
        #prItemModal .modal-header .close { color:#fff; opacity:1; }
        #prItemModal .btn-save-item { background:#1a7f5c; color:#fff; border:none; }
        #prItemModal .btn-save-item:hover { color:#fff; background:#156b4a; }
        .pr-quotation-upload { margin-bottom:0; }
        .pr-quotation-label {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 20px; border: 2px dashed #a8d5b8; border-radius: 12px; background: #f8fdf9;
            cursor: pointer; transition: 0.2s; text-align: center;
        }
        .pr-quotation-label:hover { background: #e8f5e9; border-color: #1a7f5c; }
        .pr-quotation-label i { font-size: 28px; color: #1a7f5c; margin-bottom: 8px; }
        .pr-quotation-label span { font-size: 13px; color: #555; }
    </style>
    <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
</head>
<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">
                <div class="card pr-request-card">
                    <div class="card-body">
                        <h5 class="page-title-pr">Request Product Stock (PR Request)</h5>
                        <input type="hidden" id="FrId" value="<?php echo (int)$FrId; ?>">

                        <div class="pr-franchise-block">
                            <label class="form-label font-weight-bold mb-1">Franchise <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <input type="text" class="form-control" id="FrLocations" placeholder="Search and select franchise..." value="<?php echo htmlspecialchars($FrLocations); ?>" autocomplete="off" onclick="this.select();">
                                <div id="autocomplete-franchise" class="pr-franchise-list" style="display:none;"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-add-row-pr" id="addRowBtn"><i class="fa fa-plus"></i> Add More</button>
                        </div>

                        <form id="prForm" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="FrId" value="<?php echo (int)$FrId; ?>">
                            <input type="hidden" name="Locations" id="LocationsForm" value="<?php echo (int)$Locations; ?>">
                            <div class="mb-3 pr-quotation-block">
                                <label class="form-label font-weight-bold mb-1">Upload Quotation</label>
                                <div class="pr-quotation-upload">
                                    <input type="file" id="QuotationFile" name="QuotationFile" class="d-none" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg">
                                    <label for="QuotationFile" class="pr-quotation-label">
                                        <i class="fa fa-cloud-upload-alt"></i>
                                        <span>Click to upload quotation (PDF, Word, Image)</span>
                                    </label>
                                    <div class="pr-quotation-filename mt-1 small text-muted" id="quotationFileName"></div>
                                </div>
                            </div>
                            <div class="table-responsive pr-table-wrap">
                                <table class="table table-hover table-bordered" id="prTable">
                                    <thead>
                                        <tr>
                                            <th>DATE</th>
                                            <th>MATERIAL TYPE</th>
                                            <th>MATERIAL NAME</th>
                                            <th>QTY</th>
                                            <th>QUOTATION RATE</th>
                                            <th>UOM</th>
                                            <th>VENDOR NAME</th>
                                            <th>VENDOR CONTACT</th>
                                            <th>VENDOR ADDRESS</th>
                                            <th style="width:100px;">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody id="prTableBody">
                                        <tr class="pr-empty-row" id="prEmptyRow">
                                            <td colspan="10">No records. Click "Add More" to add an item.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </form>

                        <div class="total-box-pr mt-3">
                            Total Quantity : <span id="TotQty">0</span>
                        </div>

                        <div class="text-center mt-4 d-flex flex-wrap gap-2 justify-content-center">
                            <button class="btn btn-request-stock" id="submitOrder"><i class="fa fa-paper-plane"></i> Request Stock</button>
                            <a href="view-pr-request.php" class="btn btn-view-pr-list">View PR List</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Item Modal -->
        <div class="modal fade" id="prItemModal" tabindex="-1" role="dialog" aria-labelledby="prItemModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="prItemModalLabel">Add Item</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="modalRowIndex" value="">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="modalDate" value="<?php echo $today; ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Material Type</label>
                                <select class="form-control" id="modalMaterialType">
                                    <option value="">-- Select --</option>
                                    <option value="ASSET">ASSET</option>
                                    <option value="RAW MATERIAL">RAW MATERIAL</option>
                                    <option value="MRP">MRP</option>
                                </select>
                            </div>
                            <div class="col-12 form-group">
                                <label>Material Name <span class="text-danger">*</span></label>
                                <input type="hidden" id="modalProdId" value="0">
                                <input type="text" class="form-control" id="modalMaterialName" placeholder="Type to search..." autocomplete="off">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Qty</label>
                                <input type="number" class="form-control" id="modalQty" min="0" value="0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>Quotation Rate</label>
                                <input type="number" class="form-control" id="modalRate" min="0" step="0.01" value="0">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>UOM</label>
                                <input type="text" class="form-control" id="modalUom" placeholder="UOM">
                            </div>
                            <div class="col-12 form-group">
                                <label>Vendor Name</label>
                                <input type="hidden" id="modalVedId" value="0">
                                <input type="text" class="form-control" id="modalVendorName" placeholder="Type to search..." autocomplete="off">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Vendor Contact</label>
                                <input type="text" class="form-control" id="modalVendorContact" placeholder="Auto-filled">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Vendor Address</label>
                                <input type="text" class="form-control" id="modalVendorAddress" placeholder="Auto-filled">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-save-item" id="modalSaveBtn"><i class="fa fa-save"></i> Save</button>
                        <button type="button" class="btn btn-save-item" id="modalUpdateBtn" style="display:none;"><i class="fa fa-edit"></i> Update</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <br><br><br><br>
    <?php include 'footer.php'; ?>

    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.js"></script>
    <script src="js/main.js"></script>
    <script>
    $(function() {
      var FrId = $('#FrId').val() || '0';
      var today = '<?php echo $today; ?>';
      var currentFocusFr = -1;
      var rowIndex = 0;

      function showPrModal() {
        var el = document.getElementById('prItemModal');
        if (!el) return;
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          (bootstrap.Modal.getOrCreateInstance(el) || new bootstrap.Modal(el)).show();
        } else if ($.fn.modal) {
          $('#prItemModal').modal('show');
        } else {
          $(el).addClass('show').css('display', 'block').attr('aria-hidden', 'false');
          $('body').addClass('modal-open');
          $('<div class="modal-backdrop fade show"></div>').appendTo('body');
        }
      }
      function hidePrModal() {
        var el = document.getElementById('prItemModal');
        if (!el) return;
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          var m = bootstrap.Modal.getInstance(el);
          if (m) m.hide();
        } else if ($.fn.modal) {
          $('#prItemModal').modal('hide');
        } else {
          $(el).removeClass('show').css('display', 'none').attr('aria-hidden', 'true');
          $('body').removeClass('modal-open');
          $('.modal-backdrop').remove();
        }
      }

      function getLocationsId() { return $('#LocationsForm').val() || FrId; }

      $('#FrLocations').on('input', function() {
        var FrLocations = $(this).val();
        $('#autocomplete-franchise').hide().empty();
        if (FrLocations.length < 1) return;
        $.ajax({
          url: 'ajax_files/ajax_dropdown.php',
          method: 'POST',
          data: { action: 'getFrLocationList', FrLocations: FrLocations },
          success: function(data) {
            if (!data || data.length === 0) return;
            $('#autocomplete-franchise').empty().show();
            currentFocusFr = -1;
            data.forEach(function(item) {
              var text = (item.ShopName || '') + '-' + (item.Phone || '');
              $('#autocomplete-franchise').append('<div class="pr-franchise-item" data-id="' + item.id + '" data-text="' + text.replace(/"/g, '&quot;') + '">' + text + '</div>');
            });
            $('#autocomplete-franchise .pr-franchise-item').on('click', function() {
              var id = $(this).data('id');
              var text = $(this).data('text');
              $('#FrLocations').val(text);
              $('#LocationsForm').val(id);
              $('#autocomplete-franchise').hide().empty();
            });
          }
        });
      });
      $('#FrLocations').on('keydown', function(e) {
        var items = $('#autocomplete-franchise .pr-franchise-item');
        if (e.key === 'ArrowDown') { currentFocusFr++; if (currentFocusFr >= items.length) currentFocusFr = 0; items.removeClass('active').eq(currentFocusFr).addClass('active')[0].scrollIntoView({ block: 'nearest' }); e.preventDefault(); }
        if (e.key === 'ArrowUp') { currentFocusFr--; if (currentFocusFr < 0) currentFocusFr = items.length - 1; items.removeClass('active').eq(currentFocusFr).addClass('active')[0].scrollIntoView({ block: 'nearest' }); e.preventDefault(); }
        if (e.key === 'Enter' && currentFocusFr >= 0 && items[currentFocusFr]) { items.eq(currentFocusFr).click(); e.preventDefault(); }
      });
      $(document).on('click', function(e) {
        if (!$(e.target).closest('#FrLocations, #autocomplete-franchise').length) $('#autocomplete-franchise').hide();
      });

      function escapeHtml(s) { return (s || '').toString().replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
      function escapeAttr(s) { return (s || '').toString().replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
      function buildDataRow(data) {
        var d = data || {};
        var idx = (d.index !== undefined) ? d.index : (rowIndex++);
        var dateVal = escapeHtml(d.date || today);
        var matType = escapeHtml(d.material_type || '');
        var matName = escapeHtml(d.material_name || '');
        var qtyVal = escapeHtml(String(d.qty !== undefined ? d.qty : '0'));
        var rateVal = escapeHtml(String(d.rate !== undefined ? d.rate : '0'));
        var uomVal = escapeHtml(d.uom || '');
        var vendorVal = escapeHtml(d.vendor_name || '');
        var contactVal = escapeHtml(d.vendor_contact || '');
        var addrVal = escapeHtml(d.vendor_address || '');
        var prodId = d.prod_id !== undefined ? d.prod_id : 0;
        var vedId = d.ved_id !== undefined ? d.ved_id : 0;
        var dateInput = escapeAttr(d.date || today);
        var matTypeInput = escapeAttr(d.material_type || '');
        var matNameInput = escapeAttr(d.material_name || '');
        var qtyInput = escapeAttr(String(d.qty !== undefined ? d.qty : '0'));
        var rateInput = escapeAttr(String(d.rate !== undefined ? d.rate : '0'));
        var uomInput = escapeAttr(d.uom || '');
        var vendorInput = escapeAttr(d.vendor_name || '');
        var contactInput = escapeAttr(d.vendor_contact || '');
        var addrInput = escapeAttr(d.vendor_address || '');
        return '<tr class="pr-data-row" data-row-index="' + idx + '">' +
          '<td class="disp-date">' + dateVal + '</td>' +
          '<td class="disp-mattype">' + matType + '</td>' +
          '<td class="disp-matname">' + matName + '</td>' +
          '<td class="disp-qty">' + qtyVal + '</td>' +
          '<td class="disp-rate">' + rateVal + '</td>' +
          '<td class="disp-uom">' + uomVal + '</td>' +
          '<td class="disp-vendor">' + vendorVal + '</td>' +
          '<td class="disp-contact">' + contactVal + '</td>' +
          '<td class="disp-addr">' + addrVal + '</td>' +
          '<td><button type="button" class="btn-edit-row btn-edit-item" title="Edit"><i class="fa fa-edit"></i></button> <button type="button" class="btn-delete-row btn-delete-item" title="Delete"><i class="fa fa-trash"></i></button></td>' +
          '<td style="display:none">' +
            '<input type="hidden" name="date[]" value="' + dateInput + '">' +
            '<input type="hidden" name="material_type[]" value="' + matTypeInput + '">' +
            '<input type="hidden" name="material_name[]" value="' + matNameInput + '">' +
            '<input type="hidden" name="ProdId[]" value="' + prodId + '">' +
            '<input type="hidden" name="qty[]" value="' + qtyInput + '">' +
            '<input type="hidden" name="rate[]" value="' + rateInput + '">' +
            '<input type="hidden" name="uom[]" value="' + uomInput + '">' +
            '<input type="hidden" name="VedId[]" value="' + vedId + '">' +
            '<input type="hidden" name="vendor_name[]" value="' + vendorInput + '">' +
            '<input type="hidden" name="vendor_contact[]" value="' + contactInput + '">' +
            '<input type="hidden" name="vendor_address[]" value="' + addrInput + '">' +
          '</td></tr>';
      }

      function getModalData() {
        return {
          date: $('#modalDate').val(),
          material_type: $('#modalMaterialType').val(),
          material_name: $('#modalMaterialName').val().trim(),
          prod_id: $('#modalProdId').val() || 0,
          qty: $('#modalQty').val(),
          rate: $('#modalRate').val(),
          uom: $('#modalUom').val(),
          vendor_name: $('#modalVendorName').val().trim(),
          vendor_contact: $('#modalVendorContact').val(),
          vendor_address: $('#modalVendorAddress').val(),
          ved_id: $('#modalVedId').val() || 0
        };
      }
      function setModalData(d) {
        $('#modalDate').val(d.date || today);
        $('#modalMaterialType').val(d.material_type || '');
        $('#modalMaterialName').val(d.material_name || '');
        $('#modalProdId').val(d.prod_id || 0);
        $('#modalQty').val(d.qty !== undefined ? d.qty : '0');
        $('#modalRate').val(d.rate !== undefined ? d.rate : '0');
        $('#modalUom').val(d.uom || '');
        $('#modalVendorName').val(d.vendor_name || '');
        $('#modalVendorContact').val(d.vendor_contact || '');
        $('#modalVendorAddress').val(d.vendor_address || '');
        $('#modalVedId').val(d.ved_id || 0);
      }
      function clearModal() {
        setModalData({ date: today });
        $('#modalRowIndex').val('');
        $('#modalSaveBtn').show();
        $('#modalUpdateBtn').hide();
        $('#prItemModalLabel').text('Add Item');
      }
      function getRowDataFromTr($tr) {
        var $h = $tr.find('td[style*="display:none"]');
        return {
          date: $h.find('input[name="date[]"]').val(),
          material_type: $h.find('input[name="material_type[]"]').val(),
          material_name: $h.find('input[name="material_name[]"]').val(),
          prod_id: $h.find('input[name="ProdId[]"]').val() || 0,
          qty: $h.find('input[name="qty[]"]').val(),
          rate: $h.find('input[name="rate[]"]').val(),
          uom: $h.find('input[name="uom[]"]').val(),
          vendor_name: $h.find('input[name="vendor_name[]"]').val(),
          vendor_contact: $h.find('input[name="vendor_contact[]"]').val(),
          vendor_address: $h.find('input[name="vendor_address[]"]').val(),
          ved_id: $h.find('input[name="VedId[]"]').val() || 0
        };
      }
      function updateRowFromData($tr, d) {
        $tr.find('.disp-date').text(d.date || '');
        $tr.find('.disp-mattype').text(d.material_type || '');
        $tr.find('.disp-matname').text(d.material_name || '');
        $tr.find('.disp-qty').text(d.qty !== undefined ? d.qty : '0');
        $tr.find('.disp-rate').text(d.rate !== undefined ? d.rate : '0');
        $tr.find('.disp-uom').text(d.uom || '');
        $tr.find('.disp-vendor').text(d.vendor_name || '');
        $tr.find('.disp-contact').text(d.vendor_contact || '');
        $tr.find('.disp-addr').text(d.vendor_address || '');
        var $hid = $tr.find('td[style*="display:none"]');
        $hid.find('input[name="date[]"]').val(d.date || '');
        $hid.find('input[name="material_type[]"]').val(d.material_type || '');
        $hid.find('input[name="material_name[]"]').val(d.material_name || '');
        $hid.find('input[name="ProdId[]"]').val(d.prod_id || 0);
        $hid.find('input[name="qty[]"]').val(d.qty !== undefined ? d.qty : '0');
        $hid.find('input[name="rate[]"]').val(d.rate !== undefined ? d.rate : '0');
        $hid.find('input[name="uom[]"]').val(d.uom || '');
        $hid.find('input[name="VedId[]"]').val(d.ved_id || 0);
        $hid.find('input[name="vendor_name[]"]').val(d.vendor_name || '');
        $hid.find('input[name="vendor_contact[]"]').val(d.vendor_contact || '');
        $hid.find('input[name="vendor_address[]"]').val(d.vendor_address || '');
      }

      function initModalAutocomplete() {
        try {
          if ($('#modalMaterialName').hasClass('ui-autocomplete-input')) $('#modalMaterialName').autocomplete('destroy');
        } catch (e) {}
        try {
          $('#modalMaterialName').autocomplete({
            appendTo: '#prItemModal .modal-body',
            source: function(req, res) {
              var franchiseId = $('#LocationsForm').val() || '';
              if (!franchiseId) {
                if (typeof toastr !== 'undefined') toastr.warning('Please select a franchise first.');
                res([]);
                return;
              }
              $.getJSON('search_material.php', { term: req.term, user_id: franchiseId }, function(data) {
                res(data && data.length ? data : []);
              }).fail(function() { res([]); });
            },
            minLength: 1,
            select: function(ev, ui) {
              $(this).val(ui.item.value);
              $('#modalProdId').val(ui.item.id || 0);
              return false;
            }
          });
        } catch (e) { console.warn('Material autocomplete init:', e); }
        try {
          if ($('#modalVendorName').hasClass('ui-autocomplete-input')) $('#modalVendorName').autocomplete('destroy');
        } catch (e) {}
        try {
          $('#modalVendorName').autocomplete({
            appendTo: '#prItemModal .modal-body',
            source: function(req, res) {
              $.getJSON('search_vendor.php', { term: req.term }, function(data) {
                res(data && data.length ? data : []);
              }).fail(function() { res([]); });
            },
            minLength: 1,
            select: function(ev, ui) {
              $(this).val(ui.item.value);
              $('#modalVedId').val(ui.item.id || 0);
              $('#modalVendorContact').val(ui.item.contact_no || '');
              $('#modalVendorAddress').val(ui.item.address || '');
              return false;
            }
          });
        } catch (e) { console.warn('Vendor autocomplete init:', e); }
      }

      function calculateQty() {
        var total = 0;
        $('#prForm input[name="qty[]"]').each(function() {
          total += parseInt($(this).val(), 10) || 0;
        });
        $('#TotQty').text(total);
      }

      $('#addRowBtn').on('click', function(e) {
        e.preventDefault();
        clearModal();
        showPrModal();
        setTimeout(function() { initModalAutocomplete(); }, 150);
      });

      $('#modalSaveBtn').on('click', function() {
        var d = getModalData();
        if (!d.material_name) {
          toastr.warning('Enter Material Name.');
          return;
        }
        $('#prEmptyRow').hide();
        var html = buildDataRow(d);
        $('#prTableBody').append(html);
        hidePrModal();
        calculateQty();
      });

      $('#modalUpdateBtn').on('click', function() {
        var idx = $('#modalRowIndex').val();
        var $tr = $('#prTableBody tr.pr-data-row[data-row-index="' + idx + '"]');
        if ($tr.length === 0) { hidePrModal(); return; }
        var d = getModalData();
        if (!d.material_name) {
          toastr.warning('Enter Material Name.');
          return;
        }
        updateRowFromData($tr, d);
        hidePrModal();
        clearModal();
        calculateQty();
      });

      $('#prTableBody').on('click', '.btn-delete-item', function() {
        $(this).closest('tr.pr-data-row').remove();
        if ($('#prTableBody tr.pr-data-row').length === 0) $('#prEmptyRow').show();
        calculateQty();
      });
      $('#prTableBody').on('click', '.btn-edit-item', function() {
        var $tr = $(this).closest('tr.pr-data-row');
        var idx = $tr.data('row-index');
        var rowData = getRowDataFromTr($tr);
        setModalData(rowData);
        $('#modalRowIndex').val(idx);
        $('#modalSaveBtn').hide();
        $('#modalUpdateBtn').show();
        $('#prItemModalLabel').text('Edit Item');
        initModalAutocomplete();
        showPrModal();
      });

      $('#prItemModal .close, #prItemModal [data-dismiss="modal"]').on('click', function() { hidePrModal(); });

      $('#QuotationFile').on('change', function() {
        var name = this.files && this.files[0] ? this.files[0].name : '';
        $('#quotationFileName').text(name ? name : '').toggle(!!name);
      });

      $('#submitOrder').on('click', function() {
        if (!($('#LocationsForm').val() && $('#FrLocations').val().trim())) {
          toastr.warning('Please search and select a franchise.');
          return;
        }
        var rowCount = $('#prTableBody tr.pr-data-row').length;
        if (rowCount === 0) {
          toastr.warning('Add at least one item using "Add More".');
          return;
        }
        var hasMaterial = false;
        $('#prForm input[name="material_name[]"]').each(function() { if ($(this).val().trim()) hasMaterial = true; });
        if (!hasMaterial) {
          toastr.warning('Enter at least one Material Name.');
          return;
        }
        var $form = $('#prForm');
        var formData = new FormData($form[0]);
        $.ajax({
          url: 'save_pr_request.php',
          type: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json'
        }).done(function(res) {
          if (res.ok) {
            toastr.success(res.msg || 'Saved successfully.');
            setTimeout(function() {
              swal({ title: "Thank you", text: res.msg || "PR Request saved successfully.", type: "success", confirmButtonText: "OK" }, function() {
                window.location.href = "view-pr-request.php";
              });
            }, 300);
          } else {
            toastr.error(res.msg || 'Save failed.');
          }
        }).fail(function() {
          toastr.error('Request failed.');
        });
      });
    });
    </script>
</body>
</html>
