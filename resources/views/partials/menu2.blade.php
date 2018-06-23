<div id="myNavbar" class="collapse navbar-collapse"><!-- collapse navbar-collapse -->
			        <ul class="nav navbar-nav navbar-right">
			        	<li id="nvAccueil"><a href="{{url('/')}}" data-nav-section="home"><span>Accueil</span></a></li>
			            <li id="nvProfile"><a href="{{ url('/profile') }}" data-nav-section=""><span>Profil</span></a></li>
						<li id="nvMesRdvs"><a href="{{ url('/mesRdvs') }}" data-nav-section=""><span>Mes rendez-vous</span></a></li>
						<li id="nvCentre"><a href="{{'/SearchCenter'}}" data-nav-section="Centre"><span>Trouver un centre</span></a></li>
			            <li id="nvArticles"><a href="{{url('/Article')}}" data-nav-section="Article"><span>Articles</span></a></li>
			            <li id="nvContactUs"><a href="{{ url('/contact-us') }}" data-nav-section=""><span>Contacter-Nous</span></a></li>
			            <li><a onclick="event.preventDefault();
                         document.getElementById('logout-form').submit();" href="{{ route('logout') }}" data-nav-section=""><span>Se Déconnecter</span></a></li>
			        </ul>
	<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
		@csrf
	</form>
			    </div>



		