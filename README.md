# 🤖 AI Blog Generator

An AI-powered blog generation web application that creates SEO-friendly blog posts using Google's Gemini API. Users can generate, edit, save, copy, download, and manage blog content through a modern dashboard.

---

## ✨ Features

- 🔐 User Authentication (Login & Register)
- 🤖 AI Blog Generation using Gemini API
- 📝 Generate blogs from:
  - Topic
  - Keywords
  - Tone
  - Length
- 📚 Blog History
- ✏️ Edit Generated Blogs
- 💾 Save Edited Blogs
- 📋 Copy Blog Content
- 📥 Download Blog as TXT
- 🗑️ Delete Blogs
- 🌙 Dark & Light Mode
- 📱 Responsive Design

---

## 🛠️ Technologies Used

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- JavaScript

### Backend
- PHP
- MySQL

### AI Integration
- Google Gemini API

### Database
- MySQL (phpMyAdmin)

### Server
- XAMPP (Apache + MySQL)

---

## 📂 Project Structure

```
ai-blog-generator/

│── assets/
│   ├── css/
│   ├── js/
│
│── includes/
│   ├── config.php
│   ├── db.php
│   ├── header.php
│   └── footer.php
│
│── dashboard.php
│── generate_blog.php
│── history.php
│── edit_blog.php
│── update_blog.php
│── delete_blog.php
│── login.php
│── register.php
│── logout.php
│── index.php
│── README.md
```

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/YourUsername/ai-blog-generator.git
```

### 2. Move Project

Copy the project into

```
xampp/htdocs/
```

### 3. Start XAMPP

Start

- Apache
- MySQL

### 4. Create Database

Open

```
http://localhost/phpmyadmin
```

Create a database named

```
ai_blog_generator
```

Import the provided SQL file.

### 5. Configure API Key

Create a file

```
secrets.local.php
```

Add your Gemini API Key

```php
<?php
$apiKey = "YOUR_GEMINI_API_KEY";
```

### 6. Run Project

Open

```
http://localhost/ai-blog-generator
```

---

## 📸 Screenshots

You can add screenshots here.

- Login Page
- Dashboard
- Blog Generation
- History Page
- Edit Blog

---

## 🚀 Future Improvements

- Export to PDF
- Export to DOCX
- AI Image Generation
- Multiple Languages
- Blog Templates
- SEO Score Analyzer
- Voice Input
- AI Rewrite Feature

---

## 👨‍💻 Author

**Ghanna Zubair**

BS Software Engineering

GitHub:
https://github.com/ghannazubair21-debug

LinkedIn:
https://www.linkedin.com/in/ghanna-zubair-11b1573a8/

---

## 📄 License

This project is developed for educational and portfolio purposes.
