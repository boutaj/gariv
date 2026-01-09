<?php

namespace KeniBoutaj\Controllers;

class ProductFlow extends Controller
{

    public function index()
    {
        $data = [];

        $this->view->metadata['title'] = [$this->lang['product-flow-page']];

        return ['content' => $this->view->render($data, 'product-flow/content')];
    }
}