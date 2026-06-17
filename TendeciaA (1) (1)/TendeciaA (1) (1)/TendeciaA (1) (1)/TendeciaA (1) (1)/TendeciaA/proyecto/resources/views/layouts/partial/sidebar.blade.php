<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Logotipo y Nombre del Sistema -->
    <a href="{{ url('/home') }}" class="brand-link">
        <img src="{{ asset('dist/img/logo-shopping.png') }}" 
             alt="Logo Ingeniería" 
             class="brand-image img-circle elevation-3" 
             style="opacity: .8; max-height: 33px;">
        <span class="brand-text font-weight-light">Compras</span>
    </a>

    <div class="sidebar">
        <!-- Menú de Navegación -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <!-- Panel de Control -->
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->is('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Panel De Control</p>
                    </a>
                </li>

                <li class="nav-header">GESTIÓN DE COMPRAS</li>

                <!-- Productos -->
                <li class="nav-item">
                    <a href="{{ route('productos.index') }}" class="nav-link {{ request()->is('productos*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Productos</p>
                    </a>
                </li>

                <!-- Proveedores -->
                <li class="nav-item">
                    <a href="{{ route('proveedores.index') }}" class="nav-link {{ request()->is('proveedores*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-truck"></i>
                        <p>Proveedores</p>
                    </a>
                </li>

                <li class="nav-header">GESTIÓN DE PAGOS</li>

                <!-- Métodos de Pago -->
                <li class="nav-item">
                    <a href="{{ route('metodos_pago.index') }}" class="nav-link {{ request()->is('metodos_pago*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-credit-card"></i>
                        <p>Métodos de Pago</p>
                    </a>
                </li>

                <!-- Detalle de Pago -->
                <li class="nav-item">
                    <a href="{{ route('detalles_pago.index') }}" class="nav-link {{ request()->is('detalles_pago*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-invoice-dollar"></i>
                        <p>Detalle de Pago</p>
                    </a>
                </li>

                <li class="nav-header">GESTIÓN DE FACTURACIÓN</li>

                <!-- Facturas -->
                <li class="nav-item">
                    <a href="{{ route('facturas.index') }}" class="nav-link {{ request()->is('facturas*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-invoice"></i>
                        <p>Facturas</p>
                    </a>
                </li>

                

            </ul>
        </nav>
    </div>
</aside>