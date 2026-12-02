<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?= $Modules->get_page_description() ?>">
    <meta property="og:description" content="<?= $Modules->get_page_description() ?>">
    <meta name="author" content="SLAME">
    <link rel="icon" href="<?= $General->arr_general['site'] ?>/favicon.ico" type="image/x-icon">
    <title><?= $Modules->get_page_title() ?></title>
    <meta property="og:title" content="<?= $Modules->get_page_title() ?>">
    <meta property="og:image" content="<?= $Modules->get_page_image() ?>">
    <link rel="image_src" href="<?= $Modules->get_page_image() ?>">
    <meta name="twitter:image" content="<?= $Modules->get_page_image() ?>">
    <script src="<?= $General->arr_general['site'] ?>/storage/assets/js/vendors/jquery/jquery-3.5.1.min.js"></script>
    <script src="<?= $General->arr_general['site'] ?>/storage/assets/js/vendors/jquery/jquery-ui.min.js"></script>
    <?php if (empty($General->arr_general['enable_css_cache'])) : ?>
        <?php for ($style = 0, $style_s = sizeof($Modules->css_library); $style < $style_s; $style++) : ?>
            <link rel="stylesheet" type="text/css" href="<?= $General->arr_general['site'] . $Modules->css_library[$style] ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>">
            <?php endfor;
        if (!empty($Modules->arr_module_init['page'][$Modules->route]['css'])) :
            for ($css = 0, $css_s = sizeof($Modules->arr_module_init['page'][$Modules->route]['css']); $css < $css_s; $css++) : ?>
                <link rel="stylesheet" type="text/css" href="<?= $General->arr_general['site'] . 'app/modules/' . $Modules->arr_module_init['page'][$Modules->route]['css'][$css]['name'] . '/assets/css/' . $Modules->arr_module_init['page'][$Modules->route]['css'][$css]['type'] . '.css' ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>">
                <?php if (isset($Modules->template_modules)) :
                    if (isset($Modules->template_modules[$Modules->arr_module_init['page'][$Modules->route]['css'][$css]['name']]['css'])) { ?>
                        <link rel="stylesheet" href="<?= $General->arr_general['site'] . 'app/templates/' . $General->arr_general['theme'] . '/modules/' . $Modules->arr_module_init['page'][$Modules->route]['css'][$css]['name'] . '/dop.css'; ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>">
        <?php }
                endif;
            endfor;
        endif;
    else : ?>
        <link rel="stylesheet" type="text/css" href="<?= !file_exists(ASSETS_CSS . '/generation/style_generated.min.ver.' . $Modules->actual_library['actual_css_ver'] . '.css') ? $General->arr_general['site'] . 'app/templates/' . $General->arr_general['theme'] . 'css/style' :  $General->arr_general['site'] . 'storage/assets/css/generation/style_generated.min.ver.' . $Modules->actual_library['actual_css_ver'] ?>.css<?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>">
    <?php endif; ?>
    <!-- <link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.2.0/css/material-design-iconic-font.min.css"> -->

    <style id="include">
        <?= $Graphics->get_css_color_palette($_SESSION['palette']) ?><?= $Graphics->get_css_background_image() ?><?= $Graphics->get_css_graphics_container() ?><?= $Graphics->get_css_sidebar_toggle() ?><?= $Graphics->get_css_sidebar_blur() ?><?= $Graphics->get_css_blocks_blur() ?>
    </style>
    <script>
        var avatar = [];
        var servers = [];
        var profile;
    </script>
</head>
<?php
// Дополнительный пулл под модули, которые должны быть объявлены на каждой странице - afterhead
if (!empty($Modules->arr_module_init['interface_always']['afterhead'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['interface_always']['afterhead']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['interface_always']['afterhead'][$module_id]['name'] . '/forward/interface_always.php';
        file_exists($file) && require $file;
    endfor;
endif;

// Подгрузка данных из модулей которые относятся к интерфейсу - afterhead
if (!empty($Modules->arr_module_init['page'][$Modules->route]['interface']['afterhead'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['page'][$Modules->route]['interface']['afterhead']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['page'][$Modules->route]['interface']['afterhead'][$module_id] . '/forward/interface.php';
        file_exists($file) && require $file;
    endfor;
endif ?>