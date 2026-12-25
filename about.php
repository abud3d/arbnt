<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar'; $title=$lang==='en'?'About ArabNT':'من نحن'; $description=$lang==='en'?'ArabNT is an Arab network for knowledge, technology, communities, and useful content.':'عرب نت شبكة عربية تجمع المعرفة والتقنية والمجتمعات والمحتوى المفيد.';
$seo=arbnt_seo(['title'=>$title.' | عرب نت','description'=>$description,'url'=>'https://arbnt.com/about.php?lang='.$lang]); arbnt_shell_start($seo,$lang); $other=$lang==='en'?'ar':'en';
echo '<p><a href="about.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p>'.arbnt_escape($description).'</p><p>'.($lang==='en'?'This page is part of ArabNT public information.':'هذه الصفحة جزء من المعلومات العامة في عرب نت.').'</p></article>'; arbnt_shell_end();
