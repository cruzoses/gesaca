<div class="rols view">
<h2><?php echo __('Rol'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Nombre'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['nombre']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Activo'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['activo']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($rol['Rol']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Rol'), array('action' => 'edit', $rol['Rol']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Rol'), array('action' => 'delete', $rol['Rol']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $rol['Rol']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Rols'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Rol'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Usuarios'), array('controller' => 'usuarios', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Usuario'), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Permisos'), array('controller' => 'permisos', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Permiso'), array('controller' => 'permisos', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Usuarios'); ?></h3>
	<?php if (!empty($rol['Usuario'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Cedula'); ?></th>
		<th><?php echo __('Nombres'); ?></th>
		<th><?php echo __('Apellidos'); ?></th>
		<th><?php echo __('Fecha Nacimiento'); ?></th>
		<th><?php echo __('Genero'); ?></th>
		<th><?php echo __('Estado Civil'); ?></th>
		<th><?php echo __('Email'); ?></th>
		<th><?php echo __('Telefonos'); ?></th>
		<th><?php echo __('Celular'); ?></th>
		<th><?php echo __('Twitter'); ?></th>
		<th><?php echo __('Instagram'); ?></th>
		<th><?php echo __('Facebook'); ?></th>
		<th><?php echo __('Direccion'); ?></th>
		<th><?php echo __('Username'); ?></th>
		<th><?php echo __('Password'); ?></th>
		<th><?php echo __('Rol Id'); ?></th>
		<th><?php echo __('Image'); ?></th>
		<th><?php echo __('Activo'); ?></th>
		<th><?php echo __('Ultimo Ingreso'); ?></th>
		<th><?php echo __('Host'); ?></th>
		<th><?php echo __('Desbloqueo'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($rol['Usuario'] as $usuario): ?>
		<tr>
			<td><?php echo $usuario['id']; ?></td>
			<td><?php echo $usuario['cedula']; ?></td>
			<td><?php echo $usuario['nombres']; ?></td>
			<td><?php echo $usuario['apellidos']; ?></td>
			<td><?php echo $usuario['fecha_nacimiento']; ?></td>
			<td><?php echo $usuario['genero']; ?></td>
			<td><?php echo $usuario['estado_civil']; ?></td>
			<td><?php echo $usuario['email']; ?></td>
			<td><?php echo $usuario['telefonos']; ?></td>
			<td><?php echo $usuario['celular']; ?></td>
			<td><?php echo $usuario['twitter']; ?></td>
			<td><?php echo $usuario['instagram']; ?></td>
			<td><?php echo $usuario['facebook']; ?></td>
			<td><?php echo $usuario['direccion']; ?></td>
			<td><?php echo $usuario['username']; ?></td>
			<td><?php echo $usuario['password']; ?></td>
			<td><?php echo $usuario['rol_id']; ?></td>
			<td><?php echo $usuario['image']; ?></td>
			<td><?php echo $usuario['activo']; ?></td>
			<td><?php echo $usuario['ultimo_ingreso']; ?></td>
			<td><?php echo $usuario['host']; ?></td>
			<td><?php echo $usuario['desbloqueo']; ?></td>
			<td><?php echo $usuario['created']; ?></td>
			<td><?php echo $usuario['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'usuarios', 'action' => 'view', $usuario['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'usuarios', 'action' => 'edit', $usuario['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'usuarios', 'action' => 'delete', $usuario['id']), array('confirm' => __('Are you sure you want to delete # %s?', $usuario['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Usuario'), array('controller' => 'usuarios', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
<div class="related">
	<h3><?php echo __('Related Permisos'); ?></h3>
	<?php if (!empty($rol['Permiso'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Nombre'); ?></th>
		<th><?php echo __('Detalle'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($rol['Permiso'] as $permiso): ?>
		<tr>
			<td><?php echo $permiso['id']; ?></td>
			<td><?php echo $permiso['nombre']; ?></td>
			<td><?php echo $permiso['detalle']; ?></td>
			<td><?php echo $permiso['created']; ?></td>
			<td><?php echo $permiso['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'permisos', 'action' => 'view', $permiso['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'permisos', 'action' => 'edit', $permiso['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'permisos', 'action' => 'delete', $permiso['id']), array('confirm' => __('Are you sure you want to delete # %s?', $permiso['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Permiso'), array('controller' => 'permisos', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
