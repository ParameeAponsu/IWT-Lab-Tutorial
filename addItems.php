!DOCTYPE html>

<html>
	<head>
		<title>My shopping cart</title>
		<link rel="stylesheet" href="styles/styles.css"/>
	</head>
	
	<body>
		<img class="logo" src = "images/logo.png" alt="icon" height="150px" width="150px">
		
		<div class="header">
		<h2>Shopping Cart</h2>
		<h3>The online shopping store</h3>
		</div>
		<hr>
		<ul class="nav-bar">
			<li class="li-1"><a class="a-1" href="index.html">Home</a></li>
			<li class="li-1"><a class="a-1" href="news.html">News</a></li>
			<li class="li-1"><a class="a-1" href="Register.html">Contact</a></li>
			<li class="li-1"><a class="a-1" href="About.php">About</a></li>
		</ul>
		
		<center>
			<h2>Add New Item</h2>
			<form action = '#' method = "POST">
				Item Name:
				<input type = "text" name = "field1"><br/><br/>
				
				Item Code:
				<input type = "text" name = "field2"><br/><br/>
				
				Price:
				<input type = "text" name = "field3"><br/><br/>
				
				Quantity:
				<input type = "text" name = "field4"><br/><br/>
				
				Description:<br/>
				<textarea name = "field5" rows = "8" cols = "50"></textarea><br/>
				
				<input type = "submit" id = "submitBtn" value = "submit">
				
			</form>
				
		<hr>
		<p class="footer">Created by: Chaw <br>
				<a href="#">Visit Our Course</a>
			
		</p>
	</body>
</html>