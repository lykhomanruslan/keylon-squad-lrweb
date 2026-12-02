<?php 

$historycount = $Db->queryall('Core', 0, 0, "SELECT * FROM lr_web_history_auth");

// Количество пользователей на странице.
define('PLAYERS_ON_PAGE', '55');

// Номер страницы.
$page_history = (int) intval(get_section('num', '1'));

// Подсчёт кол-ва страниц
$page_max_history = ceil($Db->queryNum('Core', 0, 0, "SELECT COUNT(*) FROM lr_web_history_auth ORDER BY time DESC")[0] / PLAYERS_ON_PAGE);

$page_history_min = ($page_history - 1) * PLAYERS_ON_PAGE;



if ($page_history == 1 || $page_history == 2) :
	$startPag_history = 1;
	$pagActive_history = $page_history;
elseif ($page_history == $page_max_history) :
	$startPag_history = $page_max_history - 4;
	$pagActive_history = 5;
elseif ($page_history == $page_max_history - 1) :
	$startPag_history = $page_max_history - 4;
	$pagActive_history = 4;
else :
	$startPag_history = $page_history - 2;
	$pagActive_history = 3;
endif;

$historylist = $Db->queryAll('Core', 0, 0, "SELECT * FROM lr_web_history_auth ORDER BY time DESC LIMIT " . $page_history_min . "," . PLAYERS_ON_PAGE . "");

$Modules->set_page_title($General->arr_general['short_name'] . ' :: ' . 'Пользователи сайта — ');

$Modules->set_page_description($General->arr_general['short_name'] . ' :: ' . 'Пользователи сайта — ');

?>