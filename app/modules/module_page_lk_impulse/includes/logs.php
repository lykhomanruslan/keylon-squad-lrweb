<?php if (!isset($_SESSION['user_admin']) || IN_LR != true) {
	header('Location: ' . $General->arr_general['site']);
	exit;
}; ?>
<div class="col-md-2">
	<div class="card">
		<div class="card-header no_pdb">
			<h5 class="badge"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LogList'); ?></h5>
			<form id="clean_logs" data-default="true" enctype="multipart/form-data" method="post"><input type="hidden" name="clean_logs">
				<button form="clean_logs" name="clean_logs" class="btn w100 btn_fix" type="submit" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_ClearCurrent'); ?>">
					<svg viewBox="0 0 448 512">
						<path d="M284.2 0C296.3 0 307.4 6.848 312.8 17.69L320 32H416C433.7 32 448 46.33 448 64C448 81.67 433.7 96 416 96H32C14.33 96 0 81.67 0 64C0 46.33 14.33 32 32 32H128L135.2 17.69C140.6 6.848 151.7 0 163.8 0H284.2zM31.1 128H416L394.8 466.1C393.2 492.3 372.3 512 346.9 512H101.1C75.75 512 54.77 492.3 53.19 466.1L31.1 128zM143 272.1L190.1 319.1L143 367C133.7 376.4 133.7 391.6 143 400.1C152.4 410.3 167.6 410.3 176.1 400.1L223.1 353.9L271 400.1C280.4 410.3 295.6 410.3 304.1 400.1C314.3 391.6 314.3 376.4 304.1 367L257.9 319.1L304.1 272.1C314.3 263.6 314.3 248.4 304.1 239C295.6 229.7 280.4 229.7 271 239L223.1 286.1L176.1 239C167.6 229.7 152.4 229.7 143 239C133.7 248.4 133.7 263.6 143 272.1V272.1z" />
					</svg>
					<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Clear'); ?>
				</button>
			</form>
		</div>
		<div class="card-container">
			<div class="lk_logs_wrap scroll">
				<?php foreach ($LK->LkLogs() as $log) : ?>
					<div class="lk_log_block"><a href="<?= set_url_section(get_url(2), 'log', $log['log_name']) ?>"><?= $log['log_name'] ?></a>
						<form id="log_delete" class="float-right" data-default="true" enctype="multipart/form-data" method="post">
							<input type="hidden" name="log_delete" value="<?= $log['log_name'] ?>">
							<button form="log_delete" name="log_delete" class="btn_lk_log" type="submit" data-tippy-content="<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_Clear'); ?>">
								<svg viewBox="0 0 448 512">
									<path d="M284.2 0C296.3 0 307.4 6.848 312.8 17.69L320 32H416C433.7 32 448 46.33 448 64C448 81.67 433.7 96 416 96H32C14.33 96 0 81.67 0 64C0 46.33 14.33 32 32 32H128L135.2 17.69C140.6 6.848 151.7 0 163.8 0H284.2zM31.1 128H416L394.8 466.1C393.2 492.3 372.3 512 346.9 512H101.1C75.75 512 54.77 492.3 53.19 466.1L31.1 128zM143 272.1L190.1 319.1L143 367C133.7 376.4 133.7 391.6 143 400.1C152.4 410.3 167.6 410.3 176.1 400.1L223.1 353.9L271 400.1C280.4 410.3 295.6 410.3 304.1 400.1C314.3 391.6 314.3 376.4 304.1 367L257.9 319.1L304.1 272.1C314.3 263.6 314.3 248.4 304.1 239C295.6 229.7 280.4 229.7 271 239L223.1 286.1L176.1 239C167.6 229.7 152.4 229.7 143 239C133.7 248.4 133.7 263.6 143 272.1V272.1z" />
								</svg>
							</button>
						</form>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
<?php if (!empty($_GET['log'])) : ?>
	<div class="col-md-10">
		<div class="card">
			<div class="card-header">
				<h5 class="badge"><?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LogContent'); ?></h5>
			</div>
			<div class="card-container">
				<div class="log_content scroll">
					<?php foreach ($LK->LkLogContent($_GET['log']) as $key) : ?>
						<div class="log_content_text"><?= $key['log_name'] . $key['log_time'] . LangValReplace($Translate->get_translate_module_phrase('module_page_lk_impulse', $key['log_content']), json_decode(str_replace('[]', '', $key['log_value']), true)); ?></div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="card-container">
				<form id="log_download" class="" enctype="multipart/form-data" method="post">
					<input type="hidden" name="log_download" value="<?= $_GET['log'] ?>">
					<button class="btn w100 btn_fix" type="submit" form="log_download">
						<?= $Translate->get_translate_module_phrase('module_page_lk_impulse', '_LogDownload'); ?>
						<svg viewBox="0 0 512 512">
							<path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32V274.7l-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7V32zM64 352c-35.3 0-64 28.7-64 64v32c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V416c0-35.3-28.7-64-64-64H346.5l-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352H64zM432 456c-13.3 0-24-10.7-24-24s10.7-24 24-24s24 10.7 24 24s-10.7 24-24 24z" />
						</svg>
					</button>
				</form>
			</div>
		</div>
	</div>
<?php endif; ?>