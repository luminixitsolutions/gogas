<?php
/**
 * Employee app helpers (copied from adm_kernel_go9477/config.php) so pages work
 * when only exeapp_dev_ios + local config.php are deployed (no adm_kernel path).
 */
if (!function_exists('isValidTextInput')) {
    function isValidTextInput($str)
    {
        if (!is_string($str) || trim($str) === '') {
            return true;
        }
        $patterns = array(
            '/<script\b/i', '/<\/script\b/i',
            '/on\w+\s*=/i',
            '/javascript\s*:/i',
            '/<\?php/i', '/<\?=/i', '/<%[\s=]?/i',
            '/<\s*\w+[\s>\/]/i',
            '/<\s*\/\s*\w+/i',
            '/\beval\s*\(/i', '/\bdocument\./i',
            '/\bwindow\./i', '/\balert\s*\(/i',
            '/\bfunction\s*\(/i', '/\bsetTimeout\s*\(/i',
        );
        foreach ($patterns as $p) {
            if (preg_match($p, $str)) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('parseCsvIds')) {
    function parseCsvIds($val)
    {
        $ids = array();
        if (is_array($val)) {
            $parts = $val;
        } else {
            $parts = explode(',', (string) $val);
        }
        foreach ($parts as $p) {
            $n = (int) trim((string) $p);
            if ($n > 0) {
                $ids[] = $n;
            }
        }
        return array_values(array_unique($ids));
    }
}

if (!function_exists('getLoggedUserDivisionAccess')) {
    function getLoggedUserDivisionAccess($userId)
    {
        global $conn;
        $userId = (int) $userId;
        $zoneIds = array();
        $subZoneIds = array();
        if ($userId <= 0) {
            return array($zoneIds, $subZoneIds);
        }

        $u = getRecord("SELECT zone, ZoneId, SubZoneId, cpzones FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $userId) . "'");
        if (!empty($u)) {
            $zoneIds = parseCsvIds(!empty($u['zone']) ? $u['zone'] : $u['ZoneId']);
            $zoneIds = array_merge($zoneIds, parseCsvIds(!empty($u['cpzones']) ? $u['cpzones'] : ''));
            $subZoneIds = parseCsvIds($u['SubZoneId']);
        }

        $u2 = getRecord("SELECT cpsubzones, cpzones FROM tbl_users2 WHERE UserId='" . $conn->real_escape_string((string) $userId) . "'");
        if (!empty($u2)) {
            if (!empty($u2['cpzones'])) {
                $zoneIds = array_merge($zoneIds, parseCsvIds($u2['cpzones']));
            }
            if (!empty($u2['cpsubzones'])) {
                $subZoneIds = array_merge($subZoneIds, parseCsvIds($u2['cpsubzones']));
            }
        }

        $zoneIds = array_values(array_unique(array_filter(array_map('intval', $zoneIds))));
        $subZoneIds = array_values(array_unique(array_filter(array_map('intval', $subZoneIds))));

        if (empty($zoneIds) && !empty($subZoneIds)) {
            $ids = implode(',', $subZoneIds);
            $rows = getList("SELECT DISTINCT CatId FROM tbl_sub_zone WHERE id IN ($ids) AND Status=1");
            if (is_array($rows)) {
                foreach ($rows as $row) {
                    if (!empty($row['CatId'])) {
                        $zoneIds[] = (int) $row['CatId'];
                    }
                }
            }
            $zoneIds = array_values(array_unique(array_filter($zoneIds)));
        }

        return array($zoneIds, $subZoneIds);
    }
}

if (!function_exists('getDivisionScopeWhereSql')) {
    function getDivisionScopeWhereSql($zoneIds, $subZoneIds, $zoneCol = 'ZoneId', $subCol = 'SubZoneId')
    {
        $zoneIds = array_values(array_unique(array_filter(array_map('intval', (array) $zoneIds))));
        $subZoneIds = array_values(array_unique(array_filter(array_map('intval', (array) $subZoneIds))));

        if (empty($zoneIds) && empty($subZoneIds)) {
            return '';
        }
        if (!empty($zoneIds) && empty($subZoneIds)) {
            return ' AND ' . $zoneCol . ' IN (' . implode(',', $zoneIds) . ')';
        }
        if (empty($zoneIds) && !empty($subZoneIds)) {
            return ' AND ' . $subCol . ' IN (' . implode(',', $subZoneIds) . ')';
        }
        return ' AND ' . $zoneCol . ' IN (' . implode(',', $zoneIds) . ') AND ' . $subCol . ' IN (' . implode(',', $subZoneIds) . ')';
    }
}

if (!function_exists('buildZoneDropdownSqlWhere')) {
    function buildZoneDropdownSqlWhere($allowedZoneIds)
    {
        $z = array_values(array_unique(array_filter(array_map('intval', (array) $allowedZoneIds))));
        if (!empty($z)) {
            return ' AND id IN (' . implode(',', $z) . ')';
        }
        return '';
    }
}

if (!function_exists('buildSubZoneDropdownSqlWhere')) {
    function buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds)
    {
        $z = array_values(array_unique(array_filter(array_map('intval', (array) $allowedZoneIds))));
        $s = array_values(array_unique(array_filter(array_map('intval', (array) $allowedSubZoneIds))));
        if (empty($z) && empty($s)) {
            return '';
        }
        if (!empty($s) && !empty($z)) {
            return ' AND (id IN (' . implode(',', $s) . ') OR CatId IN (' . implode(',', $z) . '))';
        }
        if (!empty($s)) {
            return ' AND id IN (' . implode(',', $s) . ')';
        }
        return ' AND CatId IN (' . implode(',', $z) . ')';
    }
}
