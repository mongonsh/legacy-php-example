# PHP7 Legacy Project - Docker Demo

This is a simple PHP7 project that demonstrates deprecated features which will cause **warnings and fatal errors in PHP8**. The project includes a basic login system with intentionally outdated PHP code.

## 🚨 PHP8 Compatibility Issues

This project contains the following deprecated PHP7 features that **WILL BREAK** in PHP8:

### Fatal Errors in PHP8:
- `each()` function - **Removed in PHP8**
- `create_function()` - **Removed in PHP8**
- `mysql_*()` functions - **Removed in PHP8**
- `ereg*()` functions - **Removed in PHP8**
- `split()` function - **Removed in PHP8**
- `mcrypt_*()` functions - **Removed in PHP8**
- `__autoload()` function - **Removed in PHP8**

## 🐳 Docker Setup

### Prerequisites
- Docker
- Docker Compose

### Running the Application

1. **Build and start containers:**
   ```bash
   docker-compose up --build -d
   ```

2. **Access the application:**
   - Open your browser and go to: http://localhost:8080
   - Use the following credentials:
     - **Username:** `admin`
     - **Password:** `password`

3. **Stop containers:**
   ```bash
   docker-compose down
   ```

## 📁 Project Structure

```
├── Dockerfile              # PHP7.4 with Apache
├── docker-compose.yml      # Container orchestration
├── index.php              # Login form with deprecated code
├── login.php              # Authentication with deprecated functions
├── home.php               # Welcome page with session management
├── style.css              # Basic styling
└── README.md              # This file
```

## 🔧 Features

- **Simple Login System:** Username/password authentication
- **Session Management:** Basic PHP sessions
- **Deprecated Code Examples:** Multiple PHP7 features that break in PHP8
- **Docker Environment:** Containerized PHP7.4 + Apache + MySQL
- **Responsive Design:** Clean CSS styling

## ⚠️ Testing PHP8 Incompatibility

To see the errors this code would produce in PHP8:

1. **Change Dockerfile to use PHP8:**
   ```dockerfile
   FROM php:8.0-apache
   ```

2. **Rebuild and run:**
   ```bash
   docker-compose up --build
   ```

3. **Expected Results:**
   - Fatal errors due to removed functions
   - Application will not work properly
   - Multiple deprecation warnings

## 🎯 Educational Purpose

This project serves as an educational example of:
- Legacy PHP code migration challenges
- Docker containerization for PHP applications
- PHP version compatibility issues
- Common deprecated functions that need updating

## 📝 Login Credentials

- **Username:** `admin` | **Password:** `password`
- **Username:** `user` | **Password:** `test123`

## 🔍 What to Observe

1. **In PHP7:** Application works normally
2. **In PHP8:** Multiple fatal errors and broken functionality
3. **Deprecated Functions:** See warnings in error logs
4. **Session Handling:** Basic authentication flow

---

**Note:** This project is intentionally created with deprecated code for educational purposes. In production, all deprecated functions should be replaced with their modern equivalents.