<?php
declare(strict_types=1);
require __DIR__.'/app/content.php';
header('Content-Type: application/xml; charset=utf-8');
$base='https://arabnt.com/';
$urls=[$base,$base.'community.html',$base.'communities.html'];
foreach(['articles.php','about.php','contact.php','privacy.php','terms.php'] as $page){foreach(['ar','en'] as $lang)$urls[]=$base.$page.'?lang='.$lang;}
foreach(arbnt_published('sections') as $section){$slug=rawurlencode((string)$section['slug']);foreach(['ar','en'] as $lang)$urls[]=$base.'section.php?slug='.$slug.'&lang='.$lang;}
foreach(arbnt_published('articles') as $article){$slug=rawurlencode((string)$article['slug']);foreach(['ar','en'] as $lang)$urls[]=$base.'article.php?slug='.$slug.'&lang='.$lang;}
foreach (['sitemap-ar.xml','sitemap-en.xml'] as $map) { $xml = @file_get_contents(__DIR__.'/'.$map); if ($xml && preg_match_all('~<loc>(.*?)</loc>~s', $xml, $found)) foreach ($found[1] as $item) $urls[] = html_entity_decode($item, ENT_XML1 | ENT_QUOTES, 'UTF-8'); }
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach(array_unique($urls) as $url)echo '<url><loc>'.htmlspecialchars($url,ENT_XML1|ENT_QUOTES,'UTF-8').'</loc></url>';
echo '</urlset>';
