<?php
?>
<div class="row">
    <div class="col-md-12">
        <div class="servers_wrap" onChange="window.location.href=this.value">
            <?php for ($b = 0; $b < $Db->table_statistics_count; $b++) { ?>
                <a class="servers_button <?php if (($Db->statistics_table[$b]['name']) == ($Db->statistics_table[$server_group]['name'])) {
                                                echo 'server_buttons_active';
                                            } ?>" href="<?= set_url_section(get_url(2), 'server_group', $b) ?>"><?= $Db->statistics_table[$b]['name'] ?></a>
            <?php } ?>
        </div>
        <div class="top_players_title">
            <svg viewBox="0 0 576 512">
                <path d="M572.1 82.38C569.5 71.59 559.8 64 548.7 64h-100.8c.2422-12.45 .1076-23.7-.156-33.02C447.3 13.63 433.2 0 415.8 0H160.2c-17.35 0-31.43 13.63-31.92 30.98C127.1 40.3 127.8 51.55 128.1 64H27.26C16.16 64 6.537 71.59 3.912 82.38C3.1 85.78-15.71 167.2 37.07 245.9c37.44 55.82 100.6 95.03 187.5 117.4c18.7 4.805 31.41 22.06 31.41 41.37C256 428.5 236.5 448 212.6 448H208c-26.51 0-47.99 21.49-47.99 48c0 8.836 7.162 16 15.1 16H399.1c8.836 0 15.1-7.164 15.1-16c0-26.51-21.48-48-47.99-48h-4.644c-23.86 0-43.36-19.5-43.36-43.35c0-19.31 12.71-36.57 31.41-41.37c86.96-22.34 150.1-61.55 187.5-117.4C591.7 167.2 572.9 85.78 572.1 82.38zM77.41 219.8C49.47 178.6 47.01 135.7 48.38 112h80.39C134.1 171.6 149.1 243.1 186.4 301.1C137.4 281.6 100.8 254.4 77.41 219.8zM370 146.3l-36.34 35.3l8.58 49.98c.8945 5.227-4.584 9.207-9.273 6.742l-44.85-23.57L243.3 238.3C238.6 240.8 233.1 236.8 234 231.6l8.578-49.98L206.3 146.3C202.5 142.6 204.6 136.2 209.8 135.4l50.26-7.344l22.43-45.43c2.346-4.75 9.119-4.75 11.46 0l22.43 45.43l50.08 7.316C371.7 136.1 373.8 142.6 370 146.3zM498.6 219.8c-23.44 34.6-59.94 61.75-109 81.22C426.9 243.1 441.9 171.6 447.2 112h80.39C528.1 135.7 526.5 178.7 498.6 219.8z" />
            </svg>
            <?= $Translate->get_translate_module_phrase('module_page_toppoints', '_HallofFameTop'); ?>
        </div>
        <div class="row_top">
            <?php for ($sz_i = 0, $sz = 3; $sz_i < $sz; $sz_i++) : $General->get_js_relevance_avatar(con_steam32to64($res_top_3[$sz_i]['steam'])) ?>
                <div class="top_3_players">
                    <div class="block_top_player">
                        <div class="left_top3_plr_block">
                            <?php if (!empty($General->arr_general['avatars'])) : ?>
                                <div class="place_nick">
                                    <div onclick="window.open('<?= $General->arr_general['site'] . 'profiles/' . $res_top_3[$sz_i]['steam'] . '/' . $server_group ?>');" class="top_nickname_plr <?php if ($sz_i < 3) : echo 'top_nickname_plr' . ($sz_i + 1);
                                                                                                                                                                                                    endif; ?>">
                                        <?= action_text_clear(action_text_trim($res_top_3[$sz_i]['name'], 16)) ?>
                                    </div>
                                </div>
                                <div class="top_ava_plr">
                                    <div class="current_place"><?= $sz_i + 1 ?> <?= $Translate->get_translate_phrase('_Rating') ?></div>
                                    <a href="<?= $General->arr_general['site'] . 'profiles/' . $res_top_3[$sz_i]['steam'] . '/' . $server_group ?>">
                                        <img id="<?php $General->arr_general['avatars'] === 1 && print con_steam32to64($res_top_3[$sz_i]['steam']) ?>" <?= $sz_i < '20' ? 'src' : 'data-src' ?>="<?= $General->getAvatar(con_steam32to64($res_top_3[$sz_i]['steam']), 1) ?>" title="" alt="">
                                    </a>
                                </div>
                            <?php endif ?>
                        </div>
                        <div class="right_top3_plr_block">
                            <div class="container_top_plr">
                                <div class="title_value"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_Experience'); ?></div>
                                <div class="value_lr_count"><?= number_format($res_top_3[$sz_i]['value'], 0, '.', ' ') ?></div>
                            </div>
                            <div class="container_top_plr" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_toppoints', '_CurrentRank'); ?>" data-tippy-placement="top">
                                <div class="value_lr_count">
                                    <img <?= sprintf('%s="../storage/cache/img/ranks/%s/%d', $sz > 18 ? 'src' : 'data-src', $Db->statistics_table[$server_group]['ranks_pack'], empty($res_top_3[$sz_i]['rank']) ? (int) 00 : $res_top_3[$sz_i]['rank']) ?>.png" title="" alt="">
                                </div>
                            </div>
                            <div class="container_top_plr">
                                <div class="title_value"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_Played'); ?></div>
                                <div class="value_lr_count"><?= $Modules->action_time_exchange($res_top_3[$sz_i]['playtime'], 2) ?></div>
                            </div>
                            <div class="container_top_plr">
                                <div class="title_value"><?= $Translate->get_translate_phrase('_Ratio_KD_short') ?></div>
                                <div class="value_lr_count"><?= $res_top_3[$sz_i]['kd'] ?></div>
                            </div>
                            <div class="container_top_plr">
                                <div class="title_value"><?= $Translate->get_translate_phrase('_Kills') ?></div>
                                <div class="value_lr_count"><?= number_format((int) $res_top_3[$sz_i]['kills'], 0, '.', ' ') ?></div>
                            </div>
                            <div class="container_top_plr">
                                <div class="title_value"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_KilHead'); ?></div>
                                <div class="value_lr_count"><?= empty($res_top_3[$sz_i]['headshots']) ? 0 : number_format($res_top_3[$sz_i]['headshots'], 0, '.', ' ') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endfor ?>
        </div>
        <div class="card">
            <div class="top_players_head">
                <span class="col_1">
                    <svg viewBox="0 0 384 512">
                        <path d="M173.8 5.5c11-7.3 25.4-7.3 36.4 0L228 17.2c6 3.9 13 5.8 20.1 5.4l21.3-1.3c13.2-.8 25.6 6.4 31.5 18.2l9.6 19.1c3.2 6.4 8.4 11.5 14.7 14.7L344.5 83c11.8 5.9 19 18.3 18.2 31.5l-1.3 21.3c-.4 7.1 1.5 14.2 5.4 20.1l11.8 17.8c7.3 11 7.3 25.4 0 36.4L366.8 228c-3.9 6-5.8 13-5.4 20.1l1.3 21.3c.8 13.2-6.4 25.6-18.2 31.5l-19.1 9.6c-6.4 3.2-11.5 8.4-14.7 14.7L301 344.5c-5.9 11.8-18.3 19-31.5 18.2l-21.3-1.3c-7.1-.4-14.2 1.5-20.1 5.4l-17.8 11.8c-11 7.3-25.4 7.3-36.4 0L156 366.8c-6-3.9-13-5.8-20.1-5.4l-21.3 1.3c-13.2 .8-25.6-6.4-31.5-18.2l-9.6-19.1c-3.2-6.4-8.4-11.5-14.7-14.7L39.5 301c-11.8-5.9-19-18.3-18.2-31.5l1.3-21.3c.4-7.1-1.5-14.2-5.4-20.1L5.5 210.2c-7.3-11-7.3-25.4 0-36.4L17.2 156c3.9-6 5.8-13 5.4-20.1l-1.3-21.3c-.8-13.2 6.4-25.6 18.2-31.5l19.1-9.6C65 70.2 70.2 65 73.4 58.6L83 39.5c5.9-11.8 18.3-19 31.5-18.2l21.3 1.3c7.1 .4 14.2-1.5 20.1-5.4L173.8 5.5zM272 192c0-44.2-35.8-80-80-80s-80 35.8-80 80s35.8 80 80 80s80-35.8 80-80zM1.3 441.8L44.4 339.3c.2 .1 .3 .2 .4 .4l9.6 19.1c11.7 23.2 36 37.3 62 35.8l21.3-1.3c.2 0 .5 0 .7 .2l17.8 11.8c5.1 3.3 10.5 5.9 16.1 7.7l-37.6 89.3c-2.3 5.5-7.4 9.2-13.3 9.7s-11.6-2.2-14.8-7.2L74.4 455.5l-56.1 8.3c-5.7 .8-11.4-1.5-15-6s-4.3-10.7-2.1-16zm248 60.4L211.7 413c5.6-1.8 11-4.3 16.1-7.7l17.8-11.8c.2-.1 .4-.2 .7-.2l21.3 1.3c26 1.5 50.3-12.6 62-35.8l9.6-19.1c.1-.2 .2-.3 .4-.4l43.2 102.5c2.2 5.3 1.4 11.4-2.1 16s-9.3 6.9-15 6l-56.1-8.3-32.2 49.2c-3.2 5-8.9 7.7-14.8 7.2s-11-4.3-13.3-9.7z" />
                    </svg>
                </span>
                <?php if ($General->arr_general['avatars'] != 0) { ?>
                    <span class="col_2">
                        <svg viewBox="0 0 512 512">
                            <path d="M105.4 67.08C118.2 44.81 141.1 31.08 167.7 31.08H344.3C370 31.08 393.8 44.81 406.6 67.08L494.9 219.1C507.8 242.3 507.8 269.7 494.9 291.1L406.6 444.9C393.8 467.2 370 480.9 344.3 480.9H167.7C141.1 480.9 118.2 467.2 105.4 444.9L17.07 291.1C4.206 269.7 4.206 242.3 17.07 219.1L105.4 67.08zM158.3 279.8L107.1 335.9L153.9 416.9C156.7 421.9 161.1 424.9 167.7 424.9H344.3C350 424.9 355.3 421.9 358.1 416.9L413.4 321.2L340.7 233.8C336.2 228.3 329.4 225.1 322.3 225.1C315.2 225.1 308.4 228.3 303.8 233.8L232.2 320L193.3 279.4C188.7 274.6 182.4 271.9 175.7 272C169.1 272.1 162.8 274.9 158.3 279.8V279.8zM192 199.1C214.1 199.1 232 182.1 232 159.1C232 137.9 214.1 119.1 192 119.1C169.9 119.1 152 137.9 152 159.1C152 182.1 169.9 199.1 192 199.1z" />
                        </svg>
                    </span>
                <?php } ?>
                <span class="col_3"><?= $Translate->get_translate_phrase('_Player') ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'value') ?>';" class="col_4 pointer hvr <?php $_SESSION['filter'] == 'value' && print 'selected'; ?>"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_Experience'); ?></span>
                <?php if ($res_data[$server_group]['statistics'] != 'RankMeKento') : ?>
                    <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'rank') ?>';" class="col_5 pointer hvr <?php $_SESSION['filter'] == 'rank' && print 'selected'; ?>"><?= $Translate->get_translate_phrase('_Rank') ?></span>
                <?php endif ?>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'kills') ?>';" class="col_6 pointer hvr <?php $_SESSION['filter'] == 'kills' && print 'selected'; ?>"><?= $Translate->get_translate_phrase('_Kills') ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'deaths') ?>';" class="col_7 pointer hvr <?php $_SESSION['filter'] == 'deaths' && print 'selected'; ?>"><?= $Translate->get_translate_phrase('_Deaths') ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'kd') ?>';" class="col_8 pointer hvr <?php $_SESSION['filter'] == 'kd' && print 'selected'; ?>"><?= $Translate->get_translate_phrase('_Ratio_KD_short') ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'headshots') ?>';" class="col_9 pointer hvr <?php $_SESSION['filter'] == 'headshots' && print 'selected'; ?>"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_KilHead'); ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'playtime') ?>';" class="col_10 pointer hvr <?php $_SESSION['filter'] == 'playtime' && print 'selected'; ?>"><?= $Translate->get_translate_module_phrase('module_page_toppoints', '_Played'); ?></span>
                <span onclick="location.href = '<?= set_url_section(get_url(2), 'filter', 'lastconnect') ?>';" class="col_11 pointer hvr <?php $_SESSION['filter'] == 'lastconnect' && print 'selected'; ?>"><?= $Translate->get_translate_phrase('_Plays_since') ?></span>
            </div>
            <ul class="top_players_list_body">
                <?php if (!empty($_SESSION['steamid']) && !empty($res_my_stats)) : ?>
                    <li class="pointer player_top_login" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res_my_stats[0]['steam']) : $res_my_stats[0]['steam'] ?>/<?= $server_group ?>';" <?php } ?>>
                        <span class="col_1"><?= number_format($res_my_stats_pos['top'], 0, '.', ' ') ?></span>
                        <?php if (!empty($General->arr_general['avatars'])) : ?>
                            <span class="col_2"><img class="top_players_avatar" id="<?php $General->arr_general['avatars'] === 1 && print con_steam32to64($res_my_stats[0]['steam']) ?>" <?= 0 < '20' ? 'src' : 'data-src' ?>="<?= $General->getAvatar(con_steam32to64($res_my_stats[0]['steam']), 2) ?>" title="" alt=""></span>
                        <?php endif ?>
                        <span class="col_3"><a data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_toppoints', '_YourStats'); ?>"><?= action_text_clear(action_text_trim($res_my_stats[0]['name'], 16)) ?></a></span>
                        <span class="col_4"><?= number_format($res_my_stats[0]['value'], 0, '.', ' ') ?></span>
                        <?php if ($res_data[$server_group]['statistics'] != 'RankMeKento') : ?>
                            <span class="col_5"><img class="top_players_rank" <?= sprintf('%s="../storage/cache/img/ranks/%s/%d', 0 > 18 ? 'src' : 'data-src', $Db->statistics_table[$server_group]['ranks_pack'], empty($res_my_stats[0]['rank']) ? (int) 00 : $res_my_stats[0]['rank']) ?>.png" title="" alt=""></span>
                        <?php endif ?>
                        <span class="col_6"><?= number_format((int) $res_my_stats[0]['kills'], 0, '.', ' ') ?></span>
                        <span class="col_7"><?= number_format((int) $res_my_stats[0]['deaths'], 0, '.', ' ') ?></span>
                        <span class="col_8"><?= $res_my_stats[0]['kd'] ?></span>
                        <span class="col_9"><?= empty($res_my_stats[0]['headshots']) ? 0 : number_format($res_my_stats[0]['headshots'], 0, '.', ' ') ?></span>
                        <span class="col_10"><?= $Modules->action_time_exchange($res_my_stats[0]['playtime'], 2) ?></span>
                        <span class="col_11"><?= date('d.m.Y в H:i', $res_my_stats[0]['lastconnect']) ?></span>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="top_players_list_body top_list_scroll no-scrollbar">
                <?php for ($sz_i = 0, $sz = sizeof($res); $sz_i < $sz; $sz_i++) : $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$sz_i]['steam']) : $res[$sz_i]['steam']) ?>
                    <?php if ($page_num == 1) : ?>
                        <?php
                        $place = ++$page_num_min;
                        ?>
                        <?php if ($place == 1 || $place == 2 || $place == 3) : ?>
                            <?php continue; ?>
                        <?php else : ?>
                            <?php for ($sz_i = 3, $sz = sizeof($res); $sz_i < $sz; $sz_i++) : $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$sz_i]['steam']) : $res[$sz_i]['steam']) ?>
                                <?php $placement = $sz_i ?>
                                <li class="pointer top_player_top" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$sz_i]['steam']) : $res[$sz_i]['steam'] ?>/<?= $server_group ?>';" <?php } ?>>
                                    <span class="col_1"><?= ++$placement ?></span>
                                    <?php if (!empty($General->arr_general['avatars'])) : ?>
                                        <span class="col_2"><img class="top_players_avatar" id="<?php $General->arr_general['avatars'] === 1 && print con_steam32to64($res[$sz_i]['steam']) ?>" <?= $sz_i < '20' ? 'src' : 'data-src' ?>="<?= $General->getAvatar(con_steam32to64($res[$sz_i]['steam']), 2) ?>" title="" alt=""></span>
                                    <?php endif; ?>
                                    <span class="col_3"><a><?= mb_strimwidth($res[$sz_i]['name'], 0, 14, "...")?></a></span>
                                    <span class="col_4"><?= number_format($res[$sz_i]['value'], 0, '.', ' ') ?></span>
                                    <?php if ($res_data[$server_group]['statistics'] != 'RankMeKento') : ?>
                                        <span class="col_5"><img class="top_players_rank" <?= sprintf('%s="../storage/cache/img/ranks/%s/%d', $sz > 18 ? 'src' : 'data-src', $Db->statistics_table[$server_group]['ranks_pack'], empty($res[$sz_i]['rank']) ? (int) 00 : $res[$sz_i]['rank']) ?>.png" title="" alt=""></span>
                                    <?php endif ?>
                                    <span class="col_6"><?= number_format((int) $res[$sz_i]['kills'], 0, '.', ' ') ?></span>
                                    <span class="col_7"><?= number_format((int) $res[$sz_i]['deaths'], 0, '.', ' ') ?></span>
                                    <span class="col_8"><?= $res[$sz_i]['kd'] ?></span>
                                    <span class="col_9"><?= empty($res[$sz_i]['headshots']) ? 0 : number_format($res[$sz_i]['headshots'], 0, '.', ' ') ?></span>
                                    <span class="col_10"><?= $Modules->action_time_exchange($res[$sz_i]['playtime'], 2) ?></span>
                                    <span class="col_11"><?= date('d.m.Y в H:i', $res[$sz_i]['lastconnect']) ?></span>
                                </li>
                            <?php endfor; ?>
                            <?php break; ?>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php for ($sz_i = 0, $sz = sizeof($res); $sz_i < $sz; $sz_i++) : $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$sz_i]['steam']) : $res[$sz_i]['steam']) ?>
                            <li class="pointer top_player_top" <?php if ($Modules->array_modules['module_page_profiles']['setting']['status'] == '1') { ?>onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($res[$sz_i]['steam']) : $res[$sz_i]['steam'] ?>/<?= $server_group ?>';" <?php } ?>>
                                <span class="col_1"><?= ++$page_num_min ?></span>
                                <?php if (!empty($General->arr_general['avatars'])) : ?>
                                    <span class="col_2"><img class="top_players_avatar" id="<?php $General->arr_general['avatars'] === 1 && print con_steam32to64($res[$sz_i]['steam']) ?>" <?= $sz_i < '20' ? 'src' : 'data-src' ?>="<?= $General->getAvatar(con_steam32to64($res[$sz_i]['steam']), 2) ?>" title="" alt=""></span>
                                <?php endif; ?>
                                <span class="col_3"><a><?= mb_strimwidth($res[$sz_i]['name'], 0, 14, "...")?></a></span>
                                <span class="col_4"><?= number_format($res[$sz_i]['value'], 0, '.', ' ') ?></span>
                                <?php if ($res_data[$server_group]['statistics'] != 'RankMeKento') : ?>
                                    <span class="col_5"><img class="top_players_rank" <?= sprintf('%s="../storage/cache/img/ranks/%s/%d', $sz > 18 ? 'src' : 'data-src', $Db->statistics_table[$server_group]['ranks_pack'], empty($res[$sz_i]['rank']) ? (int) 00 : $res[$sz_i]['rank']) ?>.png" title="" alt=""></span>
                                <?php endif ?>
                                <span class="col_6"><?= number_format((int) $res[$sz_i]['kills'], 0, '.', ' ') ?></span>
                                <span class="col_7"><?= number_format((int) $res[$sz_i]['deaths'], 0, '.', ' ') ?></span>
                                <span class="col_8"><?= $res[$sz_i]['kd'] ?></span>
                                <span class="col_9"><?= empty($res[$sz_i]['headshots']) ? 0 : number_format($res[$sz_i]['headshots'], 0, '.', ' ') ?></span>
                                <span class="col_10"><?= $Modules->action_time_exchange($res[$sz_i]['playtime'], 2) ?></span>
                                <span class="col_11"><?= date('d.m.Y в H:i', $res[$sz_i]['lastconnect']) ?></span>
                            </li>
                        <?php endfor; ?>
                    <?php endif; ?>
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