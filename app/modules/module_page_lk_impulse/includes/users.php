<?php

if (!isset($_SESSION['user_admin']) || IN_LR != true) {
    header('Location: ' . $General->arr_general['site']);
    exit;
}
?>
<div class="col-md-12">
    <div class="header_page_cstom">
        <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_UsersList') ?>
    </div>
    <div class="lk_bck">
        <div class="col-md-6">
            <div class="user_pays scroll">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <?php if ($General->arr_general['avatars'] != 0) { ?><th class="text-right tb-avatar"></th><?php } ?>
                            <th class="text-left"><?= $Translate->get_translate_phrase('_Player') ?></th>
                            <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Balance') ?></th>
                            <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BalanceAllTime') ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($playersAll as $key) :
                            if ($Db->db_data['lk'][0]['mod'] == 1) {
                                $cash = 'cash';
                                $all_cash = 'all_cash';
                            } else if ($Db->db_data['lk'][0]['mod'] == 2) {
                                $cash = 'money';
                                $all_cash = 'all_money';
                            }
                        ?>
                            <tr>
                                <?php if ($General->arr_general['avatars'] != 0) { ?>
                                    <th class="text-right tb-avatar pointer" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?= $key['auth'] ?>?search=1' " <?php } ?>><img class="rounded-circle" id="<?= con_steam32to64($key['auth']) ?>" <?php $i  < '20' ? print 'src' : print 'data-src' ?>="
                                <?php if ($General->arr_general['avatars'] == 1) {
                                        echo $General->getAvatar(con_steam32to64($key['auth']), 2);
                                    } elseif ($General->arr_general['avatars'] == 2) {
                                        echo 'storage/cache/img/avatars_random/' . rand(1, 30) . '_xs.jpg';
                                    } ?>"></th>
                                <?php } ?>
                                <th class="text-left pointer" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?= $key['auth'] ?>?search=1' " <?php } ?>>
                                    <a <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>href="<?= $General->arr_general['site'] ?>profiles/<?= $key['auth'] ?>?search=1" <?php } ?>><?= action_text_clear(action_text_trim($key['auth'])) ?></a>
                                </th>
                                <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') ?> <?= $key[$cash] ?></th>
                                <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') ?> <?= $key[$all_cash] ?></th>
                                <th class="text-left table_button">
                                    <a title="" class="btn_settings" href="<?= set_url_section(get_url(2), 'user_edit', $key['auth']) ?>">
                                        <svg viewBox="0 0 640 512">
                                            <path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0S96 57.3 96 128s57.3 128 128 128zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H322.8c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1H178.3zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z" />
                                        </svg>
                                    </a>
                                </th>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
        <div class="col-md-6 pdr10">
            <div class="title_lk_block">
                <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Options') ?>
            </div>
            <div>
                <form data-get="user_edit" id="users_clean" data-default="true" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="users_clean">
                </form>
                <button class="btn w100" type="submit" form="users_clean"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ClearZero') ?></button>
            </div>
            <div>
                <form id="search_users" data-default="true" enctype="multipart/form-data" method="post">
                    <div class="input-form"><input name="search_users" placeholder="STEAM_1:1:390... / 7656119803... / [U:1:1234234] / https://steamcommunity.com/profiles/... "></div>
                </form>
                <button class="btn w100" type="submit" form="search_users"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Search') ?></button>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($_GET['user_edit'])) : $user = $LK->LkGetUserData($_GET['user_edit']);
    $pays = $LK->LkGetUserPays($_GET['user_edit']);
    if ($Db->db_data['lk'][0]['mod'] == 1) $cash = 'cash';
    else if ($Db->db_data['lk'][0]['mod'] == 2) $cash = 'money'; ?>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Information') ?> - <?= $user[0]['auth'] ?></h5>
                <a class="module_setting close">
                    <svg data-del="delete" data-get="user_edit" viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z"></path>
                    </svg>
                </a>
            </div>
            <div class="card-container module_block">
                <form id="user_edit" data-default="true" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="user" value="<?= $_GET['user_edit'] ?>">
                    <div class="input-form">
                        <div class="input_text"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Balance') ?></div>
                        <input type="hidden" name="old_balance" value="<?= $user[0][$cash] ?>">
                        <input name="new_balance" value="<?= $user[0][$cash] ?>">
                    </div>
                </form>
                <input class="btn w100" type="submit" form="user_edit" value="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Save') ?>">
                <div class="user_pays">
                    <?php if (!empty($pays)) : ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-left">#</th>
                                    <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Date') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Gateways') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Amount') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Promo') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Status') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pays as $key) : ?>
                                    <tr>
                                        <th class="text-left"><?= $key['pay_order'] ?></th>
                                        <th class="text-left"><?= $key['pay_data'] ?></th>
                                        <th class="text-left"><img src="<?= $General->arr_general['site'] ?>app/modules/module_page_lk_impulse/assets/gateways/<?= mb_strtolower($key['pay_system']) ?>.svg"></th>
                                        <th class="text-left"><?= $key['pay_summ'] ?></th>
                                        <th class="text-left"><?= $key['pay_promo'] ?></th>
                                        <th class="text-left"><?= $LK->status($key['pay_status']) ?></th>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <div class="block_last_donate_nope">
                            <svg viewBox="0 0 512 512">
                                <path d="M0 256C0 397.4 114.6 512 256 512s256-114.6 256-256S397.4 0 256 0S0 114.6 0 256zm240 80c0-8.8 7.2-16 16-16c45 0 85.6 20.5 115.7 53.1c6 6.5 5.6 16.6-.9 22.6s-16.6 5.6-22.6-.9c-25-27.1-57.4-42.9-92.3-42.9c-8.8 0-16-7.2-16-16zm-80 80c-26.5 0-48-21-48-47c0-20 28.6-60.4 41.6-77.7c3.2-4.4 9.6-4.4 12.8 0C179.6 308.6 208 349 208 369c0 26-21.5 47-48 47zM303.6 208c0-17.7 14.3-32 32-32s32 14.3 32 32s-14.3 32-32 32s-32-14.3-32-32zm-128 32c-17.7 0-32-14.3-32-32s14.3-32 32-32s32 14.3 32 32s-14.3 32-32 32z" />
                            </svg>
                            <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_NotPays') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>