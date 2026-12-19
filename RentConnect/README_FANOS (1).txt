FANOS ALEMU — DATABASE AND RENTAL REQUEST PART
Student ID: RU0788/17
Project: RentConnect

FILES
- RentConnect/database.sql: MySQL schema for users, properties and rental_requests
- RentConnect/add-property.php: landlord property creation with validation and image upload
- RentConnect/request-status.php: landlord accepts/rejects a request using POST
- RentConnect/uploads/.gitkeep: keeps the uploads directory in Git
- RentConnect/assets/css/fanos.css: optional form notices and form styling

IMPORTANT INTEGRATION
1. Copy these files/folders into the main RentConnect project.
2. These PHP pages expect shared includes/db.php ($pdo PDO connection),
   includes/functions.php (logged_in(), current_user(), e()), and shared header/footer.
3. Add a link to add-property.php in the landlord dashboard/navigation.
4. IMPORTANT: request-status.php intentionally accepts POST only and checks that the
   signed-in landlord owns the property. The existing starter dashboard may currently
   use GET links for accept/reject. Replace those links with POST forms and include
   the session CSRF token, for example:
     <form method="post" action="request-status.php">
       <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
       <input type="hidden" name="request_id" value="<?= (int)$request['id'] ?>">
       <button name="status" value="accepted">Accept</button>
       <button name="status" value="rejected">Reject</button>
     </form>
   Ensure the dashboard starts the session and creates $_SESSION['csrf_token'] with
   bin2hex(random_bytes(32)) if it does not exist.
5. Import database.sql only for a new/empty project database. It uses CREATE TABLE IF
   NOT EXISTS, but it does not migrate an existing table that has different columns.
   Back up existing data first. The starter project already has a compatible schema.
6. Make sure RentConnect/uploads/ is writable by the PHP process. The upload handler
   checks MIME type and limits images to 3 MB. For a public deployment, add stricter
   image processing and server-side upload isolation.
7. Optional: load assets/css/fanos.css from the shared header.

TEST CHECKLIST
- Register/login as a landlord and confirm tenant accounts cannot add listings.
- Add a property with valid details and an image.
- Try invalid price, invalid type, oversized image and unsupported image format.
- Confirm the new property appears in properties.php.
- Create a tenant rental request through the integrated request workflow.
- Accept/reject only a request belonging to the logged-in landlord.
- Confirm GET requests to request-status.php are rejected.

GIT
git checkout -b fanos-database
git add database.sql add-property.php request-status.php uploads assets/css/fanos.css
git commit -m "Add database and rental request management"
git push -u origin fanos-database

SECURITY NOTE
This is a coursework starter, not a production-ready rental platform. Review CSRF
protection across every state-changing form, upload security, access control, privacy,
and deployment configuration before public use.
