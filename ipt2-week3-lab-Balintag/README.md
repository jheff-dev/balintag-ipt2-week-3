# IPT 2 Week 3 Lab: Mini User Directory from a Public API

**Name:** Acquioben  
**Section:** [Your Section]  
**Course:** Integrative Programming and Technologies 2  
**School:** St. Louis College of Bulanao

## Overview
A small user directory that fetches data from the public JSONPlaceholder REST API using PHP cURL. Implements HTTP GET/POST, status code handling, nested JSON, and friendly error messages.

## Files
- `users.php` – Lists all users in a table with Name (linked), Email, City, and Company. Shows user count and link to create a new post.
- `posts.php` – Shows posts for a given `userId`. Includes bonus user name display.
- `newpost.php` – Form to create a new post via JSON POST. Displays 201 response.

## How to Run
1. Place the folder inside `C:\xampp\htdocs\` (or your web root).
2. Start Apache in XAMPP.
3. Open `http://localhost/ipt2-week3-lab-Acquioben/users.php` in your browser.
4. Internet connection is required.

## Part 3 – Friendly Error Messages (Test Results)

| Test                  | How to do it                                      | Result                                      |
|-----------------------|---------------------------------------------------|---------------------------------------------|
| Wrong URL             | Temporarily change `/users` to `/userz` in users.php | Shows message with status 404              |
| No internet           | Turn off Wi-Fi and reload users.php               | Shows message with status 0                |
| User with no posts    | Open `posts.php?userId=999`                       | Shows “This user has no posts.”            |
| No userId             | Open `posts.php`                                  | Shows “No user selected” with link back    |

(Remember to change the URL back after the wrong-URL test.)

## Screenshots (to be added)
- users.php with Company column and links
- posts.php?userId=1 and posts.php?userId=999
- newpost.php after a successful POST (showing 201)
- At least one friendly error message

## Notes
- All output from the API is passed through `htmlspecialchars()`.
- Status is always checked before using `json_decode`.
- POST requests to JSONPlaceholder are simulated (the new post is not permanently saved).
- Bonus: User name is displayed on the posts page via a second API request.
