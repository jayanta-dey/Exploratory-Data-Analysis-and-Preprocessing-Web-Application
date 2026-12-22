# Student Well-being Questionnaire

A Laravel web app that collects three standard questionnaires from students, works out the scores and prepares the answers for analysis.

| Questionnaire | Measures | Score |
|---|---|---|
| PHQ-9 | Depression | 0 to 27 |
| GAD-7 | Anxiety | 0 to 21 |
| PSS-10 | Stress | 0 to 40 |

## Features

- One form for background details and all three questionnaires, with input checks
- Total score and severity level for each questionnaire
- Age and CGPA ranges turned into numbers for later analysis
- Result page and a paged list of submissions

**Built with:** PHP 8.2, Laravel 12, Blade, SQLite

## Run it

```bash
git clone https://github.com/jayanta-dey/Exploratory-Data-Analysis-and-Preprocessing-Web-Application.git
cd Exploratory-Data-Analysis-and-Preprocessing-Web-Application
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Then open http://127.0.0.1:8000.

## Status

- University project. It is a screening aid, not a medical diagnosis.
- There is no sign-in, so anyone who can open the site can read every submission. Do not collect real answers without adding one.
- `PredictionController` is an unfinished placeholder and is not connected to a route.
