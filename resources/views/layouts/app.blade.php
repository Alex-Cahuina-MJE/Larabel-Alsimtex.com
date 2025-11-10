<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Alsimtex - Comercializadora Textil')</title>
    
    <!-- Estilos CSS -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    
    <!-- Estilos adicionales de cada página -->
    @stack('styles')
</head>
<body>
    <!-- Header/Navbar -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-brand">
                    <a href="{{ route('home') }}" class="logo">
                        <h1>ALSIMTEX</h1>
                    </a>
                </div>
                
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a></li>
                    <li><a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">Productos</a></li>
                    <li><a href="{{ route('contacto') }}" class="{{ request()->routeIs('contacto') ? 'active' : '' }}">Contacto</a></li>
                    
                    @auth
                        <li><a href="{{ route('pedidos.index') }}">Mis Pedidos</a></li>
                        <li><a href="{{ route('carrito.index') }}" class="cart-link">
                            🛒 Carrito <span class="cart-count" id="cart-count">0</span>
                        </a></li>
                        <li class="dropdown">
                            <a href="#" class="user-menu">{{ auth()->user()->nombre }} ▼</a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('profile') }}">Mi Perfil</a></li>
                                @if(auth()->user()->rol === 'admin')
                                    <li><a href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn-logout">Cerrar Sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="btn-login">Iniciar Sesión</a></li>
                        <li><a href="{{ route('register') }}" class="btn-register">Registrarse</a></li>
                    @endauth
                </ul>
                
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    ☰
                </button>
            </div>
        </nav>
    </header>

    <!-- Mensajes Flash -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Contenido Principal -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>ALSIMTEX</h3>
                    <p>Comercializadora textil con los mejores productos del mercado.</p>
                </div>
                
                <div class="footer-section">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Inicio</a></li>
                        <li><a href="{{ route('productos.index') }}">Productos</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contacto</h4>
                    <ul>
                        <li>📧 info@alsimtex.com</li>
                        <li>📱 +51 999 999 999</li>
                        <li>📍 Lima, Perú</li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Síguenos</h4>
                    <div class="social-links">
                        <a href="#" title="Facebook">Facebook</a>
                        <a href="#" title="Instagram">Instagram</a>
                        <a href="#" title="WhatsApp">WhatsApp</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} ALSIMTEX. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts adicionales de cada página -->
    @stack('scripts')
</body>
</html>
