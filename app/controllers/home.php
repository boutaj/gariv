<?php

namespace KeniBoutaj\Controllers;

use KeniBoutaj\Libraries\Route;

class Home extends Controller
{

    public function index()
    {
        $data = [
            'route' => new Route(),
            'year'  => Date('Y'),
        ];

        $this->view->metadata['title'] = [$this->lang['homepage']];

        return ['content' => $this->view->render($data, 'home/content')];
    }
}