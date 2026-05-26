=======================================================
 आयुष्यमान आरोग्य केंद्र (AAK) – Setup Guide
=======================================================

FILES IN THIS PACKAGE:
-----------------------
  citizen_registration.html  → नागरिक नोंदणी फॉर्म
  mayur.html                 → शोध + संपादन
  admin_panel.html           → Admin Dashboard
  save.php                   → Save / Update API
  get_data.php               → Fetch records API
  upload_photo.php           → Photo upload API
  config.php                 → Database config
  aak_db.sql                 → Database schema
  photos/                    → Uploaded photos folder

=======================================================
 SETUP ON XAMPP (Windows / Mac)
=======================================================

STEP 1 – Copy files
   Copy the entire "aak" folder to:
   Windows : C:\xampp\htdocs\aak\
   Mac/Linux: /Applications/XAMPP/htdocs/aak/

STEP 2 – Start XAMPP
   Open XAMPP Control Panel
   Start: Apache  ✓
   Start: MySQL   ✓

STEP 3 – Create Database
   Open browser → http://localhost/phpmyadmin
   Click "New" → create database named: aak_db
   Click on aak_db → go to "Import" tab
   Choose file: aak_db.sql → Click "Go"

STEP 4 – Edit config.php (if needed)
   Open config.php and set your MySQL credentials:
     DB_USER = 'root'       (default for XAMPP)
     DB_PASS = ''           (default for XAMPP – usually blank)
   Save the file.

STEP 5 – Open the app
   Citizen Registration : http://localhost/aak/citizen_registration.html
   Search & Edit (Mayur): http://localhost/aak/mayur.html
   Admin Dashboard       : http://localhost/aak/admin_panel.html
                           Login: admin / admin123

=======================================================
 SETUP ON LIVE SERVER (cPanel / Hosting)
=======================================================

STEP 1 – Upload files
   Via cPanel File Manager or FTP:
   Upload all files to: public_html/aak/

STEP 2 – Create MySQL Database
   cPanel → MySQL Databases
   Create database:  yourusername_aak
   Create user + assign ALL PRIVILEGES

STEP 3 – Import SQL
   cPanel → phpMyAdmin → select your database
   Import → select aak_db.sql → Go

STEP 4 – Edit config.php
   Change DB_HOST, DB_USER, DB_PASS, DB_NAME to match
   your cPanel database credentials.

STEP 5 – photos/ folder permissions
   Set photos/ folder to permission 755 or 775

STEP 6 – Open the app
   https://yourdomain.com/aak/citizen_registration.html

=======================================================
 ADMIN PANEL CREDENTIALS
=======================================================
  Username : admin
  Password : admin123
  (Change these in admin_panel.html → ADMIN_USER / ADMIN_PASS)

=======================================================
 TROUBLESHOOTING
=======================================================
 ❌ "Server connection नाही" 
    → Make sure Apache + MySQL are running in XAMPP

 ❌ DB connection failed
    → Check config.php credentials
    → Make sure aak_db database exists with tables

 ❌ Photos not uploading
    → Check photos/ folder exists and is writable
    → chmod 755 photos/  (Linux/Mac)

 ❌ M नंबर तयार होत नाही
    → Make sure m_counter table has village codes
    → Re-import aak_db.sql

=======================================================
