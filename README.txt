ASSIGNMENT 2 - ONLINE STUDENT APPLICATION / REGISTRATION FORM
=============================================================

TECHNOLOGIES USED
-----------------
HTML       - Creates the form and page structure.
CSS        - Styles the form and application summary.
JavaScript - Adds simple browser-side interaction.
jQuery     - Checks the phone number and asks for confirmation.
PHP        - Receives the form using POST, validates the data and displays
             the submitted application summary.

PROJECT FILES
-------------
index.php  - Main registration form, PHP processing and success summary.
style.css  - Page design, form styling, responsive layout and print styling.
script.js  - jQuery validation and submit confirmation.

RUN ON YOUR COMPUTER
--------------------
IMPORTANT: PHP files cannot be run by double-clicking them or using the
VS Code Live Server extension. You need a PHP server.

Option 1: PHP built-in server
1. Install PHP on your computer.
2. Open this project folder in VS Code.
3. Open Terminal > New Terminal.
4. Run:
      php -S localhost:8000
5. Open this address in your browser:
      http://localhost:8000

Option 2: XAMPP
1. Install XAMPP.
2. Copy this project folder into:
      C:\xampp\htdocs\
3. Start Apache from the XAMPP Control Panel.
4. Open:
      http://localhost/Assignment-2-Registration-Portal/

HOW TO TEST
-----------
1. Fill in all required fields.
2. Enter a valid email and a 10-digit phone number.
3. Click Submit Application.
4. Confirm the submission.
5. PHP validates the form and displays the submitted information.
6. Click Print Application to print or save the summary as PDF.
7. Try submitting incomplete or invalid information to see validation.

DEPLOYMENT USING INFINITYFREE
-----------------------------
PHP needs a hosting platform that supports PHP. GitHub Pages does not
execute PHP files.

1. Create an account at https://www.infinityfree.com/
2. Create a free hosting account and choose a free subdomain.
3. Open the hosting Control Panel and launch File Manager.
4. Open the website's htdocs folder.
5. Upload these three files directly into htdocs:
      index.php
      style.css
      script.js
6. Open your assigned website URL in a browser and test the form.

InfinityFree advertises PHP hosting and free subdomains. Its website files
must be placed in the correct htdocs directory.

IMPORTANT PROJECT NOTES
-----------------------
- This assignment demonstrates receiving and displaying form data.
- No database is used because the question only asks to display the
  submitted information in the browser after successful submission.
- The form uses POST so the submitted details are not placed in the URL.
- PHP performs server-side validation even if browser-side validation
  is bypassed.
- Output is escaped before being displayed to help prevent HTML injection.
- jQuery is loaded from its official CDN, so internet access is needed
  for the jQuery validation script.
- This is a student demonstration project. Do not enter real sensitive
  personal information on a public demo website.
