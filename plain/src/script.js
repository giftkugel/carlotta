// Get the appropriate emoji based on age in years
function getAgeEmoji(years) {
    if (years < 6) return '👶';      // Baby (0-5 years)
    if (years < 18) return '🧒';      // Child/Teenager (6-17 years)
    if (years < 65) return '🧑';      // Adult (18-64 years)
    return '🧓';                       // Older person (65+ years)
}

// Detect browser language and apply translations
function applyLanguage(years = 0) {
    const userLang = navigator.language || navigator.userLanguage;
    const isGerman = userLang.toLowerCase().startsWith('de');
    const lang = isGerman ? 'de' : 'en';
    const emoji = getAgeEmoji(years);

    // Update all elements with language attributes
    document.querySelectorAll('[data-en][data-de]').forEach(element => {
        let text = element.getAttribute(`data-${lang}`);

        // Replace emoji in the title if it contains one
        if (element.tagName === 'H1') {
            text = text.replace(/👶|🧒|🧑|🧓/, emoji);
        }

        element.textContent = text;
    });

    // Update html lang attribute
    document.documentElement.lang = lang;
}

// Apply language on page load
applyLanguage();

// Carlotta's birth date and time
const birthDate = new Date('2026-01-06T20:03:00');

function updateTimer() {
    const now = new Date();
    const diff = now - birthDate;

    // Calculate time units
    const totalSeconds = Math.floor(diff / 1000);
    const totalMinutes = Math.floor(totalSeconds / 60);
    const totalHours = Math.floor(totalMinutes / 60);
    const totalDays = Math.floor(totalHours / 24);

    // Calculate years and remaining days
    let years = 0;
    let months = 0;
    let days = totalDays;

    // Calculate years
    let tempDate = new Date(birthDate);
    while (tempDate.setFullYear(tempDate.getFullYear() + 1) <= now) {
        years++;
    }
    tempDate.setFullYear(tempDate.getFullYear() - 1);

    // Calculate months
    while (tempDate.setMonth(tempDate.getMonth() + 1) <= now) {
        months++;
    }
    tempDate.setMonth(tempDate.getMonth() - 1);

    // Calculate remaining days
    days = Math.floor((now - tempDate) / (1000 * 60 * 60 * 24));

    // Calculate hours, minutes, seconds
    const hours = totalHours % 24;
    const minutes = totalMinutes % 60;
    const seconds = totalSeconds % 60;

    // Update the display
    document.getElementById('years').textContent = years;
    document.getElementById('months').textContent = months;
    document.getElementById('days').textContent = days;
    document.getElementById('hours').textContent = hours;
    document.getElementById('minutes').textContent = minutes;
    document.getElementById('seconds').textContent = seconds;

    // Update the emoji in the title based on age
    applyLanguage(years);
}

// Update immediately on load
updateTimer();

// Update every second
setInterval(updateTimer, 1000);
