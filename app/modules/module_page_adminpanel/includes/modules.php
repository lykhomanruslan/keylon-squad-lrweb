<?php !isset($_SESSION['user_admin']) && get_iframe('013', 'Доступ закрыт') ?>
<div class="col-md-8">
    <div class="card">
        <div class="card-header">
            <div class="flex_adm">
                <div class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Module_loading') ?></div>
                <div class="select-panel">
                    <select onChange="window.location.href=this.value">
                        <option style="display:none" value="" disabled selected><?php echo get_section('module_page', 'home') == 'sidebar' ? ' ' : $Translate->get_translate_module_phrase('module_page_adminpanel', '_Page') . ':' ?> <?php echo get_section('module_page', 'home') ?></option>
                        <?php for ($i = 0; $i < $Modules->arr_module_init_page_count; $i++) {
                            $id_module = array_keys($Modules->arr_module_init['page'])[$i] ?>
                            <option value="<?php echo set_url_section(get_url(2), 'module_page', $id_module) ?>">
                                <a href="<?php echo set_url_section(get_url(2), 'module_page', $id_module) ?>"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Page') ?>: <?php echo $id_module ?></a>
                            </option>
                        <?php } ?>
                        <option value="<?php echo set_url_section(get_url(2), 'module_page', 'sidebar') ?>">
                            <a href="<?php echo set_url_section(get_url(2), 'module_page', 'sidebar') ?>">sidebar</a>
                        </option>
                    </select>
                </div>
                <div class="select-panel">
                    <select onChange="window.location.href=this.value">
                        <option style="display:none" value="" disabled selected><?php echo get_section('module_interface_adjacent', 'afternavbar') ?></option>
                        <option value="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afternavbar') ?>"><a href="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afternavbar') ?>">afternavbar</a></option>
                        <option value="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afterhead') ?>"><a href="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afterhead') ?>">afterhead</a></option>
                        <option value="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'inbodyend') ?>"><a href="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'inbodyend') ?>">inbodyend</a></option>
                        <option value="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afterbody') ?>"><a href="<?php echo set_url_section(get_url(2), 'module_interface_adjacent', 'afterbody') ?>">afterbody</a></option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-container">
            <?php if (get_section('module_page', 'home') != '') : ?>
                <div class="dd" id="nestable">
                    <ol class="dd-list">
                        <?php
                        if (get_section('module_page', 'home') == 'sidebar') :
                            $c_m_p = sizeof($Modules->arr_module_init['sidebar']);
                        else :
                            $c_m_p = sizeof($Modules->arr_module_init['page'][get_section('module_page', 'home')]['interface'][get_section('module_interface_adjacent', 'afternavbar')]);
                        endif;
                        for ($i = 0; $i < $c_m_p; $i++) {
                            if (get_section('module_page', 'home') == 'sidebar') :
                                $data_id = $Modules->arr_module_init['sidebar'][$i];
                                $data_title = $Modules->array_modules[$Modules->arr_module_init['sidebar'][$i]]['title'];
                            else :
                                $data_id =  $Modules->arr_module_init['page'][get_section('module_page', 'home')]['interface'][get_section('module_interface_adjacent', 'afternavbar')][$i];
                                $data_title = $Modules->array_modules[$Modules->arr_module_init['page'][get_section('module_page', 'home')]['interface'][get_section('module_interface_adjacent', 'afternavbar')][$i]]['title'];
                            endif ?>
                            <li class="dd-item" data-id="<?php echo $data_id ?>">
                                <a class="module_setting" href="<?php echo $General->arr_general['site'] ?>adminpanel/?section=modules&options=<?php echo $data_id ?>">
                                    <svg viewBox="0 0 512 512">
                                        <path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.8 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z"></path>
                                    </svg>
                                </a>
                                <div class="dd-handle"><?php echo $data_title ?></div>
                            </li>
                        <?php } ?>
                    </ol>
                    <input type="hidden" id="nestable-output">
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<div class="col-md-4">
    <div class="card">
        <div class="card-header">
            <div class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Options') ?></div>
        </div>
        <div class="card-container adm_block">
            <div>
                <form enctype="multipart/form-data" method="post">
                    <input class="btn w100" type="submit" name="clear_cache_modules" Value="<?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Refresh_cache_modules') ?>">
                </form>
            </div>
            <div>
                <form enctype="multipart/form-data" method="post">
                    <input class="btn w100" type="submit" name="clear_translator_cache" Value="<?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Refresh_cache_translations') ?>">
                </form>
            </div>
            <div>
                <form enctype="multipart/form-data" method="post">
                    <input class="btn w100" type="submit" name="clear_modules_initialization" Value="<?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Update_list_modules') ?>">
                </form>
            </div>
            <div>
                <form enctype="multipart/form-data" method="post">
                    <input class="btn w100" type="submit" name="clear_templates_cache" Value="Очистить кеш шаблонов">
                </form>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($_GET['options'])) : ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="badge"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Mset') ?> <?php echo $Modules->array_modules[$_GET['options']]['title'] ?></h5>
            </div>
            <form enctype="multipart/form-data" method="post">
                <div class="card-container module_block">
                    <div class="info_form info_form_left">
                        <div class="info_form_line"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MAuth') ?></div>
                        <div class="info_form_line_value"><?php echo $Modules->array_modules[$_GET['options']]['author'] ?></div>
                    </div>
                    <div class="info_form info_form_right">
                        <div class="info_form_line"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MKer') ?></div>
                        <div class="info_form_line_value"><?php echo $Modules->array_modules[$_GET['options']]['required']['core'] ?></div>
                    </div>
                    <div class="info_form info_form_left">
                        <div class="info_form_line"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MVer') ?></div>
                        <div class="info_form_line_value"><?php echo $Modules->array_modules[$_GET['options']]['version'] ?></div>
                    </div>
                    <div class="info_form info_form_right">
                        <div class="info_form_line"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MPHP') ?></div>
                        <div class="info_form_line_value"><?php echo $Modules->array_modules[$_GET['options']]['required']['php'] ?></div>
                    </div>
                    <div class="info_form">
                        <div class="info_form_line"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MDesc') ?></div>
                        <div class="info_form_line_value"><?php echo $Modules->array_modules[$_GET['options']]['info'] ?></div>
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MActive') ?></div>
                        <input name="module_page" value="<?php echo $Modules->array_modules[$_GET['options']]['page'] ?>">
                    </div>
                    <div class="input-form">
                        <input class="border-checkbox" type="checkbox" name="module_offon" id="module_offon" <?php $Modules->array_modules[$_GET['options']]['setting']['status'] == 1 && print 'checked'; ?>>
                        <label class="border-checkbox-label" for="module_offon"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MOnoff') ?></label>
                    </div>
                    <div class="input-form">
                        <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MMode') ?></div>
                        <select name="module_type">
                            <option style="display:none" value="<?php echo (int) $Modules->array_modules[$_GET['options']]['setting']['type'] ?>"><?php echo (int) $Modules->array_modules[$_GET['options']]['setting']['type'] ?></option>
                            <?php for ($ia = 0, $cia = sizeof($_cia = explode(";", $Modules->array_modules[$_GET['options']]['setting']['available_types'])); $ia < $cia; $ia++) : ?>
                                <option value="<?php echo $_cia[$ia] ?>"><?php echo $_cia[$ia] ?></option>
                            <?php endfor ?>
                        </select>
                    </div>
                    <?php if (array_key_exists('interface', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_interface" id="module_interface" <?php $Modules->array_modules[$_GET['options']]['setting']['interface'] == 1 && print 'checked'; ?>>
                            <label class="border-checkbox-label" for="module_interface"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MInterface') ?></label>
                        </div>
                    <?php endif;
                    if (array_key_exists('data', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_data" id="module_data" <?php $Modules->array_modules[$_GET['options']]['setting']['data'] == 1 && print 'checked'; ?>>
                            <label class="border-checkbox-label" for="module_data"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MI') ?></label>
                        </div>
                    <?php endif;
                    if (array_key_exists('data_always', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_data_always" id="module_data_always" <?php $Modules->array_modules[$_GET['options']]['setting']['data_always'] == 1 && print 'checked'; ?>>
                            <label class="border-checkbox-label" for="module_data_always"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MAP') ?></label>
                        </div>
                    <?php endif;
                    if (array_key_exists('cache_enable', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_cache_enable" id="module_cache_enable" <?php $Modules->array_modules[$_GET['options']]['setting']['cache_enable'] == 1 && print 'checked'; ?>>
                            <label class="border-checkbox-label" for="module_cache_enable"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MCache') ?></label>
                        </div>
                        <div class="input-form">
                            <div class="input_text"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MCT') ?></div><input name="module_cache_time" value="<?php echo $Modules->array_modules[$_GET['options']]['setting']['cache_time'] ?>">
                        </div>
                    <?php endif;
                    if (array_key_exists('translation', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_translation" id="module_translation" <?php $Modules->array_modules[$_GET['options']]['setting']['translation'] == 1 && print 'checked'; ?>>
                            <label class="border-checkbox-label" for="module_translation"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MTR') ?></label>
                        </div>
                    <?php endif;
                    if (array_key_exists('css', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_css" id="module_css" <?php $Modules->array_modules[$_GET['options']]['setting']['css'] == 1 && print 'checked' ?>>
                            <label class="border-checkbox-label" for="module_css"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MCSS') ?></label>
                        </div>
                    <?php endif;
                    if (array_key_exists('js', $Modules->array_modules[$_GET['options']]['setting'])) : ?>
                        <div class="input-form">
                            <input class="border-checkbox" type="checkbox" name="module_js" id="module_js" <?php $Modules->array_modules[$_GET['options']]['setting']['js'] == 1 && print 'checked' ?>>
                            <label class="border-checkbox-label" for="module_js"><?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_MJS') ?></label>
                        </div>
                    <?php endif ?>
                </div>
                <div class="adm_save">
                    <input class="btn w100" name="module_save" type="submit" value="<?php echo $Translate->get_translate_module_phrase('module_page_adminpanel', '_Save') ?>">
                </div>
            </form>
        </div>
    </div>
<?php endif ?>