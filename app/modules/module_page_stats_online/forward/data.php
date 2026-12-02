<?php

$steamid = array("STEAM_1:0:549903842");

if(!in_array($_SESSION['steamid32'], $steamid))
{
    get_iframe("666", "Ограничен доступ");
}

use app\modules\module_page_stats_online\ext\Stats;

$Stats = new Stats($Db);
 
// Вывод страниц (Роуте)
$Router->map( 'GET|POST', 'stats/[all|1|2:page]/', 'all' );

$Map = $Router->match();

$page = $Map['params']['page'] ?? 'all';

switch($page):
    case(1):
        $page_id = "91.211.118.141:27015";
        break;
    case(2):
        $page_id = "5.9.57.238:44444";
        break;  
    default:
        $page_id = "all";
        break;
endswitch;

if($page_id != "all") {
    $stats_30 = $Db->queryAll('Core', 0, 0, "SELECT `address`, `steamid`, `first_connect` FROM first_connect_history WHERE `address` = :page_id order by `first_connect` desc LIMIT 15", ["page_id" => $page_id]);
    $Players_365d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = :page_id AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()-365) LIMIT 1", ["page_id" => $page_id])[0];
    $Players_30d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = :page_id AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()-30) LIMIT 1", ["page_id" => $page_id])[0];
    $Players_7d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = :page_id AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()-7) LIMIT 1", ["page_id" => $page_id])[0];
    $Players_1d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = :page_id AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()) LIMIT 1", ["page_id" => $page_id])[0];
} else {
    $stats_30 = $Db->queryAll('Core', 0, 0, "SELECT `address`, `steamid`, `first_connect` FROM first_connect_history order by `first_connect` desc LIMIT 15");
    $Players_365d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()-365) LIMIT 1")[0];
    $Players_30d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()-30) LIMIT 1")[0];
    $Players_7d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()-7) LIMIT 1")[0];
    $Players_1d = $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()) LIMIT 1")[0];
}

# Запрос для вывода графика

$day = "30"; # Кол-во дней показывать

# Запрос на дату
for($i = 0; $i <= $day; $i++) {
    $date[] = '"' . date("d.m.Y", strtotime("-$i day", strtotime(date("d.m.Y")))) . '"';
} $date[0] = '"' . date("d.m.Y") . '"';

if($page_id != "all") {
    # Запрос на кол-во новых игроков по датам на конкретном
    for($i = 0; $i <= $day; $i++) {
        $count[] = '"' . $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = '{$page_id}' AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()-($i+1)) AND `first_connect` <= UNIX_TIMESTAMP(CURDATE()-($i-1)) LIMIT 1")[0] . '"';
    } 
    $count[0] = '"' . $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `address` = '{$page_id}' AND `first_connect` >= UNIX_TIMESTAMP(CURDATE()) LIMIT 1")[0] . '"';  
} else {
    # Запрос на кол-во новых игроков по датам на всех серверах
    for($i = 0; $i <= $day; $i++) {
        $count[] = '"' . $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()-($i+1)) AND `first_connect` < UNIX_TIMESTAMP(CURDATE()-($i-1)) LIMIT 1")[0] . '"';
    } 
    $count[0] = '"' . $Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM first_connect_history WHERE `first_connect` >= UNIX_TIMESTAMP(CURDATE()) LIMIT 1")[0] . '"';
}