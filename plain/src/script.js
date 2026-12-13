// Detect browser language and apply translations (once, on load)
function applyLanguage() {
    const lang = (navigator.language || 'en').toLowerCase().startsWith('de') ? 'de' : 'en';

    document.querySelectorAll('[data-en][data-de]').forEach(element => {
        element.textContent = element.getAttribute(`data-${lang}`);
    });

    document.documentElement.lang = lang;
}

applyLanguage();

// Carlotta's birth date and time (Germany, CET = UTC+01:00)
const birthDate = new Date('2026-01-06T20:03:00+01:00');

const AGE_EMOJIS = /👶|🧒|🧑|🧓/;

// Get the appropriate emoji based on age in years
function getAgeEmoji(years) {
    if (years < 6) return '👶';      // Baby (0-5 years)
    if (years < 18) return '🧒';     // Child/Teenager (6-17 years)
    if (years < 65) return '🧑';     // Adult (18-64 years)
    return '🧓';                      // Older person (65+ years)
}

// Returns a copy of base shifted by the given calendar amounts (local time)
function shiftDate(base, years, months, days) {
    const date = new Date(base);
    date.setFullYear(date.getFullYear() + years, date.getMonth() + months, date.getDate() + days);
    return date;
}

// Calendar age: whole years, months and days, then the exact time since the last full day
function calculateAge(from, now) {
    let years = 0;
    let months = 0;
    let days = 0;

    while (shiftDate(from, years + 1, 0, 0) <= now) years++;
    while (shiftDate(from, years, months + 1, 0) <= now) months++;
    while (shiftDate(from, years, months, days + 1) <= now) days++;

    const restSeconds = Math.max(0, Math.floor((now - shiftDate(from, years, months, days)) / 1000));

    return {
        years,
        months,
        days,
        hours: Math.floor(restSeconds / 3600),
        minutes: Math.floor(restSeconds / 60) % 60,
        seconds: restSeconds % 60
    };
}

// Replace the age emoji in the heading and the browser tab title
function updateAgeEmoji(years) {
    const emoji = getAgeEmoji(years);
    document.getElementById('age-emoji').textContent = emoji;
    document.title = document.title.replace(AGE_EMOJIS, emoji);
}

function updateTimer() {
    const age = calculateAge(birthDate, new Date());

    Object.entries(age).forEach(([unit, value]) => {
        const element = document.getElementById(unit);
        if (element.textContent === String(value)) return;

        element.textContent = value;
        const tile = element.closest('.time-unit');
        tile.classList.remove('pop');
        void tile.offsetWidth; // restart the animation
        tile.classList.add('pop');
    });

    updateAgeEmoji(age.years);
}

document.querySelectorAll('.time-unit').forEach(tile => {
    tile.addEventListener('animationend', () => tile.classList.remove('pop'));
});

// Update immediately on load
updateTimer();

// Update every second
setInterval(updateTimer, 1000);
