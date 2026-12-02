<?php
?>
<script>
    servers.push(<?= json_encode(action_array_keep_keys($General->server_list, ['ip', 'fakeip', 'name_custom'])) ?>);
</script>
<div class="row fix_mobile">
    <div class="col-md-8">
        <div class="rating_flex_block">
            <div class="rating_title">
                <span>
                    <svg viewBox="0 0 576 512">
                        <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z" />
                    </svg>
                    <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Rating_Three') ?></span>
            </div>
            <div class="ratings_block scroll no-scrollbar">
                <?php for ($d = 0; $d < $Db->table_statistics_count; $d++) : ?>
                    <div class="rating_block">
                        <div class="rating_server_name">
                            <div class="rating_server_name_title"><?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Rating_Server') ?></span></div>
                            <div class="rating_server_name_count"><?= $Db->statistics_table[$d]['name'] ?></div>
                        </div>
                        <div class="rating_player_card scroll no-scrollbar">
                            <?php $count = sizeof($data['module_block_main_monitoring_rating'][$d]);
                            $data_paste[$d] = $data['module_block_main_monitoring_rating'][$d];
                            for ($dd = 0; $dd < $count; $dd++) {
                                $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($data_paste[$d][$dd]['steam']) : $data_paste[$d][$dd]['steam']) ?>
                                <div class="rating_player_info <?php if ($dd + 1 == '1') : ?>first_place<?php endif; ?><?php if ($dd + 1 == '2') : ?>second_place<?php endif; ?><?php if ($dd + 1 == '3') : ?>third_place<?php endif; ?>" onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($data_paste[$d][$dd]['steam']) : $data_paste[$d][$dd]['steam'] ?>/<?= $d ?>';">
                                    <?php if ($General->arr_general['avatars'] != 0) { ?>
                                        <div class="rating_player_avatar">
                                            <img class="rating_avatar" alt="" title="" style="width: 32px;height: 32px;" id="<?php if ($General->arr_general['avatars'] == 1) {
                                                                                                echo con_steam32to64($data_paste[$d][$dd]['steam']);
                                                                                            } ?>" data-src="<?= $General->getAvatar(con_steam32to64($data_paste[$d][$dd]['steam']), 2) ?>">
                                        </div>
                                    <?php } ?>
                                    <div class="rating_info_right">
                                        <div class="rating_place" data-tippy-content="<?= $dd + 1 ?> <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Rating_Place') ?>" data-tippy-placement="top">
                                            <span><?= $dd + 1 ?></span>
                                            <svg class="<?php if ($dd + 1 == '1') : ?>one<?php endif; ?><?php if ($dd + 1 == '2') : ?>two<?php endif; ?><?php if ($dd + 1 == '3') : ?>three<?php endif; ?>" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                                <path d="M400 0H176c-26.5 0-48.1 21.8-47.1 48.2c.2 5.3 .4 10.6 .7 15.8H24C10.7 64 0 74.7 0 88c0 92.6 33.5 157 78.5 200.7c44.3 43.1 98.3 64.8 138.1 75.8c23.4 6.5 39.4 26 39.4 45.6c0 20.9-17 37.9-37.9 37.9H192c-17.7 0-32 14.3-32 32s14.3 32 32 32H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H357.9C337 448 320 431 320 410.1c0-19.6 15.9-39.2 39.4-45.6c39.9-11 93.9-32.7 138.2-75.8C542.5 245 576 180.6 576 88c0-13.3-10.7-24-24-24H446.4c.3-5.2 .5-10.4 .7-15.8C448.1 21.8 426.5 0 400 0zM48.9 112h84.4c9.1 90.1 29.2 150.3 51.9 190.6c-24.9-11-50.8-26.5-73.2-48.3c-32-31.1-58-76-63-142.3zM464.1 254.3c-22.4 21.8-48.3 37.3-73.2 48.3c22.7-40.3 42.8-100.5 51.9-190.6h84.4c-5.1 66.3-31.1 111.2-63 142.3z" />
                                            </svg>
                                        </div>
                                        <div class="rating_nick_value">
                                            <span class="rating_nick"><?= htmlentities(action_text_clear(action_text_trim($data_paste[$d][$dd]['name'], 10))) ?></span>
                                            <div class="rating_value"><?= number_format($data_paste[$d][$dd]['value'], 0, '.', ' ') ?> <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_topValue') ?></div>
                                        </div>
                                        <?php if ($Db->statistics_table[$d]['DB_mod'] != 'RankMeKento') : ?>
                                            <div><img class="rating_rank" data-src="<?= $General->arr_general['site'] . 'storage/cache/img/ranks/' . $Db->statistics_table[$d]['ranks_pack'] . '/' . $data_paste[$d][$dd]['rank'] ?>.png" alt="" title=""></div>
                                        <?php endif ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <?php $servers_cache = $Modules->get_module_cache('module_block_main_monitoring_rating'); ?>
    <div class="col-md-4">
        <div class="servers_flex_block">
            <div class="general_online">
                <div class="general_online_signal">
                    <div class="first_circle">
                        <svg viewBox="0 0 512 512">
                            <path d="M256 512c141.4 0 256-114.6 256-256S397.4 0 256 0S0 114.6 0 256S114.6 512 256 512z" />
                        </svg>
                    </div>
                    <div class="second_circle">
                        <svg viewBox="0 0 512 512">
                            <path d="M256 512c141.4 0 256-114.6 256-256S397.4 0 256 0S0 114.6 0 256S114.6 512 256 512z" />
                        </svg>
                    </div>
                </div>
                <span>
                    <svg viewBox="0 0 512 512">
                        <path d="M64 32C28.7 32 0 60.7 0 96v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm280 72a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm48 24a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zM64 288c-35.3 0-64 28.7-64 64v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V352c0-35.3-28.7-64-64-64H64zm280 72a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm56 24a24 24 0 1 1 48 0 24 24 0 1 1 -48 0z" />
                    </svg>
                    <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Rating_Monitoring') ?>
                </span>
                <div class="general_online_count" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Monitoring_Players_Two') ?>" data-tippy-placement="left"><span id="min_players">-</span>/<span id="max_players">-</span></div>
            </div>
            <div class="servers_block scroll no-scrollbar">
                <?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
                    <div class="server_block">
                        <div class="server_map_image">
                            <img class="map" ondrag="return false" ondragstart="return false" id="server-map-image-<?= $i_server ?>" src="<?= $General->arr_general['site'] ?>storage/cache/img/maps/730/-.jpg" alt="" title="">
                        </div>
                        <div class="server_info_block">
                            <svg class="online_bar" width="50px" height="10px" viewBox="0 0 120 37">
                                <path d="M 5 10 L 100 10" stroke="var(--modal-bg)" stroke-width="20" fill-opacity="0" stroke-linecap="round"></path>
                                <path id="server-stroke-<?= $i_server ?>" d="M 5 10 L 100 10" stroke="var(--stroke-color)" stroke-width="20" fill-opacity="0" stroke-linecap="round"></path>
                            </svg>
                            <div class="server_left_block">
                                <div class="server_players_block">
                                    <div id="server-players-<?= $i_server ?>">-/-</div>
                                    <span><?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Monitoring_Players') ?></span>
                                </div>
                                <div class="partition"></div>
                                <div class="server_name_map_content">
                                    <div class="server_name_custom" id="server-name-<?= $i_server ?>">-</div>
                                    <div class="server_map_name" id="server-map-<?= $i_server ?>"><?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Loading') ?></div>
                                </div>
                            </div>
                            <div class="server_right_block">
                                <button class="server_button btn-clipboard copybtn3" id="copy_btn_<?= $i_server ?>" data-clipboard-text="" data-tippy-content="<?= $Translate->get_translate_phrase('_TakeIp') ?>" data-tippy-placement="left" title="">
                                    <svg viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z" />
                                    </svg>
                                </button>
                                <button class="server_button play" id="<?= $i_server ?>" onclick="get_players_data(id)" href="javascript:void(0);" title="">
                                    <svg viewBox="0 0 384 512">
                                        <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>
<?php for ($i_server = 0; $i_server < $General->server_list_count; $i_server++) : ?>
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
                            <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_CurrentMapPlay') ?>
                        </div>
                        <div class="server_map_name_second" id="server-maptwo-<?= $i_server ?>">
                            <?= $Translate->get_translate_module_phrase('module_block_main_monitoring_rating', '_Loading') ?>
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