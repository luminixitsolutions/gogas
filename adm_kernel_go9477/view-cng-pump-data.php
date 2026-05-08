<?php
session_start();
include_once 'config.php';
$PUMP_LIST_DT_WHERE_EXTRA = "tu.PumpType=2 AND tu.Roll=5 AND tu.id!=8757";
$PUMP_LIST_DT_EDIT_PATH = 'add-customer.php';
include __DIR__ . '/datatables_pump_list_shared.inc.php';
