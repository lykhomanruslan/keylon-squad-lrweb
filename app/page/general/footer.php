</div>
<div class="footer_fluid">
    <div class="footer_body">
        <div class="footer_global">
            <div class="left_footer">
                <?php $settings_rich = require TEMPLATES . 'rich/settings/settings_rich.php'; ?>
                <div class="social_buttons">
                    <?php if (!empty($settings_rich['vk'])) : ?>
                        <a href="<?= $settings_rich['vk'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_VK') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 448 512">
                                    <path d="M31.4907 63.4907C0 94.9813 0 145.671 0 247.04V264.96C0 366.329 0 417.019 31.4907 448.509C62.9813 480 113.671 480 215.04 480H232.96C334.329 480 385.019 480 416.509 448.509C448 417.019 448 366.329 448 264.96V247.04C448 145.671 448 94.9813 416.509 63.4907C385.019 32 334.329 32 232.96 32H215.04C113.671 32 62.9813 32 31.4907 63.4907ZM75.6 168.267H126.747C128.427 253.76 166.133 289.973 196 297.44V168.267H244.16V242C273.653 238.827 304.64 205.227 315.093 168.267H363.253C359.313 187.435 351.46 205.583 340.186 221.579C328.913 237.574 314.461 251.071 297.733 261.227C316.41 270.499 332.907 283.63 346.132 299.751C359.357 315.873 369.01 334.618 374.453 354.747H321.44C316.555 337.262 306.614 321.61 292.865 309.754C279.117 297.899 262.173 290.368 244.16 288.107V354.747H238.373C136.267 354.747 78.0267 284.747 75.6 168.267Z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($settings_rich['tg'])) : ?>
                        <a href="<?= $settings_rich['tg'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_TG') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 496 512">
                                    <path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5,3.652-3.793,67.107-61.51,68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845,10.194-26.894,9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7,18.45-13.7,108.446-47.248,144.628-62.3c68.872-28.647,83.183-33.623,92.511-33.789,2.052-.034,6.639.474,9.61,2.885a10.452,10.452,0,0,1,3.53,6.716A43.765,43.765,0,0,1,362.952,176.66Z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($settings_rich['steam'])) : ?>
                        <a href="<?= $settings_rich['steam'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_STM') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 496 512">
                                    <path d="M496 256c0 137-111.2 248-248.4 248-113.8 0-209.6-76.3-239-180.4l95.2 39.3c6.4 32.1 34.9 56.4 68.9 56.4 39.2 0 71.9-32.4 70.2-73.5l84.5-60.2c52.1 1.3 95.8-40.9 95.8-93.5 0-51.6-42-93.5-93.7-93.5s-93.7 42-93.7 93.5v1.2L176.6 279c-15.5-.9-30.7 3.4-43.5 12.1L0 236.1C10.2 108.4 117.1 8 247.6 8 384.8 8 496 119 496 256zM155.7 384.3l-30.5-12.6a52.79 52.79 0 0 0 27.2 25.8c26.9 11.2 57.8-1.6 69-28.4 5.4-13 5.5-27.3.1-40.3-5.4-13-15.5-23.2-28.5-28.6-12.9-5.4-26.7-5.2-38.9-.6l31.5 13c19.8 8.2 29.2 30.9 20.9 50.7-8.3 19.9-31 29.2-50.8 21zm173.8-129.9c-34.4 0-62.4-28-62.4-62.3s28-62.3 62.4-62.3 62.4 28 62.4 62.3-27.9 62.3-62.4 62.3zm.1-15.6c25.9 0 46.9-21 46.9-46.8 0-25.9-21-46.8-46.9-46.8s-46.9 21-46.9 46.8c.1 25.8 21.1 46.8 46.9 46.8z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($settings_rich['ds'])) : ?>
                        <a href="<?= $settings_rich['ds'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_DS') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 640 512">
                                    <path d="M524.531,69.836a1.5,1.5,0,0,0-.764-.7A485.065,485.065,0,0,0,404.081,32.03a1.816,1.816,0,0,0-1.923.91,337.461,337.461,0,0,0-14.9,30.6,447.848,447.848,0,0,0-134.426,0,309.541,309.541,0,0,0-15.135-30.6,1.89,1.89,0,0,0-1.924-.91A483.689,483.689,0,0,0,116.085,69.137a1.712,1.712,0,0,0-.788.676C39.068,183.651,18.186,294.69,28.43,404.354a2.016,2.016,0,0,0,.765,1.375A487.666,487.666,0,0,0,176.02,479.918a1.9,1.9,0,0,0,2.063-.676A348.2,348.2,0,0,0,208.12,430.4a1.86,1.86,0,0,0-1.019-2.588,321.173,321.173,0,0,1-45.868-21.853,1.885,1.885,0,0,1-.185-3.126c3.082-2.309,6.166-4.711,9.109-7.137a1.819,1.819,0,0,1,1.9-.256c96.229,43.917,200.41,43.917,295.5,0a1.812,1.812,0,0,1,1.924.233c2.944,2.426,6.027,4.851,9.132,7.16a1.884,1.884,0,0,1-.162,3.126,301.407,301.407,0,0,1-45.89,21.83,1.875,1.875,0,0,0-1,2.611,391.055,391.055,0,0,0,30.014,48.815,1.864,1.864,0,0,0,2.063.7A486.048,486.048,0,0,0,610.7,405.729a1.882,1.882,0,0,0,.765-1.352C623.729,277.594,590.933,167.465,524.531,69.836ZM222.491,337.58c-28.972,0-52.844-26.587-52.844-59.239S193.056,219.1,222.491,219.1c29.665,0,53.306,26.82,52.843,59.239C275.334,310.993,251.924,337.58,222.491,337.58Zm195.38,0c-28.971,0-52.843-26.587-52.843-59.239S388.437,219.1,417.871,219.1c29.667,0,53.307,26.82,52.844,59.239C470.715,310.993,447.538,337.58,417.871,337.58Z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($settings_rich['yt'])) : ?>
                        <a href="<?= $settings_rich['yt'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_YT') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 576 512">
                                    <path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($settings_rich['tt'])) : ?>
                        <a href="<?= $settings_rich['tt'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_TT') ?>" data-tippy-placement="top">
                            <div class="social_but">
                                <svg viewBox="0 0 448 512">
                                    <path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z" />
                                </svg>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer_links">
                <ul>
                    <li class="">
                        <a href="<?php echo $General->arr_general['site'] ?>oferta"><?= $Translate->get_translate_phrase('_oferta_sidebar') ?></a>
                    </li>
					<li class="">
                        <a href="<?php echo $General->arr_general['site'] ?>privacy"><?= $Translate->get_translate_phrase('_privacy') ?></a>
                    </li>
                    <li class="">
                        <a href="<?php echo $General->arr_general['site'] ?>rules"><?= $Translate->get_translate_phrase('_Rules_Sidebar') ?></a>
                    </li>
                    <li class="">
                        <a href="<?php echo $General->arr_general['site'] ?>price"><?= $Translate->get_translate_phrase('_price_list') ?></a>
                    </li>
                    <?php if (!empty($settings_rich['support_link'])) : ?>
                        <li class="">
                            <a href="<?= $settings_rich['support_link'] ?>"><?= $Translate->get_translate_phrase('_Support') ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="footer_bg"></div>
    </div>
</div>
</div>
<script type="text/javascript" src="/app/templates/rich/assets/js/slick.min.js"></script>
<script>
    let domain = '<?php echo $General->arr_general['site'] ?>';
</script>
<?php if (empty($General->arr_general['enable_js_cache'])) :
    for ($js = 0, $js_s = sizeof($Modules->js_library); $js < $js_s; $js++) : ?>
        <script src="<?php echo $General->arr_general['site'] . $Modules->js_library[$js] ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>"></script>
        <?php endfor;
    if (!empty($Modules->arr_module_init['page'][$Modules->route]['js'])) :
        for ($js = 0, $js_s = sizeof($Modules->arr_module_init['page'][$Modules->route]['js']); $js < $js_s; $js++) : ?>
            <script src="<?php echo $General->arr_general['site'] . 'app/modules/' . $Modules->arr_module_init['page'][$Modules->route]['js'][$js]['name'] . '/assets/js/' . $Modules->arr_module_init['page'][$Modules->route]['js'][$js]['type'] . '.js' ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>"></script>
            <?php if (isset($Modules->template_modules)) :
                if (isset($Modules->template_modules[$Modules->arr_module_init['page'][$Modules->route]['js'][$css]['name']]['js'])) { ?>
                    <script src="<?php echo $General->arr_general['site'] . 'app/templates/' . $General->arr_general['theme'] . '/modules/' . $Modules->arr_module_init['page'][$Modules->route]['js'][$css]['name'] . '/dop.js'; ?><?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>"></script>
    <?php }
            endif;
        endfor;
    endif;
else : ?>
    <script src="<?php echo !file_exists(ASSETS_JS . '/generation/app_generated.min.ver.' . $Modules->actual_library['actual_js_ver'] . '.js') ? $General->arr_general['site'] . 'storage/assets/js/app' :  $General->arr_general['site'] . 'storage/assets/js/generation/app_generated.min.ver.' . $Modules->actual_library['actual_js_ver'] ?>.js<?php $General->arr_general['css_off_cache'] == 1 && print "?" . time() ?>"></script>
<?php endif;

if (!empty($General->notes)) :
    for ($i = 0; $i < sizeof($General->notes); $i++)
        echo "<script>noty('" . $General->notes[$i]['content'] . "','" . $General->notes[$i]['status'] . "');</script>";
endif;

// Дополнительный пулл под модули, которые должны быть объявлены на каждой странице - inbodyend
if (!empty($Modules->arr_module_init['interface_always']['inbodyend'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['interface_always']['inbodyend']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['interface_always']['inbodyend'][$module_id]['name'] . '/forward/interface_always.php';
        file_exists($file) && require $file;
    endfor;
endif;

// Подгрузка данных из модулей которые относятся к интерфейсу - inbodyend
if (!empty($Modules->arr_module_init['page'][$Modules->route]['interface']['inbodyend'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['page'][$Modules->route]['interface']['inbodyend']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['page'][$Modules->route]['interface']['inbodyend'][$module_id] . '/forward/interface.php';
        file_exists($file) && require $file;
    endfor;
endif ?>
</body>
<?php
// Дополнительный пулл под модули, которые должны быть объявлены на каждой странице - afterbody
if (!empty($Modules->arr_module_init['interface_always']['afterbody'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['interface_always']['afterbody']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['interface_always']['afterbody'][$module_id]['name'] . '/forward/interface_always.php';
        file_exists($file) && require $file;
    endfor;
endif;

// Подгрузка данных из модулей которые относятся к интерфейсу - afterbody
if (!empty($Modules->arr_module_init['page'][$Modules->route]['interface']['afterbody'])) :
    for ($module_id = 0, $c_mi = sizeof($Modules->arr_module_init['page'][$Modules->route]['interface']['afterbody']); $module_id < $c_mi; $module_id++) :
        $file = MODULES . $Modules->arr_module_init['page'][$Modules->route]['interface']['afterbody'][$module_id] . '/forward/interface.php';
        file_exists($file) && require $file;
    endfor;
endif ?>

</html>