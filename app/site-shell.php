<?php
declare(strict_types=1);
function arbnt_escape(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function arbnt_shell_start(array $seo, string $lang = 'ar'): void {
    $dir = $lang === 'en' ? 'ltr' : 'rtl';
    $canonical = (string)($seo['canonical'] ?? 'https://arbnt.com/');
    $ar = preg_replace('/([?&]lang=)(en|ar)/', '$1ar', $canonical) ?: $canonical;
    $en = preg_replace('/([?&]lang=)(en|ar)/', '$1en', $canonical) ?: $canonical;
    $dir = $lang === 'en' ? 'ltr' : 'rtl';
    echo '<!doctype html><html lang="'.arbnt_escape($lang).'" dir="'.$dir.'"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<meta name="robots" content="'.arbnt_escape($seo['robots'] ?? 'index,follow').'">';
    echo '<link rel="canonical" href="'.arbnt_escape($canonical).'">';
    echo '<link rel="alternate" hreflang="ar" href="'.arbnt_escape($ar).'">';
    echo '<link rel="alternate" hreflang="en" href="'.arbnt_escape($en).'">';
    echo '<link rel="alternate" hreflang="x-default" href="'.arbnt_escape($ar).'">';
    echo '<meta name="description" content="'.arbnt_escape($seo['description'] ?? '').'"><meta property="og:title" content="'.arbnt_escape($seo['title'] ?? '').'"><meta property="og:description" content="'.arbnt_escape($seo['description'] ?? '').'"><meta property="og:url" content="'.arbnt_escape($canonical).'">';
    echo '<title>'.arbnt_escape($seo['title'] ?? 'عرب نت | ARBNT').'</title></head><body><header><a href="index.html">عرب نت | ARBNT</a></header><main class="wrap">';
    echo '<style>body{font:16px system-ui;margin:0;color:#132238}.wrap{max-width:980px;margin:32px auto;padding:0 16px}header{padding:20px;border-bottom:1px solid #ddd}a{color:#0869b1;text-decoration:none}.card{padding:24px;border:1px solid #e4eaf2;border-radius:14px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}.muted{color:#607089}footer{padding:24px 16px;margin-top:40px;background:#0f2135;color:#d9e4ef}</style>';
    echo '<script type="application/ld+json">'.arbnt_jsonld(['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'عرب نت | ARBNT','url'=>'https://arbnt.com/']).'</script>';
}
function arbnt_shell_end(): void { echo '</main><footer>© 2026 ARBNT v0.11.0 · شبكة العرب · <a href="about.php">من نحن</a> · <a href="contact.php">اتصل بنا</a> · <a href="privacy.php">الخصوصية</a> · <a href="terms.php">الشروط</a> · <a href="https://tqanh.com/" rel="noopener">تطوير تقانة</a></footer></body></html>'; }
