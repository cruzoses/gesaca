<?php
/**
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
*/

$cakeDescription = __d('cake_dev', '.:: S.A.C.E. ::.');
$cakeVersion = __d('cake_dev', 'S.A.C.E. %s', Configure::version())
?>
<!DOCTYPE html>
<html>
	<head>				
		<?= $this->Html->charset(); ?>
		<?= $this->Html->meta(['http-equiv' => 'X-UA-Compatible', 'content' => 'IE=edge,chrome=1']) ?>
		<?= $this->Html->meta(['name' => 'viewport', 'content' => 'width=device-width, minimum-scale=1, maximum-scale=1']) ?>
		<?= $this->Html->meta(['name' => 'description', 'content' => $cakeDescription]) ?>
		<?= $this->Html->meta(['name' => 'aplication-name', 'content' => "SACE UPTBAL"]) ?>
		<title>
			<?php echo $cakeDescription ?>
			<?php echo $this->fetch('title'); ?>
		</title>
		<?= $this->Html->meta(['name' => 'generator', 'content' => 'S.A.C.E - UPTBAL']) ?>
		<?= $this->Html->meta(['name' => 'robots', 'content' => 'index,follow']) ?>
		<?php
			echo $this->Html->meta('icon');

			echo $this->Html->css('bootstrap/css/bootstrap.min');
			echo $this->Html->css('font-awesome/css/font-awesome.min');
			echo $this->Html->css('ionicons/css/ionicons.min');
			echo $this->Html->css('adminlte/css/AdminLTE.min');
			echo $this->Html->css('adminlte/css/skins/_all-skins.min');
			echo $this->Html->css('sace');

			echo $this->Html->script('jquery/dist/jquery.min');

			echo $this->fetch('meta');
			echo $this->fetch('css');
			echo $this->fetch('script');
		?>
		<!-- Google Font -->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
	</head>
	<body class="hold-transition skin-blue layout-top-nav">
		<div class="wrapper">
			<header class="main-header">
				<?= $this->element('Site/header') ?>
			</header>
			<div class="content-wrapper">
				<div class="container-fluid">
					<section class="content-header">
						<h1><small><div class="current-time" id="time"></div></small></h1>
        				<ol class="breadcrumb">
          					<li><a href="<?= Router::url('/') ?>">
								<i class="fa fa-dashboard"></i>&nbsp;S.A.C.E</a>
							</li>
          					<li><a href="#"><?= __($this->name) ?></a></li>
          					<li class="active"><?= __($this->action) ?></li>
        				</ol>
					</section>
					<div class="hidden-xs text-center colorgris">
						<h1><strong><?= Configure::read('Universidad.Nombre') ?></strong></h1>
					</div>
					<div class="visible-xs text-center colorgris">
						<h1><strong><?= Configure::read('Universidad.Siglas') ?></strong></h1>
					</div>
					<section class="content">
						<?= $this->Flash->render(); ?>
						<?= $this->fetch('content') ?>
					</section>
				</div>
			</div>
			<footer class="main-footer">
				<?= $this->element('Site/footer') ?>
			</footer>
		</div>
		<?php 
			echo $this->Html->script('bootstrap/js/bootstrap.min');
			echo $this->Html->script('adminlte/js/adminlte.min');
			echo $this->Html->script('sace.js');
			echo $this->fetch('script');
		?>
		<?php echo $this->element('sql_dump'); ?>
		<script type="text/javascript">
			var basePath = "<?= Router::url('/');?>"
			DateAndTime();
		</script>
	</body>
</html>
