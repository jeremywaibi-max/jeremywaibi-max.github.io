CHURCH WEBSITE TEMPLATE — DYNAMIC ADMIN VERSION
================================================

PAGES
- index.html             Home page
- about.html             About page
- donations.html         Donations and giving information
- administration.php    Secure administrator setup, login and control panel
- daily-updates.php     Public page for published announcements, photos and videos
- subscription.html      Subscription page template
- includes.php           Shared server-side security and upload helpers
- public-updates.php     Public read-only updates feed
- styles.css / admin.css Website styling
- script.js              Navigation and front-end helpers

IMPORTANT: THIS VERSION REQUIRES PHP 8.0+ WEB HOSTING
Do not open the PHP files directly from your computer as file:// pages. Upload the
WHOLE extracted folder to a web host that supports PHP, then visit the website URL.
A local preview can be run with PHP installed by opening a terminal in this folder
and running: php -S localhost:8000
Then open http://localhost:8000/ in your browser.

FIRST-TIME ADMIN SETUP
1. Open https://your-domain/administration.php
2. Create the first administrator username and a strong password (10+ characters).
3. Sign in to the control panel.
4. Enter an update title, category and message. Select a photo or video if needed.
5. Click Publish update. It appears on daily-updates.php automatically for all visitors.
6. Use the Published updates section to remove posts and their uploaded media.

UPLOAD RULES AND SECURITY
- Accepted images: JPG, PNG, WEBP and GIF.
- Accepted videos: MP4, WEBM and MOV.
- Maximum upload size: 25 MB per file (your hosting PHP upload_max_filesize and
  post_max_size settings must also allow at least 25 MB).
- Administrator passwords are stored as password hashes. Forms use session-based
  CSRF tokens; uploads are MIME-checked and stored with randomized filenames.
- Keep the data/ folder protected from public access. The included .htaccess does
  this on Apache. On other servers, configure equivalent access restrictions.
- Ensure data/ and uploads/ are writable by PHP. Use HTTPS on the live website.
- Make regular backups of data/ and uploads/.

CUSTOMIZATION
Replace OUR CHURCH, sample text, church photos, address, phone and email with the
correct church information before publishing. The subscription page remains a
front-end template; connect it to a mail/database service before collecting signups.
Donations page is informational and does not process payments.
