<?php
if (IN_LR != true) {
    header('Location: ' . $General->arr_general['site']);
    exit;
}
$Gateways = $LK->LkGetGatewaysOn();
if (isset($_SESSION['user_admin'])) : ?>
    <aside class="sidebar-right unshow">
        <section class="sidebar">
            <div class="user-sidebar-right-block">
                <div class="info">
                    <div class="admin_type">
                        <svg viewBox="0 0 512 512">
                            <path d="M78.6 5C69.1-2.4 55.6-1.5 47 7L7 47c-8.5 8.5-9.4 22-2.1 31.6l80 104c4.5 5.9 11.6 9.4 19 9.4h54.1l109 109c-14.7 29-10 65.4 14.3 89.6l112 112c12.5 12.5 32.8 12.5 45.3 0l64-64c12.5-12.5 12.5-32.8 0-45.3l-112-112c-24.2-24.2-60.6-29-89.6-14.3l-109-109V104c0-7.5-3.5-14.5-9.4-19L78.6 5zM19.9 396.1C7.2 408.8 0 426.1 0 444.1C0 481.6 30.4 512 67.9 512c18 0 35.3-7.2 48-19.9L233.7 374.3c-7.8-20.9-9-43.6-3.6-65.1l-61.7-61.7L19.9 396.1zM512 144c0-10.5-1.1-20.7-3.2-30.5c-2.4-11.2-16.1-14.1-24.2-6l-63.9 63.9c-3 3-7.1 4.7-11.3 4.7H352c-8.8 0-16-7.2-16-16V102.6c0-4.2 1.7-8.3 4.7-11.3l63.9-63.9c8.1-8.1 5.2-21.8-6-24.2C388.7 1.1 378.5 0 368 0C288.5 0 224 64.5 224 144l0 .8 85.3 85.3c36-9.1 75.8 .5 104 28.7L429 274.5c49-23 83-72.8 83-130.5zM104 432c0 13.3-10.7 24-24 24s-24-10.7-24-24s10.7-24 24-24s24 10.7 24 24z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="menu">
                <ul class="nav">
                    <li data-tippy-placement="left" data-tippy-content="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_UsersList') ?>" <?php get_section('section', 'gateways') == 'users' && print 'class="active_m"' ?> onclick="location.href = '<?php echo set_url_section(get_url(2), 'section', 'users') ?>';">
                        <svg viewBox="0 0 640 512">
                            <path d="M320 368C320 427.5 349.5 480.1 394.8 512H64C28.65 512 0 483.3 0 448V224C0 188.7 28.65 160 64 160H448C471.8 160 492.5 172.9 503.5 192.2C501 192.1 498.5 192 496 192C398.8 192 320 270.8 320 368zM440 80C453.3 80 464 90.75 464 104C464 117.3 453.3 128 440 128H72C58.75 128 48 117.3 48 104C48 90.75 58.75 80 72 80H440zM392 0C405.3 0 416 10.75 416 24C416 37.25 405.3 48 392 48H120C106.7 48 96 37.25 96 24C96 10.75 106.7 0 120 0H392zM640 368C640 447.5 575.5 512 496 512C416.5 512 352 447.5 352 368C352 288.5 416.5 224 496 224C575.5 224 640 288.5 640 368zM528.6 416H463.4C442.4 416 424.5 429.7 418.3 448.7C438.5 468.1 465.8 480 496 480C526.2 480 553.5 468.1 573.7 448.7C567.5 429.7 549.6 416 528.6 416zM496 288C469.5 288 448 309.5 448 336C448 362.5 469.5 384 496 384C522.5 384 544 362.5 544 336C544 309.5 522.5 288 496 288z" />
                        </svg>
                    </li>
                    <li data-tippy-placement="left" data-tippy-content="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SettingsGateways') ?>" <?php get_section('section', 'gateways') == 'gateways' && print 'class="active_m"' ?> onclick="location.href = '<?php echo set_url_section(get_url(2), 'section', 'gateways') ?>';">
                        <svg viewBox="0 0 640 512">
                            <path d="M535 41c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l64 64c4.5 4.5 7 10.6 7 17s-2.5 12.5-7 17l-64 64c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l23-23L384 112c-13.3 0-24-10.7-24-24s10.7-24 24-24l174.1 0L535 41zM105 377l-23 23L256 400c13.3 0 24 10.7 24 24s-10.7 24-24 24L81.9 448l23 23c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L7 441c-4.5-4.5-7-10.6-7-17s2.5-12.5 7-17l64-64c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9zM96 64H337.9c-3.7 7.2-5.9 15.3-5.9 24c0 28.7 23.3 52 52 52l117.4 0c-4 17 .6 35.5 13.8 48.8c20.3 20.3 53.2 20.3 73.5 0L608 169.5V384c0 35.3-28.7 64-64 64H302.1c3.7-7.2 5.9-15.3 5.9-24c0-28.7-23.3-52-52-52l-117.4 0c4-17-.6-35.5-13.8-48.8c-20.3-20.3-53.2-20.3-73.5 0L32 342.5V128c0-35.3 28.7-64 64-64zm64 64H96v64c35.3 0 64-28.7 64-64zM544 320c-35.3 0-64 28.7-64 64h64V320zM320 352c53 0 96-43 96-96s-43-96-96-96s-96 43-96 96s43 96 96 96z" />
                        </svg>
                    </li>
                    <li data-tippy-placement="left" data-tippy-content="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PaymentsList') ?>" <?php get_section('section', 'gateways') == 'payments' && print 'class="active_m"' ?> onclick="location.href = '<?php echo set_url_section(get_url(2), 'section', 'payments') ?>';">
                        <svg viewBox="0 0 576 512">
                            <path d="M184.1 38.2c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L39 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zm0 160c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L39 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zM256 96c0-17.7 14.3-32 32-32H512c17.7 0 32 14.3 32 32s-14.3 32-32 32H288c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32H512c17.7 0 32 14.3 32 32s-14.3 32-32 32H288c-17.7 0-32-14.3-32-32zM192 416c0-17.7 14.3-32 32-32H512c17.7 0 32 14.3 32 32s-14.3 32-32 32H224c-17.7 0-32-14.3-32-32zM80 464c-26.5 0-48-21.5-48-48s21.5-48 48-48s48 21.5 48 48s-21.5 48-48 48z" />
                        </svg>
                    </li>
                    <li data-tippy-placement="left" data-tippy-content="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Promo') ?>" <?php get_section('section', 'gateways') == 'promocodes' && print 'class="active_m"' ?> onclick="location.href = '<?php echo set_url_section(get_url(2), 'section', 'promocodes') ?>';">
                        <svg viewBox="0 0 512 512">
                            <path d="M256 0C292.8 0 324.8 20.7 340.9 51.1C373.8 40.1 410.1 48.96 437 74.98C463 101 470.1 138.2 460.9 171.1C491.3 187.2 512 219.2 512 256C512 292.8 491.3 324.8 460.9 340.9C471 373.8 463 410.1 437 437C410.1 463 373.8 470.1 340.9 460.9C324.8 491.3 292.8 512 256 512C219.2 512 187.2 491.3 171.1 460.9C138.2 471 101 463 74.98 437C48.96 410.1 41 373.8 51.1 340.9C20.7 324.8 0 292.8 0 256C0 219.2 20.7 187.2 51.1 171.1C40.1 138.2 48.96 101 74.98 74.98C101 48.96 138.2 41 171.1 51.1C187.2 20.7 219.2 0 256 0V0zM192 224C209.7 224 224 209.7 224 192C224 174.3 209.7 160 192 160C174.3 160 160 174.3 160 192C160 209.7 174.3 224 192 224zM320 288C302.3 288 288 302.3 288 320C288 337.7 302.3 352 320 352C337.7 352 352 337.7 352 320C352 302.3 337.7 288 320 288zM336.1 208.1C346.3 199.6 346.3 184.4 336.1 175C327.6 165.7 312.4 165.7 303 175L175 303C165.7 312.4 165.7 327.6 175 336.1C184.4 346.3 199.6 346.3 208.1 336.1L336.1 208.1z" />
                        </svg>
                    </li>
                    <li data-tippy-placement="left" data-tippy-content="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Logs') ?>" <?php get_section('section', 'gateways') == 'logs' && print 'class="active_m"' ?> onclick="location.href = '<?php echo set_url_section(get_url(2), 'section', 'logs') ?>';">
                        <svg viewBox="0 0 448 512">
                            <path d="M352 0v96h96L352 0zM320 96V0H144C117.5 0 96 21.49 96 48v320C96 394.5 117.5 416 144 416h256c26.51 0 48-21.49 48-48V128h-96C334.4 128 320 113.6 320 96zM328 512h-208C53.83 512 0 458.2 0 392v-272C0 106.8 10.75 96 24 96S48 106.8 48 120v272c0 39.7 32.3 72 72 72h208c13.25 0 24 10.75 24 24S341.3 512 328 512z" />
                        </svg>
                    </li>
                </ul>
            </div>
        </section>
    </aside>
<?php endif;
if (!empty($_GET['section']) && isset($_SESSION['steamid32'])) : ?>
    <div class="row">
        <?php switch ($_GET['section']):
            case $_GET['section']:
                require MODULES . 'module_page_lk_impulse/includes/' . $_GET['section'] . '.php';
                break;
        endswitch; ?>
    </div>
<?php else : ?>
    <div class="row">
        <div class="col-md-12">
            <div class="header_page_cstom"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LK') ?>
                <div class="avabalance" id="profile"></div>
            </div>
            <form id="pay" data-default="true" enctype="multipart/form-data" method="post">
                <div class="payform">
                    <div class="col-md-4">
                        <?php if (!empty($Gateways)) :
                            if (COUNT($Gateways) > 1 || $Gateways[0]['id'] == 5) : ?>
                                <div class="input-form">
                                    <div style="margin-bottom: 10px;" class="input_text">
                                        <svg viewBox="0 0 576 512">
                                            <path d="M512 32C547.3 32 576 60.65 576 96V128H0V96C0 60.65 28.65 32 64 32H512zM576 416C576 451.3 547.3 480 512 480H64C28.65 480 0 451.3 0 416V224H576V416zM112 352C103.2 352 96 359.2 96 368C96 376.8 103.2 384 112 384H176C184.8 384 192 376.8 192 368C192 359.2 184.8 352 176 352H112zM240 384H368C376.8 384 384 376.8 384 368C384 359.2 376.8 352 368 352H240C231.2 352 224 359.2 224 368C224 376.8 231.2 384 240 384z" />
                                        </svg>
                                        <?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ChangeGateway') ?>
                                    </div>
                                    <div class="pay_area">
                                        <?php foreach ($Gateways as $info) : ?>
                                            <input type="radio" name="gatewayPay" value="<?php echo mb_strtolower($info['name_kassa']) ?>" id="Gateway<?= $info['id'] ?>" class="gateways" placeholder="pay">
                                            <label for="Gateway<?= $info['id'] ?>" style="background: url('<?php echo $General->arr_general['site'] . MODULES ?>module_page_lk_impulse/assets/gateways/<?php echo mb_strtolower($info['name_kassa']) ?>.svg') no-repeat;background-position: center;" class="gateways-label"></label>
                                            <?php if (mb_strtolower($info['name_kassa']) == 'yandexmoney' && empty($PCYM)) : ?>
                                                <input type="radio" name="gatewayPay" value="yandexmoneycard" id="Gateway99" class="gateways" placeholder="pay">
                                                <label for="Gateway99" style="background: url('<?php echo $General->arr_general['site'] . MODULES ?>module_page_lk_impulse/assets/gateways/yandexmoneycard.svg') no-repeat;background-position: center;" class="gateways-label"></label>
                                        <?php $PCYM = 1;
                                            endif;
                                        endforeach ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <input type="hidden" name="gatewayPay" value="<?php echo mb_strtolower($Gateways[0]['name_kassa']) ?>">
                        <?php endif;
                        endif; ?>
                        <?php if (isset($_SESSION['steamid32'])) : ?>
                            <input type="hidden" name="steam" value="<?php echo $_SESSION['steamid32'] ?>">
                        <?php else : ?>
                            <div class="input-form">
                                <div class="input_text">
                                    <svg viewBox="0 0 496 512">
                                        <path d="M496 256c0 137-111.2 248-248.4 248-113.8 0-209.6-76.3-239-180.4l95.2 39.3c6.4 32.1 34.9 56.4 68.9 56.4 39.2 0 71.9-32.4 70.2-73.5l84.5-60.2c52.1 1.3 95.8-40.9 95.8-93.5 0-51.6-42-93.5-93.7-93.5s-93.7 42-93.7 93.5v1.2L176.6 279c-15.5-.9-30.7 3.4-43.5 12.1L0 236.1C10.2 108.4 117.1 8 247.6 8 384.8 8 496 119 496 256zM155.7 384.3l-30.5-12.6a52.79 52.79 0 0 0 27.2 25.8c26.9 11.2 57.8-1.6 69-28.4 5.4-13 5.5-27.3.1-40.3-5.4-13-15.5-23.2-28.5-28.6-12.9-5.4-26.7-5.2-38.9-.6l31.5 13c19.8 8.2 29.2 30.9 20.9 50.7-8.3 19.9-31 29.2-50.8 21zm173.8-129.9c-34.4 0-62.4-28-62.4-62.3s28-62.3 62.4-62.3 62.4 28 62.4 62.3-27.9 62.3-62.4 62.3zm.1-15.6c25.9 0 46.9-21 46.9-46.8 0-25.9-21-46.8-46.9-46.8s-46.9 21-46.9 46.8c.1 25.8 21.1 46.8 46.9 46.8z" />
                                    </svg>
                                    STEAM ID:
                                </div>
                                <input name="steam" placeholder="STEAM_1:1:390... / 7656119803... / [U:1:1234234] / https://steamcommunity.com/profiles/... ">
                            </div>
                        <?php endif ?>
                        <div class="input-form">
                            <div class="input_text">
                                <svg viewBox="0 0 512 512">
                                    <path d="M512 80c0 18-14.3 34.6-38.4 48c-29.1 16.1-72.5 27.5-122.3 30.9c-3.7-1.8-7.4-3.5-11.3-5C300.6 137.4 248.2 128 192 128c-8.3 0-16.4 .2-24.5 .6l-1.1-.6C142.3 114.6 128 98 128 80c0-44.2 86-80 192-80S512 35.8 512 80zM160.7 161.1c10.2-.7 20.7-1.1 31.3-1.1c62.2 0 117.4 12.3 152.5 31.4C369.3 204.9 384 221.7 384 240c0 4-.7 7.9-2.1 11.7c-4.6 13.2-17 25.3-35 35.5c0 0 0 0 0 0c-.1 .1-.3 .1-.4 .2l0 0 0 0c-.3 .2-.6 .3-.9 .5c-35 19.4-90.8 32-153.6 32c-59.6 0-112.9-11.3-148.2-29.1c-1.9-.9-3.7-1.9-5.5-2.9C14.3 274.6 0 258 0 240c0-34.8 53.4-64.5 128-75.4c10.5-1.5 21.4-2.7 32.7-3.5zM416 240c0-21.9-10.6-39.9-24.1-53.4c28.3-4.4 54.2-11.4 76.2-20.5c16.3-6.8 31.5-15.2 43.9-25.5V176c0 19.3-16.5 37.1-43.8 50.9c-14.6 7.4-32.4 13.7-52.4 18.5c.1-1.8 .2-3.5 .2-5.3zm-32 96c0 18-14.3 34.6-38.4 48c-1.8 1-3.6 1.9-5.5 2.9C304.9 404.7 251.6 416 192 416c-62.8 0-118.6-12.6-153.6-32C14.3 370.6 0 354 0 336V300.6c12.5 10.3 27.6 18.7 43.9 25.5C83.4 342.6 135.8 352 192 352s108.6-9.4 148.1-25.9c7.8-3.2 15.3-6.9 22.4-10.9c6.1-3.4 11.8-7.2 17.2-11.2c1.5-1.1 2.9-2.3 4.3-3.4V304v5.7V336zm32 0V304 278.1c19-4.2 36.5-9.5 52.1-16c16.3-6.8 31.5-15.2 43.9-25.5V272c0 10.5-5 21-14.9 30.9c-16.3 16.3-45 29.7-81.3 38.4c.1-1.7 .2-3.5 .2-5.3zM192 448c56.2 0 108.6-9.4 148.1-25.9c16.3-6.8 31.5-15.2 43.9-25.5V432c0 44.2-86 80-192 80S0 476.2 0 432V396.6c12.5 10.3 27.6 18.7 43.9 25.5C83.4 438.6 135.8 448 192 448z" />
                                </svg>
                                <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ToUpAmount') ?>
                            </div>
                            <input name="amount" placeholder="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_EnterAmount') ?>">
                        </div>
                        <div class="input-form" id="promoresult"></div>
                        <div class="form-group accept">
                            <input id="checkbox" type="checkbox"><label for="checkbox"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AgreeOferta') ?> <a href="<?php echo $General->arr_general['site'] ?>oferta"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Oferta') ?></a></label>
                        </div>
                        <input id="paybutton" class="btn btn_disabled w100" form="pay" type="submit" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ButtonPay') ?>" disabled="">
                    </div>
                    <div class="col-md-4">
                        <div class="input-form">
                            <div class="input_text">
                                <svg viewBox="0 0 512 512">
                                    <path d="M256 0C292.8 0 324.8 20.7 340.9 51.1C373.8 40.1 410.1 48.96 437 74.98C463 101 470.1 138.2 460.9 171.1C491.3 187.2 512 219.2 512 256C512 292.8 491.3 324.8 460.9 340.9C471 373.8 463 410.1 437 437C410.1 463 373.8 470.1 340.9 460.9C324.8 491.3 292.8 512 256 512C219.2 512 187.2 491.3 171.1 460.9C138.2 471 101 463 74.98 437C48.96 410.1 41 373.8 51.1 340.9C20.7 324.8 0 292.8 0 256C0 219.2 20.7 187.2 51.1 171.1C40.1 138.2 48.96 101 74.98 74.98C101 48.96 138.2 41 171.1 51.1C187.2 20.7 219.2 0 256 0V0zM192 224C209.7 224 224 209.7 224 192C224 174.3 209.7 160 192 160C174.3 160 160 174.3 160 192C160 209.7 174.3 224 192 224zM320 288C302.3 288 288 302.3 288 320C288 337.7 302.3 352 320 352C337.7 352 352 337.7 352 320C352 302.3 337.7 288 320 288zM336.1 208.1C346.3 199.6 346.3 184.4 336.1 175C327.6 165.7 312.4 165.7 303 175L175 303C165.7 312.4 165.7 327.6 175 336.1C184.4 346.3 199.6 346.3 208.1 336.1L336.1 208.1z"></path>
                                </svg>
                                <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Promo') ?>
                            </div>
                            <input name="promocode" placeholder="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_GetInputPromo') ?>">
                        </div>
                        <div class="input-form">
                            <div class="input_text">
                                <svg viewBox="0 0 512 512">
                                    <path d="M470.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L192 338.7 425.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                                </svg>
                                <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_CurrentPromo') ?>
                            </div>
                            <?php foreach ($LK->LkPromocodes() as $key) : ?>
                                <div class="fix_input">
                                    <input type="text" placeholder="promocode" value="<?= $key['code'] ?>" readonly disabled>
                                    <span data-clipboard-text="<?= $key['code'] ?>" class="text-field__aicon copybtn" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left">
                                        <svg width="16" height="16" viewBox="0 0 512 512">
                                            <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z" />
                                        </svg>
                                    </span>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-form">
                            <div class="title_last_donate input_text">
                                <svg viewBox="0 0 576 512">
                                    <path d="M559.1 192l-29.53 0c-8.75-20-21.6-37.73-37.35-52.48L511.1 64l-32 0c-29.38 0-55.38 13.47-73 34.35C399.4 97.22 391.9 96 383.1 96H255.1C178.6 96 114 151 99.3 224h-43.32c-14.75 0-26.5-13.51-23.5-28.76C34.61 183.9 45.36 176 56.99 176h.9998c3.25 0 6-2.75 6-5.999v-20C63.99 146.8 61.24 144 57.99 144c-28.5 0-53.89 20.37-57.51 48.62C-3.902 226.7 22.73 256 55.98 256H95.99c0 52.13 25.36 98.13 63.99 127.3L159.1 448c0 17.67 14.33 32 32 32l31.1 0c17.67 0 32-14.33 32-32l.0026-32h128l-.0033 32c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32l-.0002-64.73C491.9 374.4 502.4 363.9 511.3 352h48.68C568.8 352 576 344.8 576 336v-128C576 199.2 568.8 192 559.1 192zM431.1 256c-8.875 0-16-7.125-16-16S423.1 224 431.1 224s16 7.125 16 16S440.9 256 431.1 256z" />
                                </svg>
                                <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LastDonate') ?>
                            </div>
                            <?php foreach ($LK->LkGetPays() as $key) : ?>
                                <div class="block_last_donate">
                                    <div class="last_donate_info">
                                        <?php $General->get_js_relevance_avatar(con_steam32to64($key['pay_auth']), 1) ?>
                                        <div class="last_donate_avatar">
                                            <img src="<?= $General->getAvatar(con_steam32to64($key['pay_auth']), 1) ?>" alt="">
                                        </div>
                                        <div class="last_donate_items">
                                            <span class="last_donate_nick"><?= $General->checkName(con_steam32to64($key['pay_auth'])) ?></span>
                                            <span class="last_donate_time"><?= $key['pay_data'] ?></span>
                                        </div>
                                    </div>
                                    <div class="last_donate_amount" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LDonate') ?>" data-tippy-placement="left">
                                        <?= $key['pay_summ'] . ' ' . $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') ?>
                                    </div>
                                </div>
                                </tr>
                            <?php endforeach ?>
                            <?php if (empty($LK->LkGetPays())) : ?>
                                <div class="block_last_donate_nope">
                                    <svg viewBox="0 0 512 512">
                                        <path d="M0 256C0 397.4 114.6 512 256 512s256-114.6 256-256S397.4 0 256 0S0 114.6 0 256zm240 80c0-8.8 7.2-16 16-16c45 0 85.6 20.5 115.7 53.1c6 6.5 5.6 16.6-.9 22.6s-16.6 5.6-22.6-.9c-25-27.1-57.4-42.9-92.3-42.9c-8.8 0-16-7.2-16-16zm-80 80c-26.5 0-48-21-48-47c0-20 28.6-60.4 41.6-77.7c3.2-4.4 9.6-4.4 12.8 0C179.6 308.6 208 349 208 369c0 26-21.5 47-48 47zM303.6 208c0-17.7 14.3-32 32-32s32 14.3 32 32s-14.3 32-32 32s-32-14.3-32-32zm-128 32c-17.7 0-32-14.3-32-32s14.3-32 32-32s32 14.3 32 32s-14.3 32-32 32z" />
                                    </svg>
                                    <?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_NotFound') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
            <div style="display: none;" id="resultForm"></div>
        </div>
    </div>
<?php endif ?>