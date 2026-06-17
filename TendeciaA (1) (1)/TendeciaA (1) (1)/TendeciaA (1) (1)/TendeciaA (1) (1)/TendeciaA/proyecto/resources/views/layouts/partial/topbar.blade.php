<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="{{ asset('uploads/users/foto-jose.jpg') }}" 
                     class="user-image img-circle elevation-2" 
                     alt="Jose Mejia "
                     onerror="this.src='{{ asset('dist/img/user2-160x160.jpg') }}'">
                
                <span class="d-none d-md-inline" style="color:#6c757d; margin-left: 5px; font-weight: 500;">
                    Jose Mejia
                </span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               title="Cerrar Sesión" 
               role="button">
                <i class='fas fa-power-off' style='font-size:20px; color:red'></i>
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none">
                @csrf
            </form>
        </li>
    </ul>
</nav>