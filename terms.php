<?php
declare(strict_types=1);
require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar';
$title=$lang==='en'?'Terms of Use':'شروط الاستخدام';
$description=$lang==='en'?'Terms for using ArabNT pages, content, and links.':'شروط استخدام صفحات عرب نت ومحتواها وروابطها.';
$paragraphs=$lang==='en'?['Content is provided for general learning. Check sources and context before important decisions, and consult a professional when needed.','Respect copyright and licenses when quoting or reusing content. Do not claim another person’s work as your own.','Use the site lawfully and respectfully. Do not disrupt the service or use it to harm others.','Links may lead to sites outside ArabNT. Each site is responsible for its own content, terms, and privacy policy.']:['المحتوى مقدم لأغراض معرفية عامة. راجع المصادر والسياق قبل اتخاذ قرارات مهمة، واستعن بمختص عندما تتطلب الحاجة ذلك.','احترم حقوق المؤلف والتراخيص عند اقتباس المحتوى أو إعادة استخدامه. لا تنسب عمل الآخرين إلى نفسك.','استخدم الموقع بطريقة قانونية ومحترمة، ولا تحاول تعطيل الخدمة أو استغلالها للإضرار بالآخرين.','قد تقود الروابط إلى مواقع خارج عرب نت؛ يتحمل كل موقع مسؤولية محتواه وشروطه وسياسة الخصوصية الخاصة به.'];
$seo=arbnt_seo(['title'=>$title.' | ArabNT','description'=>$description,'url'=>'https://arabnt.com/terms.php?lang='.$lang]);
arbnt_shell_start($seo,$lang);
$other=$lang==='en'?'ar':'en';
echo '<p class="muted"><a href="terms.php?lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a> · <a href="index.html">'.($lang==='en'?'Home':'الرئيسية').'</a></p><article class="card"><h1>'.arbnt_escape($title).'</h1><p class="muted">'.arbnt_escape($description).'</p>';
foreach($paragraphs as $i=>$paragraph){echo '<section><h2>'.($lang==='en'?'Details':'التفاصيل').' '.($i+1).'</h2><p>'.arbnt_escape($paragraph).'</p></section>';}
echo '<p><a href="section.php?slug=ai&lang='.$lang.'">'.($lang==='en'?'Explore AI':'استكشف الذكاء الاصطناعي').'</a> · <a href="section.php?slug=technology&lang='.$lang.'">'.($lang==='en'?'Technology':'التقنية').'</a> · <a href="section.php?slug=knowledge&lang='.$lang.'">'.($lang==='en'?'Knowledge':'المعرفة').'</a></p></article>';
arbnt_shell_end($lang);
