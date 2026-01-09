<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div class="container team" id="content">
    <img src="<?=assets('images/about/rohner_moritz.jpg');?>" alt="">
    <div class="desc">
        <span><?=$this->lang('team')['director'];?></span>
        <h3>Moritz Rohner <br> <a href="mailto:gariv.moritz@gariv.com">gariv.moritz@gariv.com</a></h3>
        <p><?=sprintf($this->lang('team')['description'], $this->siteSettings('title'));?></p>
        <p><?=sprintf($this->lang('team')['description2'], $this->siteSettings('title'));?></p>
    </div>
</div>