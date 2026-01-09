<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div id="content">
    <div class="container">
        <div class="gariv-market">
            <div class="container">
                <div class="text text-center">
                    <h4><?=$this->lang('about')['our-mission'];?></h4>
                    <p><?=$this->lang('about')['mission-desc'];?></p>
                </div>
            </div>
        </div>
        <div class="why">
            <h1><?=sprintf($this->lang('about')['why'], "<span>{$this->siteSettings('title')}</span>");?></h1>
            <p><?=$this->lang('about')['why-desc'];?></p>
            <p><?=$this->lang('about')['why-desc2'];?></p>
            <div class="container">
                <div class="row">
                    <div class="col-md-2 col-sm-4">
                        <div class="fts">
                            <p><?=$this->lang('about')['live-controls'];?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 features">
                        <div class="fts">
                            <p><?=$this->lang('about')['specifications'];?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 features">
                        <div class="fts">
                            <p><?=$this->lang('about')['laboratory-tests'];?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 features">
                        <div class="fts">
                            <p><?=$this->lang('about')['certificates'];?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 features">
                        <div class="fts">
                            <p><?=$this->lang('about')['traceability'];?></p>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-4 features">
                        <div class="fts">
                            <p><?=$this->lang('about')['eco-transport'];?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-6"></div>
            <div class="col-6 text-end d-none d-md-block">
                <img src="<?= assets("icons/favicon/logo.png"); ?>" alt="">
            </div>
        </div>
    </div>
</div>
