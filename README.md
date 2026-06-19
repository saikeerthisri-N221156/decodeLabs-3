# Project 3 - Movies Database API

Project 3 is a PHP and MySQL backend that reads movie data from a database and returns it as JSON. It is designed to power the movie section of the frontend in Project 1.

## Features

- Database-backed `GET` endpoint for movie data
- JSON output for frontend consumption
- Simple connection file for MySQL
- Basic connection test script

## Files

- `db.php` - opens the MySQL connection
- `movies.php` - returns all movies from the database as JSON
- `test.php` - simple connection test

## Requirements

- XAMPP or another local PHP/MySQL environment
- A MySQL database named `moviedb`
- A `movies` table with movie rows

Example table structure:

```sql
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    poster VARCHAR(255) NOT NULL
);
```

## Endpoint

### `GET /movies.php`
Returns all movie records from the `movies` table as JSON.

Example response:

```json
[
  {
    "id": "1",
    "title": "Titanic",
    "description": "An unforgettable romance aboard the legendary ship.",
    "poster": "images/titanic.jpeg"
  }
]
```

## How to Run

1. Import or create the `moviedb` database.
2. Create the `movies` table and insert sample records.
3. Place the project inside your local PHP server directory.
4. Open `movies.php` in the browser or call it from the frontend.

Example cURL request:

```bash
curl -X GET http://localhost/decodeLabs/project3/movies.php
```

## Notes

- The API only reads movie records and does not add or update them yet.
- The frontend in Project 1 should fetch movie data from this endpoint.
- If the database connection fails, `db.php` will stop execution with an error message.
