<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<div class="header_page_cstom"><i class="fa-solid fa-scale-balanced"></i> <?= $Translate->get_translate_module_phrase('module_page_privacy','_privacy'); ?> KEYLON.SQUAD</div>
			</div>
			<div class="oferta_all_info">
				<div class="danger_info">
					<?= $Translate->get_translate_module_phrase('module_page_privacy','_Infoprivacy'); ?><br>
				</div>
				<div class="oferta_razdel">1. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava1privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava1/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">2. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava2privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava2/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">3. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava3privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava3/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">4. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava4privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava4/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">5. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava5privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava5/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">6. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava6privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava6/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">7. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava7privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava7/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="oferta_razdel">8. <?= $Translate->get_translate_module_phrase('module_page_privacy','_Glava8privacy'); ?></div>
				<?php $text = file_get_contents(MODULES . 'module_page_privacy/chapters/glava8/'.$_SESSION['language'].'.php');
                    $text = preg_replace("#(\N+)+#ui", '<div class="oferta_block"><div class="oferta_number">*</div><div class="oferta_content">$0</div></div>', $text);
					echo $text;
				?>
				<div class="footer_oferta">
					<div class="oferta_redaction"><i class="fa-solid fa-pen-to-square"></i> &nbsp<?= $Translate->get_translate_module_phrase('module_page_privacy','_Сhangedprivacy'); ?> 28.07.2023</div>
				</div>
			</div>
		</div>
	</div>
</div>