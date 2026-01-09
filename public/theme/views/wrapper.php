<?php
defined('KeniBoutaj') OR exit();
/**
 * The main template file
 * This file puts together the three main section of the software, header, content and footer
 */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title><?=e($this->docTitle())?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="<?=assets("icons/favicon/favicon.png");?>" rel="icon">

    <?php foreach(['lightbox', 'bootstrap.min', 'style'] as $style): ?>
        <link href="<?=assets("css/$style.css");?>" rel="stylesheet" type="text/css">
    <?php endforeach ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

    <?php foreach(['jquery', 'functions'] as $script): ?>
        <script type="text/javascript" src="<?=assets("js/$script.js");?>"></script>
    <?php endforeach ?>
</head>
<body>
    <div id="loading-bar"></div>

    <!--Aside Section -->
    <div id="blue"></div>
    <div id="text">
        <h3><?=e($this->siteSettings('title'));?></h3> - <?=sprintf($this->lang('aside_tagline'), $data['year'] - 1822, $data['year']);?>
    </div>
    <div id="green"></div>

    <!--Header Section -->
    <?=$data['header_view']?>

    <!--Content Section -->
    <?=$data['content_view']?>

    <!--Footer Section -->
    <?=$data['footer_view']?>

    <!-- Go to top button -->
    <button class="top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <?php foreach(['lightbox.min', 'bootstrap.bundle.min', 'sweetalert.min'] as $script): ?>
        <script type="text/javascript" src="<?=assets("js/$script.js");?>"></script>
    <?php endforeach ?>
</body>
</html>