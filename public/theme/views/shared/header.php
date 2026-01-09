<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying the header section
 */
?>
<div id="header">
    <!--Navbar Section -->
    <div class="container">
        <nav class="navbar navbar-light navbar-expand-lg">
            <div class="container-fluid">
                <a class="navbar-brand text-center d-none d-lg-block" href="<?=$data['route']->get('/');?>">
                    <div class="gariv-brand">
                        <?=$this->lang('celebrating');?> <br> <span> <?=sprintf($this->lang('c_years'), $data['year'] - 1822);?></span>
                    </div>
                </a>
                <a class="navbar-brand d-lg-none" href="<?=$data['route']->get('/');?>">
                    <img src="<?=assets("icons/favicon/logo.png");?>" alt="Gariv">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#garivNav" aria-controls="garivNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="garivNav" aria-labelledby="garivNavLabel">
                    <div class="offcanvas-header">
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav justify-content-center align-items-center flex-grow-1 pe-3">
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('/'));?>" aria-current="page" href="<?=$data['route']->get('/');?>"><?=$this->lang('homepage');?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('history'));?>" aria-current="page" href="<?=$data['route']->get('history');?>"><?=$this->lang('history-page');?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('about'));?>" aria-current="page" href="<?=$data['route']->get('about');?>"><?=$this->lang('about-page');?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('products'));?>" aria-current="page" href="<?=$data['route']->get('products');?>"><?=$this->lang('products-page');?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('team'));?>" aria-current="page" href="<?=$data['route']->get('team');?>"><?=$this->lang('team-page');?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?=active($data['route']->is('productFlow'));?>" aria-current="page" href="<?=$data['route']->get('productFlow');?>"><?=$this->lang('product-flow-page');?></a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" data-nd="false" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?=$this->lang('languages');?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="<?=$data['route']->languages('english');?>">
                                            <img src="<?=assets("icons/languages/united-kingdom.png");?>" alt="<?=$this->lang('english');?>"> <?=$this->lang('english');?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?=$data['route']->languages('español');?>">
                                            <img src="<?=assets("icons/languages/spain.png");?>" alt="<?=$this->lang('spanish');?>"> <?=$this->lang('spanish');?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?=$data['route']->languages('deutsch');?>">
                                            <img src="<?=assets("icons/languages/germany.png");?>" alt="<?=$this->lang('german');?>"> <?=$this->lang('german');?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?=$data['route']->languages('français');?>">
                                            <img src="<?=assets("icons/languages/france.png");?>" alt="<?=$this->lang('french');?>"> <?=$this->lang('french');?>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="<?=$data['route']->languages('português');?>">
                                            <img src="<?=assets("icons/languages/portugal.png");?>" alt="<?=$this->lang('portuguese');?>"> <?=$this->lang('portuguese');?>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="<?=$data['route']->get('contact'); ?>" class="nav-link contact" aria-current="page"><?=$this->lang('contact-page');?></a>
                            </li>
                        </ul>
                        <ul class="navbar-nav">
                            <li class="nav-item d-none d-md-block">
                                <a href="<?=assets("images/home/qr-code.png");?>" data-lightbox="image-1" data-title="<?=$this->lang('scan');?>" data-nd="false">
                                    <img src="<?=assets("images/home/qr-code.png");?>" alt="" style="width: 70px;position:absolute;cursor:pointer">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>