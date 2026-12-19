ADISU SHENGA — FRONTEND PART
Student ID: RU0153/17
Project: RentConnect

FILES
- index.php: homepage and featured available listings
- properties.php: searchable/filterable property listing page
- property.php: single property details page
- assets/css/style.css: responsive site styling
- assets/js/app.js: small form-submit enhancement

INSTALLATION / INTEGRATION
1. Copy the contents of the RentConnect folder into the main project folder.
2. These pages expect the shared files:
   includes/db.php, includes/functions.php, includes/header.php, includes/footer.php
3. The shared db.php should create a PDO connection named $pdo.
4. functions.php should provide e() for HTML escaping and logged_in() for session state.
5. Header should load assets/css/style.css and assets/js/app.js. If it does not, add:
   <link rel="stylesheet" href="assets/css/style.css">
   before </head>, and:
   <script src="assets/js/app.js" defer></script>
   before </body>.
6. The pages use the existing starter database fields: properties.title, description,
   location, monthly_price, property_type, bedrooms, image_path, status, landlord_id;
   users.full_name and users.id.
7. Run through XAMPP at http://localhost/RentConnect/.

GIT
git checkout -b adisu-frontend
git add index.php properties.php property.php assets/css/style.css assets/js/app.js
git commit -m "Build RentConnect homepage and property interface"
git push -u origin adisu-frontend

NOTES
- Rental-request submission is handled by the backend/database part, not this frontend.
- property.php directs signed-in users to dashboard.php for the request workflow.
- This is a coursework starter. Review security, accessibility and integration before public deployment.
