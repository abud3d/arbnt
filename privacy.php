<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar';
$title=$lang==='en'?'Privacy Policy':'سياسة الخصوصية';
$description=$lang==='en'?'Learn about privacy principles and data handling at ArabNT.':'تعرف على مبادئ الخصوصية والتعامل مع البيانات في عرب نت.';
$paragraphs=$lang==='en'?['We aim to minimize the data needed to serve pages and content. Hosting services may record basic technical information to operate and protect the site.','If forms or external services are added later, the required data and reason for collecting it should be explained before use.','Visitors are not asked to share sensitive information through content links. External links are governed by the policies of their respective sites.','This policy may change when site operations change. The published version should show a review date when updated.']:['نهدف إلى تقليل البيانات التي يحتاجها الموقع لتقديم الصفحات والمحتوى. وقد تسجل خدمات الاستضافة معلومات تقنية أساسية لتشغيل الموقع وحمايته.','إذا أضيفت نماذج أو خدمات خارجية مستقبلًا، ينبغي توضيح البيانات المطلوبة وسبب جمعها قبل الإرسال أو الاستخدام.','لا نطلب من الزائر مشاركة معلومات حساسة عبر روابط المحتوى. وتخضع الروابط الخارجية لسياسات المواقع التي تستضيفها.','يمكن تحديث هذه السياسة عند تغير طريقة تشغيل الموقع، وسيظهر تاريخ المراجعة في النسخة المنشورة عند اعتماد التحديث.'];
$seo=arbnt_seo(['title'=>$title.' | ArabNT','description'=>$description,'url'=>'https://arabnt.com/privacy.php?lang='.$lang]);
arbnt_shell_start($seo,$lang);
$other=$lang==='en'?'ar':'en';
echo '<p class="muted"><a href="privacy.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a> · <a href="index.html">'.($lang==='en'?'Home':'الرئيسية').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p class="muted">'.arbnt_escape($description).'</p>';
foreach($paragraphs as $i=>$paragraph){echo '<section><h2>'.($lang==='en'?'Details':'التفاصيل').' '.($i+1).'</h2><p>'.arbnt_escape($paragraph).'</p></section>';}
echo '<p><a href="section.php?slug=ai&lang='.$lang.'">'.($lang==='en'?'Explore AI':'استكشف الذكاء الاصطناعي').'</a> · <a href="section.php?slug=technology&lang='.$lang.'">'.($lang==='en'?'Technology':'التقنية').'</a> · <a href="section.php?slug=knowledge&lang='.$lang.'">'.($lang==='en'?'Knowledge':'المعرفة').'</a></p></article>';
arbnt_shell_end($lang);
