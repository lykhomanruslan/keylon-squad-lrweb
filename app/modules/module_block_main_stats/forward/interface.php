<?php
?>
<div class="row">
    <div class="col-md-12">
        <div class="sslider">
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['Total_players'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Playersss') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Total_players') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 640 512">
                        <path d="M184 88c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zM64 245.7C54 256.9 48 271.8 48 288s6 31.1 16 42.3V245.7zm144.4-49.3C178.7 222.7 160 261.2 160 304c0 34.3 12 65.8 32 90.5V416c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V389.2C26.2 371.2 0 332.7 0 288c0-61.9 50.1-112 112-112h32c24 0 46.2 7.5 64.4 20.3zM448 416V394.5c20-24.7 32-56.2 32-90.5c0-42.8-18.7-81.3-48.4-107.7C449.8 183.5 472 176 496 176h32c61.9 0 112 50.1 112 112c0 44.7-26.2 83.2-64 101.2V416c0 17.7-14.3 32-32 32H480c-17.7 0-32-14.3-32-32zM568 88c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm8 157.7v84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM320 160c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64zM240 304c0 16.2 6 31 16 42.3V261.7c-10 11.3-16 26.1-16 42.3zm144-42.3v84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM448 304c0 44.7-26.2 83.2-64 101.2V448c0 17.7-14.3 32-32 32H288c-17.7 0-32-14.3-32-32V405.2c-37.8-18-64-56.5-64-101.2c0-61.9 50.1-112 112-112h32c61.9 0 112 50.1 112 112z" />
                    </svg>
                </div>
            </div>
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['Players_24h'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Players_24_hours') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Players_24_hours') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 512 512">
                        <path d="M0 224c0 17.7 14.3 32 32 32s32-14.3 32-32c0-53 43-96 96-96H320v32c0 12.9 7.8 24.6 19.8 29.6s25.7 2.2 34.9-6.9l64-64c12.5-12.5 12.5-32.8 0-45.3l-64-64c-9.2-9.2-22.9-11.9-34.9-6.9S320 19.1 320 32V64H160C71.6 64 0 135.6 0 224zm512 64c0-17.7-14.3-32-32-32s-32 14.3-32 32c0 53-43 96-96 96H192V352c0-12.9-7.8-24.6-19.8-29.6s-25.7-2.2-34.9 6.9l-64 64c-12.5 12.5-12.5 32.8 0 45.3l64 64c9.2 9.2 22.9 11.9 34.9 6.9s19.8-16.6 19.8-29.6V448H352c88.4 0 160-71.6 160-160z" />
                    </svg>
                </div>
            </div>
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['Headshot'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Heads') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_phrase('_Headshot') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 512 512">
                        <path d="M0 256C0 114.6 114.6 0 256 0C397.4 0 512 114.6 512 256C512 397.4 397.4 512 256 512C114.6 512 0 397.4 0 256zM123.3 132.7C117.1 126.4 106.9 126.4 100.7 132.7C94.44 138.9 94.44 149.1 100.7 155.3L137.4 192L100.7 228.7C94.44 234.9 94.44 245.1 100.7 251.3C106.9 257.6 117.1 257.6 123.3 251.3L160 214.6L196.7 251.3C202.9 257.6 213.1 257.6 219.3 251.3C225.6 245.1 225.6 234.9 219.3 228.7L182.6 192L219.3 155.3C225.6 149.1 225.6 138.9 219.3 132.7C213.1 126.4 202.9 126.4 196.7 132.7L160 169.4L123.3 132.7zM315.3 132.7C309.1 126.4 298.9 126.4 292.7 132.7C286.4 138.9 286.4 149.1 292.7 155.3L329.4 192L292.7 228.7C286.4 234.9 286.4 245.1 292.7 251.3C298.9 257.6 309.1 257.6 315.3 251.3L352 214.6L388.7 251.3C394.9 257.6 405.1 257.6 411.3 251.3C417.6 245.1 417.6 234.9 411.3 228.7L374.6 192L411.3 155.3C417.6 149.1 417.6 138.9 411.3 132.7C405.1 126.4 394.9 126.4 388.7 132.7L352 169.4L315.3 132.7zM256 304C211.8 304 176 339.8 176 384C176 392.8 183.2 400 192 400H320C328.8 400 336 392.8 336 384C336 339.8 300.2 304 256 304z"></path>
                    </svg>
                </div>
            </div>
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['count_admins'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Adminss') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Count_admins') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 512 512">
                        <path d="M466.5 83.71l-192-80c-4.875-2.031-13.16-3.703-18.44-3.703c-5.312 0-13.55 1.672-18.46 3.703L45.61 83.71C27.7 91.1 16 108.6 16 127.1C16 385.2 205.2 512 255.9 512C307.1 512 496 383.8 496 127.1C496 108.6 484.3 91.1 466.5 83.71zM352 200c0 5.531-1.901 11.09-5.781 15.62l-96 112C243.5 335.5 234.6 335.1 232 335.1c-6.344 0-12.47-2.531-16.97-7.031l-48-48C162.3 276.3 160 270.1 160 263.1c0-12.79 10.3-24 24-24c6.141 0 12.28 2.344 16.97 7.031l29.69 29.69l79.13-92.34c4.759-5.532 11.48-8.362 18.24-8.362C346.4 176 352 192.6 352 200z"></path>
                    </svg>
                </div>
            </div>
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['count_bans'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Banss') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Count_bans') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 448 512">
                        <path d="M96 32H352V112H96V32zM0 112V96C0 60.65 28.65 32 64 32V112H0zM208 144V240H0V144H208zM0 368V272H64V368H0zM208 400V480H64C28.65 480 0 451.3 0 416V400H208zM448 400V416C448 451.3 419.3 480 384 480H240V400H448zM384 368V272H448V368H384zM96 368V272H352V368H96zM448 144V240H240V144H448zM384 112V32C419.3 32 448 60.65 448 96V112H384z"></path>
                    </svg>
                </div>
            </div>
            <div class="block_slider">
                <div class="s_count">
                    <?= number_format($data['module_block_main_stats']['count_comms'], 0, '.', ' ') ?> <span class="second_translate"><?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Commss') ?></span>
                </div>
                <div class="s_translate">
                    <?= $Translate->get_translate_module_phrase('module_block_main_stats', '_Count_comms') ?>
                </div>
                <div class="block_stats_icon">
                    <svg viewBox="0 0 640 512">
                        <path d="M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L472.1 344.7c15.2-26 23.9-56.3 23.9-88.7V216c0-13.3-10.7-24-24-24s-24 10.7-24 24v40c0 21.2-5.1 41.1-14.2 58.7L416 300.8V96c0-53-43-96-96-96s-96 43-96 96v54.3L38.8 5.1zM344 430.4c20.4-2.8 39.7-9.1 57.3-18.2l-43.1-33.9C346.1 382 333.3 384 320 384c-70.7 0-128-57.3-128-128v-8.7L144.7 210c-.5 1.9-.7 3.9-.7 6v40c0 89.1 66.2 162.7 152 174.4V464H248c-13.3 0-24 10.7-24 24s10.7 24 24 24h72 72c13.3 0 24-10.7 24-24s-10.7-24-24-24H344V430.4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>