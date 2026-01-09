<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div class="container" id="content">
    <div class="row">
        <div class="col-md-4 text-center d-flex algn-items-center flex-column">
            <img src="<?= assets("icons/favicon/logo.gif"); ?>" alt="" class="w-100 d-none d-md-block">
            <div class="content">
                <p><?=$this->lang('contact')['description'];?></p>
                <p><?=$this->lang('contact')['description2'];?></p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="container contact-section">
                <form action="<?= $data['route']->get('contact'); ?>" method="post">
                    <?= $this->message(); ?>
                    <div class="group">
                        <label for="name"><?=$this->lang('contact')['name'];?></label>
                        <input type="text" placeholder="<?=$this->lang('contact')['name'];?>..." id="name" name="name">
                    </div>
                    <div class="group">
                        <label for="company"><?=$this->lang('contact')['company'];?></label>
                        <input type="text" placeholder="<?=$this->lang('contact')['company'];?>..." id="company" name="company">
                    </div>
                    <div class="group">
                        <label for="email"><?=$this->lang('contact')['mail'];?></label>
                        <input type="text" placeholder="<?=$this->lang('contact')['mail'];?>..." id="email" name="email">
                    </div>
                    <div class="group">
                        <label for="verifbox"><?=$this->lang('contact')['verification'];?> : <img src="<?= $data['captcha']; ?>"></label>
                        <input type="text" placeholder="<?=$this->lang('contact')['verification-desc'];?>..." id="verifbox" name="verifbox" autocomplete="off">
                    </div>
                    <div class="group">
                        <label for="message"><?=$this->lang('contact')['message'];?></label>
                        <textarea name="message" id="message"></textarea>
                    </div>
                    <div class="group">
                        <input type="submit" value="<?=$this->lang('contact')['send'];?>">
                    </div>
                    <?= $this->token(); ?>
                </form>
            </div>
        </div>
    </div>
</div>