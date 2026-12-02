<?php if (!isset($_SESSION['user_admin']) || IN_LR != true) {
    header('Location: ' . $General->arr_general['site']);
    exit;
}

$GatewaysArrayList = [
    'freekassa'     => 'FreeKassa MULTI',
    'webmoney'      => 'WebMoney MULTI',
    'qiwi'          => 'Qiwi P2P RUS',
    'unitpay'       => 'UnitPay',
    'interkassa'    => 'Interkassa MULTI',
    'robokassa'     => 'Robokassa MULTI',
    'yandexmoney'   => 'Yandex Money',
    'paypal'        => 'PayPal MULTI',
    //'g2apay'        =>'G2APay MULTI',
    //'paysera'       =>'Paysera',
    //'paysafecard'   =>'PAYSAFECard',
    //'payssion'      =>'Payssion MULTI'
]; ?>
<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SettingsGateways') ?></h5>
            <div class="for_all_time"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BalanceAllTime') ?>:
                <?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') . $LK->LkAllDonats() ?></div>
        </div>
        <div class="card-container">
            <div class="dd" id="nestable">
                <ol class="dd-list">
                    <?php foreach ($LK->LkGetAllGateways() as $key) :
                        $GatewaysExist[mb_strtolower($key['name_kassa'])] = 1; ?>
                        <li class="dd-item">
                            <a class="module_setting" href="<?php echo set_url_section(get_url(2), 'geteway_edit', mb_strtolower($key['name_kassa'])) ?>">
                                <svg viewBox="0 0 320 512">
                                    <path d="M96 480c-8.188 0-16.38-3.125-22.62-9.375c-12.5-12.5-12.5-32.75 0-45.25L242.8 256L73.38 86.63c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0l192 192c12.5 12.5 12.5 32.75 0 45.25l-192 192C112.4 476.9 104.2 480 96 480z" />
                                </svg>
                            </a>
                            <div class="dd-handle"><?php echo $key['name_kassa']; ?>
                                <div style="float: right;"><small><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AmountCourse') . $LK->LkAllDonatsToPayGateway(mb_strtolower($key['name_kassa'])); ?></small></div>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ol>
            </div>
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
            <div class="select-panel">
                <select onChange="window.location.href=this.value">
                    <option value="" disabled selected><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddGateways') ?></option>
                    <?php foreach ($GatewaysArrayList as $url => $name) :
                        if (empty($GatewaysExist[$url])) : ?>
                            <option class="select-options" value="<?php echo set_url_section(get_url(2), 'gateway_add', $url) ?>">
                                <a href="<?php echo set_url_section(get_url(2), 'gateway_add', $url) ?>"><?php echo $name ?> </a>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="padding-top:15px;">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_DiscordMessage') ?></h5>
                <form id="webhook_discord" data-default="true" enctype="multipart/form-data" method="post">
                    <div class="input-form">
                        <div class="input_text">Webhook URL:</div><input name="webhoock_url" value="<?php $LK->LkDiscordData()['url'] && print $LK->LkDiscordData()['url']; ?>">
                    </div>
                    <div class="input-form">
                        <input class="border-checkbox" type="checkbox" name="webhoock_url_offon" id="webhoock_url_offon" <?php $LK->LkDiscordData()['auth'] && print 'checked'; ?>>
                        <label class="border-checkbox-label" for="webhoock_url_offon">вкл. / выкл.</label>
                    </div>
                </form>
                <input class="btn w100" type="submit" form="webhook_discord" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Save') ?>">
            </div>
        </div>
    </div>
</div>
<?php if (!empty($_GET['geteway_edit'])) : $Gateway = $LK->LkGetGateway($_GET['geteway_edit']); ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SetGateways') ?> - <?php echo ucfirst($_GET['geteway_edit']) ?></h5>
                <a class="module_setting close">
                    <svg data-del="delete" data-get="geteway_edit" viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z"></path>
                    </svg>
                </a>
            </div>
            <div class="card-container module_block">
                <form id="gateway_edit" data-default="true" enctype="multipart/form-data" method="post">
                    <?php switch ($_GET['geteway_edit']):
                        case 'webmoney': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Purse') ?></div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=webmoney
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=webmoney" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'yandexmoney': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Purse') ?></div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?></div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?> ">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=yandexmoney
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=yandexmoney" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'qiwi': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PublicKey') ?>:</div><input name="secret1" value="<?php echo $Gateway[0]['secret_key_1'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=qiwi
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=qiwi" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'unitpay': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PublicKey') ?>:</div><input name="secret1" value="<?php echo $Gateway[0]['secret_key_1'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=unitpay
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=unitpay" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'paypal': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BusinessAccount') ?>:</div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ISOCourse') ?> (<a href="https://en.wikipedia.org/wiki/ISO_4217#Active_codes">ISO 4217</a>)</div><input name="secret1" value="<?php echo $Gateway[0]['secret_key_1'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=paypal
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=paypal" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'interkassa': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ISOCourse') ?> (<a href="https://en.wikipedia.org/wiki/ISO_4217#Active_codes">ISO 4217</a>)</div>
                                <select name="secret1">
                                    <option value="USD" <?php if ($Gateway[0]['secret_key_1'] == 'USD') print 'selected' ?>>USD</option>
                                    <option value="RUB" <?php if ($Gateway[0]['secret_key_1'] == 'RUB') print 'selected' ?>>RUB</option>
                                    <option value="UAH" <?php if ($Gateway[0]['secret_key_1'] == 'UAH') print 'selected' ?>>UAH</option>
                                </select>
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=interkassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=interkassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'robokassa': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #1</div><input name="secret1" value="<?php echo $Gateway[0]['secret_key_1'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #2</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway =robokassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway =robokassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                        <?php break;
                        case 'freekassa': ?>
                            <input type="hidden" name="gateway_edit" value="<?php echo $_GET['geteway_edit'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid" value="<?php echo $Gateway[0]['shop_id'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #1</div><input name="secret1" value="<?php echo $Gateway[0]['secret_key_1'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #2</div><input name="secret2" value="<?php echo $Gateway[0]['secret_key_2'] ?>">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=freekassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=freekassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="input-form">
                                <input class="border-checkbox" type="checkbox" name="status" id="status" <?php $Gateway[0]['status'] && print 'checked'; ?>>
                                <label class="border-checkbox-label" for="status"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ActGateways') ?></label>
                            </div>
                    <?php break;
                    endswitch ?>
                </form>
                <input class="btn" type="submit" form="gateway_edit" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Save') ?>">
                <button class="btn btn_delete" type="submit" form="gateway_delete" title="">
                    <svg viewBox="0 0 448 512">
                        <path d="M284.2 0C296.3 0 307.4 6.848 312.8 17.69L320 32H416C433.7 32 448 46.33 448 64C448 81.67 433.7 96 416 96H32C14.33 96 0 81.67 0 64C0 46.33 14.33 32 32 32H128L135.2 17.69C140.6 6.848 151.7 0 163.8 0H284.2zM31.1 128H416L394.8 466.1C393.2 492.3 372.3 512 346.9 512H101.1C75.75 512 54.77 492.3 53.19 466.1L31.1 128zM143 272.1L190.1 319.1L143 367C133.7 376.4 133.7 391.6 143 400.1C152.4 410.3 167.6 410.3 176.1 400.1L223.1 353.9L271 400.1C280.4 410.3 295.6 410.3 304.1 400.1C314.3 391.6 314.3 376.4 304.1 367L257.9 319.1L304.1 272.1C314.3 263.6 314.3 248.4 304.1 239C295.6 229.7 280.4 229.7 271 239L223.1 286.1L176.1 239C167.6 229.7 152.4 229.7 143 239C133.7 248.4 133.7 263.6 143 272.1V272.1z" />
                    </svg>
                </button>
                <form data-get="geteway_edit" id="gateway_delete" data-default="true" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="gateway_delete" value="<?php echo $Gateway[0]['id'] ?>">
                </form>
            </div>
        </div>
    </div>
<?php endif ?>
<?php if (!empty($_GET['gateway_add'])) : ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddGateways') ?> - <?php echo ucfirst($_GET['gateway_add']) ?></h5>
                <a class="module_setting close">
                    <svg data-del="delete" data-get="gateway_add" viewBox="0 0 320 512">
                        <path d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z"></path>
                    </svg>
                </a>
            </div>
            <div class="card-container module_block">
                <form id="gateway_add" data-default="true" data-get="gateway_add" enctype="multipart/form-data" method="post">
                    <?php switch ($_GET['gateway_add']):
                        case 'webmoney': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Purse') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=webmoney
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=webmoney" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'yandexmoney': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Purse') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?></div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=yandexmoney
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=yandexmoney" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'qiwi': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PublicKey') ?>:</div><input name="secret1">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=qiwi
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=qiwi" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'interkassa': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?>:</div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ISOCourse') ?> (<a href="https://en.wikipedia.org/wiki/ISO_4217#Active_codes">ISO 4217</a>)</div>
                                <select name="secret1">
                                    <option value="USD">USD</option>
                                    <option value="RUB">RUB</option>
                                    <option value="UAH">UAH</option>
                                </select>
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=interkassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=interkassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'robokassa': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #1</div><input name="secret1">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #2</div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=robokassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=robokassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'freekassa': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Indetificator') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #1</div><input name="secret1">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Password') ?> #2</div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=freekassa
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=freekassa" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'unitpay': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_PublicKey') ?></div><input name="secret1">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_SecretKey') ?></div><input name="secret2">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ResultUrl') ?></div>
                                <div class="no_uppercase_url">
                                    <?php echo $LK->https() . get_url(2) ?>?gateway=unitpay
                                    <svg data-clipboard-text="<?php echo $LK->https() . get_url(2) ?>?gateway=unitpay" class="copyurl" data-tippy-content="<?= $Translate->get_translate_phrase('_Copytext') ?>" data-tippy-placement="left" width="16" height="16" viewBox="0 0 512 512">
                                        <path d="M224 0c-35.3 0-64 28.7-64 64V288c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V64c0-35.3-28.7-64-64-64H224zM64 160c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H288c35.3 0 64-28.7 64-64V384H288v64H64V224h64V160H64z"></path>
                                    </svg>
                                </div>
                            </div>
                        <?php break;
                        case 'paypal': ?>
                            <input type="hidden" name="gateway" value="<?php echo $_GET['gateway_add'] ?>">
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_BusinessAccount') ?></div><input name="shopid">
                            </div>
                            <div class="input-form">
                                <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ISOCourse') ?> (<a href="https://en.wikipedia.org/wiki/ISO_4217#Active_codes">ISO 4217</a>)</div>
                                <input name="secret1" placeholder="USD">
                            </div>
                    <?php break;
                    endswitch ?>
                </form>
                <input class="btn" name="gateway_save" type="submit" form="gateway_add" value="<?php echo $Translate->get_translate_module_phrase('module_page_lk_impulse', '_AddGateways') ?>">
            </div>
        </div>
    </div>
<?php endif ?>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-bundle.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/js/anychart-base.min.js"></script>
<script src="https://cdn.anychart.com/releases/v8/themes/dark_earth.min.js"></script>
<script type="text/javascript">
    <?= $LK->LKChart() ?>
</script>