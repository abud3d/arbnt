<?php
declare(strict_types=1);
require __DIR__.'/app/content.php'; require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$lang=($_GET['lang']??'ar')==='en'?'en':'ar';
$title=$lang==='en'?'Articles and guides':'المقالات والأدلة';
$description=$lang==='en'?'Bilingual articles across AI, technology, knowledge, communities, business, open source, Arab countries, and culture.':'مقالات عربية وإنجليزية مترابطة في الذكاء الاصطناعي والتقنية والمعرفة والمجتمعات والأعمال والمصدر المفتوح والدول العربية والثقافة.';
$seo=arbnt_seo(['title'=>$title.' | عرب نت','description'=>$description,'url'=>'https://arabnt.com/articles.php?lang='.$lang]);
$articles=arbnt_published('articles'); $sections=arbnt_published('sections');
arbnt_shell_start($seo,$lang);
echo '<p class="muted"><a href="index.html">'.($lang==='en'?'Home':'الرئيسية').'</a> / '.arbnt_escape($title).'</p><section class="card"><h1>'.arbnt_escape($title).'</h1><p>'.arbnt_escape($description).'</p><p>'.($lang==='en'?'Browse each topic or open a guide. Every article links back to its section and related reading.':'تصفح الأقسام أو افتح دليلًا. يرتبط كل مقال بقسمه وبمقالات تكمّل موضوعه.').'</p><p>';
foreach($sections as $section) echo '<a class="chip" href="section.php?slug='.rawurlencode((string)$section['slug']).'&lang='.$lang.'">'.arbnt_escape(arbnt_locale_value($section,'name',$lang)).'</a>';
echo '</p></section><section><h2>'.($lang==='en'?'All published articles':'كل المقالات المنشورة').' ('.count($articles).')</h2><div class="grid">';
foreach($articles as $article){$section=arbnt_by_slug('sections',(string)$article['section']);$articleTitle=arbnt_locale_value($article,'title',$lang);$excerpt=arbnt_locale_value($article,'excerpt',$lang);echo '<article class="card"><p class="muted">'.arbnt_escape($section?arbnt_locale_value($section,'name',$lang):'').'</p><h2><a href="article.php?slug='.rawurlencode((string)$article['slug']).'&lang='.$lang.'">'.arbnt_escape($articleTitle).'</a></h2><p>'.arbnt_escape($excerpt).'</p><a href="article.php?slug='.rawurlencode((string)$article['slug']).'&lang='.$lang.'">'.($lang==='en'?'Read article →':'اقرأ المقال ←').'</a></article>';}
echo '</div></section>';
arbnt_shell_end($lang);
