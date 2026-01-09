<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div class="container" id="content">
    <div class="gariv-products" id="products">
        <h1><?=$this->lang('products')['our-products'];?></h1>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/beef.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['beef'];?></h6>
                        <p><?=vsprintf($this->lang('products')['beef-desc'], array_fill(0, 4, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/lamb.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['lamb-muttion'];?></h6>
                        <p><?=vsprintf($this->lang('products')['lamb-muttion-desc'], array_fill(0, 4, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/chicken.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['chicken'];?></h6>
                        <p><?=vsprintf($this->lang('products')['chicken-desc'], array_fill(0, 4, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/pork.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['pork'];?></h6>
                        <p><?=vsprintf($this->lang('products')['pork-desc'], array_fill(0, 3, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/sausage.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['sausage-casings'];?></h6>
                        <p><?=vsprintf($this->lang('products')['sausage-casings-desc'], array_fill(0, 4, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/fish.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['fish-shellflish'];?></h6>
                        <p><?=vsprintf($this->lang('products')['fish-shellflish-desc'], array_fill(0, 5, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/oil.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['oil'];?></h6>
                        <p><?=vsprintf($this->lang('products')['oil-desc'], array_fill(0, 2, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/milk.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['mlik-products'];?></h6>
                        <p><?=vsprintf($this->lang('products')['milk-desc'], array_fill(0, 3, '<br>'));?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="products">
                        <div class="icon" style="background-image:url('<?=assets('images/products/dry.jpg');?>')"></div>
                        <h6><?=$this->lang('products')['dry-products'];?></h6>
                        <p><?=vsprintf($this->lang('products')['dry-desc'], array_fill(0, 3, '<br>'));?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>