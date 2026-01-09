<?php

namespace KeniBoutaj\Controllers;

class About extends Controller
{

    public function index()
    {
        $data = [];

        $this->view->metadata['title'] = [$this->lang['about-page']];

        return ['content' => $this->view->render($data, 'about/content')];
    }
}