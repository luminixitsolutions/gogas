<?php
session_start();
include_once 'config.php';
$PUMP_LIST_DT_WHERE_EXTRA = "tu.Roll=5 AND tu.id!=8757 AND tu.PumpType=3";
$PUMP_LIST_DT_EDIT_PATH = 'add-customer.php';
include __DIR__ . '/datatables_pump_list_shared.inc.php';
