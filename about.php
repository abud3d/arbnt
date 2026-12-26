<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar';
$title=$lang==='en'?'About ArabNT':'من نحن';
$description=$lang==='en'?'ArabNT is an Arab network that brings knowledge, technology, and communities together through clear, connected pages.':'عرب نت شبكة عربية تجمع المعرفة والتقنية والمجتمعات في صفحات واضحة ومترابطة.';
$paragraphs=$lang==='en'?['Topics are organized into dedicated sections, and every article links to its section and related reading.','We support Arabic and English, with a readable mobile and desktop layout and page specific titles and descriptions.','The site grows in stages, with new topics added to the appropriate section so its structure stays clear and scalable.','undefined']:['نرتب الموضوعات في أقسام لها صفحات مستقلة، ونربط كل مقال بالقسم والمحتوى القريب منه لتسهيل الاستكشاف.','نركز على العربية والإنجليزية، وعلى تصميم مريح للقراءة من الهاتف والحاسوب، مع عناوين ووصف خاصين بكل صفحة.','يتطور الموقع على مراحل، وتضاف الموضوعات الجديدة إلى القسم المناسب حتى تبقى بنية الموقع واضحة وقابلة للتوسع.','undefined'];
$seo=arbnt_seo(['title'=>$title.' | ArabNT','description'=>$description,'url'=>'https://arabnt.com/about.php?lang='.$lang]);
arbnt_shell_start($seo,$lang);
$other=$lang==='en'?'ar':'en';
echo '<p class="muted"><a href="about.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a> · <a href="index.html">'.($lang==='en'?'Home':'الرئيسية').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p class="muted">'.arbnt_escape($description).'</p>';
foreach($paragraphs as $i=>$paragraph){echo '<section><h2>'.($lang==='en'?'Details':'التفاصيل').' '.($i+1).'</h2><p>'.arbnt_escape($paragraph).'</p></section>';}
echo '<p><a href="section.php?slug=ai&lang='.$lang.'">'.($lang==='en'?'Explore AI':'استكشف الذكاء الاصطناعي').'</a> · <a href="section.php?slug=technology&lang='.$lang.'">'.($lang==='en'?'Technology':'التقنية').'</a> · <a href="section.php?slug=knowledge&lang='.$lang.'">'.($lang==='en'?'Knowledge':'المعرفة').'</a></p></article>';
arbnt_shell_end($lang);
