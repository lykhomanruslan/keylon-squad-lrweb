<?php $sliders = require MODULES . 'module_block_main_banner_slider/settings.php'; ?>
<div class="row">
    <div class="col-md-12">
        <div class="bslider">
            <?php foreach ($sliders['slides'] as $key) : ?>
                <div class="block_bslider">
                    <div class="background_shadow"></div>
                    <img style="height: <?= $sliders['height_slide'] ?>px;" src="/app/modules/module_block_main_banner_slider/assets/img/<?= $key['img'] ?>" alt="">
                    <div class="left_info">
                        <div class="tite_slide">
                            <?= $key['title'] ?>
                        </div>
                        <div class="description_slide">
                            <?= $key['description'] ?>
                        </div>
                    </div>
                    <?php if (!empty($key['button_url'])) : ?>
                        <div class="button_right_<?= $sliders['button_form'] ?>" onclick="window.open('<?= $key['button_url'] ?>','_blank')">
                            <?= $key['button_text'] ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>