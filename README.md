### Test Assignment: Netflix Dataset REST API with Laravel

This project is a RESTful API built with the **Laravel** framework to interact with a Netflix dataset. The API allows you to view movies, manage reviews, and access user information. It demonstrates key skills, including:

* Relational database modeling with a `many-to-many` relationship
* Data import from CSV files
* Developing a REST API with filtering and pagination
* Project containerization using **Docker** and **Docker Compose**

-----

### **1. Local Project Setup**

To run the project locally, you need to have **Docker** and **Docker Compose** installed.

1.  **Clone the repository:**

    ```bash
    git clone [link_to_your_repository]
    ```

2.  **Set up environment variables:**
    Copy the `.env.example` file to `.env`.

    ```bash
    cp .env.example .env
    ```

3.  **Install dependencies:**
    Run the application container and install all PHP dependencies using Composer.

    ```bash
    docker-compose run --rm app composer install
    ```

4.  **Start the containers:**
    Launch all services (web server and database) in the background.

    ```bash
    docker-compose up -d
    ```

-----

### **2. Running Migrations and Importing Data**

Once the containers are up and running, you need to set up the database.

1.  **Execute migrations:**
    This command will create the necessary tables (`users`, `movies`, `reviews`) and configure the relationships between them.

    ```bash
    docker-compose exec app php artisan migrate
    ```

2.  **Import data from CSV:**
    This command will populate the tables with data from the provided CSV files.

    ```bash
  
    docker-compose exec laravel_app php artisan import:users storage/app/csv/users.csv 
    docker-compose exec laravel_app php artisan import:movies storage/app/csv/movies.csv 
    docker-compose exec laravel_app php artisan import:reviews storage/app/csv/reviews.csv

    ```

-----

### **3. API Call Examples**

The base URL for all requests is: `http://localhost:8000/api/v1/`

You can use **curl** or **Postman** to test the endpoints.

#### **Movies Endpoints**

* **Get a list of movies with pagination:**
  ```bash
  curl -X GET "http://localhost:8000/api/v1/movies?page=1&per_page=10"
  ```
* **Filter by genre and year:**
  ```bash
  curl -X GET "http://localhost:8000/api/v1/movies?genre=Drama&release_year=2021"
  ```
* **Sort by title (descending):**
  ```bash
  curl -X GET "http://localhost:8000/api/v1/movies?sort_by=title&sort_direction=desc"
  ```
* **Get movie details and all associated reviews:**
  ```bash
  curl -X GET "http://localhost:8000/api/v1/movies/1"
  ```

#### **Reviews Endpoints**

* **Create a new review:**
  ```bash
  curl -X POST http://localhost:8000/api/reviews \
    -H "Content-Type: application/json" \
    -d '{"user_id": 1, "movie_id": 15, "rating": 5, "comment": "Excellent movie, highly recommend!"}'
  ```
* **Update an existing review:**
  ```bash
  curl -X PUT http://localhost:8000/api/reviews/1 \
    -H "Content-Type: application/json" \
    -d '{"rating": 4, "comment": "Good, but not perfect."}'
  ```
* **Delete a review:**
  ```bash
  curl -X DELETE http://localhost:8000/api/reviews/1
  ```

#### **Users Endpoints**

* **Get a list of users with their reviews:**
  ```bash
  curl -X GET "http://localhost:8000/api/users?page=1"
  ```