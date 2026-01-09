<?php
session_start();

// Set test session
$_SESSION['test'] = 'Session is working!';

echo "Session ID: " . session_id() . "<br>";
echo "Session Test: " . $_SESSION['test'] . "<br>";
echo "Session Save Path: " . session_save_path() . "<br>";

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    echo "<br>User ID: " . $_SESSION['user_id'] . "<br>";
    echo "User Name: " . $_SESSION['user_name'] . "<br>";
    echo "<br><b>You are LOGGED IN!</b>";
} else {
    echo "<br><b>You are NOT logged in!</b>";
}
?>
```

তারপর browser এ open করুন:
```
http://localhost/gadgetic/test_session.php
```

**কি দেখাচ্ছে সেটা বলুন!**

### **Step 5: Login আবার করুন**

1. `http://localhost/gadgetic/login.php` এ যান
2. Email: `test@example.com`
3. Password: `123456`
4. Login button click করুন

Login করার পর আবার test file check করুন:
```
http://localhost/gadgetic/test_session.php