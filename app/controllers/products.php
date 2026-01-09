<?php

namespace KeniBoutaj\Controllers;

class Products extends Controller
{

    public function index()
    {
        $data = [];

        $this->view->metadata['title'] = [$this->lang['products-page']];

        return ['content' => $this->view->render($data, 'products/content')];
    }
}