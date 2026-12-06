<div class="box box-solid box-purple">
	<div class="box-header with-border">
		<h3 class="box-title">
			<i class="fa fa-edit"></i>&nbsp;
			<?= __('Editar Rol'); ?>		</h3>
		<div class="box-tools">
			<?= $this->Html->link('<i class="fa fa-close"></i>', ['action' => 'index'], ['class' => 'btn btn-box-tool', 'escape' => false]); ?>
		</div>
	</div>
	<div class="box-body">
		<?= $this->Form->create('Rol',['horizontal' => true ,'cols' => ['label' => 2, 'input' => 9,'error' => 1]]); ?>
		<fieldset>
			<legend></legend>
			<?php
				echo $this->Form->input('id',['prepend' => '<i class="fa fa-asterisk"></i>']);
				echo $this->Form->input('nombre',['prepend' => '<i class="fa fa-asterisk"></i>']);
				echo $this->Form->input('activo');
				echo $this->Form->input('Permiso',['prepend' => '<i class="fa fa-asterisk"></i>']);
				echo $this->Form->input('Usuario',['prepend' => '<i class="fa fa-asterisk"></i>']);
			?>
		</fieldset>
	</div>
	<div class="box-footer clear-fix">
		<?= $this->Form->button('<i class="fa fa-save"></i>&nbsp;Grabar',
			['type' => 'submit', 'class' => 'btn btn-success pull-left'],['escape' => false]);		
		?>		
		<?= $this->Html->link('<i class="fa fa-close"></i>&nbsp;Cerrar',
			['action' => 'index'], ['class' => 'btn btn-danger pull-right','escape' => false]);		
		?>
		<?= $this->Form->end(); ?>
	</div>
</div>
