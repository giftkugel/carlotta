<?php
// Detect language from Accept-Language header
$lang = 'en'; // default
if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    $acceptLang = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE']);
    if (str_starts_with($acceptLang, 'de')) {
        $lang = 'de';
    }
}

// Translations
$translations = [
    'en' => [
        'title' => 'Welcome, Carlotta! 👶',
        'heading' => 'Welcome, Carlotta!',
        'subtitle' => 'A precious new life has begun',
        'born' => 'Born:',
        'birth_date' => 'January 6, 2026 at 20:03',
        'time_on_earth' => 'Time on Earth',
        'years' => 'Years',
        'months' => 'Months',
        'days' => 'Days',
        'hours' => 'Hours',
        'minutes' => 'Minutes',
        'seconds' => 'Seconds',
        'footer' => 'Every moment is precious',
        'description' => 'Welcome page for baby Carlotta, born on January 6, 2026. Watch her time on Earth grow with a live counter.'
    ],
    'de' => [
        'title' => 'Willkommen, Carlotta! 👶',
        'heading' => 'Willkommen, Carlotta!',
        'subtitle' => 'Ein kostbares neues Leben hat begonnen',
        'born' => 'Geboren:',
        'birth_date' => '6. Januar 2026 um 20:03',
        'time_on_earth' => 'Zeit auf der Erde',
        'years' => 'Jahre',
        'months' => 'Monate',
        'days' => 'Tage',
        'hours' => 'Stunden',
        'minutes' => 'Minuten',
        'seconds' => 'Sekunden',
        'footer' => 'Jeder Moment ist kostbar',
        'description' => 'Willkommensseite für Baby Carlotta, geboren am 6. Januar 2026. Verfolgen Sie ihre Zeit auf der Erde mit einem Live-Zähler.'
    ]
];

$t = $translations[$lang];

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$units = ['years', 'months', 'days', 'hours', 'minutes', 'seconds'];
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($t['title']) ?></title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="<?= e($t['description']) ?>">
    <meta name="author" content="Carlotta's Family">

    <!-- Open Graph Meta Tags for Facebook, LinkedIn, etc. -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($t['title']) ?>">
    <meta property="og:description" content="<?= e($t['description']) ?>">
    <meta property="og:site_name" content="Welcome Carlotta">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= e($t['title']) ?>">
    <meta name="twitter:description" content="<?= e($t['description']) ?>">

    <!-- Theme Color -->
    <meta name="theme-color" content="#eadcff">

    <!-- Fonts & Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Poppins:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sky" aria-hidden="true">
        <span class="float f1">☁️</span>
        <span class="float f2">🌙</span>
        <span class="float f3">🧸</span>
        <span class="float f4">🎈</span>
        <span class="float f5">⭐</span>
        <span class="float f6">⭐</span>
    </div>

    <div class="container">
        <h1><span class="title-text"><?= e($t['heading']) ?></span> <span class="age-emoji" id="age-emoji">👶</span></h1>
        <p class="subtitle"><?= e($t['subtitle']) ?></p>

        <div class="birth-info">
            <strong><?= e($t['born']) ?></strong>
            <span><?= e($t['birth_date']) ?></span>
        </div>

        <h2><?= e($t['time_on_earth']) ?></h2>

        <div class="timer-grid">
<?php foreach ($units as $unit): ?>
            <div class="time-unit">
                <span class="time-value" id="<?= $unit ?>">0</span>
                <span class="time-label"><?= e($t[$unit]) ?></span>
            </div>
<?php endforeach; ?>
        </div>

        <div class="footer">
            <span class="heart">💕</span>
            <span class="footer-text"><?= e($t['footer']) ?></span>
            <span class="heart">💕</span>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
