# IPT 2 Week 3 Lab: Mini User Directory

**Name:** Jeffrey Alicog Balintag

**Section:** BSIT 3A

## Files
- `users.php` shows all users in a table
- `posts.php` shows the posts of one user
- `newpost.php` sends a new post with POST
- `helper.php` has the shared cURL function

## Part 3 Test Results

| Test | What I did | Result |
|------|-----------|--------|
| Wrong URL | Changed /users to /userz | Page showed: Could not load users (status 404) |
| No internet | Turned off Wi-Fi | Page showed: Could not load users (status 0) |
| User with no posts | posts.php?userId=999 | Page showed: This user has no posts. |
| No userId | posts.php | Page showed: No user selected, with a link back |

## Screenshots

### users.php with Company column and links
![users](screenshots/users.png)

### posts.php?userId=1
![posts 1](screenshots/posts1.png)

### posts.php?userId=999
![posts 999](screenshots/posts999.png)

### newpost.php after successful POST (201)
![newpost](screenshots/newpost.png)

### Friendly error message
![error](screenshots/error.png)