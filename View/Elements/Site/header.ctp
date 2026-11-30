<?php if( $this->layout === "default" ) : ?>
    <nav class="navbar navbar-static-top">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="<?= Router::url('/')?>" class="navbar-brand siglas-sistema">
                    <i class="fa fa-graduation-cap fa-lg"></i>&nbsp;
                    <strong><?= Configure::read('Sistema.Siglas') ?></strong>
                </a>
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                    <i class="fa fa-bars"></i>
                </button>
            </div>
            <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                <ul class="nav navbar-nav">
                    <li>
                        <a href="<?= Router::url('/') ?>">Inicio<span class="sr-only">(current)</span></a>
                    </li>
                    <li><a href="<?= Router::url('/') ?>">Noticias</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Registro&nbsp;<span class="caret"></span></a>
                        <ul class="dropdown-menu" role="menu">
                            <li>
                                <?= $this->Html->link('Docente',['controller' => 'Pages', 'action' => 'display']) ?>
                            </li>
                            <li>
                                <?= $this->Html->link('Estudiante',['controller' => 'Pages', 'action' => 'display']) ?>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <?= $this->Html->link('Olvidó la contraseña',['controller' => 'Pages', 'action' => 'display']) ?>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <?php if( !isset($userActivo) ) :?>
                        <li>
                            <?= $this->Html->link('<i class="fa fa-sign-in"></i>&nbsp;Iniciar Sesión</a>',
                                ['controller' => 'Pages', 'action' => 'display'],['escape' => false]);
                            ?>
                        </li>
                    <?php endif; ?>
                    <!--
                    <li class="dropdown messages-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-envelope-o"></i>
                            <span class="label label-success">4</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">You have 4 messages</li>
                            <li>
                                <ul class="menu">
                                    <li>
                                        <a href="#">
                                            <div class="pull-left">
                                                <?= $this->Html->image('site/logouptbal.png',['class' => 'img-circle', 'alt' => 'User Image']) ?>
                                            </div>
                                            <h4>
                                                Support Team<small><i class="fa fa-clock-o"></i> 5 mins</small>
                                            </h4>
                                            <p>Why not buy a new awesome theme?</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer"><a href="#">See All Messages</a></li>
                        </ul>
                    </li>
                    <li class="dropdown notifications-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-bell-o"></i>
                            <span class="label label-warning">10</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">You have 10 notifications</li>
                            <li>
                                <ul class="menu">
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-users text-aqua"></i> 5 new members joined today
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer"><a href="#">View all</a></li>
                        </ul>
                    </li>
                    <li class="dropdown tasks-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="fa fa-flag-o"></i>
                            <span class="label label-danger">9</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">You have 9 tasks</li>
                            <li>
                                <ul class="menu">
                                    <li>
                                        <a href="#">
                                            <h3>
                                                Design some buttons<small class="pull-right">20%</small>
                                            </h3>
                                            <div class="progress xs">
                                                <div class="progress-bar progress-bar-aqua" style="width: 20%" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
                                                    <span class="sr-only">20% Complete</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="footer">
                                <a href="#">View all tasks</a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <?= $this->Html->image('site/logouptbal.png',['class' => 'user-image', 'alt' => 'User Image']) ?>
                            <span class="hidden-xs">Alexander Pierce</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="user-header">
                                <?= $this->Html->image('site/logouptbal.png',['class' => 'img-circle', 'alt' => 'User Image']) ?>
                                <p>
                                    Alexander Pierce - Web Developer<small>Member since Nov. 2012</small>
                                </p>
                            </li>
                            <li class="user-body">
                                <div class="row">
                                    <div class="col-xs-4 text-center">
                                        <a href="#">Followers</a>
                                    </div>
                                    <div class="col-xs-4 text-center">
                                        <a href="#">Sales</a>
                                    </div>
                                    <div class="col-xs-4 text-center">
                                        <a href="#">Friends</a>
                                    </div>
                                </div>
                            </li>
                            <li class="user-footer">
                                <div class="pull-left">
                                    <a href="#" class="btn btn-default btn-flat">Profile</a>
                                </div>
                                <div class="pull-right">
                                    <a href="#" class="btn btn-default btn-flat">Sign out</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                    -->
                </ul>
            </div>
        </div>      
    </nav>

<?php elseif( $this->layout === "admin") : ?>

    <a href="<?= Router::url('/') ?>" class="logo">
        <span class="logo-mini siglas-sistema visible-xs">
            <i class="fa fa-graduation-cap fa-lg"></i>&nbsp;
            <b><?= Configure::read('Universidad.Siglas') ?></b>
        </span>
        <span class="logo-lg siglas-sistema hidden-xs">
            <i class="fa fa-graduation-cap fa-lg"></i>&nbsp;
            <b><?= Configure::read('Sistema.Siglas') ?></b>
        </span>
    </a>

    <nav class="navbar navbar-static-top" role="navigation">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>
        <span class="navbar-brand institucion hidden-xs">
            <strong><?= Configure::read('Universidad.Nombre');?></strong>
        </span>
        <span class="navbar-brand siglas-sistema visible-xs">
            <strong><?php echo Configure::read('Sistema.Siglas');?></strong>
        </span>
        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <?= $this->Html->image('site/logouptbal.png',['class' => 'user-image', 'alt' => 'User Image']) ?>
                        <span class="hidden-xs">
                            <?= isset($usuarioActivo) ? "UserName" : "Desarrollador" ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="user-header">
                            <?= $this->Html->image('site/usuario.jpg',['class' => 'img-circle', 'alt' => 'User Image']) ?>
                            <p>
                                <?= isset($usuarioActivo) ? "UserName" : "Desarrollador" ?>
                                <small>Member since Nov. 2012</small>
                            </p>
                        </li>
                        <li class="user-body">
                            <div class="row">
                                <div class="col-xs-4 text-center">
                                    <a href="#">Followers</a>
                                </div>
                                <div class="col-xs-4 text-center">
                                    <a href="#">Sales</a>
                                </div>
                                <div class="col-xs-4 text-center">
                                    <a href="#">Friends</a>
                                </div>
                            </div>
                        </li>
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="#" class="btn btn-default btn-flat">Profile</a>
                            </div>
                            <div class="pull-right">
                                <a href="#" class="btn btn-default btn-flat">Sign out</a>
                            </div>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                </li>
            </ul>
        </div>
    </nav>

<?php endif ; ?>