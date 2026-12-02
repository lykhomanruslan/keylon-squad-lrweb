<?php
?>
<div class="row">
    <div class="col-md-12">
        <div class="block_buttons">
            <?php if (file_exists(MODULES . 'module_page_bans/description.json')) : ?>
                <div class="block_bans_button<?php if (in_array($Modules->route, array("bans"))) echo ' block_active' ?>" onclick="location.href='<?= $General->arr_general['site'] ?>/bans';"><?= $Translate->get_translate_module_phrase('module_page_bans', '_Bans_GameBlock') ?></div>
            <?php endif;
            if (file_exists(MODULES . 'module_page_comms/description.json')) : ?>
                <div class="block_comms_button<?php if (in_array($Modules->route, array("comms"))) echo ' block_active' ?>" onclick="location.href='<?= $General->arr_general['site'] ?>/comms';"><?= $Translate->get_translate_module_phrase('module_page_bans', '_Comms_GameBlock') ?></div>
            <?php endif; ?>
        </div>
        <div class="card">
            <div class="bans_head">
                <span class="bans_1"><?= $Translate->get_translate_module_phrase('module_page_bans', '_Bans_Date') ?></span>
                <span><?= $Translate->get_translate_module_phrase('module_page_bans', '_Banned_User') ?></span>
                <span class="bans_1"><?= $Translate->get_translate_module_phrase('module_page_bans', '_Bans_Admin') ?></span>
                <span><?= $Translate->get_translate_module_phrase('module_page_bans', '_Bans_Reason') ?></span>
                <span><?= $Translate->get_translate_module_phrase('module_page_bans', '_Bans_Term') ?></span>
            </div>
            <ul class="bans_list_body">
                <?php for ($i = 0, $sz = sizeof($res); $i < $sz; $i++) :
                    $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$i]['authid']) : $res[$i]['authid']);
                    $res[$i]['aid'] != '0' && $General->get_js_relevance_avatar($res[$i]['admin_authid']) ?>
                    <li class="pointer" onclick="location.href = '<?php echo $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$i]['authid']) : $res[$i]['authid'] ?>/?search=1' ">
                        <span class="bans_date"><?php echo date('d-m-Y', $res[$i]['created']) ?></span>
                        <span class="bans_banned_user"><?php echo action_text_clear(action_text_trim($res[$i]['name'], 13)) ?></span>
                        <span class="bans_admin">
                            <svg viewBox="0 0 576 512">
                                <path d="M489.7 82.79C511.7 92.12 528.2 113.8 528 139.1C527.5 239.2 486.7 420.7 314.4 503.2C297.7 511.1 278.3 511.1 261.6 503.2C89.25 420.7 48.49 239.2 47.1 139.1C47.87 113.8 64.32 92.12 86.3 82.79L274.7 2.913C278.8 1.008 283.4-.0081 288-.0078C292.7-.0081 297.2 1.008 301.4 2.913L489.7 82.79zM122.1 224H288V66.77L112 141.4C112.3 165.5 115.2 193.1 122.1 224zM453.1 224H288V444.8C388.5 396.2 435.5 304.5 453.1 224V224z" />
                            </svg>
                            <?php echo action_text_clear(action_text_trim($res[$i]['user'], 13)) ?>
                        </span>
                        <span class="bans_reason"><?php echo $res[$i]['reason'] ?></span>
                        <span>
                            <?php
                            if ($res[$i]['length'] == '0' && $res[$i]['RemoveType'] != 'U') {
                                echo $ban_type['0'];
                            } elseif ($res[$i]['RemoveType'] == 'U') {
                                echo $ban_type['1'];
                            } elseif ($res[$i]['length'] < '0' && time() >= $res[$i]['ends']) {
                                echo $ban_type['2'];
                            } elseif (time() >= $res[$i]['ends'] && $res[$i]['length'] != '0') {
                                echo '<div class="color-green"><strike>' . $Modules->action_time_exchange($res[$i]['length']) . '</strike></div>';
                            } else {
                                echo '<div class="color-gray">' . $Modules->action_time_exchange($res[$i]['length']) . '</div>';
                            } ?>
                        </span>
                    </li>
                <?php endfor; ?>
            </ul>
        </div>
        <?php if ($page_max != 1) : ?>
            <div class="pagination">
                <?php if ($page_num != 1) { ?>
                    <a href="<?= set_url_section(get_url(2), 'num', $page_num != 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_TotheBegin') ?>" data-tippy-placement="bottom">
                        <svg viewBox="0 0 448 512">
                            <path d="M77.25 256l169.4-169.4c12.5-12.5 12.5-32.75 0-45.25s-32.75-12.5-45.25 0l-192 192c-12.5 12.5-12.5 32.75 0 45.25l192 192C207.6 476.9 215.8 480 224 480s16.38-3.125 22.62-9.375c12.5-12.5 12.5-32.75 0-45.25L77.25 256zM269.3 256l169.4-169.4c12.5-12.5 12.5-32.75 0-45.25s-32.75-12.5-45.25 0l-192 192c-12.5 12.5-12.5 32.75 0 45.25l192 192C399.6 476.9 407.8 480 416 480s16.38-3.125 22.62-9.375c12.5-12.5 12.5-32.75 0-45.25L269.3 256z" />
                        </svg>
                    </a>
                <?php } ?>
                <?php if ($page_num != 1) { ?>
                    <a href="<?= set_url_section(get_url(2), 'num', $page_num - 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_Back') ?>" data-tippy-placement="bottom">
                        <svg viewBox="0 0 384 512">
                            <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 278.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                        </svg>
                    </a>
                <?php } ?>
                <a href="<?= set_url_section(get_url(2), 'num', $page_num) ?>" class="button_pagination current active"><?= $page_num ?></a>
                <?php for ($v = $page_num; $v < min($page_num + 3, $page_max); $v++) { ?>
                    <a href="<?= set_url_section(get_url(2), 'num', $v + 1) ?>" class="button_pagination current "><?= $v + 1 ?></a>
                <?php } ?>
                <?php if ($page_num != $page_max) { ?>
                    <a href="<?= set_url_section(get_url(2), 'num', $page_num + 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_Forward') ?>" data-tippy-placement="bottom">
                        <svg viewBox="0 0 384 512">
                            <path d="M342.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L274.7 256 105.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                        </svg>
                    </a>
                <?php } ?>
                <?php if ($page_num = $page_max) { ?>
                    <a href="<?= set_url_section(get_url(2), 'num', $page_max) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_IntheEnd') ?>" data-tippy-placement="bottom">
                        <svg viewBox="0 0 448 512">
                            <path d="M246.6 233.4l-192-192c-12.5-12.5-32.75-12.5-45.25 0s-12.5 32.75 0 45.25L178.8 256l-169.4 169.4c-12.5 12.5-12.5 32.75 0 45.25C15.63 476.9 23.81 480 32 480s16.38-3.125 22.62-9.375l192-192C259.1 266.1 259.1 245.9 246.6 233.4zM438.6 233.4l-192-192c-12.5-12.5-32.75-12.5-45.25 0s-12.5 32.75 0 45.25L370.8 256l-169.4 169.4c-12.5 12.5-12.5 32.75 0 45.25C207.6 476.9 215.8 480 224 480s16.38-3.125 22.62-9.375l192-192C451.1 266.1 451.1 245.9 438.6 233.4z" />
                        </svg>
                    </a>
                <?php } ?>
            </div>
        <?php endif; ?>
    </div>
</div>