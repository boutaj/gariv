<?php

namespace KeniBoutaj\Libraries;

class Captcha
{
    public function get()
    {
        $bgColor = 0xF4F4F4;
        $color   = 0x09F;

        $width = 200;
        $height = 30;

        $my_image = imagecreatetruecolor($width, $height);

        imagefill($my_image, 0, 0, $bgColor);

        // add noise
        for ($c = 0;$c < 40;$c++)
        {
            $x = rand(0, $width - 2);
            $y = rand(0, $height - 1);
            imagesetpixel($my_image, $x, $y, $color);
        }

        $x = rand(1, 10);
        $y = rand(1, 10);

        $rand_string = rand(0, 9);
        $rand_ascii = chr(rand(ord("A") , ord("Z")));
        $rand_string2 = rand(0, 99);
        $rand_caps = chr(rand(ord("A"), ord("Z")));

        $rand_i = $rand_string . $rand_ascii . $rand_string2 . $rand_caps;
        imagestring($my_image, 20, $x, $y, $rand_i, $color);

        setcookie('tntcon', (md5($rand_i) . 'a4xn'));

        ob_start();
        imagejpeg($my_image);
        imagedestroy($my_image);
        return "data:image/jpeg;base64," . base64_encode(ob_get_clean());
    }
}