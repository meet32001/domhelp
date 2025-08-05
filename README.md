# DOMHELP 🧹🏠

A web-based domestic help service platform that connects users with trained workers like maids, cooks, and elder caregivers. Built as a full-stack PHP-MySQL application with user authentication, admin dashboard, and real-time booking features.

## 🌟 Features

- 🔐 User and Admin Login with Session Handling
- 📦 Service Booking (Date & Time Selection)
- 👤 User Profile Management & Booking History
- 🧾 OTP-based Email Verification using PHPMailer
- 🛠 Admin Panel to Manage:
  - Workers
  - Users
  - Services
  - Cities
  - Orders & Cancellations
- 📸 Worker Image Upload & Management
- 📊 Dashboard with Real-time Summary Cards
- 📱 Fully Responsive UI using HTML5, CSS3, Bootstrap

## 🗂️ Folder Structure

domhelp/
│
├── app/
│   ├── auth/            # Login, Register, OTP, Password Reset
│   ├── admin/           # Admin dashboard + management pages
│   ├── user/            # Customer-side booking and profile pages
│   ├── components/      # Navbar and Footer includes
│   └── utils/           # Connection and PHPMailer setup
│
├── public/
│   ├── css/             # All styling files
│   ├── images/          # Assets and image uploads
│   └── index.html       # Landing Page (fallback)
│
├── index.php            # Main entry point
└── README.md

## 🧑‍💻 Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap
- **Backend:** PHP (Vanilla)
- **Database:** MySQL
- **Mailer:** PHPMailer (SMTP via Gmail)
- **Server:** XAMPP (Localhost)

## 📸 Preview

![Screenshot](public/images/worker__1_-removebg-preview.png)

## 🚀 How to Run Locally

1. Clone the repo  
   ```bash
   git clone https://github.com/meet32001/domhelp.git

2.	Move it to your XAMPP htdocs folder
    mv domhelp /Applications/XAMPP/xamppfiles/htdocs/

3.	Import the database (from domhelp.sql if available)
4.	Start Apache & MySQL via XAMPP
5.	Visit
    http://localhost:8080/domhelp/

🙋‍♂️ Author

Meet Patel
📫 meet32001@gmail.com
🌐 [Portfolio Coming Soon]

📄 License

This project is for academic/demo purposes. Not intended for production use without security enhancements.

---

Let me know if you'd like me to include:

- Database import instructions
- Live preview badge (if hosted)
- Screenshots for login, admin panel, etc.