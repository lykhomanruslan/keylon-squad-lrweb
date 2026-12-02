<?php
?>
<script>
    servers.push(<?= json_encode(action_array_keep_keys($General->server_list, ['ip', 'fakeip'])) ?>);
</script>
<?php $servers_cache = $Modules->get_module_cache('module_block_main_servers_monitoring');
switch ($Modules->array_modules['module_block_main_servers_monitoring']['setting']['type']) {
    case 1: ?>
        <div class="row">
            <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
                <div class="col-md-6 mon-1">
                    <div class=card>
                        <div class=custom-server>
                            <div class="data-basic">
                                <div class="data-name" id="server-name-<?= $i_server ?>">-</div>
                                <div class="online">
                                    <div id="online_gr-<?= $i_server ?>" class="online2" style="width:0%"></div>
                                    <div class="value" id="server-players-<?= $i_server ?>"></div>
                                </div>
                                <div class="border_ip"></div>
                                <div class="ip" id="server-ip-<?= $i_server ?>"></div>
                                <a class="btn_connect btn_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);"><i class="icon-connect zmdi zmdi-caret-right-circle zmdi-hc-fw"></i></a>
                            </div>
                            <img ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/<?= empty($servers_cache[$i_server]) ? '730/-' : $servers_cache[$i_server] ?>.jpg">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mon-1">
                    <div class=card>
                        <div class=custom-server>
                            <div class="data-basic">
                                <div class="data-name" id="server-name-<?= $i_server ?>">-</div>
                                <div class="online">
                                    <div id="online_gr-<?= $i_server ?>" class="online2" style="width:0%"></div>
                                    <div class="value" id="server-players-<?= $i_server ?>"></div>
                                </div>
                                <div class="border_ip"></div>
                                <div class="ip" id="server-ip-<?= $i_server ?>"></div>
                                <a class="btn_connect btn_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);"><i class="icon-connect zmdi zmdi-caret-right-circle zmdi-hc-fw"></i></a>
                            </div>
                            <img ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/<?= empty($servers_cache[$i_server]) ? '730/-' : $servers_cache[$i_server] ?>.jpg">
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
        <div class="row">
            <div class="col-md-12 mon-2">
                <div class="card">
                    <div class="card-header">
                        <h5 class="badge"><?= $Translate->get_translate_phrase('_Online_mon') ?></h5>
                    </div>
                    <div class=table-responsive>
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Game') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_phrase('_Name') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Players') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Map') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) { ?>
                                    <tr class="pointer str_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)">
                                        <th class="text-center"><img id="server-tablemod-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/global/null.png"></th>
                                        <th class="text-left" id="server-tablename-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tableplayers-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tablemap-<?= $i_server ?>"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php break;
    case 2: ?>
        <div class="row">
            <div class="col-md-12 mon-2">
                <div class="card">
                    <div class="card-header">
                        <h5><?= $Translate->get_translate_phrase('_Online_mon') ?></h5>
                    </div>
                    <div class=table-responsive>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Game') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_phrase('_Name') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Players') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Map') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) { ?>
                                    <tr class="pointer str_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)">
                                        <th class="text-center"><img id="server-tablemod-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/global/null.png"></th>
                                        <th class="text-left" id="server-tablename-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tableplayers-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tablemap-<?= $i_server ?>"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php break;
    case 3: ?>
        <div class="row">
            <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
                <div class="col-md-6 mon-1">
                    <div class=card>
                        <div class=custom-server>
                            <div class="data-basic">
                                <div class="data-name" id="server-name-<?= $i_server ?>">-</div>
                                <div class="online">
                                    <div id="online_gr-<?= $i_server ?>" class="online2" style="width:0%"></div>
                                    <div class="value" id="server-players-<?= $i_server ?>"></div>
                                </div>
                                <div class="border_ip">
                                    <div class="ip" id="server-ip-<?= $i_server ?>"></div>
                                </div>
                                <a class="btn_connect btn_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);">
                                    <div class="btn_connect_text"><?= $Translate->get_translate_phrase('_Connect_2') ?></div>
                                </a>
                            </div>
                            <img ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/<?= empty($servers_cache[$i_server]) ? '730/-' : $servers_cache[$i_server] ?>.jpg">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mon-1">
                    <div class=card>
                        <div class=custom-server>
                            <div class="data-basic">
                                <div class="data-name" id="server-name-<?= $i_server ?>">-</div>
                                <div class="online">
                                    <div id="online_gr-<?= $i_server ?>" class="online2" style="width:0%"></div>
                                    <div class="value" id="server-players-<?= $i_server ?>"></div>
                                </div>
                                <div class="border_ip">
                                    <div class="ip" id="server-ip-<?= $i_server ?>"></div>
                                </div>
                                <a class="btn_connect btn_connect_<?= $i_server ?>" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);">
                                    <div class="btn_connect_text"><?= $Translate->get_translate_phrase('_Connect_2') ?></div>
                                </a>
                            </div>
                            <img ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/<?= empty($servers_cache[$i_server]) ? '730/-' : $servers_cache[$i_server] ?>.jpg">
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
        <div class="row">
            <div class="col-md-12 mon-2">
                <div class="card">
                    <div class="card-header">
                        <h5 class="badge"><?= $Translate->get_translate_phrase('_Online_mon') ?></h5>
                    </div>
                    <div class=table-responsive>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Game') ?></th>
                                    <th class="text-left"><?= $Translate->get_translate_phrase('_Name') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Players') ?></th>
                                    <th class="text-center"><?= $Translate->get_translate_phrase('_Map') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) { ?>
                                    <tr id="server-connect-table-<?= $i_server ?>" onclick="">
                                        <th class="text-center"><img id="server-tablemod-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/global/null.png"></th>
                                        <th class="text-left" id="server-tablename-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tableplayers-<?= $i_server ?>"></th>
                                        <th class="text-center" id="server-tablemap-<?= $i_server ?>"></th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php break;
    case 4: ?>
        <!-- UPDATED MONITORING TEMPLATE RICH -->
        <?php if ($General->server_list_count == 1) : ?>
            <div class="monitoring_1">
            <?php elseif ($General->server_list_count == 2) : ?>
                <div class="monitoring_2">
                <?php elseif ($General->server_list_count % 3 == 0) : ?>
                    <div class="monitoring_3">
                    <?php elseif ($General->server_list_count % 4 == 0) : ?>
                        <div class="monitoring_4">
                        <?php elseif ($General->server_list_count % 5 == 0) : ?>
                            <div class="monitoring_3">
                            <?php else : ?>
                                <div class="monitoring_3">
                                <?php endif; ?>
                                <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
                                    <?php if ($General->server_list_count == 1) : ?>
                                        <div class="server_block_null"></div>
                                    <?php endif; ?>
                                    <!-- SERVER BODY -->
                                    <div class="server_block">
                                        <div class="server_data">
                                            <div class="server_title_top">
                                                <span class="server_name" id="server-name-<?= $i_server ?>">
                                                    <svg viewBox="0 0 512 512">
                                                        <path d="M142.9 142.9c62.2-62.2 162.7-62.5 225.3-1L327 183c-6.9 6.9-8.9 17.2-5.2 26.2s12.5 14.8 22.2 14.8H463.5c0 0 0 0 0 0H472c13.3 0 24-10.7 24-24V72c0-9.7-5.8-18.5-14.8-22.2s-19.3-1.7-26.2 5.2L413.4 96.6c-87.6-86.5-228.7-86.2-315.8 1C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5c7.7-21.8 20.2-42.3 37.8-59.8zM16 312v7.6 .7V440c0 9.7 5.8 18.5 14.8 22.2s19.3 1.7 26.2-5.2l41.6-41.6c87.6 86.5 228.7 86.2 315.8-1c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.2 62.2-162.7 62.5-225.3 1L185 329c6.9-6.9 8.9-17.2 5.2-26.2s-12.5-14.8-22.2-14.8H48.4h-.7H40c-13.3 0-24 10.7-24 24z" />
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="server_middle_info">
                                                <div class="server_players" id="server-players-<?= $i_server ?>" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_block_main_servers_monitoring', '_CurrentOnline') ?>" data-tippy-placement="top">
                                                    <svg viewBox="0 0 512 512">
                                                        <path d="M142.9 142.9c62.2-62.2 162.7-62.5 225.3-1L327 183c-6.9 6.9-8.9 17.2-5.2 26.2s12.5 14.8 22.2 14.8H463.5c0 0 0 0 0 0H472c13.3 0 24-10.7 24-24V72c0-9.7-5.8-18.5-14.8-22.2s-19.3-1.7-26.2 5.2L413.4 96.6c-87.6-86.5-228.7-86.2-315.8 1C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5c7.7-21.8 20.2-42.3 37.8-59.8zM16 312v7.6 .7V440c0 9.7 5.8 18.5 14.8 22.2s19.3 1.7 26.2-5.2l41.6-41.6c87.6 86.5 228.7 86.2 315.8-1c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.2 62.2-162.7 62.5-225.3 1L185 329c6.9-6.9 8.9-17.2 5.2-26.2s-12.5-14.8-22.2-14.8H48.4h-.7H40c-13.3 0-24 10.7-24 24z" />
                                                    </svg>
                                                </div>
                                                <svg class="online_bar" viewBox="-5 -5 120 35">
                                                    <path d="M 5 10 L 100 10" stroke="var(--bg-color)" stroke-width="12" fill-opacity="0" stroke-linecap="round"></path>
                                                    <path id="server-stroke-<?= $i_server ?>" d="M 5 10 L 100 10" stroke="var(--stroke-color)" stroke-width="12" fill-opacity="0" style="stroke-dasharray: 148, 148; stroke-dashoffset: 148;" stroke-linecap="round"></path>
                                                </svg>
                                                <div class="map_block">
                                                    <svg viewBox="0 0 576 512">
                                                        <path d="M384 476.1L192 421.2V35.9L384 90.8V476.1zm32-1.2V88.4L543.1 37.5c15.8-6.3 32.9 5.3 32.9 22.3V394.6c0 9.8-6 18.6-15.1 22.3L416 474.8zM15.1 95.1L160 37.2V423.6L32.9 474.5C17.1 480.8 0 469.2 0 452.2V117.4c0-9.8 6-18.6 15.1-22.3z" />
                                                    </svg>
                                                    <div class="server_map_name" id="server-map-<?= $i_server ?>">
                                                        <?= $Translate->get_translate_module_phrase('module_block_main_servers_monitoring', '_Loading') ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="server_buttons_bottom">
                                                <button class="server_button_left btn-clipboard copybtn3" id="copy_btn_<?= $i_server ?>" data-clipboard-text="">
                                                    <svg viewBox="0 0 512 512">
                                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z" />
                                                    </svg>
                                                    <?= $Translate->get_translate_phrase('_TakeIp') ?>
                                                </button>
                                                <button class="server_button_right" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);">
                                                    <svg viewBox="0 0 384 512">
                                                        <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                                    </svg>
                                                    <?= $Translate->get_translate_module_phrase('module_block_main_servers_monitoring', '_CurrentPlayers') ?>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="map_image_grad">
                                            <img ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/730/-.jpg" alt="" title="">
                                        </div>
                                    </div>
                                    <?php if ($General->server_list_count == 1) : ?>
                                        <div class="server_block_null"></div>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                </div>
                            <?php break;
                    }
                    // MODAL WINDOW
                    for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
                            <div id="server-players-online-<?= $i_server ?>" class="modal-window-server modal_players_online">
                                <div class="modal-card">
                                    <div class="modal-card__header">
                                        <a title="" id="<?= $i_server ?>" onclick="close_modal(id)" href="javascript:void(0);" class="modal-btn__close">
                                            <svg viewBox="0 0 320 512">
                                                <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z" />
                                            </svg>
                                        </a>
                                        <div class="cover server-modal__bg">
                                            <img ondrag="return false" ondragstart="return false" id="server-map-image-modal-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/730/-.jpg" alt="" title="">
                                            <div class="shadow"></div>
                                        </div>
                                        <div class="server-modal__header">
                                            <img class="map_pins" ondrag="return false" ondragstart="return false" id="server-map-pin-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/pins/maps/_.png" alt="" title="">
                                            <div class="map_name_block">
                                                <div class="server_map_now_play_text">
                                                    <?= $Translate->get_translate_module_phrase('module_block_main_servers_monitoring', '_CurrentMapPlay') ?>
                                                </div>
                                                <div class="server_map_name_second" id="server-maptwo-<?= $i_server ?>">
                                                    <?= $Translate->get_translate_module_phrase('module_block_main_servers_monitoring', '_Loading') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mon_header">
                                        <span class="mon_player_name">
                                            <svg viewBox="0 0 448 512">
                                                <path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0S96 57.3 96 128s57.3 128 128 128zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
                                            </svg>
                                            <?= $Translate->get_translate_phrase('_Player') ?>
                                        </span>
                                        <span><?= $Translate->get_translate_phrase('_Point') ?></span>
                                        <span><?= $Translate->get_translate_phrase('_Play_time') ?></span>
                                    </div>
                                    <ul class="mon_list_body mon_list_scroll no-scrollbar" id="players_online_<?= $i_server ?>"></ul>
                                    <div class="modal-card__footer">
                                        <a class="modal-btn_copy btn-clipboard copybtn3" id="copy_btnsecond_<?= $i_server ?>" data-clipboard-text="">
                                            <svg viewBox="0 0 512 512">
                                                <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z" />
                                            </svg>
                                            <?= $Translate->get_translate_phrase('_TakeIp') ?>
                                        </a>
                                        <a class="modal-btn" id="connect_server_<?= $i_server ?>">
                                            <svg viewBox="0 0 496 512">
                                                <path d="M496 256c0 137-111.2 248-248.4 248-113.8 0-209.6-76.3-239-180.4l95.2 39.3c6.4 32.1 34.9 56.4 68.9 56.4 39.2 0 71.9-32.4 70.2-73.5l84.5-60.2c52.1 1.3 95.8-40.9 95.8-93.5 0-51.6-42-93.5-93.7-93.5s-93.7 42-93.7 93.5v1.2L176.6 279c-15.5-.9-30.7 3.4-43.5 12.1L0 236.1C10.2 108.4 117.1 8 247.6 8 384.8 8 496 119 496 256zM155.7 384.3l-30.5-12.6a52.79 52.79 0 0 0 27.2 25.8c26.9 11.2 57.8-1.6 69-28.4 5.4-13 5.5-27.3.1-40.3-5.4-13-15.5-23.2-28.5-28.6-12.9-5.4-26.7-5.2-38.9-.6l31.5 13c19.8 8.2 29.2 30.9 20.9 50.7-8.3 19.9-31 29.2-50.8 21zm173.8-129.9c-34.4 0-62.4-28-62.4-62.3s28-62.3 62.4-62.3 62.4 28 62.4 62.3-27.9 62.3-62.4 62.3zm.1-15.6c25.9 0 46.9-21 46.9-46.8 0-25.9-21-46.8-46.9-46.8s-46.9 21-46.9 46.8c.1 25.8 21.1 46.8 46.9 46.8z" />
                                            </svg>
                                            <?= $Translate->get_translate_phrase('_Connect') ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endfor ?>