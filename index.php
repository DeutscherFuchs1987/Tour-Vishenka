<?php

$channelUrl   = 'https://max.ru/id5503075509_biz/AaJEktyRXPw';     // общий переход в MAX
$communityUrl = 'https://max.ru/id5503075509_biz/AaJEktyRXPw';                          // канал «Ехать Отдыхать» в MAX
$calendarUrl  = 'https://max.ru/id5503075509_biz/AaJEktyRXPw';     // туры и календарь вылетов
$siteUrl      = 'https://www.omsktour.ru';
$pageUrl      = 'https://www.omsktour.ru/turvishenka/';            // адрес этой страницы (для SEO/OG)
$phoneDisplay = '+7 (3812) 43-38-38';
$phoneHref    = '+73812433838';
$email        = 'info@omsktour.ru';
$metrikaId    = '10094590';                                        // ID Яндекс.Метрики сайта
$pageUrl      = rtrim($pageUrl, '/') . '/';
$maxAttrs     = 'onclick="ym(' . (int)$metrikaId . ',\'reachGoal\',\'turvishenka_max\');" target="_blank" rel="noopener"';

$cashbackPercent = 10;         // размер кэшбэка
$certDays        = 5;          // через сколько дней после тура выдаём сертификат
$examplePrice    = 200000;     // пример стоимости тура
$exampleCert     = 20000;      // пример сертификата

$tours = [
    [
        'country'  => 'Таиланд',
        'month'    => 'Февраль 2027',
        'date'     => '2027-02-19',
        'nights'   => 11,
        'operator' => 'ANEX Tour',
        'note'     => 'Пхукет · пляжи и экскурсии',
        'image'    => 'assets/thailand.jpg',
        'alt'      => 'Таиланд — храм и тропическая природа',
    ],
    [
        'country'  => 'Египет',
        'month'    => 'Март 2027',
        'date'     => '2027-03-21',
        'nights'   => 10,
        'operator' => 'Coral Travel',
        'note'     => 'Красное море · дайвинг и пляжи',
        'image'    => 'assets/egypt.jpg',
        'alt'      => 'Египет — пирамиды и верблюд',
    ],
    [
        'country'  => 'Турция',
        'month'    => 'Апрель 2027',
        'date'     => '2027-04-29',
        'nights'   => 6,
        'operator' => 'Coral Travel',
        'note'     => 'Анталья · море и всё включено',
        'image'    => 'assets/turkey.jpg',
        'alt'      => 'Турция — уютный город у моря',
    ],
];

$spend = [
    [
        'title' => 'Путёвки по Омской области',
        'text'  => 'Отдых выходного дня, базы отдыха и короткие путешествия по родному краю.',
        'image' => 'assets/omsk-oblast.jpg',
        'icon'  => 'tent',
        'alt'   => 'Природа Омской области',
    ],
    [
        'title' => 'Авиа и ЖД билеты',
        'text'  => 'Подберём и оформим билеты в любую точку России и за рубеж.',
        'image' => 'assets/avia.webp',
        'icon'  => 'ticket',
        'alt'   => 'Самолёт в аэропорту',
    ],
    [
        'title' => 'Туры по России',
        'text'  => 'Алтай, Байкал, Кавказ, Санкт-Петербург и другие маршруты.',
        'image' => 'assets/altay.webp',
        'icon'  => 'mountain',
        'alt'   => 'Горное озеро на Алтае',
    ],
    [
        'title' => 'Туры за границу',
        'text'  => 'Таиланд, Египет, Турция и другие направления — пляжи и впечатления.',
        'image' => 'assets/beach.jpg',
        'icon'  => 'globe',
        'alt'   => 'Пхукет, Таиланд',
    ],
    [
        'title' => 'Санатории и лечение',
        'text'  => 'Оздоровление, восстановление и санаторно-курортные программы.',
        'image' => 'assets/kavminvody.jpg',
        'icon'  => 'heart',
        'alt'   => 'Природа Кавказских Минеральных Вод',
    ],
    [
        'title' => 'Экскурсии',
        'text'  => 'Групповые и индивидуальные экскурсии — от города до другой страны.',
        'image' => 'assets/excursions.webp',
        'icon'  => 'camera',
        'alt'   => 'Экскурсия по городу',
    ],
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
    $mod10 = $n % 10;
    $mod100 = $n % 100;
    if ($mod10 === 1 && $mod100 !== 11) {
        return 'ночь';
    }
    if (in_array($mod10, [2, 3, 4], true) && !in_array($mod100, [12, 13, 14], true)) {
        return 'ночи';
    }
    return 'ночей';
}

/**
 * Волнообразный переход между секциями.
 */
function wave_sep(string $from, string $to, string $accent = ''): string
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

/**
 * Инлайн-SVG иконка (Lucide, MIT).
 */
function icon(string $name, string $class = '', int $size = 24): string
{
    static $paths = [
        'arrow-right'  => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'arrow-left'   => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
        'arrow-down'   => '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>',
        'chevron-right'=> '<path d="m9 18 6-6-6-6"/>',
        'check'        => '<path d="M20 6 9 17l-5-5"/>',
        'plane'        => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
        'calendar'     => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        'moon'         => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
        'map-pin'      => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'gift'         => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
        'percent'      => '<line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
        'clock'        => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'wallet'       => '<path d="M19 7V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/><path d="M21 12a2 2 0 0 0-2-2h-5a2 2 0 0 0 0 4h5a2 2 0 0 0 2-2Z"/>',
        'ticket'       => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
        'heart'        => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
        'camera'       => '<path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/>',
        'users'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'building'     => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        'shield'       => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'sparkles'     => '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>',
        'globe'        => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'mountain'     => '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/>',
        'tent'         => '<path d="M3.5 21 14 3"/><path d="M20.5 21 10 3"/><path d="M15.5 21 12 15l-3.5 6"/><path d="M2 21h20"/>',
        'umbrella'     => '<path d="M22 12a10.06 10.06 0 0 0-20 0Z"/><path d="M12 12v8a2 2 0 0 0 4 0"/><path d="M12 2v1"/>',
        'star'         => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
        'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'         => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'external'     => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        'info'         => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        'compass'      => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'close'        => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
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
$tz    = new DateTimeZone('Europe/Moscow');
$today = new DateTime('today', $tz);

$nextTour   = null;
$nextTourDt = null;

foreach ($tours as $tour) {
    $dt = DateTime::createFromFormat('!Y-m-d', $tour['date'], $tz);
    if (!$dt || $dt < $today) {
        continue;
    }
    if ($nextTour === null || $dt < $nextTourDt) {
        $nextTour   = $tour;
        $nextTourDt = $dt;
    }
}

if ($nextTour === null) {
    $nextTour = end($tours);
    $nextTourDt = DateTime::createFromFormat('!Y-m-d', $nextTour['date'], $tz) ?: new DateTime('now', $tz);
    reset($tours);
}

$nextTourTs   = $nextTourDt ? $nextTourDt->getTimestamp() : time();
$daysToFlight = max(0, (int)$today->diff($nextTourDt)->format('%a'));

$utm = [];
foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'yclid', 'vk_click_id', 'tg_click_id'] as $key) {
    if (isset($_GET[$key]) && is_string($_GET[$key])) {
        $utm[$key] = substr($_GET[$key], 0, 100);
    }
}

$amountExample = money($examplePrice);
$certExample   = money($exampleCert);

$jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type' => 'Organization',
            'name'  => 'ООО «Омсктур»',
            'url'   => $siteUrl,
            'logo'  => $pageUrl . 'assets/logo-color.png',
            'telephone' => $phoneDisplay,
            'email' => $email,
        ],
        [
            '@type' => 'WebPage',
            'name'  => 'ТурВишенка — туры с кэшбэком 10% на следующий отдых',
            'url'   => $pageUrl,
            'description' => 'Полётные программы месяца от ООО «Омсктур»: покупайте тур и возвращайте 10% сертификатом на следующий отдых.',
            'inLanguage' => 'ru-RU',
            'about' => ['@type' => 'Thing', 'name' => 'Туры с кэшбэком 10%'],
        ],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>ТурВишенка — туры с кэшбэком 10% на следующий отдых</title>
<meta name="description" content="Покупайте тур из полётной программы месяца и возвращайте 10% сертификатом на следующий отдых. Таиланд, Египет, Турция. Проект ООО «Омсктур».">
<meta name="theme-color" content="#FFF6ED">
<link rel="canonical" href="<?= e($pageUrl) ?>">

<meta property="og:type" content="website">
<meta property="og:site_name" content="ТурВишенка">
<meta property="og:title" content="ТурВишенка — туры с кэшбэком 10%">
<meta property="og:description" content="Одна полётная программа в месяц. Покупайте тур и получайте 10% сертификатом на следующий отдых.">
<meta property="og:url" content="<?= e($pageUrl) ?>">
<meta property="og:image" content="<?= e($pageUrl . 'assets/turvishenka-news.jpg') ?>">
<meta property="og:locale" content="ru_RU">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="ТурВишенка — туры с кэшбэком 10%">
<meta name="twitter:description" content="Покупайте тур из полётной программы месяца и получайте 10% сертификатом на следующий отдых.">
<meta name="twitter:image" content="<?= e($pageUrl . 'assets/turvishenka-news.jpg') ?>">

<link rel="icon" type="image/png" href="assets/logo-color.png">
<link rel="apple-touch-icon" href="assets/logo-color.png">
<link rel="preload" as="image" href="assets/hero-beach-badge.webp">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Geologica:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<noscript><style>.reveal{opacity:1;transform:none}</style></noscript>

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
  --white:#fff;
  --radius:22px;
  --radius-lg:32px;
  --shadow:0 24px 60px rgba(37,29,53,.12);
  --shadow-soft:0 12px 34px rgba(37,29,53,.08);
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
body.menu-open{overflow:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
button,input{font:inherit}
button{cursor:pointer}
h1,h2,h3{font-weight:700;line-height:1.08;letter-spacing:-.03em}
h1{font-size:clamp(42px,5.2vw,64px)}
h2{font-size:clamp(34px,4.4vw,52px)}
h3{font-size:22px}
p{font-weight:400}
::selection{background:var(--yellow);color:var(--plum)}
:focus-visible{outline:3px solid var(--yellow);outline-offset:3px}
.wrap{width:100%;max-width:1180px;margin:0 auto;padding:0 24px}
.section{position:relative;overflow:hidden;padding:92px 0;scroll-margin-top:96px}
.section > .wrap{position:relative;z-index:2}
.section--cream,.section--how,.section--about,.section--projects{background:var(--cream)}
.section--white{background:var(--cream-2)}
.section--tours{background:var(--mint-soft)}
.section--spend{background:var(--butter)}
.section--dark{position:relative;overflow:hidden;background:var(--plum);color:#fff}
.section__head{position:relative;max-width:720px;margin:0 auto 44px;text-align:center}
.section__head h2{margin-bottom:0}
.section__head p{font-size:20px;line-height:1.6;color:var(--plum-soft);max-width:680px;margin:14px auto 0}
.section--dark .section__head p{color:rgba(255,255,255,.68)}
.eyebrow{
  display:inline-flex;align-items:center;gap:8px;
  margin-bottom:14px;
  font-size:13px;font-weight:600;letter-spacing:.13em;text-transform:uppercase;
  color:var(--cherry-dark);
}
.eyebrow::before{content:"";width:22px;height:2px;border-radius:2px;background:currentColor;opacity:.7}
.eyebrow--mint{color:var(--mint)}
.eyebrow--light{color:var(--yellow)}

/* ---------- Графические элементы секций ---------- */
.section__head h2::after,
.tours__head h2::after,
.about__text h2::after{
  content:"";display:block;width:82px;height:6px;margin-top:16px;border-radius:99px;
  background:linear-gradient(90deg,var(--cherry) 0 32%,var(--yellow) 32% 64%,var(--mint) 64% 100%);
}
.section__head h2::after{margin-left:auto;margin-right:auto}
.tours__head h2::after,.about__text h2::after{margin-left:0}

.section--tours::before,
.section--tours::after,
.section--how::before,
.section--spend::before,
.section--spend::after,
.section--projects::before{
  content:"";position:absolute;border-radius:50%;pointer-events:none;z-index:0;
}
.section--tours::before{width:420px;height:420px;top:-230px;left:-170px;background:rgba(255,255,255,.4)}
.section--tours::after{width:340px;height:340px;right:-110px;bottom:-180px;background:rgba(255,200,87,.18)}
.section--how::before{width:460px;height:460px;right:-210px;top:12%;background:rgba(105,187,165,.16);filter:blur(8px)}
.section--spend::before{width:390px;height:390px;left:-170px;top:-150px;background:rgba(105,187,165,.2)}
.section--spend::after{width:330px;height:330px;right:-130px;bottom:-160px;background:rgba(229,45,79,.11)}
.section--projects::before{width:380px;height:380px;left:-180px;bottom:-160px;background:rgba(255,200,87,.18)}

.section-rays{position:absolute;z-index:1;display:flex;gap:6px;transform:rotate(-16deg);pointer-events:none}
.section-rays i{display:block;width:9px;height:40px;border-radius:99px;background:var(--yellow)}
.section-rays i:nth-child(2){height:54px;margin-top:-8px}
.section-rays i:nth-child(3){height:32px;margin-top:5px}
.section-rays--tr{top:70px;right:52px}
.section-rays--tl{top:80px;left:46px}
.section-rays--br{right:56px;bottom:76px}

.wave-sep{position:relative;z-index:1;height:96px;background:var(--from);line-height:0}
.wave-sep svg{display:block;width:100%;height:100%}

/* ---------- Кнопки ---------- */
.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:10px;
  min-height:56px;padding:15px 28px;
  border:1.5px solid transparent;border-radius:999px;
  font-size:19px;font-weight:600;line-height:1.2;text-align:center;
  transition:background .2s,color .2s,border-color .2s,transform .2s,box-shadow .2s;
  white-space:nowrap;
}
.btn svg{width:18px;height:18px;flex:0 0 auto;transition:transform .2s}
.btn:hover svg{transform:translateX(3px)}
.btn--primary{background:var(--cherry);color:#fff;box-shadow:0 10px 24px rgba(229,45,79,.24)}
.btn--primary:hover{background:var(--cherry-dark);transform:translateY(-2px);box-shadow:0 14px 30px rgba(229,45,79,.3)}
.btn--yellow{background:var(--yellow);color:var(--plum);box-shadow:0 10px 24px rgba(255,200,87,.24)}
.btn--yellow:hover{background:#FFD37A;transform:translateY(-2px)}
.btn--outline{background:transparent;border-color:rgba(37,29,53,.18);color:var(--plum)}
.btn--outline:hover{background:#fff;border-color:var(--cherry);color:var(--cherry);transform:translateY(-2px)}
.btn--light{background:#fff;color:var(--plum)}
.btn--light:hover{background:var(--cream);transform:translateY(-2px)}
.btn--ghost-light{background:transparent;border-color:rgba(255,255,255,.42);color:#fff}
.btn--ghost-light:hover{background:rgba(255,255,255,.12);transform:translateY(-2px)}
.btn--lg{min-height:64px;padding:18px 34px;font-size:21px}
.btn--block{width:100%}

/* ---------- Шапка ---------- */
.header{
  position:sticky;top:0;z-index:100;
  background:rgba(255,246,237,.9);
  -webkit-backdrop-filter:blur(16px);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--line);
  transition:box-shadow .25s;
}
.header.is-scrolled{box-shadow:0 12px 30px rgba(37,29,53,.08)}
.header__in{display:flex;align-items:center;justify-content:space-between;gap:22px;min-height:84px}
.logo{display:inline-flex;align-items:center;gap:10px;flex:0 0 auto}
.logo img{width:42px;height:auto}
.logo__text{display:flex;flex-direction:column;line-height:1}
.logo__text b{font-size:22px;font-weight:600;letter-spacing:-.025em}
.logo__text small{font-size:10.5px;font-weight:500;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-top:4px}
.logo--light .logo__text b{color:#fff}
.logo--light .logo__text small{color:rgba(255,255,255,.55)}
.nav{display:flex;align-items:center;gap:16px}
.nav a{font-size:16px;font-weight:400;color:var(--plum-soft);transition:color .2s;position:relative;white-space:nowrap}
.nav a::after{content:"";position:absolute;left:0;right:0;bottom:-6px;height:2px;border-radius:2px;background:var(--cherry);transform:scaleX(0);transition:transform .2s;transform-origin:left}
.nav a:hover{color:var(--cherry)}
.nav a:hover::after{transform:scaleX(1)}
.header__actions{display:flex;align-items:center;gap:14px}
.header__phone{display:inline-flex;align-items:center;gap:7px;font-size:16px;font-weight:500;white-space:nowrap}
.header__phone svg{width:17px;height:17px;color:var(--cherry)}
.header__phone:hover{color:var(--cherry)}
.header__cta{min-height:50px;padding:11px 22px;font-size:17px}
.burger{
  display:none;flex-direction:column;justify-content:center;gap:6px;
  width:44px;height:44px;border:1px solid var(--line);border-radius:50%;
  background:#fff;padding:0 11px;
}
.burger span{display:block;height:2px;border-radius:2px;background:var(--plum);transition:.2s}
.burger.is-open span:first-child{transform:translateY(4px) rotate(45deg)}
.burger.is-open span:last-child{transform:translateY(-4px) rotate(-45deg)}
.mobile-nav{
  display:none;flex-direction:column;gap:4px;
  position:absolute;left:0;right:0;top:100%;
  padding:14px 24px 24px;
  background:var(--cream);
  border-bottom:1px solid var(--line);
  box-shadow:0 24px 40px rgba(37,29,53,.12);
}
.mobile-nav a:not(.btn){padding:14px 0;font-size:18px;font-weight:500;border-bottom:1px solid rgba(37,29,53,.07)}
.mobile-nav .btn{margin-top:14px}
.mobile-nav__phone{display:flex;align-items:center;gap:8px;color:var(--cherry);font-weight:500;padding-top:16px!important;border:0!important}
.mobile-nav.is-open{display:flex}

/* ---------- Герой ---------- */
.hero{position:relative;overflow:hidden;padding:52px 0 104px;background:var(--cream)}
.hero__deco{position:absolute;border-radius:50%;pointer-events:none;z-index:0}
.hero__deco--mint{width:520px;height:520px;right:-140px;top:-60px;background:rgba(105,187,165,.22);filter:blur(70px)}
.hero__deco--yellow{width:300px;height:300px;left:-120px;bottom:30px;background:rgba(255,200,87,.26);filter:blur(60px)}
.hero__grid{position:relative;z-index:2;display:grid;grid-template-columns:1.04fr .96fr;gap:56px;align-items:center}
.hero__content{max-width:620px}
.hero__badge{
  display:inline-flex;align-items:center;gap:8px;
  padding:8px 14px;margin-bottom:22px;
  border:1px solid rgba(105,187,165,.45);border-radius:999px;
  background:rgba(255,255,255,.55);
  font-size:13px;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--plum-soft);
}
.hero__badge i{width:8px;height:8px;border-radius:50%;background:var(--mint);box-shadow:0 0 0 4px rgba(105,187,165,.18);display:block}
.hero h1{font-size:clamp(42px,5vw,64px);margin-bottom:22px}
.hero h1 .highlight{
  color:var(--cherry);
  background-image:linear-gradient(transparent 70%,rgba(255,200,87,.62) 70%);
  background-repeat:no-repeat;
  background-size:100% 100%;
  padding:0 2px;
  -webkit-box-decoration-break:clone;
  box-decoration-break:clone;
}
.hero__sub{max-width:590px;font-size:21px;line-height:1.6;color:var(--plum-soft)}
.hero__sub b{font-weight:500;color:var(--plum)}
.hero__actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:28px}
.hero__note{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-top:16px;font-size:16px;color:var(--plum-soft)}
.hero__note svg{width:16px;height:16px;color:var(--mint-dark)}
.hero__note span{display:inline-flex;align-items:center;gap:6px}

.benefit{
  position:relative;max-width:540px;margin-top:30px;
  padding:20px 22px;
  background:var(--cream-2);
  border:1px solid rgba(37,29,53,.08);border-radius:22px;
  box-shadow:var(--shadow-soft);
}
.benefit__label{display:flex;align-items:center;gap:6px;margin-bottom:12px;font-size:12px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.benefit__label svg{width:14px;height:14px;color:var(--yellow)}
.benefit__row{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:14px}
.benefit__item span{display:block;font-size:13px;color:var(--muted);margin-bottom:1px}
.benefit__item b{font-size:clamp(24px,2.6vw,30px);font-weight:600;letter-spacing:-.02em;line-height:1.15;white-space:nowrap}
.benefit__item--accent b{color:var(--cherry)}
.benefit__arrow{
  display:grid;place-items:center;width:38px;height:38px;border-radius:50%;
  color:var(--cherry);background:var(--cream);border:1px dashed rgba(229,45,79,.35);
}
.benefit__arrow svg{width:17px;height:17px}
.benefit__badge{
  position:absolute;top:-14px;right:20px;
  padding:6px 12px;border-radius:999px;
  background:var(--yellow);color:var(--plum);
  font-size:15px;font-weight:700;
  box-shadow:0 8px 20px rgba(37,29,53,.12);
  transform:rotate(3deg);
}
.countdown{
  display:flex;align-items:center;gap:18px;flex-wrap:wrap;
  max-width:540px;margin-top:16px;padding:13px 18px;
  background:rgba(255,255,255,.58);border:1px solid rgba(105,187,165,.42);border-radius:18px;
  box-shadow:inset 0 0 0 3px rgba(255,255,255,.28);
}
.countdown__label{font-size:10px;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);line-height:1.5}
.countdown__label b{display:block;font-size:12px;font-weight:600;letter-spacing:.02em;text-transform:none;color:var(--plum)}
.countdown__cells{display:flex;gap:7px;margin-left:auto}
.countdown__cell{min-width:42px;text-align:center}
.countdown__cell b{display:block;font-size:22px;font-weight:600;line-height:1;font-variant-numeric:tabular-nums;letter-spacing:-.02em}
.countdown__cell span{font-size:9px;text-transform:uppercase;letter-spacing:.07em;color:var(--muted)}

.next-flight{
  position:relative;z-index:2;overflow:hidden;
  display:grid;grid-template-columns:1.15fr auto auto;gap:32px;align-items:center;
  margin:52px 0 36px;padding:26px 30px;
  background:var(--cream-2);border:1px solid rgba(37,29,53,.08);border-left:7px solid var(--cherry);
  border-radius:24px;box-shadow:0 24px 60px rgba(37,29,53,.12);
}
.next-flight::after{content:"";position:absolute;right:-50px;top:-90px;width:220px;height:220px;border-radius:50%;background:rgba(105,187,165,.16);pointer-events:none}
.next-flight__info{position:relative;z-index:1}
.next-flight__eyebrow{display:inline-flex;align-items:center;gap:7px;margin-bottom:7px;font-size:13px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--cherry-dark)}
.next-flight__eyebrow svg{width:17px;height:17px}
.next-flight__info b{display:block;font-size:clamp(28px,2.8vw,36px);font-weight:600;line-height:1.15;letter-spacing:-.02em}
.next-flight__info>span:last-child{display:block;margin-top:3px;font-size:16px;color:var(--plum-soft)}
.next-flight__timer{position:relative;z-index:1;display:flex;align-items:center;gap:20px}
.next-flight__cell{min-width:70px;text-align:center}
.next-flight__cell b{display:block;font-size:clamp(42px,4.4vw,56px);font-weight:600;line-height:1;letter-spacing:-.04em;color:var(--cherry);font-variant-numeric:tabular-nums}
.next-flight__cell span{display:block;margin-top:5px;font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:var(--muted)}
.next-flight__cell + .next-flight__cell{border-left:1px solid var(--line);padding-left:18px}
.next-flight__btn{position:relative;z-index:1;flex:none}

.hero__media{position:relative;isolation:isolate;width:100%;max-width:480px;margin-left:auto}
.hero__media::before{
  content:"";position:absolute;inset:20px -20px -20px 20px;z-index:-1;
  border-radius:42px;background:var(--mint);opacity:.32;transform:rotate(2.5deg);
}

.hero__photo{
  position:relative;overflow:hidden;border-radius:36px;
  aspect-ratio:3/4;
  background:var(--plum);
  box-shadow:0 30px 70px rgba(37,29,53,.24);
}
.hero__photo>img{width:100%;height:100%;object-fit:cover}
.hero__photo::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(37,29,53,0) 0%,rgba(37,29,53,0) 55%,rgba(37,29,53,.62) 100%)}
.photo-top{position:absolute;top:18px;left:18px;right:18px;z-index:2;display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.photo-tag{
  display:inline-flex;align-items:center;gap:7px;
  padding:8px 13px;border-radius:999px;
  background:rgba(255,255,255,.94);color:var(--plum);
  font-size:13px;font-weight:600;letter-spacing:.03em;
  -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
}
.photo-tag i{width:7px;height:7px;border-radius:50%;background:var(--cherry);display:block}
.flight-card{
  position:absolute;left:18px;right:18px;bottom:18px;z-index:2;
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:18px 20px;border-radius:20px;
  background:rgba(255,255,255,.97);
  box-shadow:0 14px 30px rgba(37,29,53,.18);
  -webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);
}
.flight-card__kicker{display:block;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--cherry-dark)}
.flight-card b{display:block;margin:5px 0 4px;font-size:25px;font-weight:700;line-height:1.18}
.flight-card__meta{font-size:15px;color:var(--muted)}
.flight-card__go{
  display:grid;place-items:center;flex:0 0 auto;
  width:48px;height:48px;border-radius:50%;
  background:var(--cherry);color:#fff;transition:background .2s,transform .2s;
}
.flight-card__go svg{width:20px;height:20px}
.flight-card__go:hover{background:var(--cherry-dark);transform:translateX(3px)}
.hero__rays{position:absolute;left:-24px;top:-18px;z-index:3;display:flex;gap:5px;transform:rotate(-16deg)}
.hero__rays i{display:block;width:8px;height:32px;border-radius:999px;background:var(--yellow)}
.hero__rays i:nth-child(2){height:42px;margin-top:-6px}
.hero__rays i:nth-child(3){height:26px;margin-top:4px}
.hero__wave{position:absolute;left:0;right:0;bottom:-1px;z-index:1;width:100%;height:96px;color:var(--mint-soft)}

/* ---------- Вылеты ---------- */
.tours__head{display:flex;align-items:flex-end;justify-content:space-between;gap:28px;margin-bottom:38px}
.tours__head>div:first-child{max-width:640px}
.tours__head h2{margin-bottom:0}
.tours__head p{font-size:19px;line-height:1.6;color:var(--plum-soft);max-width:640px;margin-top:14px}
.tours__nav{display:none;gap:8px;flex:0 0 auto}
.tours__arrow{
  display:grid;place-items:center;width:46px;height:46px;border-radius:50%;
  border:1.5px solid rgba(37,29,53,.16);background:#fff;color:var(--plum);
  transition:.2s;
}
.tours__arrow svg{width:19px;height:19px}
.tours__arrow:hover:not(:disabled){border-color:var(--cherry);color:var(--cherry);transform:translateY(-2px)}
.tours__arrow:disabled{opacity:.35;cursor:default}
.tours__track{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.tour{
  --accent:var(--cherry);
  display:flex;flex-direction:column;overflow:hidden;
  background:#fff;border:1px solid rgba(37,29,53,.07);border-radius:24px;
  box-shadow:0 10px 30px rgba(37,29,53,.06);
  transition:transform .25s,box-shadow .25s,border-color .25s;
}
.tour:nth-child(2){--accent:var(--mint)}
.tour:nth-child(3){--accent:var(--yellow)}
.tour:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:transparent}
.tour__media{position:relative;aspect-ratio:16/10;overflow:hidden;background:var(--cream)}
.tour__media img{width:100%;height:100%;object-fit:cover;transition:transform .6s}
.tour:hover .tour__media img{transform:scale(1.06)}
.tour__media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(37,29,53,.22),transparent 45%)}
.tour__month{
  position:absolute;top:13px;left:13px;z-index:2;
  padding:7px 12px;border-radius:999px;
  background:rgba(255,255,255,.94);color:var(--plum);
  font-size:12.5px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
}
.tour__flag{
  position:absolute;top:13px;right:13px;z-index:2;
  padding:8px 13px;border-radius:999px;
  background:var(--cherry);color:#fff;
  box-shadow:0 6px 16px rgba(229,45,79,.3);
  font-size:13px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;
}
.tour__body{display:flex;flex-direction:column;flex:1;padding:20px 22px 22px;background:var(--cream-2)}
.tour__kicker{font-size:14px;font-weight:500;letter-spacing:.03em;text-transform:uppercase;color:var(--mint-dark)}
.tour__body h3{margin:5px 0 16px;font-size:30px}
.tour__meta{display:grid;gap:11px;list-style:none;margin-bottom:22px}
.tour__meta li{display:flex;align-items:center;gap:10px;font-size:16px;color:var(--plum-soft)}
.tour__meta svg{width:16px;height:16px;color:var(--accent);flex:0 0 auto}
.tour__btn{width:100%;justify-content:space-between;margin-top:auto;background:#fff;border-color:var(--accent);color:var(--plum)}
.tour__btn:hover{background:var(--accent);border-color:var(--accent);color:#fff}
.tour:nth-child(3) .tour__meta svg{color:#C98A13}
.tour:nth-child(3) .tour__btn:hover{color:var(--plum)}
.tours__note{display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;margin-top:28px;font-size:16px;color:var(--plum-soft);text-align:center}
.tours__note svg{width:18px;height:18px;color:var(--mint-dark)}

.cta-band{
  position:relative;overflow:hidden;
  display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;
  margin-top:36px;padding:26px 30px;border-radius:24px;
  background:var(--cherry);color:#fff;
  box-shadow:0 24px 50px rgba(229,45,79,.24);
}
.cta-band::before{content:"";position:absolute;width:240px;height:240px;border-radius:50%;right:-80px;bottom:-130px;background:rgba(255,255,255,.1);pointer-events:none}
.cta-band__text{position:relative;z-index:1}
.cta-band__text b{display:block;margin-bottom:4px;font-size:26px;font-weight:600;line-height:1.2}
.cta-band__text span{display:block;font-size:17px;color:rgba(255,255,255,.9)}
.cta-band .btn{position:relative;z-index:2}

/* ---------- Шаги ---------- */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.step{
  position:relative;height:100%;overflow:hidden;
  padding:26px 22px 24px;
  background:var(--peach);border:1px solid rgba(37,29,53,.06);border-radius:22px;
  transition:transform .25s,box-shadow .25s;
}
.step:nth-child(2){background:var(--mint-soft)}
.step:nth-child(3){background:#FFF0CC}
.step:nth-child(4){background:var(--lilac)}
.step::after{content:"";position:absolute;right:-38px;bottom:-42px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.38);pointer-events:none}
.step:hover{transform:translateY(-5px);box-shadow:var(--shadow-soft)}
.step__num{position:absolute;top:20px;right:22px;font-size:14px;font-weight:600;letter-spacing:.1em;color:rgba(37,29,53,.4)}
.step__icon{position:relative;z-index:1;display:grid;place-items:center;width:56px;height:56px;border-radius:18px;margin-bottom:20px;background:rgba(255,255,255,.75)}
.step__icon svg{width:27px;height:27px}
.step:nth-child(1) .step__icon{color:var(--cherry)}
.step:nth-child(2) .step__icon{color:var(--mint-dark)}
.step:nth-child(3) .step__icon{color:#C98A13}
.step:nth-child(4) .step__icon{color:#6F5AC8}
.step h3{position:relative;z-index:1;margin-bottom:8px;font-size:24px}
.step p{position:relative;z-index:1;font-size:17.5px;line-height:1.55;color:var(--plum-soft)}

.calc{
  display:grid;grid-template-columns:1.12fr .88fr;
  margin-top:48px;overflow:hidden;
  background:var(--cream-2);border:1px solid rgba(37,29,53,.08);border-radius:30px;
  box-shadow:0 24px 60px rgba(37,29,53,.08);
}
.calc__body{padding:38px 38px 34px}
.calc__body h3{margin:4px 0 8px;font-size:34px}
.calc__body>p{font-size:18px;line-height:1.55;color:var(--plum-soft);max-width:520px}
.calc__field{margin-top:26px}
.calc__row{display:flex;align-items:baseline;justify-content:space-between;gap:14px;margin-bottom:14px}
.calc__row label{font-size:17px;font-weight:500}
.calc__row output{font-size:30px;font-weight:600;letter-spacing:-.02em;color:var(--cherry)}
.calc__scale{display:flex;justify-content:space-between;margin-top:9px;font-size:13px;color:var(--muted)}
.calc__hint{margin-top:12px;font-size:15px;color:var(--muted)}
input[type="range"]{
  -webkit-appearance:none;appearance:none;
  display:block;width:100%;height:8px;border-radius:999px;
  background:linear-gradient(90deg,var(--cherry) 0%,var(--cherry) var(--fill,33.33%),#F0E7DD var(--fill,33.33%),#F0E7DD 100%);
  cursor:pointer;
}
input[type="range"]::-webkit-slider-thumb{
  -webkit-appearance:none;appearance:none;
  width:26px;height:26px;border-radius:50%;
  background:#fff;border:5px solid var(--cherry);
  box-shadow:0 2px 8px rgba(229,45,79,.3);
}
input[type="range"]::-moz-range-track{background:transparent}
input[type="range"]::-moz-range-thumb{
  width:16px;height:16px;border-radius:50%;
  background:#fff;border:5px solid var(--cherry);
  box-shadow:0 2px 8px rgba(229,45,79,.3);
}
.calc__result{
  position:relative;overflow:hidden;
  display:flex;flex-direction:column;justify-content:center;
  padding:38px;
  background:linear-gradient(145deg,#E83A5B 0%,#C41F3E 100%);
  color:#fff;
}
.calc__result::before,.calc__result::after{content:"";position:absolute;border-radius:50%;pointer-events:none}
.calc__result::before{width:280px;height:280px;right:-120px;top:-120px;border:1px solid rgba(255,255,255,.22)}
.calc__result::after{width:180px;height:180px;right:-60px;bottom:-90px;background:rgba(255,255,255,.07)}
.calc__result-label{font-size:12.5px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;opacity:.85}
.calc__result b{position:relative;z-index:1;margin:8px 0 2px;font-size:clamp(44px,5vw,64px);font-weight:700;line-height:1.05;letter-spacing:-.04em}
.calc__result-note{font-size:17px;opacity:.92}
.calc__result-badge{
  position:relative;z-index:1;
  display:inline-flex;align-items:center;gap:8px;align-self:flex-start;
  margin-top:22px;padding:12px 18px;border-radius:999px;
  background:#fff;color:var(--cherry-dark);
  font-size:16px;font-weight:600;
  box-shadow:0 8px 20px rgba(0,0,0,.16);
}
.calc__result-badge svg{width:20px;height:20px}
.calc__cta{position:relative;z-index:2;align-self:flex-start;margin-top:16px;min-height:50px;padding:12px 22px;font-size:17px}
.calc__logo{position:absolute;right:22px;bottom:16px;width:64px;opacity:.13;z-index:0}

/* ---------- Куда потратить ---------- */
.spend__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.spend{
  position:relative;isolation:isolate;
  display:flex;align-items:flex-end;min-height:270px;overflow:hidden;
  padding:26px;border-radius:24px;color:#fff;
  background:var(--plum);
  transition:transform .25s,box-shadow .25s;
}
.spend:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.spend img{position:absolute;inset:0;z-index:-2;width:100%;height:100%;object-fit:cover;transition:transform .65s}
.spend:hover img{transform:scale(1.06)}
.spend::after{content:"";position:absolute;inset:0;z-index:-1;background:linear-gradient(180deg,rgba(37,29,53,.05) 0%,rgba(37,29,53,.32) 46%,rgba(37,29,53,.9) 100%)}
.spend__icon{
  position:absolute;top:18px;left:18px;z-index:2;
  display:grid;place-items:center;width:44px;height:44px;border-radius:50%;
  background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.28);
  -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
}
.spend__icon svg{width:21px;height:21px}
.spend h3{margin-bottom:0;font-size:28px;line-height:1.15;text-shadow:0 2px 14px rgba(0,0,0,.35)}
.spend p{max-width:340px;font-size:17px;line-height:1.5;color:rgba(255,255,255,.92)}
.spend__note{
  display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;
  margin-top:28px;padding:18px 22px;border-radius:18px;
  background:var(--mint-soft);border:1px solid rgba(105,187,165,.35);
  font-size:17px;
}
.spend__note-text{display:flex;align-items:center;gap:12px;flex:1;min-width:300px}
.spend__note svg{width:21px;height:21px;color:var(--mint-dark);flex:0 0 auto}
.spend__note b{font-weight:600}

/* ---------- Доверие ---------- */
.trust{position:relative;z-index:1}
.trust::before{content:"";position:absolute;width:520px;height:520px;border-radius:50%;right:-160px;top:-120px;background:rgba(105,187,165,.14);filter:blur(10px);z-index:0}
.trust::after{content:"";position:absolute;width:360px;height:360px;border-radius:50%;left:-140px;bottom:-140px;background:rgba(229,45,79,.15);filter:blur(10px);z-index:0}
.trust .wrap{position:relative;z-index:2}
.trust__layout{display:grid;grid-template-columns:.9fr 1.1fr;gap:52px;align-items:center}
.trust__intro h2{font-size:clamp(40px,4.6vw,58px);margin-bottom:0}
.trust__intro h2::after{
  content:"";display:block;width:82px;height:6px;margin-top:16px;border-radius:99px;
  background:linear-gradient(90deg,var(--cherry) 0 32%,var(--yellow) 32% 64%,var(--mint) 64% 100%);
}
.trust__intro p{max-width:540px;margin:16px 0 28px;font-size:21px;line-height:1.6;color:rgba(255,255,255,.88)}
.stats{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
.stat{
  position:relative;overflow:hidden;
  padding:30px 26px 28px;
  background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.15);border-radius:20px;
}
.stat b{display:flex;align-items:baseline;gap:2px;margin-bottom:7px;font-size:clamp(48px,4.4vw,60px);font-weight:600;line-height:1;letter-spacing:-.04em;color:var(--yellow)}
.stat b span{display:inline;font-size:inherit;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit}
.stat:nth-child(2) b{color:var(--mint)}
.stat:nth-child(3) b{color:#FF8DA1}
.stat:nth-child(4) b{color:#fff}
.stat > span{display:block;font-size:18px;line-height:1.45;color:rgba(255,255,255,.86)}
.trust__note{margin-top:34px;text-align:center;font-size:15px;color:rgba(255,255,255,.7)}

/* ---------- О проекте ---------- */
.about{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
.about__media{position:relative;isolation:isolate}
.about__media::before{
  content:"";position:absolute;inset:26px -20px -22px 22px;z-index:-1;
  border-radius:36px;background:var(--mint-soft);border:1px solid rgba(105,187,165,.35);
  transform:rotate(2deg);
}
.about__frame{overflow:hidden;border-radius:30px;border:6px solid #fff;box-shadow:var(--shadow);aspect-ratio:16/10;background:var(--cream)}
.about__frame img{width:100%;height:100%;object-fit:cover;object-position:center}
.about__badge{
  position:absolute;left:-14px;bottom:24px;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  width:104px;height:104px;border-radius:50%;
  background:var(--yellow);color:var(--plum);
  box-shadow:0 16px 34px rgba(37,29,53,.2);
  transform:rotate(-6deg);
}
.about__badge b{font-size:26px;font-weight:700;line-height:1;letter-spacing:-.04em}
.about__badge span{font-size:8px;font-weight:600;letter-spacing:.07em;text-transform:uppercase;text-align:center;line-height:1.3;margin-top:4px}
.about__text h2{margin-bottom:0}
.about__text>p{font-size:15.5px;color:var(--muted);margin-top:14px}
.about__list{display:grid;grid-template-columns:1fr 1fr;gap:12px 18px;list-style:none;margin:26px 0 28px}
.about__list li{display:flex;gap:9px;align-items:flex-start;font-size:13.5px;line-height:1.45}
.about__list svg{width:18px;height:18px;color:var(--mint-dark);flex:0 0 auto;margin-top:1px}
.about__actions{display:flex;flex-wrap:wrap;gap:10px}

/* ---------- Команда ---------- */
.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.team-card{
  --accent:var(--cherry);
  overflow:hidden;background:#fff;border:1px solid rgba(37,29,53,.07);border-radius:22px;
  box-shadow:0 12px 30px rgba(37,29,53,.06);
  transition:transform .25s,box-shadow .25s;
}
.team-card:nth-child(2){--accent:var(--mint)}
.team-card:nth-child(3){--accent:var(--yellow)}
.team-card:nth-child(4){--accent:#8A74D8}
.team-card:hover{transform:translateY(-5px);box-shadow:var(--shadow)}
.team-card__photo{aspect-ratio:4/5;overflow:hidden;background:var(--cream)}
.team-card__photo img{width:100%;height:100%;object-fit:cover;object-position:center 20%;transition:transform .6s}
.team-card:hover .team-card__photo img{transform:scale(1.04)}
.team-card__body{padding:18px 18px 20px}
.team-card h3{margin-bottom:5px;font-size:23px;line-height:1.2}
.team-card__role{display:block;margin-bottom:10px;font-size:16px;line-height:1.35;color:var(--muted)}
.team-card__exp{display:inline-flex;padding:5px 11px;border-radius:99px;background:var(--cream);font-size:14px;font-weight:500;color:var(--plum-soft)}
.team-note{
  display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;
  margin-top:28px;padding:22px 26px;border-radius:20px;
  background:var(--mint-soft);border:1px solid rgba(105,187,165,.35);
  font-size:17px;color:var(--plum-soft);
}
.team-note b{color:var(--plum);font-weight:600}

/* ---------- Проекты ---------- */
.projects{display:grid;grid-template-columns:1fr 1fr;gap:22px}
.project{
  --accent:var(--cherry);
  display:flex;gap:22px;align-items:center;
  padding:28px;border-radius:24px;
  background:var(--peach);border:1px solid rgba(37,29,53,.06);
  box-shadow:0 12px 30px rgba(37,29,53,.05);
  transition:transform .25s,box-shadow .25s,border-color .25s;
}
.project:nth-child(2){--accent:var(--mint);background:var(--mint-soft)}
.project:hover{transform:translateY(-5px);box-shadow:var(--shadow);border-color:rgba(37,29,53,.1)}
.project__icon{
  display:grid;place-items:center;flex:0 0 auto;overflow:hidden;
  width:112px;height:112px;border-radius:26px;
  background:#fff;border:1px solid rgba(37,29,53,.06);
}
.project__icon img{width:72px;height:auto}
.project__icon--image{
  border:4px solid #fff;background:#fff;
  box-shadow:0 12px 28px rgba(37,29,53,.16);
}
.project__icon--image img{width:100%;height:100%;object-fit:cover;object-position:center}
.project__icon--mint{background:var(--mint);color:#fff}
.project__icon--mint svg{width:30px;height:30px}
.project__tag{display:inline-block;margin-bottom:8px;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--cherry-dark)}
.project:nth-child(2) .project__tag,.project:nth-child(2) .project__link{color:var(--mint-dark)}
.project h3{margin-bottom:8px;font-size:26px}
.project p{font-size:17px;line-height:1.55;color:var(--plum-soft);margin-bottom:16px}
.project__link{display:inline-flex;align-items:center;gap:6px;font-size:16px;font-weight:600;color:var(--cherry-dark)}
.project__link svg{width:16px;height:16px;transition:transform .2s}
.project:hover .project__link svg{transform:translateX(4px)}

/* ---------- Финальный CTA ---------- */
.final-wrap{padding:0 0 92px;background:var(--cream)}
.final{
  position:relative;overflow:hidden;
  min-height:370px;padding:62px 54px 100px;
  border-radius:34px;
  background:url("assets/beach.jpg") center/cover no-repeat;
  color:#fff;
  box-shadow:0 30px 70px rgba(37,29,53,.2);
}
.final::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(37,29,53,.94) 0%,rgba(37,29,53,.72) 48%,rgba(37,29,53,.18) 100%)}
.final__content{position:relative;z-index:2;max-width:760px}
.final h2{margin-bottom:14px;font-size:clamp(38px,4.4vw,54px);color:#fff}
.final p{max-width:520px;margin-bottom:26px;font-size:19px;line-height:1.55;color:rgba(255,255,255,.9)}
.final__actions{display:flex;flex-wrap:wrap;gap:12px}
.final__waves{position:absolute;left:0;right:0;bottom:-1px;z-index:1;width:100%;height:96px;display:block}
.final__sticker{
  position:absolute;top:34px;right:38px;z-index:2;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  width:92px;height:92px;border-radius:50%;
  background:rgba(255,200,87,.96);color:var(--plum);
  border:2px dashed rgba(37,29,53,.25);
  transform:rotate(8deg);
  box-shadow:0 14px 30px rgba(0,0,0,.2);
}
.final__sticker b{font-size:30px;font-weight:700;line-height:1}
.final__sticker span{font-size:10px;font-weight:600;letter-spacing:.1em;text-transform:uppercase}

/* ---------- Футер ---------- */
.footer{padding:58px 0 92px;background:var(--plum);color:rgba(255,255,255,.76);font-size:15px}
.footer__top{display:grid;grid-template-columns:1.35fr .8fr 1fr;gap:42px;padding-bottom:38px}
.footer__brand p{max-width:340px;margin-top:16px;font-size:14px;line-height:1.6;color:rgba(255,255,255,.68)}
.footer h4{margin-bottom:14px;font-size:13px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.55)}
.footer__nav{display:grid;gap:9px}
.footer__nav a{transition:color .2s}
.footer__nav a:hover{color:var(--yellow)}
.footer__contacts{display:grid;gap:10px}
.footer__contact{display:flex;align-items:flex-start;gap:9px;line-height:1.45}
.footer__contact svg{width:16px;height:16px;color:var(--mint);flex:0 0 auto;margin-top:2px}
.footer__contact a:hover{color:var(--yellow)}
.footer__bottom{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;padding-top:22px;border-top:1px solid rgba(255,255,255,.12);font-size:13px;color:rgba(255,255,255,.58)}
.footer__bottom a{text-decoration:underline;text-underline-offset:2px}
.footer__bottom a:hover{color:var(--yellow)}

/* ---------- Липкая кнопка ---------- */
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
.sticky__in{display:flex;align-items:center;gap:22px}
.sticky__text{flex:1;min-width:0}
.sticky__text b{display:block;font-size:22px;font-weight:700;line-height:1.2}
.sticky__text span{display:block;font-size:15px;color:rgba(255,255,255,.86);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sticky .btn{min-height:56px;padding:14px 26px;font-size:19px;font-weight:700;flex:0 0 auto}

/* ---------- Прогресс ---------- */
.progress{position:fixed;top:0;left:0;z-index:200;width:0;height:3px;background:linear-gradient(90deg,var(--cherry),var(--yellow));transition:width .1s linear}
.skip-link{position:absolute;left:12px;top:-60px;z-index:300;padding:10px 16px;background:var(--plum);color:#fff;border-radius:8px;transition:top .2s}
.skip-link:focus{top:12px}

/* ---------- Анимации ---------- */
.reveal{opacity:0;transform:translateY(22px);transition:opacity .6s ease,transform .6s ease;transition-delay:var(--d,0s)}
.reveal.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}
  .reveal{opacity:1;transform:none}
}

/* ---------- Адаптив ---------- */
@media(max-width:1180px){
  .nav{gap:16px}
  .hero__grid{gap:36px}
  .header__phone span{display:none}
  .section-rays{display:none}
}
@media(max-width:1100px){
  .nav{display:none}
  .burger{display:flex}
  .steps{grid-template-columns:repeat(2,1fr)}
  .spend__grid{grid-template-columns:repeat(2,1fr)}
  .team-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:980px){
  .nav{display:none}
  .burger{display:flex}
  .header__cta{display:none}
  .hero__grid{grid-template-columns:1fr;gap:42px}
  .hero__content{max-width:720px}
  .hero__media{max-width:560px;margin:0 auto}
  .hero__photo{aspect-ratio:3/4}
  .about{grid-template-columns:1fr;gap:40px}
  .about__media{max-width:640px}
  .calc{grid-template-columns:1fr}
  .steps{grid-template-columns:repeat(2,1fr)}
  .spend__grid{grid-template-columns:repeat(2,1fr)}
  .trust__layout{grid-template-columns:1fr;gap:36px}
  .stats{grid-template-columns:repeat(2,1fr)}
  .team-grid{grid-template-columns:repeat(2,1fr)}
  .next-flight{grid-template-columns:1fr;gap:22px}
  .projects{grid-template-columns:1fr}
  .tours__nav{display:flex}
  .tours__track{
    display:flex;gap:18px;overflow-x:auto;
    scroll-snap-type:x mandatory;
    padding:8px 2px 12px;
    scrollbar-width:none;
  }
  .tours__track::-webkit-scrollbar{display:none}
  .tour{flex:0 0 calc(50% - 9px);scroll-snap-align:start}
  .footer__top{grid-template-columns:1.2fr .8fr;gap:32px}
  .footer__contacts{grid-column:1/-1}
}
@media(max-width:720px){
  .wrap{padding:0 18px}
  .section{padding:66px 0}
  .wave-sep{height:64px}
  .hero__wave{height:64px}
  .header__in{min-height:68px}
  .logo img{width:34px}
  .logo__text b{font-size:18px}
  .logo__text small{font-size:10px}
  .hero{padding:30px 0 76px}
  .hero h1{font-size:clamp(36px,9vw,40px)}
  .hero__sub{font-size:18px}
  .hero__actions .btn{flex:1 1 100%}
  .benefit{padding:18px}
  .benefit__row{gap:8px}
  .benefit__item b{font-size:24px}
  .benefit__arrow{width:34px;height:34px}
  .countdown{padding:12px 14px;gap:12px}
  .countdown__cells{margin-left:0}
  .countdown__cell{min-width:38px}
  .countdown__cell b{font-size:20px}
  .hero__rays{display:none}
  .hero__photo{aspect-ratio:3/4;border-radius:28px}
  .tours__head{flex-direction:column;align-items:flex-start;gap:18px}
  .tour{flex-basis:86%}
  .steps{grid-template-columns:1fr}
  .calc__body,.calc__result{padding:28px 24px}
  .calc__body h3{font-size:28px}
  .spend__grid{grid-template-columns:1fr}
  .spend{min-height:230px}
  .spend__note{padding:18px}
  .spend__note .btn{width:100%}
  .stats{gap:12px}
  .stat{padding:24px 16px}
  .stat b{font-size:52px}
  .stat > span{font-size:16px}
  .trust__intro p{font-size:18px}
  .next-flight{grid-template-columns:1fr;gap:18px;padding:22px;margin-top:38px}
  .next-flight__timer{justify-content:space-between;gap:8px;width:100%}
  .next-flight__cell + .next-flight__cell{padding-left:8px}
  .next-flight__btn{width:100%}
  .cta-band{padding:22px;flex-direction:column;align-items:flex-start}
  .cta-band .btn{width:100%}
  .team-grid{gap:12px}
  .team-card__body{padding:14px}
  .team-card h3{font-size:18px}
  .team-card__role{font-size:14px}
  .team-card__exp{font-size:12.5px}
  .team-note{padding:20px;flex-direction:column;align-items:flex-start}
  .team-note .btn{width:100%}
  .calc__cta{width:100%;justify-content:space-between}
  .final{padding:44px 24px 94px;border-radius:26px}
  .final__sticker{top:20px;right:20px;width:72px;height:72px}
  .final__sticker b{font-size:24px}
  .final p{font-size:17px}
  .final__actions .btn{width:100%}
  .footer__top{grid-template-columns:1fr;gap:28px}
  .footer__contacts{grid-column:auto}
  .footer__bottom{flex-direction:column;align-items:flex-start}
  .sticky{left:0;bottom:0;width:100%;max-width:none;border-radius:22px 22px 0 0;padding:14px 16px calc(14px + env(safe-area-inset-bottom));transform:translate(0,150%)}
  .sticky.show{transform:translate(0,0)}
  .sticky__in{flex-direction:column;align-items:stretch;gap:10px}
  .sticky__text b{font-size:19px}
  .sticky__text span{display:block;font-size:14px;white-space:normal}
  .sticky .btn{width:100%;min-height:54px;font-size:19px;justify-content:space-between}
  .footer{padding-bottom:250px}
}
@media(max-width:460px){
  .header__phone{display:none}
  .hero__badge{font-size:12px;letter-spacing:.07em}
  .benefit__item b{font-size:20px}
  .benefit__label{font-size:11px}
  .photo-tag{font-size:12px}
  .flight-card b{font-size:21px}
  .tours__note{font-size:15px}
  .stat b{font-size:40px}
  .stat > span{font-size:15px}
  .next-flight__info b{font-size:24px}
  .next-flight__timer{gap:2px}
  .next-flight__cell{min-width:52px}
  .next-flight__cell b{font-size:34px}
  .next-flight__cell span{font-size:11px}
  .project{padding:22px;gap:16px}
  .project__icon{width:84px;height:84px;border-radius:20px}
  .project__icon img{width:54px}
  .final h2{font-size:34px}
}

/* Заявка на подбор тура */
body.modal-open{overflow:hidden}

.hero__request-link{
  display:inline-flex;align-items:center;justify-content:center;gap:8px;
  margin-top:18px;padding:12px 18px;
  border:2px solid rgba(37,29,53,.1);border-radius:16px;
  background:var(--yellow);color:var(--plum);
  font:inherit;font-size:18px;font-weight:700;line-height:1.25;
  text-align:left;cursor:pointer;
  box-shadow:0 10px 26px rgba(255,200,87,.42),inset 0 -2px 0 rgba(37,29,53,.08);
  transition:background .2s,transform .2s,box-shadow .2s;
}
.hero__request-link::before{
  content:"";flex:0 0 auto;width:20px;height:20px;background:currentColor;
  -webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'/%3E%3C/svg%3E") center/contain no-repeat;
  mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'/%3E%3C/svg%3E") center/contain no-repeat;
}
.hero__request-link svg{width:21px;height:21px;flex:0 0 auto;transition:transform .2s}
.hero__request-link:hover{background:#FFD37A;transform:translateY(-2px);box-shadow:0 14px 32px rgba(255,200,87,.5),inset 0 -2px 0 rgba(37,29,53,.08)}
.hero__request-link:hover svg{transform:translateX(4px)}
.hero__request-link:focus-visible{outline:3px solid var(--cherry);outline-offset:3px}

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
.request-modal__head{padding-right:46px;margin-bottom:24px}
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

@media(max-width:720px){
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
  .hero__request-link{width:100%;margin-top:16px;padding:12px 16px;font-size:16.5px}
}
</style>
</head>
<body>
<a class="skip-link" href="#main">Перейти к содержанию</a>
<div class="progress" id="progress"></div>

<header class="header" id="header">
  <div class="wrap header__in">
    <a class="logo" href="<?= e($pageUrl) ?>" aria-label="ТурВишенка — на главную">
      <img src="assets/logo-color.png" alt="" width="39" height="40">
      <span class="logo__text">
        <b>ТурВишенка</b>
        <small>туры с кэшбэком</small>
      </span>
    </a>

    <nav class="nav" aria-label="Основная навигация">
      <a href="#tours">Вылеты</a>
      <a href="#how">Как это работает</a>
      <a href="#spend">Куда потратить</a>
      <a href="#about">Команда</a>
    </nav>

    <div class="header__actions">
      <a class="header__phone" href="tel:<?= e($phoneHref) ?>" data-track="phone_header">
        <?= icon('phone') ?>
        <span><?= e($phoneDisplay) ?></span>
      </a>
      <a class="btn btn--primary header__cta" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="header_max">
        Перейти в MAX <?= icon('arrow-right') ?>
      </a>
      <button class="burger" id="burger" type="button" aria-label="Открыть меню" aria-controls="mobileNav" aria-expanded="false">
        <span></span><span></span>
      </button>
    </div>
  </div>

  <div class="mobile-nav" id="mobileNav">
    <a href="#tours">Вылеты</a>
    <a href="#how">Как это работает</a>
    <a href="#spend">Куда потратить</a>
    <a href="#about">Команда</a>
    <a class="mobile-nav__phone" href="tel:<?= e($phoneHref) ?>" data-track="phone_mobile_menu"><?= icon('phone') ?> <?= e($phoneDisplay) ?></a>
    <a class="btn btn--primary" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="mobile_menu_max">Перейти в MAX <?= icon('arrow-right') ?></a>
  </div>
</header>

<main id="main">

  <section class="hero">
    <div class="hero__deco hero__deco--mint"></div>
    <div class="hero__deco hero__deco--yellow"></div>

    <div class="wrap hero__grid">
      <div class="hero__content">
        <h1>Тур с кэшбэком <span class="highlight">10%</span></h1>
        <p class="hero__sub">Выбирайте тур из программы месяца — вернём <b>10% стоимости</b> сертификатом на следующую поездку.</p>

        <div class="hero__actions">
          <a class="btn btn--primary btn--lg" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="hero_max">
            Перейти в MAX <?= icon('arrow-right') ?>
          </a>
          <a class="btn btn--outline btn--lg" href="#how">
            Как это работает <?= icon('arrow-down') ?>
          </a>
        </div>

        <button class="hero__request-link" type="button" data-open-request data-track="hero_request">Не получается перейти в MAX? Оставьте заявку <?= icon('arrow-right') ?></button>

        <div class="benefit">
          <div class="benefit__label"><?= icon('sparkles') ?> Пример выгоды</div>
          <div class="benefit__row">
            <div class="benefit__item">
              <span>Стоимость тура</span>
              <b><?= $amountExample ?> ₽</b>
            </div>
            <div class="benefit__arrow"><?= icon('arrow-right') ?></div>
            <div class="benefit__item benefit__item--accent">
              <span>Ваш сертификат</span>
              <b><?= $certExample ?> ₽</b>
            </div>
          </div>
          <div class="benefit__badge"><?= (int)$cashbackPercent ?>%</div>
        </div>

      </div>

      <div class="hero__media reveal">
        <div class="hero__rays" aria-hidden="true"><i></i><i></i><i></i></div>
        <div class="hero__photo">
          <img src="assets/hero-beach-badge.webp" alt="Пляж Ката на Пхукете — тур с кэшбэком 10%" width="1086" height="1448">
          
          <a class="flight-card" href="#tours" aria-label="Смотреть ближайшие вылеты">
            <span>
              <span class="flight-card__kicker"><?= e($nextTour['month']) ?> · Омск</span>
              <b><?= e($nextTour['country']) ?>, <?= (int)$nextTour['nights'] ?> <?= nights_word((int)$nextTour['nights']) ?></b>
              <span class="flight-card__meta"><?= e(ru_date($nextTour['date'])) ?><?= $nextTourDt ? ' ' . $nextTourDt->format('Y') : '' ?> · <?= e($nextTour['operator']) ?></span>
            </span>
            <span class="flight-card__go"><?= icon('arrow-down') ?></span>
          </a>
        </div>
      </div>
    </div>

    <div class="wrap">
      <div class="next-flight reveal">
        <div class="next-flight__info">
          <span class="next-flight__eyebrow"><?= icon('plane') ?> Ближайший вылет · Омск</span>
          <b><?= e($nextTour['country']) ?>, <?= (int)$nextTour['nights'] ?> <?= nights_word((int)$nextTour['nights']) ?></b>
          <span><?= e(ru_date($nextTour['date'])) ?> <?= $nextTourDt ? $nextTourDt->format('Y') : '' ?> · <?= e($nextTour['operator']) ?></span>
        </div>
        <div class="next-flight__timer" aria-label="Обратный отсчёт до ближайшего вылета" aria-live="off">
          <div class="next-flight__cell"><b id="cd-d"><?= str_pad((string)$daysToFlight, 2, '0', STR_PAD_LEFT) ?></b><span>дней</span></div>
          <div class="next-flight__cell"><b id="cd-h">00</b><span>часов</span></div>
          <div class="next-flight__cell"><b id="cd-m">00</b><span>минут</span></div>
          <div class="next-flight__cell"><b id="cd-s">00</b><span>секунд</span></div>
        </div>
        <a class="btn btn--primary btn--lg next-flight__btn" href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="next_flight_max">
          Смотреть в MAX <?= icon('arrow-right') ?>
        </a>
      </div>
    </div>

    <svg class="hero__wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
      <path d="M0,38 C210,0 390,74 610,46 C830,18 1020,74 1200,36 C1300,18 1380,26 1440,16 L1440,120 L0,120 Z" fill="#251D35"/>
      <path d="M0,64 C210,26 390,100 610,72 C830,44 1020,100 1200,62 C1300,44 1380,52 1440,42 L1440,120 L0,120 Z" fill="#69BBA5"/>
      <path d="M0,90 C210,52 390,126 610,98 C830,70 1020,126 1200,88 C1300,70 1380,78 1440,68 L1440,120 L0,120 Z" fill="#E52D4F"/>
      <path d="M0,110 C210,88 390,124 610,112 C830,100 1020,122 1200,108 C1300,102 1380,104 1440,100 L1440,120 L0,120 Z" fill="#E9F6F1"/>
    </svg>
  </section>

  <section class="section section--tours" id="tours">
    <span class="section-rays section-rays--tr" aria-hidden="true"><i></i><i></i><i></i></span>
    <div class="wrap">
      <div class="tours__head">
        <div>
          <h2>Календарь вылетов с кэшбэком</h2>
          <p>Выбирайте тур — возвращаем 10% на следующий отдых.</p>
        </div>
        <div class="tours__nav" aria-label="Листать туры">
          <button class="tours__arrow" id="toursPrev" type="button" aria-label="Предыдущий тур"><?= icon('arrow-left') ?></button>
          <button class="tours__arrow" id="toursNext" type="button" aria-label="Следующий тур"><?= icon('arrow-right') ?></button>
        </div>
      </div>

      <div class="tours__track" id="toursTrack">
        <?php foreach ($tours as $index => $tour):
            $isNext = ($tour['date'] === $nextTour['date']);
            $tourTs = DateTime::createFromFormat('!Y-m-d', $tour['date'], $tz);
        ?>
        <article class="tour reveal" style="--d:<?= $index * 0.07 ?>s">
          <div class="tour__media">
            <img src="<?= e($tour['image']) ?>" alt="<?= e($tour['alt']) ?>" loading="lazy" width="640" height="400">
            <span class="tour__month"><?= e($tour['month']) ?></span>
            <?php if ($isNext): ?><span class="tour__flag">Ближайший</span><?php endif; ?>
          </div>
          <div class="tour__body">
            <h3><?= e($tour['country']) ?></h3>
            <ul class="tour__meta">
              <li><?= icon('calendar') ?><span><?= e(ru_date($tour['date'])) ?><?= $tourTs ? ' ' . $tourTs->format('Y') : '' ?></span></li>
              <li><?= icon('moon') ?><span><?= (int)$tour['nights'] ?> <?= nights_word((int)$tour['nights']) ?></span></li>
              <li><?= icon('plane') ?><span><?= e($tour['operator']) ?></span></li>
            </ul>
            <a class="btn btn--outline tour__btn" href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="tour_<?= $index + 1 ?>">
              <span>Подробнее о туре</span><?= icon('arrow-right') ?>
            </a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <p class="tours__note"><?= icon('info') ?> Стоимость тура — по цене туроператора. Количество мест ограничено.</p>

      <div class="cta-band reveal">
        <div class="cta-band__text">
          <b>Все вылеты и условия — в MAX</b>
          <span>Новые программы, свободные места и ответы менеджера — в канале «ТурВишенка».</span>
        </div>
        <a class="btn btn--yellow btn--lg" href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="tours_max">
          Перейти в MAX <?= icon('arrow-right') ?>
        </a>
      </div>
    </div>
  </section>
  <?= wave_sep('var(--mint-soft)', 'var(--cream)', 'var(--mint)') ?>

  <section class="section section--how" id="how">
    <span class="section-rays section-rays--tl" aria-hidden="true"><i></i><i></i><i></i></span>
    <div class="wrap">
      <div class="section__head reveal">
        <h2>Как получить кэшбэк 10%</h2>
      </div>

      <div class="steps">
        <div class="step reveal">
          <span class="step__num">01</span>
          <div class="step__icon"><?= icon('users') ?></div>
          <h3>Подпишитесь</h3>
          <p>На каналы «ТурВишенка» и «Ехать Отдыхать» в MAX. Это главное условие участия.</p>
        </div>
        <div class="step reveal" style="--d:.06s">
          <span class="step__num">02</span>
          <div class="step__icon"><?= icon('compass') ?></div>
          <h3>Выберите тур</h3>
          <p>Из полётной программы месяца: направление, дата вылета и туроператор уже определены.</p>
        </div>
        <div class="step reveal" style="--d:.12s">
          <span class="step__num">03</span>
          <div class="step__icon"><?= icon('wallet') ?></div>
          <h3>Оплатите и отдохните</h3>
          <p>Полностью оплатите тур, отправляйтесь в поездку и выполняйте условия программы.</p>
        </div>
        <div class="step reveal" style="--d:.18s">
          <span class="step__num">04</span>
          <div class="step__icon"><?= icon('gift') ?></div>
          <h3>Получите сертификат</h3>
          <p>В течение <?= (int)$certDays ?> дней после завершения тура — на следующий отдых.</p>
        </div>
      </div>

      <div class="calc reveal" id="calc">
        <div class="calc__body">
          <h3>Сколько вернём вам?</h3>
          <p>Передвиньте ползунок — мы посчитаем размер сертификата от стоимости тура.</p>
          <div class="calc__field">
            <div class="calc__row">
              <label for="calcRange">Стоимость тура</label>
              <output id="calcPrice" for="calcRange"><?= money($examplePrice) ?> ₽</output>
            </div>
            <input type="range" id="calcRange" min="50000" max="1000000" step="10000" value="<?= (int)$examplePrice ?>">
            <div class="calc__scale"><span>50 000 ₽</span><span>1 000 000 ₽</span></div>
          </div>
        </div>
        <div class="calc__result">
          <span class="calc__result-label">Ваш кэшбэк</span>
          <b id="calcCert" aria-live="polite"><?= $certExample ?> ₽</b>
          <span class="calc__result-note"><?= (int)$cashbackPercent ?>% от стоимости тура</span>
          <span class="calc__result-badge"><?= icon('gift') ?> Сертификат на следующий отдых</span>
          <a class="btn btn--yellow calc__cta" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="calc_max">
            Перейти в MAX <?= icon('arrow-right') ?>
          </a>
          <img class="calc__logo" src="assets/logo-white.png" alt="" width="64" height="65">
        </div>
      </div>
    </div>
  </section>
  <?= wave_sep('var(--cream)', 'var(--butter)', 'var(--yellow)') ?>

  <section class="section section--spend" id="spend">
    <span class="section-rays section-rays--br" aria-hidden="true"><i></i><i></i><i></i></span>
    <div class="wrap">
      <div class="section__head reveal">
        <h2>Куда потратить сертификат?</h2>
      </div>

      <div class="spend__grid">
        <?php foreach ($spend as $index => $item): ?>
        <article class="spend reveal" style="--d:<?= ($index % 3) * 0.06 ?>s">
          <img src="<?= e($item['image']) ?>" alt="<?= e($item['alt']) ?>" loading="lazy" width="640" height="420">
          <span class="spend__icon"><?= icon($item['icon']) ?></span>
          <div>
            <h3><?= e($item['title']) ?></h3>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <div class="spend__note reveal">
        <div class="spend__note-text">
          <?= icon('info') ?>
          <span><b>Сертификат можно использовать частично</b> — остаток сохранится до окончания срока действия. Обменять на деньги нельзя.</span>
        </div>
        <a class="btn btn--primary" href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="spend_max">
          Подобрать тур в MAX <?= icon('arrow-right') ?>
        </a>
      </div>
    </div>
  </section>
  <?= wave_sep('var(--butter)', 'var(--plum)', 'var(--cherry)') ?>

  <section class="section section--dark" id="trust">
    <div class="trust">
      <div class="wrap">
        <div class="trust__layout">
          <div class="trust__intro reveal">
            <h2>Отправили на отдых более 5000 омичей за 20+ лет</h2>
            <p>ТурВишенка — проект компании «Омсктур». С 2002 года подбираем туры, бронируем отели и билеты, организуем экскурсии и санаторный отдых.</p>
            <a class="btn btn--yellow btn--lg" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="trust_max">
              Перейти в MAX <?= icon('arrow-right') ?>
            </a>
          </div>

          <div class="stats">
            <div class="stat reveal"><b><span data-count-to="20">20</span>+</b><span>лет на рынке туризма</span></div>
            <div class="stat reveal" style="--d:.06s"><b><span data-count-to="5000">5 000</span>+</b><span>омичей отправили на отдых</span></div>
            <div class="stat reveal" style="--d:.12s"><b><span data-count-to="<?= (int)$cashbackPercent ?>"><?= (int)$cashbackPercent ?></span>%</b><span>кэшбэк сертификатом</span></div>
            <div class="stat reveal" style="--d:.18s"><b><span data-count-to="<?= (int)$certDays ?>"><?= (int)$certDays ?></span></b><span>дней на оформление сертификата</span></div>
          </div>
        </div>

        <p class="trust__note">ООО «Омсктур» · Реестровый номер туроператора РТО 016853</p>
      </div>
    </div>
  </section>
  <?= wave_sep('var(--plum)', 'var(--cream)', 'var(--mint)') ?>

  <section class="section section--about" id="about">
    <div class="wrap">
      <div class="section__head reveal">
        <h2>Команда «Омсктур»</h2>
        <p>Более 10 турменеджеров с опытом от 7 до 16 лет. Помогут выбрать тур, оформить документы и получить сертификат.</p>
      </div>

      <div class="team-grid">
        <?php foreach ($team as $index => $person): ?>
        <article class="team-card reveal" style="--d:<?= ($index % 4) * 0.06 ?>s">
          <div class="team-card__photo">
            <img src="<?= e($person['image']) ?>" alt="<?= e($person['alt']) ?>" loading="lazy" width="620" height="720">
          </div>
          <div class="team-card__body">
            <h3><?= e($person['name']) ?></h3>
            <span class="team-card__role"><?= e($person['role']) ?></span>
            <span class="team-card__exp"><?= e($person['experience']) ?></span>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <div class="team-note reveal">
        <span>Напишите — подскажем по туру и кэшбэку.</span>
        <a class="btn btn--primary btn--lg" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="team_max">
          Написать в MAX <?= icon('arrow-right') ?>
        </a>
      </div>
    </div>
  </section>
  <?= wave_sep('var(--cream)', 'var(--cream)', 'var(--yellow)') ?>

  <section class="section section--projects" id="projects">
    <span class="section-rays section-rays--tr" aria-hidden="true"><i></i><i></i><i></i></span>
    <div class="wrap">
      <div class="section__head reveal">
        <h2>Наши проекты</h2>
        <p>Подписывайтесь на «ТурВишенку» и «Ехать Отдыхать» — новые программы и выгодные туры.</p>
      </div>

      <div class="projects">
        <a class="project reveal" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="project_turvishenka">
          <span class="project__icon"><img src="assets/logo-color.png" alt="" width="48" height="49"></span>
          <div>
            <h3>ТурВишенка</h3>
            <p>Полётные программы месяца, туры с кэшбэком и сертификаты на следующий отдых.</p>
            <span class="project__link">Перейти в MAX <?= icon('arrow-right') ?></span>
          </div>
        </a>

        <a class="project reveal" style="--d:.07s" href="<?= e($communityUrl) ?>" <?= $maxAttrs ?> data-track="project_ehat">
          <span class="project__icon project__icon--image"><img src="assets/omsktour-max.webp" alt="Ехать Отдыхать — канал Омсктур в MAX" width="80" height="80" loading="lazy"></span>
          <div>
            <h3>Ехать Отдыхать</h3>
            <p>Основной канал Омсктур: горящие туры, новости, советы и честные отзывы клиентов.</p>
            <span class="project__link">Перейти в MAX <?= icon('arrow-right') ?></span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="final-wrap">
    <div class="wrap">
      <div class="final reveal">
        <div class="final__content">
          <h2>Получите 10% на следующий отдых</h2>
          <p>Подписывайтесь на «ТурВишенку» или оставьте заявку — менеджер подберёт тур и расскажет про кэшбэк 10%.</p>
          <div class="final__actions">
            <a class="btn btn--yellow btn--lg" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="final_max">
              Перейти в MAX <?= icon('arrow-right') ?>
            </a>
            <button class="btn btn--light btn--lg" type="button" data-open-request data-track="final_request">Оставить заявку</button>
            <a class="btn btn--ghost-light btn--lg" href="<?= e($calendarUrl) ?>" <?= $maxAttrs ?> data-track="final_calendar">
              Календарь вылетов
            </a>
          </div>
        </div>
        <svg class="final__waves" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0,62 C210,12 390,108 610,72 C830,36 1020,86 1200,44 L1200,120 L0,120 Z" fill="#251D35"/>
          <path d="M0,86 C230,54 420,110 640,90 C860,70 1040,104 1200,76 L1200,120 L0,120 Z" fill="#69BBA5"/>
          <path d="M0,106 C250,88 450,116 670,104 C890,92 1060,112 1200,98 L1200,120 L0,120 Z" fill="#E52D4F"/>
        </svg>
      </div>
    </div>
  </section>

</main>

<footer class="footer">
  <div class="wrap">
    <div class="footer__top">
      <div class="footer__brand">
        <a class="logo logo--light" href="<?= e($pageUrl) ?>" aria-label="ТурВишенка — на главную">
          <img src="assets/logo-white.png" alt="" width="39" height="40">
          <span class="logo__text">
            <b>ТурВишенка</b>
            <small>туры с кэшбэком</small>
          </span>
        </a>
        <p>ТурВишенка — туры с кэшбэком 10% на следующий отдых. Проект ООО «Омсктур».</p>
      </div>

      <div>
        <h4>Разделы</h4>
        <nav class="footer__nav" aria-label="Навигация в футере">
          <a href="#tours">Ближайшие вылеты</a>
          <a href="#how">Как получить кэшбэк</a>
          <a href="#spend">Куда потратить</a>
          <a href="#about">Команда</a>
          <a href="<?= e($siteUrl) ?>" target="_blank" rel="noopener">omsktour.ru</a>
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
      <h2 id="requestModalTitle">Не получается перейти в MAX?</h2>
      <p>Оставьте заявку — менеджер «Омсктур» свяжется с вами, подберёт тур и расскажет про кэшбэк 10%.</p>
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
            <option value="">Выберите направление</option>
            <option value="Таиланд">Таиланд</option>
            <option value="Египет">Египет</option>
            <option value="Турция">Турция</option>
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
      <p>Спасибо! Менеджер «Омсктур» свяжется с вами в ближайшее время, подберёт тур и расскажет про кэшбэк 10%.</p>
      <button class="btn btn--primary request-success__close" type="button" data-close-request>Хорошо</button>
    </div>
  </div>
</dialog>

<div class="sticky" id="sticky">
  <div class="sticky__in">
    <div class="sticky__text">
      <b>Кэшбэк 10% на следующий отдых</b>
      <span>Сертификатом от «Омсктур» после поездки</span>
    </div>
    <button class="btn btn--light" type="button" data-open-request data-track="sticky_request">Оставить заявку</button>
    <a class="btn btn--yellow" href="<?= e($channelUrl) ?>" <?= $maxAttrs ?> data-track="sticky_max">Перейти в MAX <?= icon('arrow-right') ?></a>
  </div>
</div>

<script>
(function () {
  'use strict';

  var CHANNEL      = <?= json_encode($channelUrl) ?>;
  var CALENDAR     = <?= json_encode($calendarUrl) ?>;
  var NEXT_FLIGHT  = <?= (int)$nextTourTs ?>;
  var CASHBACK     = <?= (int)$cashbackPercent ?>;
  var UTM          = <?= json_encode($utm, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
  var MI           = <?= (int)$metrikaId ?>;
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Аналитика ---------- */
  window.dataLayer = window.dataLayer || [];
  function track(event, params, sendGoal) {
    var data = Object.assign({event: event, page: 'turvishenka'}, params || {});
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

  /* ---------- Мобильное меню ---------- */
  var burger = document.getElementById('burger');
  var mobileNav = document.getElementById('mobileNav');
  function closeMenu() {
    if (!burger || !mobileNav) return;
    burger.classList.remove('is-open');
    mobileNav.classList.remove('is-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', 'Открыть меню');
    document.body.classList.remove('menu-open');
  }
  if (burger && mobileNav) {
    burger.addEventListener('click', function () {
      var open = mobileNav.classList.toggle('is-open');
      burger.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
      document.body.classList.toggle('menu-open', open);
    });
    mobileNav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', closeMenu);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
  }

  /* ---------- Таймер до вылета ---------- */
  var cd = {
    d: document.getElementById('cd-d'),
    h: document.getElementById('cd-h'),
    m: document.getElementById('cd-m'),
    s: document.getElementById('cd-s')
  };
  function pad(n) { return (n < 10 ? '0' : '') + n; }
  function renderCountdown() {
    if (!cd.d) return;
    var diff = NEXT_FLIGHT - Math.floor(Date.now() / 1000);
    if (diff <= 0) {
      cd.d.textContent = cd.h.textContent = cd.m.textContent = cd.s.textContent = '00';
      return;
    }
    cd.d.textContent = pad(Math.floor(diff / 86400));
    cd.h.textContent = pad(Math.floor((diff % 86400) / 3600));
    cd.m.textContent = pad(Math.floor((diff % 3600) / 60));
    cd.s.textContent = pad(diff % 60);
  }
  renderCountdown();
  setInterval(renderCountdown, 1000);

  /* ---------- Калькулятор ---------- */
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

  /* ---------- Карусель туров ---------- */
  var trackEl = document.getElementById('toursTrack');
  var prevBtn = document.getElementById('toursPrev');
  var nextBtn = document.getElementById('toursNext');
  function scrollStep() {
    if (!trackEl) return 0;
    var card = trackEl.querySelector('.tour');
    return card ? card.getBoundingClientRect().width + 18 : 320;
  }
  function updateArrows() {
    if (!trackEl || !prevBtn || !nextBtn) return;
    var max = trackEl.scrollWidth - trackEl.clientWidth;
    prevBtn.disabled = trackEl.scrollLeft <= 4;
    nextBtn.disabled = trackEl.scrollLeft >= max - 4;
  }
  if (trackEl && prevBtn && nextBtn) {
    prevBtn.addEventListener('click', function () {
      trackEl.scrollBy({left: -scrollStep(), behavior: reduceMotion ? 'auto' : 'smooth'});
    });
    nextBtn.addEventListener('click', function () {
      trackEl.scrollBy({left: scrollStep(), behavior: reduceMotion ? 'auto' : 'smooth'});
    });
    trackEl.addEventListener('scroll', updateArrows, {passive: true});
    window.addEventListener('resize', updateArrows);
    updateArrows();
  }

  /* ---------- Прогресс и липкая кнопка ---------- */
  var progress = document.getElementById('progress');
  var sticky = document.getElementById('sticky');
  var header = document.getElementById('header');
  var hero = document.querySelector('.hero');
  function onScroll() {
    var y = window.scrollY || document.documentElement.scrollTop;
    var height = document.documentElement.scrollHeight - window.innerHeight;
    if (progress) progress.style.width = (height > 0 ? (y / height) * 100 : 0) + '%';
    if (sticky) sticky.classList.toggle('show', y > (hero ? hero.offsetHeight * 0.5 : 400));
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

  /* ---------- Счётчики ---------- */
  function animateCount(node) {
    var target = parseInt(node.getAttribute('data-count-to'), 10) || 0;
    if (reduceMotion) {
      node.textContent = ruNum(target);
      return;
    }
    var duration = Math.min(1800, Math.max(700, Math.log10(target + 1) * 600));
    var start = null;
    function step(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      node.textContent = ruNum(target * eased);
      if (p < 1) requestAnimationFrame(step);
      else node.textContent = ruNum(target);
    }
    requestAnimationFrame(step);
  }
  var counters = document.querySelectorAll('[data-count-to]');
  if (counters.length) {
    if ('IntersectionObserver' in window) {
      var cio = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            cio.unobserve(entry.target);
          }
        });
      }, {threshold: 0.55});
      counters.forEach(function (node) { cio.observe(node); });
    } else {
      counters.forEach(animateCount);
    }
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
  var METRIKA_ID = 10094590;
  var sameOrigin = /(^|\.)omsktour\.ru$/i.test(window.location.hostname);

  var lastTrigger = null;
  var submitted = false;
  var loading = false;
  var submitLabel = submitBtn ? submitBtn.textContent : 'Отправить заявку';
  var phoneMask = '+7 (###) ###-##-##';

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
      parts.push('Направление: ' + direction + ' с кэшбэком 10%.');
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
      formData.append('PAGE', 'ТурВишенка');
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
