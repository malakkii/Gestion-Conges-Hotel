<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>hotels</title>
  </head>
  <body>
   <style>
* {
  margin: 0;
  padding: 0;
   
}

html {
  box-sizing: border-box;
  font-size: 62.5%;
}


body {
    background-image: url(../pics/back.jpg);
    background-size: cover;
  font-family: "Poppins", sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
html::-webkit-scrollbar{
    width: 1rem;
}
html::-webkit-scrollbar-track{
    background:white;
}
html::-webkit-scrollbar-thumb{
    background: var(--main-color);
    border-radius: 5rem;
}
section{
    padding: 2rem 9%;
}
.boutton{
    margin-top: 1rem;
    display: inline-block;
    padding: .8rem 3rem;
    background: #fff;
    font-weight: 900;
    cursor: pointer;
    color: var(--main-color);
    font-size: 1.7rem;
}
.boutton:hover{
    background: var(--main-color);
    color: #fff;
    letter-spacing:.1rem;
}
.grid {
  display: grid;
  width: 114em;
  grid-gap: 6rem;
  grid-template-columns: repeat(auto-fit, minmax(30rem, 1fr));
  align-items: start;
}

.grid-item {
  border-radius: 0.4rem;
  overflow: hidden;
  box-shadow: 0 3rem 6rem rgba(0, 0, 0, 0.1);
  cursor: pointer;
  transition: 0.2s;
  background-color: white;
}

.grid-item:hover {
  transform: translateY(-0.5%);
  box-shadow: 0 4rem 8rem rgba(0, 0, 0, 0.5);
}

.card-img {
  display: block;
  width: 100%;
  height: 20rem;
  object-fit: cover;
}

.card-content {
  padding: 3rem;
}

.card-header {
  font-size: 3rem;
  font-weight: 500;
  color: #0d0d0d;
  margin-bottom: 1.5rem;
}

.card-text {
  font-size: 1.6rem;
  letter-spacing: 0.1rem;
  line-height: 1.7;
  color: #3d3d3d;
  margin-bottom: 2.5rem;
}

.btn{
  background: white;
  color:var(--main-color);
  margin-right: .2rem;
  color: goldenrod;


}
.btn:hover{
 
  background: var(--main-color);
 color: black;
}

.btn span {
  margin-left: 1rem;
  transition: 0.2s;
}

.btn:hover,
.btn:active {
  background-color: #c2cffc;
}

.btn:hover span,
.btn:active span {
  margin-left: 1.5rem;
}

@media only screen and (max-width: 60em) {
  body {
    padding: 3rem;
  }

  .grid {
    grid-gap: 3rem;
  }
}
    </style>
  </head>

  <body>
<section> 
<div class="grid">
@foreach ($hoteel as $key => $hoteel) 
      <div class="grid-item">
        <div class="card">
          <img class="card-img" src="../pics/{{$hoteel->img}}" alt="IMG" />
          <div class="card-content">
            <h1 class="card-header">{{$hoteel->name}}</h1>
            <ul>
            <li><p class="card-text">
            {{$hoteel->ville}}
            </p></li>
            <li><p class="card-text">
            {{$hoteel->nbretoile}}
            </p></li>
            <li><p class="card-text">
            {{$hoteel->address}}
            </p></li>
            <a href="{{url('/Reservation/reserver')}}" class="btn"> réserver maintenant !</a>
            <div class="card-footer">
<div class="text-right">
<a href="#" class="btn btn-sm bg-teal">
<i class="fas fa-comments"></i>
</a>
</div>
</div>
          </div>
        </div>
      </div>
   @endforeach
      </div>

</section>
</body>
</html>