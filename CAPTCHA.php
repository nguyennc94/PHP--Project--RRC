<?php

session_start(); 
header ('Content-Type: image/png');
$str = "osfd1gsdf51g213g51sfd3g51sg38sg35w1g3r51g3a5er13gg3f21g3er513es513es1";
$random_str = str_shuffle($str); 
$captcha = substr($random_str, 0, 6); 
   
// The capcha will be stored 
// for the session 
$_SESSION["captcha"] = $captcha;   
   



$im = @imagecreatetruecolor(70, 40)
      or die('Cannot Initialize new GD image stream');
$text_color = imagecolorallocate($im, 0xFF, 0xFF, 0xFF);
imagestring($im, 16, 5, 5, $captcha, $text_color);
imagepng($im);
imagedestroy($im);
?>


