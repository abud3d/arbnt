<?php
declare(strict_types=1);
require __DIR__.'/app/content.php'; require __DIR__.'/app/seo.php'; require __DIR__.'/app/site-shell.php';
$slug=strtolower(trim((string)($_GET['slug']??''))); $lang=($_GET['lang']??'ar')==='en'?'en':'ar'; $article=arbnt_by_slug('articles',$slug);
if(!$article){http_response_code(404);$article=['slug'=>'not-found','section'=>'','title_ar'=>'المقال غير موجود','title_en'=>'Article not found','excerpt_ar'=>'تعذر العثور على هذا المقال.','excerpt_en'=>'This article could not be found.','body_ar'=>'','body_en'=>'','tags'=>[],'related'=>[]];}
$title=arbnt_locale_value($article,'title',$lang); $excerpt=arbnt_locale_value($article,'excerpt',$lang); $body=arbnt_locale_value($article,'body',$lang); $section=arbnt_by_slug('sections',(string)($article['section']??''));
$related=array_values(array_filter(arbnt_published('articles'),static function(array $a)use($article):bool{if(($a['slug']??'')===($article['slug']??''))return false; if(in_array($a['section']??'',(array)($article['related']??[]),true))return true; return (bool)array_intersect((array)($a['tags']??[]),(array)($article['tags']??[]));}));
$seo=arbnt_seo(['title'=>$title.' | عرب نت','description'=>$excerpt,'type'=>'article','url'=>'https://arabnt.com/article.php?slug='.rawurlencode($slug).'&lang='.$lang]); arbnt_shell_start($seo,$lang);
$other=$lang==='en'?'ar':'en';
$articleSchema=['@context'=>'https://schema.org','@type'=>'Article','headline'=>$title,'description'=>$excerpt,'inLanguage'=>$lang,'mainEntityOfPage'=>$seo['canonical']??'https://arabnt.com/','author'=>['@type'=>'Organization','name'=>'عرب نت'],'publisher'=>['@type'=>'Organization','name'=>'عرب نت'],'keywords'=>implode(', ',(array)($article['tags']??[]))];
$crumbItems=[['@type'=>'ListItem','position'=>1,'name'=>$lang==='en'?'Home':'الرئيسية','item'=>'https://arabnt.com/']];
if($section)$crumbItems[]=['@type'=>'ListItem','position'=>2,'name'=>arbnt_locale_value($section,'name',$lang),'item'=>'https://arabnt.com/section.php?slug='.rawurlencode((string)$section['slug']).'&lang='.$lang];
$crumbItems[]=['@type'=>'ListItem','position'=>count($crumbItems)+1,'name'=>$title,'item'=>$seo['canonical']];
echo '<script type="application/ld+json">'.arbnt_jsonld($articleSchema).'</script><script type="application/ld+json">'.arbnt_jsonld(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$crumbItems]).'</script>';
echo '<p><a href="article.php?slug='.rawurlencode($slug).'&lang='.$other.'">'.($lang==='en'?'العربية':'English').'</a></p>';
echo '<p class="muted"><a href="index.html">عرب نت</a> / '.($section?'<a href="section.php?slug='.rawurlencode((string)$section['slug']).'&lang='.$lang.'">'.arbnt_escape(arbnt_locale_value($section,'name',$lang)).'</a> / ':'').arbnt_escape($title).'</p>';
echo '<article class="card"><h1>'.arbnt_escape($title).'</h1><p class="muted">'.arbnt_escape($excerpt).'</p><div>'.nl2br(arbnt_escape($body)).'</div>';
if(!empty($article['tags'])){echo '<p>';foreach((array)$article['tags'] as $tag)echo '<span class="muted">#'.arbnt_escape((string)$tag).' </span>';echo '</p>';}
echo '<h2>'.($lang==='en'?'Related articles':'مقالات ذات صلة').'</h2><div class="grid">'; foreach($related as $item)echo '<a class="card" href="article.php?slug='.rawurlencode((string)$item['slug']).'&lang='.$lang.'"><strong>'.arbnt_escape(arbnt_locale_value($item,'title',$lang)).'</strong><p class="muted">'.arbnt_escape(arbnt_locale_value($item,'excerpt',$lang)).'</p></a>'; echo '</div></article>'; arbnt_shell_end($lang);
