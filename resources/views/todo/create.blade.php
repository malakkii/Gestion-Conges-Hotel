<!DOCTYPE html>
<html>
<head>
	<title>Ajouter une tâche</title>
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
/*.contact-box{
	max-width: 850px;
	display: grid;
	grid-template-columns: repeat(2, 1fr);
	justify-content: center;
	align-items: center;
	text-align: center;
	background-color: #fff;
	box-shadow: 0px 0px 19px 5px rgba(0,0,0,0.19);
}

*/

.right{
	padding: 25px 40px;
}

h2{
	position: relative;
	padding: 0 0 10px;
	text-align: center;
	margin-bottom: 10px;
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
    background-color: green;
}

.field{
	width: 100%;
	border: 2px solid rgba(0, 0, 0, 0);
	outline: none;
	background-color: rgba(230, 230, 230, 0.6);
	padding: 0.5rem 1rem;
	font-size: 1.1rem;
	margin-bottom: 22px;
	transition: .3s;
}

.field:hover{
	background-color: rgba(0, 0, 0, 0.1);
}

textarea{
	min-height: 150px;
}

.btn{
	display: block;
    width: 100%;
    margin-top: 10px;
    font-size: 20px;
    padding: 12px;
    border:none;
    border-radius: 3px;
    color:wheat;
    background: green;
}

.btn:hover{
    background-color: #27ae60;
}

.field:focus{
    border: 2px solid rgba(30,85,250,0.47);
    background-color: #fff;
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
<form action="{{route('todo.store')}}"method="post" id="register_form">
	<div class="container">
		<div class="contact-box">
        <div class="right">
				<h2>Ajouter un tâche !</h2>
				<input type="text" class="field" id="contenu"name="contenu"placeholder="Entrez la tâche à faire !">
				<input type="text" class="field"id=" time"name=" time"placeholder="Entrez le temps nécessaire ">
				<div class="form-submit-btn">
				<center>
                <button type ="submit" class="btn btn-primary">
                    Ajouter
                </button>
</center>
        </div>
			</div>
		</div>
	</div>
</form>
</body>
</html>