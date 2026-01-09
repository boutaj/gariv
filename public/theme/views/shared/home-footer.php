<?php
defined('KeniBoutaj') or exit();
/**
 * The template for displaying Home page content
 */
?>
<div class="container" id="footer">
    <hr>
    <div class="row text-center">
        <h6 style="text-transform:uppercase" class="text-start"><strong><?=e($this->siteSettings('title'));?></strong> - <?=e($this->siteSettings('fullname'));?></h6>

        <div class="col-md-4 col-sm-6 text-md-start">
            <h6>Carretera Málaga 26</h6>
            <h6>Edificio SOTOVILA - of. 1.07</h6>
            <h6>11203 Algeciras, ESPANA / Spain</h6>
            <h6>gariv.info@gariv.com</h6>
        </div>
        <div class="col-md-4 col-sm-6 text-md-start">
            <h6>Tel: +34-956639311</h6>
            <h6>Fax: +34-911413352</h6>
            <h6>www.gariv.com</h6>
            <h6>CIF : B 80113780</h6>
        </div>
        <div class="col-md-4 col-sm-12">
            <img src="<?= assets("icons/favicon/logo.png"); ?>" alt="" style="width: 120px">
        </div>
    </div>
</div>