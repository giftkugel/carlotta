# Welcome Baby Page

A beautiful, responsive web page to welcome a newborn baby with a live age counter showing how long they've been on Earth.

## Features

- **Live Age Counter**: Real-time display of years, months, days, hours, minutes, and seconds since birth
- **Bilingual Support**: Automatically detects browser language and displays content in German or English
- **Age-Appropriate Emoji**: The welcome emoji changes automatically based on age:
  - 👶 Baby (0-5 years)
  - 🧒 Child/Teenager (6-17 years)
  - 🧑 Adult (18-64 years)
  - 🧓 Older person (65+ years)
- **Designs That Grow Up**: The look, decorations and texts change automatically with the child's age (animations respect *reduced motion*):
  - 0-2 years: pastel nursery with toy-block counters, clouds, stars and balloons
  - 3-5 years: sunny playground with bright, chunky blocks
  - 6-11 years: space explorer with a starry night sky and glowing counters
  - 12+ years: aurora gradient with a frosted-glass card and a cleaner font

  Preview any design by adding `?age=N` to the URL, e.g. `index.html?age=6`.
- **Responsive Design**: Optimized for both desktop and mobile devices
- **SEO-Friendly**: Includes metadata for nice link previews on social media

## Project Structure

The page exists in two variants with the same look and behaviour:

```
.
├── plain/src/          # Static version (deployed to GitHub Pages)
│   ├── index.html      # Translations in data-en / data-de attributes
│   ├── style.css
│   └── script.js       # Language detection + live counter
├── php/src/            # Server-rendered version (language from Accept-Language header)
│   ├── index.php
│   ├── style.css       # Same as plain/src/style.css
│   └── script.js       # Live counter
├── docker-php.sh       # Runs the PHP version locally
├── .github/
│   └── workflows/
│       └── deploy.yml  # GitHub Pages deployment workflow (plain version)
└── README.md
```

## Customization

To personalize the page for your baby:

1. **Birth Date & Time**: Edit `script.js` (in both variants) and update the birth date. Always include the
   UTC offset of the birth place, otherwise every visitor's browser uses its own time zone:
   ```javascript
   const birthDate = new Date('YYYY-MM-DDTHH:MM:SS+01:00');
   ```

2. **Baby's Name**: Update the name in `plain/src/index.html` in both the English (`data-en`) and German (`data-de`) attributes, and in the `$translations` array of `php/src/index.php`:
   ```html
   <h1 data-en="Welcome, YourBabyName! 👶" data-de="Willkommen, YourBabyName! 👶">
   ```

3. **Colors**: Customize the pastel palette via the CSS variables at the top of `style.css`, and the age designs via the `body[data-theme="…"]` blocks (keep both copies in sync).
4. **Age designs**: The age thresholds, decorations and per-age texts live in the `THEMES` array in `script.js` (both variants).

## Deployment

The project is configured to deploy automatically to GitHub Pages:

1. Push your code to the `main` branch
2. Go to repository Settings → Pages
3. Under "Build and deployment", select **Source: GitHub Actions**
4. The page will be automatically deployed on every push

Your page will be available at: `https://<your-username>.github.io/<repository-name>/`

## Local Development

**Plain version:** open `plain/src/index.html` in your web browser. No build process or server required!

**PHP version:** run `./docker-php.sh` (requires Docker) and open http://localhost:9080.

## Technologies Used

- Pure HTML5, CSS3, and JavaScript (no frameworks)
- PHP 8 for the server-rendered variant
- [Fredoka](https://fonts.google.com/specimen/Fredoka) from Google Fonts
- CSS Grid for responsive layout
- GitHub Actions for automated deployment

## License

Feel free to use and customize this project for your own purposes.
