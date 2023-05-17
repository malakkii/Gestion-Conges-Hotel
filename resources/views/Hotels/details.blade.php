
<!DOCTYPE html>
<html>
<head>
	<title>Contact us</title>
	<link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap" rel="stylesheet">
	<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0">
<style>
    *{
	padding: 0;
	margin: 0;
	box-sizing: border-box;
	font-family: 'Quicksand', sans-serif;
}

body{
	height: 100vh;
	width: 100%;
}

.container{
	position: relative;
	width: 100%;
	height: 100%;
	display: flex;
	justify-content: center;
	align-items: center;
	padding: 20px 100px;
}

.container:after{
	content: '';
	position: absolute;
	width: 100%;
	height: 100%;
	left: 0;
	top: 0;
	background: url("pics/lasultana.jpg") no-repeat center;
	background-size: cover;
	filter: blur(50px);
	z-index: -1;
}
.contact-box{
	max-width: 850px;
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	justify-content: center;
	align-items: center;
	text-align: center;
	background-color: black;
	box-shadow:goldenrod;
}

.left{
	background: url("pics/meal1.jpg") no-repeat center;
	background-size: cover;
	height: 100%;
}

.right{
	padding: 25px 40px;
}

h2{
	position: relative;
	padding: 0 0 10px;
	margin-bottom: 10px;
    color: goldenrod;
}
h4{
	position: relative;
	padding: 0 0 10px;
	margin-bottom: 10px;
    color: goldenrod;
}
p{
    color: white;

}

h2:after{
	content: '';
    position: absolute;
    left: 50%;
    bottom: 0;
    transform: translateX(-50%);
    height: 4px;
    width: 50px;
    border-radius: 2px;
    background-color: goldenrod;
}




@media screen and (max-width: 880px){
	.contact-box{
		grid-template-columns: 1fr;
	}
	.left{
		height: 200px;
	}
}
 </style>

</head>
<body>
    	<div class="container">
		<div class="contact-box">
			<div class="left"></div>
			@foreach ($Hotels as $key => $Hotel)
			<div class="right">
				<h2>{{$Hotel->name}}</h2>
                <h4>step 1</h4>
                <p>In a small bowl, combine avocado, lemon juice, salt, and pepper. Gently mash with the back of a fork.</p>
				<h4>step 2</h4>
<p>Top toasted bread with mashed avocado mixture. Drizzle with olive oil and sprinkle over desired toppings.</p>

			</div>
			<a href="makla.php" class="btn"> <- Back</a>
			@endforeach
		</div>
	</div>
</body>
</html>