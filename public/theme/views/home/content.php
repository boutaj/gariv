<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div class="bg-hero" id="content">
    <div class="container">
        <div class="gariv-wlc" data-aos="fade-right" data-aos-duration="3000">
            <h6><?=sprintf($this->lang('home')['welcome'], "<strong>{$this->siteSettings('title')}</strong>"); ?></h6>
            <h3><?=sprintf($this->lang('home')['celebrating'], $data['year'] - 1822); ?></h3>
            <p class="px-3"><?=sprintf($this->lang('home')['description'], $this->siteSettings('title'), $data['year'] - 1822); ?></p>
            <a href="<?=$data['route']->get('contact'); ?>" class="contact"><?= $this->lang('contact-page'); ?></a>
            <a href="<?=assets("images/home/qr-code.png"); ?>" data-lightbox="image-2" data-title="<?= $this->lang('scan'); ?>">
                <img src="<?=assets("images/home/qr-code.png"); ?>" alt="" style="margin: 0 10px;width: 70px;cursor:pointer">
            </a>
        </div>
        <div class="gariv-img d-none d-lg-block" data-aos="fade-left" data-aos-duration="3000">
            <img src="<?=assets("images/home/picture.jpg"); ?>" alt="">
        </div>
    </div>
</div>