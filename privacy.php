<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar'; $title=$lang==='en'?'Privacy Policy':'سياسة الخصوصية'; $description=$lang==='en'?'This page explains how ArabNT handles data and privacy.':'نوضح في هذه الصفحة طريقة التعامل مع البيانات والخصوصية في عرب نت.';
$seo=arbnt_seo(['title'=>$title.' | عرب نت','description'=>$description,'url'=>'https://arbnt.com/privacy.php?lang='.$lang]); arbnt_shell_start($seo,$lang); $other=$lang==='en'?'ar':'en';
echo '<p><a href="privacy.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p>'.arbnt_escape($description).'</p><p>'.($lang==='en'?'This page is part of ArabNT public information.':'هذه الصفحة جزء من المعلومات العامة في عرب نت.').'</p></article>'; arbnt_shell_end();
