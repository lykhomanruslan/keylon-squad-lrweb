<?php if (!isset($_SESSION['user_admin']) || IN_LR != true) {
    header('Location: ' . $General->arr_general['site']);
    exit;
} ?>
<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SettingsPromo') ?></h5>
        </div>
        <div class="card-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Promo') ?></th>
                        <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BonusPromo') ?></th>
                        <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LimitUsePromo') ?></th>
                        <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Snap') ?></th>
                        <th class="text-left table_button"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Options') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($LK->LkPromocodes() as $key) : ?>
                        <tr>
                            <td class="text-left"><?php echo $key['code'] ?></td>
                            <td class="text-left"><?php echo $key['percent'] ?></td>
                            <td class="text-left"><?php echo $key['attempts'] ?></td>
                            <td class="text-left"><?php if (!empty($key['auth1'])) : print '+';
                                                    else : print '-';
                                                    endif; ?></td>
                            <td class="text-left table_button"><a href="<?php echo set_url_section(get_url(2), 'promocode_edit', $key['id']) ?>" class="btn_settings">
                                    <svg viewBox="0 0 640 512">
                                        <path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0S96 57.3 96 128s57.3 128 128 128zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H322.8c-3.1-8.8-3.7-18.4-1.4-27.8l15-60.1c2.8-11.3 8.6-21.5 16.8-29.7l40.3-40.3c-32.1-31-75.7-50.1-123.9-50.1H178.3zm435.5-68.3c-15.6-15.6-40.9-15.6-56.6 0l-29.4 29.4 71 71 29.4-29.4c15.6-15.6 15.6-40.9 0-56.6l-14.4-14.4zM375.9 417c-4.1 4.1-7 9.2-8.4 14.9l-15 60.1c-1.4 5.5 .2 11.2 4.2 15.2s9.7 5.6 15.2 4.2l60.1-15c5.6-1.4 10.8-4.3 14.9-8.4L576.1 358.7l-71-71L375.9 417z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <div class="asa" id="containerChart"></div>
    </div>
</div>
<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Options') ?></h5>
        </div>
        <div class="card-container">
            <div class="mb10">
                <a class="btn" href="<?php echo set_url_section(get_url(2), 'promocode_add', 'promocodes') ?>"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddPromocode') ?></a></option>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($_GET['promocode_edit'])) : $promo = $LK->LkPromoCode($_GET['promocode_edit']); ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_EditPromo') ?> - <?php echo $promo[0]['code'] ?></h5>
                <a class="module_setting close">
                    <svg data-del="delete" data-get="promocode_edit" viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z"></path>
                    </svg>
                </a>
            </div>
            <div class="card-container module_block">
                <form id="promocode_edit" data-default="true" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="editid" value="<?php echo $_GET['promocode_edit'] ?>">
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Name') ?>:</div><input name="editpromo" value="<?php echo $promo[0]['code'] ?>">
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LimitUsePromo') ?>:</div><input name="editlimit" value="<?php echo $promo[0]['attempts'] ?>">
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BonusPromo') ?>:</div><input name="editbonuspecent" value="<?php echo $promo[0]['percent'] ?>">
                    </div>
                    <div class="input-form">
                        <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $promo[0]['auth1'] && print 'checked'; ?>>
                        <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SnapSID') ?></label>
                    </div>
                </form>
                <input class="btn" type="submit" form="promocode_edit" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Save') ?>">
                <button class="btn btn_delete" type="submit" form="promocode_delete">
                    <svg viewBox="0 0 448 512">
                        <path d="M284.2 0C296.3 0 307.4 6.848 312.8 17.69L320 32H416C433.7 32 448 46.33 448 64C448 81.67 433.7 96 416 96H32C14.33 96 0 81.67 0 64C0 46.33 14.33 32 32 32H128L135.2 17.69C140.6 6.848 151.7 0 163.8 0H284.2zM31.1 128H416L394.8 466.1C393.2 492.3 372.3 512 346.9 512H101.1C75.75 512 54.77 492.3 53.19 466.1L31.1 128zM143 272.1L190.1 319.1L143 367C133.7 376.4 133.7 391.6 143 400.1C152.4 410.3 167.6 410.3 176.1 400.1L223.1 353.9L271 400.1C280.4 410.3 295.6 410.3 304.1 400.1C314.3 391.6 314.3 376.4 304.1 367L257.9 319.1L304.1 272.1C314.3 263.6 314.3 248.4 304.1 239C295.6 229.7 280.4 229.7 271 239L223.1 286.1L176.1 239C167.6 229.7 152.4 229.7 143 239C133.7 248.4 133.7 263.6 143 272.1V272.1z" />
                    </svg>
                </button>
                <form data-del="delete" data-get="promocode_edit" id="promocode_delete" data-default="true" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="promocode_delete" value="<?php echo $_GET['promocode_edit'] ?>">
                </form>
                <br>
                <div class="user_pays">
                    <?php $usage = $LK->LkUsagePromo($promo[0]['code']);
                    if (!empty($usage)) : ?>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <?php if ($General->arr_general['avatars'] != 0) { ?><th class="text-right tb-avatar"></th><?php } ?>
                                    <th class="text-left"><?php echo $Translate->get_translate_phrase('_Player') ?></th>
                                    <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Date') ?></th>
                                    <th class="text-left"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Gateways') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usage as $key) : ?>
                                    <tr>
                                        <?php if ($General->arr_general['avatars'] != 0) { ?>
                                            <th class="text-right tb-avatar pointer" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?php echo $General->arr_general['site'] ?>profiles/<?php echo $key['pay_auth'] ?>?search=1' " <?php } ?>><img class="rounded-circle" id="<?php echo con_steam32to64($key['pay_auth']) ?>" <?php $i  < '20' ? print 'src' : print 'data-src' ?>="
                                    <?php if ($General->arr_general['avatars'] == 1) {
                                                echo $General->getAvatar(con_steam32to64($key['pay_auth']), 2);
                                            } elseif ($General->arr_general['avatars'] == 2) {
                                                echo 'storage/cache/img/avatars_random/' . rand(1, 30) . '_xs.jpg';
                                            } ?>"></th>
                                        <?php } ?>
                                        <th class="text-left pointer" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?php echo $General->arr_general['site'] ?>profiles/<?php echo $key['pay_auth'] ?>?search=1' " <?php } ?>>
                                            <a <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>href="<?php echo $General->arr_general['site'] ?>profiles/<?php echo $key['pay_auth'] ?>?search=1" <?php } ?>><?php echo action_text_clear(action_text_trim($LK->LkGetUserData($key['pay_auth'])[0]['name'], 13)) ?></a>
                                        </th>
                                        <th class="text-left"><?php echo $key['pay_data'] ?></th>
                                        <th class="text-left"><img src="/app/modules/module_page_lk_impulse/assets/gateways/<?php echo mb_strtolower($key['pay_system']) ?>.svg"></th>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PromoNotUse') ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>
<?php if (!empty($_GET['promocode_add'])) : ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddPromocode') ?></h5>
                <a class="module_setting close">
                    <svg data-del="delete" data-get="promocode_add" viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z"></path>
                    </svg>
                </a>
            </div>
            <div class="card-container module_block">
                <form id="promocode_add" data-default="true" enctype="multipart/form-data" method="post">
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddPromoName') ?></div><input name="addpromo">
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LimitUsePromo') ?>:</div><input name="limit">
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BonusPromo') ?>:</div><input name="bonuspecent">
                    </div>
                    <div class="input-form">
                        <input class="border-checkbox" type="checkbox" name="auth" id="status_add">
                        <label class="border-checkbox-label" for="status_add"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SnapSID') ?></label>
                    </div>
                </form>
                <input class="btn" name="promocode_add" type="submit" form="promocode_add" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddPromocode') ?>">
            </div>
        </div>
    </div>
<?php endif ?>