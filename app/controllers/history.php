<?php

namespace KeniBoutaj\Controllers;

class History extends Controller
{

    public function index()
    {
        $data = [];

        $this->view->metadata['title'] = [$this->lang['history-page']];

        return ['content' => $this->view->render($data, 'history/content')];
    }
}