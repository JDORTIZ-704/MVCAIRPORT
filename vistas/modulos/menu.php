<!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="active">
                        <a href="inicio"><i class="menu-icon fa fa-laptop"></i>Inicio </a>
                    </li>
                    <li class="menu-title">Opciones</li><!-- /.menu-title -->
                    <?php if(isset($_SESSION['rol']) && $_SESSION['rol']==='admin'): ?>
                    <li><a href="aeropuertos"><i class="menu-icon fa fa-plane"></i>Aeropuertos</a></li>
                    <li><a href="aviones"><i class="menu-icon fa fa-fighter-jet"></i>Aviones</a></li>
                    <li><a href="vuelos"><i class="menu-icon fa fa-paper-plane"></i>Vuelos</a></li>
                    <li><a href="reservas"><i class="menu-icon fa fa-list"></i>Reservas</a></li>
                    <?php else: ?>
                    <li><a href="buscar"><i class="menu-icon fa fa-search"></i>Buscar vuelos</a></li>
                    <li><a href="reservas"><i class="menu-icon fa fa-list"></i>Mis reservas</a></li>
                    <?php endif; ?>
                    <li><a href="salir"><i class="menu-icon fa fa-sign-out"></i>Salir</a></li>


                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside>
