<?php
defined('KeniBoutaj') OR exit();
/**
 * The template for displaying the footer section
 */
?>
<div class="container-fluid p-3" style="background:#ddd" id="footer">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-md-6 col-sm-12 text-md-start copy">
                <h6><?=sprintf($this->lang('copyright'), $data['year'], parse_url($data['route']->get('/'))['host']);?></h6>
            </div>
            <hr class="d-md-none">
            <div class="col-md-6 col-sm-12 text-end">
                <h6 class="fullname"><?=e($this->siteSettings('title'));?> <?=e($this->siteSettings('fullname'));?></h6>
                <h6>Carretera Málaga 26, Edificio SOTOVILA - of. 1.07, 11203 Algeciras | Cádiz (Spain)</h6>
                <h6>Tel: +34-956639311 Fax: +34-911413352 | gariv.info@gariv.com</h6>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="<?=assets("js/main.js");?>"></script>
</div>