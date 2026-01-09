<?php

namespace KeniBoutaj\Libraries;

class Route
{
    public function __construct()
    {
        if (isset($_GET['url']))
        {
            $this->url = explode('/', rtrim($_GET['url'], '/'));
        }

        $this->siteUrl = URL_PATH;
    }

    public function is($request)
    {
        if($request == '/')
        {
            $request = '';
        }

        return $this->url[0] == $request;
    }

    public function languages($lang)
    {
        return $this->siteUrl . '/language/' .$lang;
    }

    public function get($parameter)
    {
        if($parameter == '/')
        {
            $parameter = '';
        }
        
        return $this->siteUrl . '/' . $parameter;
    }
}