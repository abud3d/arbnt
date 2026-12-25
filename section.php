<?php
declare(strict_types=1);
require __DIR__.'/app/content.php';
require __DIR__.'/app/seo.php';
require __DIR__.'/app/site-shell.php';
$slug=strtolower(trim((string)($_GET['slug']??'')));$lang=($_GET['lang']??'ar')==='en'?'en':'ar';$section=arbnt_by_slug('sections',$slug);
if(!$section){http_response_code(404);$section=['slug'=>'not-found','name_ar'=>'القسم غير موجود','name_en'=>'Section not found','description_ar'=>'تعذر العثور على هذا القسم.','description_en'=>'This section could not be found.'];}
$name=arbnt_locale_value($section,'name',$lang);$description=arbnt_locale_value($section,'description',$lang);$articles=array_values(array_filter(arbnt_published('articles'),static fn(array $a):bool=>($a['section']??'')===($section['slug']??'')));
$seo=arbnt_seo(['title'=>$name.' | عرب نت','description'=>$description,'url'=>'https://arbnt.com/section.php?slug='.rawurlencode($slug).'&lang='.$lang]);arbnt_shell_start($seo,$lang); echo '<p><a href="section.php?slug='.rawurlencode($slug).'&lang='.($lang==='en'?'ar':'en').'">'.($lang==='en'?'العربية':'English').'</a></p>';
echo '<p class="muted"><a href="index.html">عرب نت</a> / '.arbnt_escape($name).'</p><section class="card"><h1>'.arbnt_escape($name).'</h1><p class="muted">'.arbnt_escape($description).'</p><h2>'.($lang==='en'?'Articles in this section':'مقالات هذا القسم').'</h2><div class="grid">';
foreach($articles as $article){$title=arbnt_locale_value($article,'title',$lang);$excerpt=arbnt_locale_value($article,'excerpt',$lang);echo '<a class="card" href="article.php?slug='.rawurlencode((string)$article['slug']).'&lang='.$lang.'"><strong>'.arbnt_escape($title).'</strong><p class="muted">'.arbnt_escape($excerpt).'</p></a>';}
if(!$articles)echo '<p class="muted">'.($lang==='en'?'No published articles yet.':'لا توجد مقالات منشورة بعد.').'</p>';echo '</div></section>';arbnt_shell_end();
