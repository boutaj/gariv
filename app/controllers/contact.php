<?php

namespace KeniBoutaj\Controllers;

use KeniBoutaj\Libraries\Route;
use KeniBoutaj\Libraries\Captcha;
use KeniBoutaj\Libraries\Session;

class Contact extends Controller
{

    protected $token_id, $header, $captcha, $route, $name, $company, $email, $verifbox, $message, $session, $mailMessage, $topic, $sendMessage;

    public function index()
    {
        $this->captcha   = new Captcha();
        $this->session   = new Session();
        $this->route     = new Route();

        // Data
        $this->name = (isset($_POST['name']) && $_POST['name'] != '') ? e($_POST['name']) : '';
        $this->company = (isset($_POST['company']) && $_POST['company'] != '') ? e($_POST['company']) : '';
        $this->email = (isset($_POST['email']) && $_POST['email'] != '') ? e($_POST['email']) : '';
        $this->verifbox = (isset($_POST['verifbox']) && $_POST['verifbox'] != '') ? e($_POST['verifbox']) : '';
        $this->message = (isset($_POST['message']) && $_POST['message'] != '') ? e($_POST['message']) : '';
        $this->token_id  = (isset($_POST['token_id']) && $_POST['token_id'] != '') ? e($_POST["token_id"]) : '';

        if((!is_empty($this->token_id)) && ($this->token_id == $this->session->get('token_id')))
        {
            if (!is_empty($this->name) && !is_empty($this->email) && !is_empty($this->message) && !is_empty($this->verifbox))
            {
                if(md5($this->verifbox) . 'a4xn' == $_COOKIE['tntcon'])
                {
                    if(filter_var($this->email, FILTER_VALIDATE_EMAIL) !== false)
                    {

                        $this->header = 'From: ' . $this->email . " \r\n";
                        $this->header .= "X-Mailer: PHP/" . phpversion() . " \r\n";
                        $this->header .= "Mime-Version: 1.0 \r\n";
                        $this->header .= "Content-Type: text/plain";

                        $this->sendMessage = "Este mensaje fue enviado por: " . $this->name . ", de la Empresa: " . $this->company . " \r\n";
                        $this->sendMessage .= "Su e-mail es: " . $this->email . " \r\n";
                        $this->sendMessage .= "Mensaje: " . $this->message . " \r\n";
                        $this->sendMessage .= "Enviado el " . date('d/m/Y', time());

                        $this->mailMessage = 'gariv.info@gariv.com';
                        $this->topic = 'Contacto desde www.gariv.com';

                        mail($this->mailMessage, $this->topic, utf8_decode($this->sendMessage), $this->header);

                        $_SESSION['message'][] = ['success', $this->lang['contact']['post-success']];
                        redirect('contact');
                    }
                    else
                    {
                        $_SESSION['message'][] = ['error', $this->lang['contact']['invalid-email']];
                        redirect('contact');
                    }
                }
                else
                {
                    $_SESSION['message'][] = ['error', $this->lang['contact']['invalid-captcha']];
                    redirect('contact');
                }
            }
            else
            {
                $_SESSION['message'][] = ['error', $this->lang['contact']['all-required']];
                redirect('contact');
            }
        }

        $data = [
            'route' => $this->route,
            'captcha' => $this->captcha->get(),
        ];

        $this->view->metadata['title'] = [$this->lang['contact-page']];

        return ['content' => $this->view->render($data, 'contact/content')];
    }
}
