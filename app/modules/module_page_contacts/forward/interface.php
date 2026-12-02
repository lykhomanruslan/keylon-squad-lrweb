<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<div class="header_page_cstom"><i class="fa-solid fa-scale-balanced"></i> <?= $Translate->get_translate_module_phrase('module_page_contacts','_contacts'); ?> KEYLON.SQUAD</div>
			</div>
			<div class="oferta_all_info">
				<div class="danger_info">
					<?= $Translate->get_translate_module_phrase('module_page_contacts','_Infocontacts'); ?><br>
				</div>
				<div class="oferta_razdel">1. <?= $Translate->get_translate_module_phrase('module_page_contacts','_Glava1contacts'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_contacts/chapters/glava1/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">2. <?= $Translate->get_translate_module_phrase('module_page_contacts','_Glava2contacts'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_contacts/chapters/glava2/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">3. <?= $Translate->get_translate_module_phrase('module_page_contacts','_Glava3contacts'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_contacts/chapters/glava3/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="footer_oferta">
					<div class="oferta_redaction"><i class="fa-solid fa-pen-to-square"></i> &nbsp<?= $Translate->get_translate_module_phrase('module_page_contacts','_Сhangedcontacts'); ?> 28.07.2023</div>
				</div>
			</div>
		</div>
	</div>
</div>