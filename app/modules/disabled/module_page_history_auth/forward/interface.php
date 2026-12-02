<div class="row">
	<div class="col-md-12 profile_gap">
		<div class="profile_block_titles">
			<div class="profile_block_content_title">
				<svg viewBox="0 0 640 512">
					<path d="M352 128c0 70.7-57.3 128-128 128s-128-57.3-128-128S153.3 0 224 0s128 57.3 128 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM609.3 512H471.4c5.4-9.4 8.6-20.3 8.6-32v-8c0-60.7-27.1-115.2-69.8-151.8c2.4-.1 4.7-.2 7.1-.2h61.4C567.8 320 640 392.2 640 481.3c0 17-13.8 30.7-30.7 30.7zM432 256c-31 0-59-12.6-79.3-32.9C372.4 196.5 384 163.6 384 128c0-26.8-6.6-52.1-18.3-74.3C384.3 40.1 407.2 32 432 32c61.9 0 112 50.1 112 112s-50.1 112-112 112z" />
				</svg>
				Пользователи сайта (<?php echo ( $sz = sizeof( $historycount ) )?>)
			</div>
		</div>
		<div class="profile_block_content_friends">
			<div class="profile_block_stats">
				<div class="profile_block_scroll scroll">
					<div class="profile_friends_wrap">
                        <?php if(!empty($historylist)):?>
    	                    <?php foreach ($historylist as $key):?>
                                <?php $key64 = con_steam32to64( $key['user'] );?>
                                <?php $General->get_js_relevance_avatar( $General->arr_general['only_steam_64'] === 1 ? con_steam32to64( $key['user'] ) : $key['user'] )?>
								<div onclick="window.open('<?= $General->arr_general['site'] ?>profiles/<?= $key['user']; ?>/?search=1');" class="profile_friend_block">
									<div class="profile_friend_avatar" href="<?= $General->arr_general['site'] ?>profiles/<?= $key['user']; ?>/?search=1">
										<div class="profile_friend_avatar_profile" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_profiles', '_GoToDemo'); ?>" data-tippy-placement="right">
											<svg viewBox="0 0 576 512">
												<path d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm80 256h64c44.2 0 80 35.8 80 80c0 8.8-7.2 16-16 16H80c-8.8 0-16-7.2-16-16c0-44.2 35.8-80 80-80zm96-96c0 35.3-28.7 64-64 64s-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64zm128-32H496c8.8 0 16 7.2 16 16s-7.2 16-16 16H368c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64H496c8.8 0 16 7.2 16 16s-7.2 16-16 16H368c-8.8 0-16-7.2-16-16s7.2-16 16-16zm0 64H496c8.8 0 16 7.2 16 16s-7.2 16-16 16H368c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
											</svg>
										</div>
										<?php $General->get_js_relevance_avatar($key64, 1 )?>
										<img id="<?=$key64; ?>" src="<?php if ($General->arr_general['avatars'] == 1) {
																						echo $General->getAvatar($key64, 1);
																					} elseif ($General->arr_general['avatars'] == 1) {
																						echo 'storage/cache/img/avatars_random/' . rand(1, 30) . '_xs.jpg';
																					} ?>" alt="">
									</div>
									<div class="profile_friend_info">
										<div class="profile_friend_name">
											<span><?= $General->checkName($key64) ?></span>
										</div>
                                        <b class="last-seen">
    							            <?php if ((time() - strtotime($key['time'])) < 300): ?>
    								            <div id="online_player" class="online">Сейчас на сайте</div>
    							            <?php else:?>
    								            Был(а) <?php $date = strtotime($key['time']); echo $General->showDate( $date );?>
    							            <?php endif; ?>
    						            </b>
									</div>
								</div>
                            <?php endforeach;?>
                        <?php endif; ?>
					</div>
				</div>
			</div>
		</div>
        <?php if ($page_max_history != 1) : ?>
    <div class="pagination">
        <?php if ($page_history != 1) { ?>
            <a href="<?= set_url_section(get_url(2), 'num', $page_history != 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_TotheBegin') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 448 512">
                    <path d="M77.25 256l169.4-169.4c12.5-12.5 12.5-32.75 0-45.25s-32.75-12.5-45.25 0l-192 192c-12.5 12.5-12.5 32.75 0 45.25l192 192C207.6 476.9 215.8 480 224 480s16.38-3.125 22.62-9.375c12.5-12.5 12.5-32.75 0-45.25L77.25 256zM269.3 256l169.4-169.4c12.5-12.5 12.5-32.75 0-45.25s-32.75-12.5-45.25 0l-192 192c-12.5 12.5-12.5 32.75 0 45.25l192 192C399.6 476.9 407.8 480 416 480s16.38-3.125 22.62-9.375c12.5-12.5 12.5-32.75 0-45.25L269.3 256z" />
                </svg>
            </a>
        <?php } ?>
        <?php if ($page_history != 1) { ?>
            <a href="<?= set_url_section(get_url(2), 'num', $page_history - 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_Back') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 384 512">
                    <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 278.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                </svg>
            </a>
        <?php } ?>
        <a href="<?= set_url_section(get_url(2), 'num', $page_history) ?>" class="button_pagination current active"><?= $page_history ?></a>
        <?php for ($v = $page_history; $v < min($page_history + 3, $page_max_history); $v++) { ?>
            <a href="<?= set_url_section(get_url(2), 'num', $v + 1) ?>" class="button_pagination current "><?= $v + 1 ?></a>
        <?php } ?>
        <?php if ($page_history != $page_max_history) { ?>
            <a href="<?= set_url_section(get_url(2), 'num', $page_history + 1) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_Forward') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 384 512">
                    <path d="M342.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L274.7 256 105.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                </svg>
            </a>
        <?php } ?>
        <?php if ($page_history = $page_max_history) { ?>
            <a href="<?= set_url_section(get_url(2), 'num', $page_max_history) ?>" class="button_pagination current " data-tippy-content="<?= $Translate->get_translate_phrase('_IntheEnd') ?>" data-tippy-placement="bottom">
                <svg viewBox="0 0 448 512">
                    <path d="M246.6 233.4l-192-192c-12.5-12.5-32.75-12.5-45.25 0s-12.5 32.75 0 45.25L178.8 256l-169.4 169.4c-12.5 12.5-12.5 32.75 0 45.25C15.63 476.9 23.81 480 32 480s16.38-3.125 22.62-9.375l192-192C259.1 266.1 259.1 245.9 246.6 233.4zM438.6 233.4l-192-192c-12.5-12.5-32.75-12.5-45.25 0s-12.5 32.75 0 45.25L370.8 256l-169.4 169.4c-12.5 12.5-12.5 32.75 0 45.25C207.6 476.9 215.8 480 224 480s16.38-3.125 22.62-9.375l192-192C451.1 266.1 451.1 245.9 438.6 233.4z" />
                </svg>
            </a>
        <?php } ?>
    </div>
<?php endif; ?>
	</div>
</div>