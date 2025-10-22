# 🤖 ATLAS AI – Laravel Chat Agent

ATLAS is an intelligent AI companion built using **Laravel** and **OpenAI’s GPT models**.  
It can hold conversations, remember context, and respond naturally to users.  

---

## 🚀 Features

- 💬 Chat-based AI assistant powered by OpenAI.
- 🧠 Context memory (saves previous messages per conversation).
- 👤 Personalized system prompt (acts as “ATLAS” created by Yassin Fikri).
- 🗂️ Clean MVC Laravel structure.
- ⚙️ Fully configurable via `.env` file.

---

## 🧩 Tech Stack

- **Laravel 10+**
- **OpenAI API**
- **MySQL / SQLite** (for storing messages)
- **TailwindCSS / Blade** (if UI included)
- **PHP 8.1+**

---

## 📦 Installation

### 1️⃣ Clone the repository
git clone https://github.com/yourusername/atlas-ai.git
cd atlas-ai

2️⃣ Install dependencies
composer install


If you’re also using a frontend build (like Vite or npm):

npm install && npm run dev

⚙️ Environment Setup
3️⃣ Create a .env file

Duplicate the example file:

cp .env.example .env


Then open .env and update your database + OpenAI settings 👇

APP_NAME="ATLAS AI"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=atlas_ai
DB_USERNAME=root
DB_PASSWORD=

# OpenAI Configuration
OPENAI_API_KEY=your_openai_api_key_here
OPENAI_BASE=https://api.openai.com
OPENAI_MODEL=gpt-4o-mini

🔑 Get Your OpenAI API Key

Go to https://platform.openai.com

Sign in (or create a free account).

Navigate to API Keys.

Click “Create new secret key”.

Copy the key and paste it in your .env file under:

OPENAI_API_KEY=sk-xxxxxxxxxxxxxxxxxxxx


⚠️ Important:
Never share your real API key publicly or commit it to GitHub!

🧰 Database Setup

Run migrations:

php artisan migrate


You can use phpMyAdmin, HeidiSQL, or Laravel’s built-in SQLite for testing.

🧠 Running the App

Start the Laravel server:

php artisan serve


Your app will be available at:

http://localhost:8000
