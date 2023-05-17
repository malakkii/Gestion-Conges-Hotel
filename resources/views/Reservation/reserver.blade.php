<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>Responsive Registration Form</title>
    <meta name="viewport" content="width=device-width,
      initial-scale=1.0"/>
    <style>
 *{
    padding: 0;
    margin: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

body{
    display: flex;
    height: 100vh;
    justify-content: center;
    align-items: center;
    background-image: url(../pics/registrer.jpg);
    background-size: cover;

}

.container{
    width: 100%;
    max-width: 650px;
    background:whitesmoke;
    padding: 28px;
    margin: 0 28px;
    border-radius: 10px;
    box-shadow: inset -2px 2px 2px green;
}

.form-title{
    font-size: 26px;
    font-weight: 600;
    text-align: center;
    padding-bottom: 6px;
    color: green;
    text-shadow: 2px 2px 2px black;
    border-bottom: solid 1px green;
    font-family:Brush Script MT, Brush Script Std, cursive ;
}

.main-user-info{
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    padding: 20px 0;
    
}

.user-input-box:nth-child(2n){
    justify-content: end;
}

.user-input-box{
    display: flex;
    flex-wrap: wrap;
    width: 50%;
    padding-bottom: 15px;
}

.user-input-box label{
    width: 95%;
    color: green;
    font-size: 20px;
    font-weight: 400;
    margin: 5px 0;
}

.user-input-box input{
    height: 40px;
    width: 95%;
    border-radius: 7px;
    outline: none;
    border: 1px solid green;
    padding: 0 10px;
}


.form-submit-btn{
    margin-top: 40px;
}

.form-submit-btn input{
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
.form-submit-btn input:hover{
    background: green;
    color: rgb(255, 255, 255);
}

@media(max-width: 600px){
    .container{
        min-width: 280px;
    }

    .user-input-box{
        margin-bottom: 12px;
        width: 100%;
    }

    .user-input-box:nth-child(2n){
        justify-content: space-between;
    }

    .gender-category{
        display: flex;
        justify-content: space-between;
        width: 100%;
    }

    .main-user-info{
        max-height: 380px;
        overflow: auto;
    }

    .main-user-info::-webkit-scrollbar{
        width: 0;
    }
}
    </style>
  </head>
  <body>
    <div class="container">
      <h1 class="form-title">Réservez maintenent !</h1>
      <form action="{{route('Reservation.store') }}"method="GET" id="register_form">
      @csrf
      <div class="main-user-info">
          <div class="user-input-box">
            <label for="name">Nom complet</label>
            <input type="text" id="name"name="name" placeholder="Entrez votre nom"/>
</div>
          <div class="user-input-box">
            <label for="phone">Numéro de téléphone  </label>
            <input type="number"  id="phone"name="phone"placeholder="Entrez votre numéro de téléphone "/>
          </div>
          <div class="user-input-box">
            <label for="numagent">Votre numéro de travail </label>
            <input type="number"  id="numagent"name="numagent"placeholder="Entrez votre numéro de travail "/>
          </div>
          <div class="user-input-box">
            <label for="address">Votre adresse</label>
            <input type="text"  id="address"name="address"placeholder="Entrez votre adresse "/>
          </div>
          <div class="user-input-box">
            <label for="email">Votre adresse Email</label>
            <input type="email"  id="email"name="email"placeholder="Entrez votre adresse Email "/>
          </div>
          <div class="user-input-box">
            <label for="hotel">hôtel choisi</label>
            <input type="text"  id="hotel"name="hotel"placeholder="Entrez l'hôtel que vous avez choisi "/>
          </div>
          <div class="user-input-box">
            <label for="villeH">Ville</label>
            <input type="text"  id="villeH"name="villeH"placeholder="Entrez la ville"/>
          </div>
          <div class="user-input-box">
            <label for="date1">Date de début du séjour</label>
            <input type="date"  id="date1"name="date1"placeholder="Entrez la date de début du séjour "/>
          </div>
          <div class="user-input-box">
            <label for="date2">Date de fin du séjour </label>
            <input type="date"  id="date2"name="date2"placeholder="Entrez la date de fin du séjour"/>
          </div>
          <div class="user-input-box">
            <label for="nbrperso">Nombre de personnes  </label>
            <input type="number"  id="nbrperso"name="nbrperso"placeholder="Entrez le nombre de personnes concernés"/>
          </div>
        </div>
        
        <div class="form-submit-btn">
  
  <input type="submit" value="Envoyer">
</div>
      </form>
    </div>
  </body>
</html>

