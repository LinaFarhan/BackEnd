<?php 
declare(strict_types=1); 
  
?> 
<!DOCTYPE html> 
<html> 
<head> 
<meta charset="UTF-8"> 
<title> User_INFO</title> 
</head> 
<body> 
<h1>Welcome to user Info Portal</h1> 
<form method="POST" action="process.php"> 
<label>Your Name:</label> 
<input type="text" name="user_name" placeholder="Enter your name" 
required><br><br> 
<label>The favorite color is: </label> 
<input type="text" name="color" placeholder="red, green, 
blue"><br><br> 
<button type="submit">Submit</button> 
</form> 
<p>Tip: After submitting, try adding <code>?json=1</code> to the URL in 
the results page to see JSON output.</p> 
</body> 
</html>
