# Sum-Even API (Yii2)
This is a simple REST API built with Yii2 that calculates the sum of even numbers from a JSON array.

## Requirements
- PHP 8.3+
- Composer
- Docker
- Make (optional, for running predefined commands)
- Yii2

## Makefile Commands
This project includes a **Makefile** to simplify common tasks like building containers, running tests, and opening a shell.

### Usage
#### Build Docker containers:
```
make build
```

#### Start containers in background:
```
make up
```

#### Stop and remove containers:
```
make down
```

#### Run PHPUnit tests:
```
make test
```

#### Open a bash shell inside the running container:
```
make shell
```

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/lenen0k/collaborator-test.git
cd sum-even-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Run Docker

```bash
docker compose build
docker compose up -d
```

## API Usage
### Endpoint

```
POST /api/sum-even
Content-Type: application/json
```

### Request Body

```
{
  "numbers": [1, 2, 3, 4, 5, 6]
}
```

### Response

```
{
  "sum": 12
}
```

### Error Response
If the input is invalid (e.g., missing or non-integer values):

```
{
    "errors": {
        "numbers": [
            "Numbers must be an integer."
        ]
    }
}
```

## Running Tests
```
docker compose exec app bash
./vendor/bin/phpunit --configuration phpunit.xml
```

## Project Structure
```
sum-even-api/
│
├── config/             # Yii2 configuration files
├── controllers/        # REST controllers (ApiController)
├── src/
│   ├── dto/            # Data Transfer Objects (NumbersDTO)
│   └── services/       # Business logic services (SumService)
├── tests/              # PHPUnit tests
│   └── unit/           # Unit tests
├── validators/         # Input validators (NumbersValidator)
├── vendor/             # Composer dependencies
├── web/                # Web entry point (index.php)
├── Dockerfile          # Dockerfile for PHP container
├── docker-compose.yml  # Docker Compose configuration
├── Makefile            # Predefined commands for Docker and tests
├── composer.json
└── phpunit.xml
```
