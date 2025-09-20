# 📌 Laravel URL Shortener API

This project allows users to register/login, shorten long URLs into short codes, and manage their own shortened URLs.

---

## 🚀 Features

- User Registration & Login (Authentication with Laravel Sanctum)
- URL Shortening with unique short code
- User-specific URL list
- Redirect short URL → original URL
- Track number of visits (click count)
- (Optional) Expiration support for URLs

---

## ⚙️ Project Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/smsarowar/assignment-4.git
   cd url-shortener
---
2. **Install dependencies**

     ```bash
       composer install
   ```
3. **Environment setup**
    
     ```bash
       cp .env.example .env
       php artisan key:generate
   ```
. **Set your database credentials in .env file**

4. **Environment setup****
   ```bash
       php artisan migrate
   ```
   
   
5. **Run server****
   ```bash
       php artisan serve
   ```
   
   

