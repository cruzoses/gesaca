<div class="pais view">
<h2><?php echo __('Pai'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($pai['Pai']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Nombre'); ?></dt>
		<dd>
			<?php echo h($pai['Pai']['nombre']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($pai['Pai']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($pai['Pai']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Pai'), array('action' => 'edit', $pai['Pai']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Pai'), array('action' => 'delete', $pai['Pai']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $pai['Pai']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Pais'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Pai'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Estados'), array('controller' => 'estados', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Estado'), array('controller' => 'estados', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Estados'); ?></h3>
	<?php if (!empty($pai['Estado'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Nombre'); ?></th>
		<th><?php echo __('Pai Id'); ?></th>
		<th><?php echo __('Pais Id'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	<?php foreach ($pai['Estado'] as $estado): ?>
		<tr>
			<td><?php echo $estado['id']; ?></td>
			<td><?php echo $estado['nombre']; ?></td>
			<td><?php echo $estado['pai_id']; ?></td>
			<td><?php echo $estado['pais_id']; ?></td>
			<td><?php echo $estado['created']; ?></td>
			<td><?php echo $estado['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'estados', 'action' => 'view', $estado['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'estados', 'action' => 'edit', $estado['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'estados', 'action' => 'delete', $estado['id']), array('confirm' => __('Are you sure you want to delete # %s?', $estado['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Estado'), array('controller' => 'estados', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
