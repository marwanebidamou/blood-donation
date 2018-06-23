<div id="myNavbar" class="navbar-collapse collapse">
	<ul class="nav navbar-nav navbar-right">
		<li id="nvAccueil"><a href="{{url('/')}}"  data-nav-section="home"><span>Accueil</span></a></li>
        <li id="nvCentre"><a href="{{'/SearchCenter'}}" data-nav-section="Centre"><span>Trouver un centre</span></a></li>
		<li id="nvArticles"><a href="{{ url('/Article') }}" data-nav-section="Article"><span>Articles</span></a></li>
        <li id="nvContactUs"><a href="{{ url('/contact-us') }}" data-nav-section=""><span>Contacter-Nous</span></a></li>
        <li><a class="main-nav" id="loginbtn" ><span class="signin"  onclick="myFunction()">Se connecter </span></a></li>
    </ul>
</div>