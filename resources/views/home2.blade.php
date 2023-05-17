@extends('layouts.app')
@section('title')
    Home | industry Management System
@endsection

@section('content')

<section id="container">
        <header>
          <div class="logo">
              <p>RH Service</p>
          </div>
  
          <!-- menu -->
          <div class="menu-toggle"></div>
  
          <ul class="menu">
              <li><a href="{{url('/Reservation/reserver')}}">Réservation</a></li>
              <li><a href="{{url('/hoteel')}}">Hotels disponibles</a></li>
              <li><a href="{{url('/contact/contacter')}}">Contactez nous</a></li>
              <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
</ul>
        </header>
        <!-- home -->
        <div class="container-text">
        <h1>Réservez pour vos vacances </h1>
            <p>Choisissez l'un des hotels disponibles et amusez vous !</p>
            <a href="{{url('/Reservation/reserver')}}">Réservez maintenant</a>
        </div>
</section>
<!-- gallerie -->
<section id="gallerie">
<h1 class="tittle-section">Amusez vous</h1>
<span></span>
<div class="liste-photos">
<div class="gallerie-img">
<img src="/pics/lasultana.png" alt="">

</div>
<div class="gallerie-img">
<img src="/pics/sofirabat.jpg" alt="">

</div>
<div class="gallerie-img">
<img src="/pics/agadir.jpg" alt="">

</div>
<div class="gallerie-img">
<img src="/pics/sofitel.jpg" alt="">

</div>

</div>
</section>

@endsection
