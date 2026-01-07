# Welcome Baby Page

A beautiful, responsive web page to welcome a newborn baby with a live age counter showing how long they've been on Earth.

## Features

- **Live Age Counter**: Real-time display of years, months, days, hours, minutes, and seconds since birth
- **Bilingual Support**: Automatically detects browser language and displays content in German or English
- **Age-Appropriate Emoji**: The welcome emoji changes automatically based on age:
  - 👶 Baby (0-12 years)
  - 🧒 Child/Teenager (13-17 years)
  - 🧑 Adult (18-64 years)
  - 🧓 Older person (65+ years)
- **Responsive Design**: Optimized for both desktop and mobile devices
- **SEO-Friendly**: Includes metadata for nice link previews on social media

## Project Structure

```
.
├── src/
│   ├── index.html      # Main HTML page
│   ├── style.css       # Styling
│   └── script.js       # JavaScript logic
├── .github/
│   └── workflows/
│       └── deploy.yml  # GitHub Pages deployment workflow
└── README.md
```

## Customization

To personalize the page for your baby:

1. **Birth Date & Time**: Edit `script.js` and update the birth date:
   ```javascript
   const birthDate = new Date('YYYY-MM-DDTHH:MM:SS');
   ```

2. **Baby's Name**: Update the name in `index.html` in both the English (`data-en`) and German (`data-de`) attributes:
   ```html
   <h1 data-en="Welcome, YourBabyName! 👶" data-de="Willkommen, YourBabyName! 👶">
   ```

3. **Colors**: Customize the color scheme in `style.css` by changing the gradient colors and theme colors.

## Deployment

The project is configured to deploy automatically to GitHub Pages:

1. Push your code to the `main` branch
2. Go to repository Settings → Pages
3. Under "Build and deployment", select **Source: GitHub Actions**
4. The page will be automatically deployed on every push

Your page will be available at: `https://<your-username>.github.io/<repository-name>/`

## Local Development

Simply open `src/index.html` in your web browser. No build process or server required!

## Technologies Used

- Pure HTML5, CSS3, and JavaScript (no frameworks)
- CSS Grid for responsive layout
- GitHub Actions for automated deployment

## License

Feel free to use and customize this project for your own purposes.
