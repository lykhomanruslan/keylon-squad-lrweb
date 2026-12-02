<!--WEB TEMPLATE LR WEB DESIGNED AND DEVELOPED WITH LOVE BY SLAME .Thanks to Revolution, Flames, Vimer and Severskteam for help with backend and js-->
<?php $settings_rich = require TEMPLATES . 'rich/settings/settings_rich.php'; ?>
<div class="nav_bg"></div>
<div class="navbar row">
    <div class="navbar_menu_left">
        <a href="<?= $General->arr_general['site'] ?>">
            <div class="nav_sitename">
                <?= $settings_rich['site_name'] ?>
            </div>
        </a>
        <div class="navbar_menu_left_online_block" data-tippy-content="<?= $Translate->get_translate_phrase('_Navbar_Online') ?>" data-tippy-placement="bottom">
            <div>
                <svg viewBox="0 0 576 512">
                    <path d="M183.7 149.1C173.8 141.2 158.6 142.2 149.8 152.2c-50.33 57.25-50.33 150.4 0 207.7c4.738 5.406 11.39 8.156 18.06 8.156c5.615 0 11.28-1.969 15.84-5.969c9.963-8.75 10.95-23.91 2.19-33.87c-34.97-39.78-34.97-104.5 0-144.3C194.7 173.9 193.7 158.7 183.7 149.1zM512.8 75.96c-11.09-13.78-31.23-15.97-44.98-4.938c-13.8 11.06-16 31.22-4.953 45C495 156.1 512 204.5 512 256c0 51.5-16.98 99.91-49.13 139.1c-11.05 13.78-8.844 33.94 4.953 45C473.7 445.7 480.8 448 487.8 448c9.375 0 18.66-4.094 24.98-11.97C553.6 385.2 576 321.3 576 256C576 190.7 553.6 126.8 512.8 75.96zM64 256c0-51.5 16.98-99.91 49.13-139.1c11.05-13.78 8.844-33.94-4.953-45c-13.75-10.97-33.89-8.812-44.98 4.938C22.44 126.8 0 190.7 0 256c0 65.28 22.44 129.2 63.19 180C69.52 443.9 78.8 448 88.17 448c7.031 0 14.09-2.312 20-7.031c13.8-11.06 16-31.22 4.953-45C80.98 355.9 64 307.5 64 256zM426.2 152.2c-8.727-9.965-23.9-10.93-33.91-2.187c-9.963 8.75-10.95 23.91-2.19 33.87c34.97 39.78 34.97 104.5 0 144.3c-8.758 9.969-7.773 25.12 2.19 33.87c4.566 4 10.21 5.969 15.84 5.969c6.678 0 13.32-2.75 18.06-8.156C476.5 302.6 476.5 209.4 426.2 152.2zM288 200C257.1 200 232 225.1 232 256S257.1 312 288 312S344 286.9 344 256S318.9 200 288 200z" />
                </svg>
                <div class="navbar_menu_left_online_users" id="online_update">
                    -
                </div>
            </div>
        </div>
        <div class="slide_content">
            <div class="search_players" id="open_search">
                <div class="modal-searchcontent">
                    <form enctype="multipart/form-data" method="post" class="input-form">
                        <input type="text" placeholder="<?= $Translate->get_translate_phrase('_PlaceholderSearch') ?>" name="_steam_id" style="height:39px">
                        <input type="hidden" name="btn_search">
                    </form>
                </div>
                <div class="modal_users_container hide_block_players">
                    <div class="modal_blocks_content no-scrollbar">
                        <div class="modal_users_header" id="search_header">
                        </div>
                    </div>
                </div>
            </div>
            <div class="navigation_nemu">
                <!-- PC MENU BY SLAME LOUNGE (Discord SLAME#7777) -->
                <div class="drpdwn_menu">
                    <div class="dropdown">
                        <a href="/" class="dropbtn<?php if ($Modules->route == 'home') echo ' active_btn' ?>"><?= $Translate->get_translate_phrase('_Home') ?></a>
                    </div>
                    <div class="dropdown">
                        <button data-opendrop class="dropbtn<?php if (in_array($Modules->route, array("lk", "shop", "store", "cases", "lk_top", "oferta", "vouchers"))) echo ' active_btn' ?>"><?= $Translate->get_translate_phrase('_Donate_sidebar') ?>
                            <svg viewBox="0 0 448 512">
                                <path d="M201.4 374.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 306.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                            </svg></button>
                        <div class="dropdown-content">
                            <?php if (file_exists(MODULES . 'module_page_shop/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>shop">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M309 106c11.4-7 19-19.7 19-34c0-22.1-17.9-40-40-40s-40 17.9-40 40c0 14.4 7.6 27 19 34L209.7 220.6c-9.1 18.2-32.7 23.4-48.6 10.7L72 160c5-6.7 8-15 8-24c0-22.1-17.9-40-40-40S0 113.9 0 136s17.9 40 40 40c.2 0 .5 0 .7 0L86.4 427.4c5.5 30.4 32 52.6 63 52.6H426.6c30.9 0 57.4-22.1 63-52.6L535.3 176c.2 0 .5 0 .7 0c22.1 0 40-17.9 40-40s-17.9-40-40-40s-40 17.9-40 40c0 9 3 17.3 8 24l-89.1 71.3c-15.9 12.7-39.5 7.5-48.6-10.7L309 106z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_shop_sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_store/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>store">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M309 106c11.4-7 19-19.7 19-34c0-22.1-17.9-40-40-40s-40 17.9-40 40c0 14.4 7.6 27 19 34L209.7 220.6c-9.1 18.2-32.7 23.4-48.6 10.7L72 160c5-6.7 8-15 8-24c0-22.1-17.9-40-40-40S0 113.9 0 136s17.9 40 40 40c.2 0 .5 0 .7 0L86.4 427.4c5.5 30.4 32 52.6 63 52.6H426.6c30.9 0 57.4-22.1 63-52.6L535.3 176c.2 0 .5 0 .7 0c22.1 0 40-17.9 40-40s-17.9-40-40-40s-40 17.9-40 40c0 9 3 17.3 8 24l-89.1 71.3c-15.9 12.7-39.5 7.5-48.6-10.7L309 106z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_shop_sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_open_case/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>cases">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 640 512">
                                            <path d="M58.9 42.1c3-6.1 9.6-9.6 16.3-8.7L320 64 564.8 33.4c6.7-.8 13.3 2.7 16.3 8.7l41.7 83.4c9 17.9-.6 39.6-19.8 45.1L439.6 217.3c-13.9 4-28.8-1.9-36.2-14.3L320 64 236.6 203c-7.4 12.4-22.3 18.3-36.2 14.3L37.1 170.6c-19.3-5.5-28.8-27.2-19.8-45.1L58.9 42.1zM321.1 128l54.9 91.4c14.9 24.8 44.6 36.6 72.5 28.6L576 211.6v167c0 22-15 41.2-36.4 46.6l-204.1 51c-10.2 2.6-20.9 2.6-31 0l-204.1-51C79 419.7 64 400.5 64 378.5v-167L191.6 248c27.8 8 57.6-3.8 72.5-28.6L318.9 128h2.2z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Sidebar_cases') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_case/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>cases">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 640 512">
                                            <path d="M58.9 42.1c3-6.1 9.6-9.6 16.3-8.7L320 64 564.8 33.4c6.7-.8 13.3 2.7 16.3 8.7l41.7 83.4c9 17.9-.6 39.6-19.8 45.1L439.6 217.3c-13.9 4-28.8-1.9-36.2-14.3L320 64 236.6 203c-7.4 12.4-22.3 18.3-36.2 14.3L37.1 170.6c-19.3-5.5-28.8-27.2-19.8-45.1L58.9 42.1zM321.1 128l54.9 91.4c14.9 24.8 44.6 36.6 72.5 28.6L576 211.6v167c0 22-15 41.2-36.4 46.6l-204.1 51c-10.2 2.6-20.9 2.6-31 0l-204.1-51C79 419.7 64 400.5 64 378.5v-167L191.6 248c27.8 8 57.6-3.8 72.5-28.6L318.9 128h2.2z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Sidebar_cases') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_vouchers/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>vouchers">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 384 512">
                                            <path d="M14 2.2C22.5-1.7 32.5-.3 39.6 5.8L80 40.4 120.4 5.8c9-7.7 22.3-7.7 31.2 0L192 40.4 232.4 5.8c9-7.7 22.2-7.7 31.2 0L304 40.4 344.4 5.8c7.1-6.1 17.1-7.5 25.6-3.6s14 12.4 14 21.8V488c0 9.4-5.5 17.9-14 21.8s-18.5 2.5-25.6-3.6L304 471.6l-40.4 34.6c-9 7.7-22.2 7.7-31.2 0L192 471.6l-40.4 34.6c-9 7.7-22.3 7.7-31.2 0L80 471.6 39.6 506.2c-7.1 6.1-17.1 7.5-25.6 3.6S0 497.4 0 488V24C0 14.6 5.5 6.1 14 2.2zM96 144c-8.8 0-16 7.2-16 16s7.2 16 16 16H288c8.8 0 16-7.2 16-16s-7.2-16-16-16H96zM80 352c0 8.8 7.2 16 16 16H288c8.8 0 16-7.2 16-16s-7.2-16-16-16H96c-8.8 0-16 7.2-16 16zM96 240c-8.8 0-16 7.2-16 16s7.2 16 16 16H288c8.8 0 16-7.2 16-16s-7.2-16-16-16H96z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Vouchers_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_lk_top/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>lk_top">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M228.3 469.1L47.6 300.4c-4.2-3.9-8.2-8.1-11.9-12.4h87c22.6 0 43-13.6 51.7-34.5l10.5-25.2 49.3 109.5c3.8 8.5 12.1 14 21.4 14.1s17.8-5 22-13.3L320 253.7l1.7 3.4c9.5 19 28.9 31 50.1 31H476.3c-3.7 4.3-7.7 8.5-11.9 12.4L283.7 469.1c-7.5 7-17.4 10.9-27.7 10.9s-20.2-3.9-27.7-10.9zM503.7 240h-132c-3 0-5.8-1.7-7.2-4.4l-23.2-46.3c-4.1-8.1-12.4-13.3-21.5-13.3s-17.4 5.1-21.5 13.3l-41.4 82.8L205.9 158.2c-3.9-8.7-12.7-14.3-22.2-14.1s-18.1 5.9-21.8 14.8l-31.8 76.3c-1.2 3-4.2 4.9-7.4 4.9H16c-2.6 0-5 .4-7.3 1.1C3 225.2 0 208.2 0 190.9v-5.8c0-69.9 50.5-129.5 119.4-141C165 36.5 211.4 51.4 244 84l12 12 12-12c32.6-32.6 79-47.5 124.6-39.9C461.5 55.6 512 115.2 512 185.1v5.8c0 16.9-2.8 33.5-8.3 49.1z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Top_lk_sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_block_price/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>price">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M215.4 96H144 107.8 96v8.8V144v40.4 89L.2 202.5c1.6-18.1 10.9-34.9 25.7-45.8L48 140.3V96c0-26.5 21.5-48 48-48h76.6l49.9-36.9C232.2 3.9 243.9 0 256 0s23.8 3.9 33.5 11L339.4 48H416c26.5 0 48 21.5 48 48v44.3l22.1 16.4c14.8 10.9 24.1 27.7 25.7 45.8L416 273.4v-89V144 104.8 96H404.2 368 296.6 215.4zM0 448V242.1L217.6 403.3c11.1 8.2 24.6 12.7 38.4 12.7s27.3-4.4 38.4-12.7L512 242.1V448v0c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64v0zM176 160H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H176c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H176c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_price_list') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_lk_impulse/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>lk">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M320 96H192L144.6 24.9C137.5 14.2 145.1 0 157.9 0H354.1c12.8 0 20.4 14.2 13.3 24.9L320 96zM192 128H320c3.8 2.5 8.1 5.3 13 8.4C389.7 172.7 512 250.9 512 416c0 53-43 96-96 96H96c-53 0-96-43-96-96C0 250.9 122.3 172.7 179 136.4l0 0 0 0c4.8-3.1 9.2-5.9 13-8.4zm84.1 96c0-11.1-9-20.1-20.1-20.1s-20.1 9-20.1 20.1v6c-5.6 1.2-10.9 2.9-15.9 5.1c-15 6.8-27.9 19.4-31.1 37.7c-1.8 10.2-.8 20 3.4 29c4.2 8.8 10.7 15 17.3 19.5c11.6 7.9 26.9 12.5 38.6 16l2.2 .7c13.9 4.2 23.4 7.4 29.3 11.7c2.5 1.8 3.4 3.2 3.8 4.1c.3 .8 .9 2.6 .2 6.7c-.6 3.5-2.5 6.4-8 8.8c-6.1 2.6-16 3.9-28.8 1.9c-6-1-16.7-4.6-26.2-7.9l0 0 0 0 0 0 0 0c-2.2-.8-4.3-1.5-6.3-2.1c-10.5-3.5-21.8 2.2-25.3 12.7s2.2 21.8 12.7 25.3c1.2 .4 2.7 .9 4.4 1.5c7.9 2.7 20.3 6.9 29.8 9.1V416c0 11.1 9 20.1 20.1 20.1s20.1-9 20.1-20.1v-5.5c5.4-1 10.5-2.5 15.4-4.6c15.7-6.7 28.4-19.7 31.6-38.7c1.8-10.4 1-20.3-3-29.4c-3.9-9-10.2-15.6-16.9-20.5c-12.2-8.8-28.3-13.7-40.4-17.4l-.8-.2c-14.2-4.3-23.8-7.3-29.9-11.4c-2.6-1.8-3.4-3-3.6-3.5c-.2-.3-.7-1.6-.1-5c.3-1.9 1.9-5.2 8.2-8.1c6.4-2.9 16.4-4.5 28.6-2.6c4.3 .7 17.9 3.3 21.7 4.3c10.7 2.8 21.6-3.5 24.5-14.2s-3.5-21.6-14.2-24.5c-4.4-1.2-14.4-3.2-21-4.4V224z"></path>
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Purse_balance') ?>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button data-opendrop class="dropbtn<?php if (in_array($Modules->route, array("bp", "toppoints", "adminlist", "vips", "bans", "comms", "clans"))) echo ' active_btn' ?>"><?= $Translate->get_translate_phrase('_Sidebar_statistics') ?>
                            <svg viewBox="0 0 448 512">
                                <path d="M201.4 374.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 306.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                            </svg></button>
                        <div class="dropdown-content">
                            <?php if (file_exists(MODULES . 'module_page_battlepass/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>bp">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M64 64C28.7 64 0 92.7 0 128v80c26.5 0 48 21.5 48 48s-21.5 48-48 48v80c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V304c-26.5 0-48-21.5-48-48s21.5-48 48-48V128c0-35.3-28.7-64-64-64H64zm64 96l0 192H448V160H128zm-32 0c0-17.7 14.3-32 32-32H448c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32V160z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Battle_Pass_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_toppoints/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>toppoints">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M400 0H176c-26.5 0-48.1 21.8-47.1 48.2c.2 5.3 .4 10.6 .7 15.8H24C10.7 64 0 74.7 0 88c0 92.6 33.5 157 78.5 200.7c44.3 43.1 98.3 64.8 138.1 75.8c23.4 6.5 39.4 26 39.4 45.6c0 20.9-17 37.9-37.9 37.9H192c-17.7 0-32 14.3-32 32s14.3 32 32 32H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H357.9C337 448 320 431 320 410.1c0-19.6 15.9-39.2 39.4-45.6c39.9-11 93.9-32.7 138.2-75.8C542.5 245 576 180.6 576 88c0-13.3-10.7-24-24-24H446.4c.3-5.2 .5-10.4 .7-15.8C448.1 21.8 426.5 0 400 0zM48.9 112h84.4c9.1 90.1 29.2 150.3 51.9 190.6c-24.9-11-50.8-26.5-73.2-48.3c-32-31.1-58-76-63-142.3zM464.1 254.3c-22.4 21.8-48.3 37.3-73.2 48.3c22.7-40.3 42.8-100.5 51.9-190.6h84.4c-5.1 66.3-31.1 111.2-63 142.3z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Stats_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_adminlist/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>adminlist">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M256 0c4.6 0 9.2 1 13.4 2.9L457.7 82.8c22 9.3 38.4 31 38.3 57.2c-.5 99.2-41.3 280.7-213.7 363.2c-16.7 8-36.1 8-52.8 0C57.3 420.7 16.5 239.2 16 140c-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.8 1 251.4 0 256 0zm0 66.8V444.8C394 378 431.1 230.1 432 141.4L256 66.8l0 0z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Admins_sb') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_vips/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>vips">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Vips') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_clans/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>clans">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 640 512">
                                            <path d="M184 88c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zM64 245.7C54 256.9 48 271.8 48 288s6 31.1 16 42.3V245.7zm144.4-49.3C178.7 222.7 160 261.2 160 304c0 34.3 12 65.8 32 90.5V416c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V389.2C26.2 371.2 0 332.7 0 288c0-61.9 50.1-112 112-112h32c24 0 46.2 7.5 64.4 20.3zM448 416V394.5c20-24.7 32-56.2 32-90.5c0-42.8-18.7-81.3-48.4-107.7C449.8 183.5 472 176 496 176h32c61.9 0 112 50.1 112 112c0 44.7-26.2 83.2-64 101.2V416c0 17.7-14.3 32-32 32H480c-17.7 0-32-14.3-32-32zM568 88c0 30.9-25.1 56-56 56s-56-25.1-56-56s25.1-56 56-56s56 25.1 56 56zm8 157.7v84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM320 160c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64zM240 304c0 16.2 6 31 16 42.3V261.7c-10 11.3-16 26.1-16 42.3zm144-42.3v84.7c10-11.3 16-26.1 16-42.3s-6-31.1-16-42.3zM448 304c0 44.7-26.2 83.2-64 101.2V448c0 17.7-14.3 32-32 32H288c-17.7 0-32-14.3-32-32V405.2c-37.8-18-64-56.5-64-101.2c0-61.9 50.1-112 112-112h32c61.9 0 112 50.1 112 112z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Clans_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_bans/description.json') || file_exists(MODULES .'module_page_comms/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?><?= (file_exists(MODULES . 'module_page_bans/description.json') && file_exists(MODULES . 'module_page_comms/description.json')) ? 'bans' : (file_exists(MODULES . 'module_page_comms/description.json') ? 'comms' : ( file_exists(MODULES . 'module_page_bans/description.json') ? 'bans' : '' ) )?>">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M367.2 412.5L99.5 144.8C77.1 176.1 64 214.5 64 256c0 106 86 192 192 192c41.5 0 79.9-13.1 111.2-35.5zm45.3-45.3C434.9 335.9 448 297.5 448 256c0-106-86-192-192-192c-41.5 0-79.9 13.1-111.2 35.5L412.5 367.2zM512 256c0 141.4-114.6 256-256 256S0 397.4 0 256S114.6 0 256 0S512 114.6 512 256z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Bans') ?>
                                    </div>
                                </a>
                            <?php endif ?>
                        </div>
                    </div>
                    <!-- <div class="dropdown">
                        <button data-opendrop class="dropbtn<?php if (in_array($Modules->route, array("autodemo", "reviews", "news", "rules", "shoplist", "forum", "sb", "console", "help", "faq", "request"))) echo ' active_btn' ?>">
                            <?= $Translate->get_translate_phrase('_Other_Sidebar') ?>
                            <svg viewBox="0 0 448 512">
                                <path d="M201.4 374.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 306.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                            </svg></button>
                        <div class="dropdown-content">
                            <?php if (file_exists(MODULES . 'module_page_sb/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>sb">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 448 512">
                                            <path d="M159.3 5.4c7.8-7.3 19.9-7.2 27.7 .1c27.6 25.9 53.5 53.8 77.7 84c11-14.4 23.5-30.1 37-42.9c7.9-7.4 20.1-7.4 28 .1c34.6 33 63.9 76.6 84.5 118c20.3 40.8 33.8 82.5 33.8 111.9C448 404.2 348.2 512 224 512C98.4 512 0 404.1 0 276.5c0-38.4 17.8-85.3 45.4-131.7C73.3 97.7 112.7 48.6 159.3 5.4zM225.7 416c25.3 0 47.7-7 68.8-21c42.1-29.4 53.4-88.2 28.1-134.4c-2.8-5.6-5.6-11.2-9.8-16.8l-50.6 58.8s-81.4-103.6-87.1-110.6C133.1 243.8 112 273.2 112 306.8C112 375.4 162.6 416 225.7 416z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_sourcebans_sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_console/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>console">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 448 512">
                                            <path d="M0 96C0 60.65 28.65 32 64 32H384C419.3 32 448 60.65 448 96V416C448 451.3 419.3 480 384 480H64C28.65 480 0 451.3 0 416V96zM70.31 151.8C61.35 161.6 62.01 176.7 71.78 185.7L148.5 256L71.78 326.3C62.01 335.3 61.35 350.4 70.31 360.2C79.26 369.1 94.45 370.6 104.2 361.7L200.2 273.7C205.2 269.1 208 262.7 208 255.1C208 249.3 205.2 242.9 200.2 238.3L104.2 150.3C94.45 141.4 79.26 142 70.31 151.8V151.8zM216 336C202.7 336 192 346.7 192 360C192 373.3 202.7 384 216 384H360C373.3 384 384 373.3 384 360C384 346.7 373.3 336 360 336H216z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Console') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_request/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>request">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M121 32C91.6 32 66 52 58.9 80.5L1.9 308.4C.6 313.5 0 318.7 0 323.9V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V323.9c0-5.2-.6-10.4-1.9-15.5l-57-227.9C446 52 420.4 32 391 32H121zm0 64H391l48 192H387.8c-12.1 0-23.2 6.8-28.6 17.7l-14.3 28.6c-5.4 10.8-16.5 17.7-28.6 17.7H195.8c-12.1 0-23.2-6.8-28.6-17.7l-14.3-28.6c-5.4-10.8-16.5-17.7-28.6-17.7H73L121 96z"></path>
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Requiests') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_forum/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>forum">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M64 0C28.7 0 0 28.7 0 64V352c0 35.3 28.7 64 64 64h96v80c0 6.1 3.4 11.6 8.8 14.3s11.9 2.1 16.8-1.5L309.3 416H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H64z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Forum_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_autodemo/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>autodemo">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M0 128C0 92.7 28.7 64 64 64H320c35.3 0 64 28.7 64 64V384c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V128zM559.1 99.8c10.4 5.6 16.9 16.4 16.9 28.2V384c0 11.8-6.5 22.6-16.9 28.2s-23 5-32.9-1.6l-96-64L416 337.1V320 192 174.9l14.2-9.5 96-64c9.8-6.5 22.4-7.2 32.9-1.6z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Demos') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_reviews/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>reviews">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 448 512">
                                            <path d="M0 64C0 46.3 14.3 32 32 32c229.8 0 416 186.2 416 416c0 17.7-14.3 32-32 32s-32-14.3-32-32C384 253.6 226.4 96 32 96C14.3 96 0 81.7 0 64zM128 416c0 35.3-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64zM32 160c159.1 0 288 128.9 288 288c0 17.7-14.3 32-32 32s-32-14.3-32-32c0-123.7-100.3-224-224-224c-17.7 0-32-14.3-32-32s14.3-32 32-32z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Reviews_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_news/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>news">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M96 96c0-35.3 28.7-64 64-64H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H80c-44.2 0-80-35.8-80-80V128c0-17.7 14.3-32 32-32s32 14.3 32 32V400c0 8.8 7.2 16 16 16s16-7.2 16-16V96zm64 24v80c0 13.3 10.7 24 24 24H424c13.3 0 24-10.7 24-24V120c0-13.3-10.7-24-24-24H184c-13.3 0-24 10.7-24 24zm0 184c0 8.8 7.2 16 16 16h96c8.8 0 16-7.2 16-16s-7.2-16-16-16H176c-8.8 0-16 7.2-16 16zm160 0c0 8.8 7.2 16 16 16h96c8.8 0 16-7.2 16-16s-7.2-16-16-16H336c-8.8 0-16 7.2-16 16zM160 400c0 8.8 7.2 16 16 16h96c8.8 0 16-7.2 16-16s-7.2-16-16-16H176c-8.8 0-16 7.2-16 16zm160 0c0 8.8 7.2 16 16 16h96c8.8 0 16-7.2 16-16s-7.2-16-16-16H336c-8.8 0-16 7.2-16 16z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_News_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_rules/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>rules">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 448 512">
                                            <path d="M0 96C0 43 43 0 96 0h96V190.7c0 13.4 15.5 20.9 26 12.5L272 160l54 43.2c10.5 8.4 26 .9 26-12.5V0h32 32c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32v64c17.7 0 32 14.3 32 32s-14.3 32-32 32H384 96c-53 0-96-43-96-96V96zM64 416c0 17.7 14.3 32 32 32H352V384H96c-17.7 0-32 14.3-32 32z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Rules_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_help/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>help">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M367.2 412.5C335.9 434.9 297.5 448 256 448s-79.9-13.1-111.2-35.5l58-58c15.8 8.6 34 13.5 53.3 13.5s37.4-4.9 53.3-13.5l58 58zm91 .5c33.7-43.3 53.8-97.8 53.8-157s-20.1-113.6-53.8-157l12.4-12.4c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L413 53.8C369.6 20.1 315.2 0 256 0S142.4 20.1 99 53.8L86.6 41.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L53.8 99C20.1 142.4 0 196.8 0 256s20.1 113.6 53.8 157L41.4 425.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L99 458.2c43.3 33.7 97.8 53.8 157 53.8s113.6-20.1 157-53.8l12.4 12.4c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L458.2 413zm-45.7-45.7l-58-58c8.6-15.8 13.5-34 13.5-53.3s-4.9-37.4-13.5-53.3l58-58C434.9 176.1 448 214.5 448 256s-13.1 79.9-35.5 111.2zM367.2 99.5l-58 58c-15.8-8.6-34-13.5-53.3-13.5s-37.4 4.9-53.3 13.5l-58-58C176.1 77.1 214.5 64 256 64s79.9 13.1 111.2 35.5zM157.5 309.3l-58 58C77.1 335.9 64 297.5 64 256s13.1-79.9 35.5-111.2l58 58c-8.6 15.8-13.5 34-13.5 53.3s4.9 37.4 13.5 53.3zM304 256c0 26.5-21.5 48-48 48s-48-21.5-48-48s21.5-48 48-48s48 21.5 48 48z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Faq_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_faq/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>faq">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 448 512">
                                            <path d="M0 96C0 60.65 28.65 32 64 32H384C419.3 32 448 60.65 448 96V416C448 451.3 419.3 480 384 480H64C28.65 480 0 451.3 0 416V96zM258 176C270.2 176 280 185.8 280 197.1C280 205.7 275.1 212.8 269.3 216.8L211.7 251.4C204.4 255.8 200 263.6 200 272V288C200 301.3 210.7 312 224 312C237.3 312 248 301.3 248 288V285.6L294 257.1C315.1 245.3 328 222.5 328 197.1C328 159.3 296.7 127.1 258 127.1H200C164.7 127.1 136 156.7 136 191.1V199.1C136 213.3 146.7 223.1 160 223.1C173.3 223.1 184 213.3 184 199.1V191.1C184 183.2 191.2 175.1 200 175.1L258 176zM224 400C241.7 400 256 385.7 256 368C256 350.3 241.7 336 224 336C206.3 336 192 350.3 192 368C192 385.7 206.3 400 224 400zM72 80C58.75 80 48 90.75 48 104C48 117.3 58.75 128 72 128C85.25 128 96 117.3 96 104C96 90.75 85.25 80 72 80zM376 128C389.3 128 400 117.3 400 104C400 90.75 389.3 80 376 80C362.7 80 352 90.75 352 104C352 117.3 362.7 128 376 128zM72 384C58.75 384 48 394.7 48 408C48 421.3 58.75 432 72 432C85.25 432 96 421.3 96 408C96 394.7 85.25 384 72 384zM376 432C389.3 432 400 421.3 400 408C400 394.7 389.3 384 376 384C362.7 384 352 394.7 352 408C352 421.3 362.7 432 376 432z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_Faqtwo_Sidebar') ?>
                                    </div>
                                </a>
                            <?php endif;
                            if (file_exists(MODULES . 'module_page_shoplist/description.json')) : ?>
                                <a href="<?= $General->arr_general['site'] ?>shoplist">
                                    <div class="right_dot"></div>
                                    <div class="submenu_m">
                                        <svg viewBox="0 0 512 512">
                                            <path d="M512 80c0 18-14.3 34.6-38.4 48c-29.1 16.1-72.5 27.5-122.3 30.9c-3.7-1.8-7.4-3.5-11.3-5C300.6 137.4 248.2 128 192 128c-8.3 0-16.4 .2-24.5 .6l-1.1-.6C142.3 114.6 128 98 128 80c0-44.2 86-80 192-80S512 35.8 512 80zM160.7 161.1c10.2-.7 20.7-1.1 31.3-1.1c62.2 0 117.4 12.3 152.5 31.4C369.3 204.9 384 221.7 384 240c0 4-.7 7.9-2.1 11.7c-4.6 13.2-17 25.3-35 35.5c0 0 0 0 0 0c-.1 .1-.3 .1-.4 .2l0 0 0 0c-.3 .2-.6 .3-.9 .5c-35 19.4-90.8 32-153.6 32c-59.6 0-112.9-11.3-148.2-29.1c-1.9-.9-3.7-1.9-5.5-2.9C14.3 274.6 0 258 0 240c0-34.8 53.4-64.5 128-75.4c10.5-1.5 21.4-2.7 32.7-3.5zM416 240c0-21.9-10.6-39.9-24.1-53.4c28.3-4.4 54.2-11.4 76.2-20.5c16.3-6.8 31.5-15.2 43.9-25.5V176c0 19.3-16.5 37.1-43.8 50.9c-14.6 7.4-32.4 13.7-52.4 18.5c.1-1.8 .2-3.5 .2-5.3zm-32 96c0 18-14.3 34.6-38.4 48c-1.8 1-3.6 1.9-5.5 2.9C304.9 404.7 251.6 416 192 416c-62.8 0-118.6-12.6-153.6-32C14.3 370.6 0 354 0 336V300.6c12.5 10.3 27.6 18.7 43.9 25.5C83.4 342.6 135.8 352 192 352s108.6-9.4 148.1-25.9c7.8-3.2 15.3-6.9 22.4-10.9c6.1-3.4 11.8-7.2 17.2-11.2c1.5-1.1 2.9-2.3 4.3-3.4V304v5.7V336zm32 0V304 278.1c19-4.2 36.5-9.5 52.1-16c16.3-6.8 31.5-15.2 43.9-25.5V272c0 10.5-5 21-14.9 30.9c-16.3 16.3-45 29.7-81.3 38.4c.1-1.7 .2-3.5 .2-5.3zM192 448c56.2 0 108.6-9.4 148.1-25.9c16.3-6.8 31.5-15.2 43.9-25.5V432c0 44.2-86 80-192 80S0 476.2 0 432V396.6c12.5 10.3 27.6 18.7 43.9 25.5C83.4 438.6 135.8 448 192 448z" />
                                        </svg>
                                        <?= $Translate->get_translate_phrase('_CreditTop') ?>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div> -->
                    <div class="dropdown">
                        <button data-opendrop class="dropbtn" data-tippy-content="<?= $Translate->get_translate_phrase('_CurrentLang') ?>" data-tippy-placement="right">
                            <?php $General->get_icon('custom', strtolower($_SESSION["language"]), 'flags') ?> <?= strtoupper($_SESSION["language"]) ?>
                            <svg viewBox="0 0 448 512">
                                <path d="M201.4 374.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 306.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                            </svg>
                        </button>
                        <div class="dropdown-content">
                            <div class="lang_list">
                                <?php for ($i = 0; $i < $Translate->arr_languages_count; $i++) : ?>
                                    <div onclick="location.href = '<?= '?language=' . $Translate->arr_languages[$i] ?>'">
                                        <div class="select_lang" data-tippy-placement="right" data-tippy-content="<?= $Translate->get_translate_phrase('_' . $Translate->arr_languages[$i]) ?>">
                                            <?php $General->get_icon('custom', strtolower($Translate->arr_languages[$i]), 'flags') ?> <?= strtoupper($Translate->arr_languages[$i]) ?>
                                        </div>
                                    </div>
                                <?php endfor ?>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- MOBILE MENU BY SLAME LOUNGE (Discord SLAME#7777) -->
                <!-- HUMBURGER VERY TASTY -->
                <div class="header_burger">
                    <span></span>
                </div>
                <div class="nav_header_menu no_scroll">
                    <ul class="header_list">
                        <a href="/">
                            <li>
                                <?= $Translate->get_translate_phrase('_Home') ?>
                            </li>
                        </a>
                        <?php if (file_exists(MODULES . 'module_page_shop/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>shop">
                                <li>
                                    <?= $Translate->get_translate_phrase('_shop_sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_store/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>store">
                                <li>
                                    <?= $Translate->get_translate_phrase('_shop_sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_open_case/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>cases">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Sidebar_cases') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_cases/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>cases">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Sidebar_cases') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_vouchers/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>vouchers">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Vouchers_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_lk_top/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>lk_top">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Top_lk_sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_oferta/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>oferta">
                                <li>
                                    <?= $Translate->get_translate_phrase('_oferta_sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_battlepass/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>bp">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Battle_Pass_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_toppoints/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>toppoints">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Stats_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_adminlist/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>adminlist">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Admins_sb') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_vips/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>vips">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Vips') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_clans/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>clans">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Clans_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_bans/description.json') || file_exists(MODULES .'module_page_comms/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?><?= (file_exists(MODULES . 'module_page_bans/description.json') && file_exists(MODULES . 'module_page_comms/description.json')) ? 'bans' : (file_exists(MODULES . 'module_page_comms/description.json') ? 'comms' : ( file_exists(MODULES . 'module_page_bans/description.json') ? 'bans' : '' ) )?>">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Bans') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_sb/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>sb">
                                <li>
                                    <?= $Translate->get_translate_phrase('_sourcebans_sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_console/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>console">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Console') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_request/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>request">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Requiests') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_forum/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>forum">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Forum_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_autodemo/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>autodemo">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Demos') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_reviews/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>reviews">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Reviews_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_news/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>news">
                                <li>
                                    <?= $Translate->get_translate_phrase('_News_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_rules/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>rules">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Rules_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_help/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>help">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Faq_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_faq/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>faq">
                                <li>
                                    <?= $Translate->get_translate_phrase('_Faqtwo_Sidebar') ?>
                                </li>
                            </a>
                        <?php endif;
                        if (file_exists(MODULES . 'module_page_shoplist/description.json')) : ?>
                            <a href="<?= $General->arr_general['site'] ?>shoplist">
                                <li>
                                    <?= $Translate->get_translate_phrase('_CreditTop') ?>
                                </li>
                            </a>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- USER MENU AND BUTTONS BY SLAME LOUNGE (Discord SLAME#7777) -->
    <div class="navbar_usermenu">
        <div data-openmodal="color_picker" class="button_admin_right" data-tippy-content="<?= $Translate->get_translate_phrase('_ChangePalette') ?>" data-tippy-placement="bottom">
            <svg viewBox="0 0 512 512">
                <path d="M240.1 130.8L341.6 29.23C380.6-9.744 443.8-9.744 482.8 29.23C521.7 68.21 521.7 131.4 482.8 170.4L381.2 271.9L390.6 281.4C403.1 293.9 403.1 314.1 390.6 326.6C378.1 339.1 357.9 339.1 345.4 326.6L185.4 166.6C172.9 154.1 172.9 133.9 185.4 121.4C197.9 108.9 218.1 108.9 230.6 121.4L240.1 130.8zM221.4 247.9L149.3 320H234.7L264.1 290.6L309.4 335.9L188.7 456.6C173.7 471.6 153.3 480 132.1 480H89.69L49.75 506.6C37.06 515.1 20.16 513.4 9.373 502.6C-1.413 491.8-3.086 474.9 5.375 462.2L32 422.3V379.9C32 358.7 40.43 338.3 55.43 323.3L176.1 202.6L221.4 247.9z" />
            </svg>
        </div>
        <div class="modal" id="color_picker">
            <div class="modal-content">
                <span class="header_modal_new">
                    <svg viewBox="0 0 512 512">
                        <path d="M512 256c0 .9 0 1.8 0 2.7c-.4 36.5-33.6 61.3-70.1 61.3H344c-26.5 0-48 21.5-48 48c0 3.4 .4 6.7 1 9.9c2.1 10.2 6.5 20 10.8 29.9c6.1 13.8 12.1 27.5 12.1 42c0 31.8-21.6 60.7-53.4 62c-3.5 .1-7 .2-10.6 .2C114.6 512 0 397.4 0 256S114.6 0 256 0S512 114.6 512 256zM128 288c0-17.7-14.3-32-32-32s-32 14.3-32 32s14.3 32 32 32s32-14.3 32-32zm0-96c17.7 0 32-14.3 32-32s-14.3-32-32-32s-32 14.3-32 32s14.3 32 32 32zM288 96c0-17.7-14.3-32-32-32s-32 14.3-32 32s14.3 32 32 32s32-14.3 32-32zm96 96c17.7 0 32-14.3 32-32s-14.3-32-32-32s-32 14.3-32 32s14.3 32 32 32z" />
                    </svg>
                    <?= $Translate->get_translate_phrase('_ColorPalette') ?>
                </span>
                <span class="close-button">
                    <svg viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z" />
                    </svg>
                </span>
                <div class="content_modal_block">
                    <div class="palette_jumping">
                        <img class="palette_img" src="/storage/cache/img/global/jump.webp" alt="">
                        <?php
                        $arrayOfThemes = json_decode(file_get_contents_fix('app/templates/rich/palette/config.json'), true);
                        $nameOfTheme = $arrayOfThemes[$_SESSION['palette']];
                        ?>
                        <div class="palette_text">
                            <span><?= $Translate->get_translate_phrase('_Choose_Palette') ?></span>
                            <span><?= $Translate->get_translate_phrase('_Current_Palette') ?> <p id="current_theme"><?= $Translate->get_translate_phrase($nameOfTheme) ?></p> </span>
                        </div>
                    </div>
                    <div class="palette_block no-scrollbar">
                        <?php
                        $i = 0;
                        foreach ($arrayOfThemes as $index => $theme) :
                            $i++;
                        ?>
                            <a data-text="<?= $Translate->get_translate_phrase($theme) ?>" data-palette="<?= $index ?>" class="<?php if ($_SESSION['palette'] == $index) print 'palette_active' ?>" onclick="choose_theme(<?= $index ?>)">
                                <span><?= $i ?></span>
                                <?= $Translate->get_translate_phrase($theme) ?>
                            </a>
                        <?php
                        endforeach;
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!empty($_SESSION['steamid32']) && isset($_SESSION['user_admin'])) : ?>
            <a class="button_admin_right" id="admin_idebar_right" href="javascript:void(0);" class="sidebar__footer_button" data-tippy-content="<?= $Translate->get_translate_phrase('_DashBoard') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 512 512">
                    <path d="M78.6 5C69.1-2.4 55.6-1.5 47 7L7 47c-8.5 8.5-9.4 22-2.1 31.6l80 104c4.5 5.9 11.6 9.4 19 9.4h54.1l109 109c-14.7 29-10 65.4 14.3 89.6l112 112c12.5 12.5 32.8 12.5 45.3 0l64-64c12.5-12.5 12.5-32.8 0-45.3l-112-112c-24.2-24.2-60.6-29-89.6-14.3l-109-109V104c0-7.5-3.5-14.5-9.4-19L78.6 5zM19.9 396.1C7.2 408.8 0 426.1 0 444.1C0 481.6 30.4 512 67.9 512c18 0 35.3-7.2 48-19.9L233.7 374.3c-7.8-20.9-9-43.6-3.6-65.1l-61.7-61.7L19.9 396.1zM512 144c0-10.5-1.1-20.7-3.2-30.5c-2.4-11.2-16.1-14.1-24.2-6l-63.9 63.9c-3 3-7.1 4.7-11.3 4.7H352c-8.8 0-16-7.2-16-16V102.6c0-4.2 1.7-8.3 4.7-11.3l63.9-63.9c8.1-8.1 5.2-21.8-6-24.2C388.7 1.1 378.5 0 368 0C288.5 0 224 64.5 224 144l0 .8 85.3 85.3c36-9.1 75.8 .5 104 28.7L429 274.5c49-23 83-72.8 83-130.5zM104 432c0 13.3-10.7 24-24 24s-24-10.7-24-24s10.7-24 24-24s24 10.7 24 24z"></path>
                </svg>
            </a>
            <a class="button_admin_right" href="<?= $General->arr_general['site'] ?>adminpanel" data-tippy-content="<?= $Translate->get_translate_phrase('_Admin_panel') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 512 512">
                    <path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336c44.2 0 80-35.8 80-80s-35.8-80-80-80s-80 35.8-80 80s35.8 80 80 80z" />
                </svg>
            </a>
        <?php endif; ?>
        <div class="search-icon" data-tippy-content="<?= $Translate->get_translate_phrase('_SearchPlayers') ?>" data-tippy-placement="bottom">
            <div class="search_players_button">
                <svg viewBox="0 0 512 512">
                    <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352c79.5 0 144-64.5 144-144s-64.5-144-144-144S64 128.5 64 208s64.5 144 144 144z" />
                </svg>
            </div>
        </div>
        <div class="navbar_purse_balance" onclick="location.href='<?= $General->arr_general['site'] ?>lk/'" data-tippy-content="<?= $Translate->get_translate_phrase('_Purse_balance') ?>" data-tippy-placement="bottom">
            <svg viewBox="0 0 22 22">
                <path d="M13.6125 3.6208v3.4833h-1.375V3.6208c0-.2475-.22-.3666-.3666-.3666a.3675.3675 0 0 0-.1375.0274L4.4642 6.0225c-.4859.1833-.7975.6417-.7975 1.1642v.6141a3.4243 3.4243 0 0 0-1.375 2.75V7.1866c0-1.0908.6692-2.0625 1.6866-2.4474l7.2784-2.75a1.811 1.811 0 0 1 .6142-.11c.9166 0 1.7416.7424 1.7416 1.7416ZM19.7083 13.2917v.9167c0 .2475-.1925.4491-.4492.4583h-1.3383c-.4858 0-.9258-.3575-.9625-.8342-.0275-.2841.0825-.55.2658-.7333.165-.1742.3942-.2658.6417-.2658H19.25c.2658.0091.4583.2108.4583.4583Z"></path>
                <path d="M17.8567 11.8708h.935c.5042 0 .9167-.4125.9167-.9167v-.4033c0-1.8975-1.5492-3.4467-3.4467-3.4467H5.7383c-.7791 0-1.4941.2567-2.0716.6967a3.4244 3.4244 0 0 0-1.375 2.75V16.72c0 1.8975 1.5492 3.4466 3.4466 3.4466h10.5234c1.8975 0 3.4467-1.5491 3.4467-3.4466v-.1742c0-.5042-.4125-.9167-.9167-.9167h-.7975c-.88 0-1.7233-.5408-1.9525-1.3933-.1925-.6967.0367-1.3658.495-1.815.3392-.3483.8067-.55 1.32-.55Zm-5.0233-.1833H6.4167c-.3758 0-.6875-.3117-.6875-.6875 0-.3759.3117-.6875.6875-.6875h6.4167c.3758 0 .6875.3116.6875.6875 0 .3758-.3117.6875-.6875.6875Z"></path>
            </svg>
        </div>
        <?php if (!empty($_SESSION['steamid'])) : ?>
            <div class="user__notifications" id="notifyOpen">
                <div class="search notification">
                    <span id="main_notifications_badge"></span>
                </div>
                <svg viewBox="0 0 448 512">
                    <path d="M224 0c-17.7 0-32 14.3-32 32V51.2C119 66 64 130.6 64 208v18.8c0 47-17.3 92.4-48.5 127.6l-7.4 8.3c-8.4 9.4-10.4 22.9-5.3 34.4S19.4 416 32 416H416c12.6 0 24-7.4 29.2-18.9s3.1-25-5.3-34.4l-7.4-8.3C401.3 319.2 384 273.9 384 226.8V208c0-77.4-55-142-128-156.8V32c0-17.7-14.3-32-32-32zm45.3 493.3c12-12 18.7-28.3 18.7-45.3H224 160c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7z" />
                </svg>
            </div>
            <div class="notification-wrapper">
                <div class="notifications__header">
                    <div class="notifications__title"><?= $Translate->get_translate_phrase('_Notifications') ?></div><a href="?readove">
                        <div class="noty_clear_all" data-tippy-content="<?= $Translate->get_translate_phrase('_NotificationsClear') ?>" data-tippy-placement="left">
                            <svg viewBox="0 0 448 512">
                                <path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                            </svg>
                        </div>
                    </a>
                </div>
                <div class="notifications__main noty_scroll">
                    <ul id="main_notifications"></ul>
                </div>
            </div>
        <?php endif; ?>
        <?php if (!empty($_SESSION['steamid'])) : ?>
            <?php if (!empty($Modules->arr_user_info)) :
                for ($i5 = 0, $arr_user_info_c = sizeof($Modules->arr_user_info); $i5 < $arr_user_info_c; ++$i5) : ?>
            <?php endfor;
            endif; ?>
        <?php else : ?>
            <?php if ($General->arr_general['steam_only_authorization'] == 0) : ?>
                <a href="#login"><?= $Translate->get_translate_phrase('_Log_in') ?></a>
            <?php else : ?>
                <div class="authorization_button" onclick="location.href='?auth=login'">
                    <?= $Translate->get_translate_phrase('_Steam_login') ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
                        <path d="M496 256c0 137-111.2 248-248.4 248-113.8 0-209.6-76.3-239-180.4l95.2 39.3c6.4 32.1 34.9 56.4 68.9 56.4 39.2 0 71.9-32.4 70.2-73.5l84.5-60.2c52.1 1.3 95.8-40.9 95.8-93.5 0-51.6-42-93.5-93.7-93.5s-93.7 42-93.7 93.5v1.2L176.6 279c-15.5-.9-30.7 3.4-43.5 12.1L0 236.1C10.2 108.4 117.1 8 247.6 8 384.8 8 496 119 496 256zM155.7 384.3l-30.5-12.6a52.79 52.79 0 0 0 27.2 25.8c26.9 11.2 57.8-1.6 69-28.4 5.4-13 5.5-27.3.1-40.3-5.4-13-15.5-23.2-28.5-28.6-12.9-5.4-26.7-5.2-38.9-.6l31.5 13c19.8 8.2 29.2 30.9 20.9 50.7-8.3 19.9-31 29.2-50.8 21zm173.8-129.9c-34.4 0-62.4-28-62.4-62.3s28-62.3 62.4-62.3 62.4 28 62.4 62.3-27.9 62.3-62.4 62.3zm.1-15.6c25.9 0 46.9-21 46.9-46.8 0-25.9-21-46.8-46.9-46.8s-46.9 21-46.9 46.8c.1 25.8 21.1 46.8 46.9 46.8z" />
                    </svg>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['steamid'])) : ?>
            <div class="user__info" id="profMenuOpen">
                <span>
                    <div class="header__profile-avatar">
                        <svg viewBox="0 0 448 512">
                            <path d="M224 256c70.7 0 128-57.3 128-128S294.7 0 224 0S96 57.3 96 128s57.3 128 128 128zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z" />
                        </svg>
                    </div>
                </span>
                <span class="user__name">
                    <div class="popup-ind">
                        <svg width="12" height="12" viewBox="0 0 12 12">
                            <path d="M0.191807 8.95152L0.584883 9.34733C0.708591 9.47094 0.873178 9.53904 1.04908 9.53904C1.22489 9.53904 1.38967 9.47094 1.51338 9.34733L5.99732 4.86319L10.4864 9.3523C10.6099 9.47591 10.7747 9.54391 10.9505 9.54391C11.1263 9.54391 11.2912 9.47591 11.4148 9.3523L11.808 8.95893C12.064 8.70313 12.064 8.28644 11.808 8.03063L6.46318 2.66659C6.33966 2.54308 6.17508 2.45605 5.99771 2.45605L5.99566 2.45605C5.81976 2.45605 5.65517 2.54317 5.53165 2.66659L0.191807 8.0161C0.0680982 8.13961 0.000194658 8.30917 9.25751e-08 8.48498C7.71971e-08 8.66088 0.0680981 8.8281 0.191807 8.95152Z" />
                        </svg>
                    </div>
                </span>
                <div class="user__menu">
                    <div class="user_profile_wrapper">
                        <a href="<?= $General->arr_general['site'] ?>profiles/<?= empty($_SESSION['steamid']) ? 0 : $_SESSION['steamid'] ?>?search=1">
                            <div class="user__profile">
                                <div class="user_avatar_profile">
                                    <?= $General->get_js_relevance_avatar($_SESSION['steamid64'], 1) ?>
                                    <img src="<?= $General->getAvatar($_SESSION['steamid'], 1)  ?>" alt="">
                                </div>
                                <div class="username_profile">
                                    <div class="prof_nickname"><?= action_text_clear(action_text_trim($General->checkName($_SESSION['steamid64'])), 13) ?></div>
                                    <div class="open_user_prof"><?= $Translate->get_translate_phrase('_Goto_profile') ?></div>
                                </div>
                            </div>
                        </a>
                        <div class="navbar_user_balance">
                            <div class="phrase_count_balance">
                                <?= $Translate->get_translate_phrase('_Current_balance') ?>
                            </div>
                            <div class="get_current_balance">
                                <?= $Modules->get_balance() ?? 0 ?> <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') ?>
                            </div>
                        </div>
                        <div class="user__links">
                            <div class="admin_links">
                                <?php if (isset($_SESSION['user_admin'])) : ?>
                                    <?php if (!empty($settings_rich['sb_link'])) : ?>
                                        <a href="<?= $settings_rich['sb_link'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_sourcebans_sidebar') ?>" data-tippy-placement="bottom">
                                            <div class="prof_link_point">
                                                <svg viewBox="0 0 512 512">
                                                    <path d="M256 0c4.6 0 9.2 1 13.4 2.9L457.7 82.8c22 9.3 38.4 31 38.3 57.2c-.5 99.2-41.3 280.7-213.7 363.2c-16.7 8-36.1 8-52.8 0C57.3 420.7 16.5 239.2 16 140c-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.8 1 251.4 0 256 0zm0 66.8V444.8C394 378 431.1 230.1 432 141.4L256 66.8l0 0z" />
                                                </svg>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (file_exists(MODULES . 'module_page_open_case/description.json')) : ?>
                                    <a href="<?= $General->arr_general['site'] ?>cases/?wins" data-tippy-content="<?= $Translate->get_translate_phrase('_casesWins_sidebar') ?>" data-tippy-placement="bottom">
                                        <div class="prof_link_point">
                                            <svg viewBox="0 0 384 512">
                                                <path d="M173.8 5.5c11-7.3 25.4-7.3 36.4 0L228 17.2c6 3.9 13 5.8 20.1 5.4l21.3-1.3c13.2-.8 25.6 6.4 31.5 18.2l9.6 19.1c3.2 6.4 8.4 11.5 14.7 14.7L344.5 83c11.8 5.9 19 18.3 18.2 31.5l-1.3 21.3c-.4 7.1 1.5 14.2 5.4 20.1l11.8 17.8c7.3 11 7.3 25.4 0 36.4L366.8 228c-3.9 6-5.8 13-5.4 20.1l1.3 21.3c.8 13.2-6.4 25.6-18.2 31.5l-19.1 9.6c-6.4 3.2-11.5 8.4-14.7 14.7L301 344.5c-5.9 11.8-18.3 19-31.5 18.2l-21.3-1.3c-7.1-.4-14.2 1.5-20.1 5.4l-17.8 11.8c-11 7.3-25.4 7.3-36.4 0L156 366.8c-6-3.9-13-5.8-20.1-5.4l-21.3 1.3c-13.2 .8-25.6-6.4-31.5-18.2l-9.6-19.1c-3.2-6.4-8.4-11.5-14.7-14.7L39.5 301c-11.8-5.9-19-18.3-18.2-31.5l1.3-21.3c.4-7.1-1.5-14.2-5.4-20.1L5.5 210.2c-7.3-11-7.3-25.4 0-36.4L17.2 156c3.9-6 5.8-13 5.4-20.1l-1.3-21.3c-.8-13.2 6.4-25.6 18.2-31.5l19.1-9.6C65 70.2 70.2 65 73.4 58.6L83 39.5c5.9-11.8 18.3-19 31.5-18.2l21.3 1.3c7.1 .4 14.2-1.5 20.1-5.4L173.8 5.5zM272 192c0-44.2-35.8-80-80-80s-80 35.8-80 80s35.8 80 80 80s80-35.8 80-80zM1.3 441.8L44.4 339.3c.2 .1 .3 .2 .4 .4l9.6 19.1c11.7 23.2 36 37.3 62 35.8l21.3-1.3c.2 0 .5 0 .7 .2l17.8 11.8c5.1 3.3 10.5 5.9 16.1 7.7l-37.6 89.3c-2.3 5.5-7.4 9.2-13.3 9.7s-11.6-2.2-14.8-7.2L74.4 455.5l-56.1 8.3c-5.7 .8-11.4-1.5-15-6s-4.3-10.7-2.1-16zm248 60.4L211.7 413c5.6-1.8 11-4.3 16.1-7.7l17.8-11.8c.2-.1 .4-.2 .7-.2l21.3 1.3c26 1.5 50.3-12.6 62-35.8l9.6-19.1c.1-.2 .2-.3 .4-.4l43.2 102.5c2.2 5.3 1.4 11.4-2.1 16s-9.3 6.9-15 6l-56.1-8.3-32.2 49.2c-3.2 5-8.9 7.7-14.8 7.2s-11-4.3-13.3-9.7z" />
                                            </svg>
                                        </div>
                                    </a>
                                <?php endif ?>
                                <?php if (file_exists(MODULES . 'module_page_shop/description.json')) : ?>
                                    <a href="<?= $General->arr_general['site'] ?>shop" data-tippy-content="<?= $Translate->get_translate_phrase('_SP') ?>" data-tippy-placement="bottom">
                                        <div class="prof_link_point">
                                            <svg viewBox="0 0 576 512">
                                                <path d="M309 106c11.4-7 19-19.7 19-34c0-22.1-17.9-40-40-40s-40 17.9-40 40c0 14.4 7.6 27 19 34L209.7 220.6c-9.1 18.2-32.7 23.4-48.6 10.7L72 160c5-6.7 8-15 8-24c0-22.1-17.9-40-40-40S0 113.9 0 136s17.9 40 40 40c.2 0 .5 0 .7 0L86.4 427.4c5.5 30.4 32 52.6 63 52.6H426.6c30.9 0 57.4-22.1 63-52.6L535.3 176c.2 0 .5 0 .7 0c22.1 0 40-17.9 40-40s-17.9-40-40-40s-40 17.9-40 40c0 9 3 17.3 8 24l-89.1 71.3c-15.9 12.7-39.5 7.5-48.6-10.7L309 106z" />
                                            </svg>
                                        </div>
                                    </a>
                                <?php endif ?>
                                <?php if (!empty($settings_rich['support_link'])) : ?>
                                    <a href="<?= $settings_rich['support_link'] ?>" target="_blank" data-tippy-content="<?= $Translate->get_translate_phrase('_Support') ?>" data-tippy-placement="bottom">
                                        <div class="prof_link_point">
                                            <svg viewBox="0 0 512 512">
                                                <path d="M256 48C141.1 48 48 141.1 48 256v40c0 13.3-10.7 24-24 24s-24-10.7-24-24V256C0 114.6 114.6 0 256 0S512 114.6 512 256V400.1c0 48.6-39.4 88-88.1 88L313.6 488c-8.3 14.3-23.8 24-41.6 24H240c-26.5 0-48-21.5-48-48s21.5-48 48-48h32c17.8 0 33.3 9.7 41.6 24l110.4 .1c22.1 0 40-17.9 40-40V256c0-114.9-93.1-208-208-208zM144 208h16c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H144c-35.3 0-64-28.7-64-64V272c0-35.3 28.7-64 64-64zm224 0c35.3 0 64 28.7 64 64v48c0 35.3-28.7 64-64 64H352c-17.7 0-32-14.3-32-32V240c0-17.7 14.3-32 32-32h16z" />
                                            </svg>
                                        </div>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="?auth=logout" data-tippy-content="<?= $Translate->get_translate_phrase('_Logout') ?>" data-tippy-placement="bottom">
                                    <div>
                                        <div class="prof_link_point">
                                            <svg viewBox="0 0 512 512">
                                                <path d="M160 96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96C43 32 0 75 0 128V384c0 53 43 96 96 96h64c17.7 0 32-14.3 32-32s-14.3-32-32-32H96c-17.7 0-32-14.3-32-32l0-256c0-17.7 14.3-32 32-32h64zM504.5 273.4c4.8-4.5 7.5-10.8 7.5-17.4s-2.7-12.9-7.5-17.4l-144-136c-7-6.6-17.2-8.4-26-4.6s-14.5 12.5-14.5 22v72H192c-17.7 0-32 14.3-32 32l0 64c0 17.7 14.3 32 32 32H320v72c0 9.6 5.7 18.2 14.5 22s19 2 26-4.6l144-136z" />
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>