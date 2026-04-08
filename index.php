<?php
$message_sent = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$message_sent = true;
}
?>

<!DOCTYPE html>
<html lang="ka">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-container">
<div class="top-text">
<h1>Contact Us</h1>
<p>Any question or remarks? Just write us a message!</p>
</div>

<?php if ($message_sent): ?>
<div class="thanks-box">მადლობა</div>
<?php endif; ?>

<div class="card">
<div class="left-side">
<div>
<h2>Contact Information</h2>
<p class="small-text">Say something to start a live chat!</p>

<ul class="info-list">
<li><i class="fa-solid fa-phone-volume"></i> +1012 3456 789</li>
<li><i class="fa-solid fa-envelope"></i> demo@gmail.com</li>
<li><i class="fa-solid fa-location-dot"></i> Varketili sukhishvili street 314</li>
</ul>
</div>

<div class="social-icons">
<a href="#"><i class="fa-brands fa-twitter"></i></a>
<a href="#"><i class="fa-brands fa-instagram"></i></a>
<a href="#"><i class="fa-brands fa-discord"></i></a>
</div>
</div>

<div class="right-side">
<form action="" method="POST">
<div class="form-row">
<div class="input-box">
<label>First Name</label>
<input type="text" name="fname" placeholder="John" required>
</div>
<div class="input-box">
<label>Last Name</label>
<input type="text" name="lname" placeholder="Doe">
</div>
</div>

<div class="form-row">
<div class="input-box">
<label>Email</label>
<input type="email" name="email" placeholder="demo@gmail.com" required>
</div>
<div class="input-box">
<label>Phone Number</label>
<input type="text" name="phone" placeholder="+1 012 3456 789">
</div>
</div>

<div class="subject-section">
<p>Select Subject?</p>
<div class="radios">
<label><input type="radio" name="s" value="1" checked> General Inquiry</label>
<label><input type="radio" name="s" value="2"> General Inquiry</label>
<label><input type="radio" name="s" value="3"> General Inquiry</label>
<label><input type="radio" name="s" value="4"> General Inquiry</label>
</div>
</div>

<div class="input-box full-width">
<label>Message</label>
<textarea name="msg" placeholder="Write your message.." rows="1"></textarea>
</div>

<div class="button-area">
<button type="submit" class="send-btn">Send Message</button>
</div>
</form>

<svg class="plane-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5">
<path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
</svg>
</div>
</div>
</div>

</body>
</html>