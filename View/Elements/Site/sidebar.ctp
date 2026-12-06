<section class="sidebar">
    <div class="user-panel">
        <div class="pull-left image">
            <?= $this->Html->image('site/logouptbal.png',['class' => 'img-circle', 'alt' => 'User Image']) ?>
        </div>
        <div class="pull-left info">
            <p><?= isset($usuarioActivo) ? "UserName" : "Desarrollador" ?></p>
            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
    </div>
    <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Buscar...">
            <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i></button>
            </span>
        </div>
    </form>
    <ul class="sidebar-menu" data-widget="tree">
        <li class="header colorblanco">OPCIONES</li>
        <li class="active treeview">
            <a href="#"><i class="fa fa-database"></i>&nbsp;<span>Datos</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li><a href="#"><i class="fa fa-link"></i>&nbsp;Opción 1</a></li>
                <li><a href="#"><i class="fa fa-link"></i>&nbsp;Opción 2</a></li>
            </ul>
        </li>
        <li class="treeview">
            <a href="#"><i class="fa fa-lock"></i>&nbsp;<span>Seguridad</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li>
                    <?= $this->Html->link('<i class="fa fa-link"></i>&nbsp;Rols de Usuarios', 
                        ['controller' => 'rols', 'action' => 'index'], ['escape' => false]); 
                    ?>
                </li>    
                <li><a href="#"><i class="fa fa-link"></i>&nbsp;Opción 2</a></li>
            </ul>
        </li>
        <li class="treeview">
            <a href="#"><i class="fa fa-globe"></i>&nbsp;<span>Zonas Geográficas</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu">
                <li>
                    <?= $this->Html->link('<i class="fa fa-link"></i>&nbsp;Paises', 
                        ['controller' => 'pais', 'action' => 'index'], ['escape' => false]); 
                    ?>
                </li>
                <li>
                    <?= $this->Html->link('<i class="fa fa-link"></i>&nbsp;Estados', 
                        ['controller' => 'Pages', 'action' => 'display'], ['escape' => false]); 
                    ?>
                </li>
                <li>
                    <?= $this->Html->link('<i class="fa fa-link"></i>&nbsp;Municipios', 
                        ['controller' => 'Pages', 'action' => 'display'], ['escape' => false]); 
                    ?>
                </li>
                <li>
                    <?= $this->Html->link('<i class="fa fa-link"></i>&nbsp;Parroquias', 
                        ['controller' => 'Pages', 'action' => 'display'], ['escape' => false]); 
                    ?>
                </li>
                <li><a href="#"><i class="fa fa-link"></i>&nbsp;Opción 2</a></li>
            </ul>
        </li>
        <li>
            <a href="#"><i class="fa fa-power-off text-danger"></i>&nbsp;<span>Cerrar Sesión</span></a>
        </li>
        <!--
        <li class="active"><a href="#"><i class="fa fa-link"></i> <span>Link</span></a></li>
        <li><a href="#"><i class="fa fa-link"></i> <span>Another Link</span></a></li>
        -->
    </ul>
</section>