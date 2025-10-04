<html>
	<body>
	<form method="post">
	Enter First number<input type="text" name="t1"><br>
	Enter Second number<input type="text" name="t2"><br>
	<input type="submit" name="b1" value="Enter">
	</form>
	<?php
	if(isset($_POST['b1']))
	{
		$a=$_POST['t1'];
		$b=$_POST['t2'];
		echo $a+$b;
	}
	?>
	</body>
</html>