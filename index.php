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
		
		<br>
		<button> <a href = "addItems.html">Add New Item</a> </button>
		<br>
		<center>
		
		<hr>
		<p class="footer">Created by: Aponsu P.S <br>
				<a href="#">Visit Our Course</a>
			
		</p>
	</body>
</html>

	<tr>
		<th class = "col1">Item ID</th>
		<th class = "col1">Item Name</th>
		<th class = "col1">Description</th>
		<th class = "col1">Price</th>
		<th class = "col1">Quantity</th>
		<th class = "col1">Item Code</th>
	</tr>
	
	<?php	
		$sql = "select * from item";
		$result = $conn->query($sql);
		
		if($result->num_rows>0)
		{
			while($row = $result->fetch_assoc())
			{
				echo"<tr><td>".$row["Item_id"]."</td>
				<td>".$row["Item_name"]."</td>
				<td>".$row["Item_description"]."</td>
				<td>".$row["price"]."</td>
				<td>".$row["Quantity"]."</td>
				<td>".$row["Item_code"]."</td></tr>";
			}
			
		}	
		else
			{
				echo "Empty Rows";
			}
		echo"</table>";
		mysqli_close($conn);
	?>