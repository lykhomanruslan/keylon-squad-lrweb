<?php 

$online = $Db->query("Core", 0, 0, "SELECT COUNT(*) FROM `lr_web_online`");

$onlineReturn = empty( $online ) ? 0 : $online["COUNT(*)"];

die($onlineReturn);