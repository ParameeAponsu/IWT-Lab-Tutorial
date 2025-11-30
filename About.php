<!DOCTYPE html>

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
            <?php 
            define("companyName","About shopping cart");
            echo "<h2>".companyName."</h2><br>" ;

            echo "<h4>This page is mainly".companyName."page</h4><br>";

            $sold = 75;
            $total = 100;

            echo "The Shopping Cart <br>";
            echo "Number of Sold items :".$sold."<br>";
            echo "Number of Total Items :".$total."<br>";

            function findPercentage()
            {
                $GLOBALS['percentage'] = ($GLOBALS['sold']/$GLOBALS['total'])*100;

            }

            findPercentage(); //calling funtion

            echo "<h3>Percentage of sold items :".$percentage."%</h3><br>";

            $today = "Today is".date("l");
			echo "<h2>".$today."</h2><br>";
				
				//getting the date format
				$c = date("y-m-d");
				
				//assign the current date
				$currentDay = date_create($c);
				
				//assign the ship date
				$shipDay = date_create("2019-09-21");
				
				//get the difference between 2 days
				$diff = date_diff($currentDay, $shipDay);
				
				//printing the output
				echo "<h4>Number of days remaining for shipping - ".$diff->format("%R%a days")."</h4>";
				
				//checking the status
				if($diff->format ("%R%a") > 0)
				{
					$status = "To be shipped";
				}
				
				else
				{
					$status = "Shipped";
				}
				
				//print the output
				echo "<h4><br>For ".$c." 24 items has ".$status. "</h4>";
				
			function loopUsingFor() 
				{
					$items = array ("Iphone Xs"=>"27", "Iphone X"=>"30", "Iphone XS Max"=>"12", "Iphone XR"=>"29");
					
					$keys = array_keys($items);
					
					echo "<h2>Output Using For Loop</br></h2>";
					
					echo "<h2>
					<table border = '2' width = '75%'>
					<tr>
						<th><center>Item Name</center></th>
						<th><center>Number of Items</center></th>
					</tr>";
					
						for($x = 0; $x <count($keys);$x++)
						{
							echo "<tr>
								<td><center>".$keys[$x]."</center></td>
								<td><center>".$items[$keys[$x]]."</center></td>
								</tr>";
						}
					echo "</table> </h2>";
				}
			loopUsingFor();


            ?>

        </center>
		

        



		<hr>
		<p class="footer">Created by: Aponsu P.S <br>
				<a href="#">Visit Our Course</a>
			
		</p>
	</body>
</html>