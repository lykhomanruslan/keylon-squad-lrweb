<?php

use app\modules\module_page_search\ext\Search;

if( isset( $_SESSION["user_admin"] ) && isset( $_GET["migrate"] ) )
{
    $container = file_get_contents("app/templates/overpro/interface/container.php");
    $container = str_replace('<div class="modal-searchcontent">', '<div class="modal_users_container"><div class="modal_users_header" id="search_header"></div><div class="modal_blocks_content"></div></div>
    <div class="modal-searchcontent">', $container);

    file_put_contents("app/templates/overpro/interface/container.php", $container);

    header("Location: ".$General->arr_general["site"]);
}

$search = new Search( $Db, $General );

$search->returnJson();