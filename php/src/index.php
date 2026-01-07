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
        'title' => 'Welcome Carlotta! 👶',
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
        'footer' => '💕 Every moment is precious 💕',
        'description' => 'Welcome page for baby Carlotta, born on January 6, 2026. Watch her time on Earth grow with a live counter.'
    ],
    'de' => [
        'title' => 'Willkommen, Carlotta! 👶',
        'subtitle' => 'Ein neues Leben hat begonnen',
        'born' => 'Geboren:',
        'birth_date' => '6. Januar 2026 um 20:03',
        'time_on_earth' => 'Zeit auf der Welt',
        'years' => 'Jahre',
        'months' => 'Monate',
        'days' => 'Tage',
        'hours' => 'Stunden',
        'minutes' => 'Minuten',
        'seconds' => 'Sekunden',
        'footer' => '💕 Jeder Moment ist kostbar 💕',
        'description' => 'Willkommensseite für Baby Carlotta, geboren am 6. Januar 2026. Verfolgen Sie ihre Lebenszeit mit einem Live-Zähler.'
    ]
];

$t = $translations[$lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($t['title']); ?></title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo htmlspecialchars($t['description']); ?>">
    <meta name="author" content="Carlotta's Family">

    <!-- Open Graph Meta Tags for Facebook, LinkedIn, etc. -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($t['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($t['description']); ?>">
    <meta property="og:site_name" content="Welcome Carlotta">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($t['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($t['description']); ?>">

    <!-- Theme Color -->
    <meta name="theme-color" content="#ff6b9d">

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1 id="title"><?php echo htmlspecialchars($t['title']); ?></h1>
        <p class="subtitle"><?php echo htmlspecialchars($t['subtitle']); ?></p>

        <div class="birth-info">
            <strong><?php echo htmlspecialchars($t['born']); ?></strong> <span class="birth-date"><?php echo htmlspecialchars($t['birth_date']); ?></span>
        </div>

        <h2 style="color: #667eea; margin-bottom: 20px;"><?php echo htmlspecialchars($t['time_on_earth']); ?></h2>

        <div class="timer-grid">
            <div class="time-unit">
                <span class="time-value" id="years">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['years']); ?></span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="months">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['months']); ?></span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="days">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['days']); ?></span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="hours">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['hours']); ?></span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="minutes">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['minutes']); ?></span>
            </div>
            <div class="time-unit">
                <span class="time-value" id="seconds">0</span>
                <span class="time-label"><?php echo htmlspecialchars($t['seconds']); ?></span>
            </div>
        </div>

        <div class="footer"><?php echo htmlspecialchars($t['footer']); ?></div>
    </div>

    <script src="script.js"></script>
</body>
</html>
