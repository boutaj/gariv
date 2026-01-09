<?php

namespace KeniBoutaj\Controllers;

class Team extends Controller
{

    public function index()
    {
        $data = [];

        $this->view->metadata['title'] = [$this->lang['team-page']];

        return ['content' => $this->view->render($data, 'team/content')];
    }
}