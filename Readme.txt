Jonathan Martinez
db.php → database connection 
index.php → home page with navigation
add.php → form + insert logic
view.php → show all anime
random.php → random generator

for add.php to check to make sure all fields are filled and theres no duplicates. the psudo code is this:
prepare select statement
bind title
execute
store result
if rows > 0
    echo duplicate message
else
    proceed to insert
prepare insert statement
bind parameters
execute
success message

phase 2 new files:
register.php → form for new users, checks fields are filled, email is valid, no duplicates, hashes password with password_hash() before storing
login.php → form for logging in, uses password_verify() to check password, stores userID and username in $_SESSION on success
logout.php → destroys session and redirects to login
view_ideas.php → shows all anime with delete buttons, redirects to login if not logged in

for the database i added a users table with userID, username, email, password, created_at
and added a userID column to the anime table so ideas can be linked to a user (nullable so old ones still work)

for access control:
view_ideas.php checks $_SESSION at the top, if not logged in it redirects to login
delete also checks session server side so you cant just send a post request without being logged in
add.php works for everyone but saves userID if logged in or null if not

passwords are hashed so they are never stored as plaintext