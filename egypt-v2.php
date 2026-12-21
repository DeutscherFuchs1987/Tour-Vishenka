<?php

$baseUrl      = 'https://www.omsktour.ru/turvishenka/';
$channelUrl   = 'https://max.ru/id5503075509_biz/AaICV_H6Xnw';     // общий переход в MAX
$calendarUrl  = 'https://max.ru/id5503075509_biz/AaIX4ufhCnk';     // туры и календарь вылетов
$communityUrl = 'https://max.ru/omsktur';                          // канал «Ехать Отдыхать» в MAX
$siteUrl      = 'https://www.omsktour.ru';
$phoneDisplay = '+7 (3812) 43-38-38';
$phoneHref    = '+73812433838';
$email        = 'info@omsktour.ru';
$metrikaId    = '10094590';

$cashbackPercent = 10;
$certDays        = 5;
$examplePrice    = 200000;

$tour = [
    'key'        => 'egypt',
    'country'    => 'Египет',
    'country_to' => 'Египет',
    'month'      => 'Март 2027',
    'date'       => '2027-03-21',
    'nights'     => 10,
    'operator'   => 'Coral Travel',
    'place'      => 'Красное море',
    'note'       => 'дайвинг и пляжи',
    'image'      => 'assets/egypt.jpg',
    'imageWidth' => 1200,
    'imageHeight'=> 415,
    'imagePos'   => '35% center',
    'alt'        => 'Египет — пирамиды и верблюд',
];

$team = [
    [
        'name'       => 'Юлия Лахно',
        'role'       => 'Турменеджер',
        'experience' => 'Опыт 10 лет',
        'image'      => 'assets/team-julia.webp',
        'alt'        => 'Юлия Лахно — турменеджер Омсктур',
    ],
    [
        'name'       => 'Наталья Мандрыгина',
        'role'       => 'Турменеджер',
        'experience' => 'Опыт 7 лет',
        'image'      => 'assets/team-natalia.webp',
        'alt'        => 'Наталья Мандрыгина — турменеджер Омсктур',
    ],
    [
        'name'       => 'Дарья Закревская',
        'role'       => 'Старший турменеджер',
        'experience' => 'Опыт 16 лет',
        'image'      => 'assets/team-daria.webp',
        'alt'        => 'Дарья Закревская — старший турменеджер Омсктур',
    ],
    [
        'name'       => 'Анастасия Жвавий',
        'role'       => 'Турменеджер',
        'experience' => 'Опыт 9 лет',
        'image'      => 'assets/team-anastasia.webp',
        'alt'        => 'Анастасия Жвавий — турменеджер Омсктур',
    ],
];

$pageUrl     = $baseUrl . $tour['key'] . '-v2.php';
$pageKey     = 'turvishenka_' . $tour['key'];
$formPage    = 'ТурВишенка — ' . $tour['country'];
$maxAttrs    = 'onclick="ym(' . (int)$metrikaId . ',\'reachGoal\',\'turvishenka_max\');" target="_blank" rel="noopener"';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money(int $value): string
{
    return number_format($value, 0, '', ' ');
}

function ru_date(string $iso): string
{
    static $months = [
        1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
        5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
        9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
    ];
    $dt = DateTime::createFromFormat('!Y-m-d', $iso);
    if (!$dt) {
        return $iso;
    }
    return $dt->format('j') . ' ' . $months[(int)$dt->format('n')];
}

function nights_word(int $n): string
{
    $mod10  = $n % 10;
    $mod100 = $n % 100;
    if ($mod10 === 1 && $mod100 !== 11) {
        return 'ночь';
    }
    if (in_array($mod10, [2, 3, 4], true) && !in_array($mod100, [12, 13, 14], true)) {
        return 'ночи';
    }
    return 'ночей';
}

function wave_sep(string $from, string $to): string
{
    $plum   = 'M0,38 C210,0 390,74 610,46 C830,18 1020,74 1200,36 C1300,18 1380,26 1440,16 L1440,120 L0,120 Z';
    $mint   = 'M0,64 C210,26 390,100 610,72 C830,44 1020,100 1200,62 C1300,44 1380,52 1440,42 L1440,120 L0,120 Z';
    $cherry = 'M0,90 C210,52 390,126 610,98 C830,70 1020,126 1200,88 C1300,70 1380,78 1440,68 L1440,120 L0,120 Z';
    $base   = 'M0,110 C210,88 390,124 610,112 C830,100 1020,122 1200,108 C1300,102 1380,104 1440,100 L1440,120 L0,120 Z';

    return '<div class="wave-sep" style="--from:' . $from . ';--to:' . $to . '" aria-hidden="true">'
        . '<svg viewBox="0 0 1440 120" preserveAspectRatio="none">'
        . '<path d="' . $plum . '" fill="#251D35"/>'
        . '<path d="' . $mint . '" fill="#69BBA5"/>'
        . '<path d="' . $cherry . '" fill="#E52D4F"/>'
        . '<path d="' . $base . '" fill="var(--to)"/>'
        . '</svg></div>';
}

function icon(string $name, string $class = '', int $size = 24): string
{
    static $paths = [
        'arrow-right' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'calendar'    => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        'moon'        => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'map-pin'     => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'plane'       => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
        'users'       => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'wallet'      => '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/><path d="M21 12a2 2 0 0 0-2-2h-5a2 2 0 0 0 0 4h5a2 2 0 0 0 2-2Z"/>',
        'gift'        => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
        'phone'       => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'        => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'building'    => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        'message'     => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    ];

    if (!isset($paths[$name])) {
        return '';
    }

    $attrs = $class !== '' ? ' class="' . e($class) . '"' : '';
    return '<svg' . $attrs . ' width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24"'
        . ' fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"'
        . ' stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[$name] . '</svg>';
}

date_default_timezone_set('Europe/Moscow');

$dt = DateTime::createFromFormat('!Y-m-d', $tour['date']);
$tourDateLabel = ru_date($tour['date']) . ($dt ? ' ' . $dt->format('Y') : '');
$nightsLabel   = (int)$tour['nights'] . ' ' . nights_word((int)$tour['nights']);
$pageTitle     = 'Тур в ' . $tour['country_to'] . ' с кэшбэком ' . $cashbackPercent . '% — ТурВишенка';
$pageDescription = $tour['month'] . ': ' . $nightsLabel . ' — ' . $tour['place'] . ', '
    . $tour['operator'] . ', вылет из Омска. Покупайте тур и возвращайте '
    . $cashbackPercent . '% стоимости сертификатом на следующий отдых.';

$tourTs      = $dt ? $dt->getTimestamp() : time();
$today       = new DateTime('today');
$daysToTour  = $tourTs > time() ? max(0, (int)$today->diff($dt)->format('%a')) : 0;

$utm = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'yclid', 'vk_click_id', 'tg_click_id'] as $key) {
    if (isset($_GET[$key]) && is_string($_GET[$key])) {
        $utm[$key] = substr($_GET[$key], 0, 100);
    }
}

$jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'    => 'Organization',
            'name'     => 'ООО «Омсктур»',
            'url'      => $siteUrl,
            'logo'     => $baseUrl . 'assets/logo-color.png',
            'telephone'=> $phoneDisplay,
            'email'    => $email,
        ],
        [
            '@type'      => 'WebPage',
            'name'       => $pageTitle,
            'url'        => $pageUrl,
            'description'=> $pageDescription,
            'inLanguage' => 'ru-RU',
        ],
        [
            '@type'       => 'TouristTrip',
            'name'        => 'Тур в ' . $tour['country_to'] . ' с кэшбэком ' . $cashbackPercent . '%',
            'description' => $pageDescription,
            'url'         => $pageUrl,
            'provider'    => [
                '@type' => 'TravelAgency',
                'name'  => 'ООО «Омсктур»',
                'url'   => $siteUrl,
            ],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="theme-color" content="#FFF6ED">
<link rel="canonical" href="<?= e($pageUrl) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="ТурВишенка">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<meta property="og:image" content="<?= e($baseUrl . $tour['image']) ?>">
<meta property="og:locale" content="ru_RU">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDescription) ?>">
<meta name="twitter:image" content="<?= e($baseUrl . $tour['image']) ?>">

<link rel="icon" type="image/png" href="assets/logo-color.png">
<link rel="apple-touch-icon" href="assets/logo-color.png">
<link rel="preload" as="image" href="<?= e($tour['image']) ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geologica:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<?php if ($metrikaId !== ''): ?>
<script type="text/javascript">
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js', 'ym');

   ym(<?= (int)$metrikaId ?>, 'init', {
        clickmap: true,
        trackLinks: true,
        accurateTrackBounce: true,
        webvisor: true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/<?= (int)$metrikaId ?>" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<?php endif; ?>

<script type="application/ld+json">
<?= $jsonLd ?>
</script>

<style>

:root{
  --cherry:#E52D4F;
  --cherry-dark:#C41F3E;
  --plum:#251D35;
  --plum-soft:#3C334A;
  --cream:#FFF6ED;
  --cream-2:#FFFBF7;
  --yellow:#FFC857;
  --mint:#69BBA5;
  --mint-dark:#2E8B72;
  --mint-soft:#E9F6F1;
  --butter:#FFF8E7;
  --peach:#FDE8EC;
  --lilac:#EFEAF7;
  --muted:#5E556B;
  --line:rgba(37,29,53,.10);
  --shadow-soft:0 12px 34px rgba(37,29,53,.08);
  --shadow:0 24px 60px rgba(37,29,53,.12);
  --font:"Geologica",Arial,Helvetica,Verdana,sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{
  font-family:var(--font);
  font-weight:400;
  font-size:18px;
  line-height:1.6;
  color:var(--plum);
  background:var(--cream-2);
  min-width:320px;
  overflow-x:hidden;
}
body.modal-open{overflow:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit}
button{cursor:pointer}
h1,h2,h3{font-weight:700;line-height:1.05;letter-spacing:-.03em}
::selection{background:var(--yellow);color:var(--plum)}
:focus-visible{outline:3px solid var(--yellow);outline-offset:3px}
.wrap{width:100%;max-width:1180px;margin:0 auto;padding:0 24px}

/* ---------- Кнопки ---------- */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  min-height:56px;padding:15px 26px;
  border:1.5px solid transparent;border-radius:999px;
  font-size:19px;font-weight:600;line-height:1.2;text-align:center;
  transition:background .2s,color .2s,border-color .2s,transform .2s,box-shadow .2s;
  white-space:nowrap;
}
.btn svg{width:19px;height:19px;flex:0 0 auto;transition:transform .2s}
.btn:hover svg{transform:translateX(3px)}
.btn--primary{background:var(--cherry);color:#fff;box-shadow:0 10px 24px rgba(229,45,79,.24)}
.btn--primary:hover{background:var(--cherry-dark);transform:translateY(-2px);box-shadow:0 14px 30px rgba(229,45,79,.3)}
.btn--yellow{background:var(--yellow);color:var(--plum);box-shadow:0 10px 24px rgba(255,200,87,.24)}
.btn--yellow:hover{background:#FFD37A;transform:translateY(-2px)}
.btn--light{background:#fff;color:var(--plum)}
.btn--light:hover{background:var(--cream);transform:translateY(-2px)}
.btn--outline{background:transparent;border-color:rgba(37,29,53,.18);color:var(--plum)}
.btn--outline:hover{background:#fff;border-color:var(--cherry);color:var(--cherry);transform:translateY(-2px)}
.btn--lg{min-height:62px;padding:18px 30px;font-size:20px}

/* ---------- Логотип и шапка ---------- */
.logo{display:inline-flex;align-items:center;gap:10px;flex:0 0 auto}
.logo img{width:40px;height:auto}
.logo__text{display:flex;flex-direction:column;line-height:1}
.logo__text b{font-size:21px;font-weight:600;letter-spacing:-.025em;transition:color .25s}
.logo__text small{font-size:10px;font-weight:500;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-top:4px;transition:color .25s}
.logo--light .logo__text b{color:#fff}
.logo--light .logo__text small{color:rgba(255,255,255,.55)}
.site-header{
  position:sticky;top:0;z-index:100;
  background:rgba(255,246,237,.92);
  -webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);
  border-bottom:1px solid var(--line);
  transition:background .25s,box-shadow .25s,border-color .25s;
}
.site-header.is-scrolled{box-shadow:0 12px 30px rgba(37,29,53,.08)}
.site-header__in{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:78px}
.site-header__actions{display:flex;align-items:center;gap:16px}
.site-header__phone{display:inline-flex;align-items:center;gap:7px;font-size:17px;font-weight:500;white-space:nowrap;transition:color .2s}
.site-header__phone svg{width:18px;height:18px;color:var(--cherry)}
.site-header__phone:hover{color:var(--cherry)}
.site-header__cta{min-height:48px;padding:10px 20px;font-size:16.5px}

/* ---------- Анимации и служебное ---------- */
.reveal{opacity:0;transform:translateY(22px);transition:opacity .6s ease,transform .6s ease;transition-delay:var(--d,0s)}
.reveal.in{opacity:1;transform:none}
.progress{position:fixed;top:0;left:0;z-index:200;width:0;height:3px;background:linear-gradient(90deg,var(--cherry),var(--yellow));transition:width .1s linear}
.skip-link{position:absolute;left:12px;top:-60px;z-index:300;padding:10px 16px;background:var(--plum);color:#fff;border-radius:8px;transition:top .2s}
.skip-link:focus{top:12px}
/* ---------- Футер ---------- */
.footer{padding:48px 0 78px;background:var(--plum);color:rgba(255,255,255,.76);font-size:15px}
.footer__top{display:grid;grid-template-columns:1.3fr .8fr 1fr;gap:40px;padding-bottom:30px}
.footer__brand p{max-width:340px;margin-top:14px;font-size:14.5px;line-height:1.6;color:rgba(255,255,255,.68)}
.footer h4{margin-bottom:12px;font-size:13px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.55)}
.footer__nav{display:grid;gap:8px}
.footer__nav a{transition:color .2s}
.footer__nav a:hover{color:var(--yellow)}
.footer__contacts{display:grid;gap:9px}
.footer__contact{display:flex;align-items:flex-start;gap:9px;line-height:1.45}
.footer__contact svg{width:16px;height:16px;color:var(--mint);flex:0 0 auto;margin-top:2px}
.footer__contact a:hover{color:var(--yellow)}
.footer__bottom{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;padding-top:20px;border-top:1px solid rgba(255,255,255,.12);font-size:13px;color:rgba(255,255,255,.58)}
.footer__bottom a{text-decoration:underline;text-underline-offset:2px}
.footer__bottom a:hover{color:var(--yellow)}

/* ---------- Липкая плашка ---------- */
.sticky{
  position:fixed;left:50%;bottom:20px;z-index:90;
  width:calc(100% - 32px);max-width:980px;
  padding:16px 18px 16px 26px;
  background:linear-gradient(135deg,var(--cherry) 0%,var(--cherry-dark) 100%);
  color:#fff;border-radius:22px;
  box-shadow:0 20px 60px rgba(37,29,53,.35);
  transform:translate(-50%,150%);
  transition:transform .35s;
}
.sticky.show{transform:translate(-50%,0)}
.sticky__in{display:flex;align-items:center;gap:20px}
.sticky__text{flex:1;min-width:0}
.sticky__text b{display:block;font-size:22px;font-weight:700;line-height:1.2}
.sticky__text span{display:block;font-size:15px;color:rgba(255,255,255,.86);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sticky .btn{min-height:56px;padding:14px 24px;font-size:18px;font-weight:700;flex:0 0 auto}

/* ---------- Модальная форма заявки ---------- */
.request-modal{
  position:fixed;inset:0;z-index:300;margin:auto;
  width:min(760px,calc(100% - 28px));max-height:calc(100vh - 24px);
  padding:0;border:0;border-radius:28px;
  background:#fff;color:var(--plum);
  box-shadow:0 30px 90px rgba(37,29,53,.42);
  overflow:auto;overscroll-behavior:contain;
}
.request-modal::backdrop{background:rgba(37,29,53,.64);-webkit-backdrop-filter:blur(5px);backdrop-filter:blur(5px)}
.request-modal__inner{position:relative;padding:34px 36px 32px}
.request-modal__close{
  position:absolute;top:18px;right:18px;z-index:2;
  display:grid;place-items:center;width:44px;height:44px;padding:0;
  border:0;border-radius:50%;background:var(--cream);color:var(--plum);
  font-size:28px;font-weight:400;line-height:1;cursor:pointer;
  transition:background .2s,color .2s,transform .2s;
}
.request-modal__close:hover{background:var(--cherry);color:#fff;transform:rotate(90deg)}
.request-modal__head{padding-right:46px;margin-bottom:22px}
.request-modal__kicker{
  display:inline-block;margin-bottom:8px;
  color:var(--cherry-dark);font-size:13px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;
}
.request-modal h2{margin:0 0 10px;font-size:clamp(30px,4vw,40px);line-height:1.1;letter-spacing:-.03em}
.request-modal__head p{max-width:580px;margin:0;color:var(--plum-soft);font-size:17px;line-height:1.55}

.request-form__grid{display:grid;grid-template-columns:1fr 1fr;gap:15px 18px}
.request-field{display:flex;flex-direction:column;gap:7px;min-width:0}
.request-field--full{grid-column:1/-1}
.request-field>span{color:var(--plum);font-size:14px;font-weight:600;line-height:1.3}
.request-field>span i{color:var(--cherry);font-style:normal}
.request-field input:not([type="checkbox"]),
.request-field select,
.request-field textarea{
  width:100%;min-height:52px;padding:13px 15px;
  border:1.5px solid rgba(37,29,53,.18);border-radius:14px;
  background-color:#fff;color:var(--plum);
  font:inherit;font-size:17px;line-height:1.35;
  transition:border-color .2s,box-shadow .2s,background .2s;
  -webkit-appearance:none;appearance:none;
}
.request-field select{
  padding-right:42px;cursor:pointer;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='8' viewBox='0 0 14 8' fill='none'%3E%3Cpath d='M1 1l6 6 6-6' stroke='%23251D35' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 16px center;background-size:12px;
}
.request-field textarea{min-height:106px;resize:vertical}
.request-field input::placeholder,
.request-field textarea::placeholder{color:var(--muted);opacity:.8}
.request-field input:focus,
.request-field select:focus,
.request-field textarea:focus{outline:0;border-color:var(--cherry);box-shadow:0 0 0 4px rgba(229,45,79,.12)}
.request-field.has-error input,
.request-field.has-error select,
.request-field.has-error textarea{border-color:var(--cherry);background:#fff8f8}
.request-field__error{display:block;min-height:0;color:var(--cherry-dark);font-size:13px;font-weight:500;line-height:1.35}
.request-field__error:empty{display:none}

.request-agreement{display:flex;align-items:flex-start;gap:10px;margin-top:16px;color:var(--plum-soft);font-size:14px;line-height:1.45;cursor:pointer}
.request-agreement input{flex:0 0 auto;width:20px;height:20px;margin-top:1px;accent-color:var(--cherry);cursor:pointer}
.request-agreement a{color:var(--cherry-dark);text-decoration:underline;text-underline-offset:2px}
.request-agreement a:hover{color:var(--plum)}
.request-form__alert{margin-top:14px;padding:12px 14px;border-radius:12px;background:#fde8ec;color:var(--cherry-dark);font-size:14px;font-weight:500;line-height:1.45}
.request-form__submit{width:100%;margin-top:18px}
.request-form__note{margin:12px 0 0;text-align:center;color:var(--muted);font-size:12.5px;line-height:1.45}

.request-success{padding:18px 0 8px;text-align:center}
.request-success__icon{display:grid;place-items:center;width:78px;height:78px;margin:0 auto 20px;border-radius:50%;background:var(--mint-soft);color:var(--mint-dark)}
.request-success__icon svg{width:38px;height:38px}
.request-success h3{margin:0 0 12px;font-size:32px;line-height:1.1}
.request-success p{max-width:480px;margin:0 auto 24px;color:var(--plum-soft);font-size:18px;line-height:1.55}
.request-success .btn{min-width:200px}
.request-modal [hidden]{display:none!important}


@media(prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}
  .reveal{opacity:1;transform:none}
}
@media(max-width:720px){
  .wrap{padding:0 18px}
  .site-header__in{min-height:68px;gap:12px}
  .logo img{width:34px}
  .logo__text b{font-size:18px}
  .logo__text small{font-size:9.5px}
  .site-header__phone span{display:none}
  .site-header__cta{min-height:46px;padding:10px 16px;font-size:16px}
  .footer{padding:38px 0 78px;padding-bottom:246px}
  .footer__top{grid-template-columns:1fr;gap:26px;padding-bottom:24px}
  .footer__contacts{grid-column:auto}
  .footer__bottom{flex-direction:column;align-items:flex-start;gap:10px}
  .sticky{left:0;bottom:0;width:100%;max-width:none;border-radius:22px 22px 0 0;padding:14px 16px calc(14px + env(safe-area-inset-bottom));transform:translate(0,150%)}
  .sticky.show{transform:translate(0,0)}
  .sticky__in{flex-direction:column;align-items:stretch;gap:10px}
  .sticky__text b{font-size:19px}
  .sticky__text span{display:block;font-size:14px;white-space:normal}
  .sticky .btn{width:100%;min-height:54px;font-size:18px}
  .request-modal{width:calc(100% - 20px);max-height:calc(100vh - 16px);border-radius:24px}
  .request-modal__inner{padding:28px 20px 24px}
  .request-modal__close{top:14px;right:14px;width:40px;height:40px;font-size:26px}
  .request-modal__head{padding-right:38px;margin-bottom:20px}
  .request-modal__head p{font-size:16px}
  .request-form__grid{grid-template-columns:1fr;gap:13px}
  .request-field--full{grid-column:auto}
  .request-field input:not([type="checkbox"]),.request-field select,.request-field textarea{font-size:16px}
  .request-success h3{font-size:28px}
  .request-success p{font-size:16.5px}
}
@media(max-width:460px){
  .site-header__phone{display:none}
  .site-header__cta{padding:10px 14px;font-size:15px}
  .site-header__cta svg{width:17px;height:17px}
}


.theme-egypt-v2{
  --gold:#F5C45A;
  --gold-deep:#D99A2B;
  --night:#171021;
  --night-2:#241A31;
  --sand:#FFF3E2;
  background:var(--sand);
}
.theme-egypt-v2 .site-header{background:rgba(23,16,33,.9);border-bottom-color:rgba(255,255,255,.1)}
.theme-egypt-v2 .site-header.is-scrolled{box-shadow:0 12px 30px rgba(0,0,0,.3)}
.theme-egypt-v2 .logo__text b{color:#fff}
.theme-egypt-v2 .logo__text small{color:rgba(255,255,255,.52)}
.theme-egypt-v2 .site-header__phone{color:#fff}
.theme-egypt-v2 .site-header__phone svg{color:var(--gold)}
.theme-egypt-v2 .site-header__phone:hover{color:var(--gold)}
.theme-egypt-v2 .site-header__cta{background:var(--gold);color:var(--plum);box-shadow:0 10px 24px rgba(245,196,90,.2)}
.theme-egypt-v2 .site-header__cta:hover{background:#FFD37A}

/* ---------- Ночь и золото: hero ---------- */
.egy-hero{position:relative;overflow:hidden;padding:58px 0 78px;background:radial-gradient(circle at 84% 8%,rgba(245,196,90,.17),transparent 34%),radial-gradient(circle at 8% 86%,rgba(229,45,79,.22),transparent 38%),var(--night);color:#fff}
.egy-hero::before{content:"";position:absolute;left:0;right:0;bottom:0;height:1px;background:linear-gradient(90deg,transparent,rgba(245,196,90,.4),transparent)}
.egy-hero__grid{position:relative;z-index:2;display:grid;grid-template-columns:.9fr 1.1fr;gap:58px;align-items:center}
.egy-media{width:100%;max-width:430px;margin:0 auto}
.egy-frame{position:relative;padding:7px;border-radius:280px 280px 34px 34px;background:linear-gradient(150deg,#F8D277 0%,#D99A2B 55%,#8E6218 100%);box-shadow:0 32px 70px rgba(0,0,0,.48)}
.egy-frame img{width:100%;aspect-ratio:4/5;object-fit:cover;object-position:36% center;border-radius:273px 273px 27px 27px;background:#120d1b}
.egy-sticker{
  position:absolute;top:28px;right:-16px;z-index:2;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  width:96px;height:96px;border-radius:50%;
  background:var(--yellow);color:var(--plum);
  border:2px dashed rgba(37,29,53,.25);
  box-shadow:0 14px 30px rgba(0,0,0,.32);
  transform:rotate(8deg);
}
.egy-sticker b{font-size:32px;font-weight:700;line-height:1;letter-spacing:-.04em}
.egy-sticker span{font-size:9.5px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;margin-top:3px}
.egy-count{
  position:relative;z-index:3;display:flex;align-items:center;justify-content:space-between;gap:14px;
  width:90%;margin:-34px auto 0;padding:14px 20px;border-radius:20px;
  background:#21182D;border:1px solid rgba(245,196,90,.36);
  box-shadow:0 18px 40px rgba(0,0,0,.42);
}
.egy-count__label{font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;line-height:1.3;color:var(--gold);max-width:70px}
.egy-count__cells{display:flex;gap:14px;margin-left:auto}
.egy-count__cells>div{min-width:38px;text-align:center}
.egy-count__cells>div + div{padding-left:14px;border-left:1px solid rgba(245,196,90,.2)}
.egy-count__cells b{display:block;font-size:27px;font-weight:700;line-height:1;letter-spacing:-.02em;color:var(--yellow);font-variant-numeric:tabular-nums}
.egy-count__cells span{display:block;margin-top:3px;font-size:9.5px;font-weight:500;text-transform:uppercase;letter-spacing:.05em;color:rgba(255,255,255,.55)}

.egy-content{max-width:610px}
.egy-kicker{display:inline-flex;align-items:center;gap:10px;margin-bottom:18px;font-size:13.5px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--gold)}
.egy-kicker::before{content:"";width:28px;height:2px;border-radius:99px;background:var(--gold)}
.egy-title{margin-bottom:18px;font-size:clamp(48px,6vw,86px);line-height:.92;letter-spacing:-.05em;text-transform:uppercase;color:#fff}
.egy-title span{display:block}
.egy-title span:last-child{margin-top:14px;font-size:clamp(25px,3.2vw,42px);line-height:1.06;letter-spacing:-.02em;text-transform:none;color:rgba(255,255,255,.9)}
.egy-title em{font-style:normal;color:var(--yellow);font-size:1.55em;line-height:.8;letter-spacing:-.04em}
.egy-lead{max-width:570px;margin-bottom:24px;font-size:18.5px;line-height:1.58;color:rgba(255,255,255,.78)}
.egy-lead b{font-weight:600;color:#fff}
.egy-facts{display:grid;grid-template-columns:1fr 1fr;gap:10px;max-width:570px;margin-bottom:28px}
.egy-fact{display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:16px;background:rgba(255,255,255,.05);border:1px solid rgba(245,196,90,.22)}
.egy-fact svg{width:20px;height:20px;color:var(--gold);flex:0 0 auto}
.egy-fact small{display:block;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;line-height:1.3;color:rgba(255,255,255,.5)}
.egy-fact b{display:block;font-size:17px;font-weight:600;line-height:1.3;color:#fff}
.egy-actions{display:flex;flex-wrap:wrap;gap:12px}
.egy-btn-ghost{background:transparent;border-color:rgba(245,196,90,.55);color:#fff}
.egy-btn-ghost:hover{background:var(--yellow);border-color:var(--yellow);color:var(--plum);transform:translateY(-2px)}

/* ---------- Ночь и золото: шаги ---------- */
.egy-steps{background:var(--sand);padding:84px 0 90px}
.egy-head{display:flex;align-items:flex-end;justify-content:space-between;gap:40px;margin-bottom:44px}
.egy-head>div{max-width:680px}
.egy-section-kicker{display:block;margin-bottom:10px;font-size:13.5px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--gold-deep)}
.egy-head h2{font-size:clamp(36px,4.6vw,54px);color:var(--plum);margin-bottom:0}
.egy-head h2 em{font-style:normal;color:var(--cherry)}
.egy-head p{max-width:370px;margin:0;font-size:18px;line-height:1.55;color:var(--plum-soft)}
.egy-steps__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.egy-step{position:relative;overflow:hidden;padding:30px 28px 32px;border-radius:26px;background:linear-gradient(160deg,#241A31 0%,#181122 100%);color:#fff;border:1px solid rgba(245,196,90,.18);box-shadow:0 18px 40px rgba(37,29,53,.14);transition:transform .25s,box-shadow .25s}
.egy-step:hover{transform:translateY(-5px);box-shadow:0 26px 54px rgba(37,29,53,.22)}
.egy-step::after{content:"";position:absolute;right:-50px;bottom:-60px;width:160px;height:160px;border-radius:50%;background:radial-gradient(circle,rgba(245,196,90,.15),transparent 70%);pointer-events:none}
.egy-step__num{display:block;margin-bottom:16px;font-size:60px;font-weight:700;line-height:1;letter-spacing:-.05em;color:var(--gold)}
.egy-step__icon{display:grid;place-items:center;width:52px;height:52px;border-radius:50%;margin-bottom:20px;background:rgba(245,196,90,.1);border:1px solid rgba(245,196,90,.35);color:var(--gold)}
.egy-step__icon svg{width:24px;height:24px}
.egy-step h3{font-size:26px;margin-bottom:9px;color:#fff}
.egy-step p{font-size:17px;line-height:1.55;color:rgba(255,255,255,.72)}

/* ---------- Ночь и золото: команда ---------- */
.egy-team{position:relative;overflow:hidden;background:var(--night);color:#fff;padding:84px 0 90px}
.egy-team::before{content:"";position:absolute;width:520px;height:520px;border-radius:50%;right:-220px;top:-240px;background:radial-gradient(circle,rgba(245,196,90,.13),transparent 65%);pointer-events:none}
.egy-team .wrap{position:relative;z-index:2}
.egy-head--dark h2{color:#fff}
.egy-head--dark h2 em{color:var(--gold)}
.egy-head--dark .egy-section-kicker{color:var(--gold)}
.egy-head--dark p{color:rgba(255,255,255,.7)}
.egy-team__grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.egy-person{display:flex;align-items:center;gap:18px;padding:16px 20px 16px 16px;border-radius:22px;background:rgba(255,255,255,.05);border:1px solid rgba(245,196,90,.2);transition:transform .25s,border-color .25s,background .25s}
.egy-person:hover{transform:translateY(-4px);border-color:rgba(245,196,90,.45);background:rgba(255,255,255,.07)}
.egy-person__photo{flex:0 0 104px;width:104px;aspect-ratio:4/5;border-radius:16px;overflow:hidden;background:#2b2039}
.egy-person__photo img{width:100%;height:100%;object-fit:cover;object-position:center 20%}
.egy-person h3{font-size:22px;line-height:1.2;color:#fff;margin-bottom:3px}
.egy-person__role{display:block;font-size:15.5px;color:rgba(245,196,90,.92);margin-bottom:8px}
.egy-person__exp{display:inline-flex;padding:4px 11px;border-radius:99px;background:rgba(245,196,90,.14);border:1px solid rgba(245,196,90,.28);font-size:13px;font-weight:600;color:var(--yellow)}

/* ---------- Ночь и золото: калькулятор и финал ---------- */
.egy-final{background:var(--sand);padding:68px 0 90px}
.egy-board{display:grid;grid-template-columns:1.05fr .95fr;gap:46px;align-items:center;padding:52px 52px 54px;border-radius:36px;background:linear-gradient(140deg,#241A31 0%,#171021 100%);color:#fff;border:1px solid rgba(245,196,90,.24);box-shadow:0 30px 70px rgba(37,29,53,.22)}
.egy-board h2{font-size:clamp(38px,4.4vw,54px);color:#fff;margin-bottom:12px}
.egy-board__content p{max-width:460px;font-size:18px;line-height:1.55;color:rgba(255,255,255,.76)}
.egy-calc{margin-top:26px;max-width:500px}
.egy-calc__row{display:flex;align-items:baseline;justify-content:space-between;gap:14px;margin-bottom:12px}
.egy-calc__row label{font-size:17px;font-weight:600;color:#fff}
.egy-calc__row output{font-size:30px;font-weight:700;letter-spacing:-.02em;color:var(--gold);font-variant-numeric:tabular-nums}
.egy-calc__scale{display:flex;justify-content:space-between;margin-top:9px;font-size:14px;color:rgba(255,255,255,.56)}
.egy-calc input[type="range"]{-webkit-appearance:none;appearance:none;display:block;width:100%;height:8px;border-radius:999px;background:linear-gradient(90deg,var(--gold) 0%,var(--gold) var(--fill,15.79%),rgba(255,255,255,.18) var(--fill,15.79%),rgba(255,255,255,.18) 100%);cursor:pointer}
.egy-calc input[type="range"]::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:28px;height:28px;border-radius:50%;background:#fff;border:5px solid var(--gold);box-shadow:0 3px 10px rgba(0,0,0,.35)}
.egy-calc input[type="range"]::-moz-range-track{background:transparent}
.egy-calc input[type="range"]::-moz-range-thumb{width:18px;height:18px;border-radius:50%;background:#fff;border:5px solid var(--gold);box-shadow:0 3px 10px rgba(0,0,0,.35)}
.egy-panel{padding:30px 28px;border-radius:26px;background:linear-gradient(145deg,#F8D277 0%,#E2A72F 100%);color:var(--plum);box-shadow:0 24px 50px rgba(0,0,0,.28)}
.egy-panel__label{display:block;font-size:13px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;line-height:1.35;color:rgba(37,29,53,.72)}
.egy-panel b{display:block;margin:6px 0 2px;font-size:clamp(48px,5vw,68px);font-weight:700;line-height:1.05;letter-spacing:-.045em;color:var(--plum);font-variant-numeric:tabular-nums}
.egy-panel__note{display:block;font-size:16px;color:rgba(37,29,53,.74)}
.egy-panel__actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
.egy-panel__actions .btn{flex:1 1 170px;padding:15px 18px;font-size:18px}

/* ---------- Ночь и золото: адаптив ---------- */
@media(max-width:980px){
  .egy-hero{padding:44px 0 66px}
  .egy-hero__grid{grid-template-columns:1fr;gap:42px}
  .egy-content{order:-1;max-width:none}
  .egy-media{max-width:400px}
  .egy-head{flex-direction:column;align-items:flex-start;gap:14px}
  .egy-steps__grid{grid-template-columns:1fr;gap:16px}
  .egy-team__grid{grid-template-columns:1fr}
  .egy-board{grid-template-columns:1fr;gap:32px;padding:42px 36px 44px}
}
@media(max-width:720px){
  .egy-hero{padding:32px 0 54px}
  .egy-hero__grid{gap:34px}
  .egy-title{font-size:clamp(46px,13vw,64px)}
  .egy-title span:last-child{font-size:clamp(23px,6.4vw,32px)}
  .egy-lead{font-size:17px}
  .egy-facts{gap:8px}
  .egy-fact{padding:10px 12px;gap:9px}
  .egy-fact b{font-size:15.5px}
  .egy-fact small{font-size:10px}
  .egy-fact svg{width:18px;height:18px}
  .egy-actions .btn{flex:1 1 100%}
  .egy-media{max-width:350px}
  .egy-frame{padding:6px;border-radius:220px 220px 28px 28px}
  .egy-frame img{border-radius:214px 214px 22px 22px}
  .egy-sticker{width:82px;height:82px;top:20px;right:-8px}
  .egy-sticker b{font-size:27px}
  .egy-sticker span{font-size:9px}
  .egy-count{width:94%;margin-top:-28px;padding:12px 14px;gap:8px;border-radius:18px}
  .egy-count__label{font-size:10.5px;letter-spacing:.06em;max-width:56px}
  .egy-count__cells{gap:8px}
  .egy-count__cells>div{min-width:32px}
  .egy-count__cells>div + div{padding-left:8px}
  .egy-count__cells b{font-size:22px}
  .egy-count__cells span{font-size:8.5px;letter-spacing:.03em}
  .egy-steps,.egy-team{padding:56px 0 62px}
  .egy-head{margin-bottom:30px}
  .egy-head p{font-size:17px}
  .egy-step{padding:24px 22px 26px}
  .egy-step__num{font-size:52px;margin-bottom:12px}
  .egy-step h3{font-size:24px}
  .egy-step p{font-size:16.5px}
  .egy-team__grid{gap:12px}
  .egy-person{padding:12px 14px 12px 12px;gap:14px;border-radius:18px}
  .egy-person__photo{flex-basis:84px;width:84px;border-radius:14px}
  .egy-person h3{font-size:19px}
  .egy-person__role{font-size:13.5px;margin-bottom:6px}
  .egy-person__exp{font-size:12px;padding:3px 9px}
  .egy-final{padding:48px 0 64px}
  .egy-board{padding:32px 20px 26px;border-radius:28px;gap:28px}
  .egy-calc__row output{font-size:24px}
  .egy-panel{padding:24px 20px 22px;border-radius:22px}
  .egy-panel b{font-size:48px}
  .egy-panel__actions{flex-direction:column}
  .egy-panel__actions .btn{width:100%;flex:none}
}
@media(max-width:380px){
  .egy-count__label{display:none}
  .egy-count__cells{width:100%;justify-content:space-between}
}

</style>
<noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body class="theme-egypt-v2">
<a class="skip-link" href="#main">Перейти к содержанию</a>
<div class="progress" id="progress"></div>

<header class="site-header" id="header">
  <div class="wrap site-header__in">
    <a class="logo" href="./" aria-label="ТурВишенка — на главную">
      <img src="assets/logo-white.png" alt="" width="39" height="40">
      <span class="logo__text">
        <b>ТурВишенка</b>
        <small>туры с кэшбэком</small>
      </span>
    </a>

    <div class="site-header__actions">
      <a class="site-header__phone" href="tel:<?= e($phoneHref) ?>" data-track="phone_header">
        <?= icon('phone') ?>
        <span><?= e($phoneDisplay) ?></span>
      </a>
      <a class="btn btn--primary site-header__cta" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="header_max">
        Перейти в MAX <?= icon('arrow-right') ?>
      </a>
    </div>
  </div>
</header>

<main id="main">
  <section class="hero egy-hero">
    <div class="wrap egy-hero__grid">
      <div class="egy-media reveal">
        <div class="egy-frame">
          <img src="<?= e($tour['image']) ?>" alt="<?= e($tour['alt']) ?>" width="<?= (int)$tour['imageWidth'] ?>" height="<?= (int)$tour['imageHeight'] ?>" style="object-position:<?= e($tour['imagePos']) ?>" fetchpriority="high">
          <span class="egy-sticker"><b><?= (int)$cashbackPercent ?>%</b><span>кэшбэк</span></span>
        </div>
        <div class="egy-count" aria-label="Обратный отсчёт до вылета" aria-live="off">
          <span class="egy-count__label">До вылета</span>
          <div class="egy-count__cells">
            <div><b id="cd-d"><?= str_pad((string)$daysToTour, 2, '0', STR_PAD_LEFT) ?></b><span>дней</span></div>
            <div><b id="cd-h">00</b><span>часов</span></div>
            <div><b id="cd-m">00</b><span>минут</span></div>
            <div><b id="cd-s">00</b><span>секунд</span></div>
          </div>
        </div>
      </div>

      <div class="egy-content">
        <span class="egy-kicker"><?= e($tour['month']) ?> · Омск</span>
        <h1 class="egy-title">
          <span><?= e($tour['country']) ?></span>
          <span>с кэшбэком <em><?= (int)$cashbackPercent ?>%</em></span>
        </h1>
        <p class="egy-lead"><?= e($tour['place']) ?>: <?= e($tour['note']) ?>. Вылет из Омска — покупайте тур и возвращайте <b><?= (int)$cashbackPercent ?>% стоимости</b> сертификатом на следующий отдых.</p>

        <div class="egy-facts">
          <div class="egy-fact"><?= icon('calendar') ?><span><small>Вылет</small><b><?= e($tourDateLabel) ?></b></span></div>
          <div class="egy-fact"><?= icon('moon') ?><span><small>Длительность</small><b><?= e($nightsLabel) ?></b></span></div>
          <div class="egy-fact"><?= icon('plane') ?><span><small>Туроператор</small><b><?= e($tour['operator']) ?></b></span></div>
          <div class="egy-fact"><?= icon('map-pin') ?><span><small>Курорт</small><b><?= e($tour['place']) ?></b></span></div>
        </div>

        <div class="egy-actions">
          <a class="btn btn--yellow btn--lg" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="hero_max">
            Перейти в MAX <?= icon('arrow-right') ?>
          </a>
          <button class="btn egy-btn-ghost btn--lg" type="button" data-open-request data-track="hero_request">
            Оставить заявку <?= icon('message') ?>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="egy-steps" id="how">
    <div class="wrap">
      <div class="egy-head reveal">
        <div>
          <span class="egy-section-kicker">Как это работает</span>
          <h2>Три шага до кэшбэка <em><?= (int)$cashbackPercent ?>%</em></h2>
        </div>
        <p>Подписка в MAX, оплата тура — и сертификат на следующий отдых ваш.</p>
      </div>

      <div class="egy-steps__grid">
        <article class="egy-step reveal">
          <span class="egy-step__num">01</span>
          <div class="egy-step__icon"><?= icon('users') ?></div>
          <h3>Подпишитесь</h3>
          <p>На каналы «ТурВишенка» и «Ехать Отдыхать» в MAX. Это главное условие участия.</p>
        </article>
        <article class="egy-step reveal" style="--d:.06s">
          <span class="egy-step__num">02</span>
          <div class="egy-step__icon"><?= icon('wallet') ?></div>
          <h3>Оплатите тур</h3>
          <p>Полностью оплатите тур из программы месяца и отправляйтесь в поездку.</p>
        </article>
        <article class="egy-step reveal" style="--d:.12s">
          <span class="egy-step__num">03</span>
          <div class="egy-step__icon"><?= icon('gift') ?></div>
          <h3>Получите <?= (int)$cashbackPercent ?>%</h3>
          <p>Через <?= (int)$certDays ?> дней после завершения тура — сертификат на следующий отдых.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="egy-team" id="team">
    <div class="wrap">
      <div class="egy-head egy-head--dark reveal">
        <div>
          <span class="egy-section-kicker">Команда «Омсктур»</span>
          <h2>Люди, которые <em>рядом</em></h2>
        </div>
        <p>Более 10 турменеджеров с опытом от 7 до 16 лет. Помогут выбрать тур, оформить документы и получить сертификат.</p>
      </div>

      <div class="egy-team__grid">
        <?php foreach ($team as $index => $person): ?>
        <article class="egy-person reveal" style="--d:<?= ($index % 4) * 0.06 ?>s">
          <div class="egy-person__photo">
            <img src="<?= e($person['image']) ?>" alt="<?= e($person['alt']) ?>" loading="lazy" width="620" height="720">
          </div>
          <div>
            <h3><?= e($person['name']) ?></h3>
            <span class="egy-person__role"><?= e($person['role']) ?></span>
            <span class="egy-person__exp"><?= e($person['experience']) ?></span>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="egy-final" id="cashback">
    <div class="wrap">
      <div class="egy-board reveal">
        <div class="egy-board__content">
          <span class="egy-section-kicker" style="color:var(--gold)">Кэшбэк <?= (int)$cashbackPercent ?>%</span>
          <h2>Сколько вернём вам?</h2>
          <p>Передвиньте ползунок — посчитаем <?= (int)$cashbackPercent ?>% от стоимости тура.</p>
          <div class="egy-calc">
            <div class="egy-calc__row">
              <label for="calcRange">Стоимость тура</label>
              <output id="calcPrice" for="calcRange"><?= money($examplePrice) ?> ₽</output>
            </div>
            <input type="range" id="calcRange" min="50000" max="1000000" step="10000" value="<?= (int)$examplePrice ?>">
            <div class="egy-calc__scale"><span>50 000 ₽</span><span>1 000 000 ₽</span></div>
          </div>
        </div>

        <div class="egy-panel">
          <span class="egy-panel__label">Ваш сертификат на следующий отдых</span>
          <b id="calcCert" aria-live="polite"><?= money((int)($examplePrice * $cashbackPercent / 100)) ?> ₽</b>
          <span class="egy-panel__note"><?= (int)$cashbackPercent ?>% от стоимости тура</span>
          <div class="egy-panel__actions">
            <a class="btn btn--primary" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="final_max">
              Перейти в MAX <?= icon('arrow-right') ?>
            </a>
            <button class="btn btn--light" type="button" data-open-request data-track="final_request">Оставить заявку</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="wrap">
    <div class="footer__top">
      <div class="footer__brand">
        <a class="logo logo--light" href="./" aria-label="ТурВишенка — на главную">
          <img src="assets/logo-white.png" alt="" width="39" height="40">
          <span class="logo__text">
            <b>ТурВишенка</b>
            <small>туры с кэшбэком</small>
          </span>
        </a>
        <p>ТурВишенка — туры с кэшбэком <?= (int)$cashbackPercent ?>% на следующий отдых. Проект ООО «Омсктур».</p>
      </div>

      <div>
        <h4>Разделы</h4>
        <nav class="footer__nav" aria-label="Навигация в футере">
          <a href="#how">Как получить кэшбэк</a>
          <a href="#team">Команда</a>
          <a href="#cashback">Посчитать кэшбэк</a>
          <a href="./">Все туры ТурВишенки</a>
          <a href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="footer_calendar">Календарь вылетов</a>
        </nav>
      </div>

      <div>
        <h4>Контакты</h4>
        <div class="footer__contacts">
          <span class="footer__contact"><?= icon('phone') ?><a href="tel:<?= e($phoneHref) ?>" data-track="phone_footer"><?= e($phoneDisplay) ?></a></span>
          <span class="footer__contact"><?= icon('mail') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></span>
          <span class="footer__contact"><?= icon('map-pin') ?><span>г. Омск, пр. Маркса, 4 (Дом Союзов), офисы 109, 111</span></span>
          <span class="footer__contact"><?= icon('building') ?><span>ул. Герцена, 3</span></span>
        </div>
      </div>
    </div>

    <div class="footer__bottom">
      <span>© 2002—<?= date('Y') ?> ООО «Омсктур». РТО 016853. Не является публичной офертой.</span>
      <span><a href="<?= e($siteUrl) ?>/prices/politika.php" target="_blank" rel="noopener">Политика обработки персональных данных</a></span>
    </div>
  </div>
</footer>

<dialog class="request-modal" id="requestModal" aria-labelledby="requestModalTitle">
  <div class="request-modal__inner">
    <button class="request-modal__close" type="button" data-close-request aria-label="Закрыть">&times;</button>
    <div class="request-modal__head">
      <span class="request-modal__kicker">Заявка на подбор тура</span>
      <h2 id="requestModalTitle">Заявка на тур в <?= e($tour['country_to']) ?></h2>
      <p>Оставьте заявку — менеджер «Омсктур» свяжется с вами, подберёт тур и расскажет про кэшбэк <?= (int)$cashbackPercent ?>%.</p>
    </div>

    <form class="request-form" id="requestForm" novalidate>
      <div class="request-form__grid">
        <label class="request-field request-field--full">
          <span>Ваше имя <i>*</i></span>
          <input type="text" id="reqName" name="NAME" autocomplete="name" placeholder="Например, Анна" required>
          <small class="request-field__error" data-error-for="NAME"></small>
        </label>

        <label class="request-field">
          <span>Способ связи <i>*</i></span>
          <select id="reqType" name="TYPE" required>
            <option value="256">Перезвонить по телефону</option>
            <option value="257">Написать в Telegram</option>
            <option value="258">Написать в Max</option>
          </select>
        </label>

        <label class="request-field" id="reqPhoneField">
          <span>Телефон <i>*</i></span>
          <input type="tel" id="reqPhone" name="PHONE" inputmode="tel" autocomplete="tel" placeholder="+7 (___) ___-__-__" required>
          <small class="request-field__error" data-error-for="PHONE"></small>
        </label>

        <label class="request-field" id="reqTelegramField" hidden>
          <span>Никнейм в Telegram <i>*</i></span>
          <input type="text" id="reqTelegram" name="TELEGRAM" autocomplete="off" placeholder="@username">
          <small class="request-field__error" data-error-for="TELEGRAM"></small>
        </label>

        <label class="request-field request-field--full">
          <span>Направление</span>
          <select id="reqDirection" name="DIRECTION">
            <option value="<?= e($tour['country']) ?>" selected><?= e($tour['country']) ?></option>
          </select>
        </label>

        <label class="request-field request-field--full">
          <span>Пожелания</span>
          <textarea id="reqQuestion" name="QUESTION" rows="4" maxlength="1000" placeholder="Даты, бюджет, отель, город вылета — всё, что важно"></textarea>
        </label>
      </div>

      <label class="request-agreement" for="reqAgreement">
        <input type="checkbox" id="reqAgreement" name="AGREEMENT" required>
        <span>Я согласен на <a href="https://www.omsktour.ru/prices/politika.php" target="_blank" rel="noopener">обработку моих персональных данных</a></span>
      </label>
      <small class="request-field__error" data-error-for="AGREEMENT"></small>

      <div class="request-form__alert" id="requestFormAlert" role="alert" hidden></div>

      <button class="btn btn--primary btn--lg request-form__submit" id="requestSubmit" type="submit">Отправить заявку</button>
      <p class="request-form__note">Заявка бесплатная. Менеджер свяжется с вами в рабочее время.</p>
    </form>

    <div class="request-success" id="requestSuccess" hidden>
      <div class="request-success__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
      </div>
      <h3>Заявка отправлена!</h3>
      <p>Спасибо! Менеджер «Омсктур» свяжется с вами в ближайшее время, подберёт тур в <?= e($tour['country_to']) ?> и расскажет про кэшбэк <?= (int)$cashbackPercent ?>%.</p>
      <button class="btn btn--primary request-success__close" type="button" data-close-request>Хорошо</button>
    </div>
  </div>
</dialog>

<div class="sticky" id="sticky">
  <div class="sticky__in">
    <div class="sticky__text">
      <b><?= e($tour['country']) ?> с кэшбэком <?= (int)$cashbackPercent ?>%</b>
      <span><?= e($tour['month']) ?> · <?= e($nightsLabel) ?> · <?= e($tour['operator']) ?></span>
    </div>
    <button class="btn btn--light" type="button" data-open-request data-track="sticky_request">Оставить заявку</button>
    <a class="btn btn--yellow" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="sticky_max">Перейти в MAX <?= icon('arrow-right') ?></a>
  </div>
</div>

<script>
(function () {
  'use strict';

  var CHANNEL      = <?= json_encode($channelUrl) ?>;
  var CASHBACK     = <?= (int)$cashbackPercent ?>;
  var UTM          = <?= json_encode((object)$utm, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
  var MI           = <?= (int)$metrikaId ?>;
  var LANDING      = <?= json_encode($tour['key']) ?>;
  var TOUR_TS      = <?= (int)$tourTs ?>;
  var FORM_PAGE    = <?= json_encode($formPage, JSON_UNESCAPED_UNICODE) ?>;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Аналитика ---------- */
  window.dataLayer = window.dataLayer || [];
  function track(event, params, sendGoal) {
    var data = Object.assign({event: event, page: 'turvishenka', landing: LANDING}, params || {});
    window.dataLayer.push(data);
    if (sendGoal !== false && MI && window.ym) {
      try { window.ym(MI, 'reachGoal', event); } catch (e) {}
    }
  }
  track('turvishenka_view');

  document.addEventListener('click', function (event) {
    var el = event.target.closest('[data-track]');
    if (!el) return;
    var isMaxLink = el.closest('a[href*="max.ru"]');
    track('turvishenka_' + el.getAttribute('data-track'), {}, !isMaxLink);
  });

  /* ---------- UTM для ссылок в MAX ---------- */
  function withUtm(url) {
    try {
      var u = new URL(url);
      Object.keys(UTM || {}).forEach(function (key) {
        if (UTM[key]) u.searchParams.set(key, UTM[key]);
      });
      return u.toString();
    } catch (e) {
      return url;
    }
  }
  document.querySelectorAll('a[href]').forEach(function (a) {
    var href = a.getAttribute('href') || '';
    if (href.indexOf('https://max.ru/') === 0) {
      a.setAttribute('href', withUtm(href));
    }
  });


  /* ---------- Таймер до вылета ---------- */
  var cd = {
    d: document.getElementById('cd-d'),
    h: document.getElementById('cd-h'),
    m: document.getElementById('cd-m'),
    s: document.getElementById('cd-s')
  };
  function pad2(n) { return (n < 10 ? '0' : '') + n; }
  function renderCountdown() {
    if (!cd.d) return;
    var diff = TOUR_TS - Math.floor(Date.now() / 1000);
    if (diff <= 0) {
      cd.d.textContent = cd.h.textContent = cd.m.textContent = cd.s.textContent = '00';
      return;
    }
    cd.d.textContent = pad2(Math.floor(diff / 86400));
    cd.h.textContent = pad2(Math.floor((diff % 86400) / 3600));
    cd.m.textContent = pad2(Math.floor((diff % 3600) / 60));
    cd.s.textContent = pad2(diff % 60);
  }
  renderCountdown();
  window.setInterval(renderCountdown, 1000);

  /* ---------- Калькулятор кэшбэка ---------- */
  var range = document.getElementById('calcRange');
  var priceOut = document.getElementById('calcPrice');
  var certOut = document.getElementById('calcCert');
  function ruNum(n) { return Math.round(n).toLocaleString('ru-RU'); }
  function updateCalc() {
    if (!range) return;
    var value = Number(range.value) || 0;
    var cert = value * CASHBACK / 100;
    var min = Number(range.min) || 0;
    var max = Number(range.max) || 100;
    var fill = ((value - min) / (max - min)) * 100;
    range.style.setProperty('--fill', fill + '%');
    if (priceOut) priceOut.textContent = ruNum(value) + ' ₽';
    if (certOut) certOut.textContent = ruNum(cert) + ' ₽';
  }
  if (range) {
    range.addEventListener('input', updateCalc);
    updateCalc();
  }

  /* ---------- Прогресс, тень шапки и липкая плашка ---------- */
  var progress = document.getElementById('progress');
  var sticky = document.getElementById('sticky');
  var header = document.getElementById('header');
  var hero = document.querySelector('.hero');
  function onScroll() {
    var y = window.scrollY || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.width = (height > 0 ? (y / height) * 100 : 0) + '%';
    if (sticky) sticky.classList.toggle('show', y > (hero ? hero.offsetHeight * 0.5 : 360));
    if (header) header.classList.toggle('is-scrolled', y > 8);
  }
  window.addEventListener('scroll', onScroll, {passive: true});
  onScroll();

  /* ---------- Появление блоков ---------- */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, {threshold: 0.12});
    document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- Возврат из MAX ---------- */
  if (document.referrer && /max\.ru/.test(document.referrer)) {
    track('turvishenka_return_from_max');
  }
})();
</script>
<script>
(function () {
  'use strict';

  var dialog = document.getElementById('requestModal');
  if (!dialog) return;

  var form = document.getElementById('requestForm');
  var successBlock = document.getElementById('requestSuccess');
  var alertBox = document.getElementById('requestFormAlert');
  var submitBtn = document.getElementById('requestSubmit');
  var nameInput = document.getElementById('reqName');
  var typeSelect = document.getElementById('reqType');
  var phoneField = document.getElementById('reqPhoneField');
  var phoneInput = document.getElementById('reqPhone');
  var telegramField = document.getElementById('reqTelegramField');
  var telegramInput = document.getElementById('reqTelegram');
  var directionSelect = document.getElementById('reqDirection');
  var questionInput = document.getElementById('reqQuestion');
  var agreementInput = document.getElementById('reqAgreement');

  var REMOTE_ENDPOINT = 'https://www.omsktour.ru/local/components/app/form/data.php';
  var SAME_ORIGIN_ENDPOINT = '/local/components/app/form/data.php';
  var FORM_KEY = 'e0432da499cf962e93645cf8cc0f58e6';
  var METRIKA_ID = <?= (int)$metrikaId ?>;

  var sameOrigin = /(^|\.)omsktour\.ru$/i.test(window.location.hostname);
  var lastTrigger = null;
  var submitted = false;
  var loading = false;
  var submitLabel = submitBtn ? submitBtn.textContent : 'Отправить заявку';
  var landingId = <?= json_encode($tour['key']) ?>;
  var formPageName = <?= json_encode($formPage, JSON_UNESCAPED_UNICODE) ?>;

  function errorFor(code) {
    return dialog.querySelector('[data-error-for="' + code + '"]');
  }

  function setError(code, message) {
    var node = errorFor(code);
    if (node) node.textContent = message;
  }

  function clearErrors() {
    dialog.querySelectorAll('[data-error-for]').forEach(function (node) {
      node.textContent = '';
    });
    dialog.querySelectorAll('.request-field.has-error').forEach(function (field) {
      field.classList.remove('has-error');
    });
  }

  function markField(input) {
    if (!input) return;
    var field = input.closest('.request-field');
    if (field) field.classList.add('has-error');
  }

  function digitsOnly(value) {
    return String(value || '').replace(/\D/g, '');
  }

  function normalizePhone(value) {
    var digits = digitsOnly(value);
    if (digits.charAt(0) === '8') digits = '7' + digits.slice(1);
    if (digits.length === 10) digits = '7' + digits;
    return digits;
  }

  function formatPhone(value) {
    var digits = digitsOnly(value);
    if (!digits) return '';
    if (digits.charAt(0) === '8') digits = '7' + digits.slice(1);
    if (digits.charAt(0) !== '7') digits = '7' + digits;
    digits = digits.slice(0, 11);

    var out = '+7';
    if (digits.length > 1) out += ' (' + digits.slice(1, 4);
    if (digits.length >= 5) out += ') ' + digits.slice(4, 7);
    if (digits.length >= 8) out += '-' + digits.slice(7, 9);
    if (digits.length >= 10) out += '-' + digits.slice(9, 11);
    return out;
  }

  function updateContactFields() {
    var isTelegram = typeSelect.value === '257';
    if (phoneField) phoneField.hidden = isTelegram;
    if (telegramField) telegramField.hidden = !isTelegram;
    if (phoneInput) phoneInput.required = !isTelegram;
    if (telegramInput) telegramInput.required = isTelegram;
    setError('PHONE', '');
    setError('TELEGRAM', '');
    if (phoneField) phoneField.classList.remove('has-error');
    if (telegramField) telegramField.classList.remove('has-error');
  }

  function buildQuestion() {
    var direction = directionSelect ? directionSelect.value.trim() : '';
    var wishes = questionInput ? questionInput.value.trim() : '';
    var parts = [];

    if (direction) {
      parts.push('Направление: ' + direction + ' с кэшбэком <?= (int)$cashbackPercent ?>%.');
    }
    if (wishes) {
      parts.push('Пожелания: ' + wishes);
    }

    return parts.join(' ') || 'Заявка с лендинга «ТурВишенка».';
  }

  function getUtmParams() {
    var params = {};
    var search = new URLSearchParams(window.location.search);
    ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function (key) {
      var value = search.get(key);
      if (value) params[key] = value;
    });
    return params;
  }

  function validate() {
    clearErrors();
    var valid = true;
    var name = nameInput ? nameInput.value.trim() : '';

    if (name.length < 2) {
      setError('NAME', 'Укажите имя — минимум 2 символа');
      markField(nameInput);
      valid = false;
    } else if (!/^[А-Яа-яЁёA-Za-z\s-]+$/.test(name)) {
      setError('NAME', 'Имя может содержать буквы, пробел и дефис');
      markField(nameInput);
      valid = false;
    }

    if (typeSelect && typeSelect.value === '257') {
      var telegram = telegramInput ? telegramInput.value.trim() : '';
      if (telegram.length < 2) {
        setError('TELEGRAM', 'Укажите никнейм в Telegram');
        markField(telegramInput);
        valid = false;
      }
    } else {
      var phone = normalizePhone(phoneInput ? phoneInput.value : '');
      if (!/^7\d{10}$/.test(phone)) {
        setError('PHONE', 'Введите телефон в формате +7 (___) ___-__-__');
        markField(phoneInput);
        valid = false;
      }
    }

    if (agreementInput && !agreementInput.checked) {
      setError('AGREEMENT', 'Нужно согласие на обработку персональных данных');
      valid = false;
    }

    if (!valid) {
      var firstInvalid = dialog.querySelector('.request-field.has-error input, .request-field.has-error select, .request-field.has-error textarea');
      if (firstInvalid) {
        firstInvalid.focus();
      } else if (agreementInput) {
        agreementInput.focus();
      }
    }

    return valid;
  }

  function trackRequest() {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: 'turvishenka_request',
      page: 'turvishenka',
      landing: landingId,
      direction: directionSelect ? directionSelect.value : ''
    });
    if (window.ym) {
      try { window.ym(METRIKA_ID, 'reachGoal', 'turvishenka_request'); } catch (e) {}
    }
  }

  function resetForm() {
    if (!form) return;
    form.reset();
    form.hidden = false;
    if (successBlock) successBlock.hidden = true;
    if (alertBox) {
      alertBox.hidden = true;
      alertBox.textContent = '';
    }
    clearErrors();
    updateContactFields();
    submitted = false;
  }

  function openModal(trigger) {
    lastTrigger = trigger || null;
    if (submitted) resetForm();
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
    } else {
      dialog.setAttribute('open', '');
    }
    document.body.classList.add('modal-open');
    window.setTimeout(function () {
      if (nameInput) nameInput.focus();
    }, 50);
  }

  function handleClosed() {
    document.body.classList.remove('modal-open');
    if (submitted) resetForm();
    if (lastTrigger && typeof lastTrigger.focus === 'function') {
      lastTrigger.focus();
    }
    lastTrigger = null;
  }

  function closeModal() {
    if (typeof dialog.close === 'function' && dialog.open) {
      dialog.close();
    } else {
      dialog.removeAttribute('open');
      handleClosed();
    }
  }

  document.querySelectorAll('[data-open-request]').forEach(function (trigger) {
    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      openModal(trigger);
    });
  });

  dialog.querySelectorAll('[data-close-request]').forEach(function (button) {
    button.addEventListener('click', closeModal);
  });

  dialog.addEventListener('click', function (event) {
    if (event.target === dialog) closeModal();
  });

  dialog.addEventListener('close', handleClosed);

  if (typeSelect) {
    typeSelect.addEventListener('change', updateContactFields);
  }

  if (phoneInput) {
    phoneInput.setAttribute('placeholder', '+7 (___) ___-__-__');
    phoneInput.addEventListener('input', function () {
      phoneInput.value = formatPhone(phoneInput.value);
    });
  }

  if (telegramInput) {
    telegramInput.addEventListener('input', function () {
      if (telegramInput.value.trim()) setError('TELEGRAM', '');
    });
  }

  if (agreementInput) {
    agreementInput.addEventListener('change', function () {
      if (agreementInput.checked) setError('AGREEMENT', '');
    });
  }

  if (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (loading || !validate()) return;

      var type = typeSelect ? typeSelect.value : '256';
      var name = nameInput ? nameInput.value.trim() : '';
      var phone = type === '257' ? '' : '+' + normalizePhone(phoneInput ? phoneInput.value : '');
      var telegram = type === '257' && telegramInput ? telegramInput.value.trim() : '';
      var formData = new FormData();

      formData.append('TYPE', type);
      formData.append('NAME', name);
      formData.append('PHONE', phone);
      formData.append('TELEGRAM', telegram);
      formData.append('QUESTION', buildQuestion());
      formData.append('AGREEMENT', 'true');
      formData.append('PAGE', formPageName);
      formData.append('PAGE_URL', window.location.href);

      var utm = getUtmParams();
      Object.keys(utm).forEach(function (key) {
        formData.append(key, utm[key]);
      });

      formData.append('formId', '12');
      formData.append('formType', 'request-order');
      formData.append('action', 'submitForm');
      formData.append('key', FORM_KEY);

      loading = true;
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправляем…';
      }
      if (alertBox) alertBox.hidden = true;

      var request = sameOrigin
        ? fetch(SAME_ORIGIN_ENDPOINT, { method: 'POST', body: formData, credentials: 'same-origin' })
        : fetch(REMOTE_ENDPOINT, { method: 'POST', mode: 'no-cors', body: formData });

      request.then(function (response) {
        if (!sameOrigin) return null;
        return response.json();
      }).then(function (data) {
        if (sameOrigin && (!data || data.status !== 'success')) {
          throw new Error((data && data.message) || 'Не удалось отправить заявку');
        }

        submitted = true;
        if (form) form.hidden = true;
        if (successBlock) successBlock.hidden = false;
        dialog.scrollTop = 0;
        trackRequest();
      }).catch(function () {
        if (alertBox) {
          alertBox.textContent = 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам: +7 (3812) 43-38-38.';
          alertBox.hidden = false;
        }
      }).finally(function () {
        loading = false;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitLabel;
        }
      });
    });
  }

  updateContactFields();
})();
</script>
</body>
</html>
