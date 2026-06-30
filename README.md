#  Tournament Scoring System

A web-based Tournament Scoring System developed using **Laravel 11** to manage tournament events, teams, participants, registrations, scores, and automatically generate team and individual leaderboards.

This project was developed to meet the requirements of **Pearson BTEC Level 3 – Unit 4: Programming (Task 2)**.

---

#  Project Overview

The Tournament Scoring System is designed to help organize and manage a tournament where participants compete either individually or as part of a team.

The system allows administrators to create events, register participants, record competition results, calculate scores automatically, and display the final rankings and winners.

The application follows a structured software development approach including planning, implementation, testing, and evaluation.

---

#  Features

* Dashboard
* Team Management (Create, Edit, Delete)
* Participant Management (Create, Edit, Delete)
* Event Management (Create, Edit, Delete)
* Registration Management
* Score Management
* Automatic Score Calculation
* Team Leaderboard
* Individual Leaderboard
* Winners Page
* Dark / Light Mode
* Form Validation
* Flash Success Messages
* Responsive User Interface

---

#  Technologies Used

* Laravel 11
* PHP 8
* Blade Template Engine
* Tailwind CSS
* Vite
* SQLite
* Eloquent ORM

---

#  Project Structure

```text
app/
 ├── Http/
 │    └── Controllers/
 ├── Models/
 ├── Services/
database/
 ├── migrations/
 ├── seeders/
resources/
 ├── views/
 ├── css/
routes/
 └── web.php
```

---

#  Project Objectives

The system was developed to:

* Manage tournament teams and participants.
* Create and manage tournament events.
* Register participants in events.
* Record event results.
* Calculate scores automatically.
* Display team and individual rankings.
* Identify tournament winners.

---

#  How to Run the Project
    ##  How to Run the Project

### Requirements

Before running the project, make sure you have the following installed:

* PHP 8.2 or later
* Composer
* Node.js (v18 or later)
* npm
* Git

### Installation

1. Clone the repository:

```bash
git clone https://github.com/your-username/tournament-scoring-system.git
cd tournament-scoring-system
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install frontend dependencies:

```bash
npm install
```

4. Create the environment file:

```bash
cp .env.example .env
```

> On Windows, if the `cp` command is unavailable, simply copy `.env.example` and rename it to `.env`.

5. Generate the application key:

```bash
php artisan key:generate
```

6. Create the SQLite database:

Create a file named:

```text
database/database.sqlite
```

7. Configure the database in the `.env` file:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

8. Run the database migrations and seeders:

```bash
php artisan migrate --seed
```

9. Start the Vite development server:

```bash
npm run dev
```

10. In another terminal, start the Laravel development server:

```bash
php artisan serve
```

11. Open your browser:

```text
http://127.0.0.1:8000
```

## Requirements

* PHP 8.2+
* Composer
* Node.js
* npm

## Installation

Clone the repository:

```bash
git clone <repository-url>
cd tournament-scoring-system
```

Install dependencies:

```bash
composer install
```

Install frontend packages:

```bash
npm install
```

Create the environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Create the SQLite database:

```
database/database.sqlite
```

Run the migrations and seeders:

```bash
php artisan migrate --seed
```

Start the Vite development server:

```bash
npm run dev
```

Start Laravel:

```bash
php artisan serve
```

Open your browser:

```
http://127.0.0.1:8000
```

---

# 📊 Main Modules

* Dashboard
* Teams
* Participants
* Events
* Registrations
* Scores
* Leaderboard
* Winners

---

# 📈 Scoring System

The application automatically calculates points based on participants' positions in each event.

Scores are accumulated to generate:

* Team Leaderboard
* Individual Leaderboard

The system automatically identifies the highest-ranked team and participant as the tournament winners.

---

# 📸 Screenshots

Screenshots of the application can be added here.

* Dashboard
* Teams
* Participants
* Events
* Scores
* Leaderboard
* Winners

---

#  Future Improvements

Possible future enhancements include:

* User authentication and role management.
* Export results to PDF or Excel.
* Advanced tournament statistics.
* Search and filtering.
* Email notifications.

---

#  Developer

**Ziad Ayman**

Laravel & PHP Developer

---

#  Academic Information

**Course:** Pearson BTEC Level 3 National Extended Diploma

**Unit:** Unit 4 – Programming

**Task:** Task 2 – Tournament Scoring System

---

#  License

This project was developed for educational purposes as part of the Pearson BTEC Unit 4 Programming assessment.
