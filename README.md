<div align="center">

# Movie Reviewer

A movie catalogue with reviews, watchlists and an admin moderation panel, in plain PHP and MySQL.

![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white&style=flat-square)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white&style=flat-square)
![no framework](https://img.shields.io/badge/no%20framework-vanilla%20PHP-6E7781?style=flat-square)

</div>

![The catalogue page](screenshot-home.png)

## What it does

- Browse every movie as a card: poster, genre, release year, average rating and review count.
- Filter by genre, or search titles, genres and descriptions.
- Open a movie for its poster, description and approved reviews.
- Register, log in, and stay logged in with a remember-me cookie.
- Add movies to a watchlist and remove them again.
- Write a review with a star rating; it stays pending until an admin approves it.
- Admin panel: pending review queue with approve and reject, movie list, add and edit movies.

## Screens

| Movie page with approved reviews | Watchlist |
|---|---|
| ![Movie page](screenshot-movie.png) | ![Watchlist](screenshot-watchlist.png) |

| Admin dashboard | Review moderation |
|---|---|
| ![Admin dashboard](screenshot-admin.png) | ![Review moderation](screenshot-reviews.png) |

![Login](screenshot-login.png)

## Running it

You need PHP 8 with the `mysqli` extension, and MySQL or MariaDB.

```bash
git clone https://github.com/jack10A/Movie-Reviewer-Web-Platform-.git
cd Movie-Reviewer-Web-Platform-
cp "web project/config.example.php" "web project/config.php"
```

Fill in your database details in `web project/config.php`, then serve the app:

```bash
php -S localhost:8000 -t "web project"
```

Open http://localhost:8000/index.php. `config.php` is git-ignored; the example file holds placeholders only.

Upgrading an existing database: run `php migrate_passwords.php` once from the `web project` folder. It hashes any password still stored in plain text, and it is safe to run twice.

## Database

The repository does not ship a schema dump. These are the tables the code expects, written out so the app can be stood up from a clean database:

```sql
CREATE TABLE genres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE movies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  release_year INT,
  image_url VARCHAR(255),
  genre_id INT,
  FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE SET NULL
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  movie_id INT NOT NULL,
  rating INT NOT NULL,
  comment TEXT,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE watchlists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  movie_id INT NOT NULL,
  added_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE remember_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  selector VARCHAR(255) NOT NULL,
  hashed_validator VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

`movies.image_url` holds a file name only; the pages load it from `assets/images/`.

## Notes

The screenshots were taken from a local run with a demo database, seeded from the poster files in `assets/images/`. No data ships with the repository.
