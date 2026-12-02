<?php
?>
<div class="row">
    <?php for ($d = 0; $d < $Db->table_statistics_count; $d++) : ?>
        <div class="col-md-12">
            <div class="card p10">
                <span class="top_title"><?= $Translate->get_translate_module_phrase('module_block_main_top', '_topTen') ?> - <?= $Db->statistics_table[$d]['name'] ?></span>
                <div class="top_wraparea">
                    <?php $count = sizeof($data['module_block_main_top'][$d]);
                    $data_paste[$d] = $data['module_block_main_top'][$d];
                    for ($dd = 0; $dd < $count; $dd++) {
                        $General->get_js_relevance_avatar($General->arr_general['only_steam_64'] === 1 ? con_steam32to64($data_paste[$d][$dd]['steam']) : $data_paste[$d][$dd]['steam']) ?>
                        <div class="top_block <?php if ($dd + 1 == '1') : ?>top_player_top1<?php endif; ?><?php if ($dd + 1 == '2') : ?>top_player_top2<?php endif; ?><?php if ($dd + 1 == '3') : ?>top_player_top3<?php endif; ?>" onclick="location.href = '<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($data_paste[$d][$dd]['steam']) : $data_paste[$d][$dd]['steam'] ?>/<?= $d ?>';">
                            <div class="top_place_number <?php if ($dd + 1 == '1') : ?>place_img_top1<?php endif; ?><?php if ($dd + 1 == '2') : ?>place_img_top2<?php endif; ?><?php if ($dd + 1 == '3') : ?>place_img_top3<?php endif; ?>"><?= $dd + 1 ?></div>
                            <div class="top_block_info">
                                <div class="top_block_info_addon">
                                    <?php if ($General->arr_general['avatars'] != 0) { ?>
                                        <div>
                                            <img alt="" title="" class="top_players_avatar <?php if ($dd + 1 == '1') : ?>border_top1<?php endif; ?><?php if ($dd + 1 == '2') : ?>border_top2<?php endif; ?><?php if ($dd + 1 == '3') : ?>border_top3<?php endif; ?>" id="<?php if ($General->arr_general['avatars'] == 1) {
                                                                                                                                                                                                                                                                echo con_steam32to64($data_paste[$d][$dd]['steam']);
                                                                                                                                                                                                                                                            } ?>" data-src="<?= $General->getAvatar(con_steam32to64($data_paste[$d][$dd]['steam']), 2) ?>">
                                        </div>
                                    <?php } ?>
                                    <div class=" top_nick_nowrap"><a class="nick <?php if ($dd + 1 == '1') : ?>nick_top1<?php endif; ?><?php if ($dd + 1 == '2') : ?>nick_top2<?php endif; ?><?php if ($dd + 1 == '3') : ?>nick_top3<?php endif; ?>" href="<?= $General->arr_general['site'] ?>profiles/<?php print $General->arr_general['only_steam_64'] === 1 ? con_steam32to64($data_paste[$d][$dd]['steam']) : $data_paste[$d][$dd]['steam'] ?>/<?= $d ?>"><?= action_text_clear(action_text_trim($data_paste[$d][$dd]['name'], 10)) ?></a></div>
                                </div>
                                <div class="top_block_info_addon">
                                    <div class="top_player_value"><?= number_format($data_paste[$d][$dd]['value'], 0, '.', ' ') ?> <?= $Translate->get_translate_module_phrase('module_block_main_top', '_topValue') ?></div>
                                    <?php if ($Db->statistics_table[$d]['DB_mod'] != 'RankMeKento') : ?>
                                        <div><img class="top_players_rank" data-src="<?= $General->arr_general['site'] . 'storage/cache/img/ranks/' . $Db->statistics_table[$d]['ranks_pack'] . '/' . $data_paste[$d][$dd]['rank'] ?>.png" alt="" title=""></div>
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php endfor; ?>
</div>