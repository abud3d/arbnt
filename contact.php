<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar';
$title=$lang==='en'?'Contact ArabNT':'اتصل بنا';
$description=$lang==='en'?'Contact ArabNT with suggestions, questions, and feedback about the content.':'تواصل مع عرب نت للاقتراحات والأسئلة والملاحظات حول المحتوى.';
$paragraphs=$lang==='en'?['When suggesting a topic, include its title, the section it fits, and what readers need to learn. Clear details help us review it.','Tell us about a broken link or information that needs updating. Include the page name or URL so it is easy to find.','Avoid sending sensitive personal data in suggestions. Use the project’s official channels when available.','undefined']:['لإرسال اقتراح، اذكر عنوان الموضوع والقسم الذي يناسبه وما الذي يحتاج القارئ إلى معرفته. تساعد التفاصيل الواضحة على تقييم الفكرة.','أبلغنا عن رابط لا يعمل أو معلومة تحتاج إلى تحديث، وأرفق اسم الصفحة أو رابطها حتى يسهل العثور عليها.','لا تضع بيانات شخصية حساسة في رسائل الاقتراحات. استخدم القنوات الرسمية المرتبطة بالمشروع عند توفرها.','undefined'];
$seo=arbnt_seo(['title'=>$title.' | ArabNT','description'=>$description,'url'=>'https://arabnt.com/contact.php?lang='.$lang]);
arbnt_shell_start($seo,$lang);
$other=$lang==='en'?'ar':'en';
echo '<p class="muted"><a href="contact.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a> · <a href="index.html">'.($lang==='en'?'Home':'الرئيسية').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p class="muted">'.arbnt_escape($description).'</p>';
foreach($paragraphs as $i=>$paragraph){echo '<section><h2>'.($lang==='en'?'Details':'التفاصيل').' '.($i+1).'</h2><p>'.arbnt_escape($paragraph).'</p></section>';}
echo '<p><a href="section.php?slug=ai&lang='.$lang.'">'.($lang==='en'?'Explore AI':'استكشف الذكاء الاصطناعي').'</a> · <a href="section.php?slug=technology&lang='.$lang.'">'.($lang==='en'?'Technology':'التقنية').'</a> · <a href="section.php?slug=knowledge&lang='.$lang.'">'.($lang==='en'?'Knowledge':'المعرفة').'</a></p></article>';
arbnt_shell_end($lang);
