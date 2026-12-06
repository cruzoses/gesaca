<div class="box box-solid box-purple">
	<div class="box-header with-border">
		<h3 class="box-title"><?= __('Rols'); ?></h3>
		<div class="box-tools">
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?= $this->Html->link('<i class="fa fa-close"></i>', ['action' => 'homepage'], ['class' => 'btn btn-box-tool', 'escape' => false]); ?>
		</div>
	</div>
	<div class="box-body table-responsive no-padding">		
		<table class="table table-striped table-hover table-condensed">
			<thead>
				<tr>
					<th><?= $this->Paginator->sort('id'); ?></th>
					<th><?= $this->Paginator->sort('nombre'); ?></th>
					<th><?= $this->Paginator->sort('activo'); ?></th>
					<th><?= $this->Paginator->sort('created'); ?></th>
					<th><?= $this->Paginator->sort('modified'); ?></th>
					<th class="actions text-center"><?= __('Actions'); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($rols as $rol): ?>
					<tr>
						<td><?= h($rol['Rol']['id']); ?>&nbsp;</td>
						<td><?= h($rol['Rol']['nombre']); ?>&nbsp;</td>
						<td><?= h($rol['Rol']['activo']); ?>&nbsp;</td>
						<td><?= h($rol['Rol']['created']); ?>&nbsp;</td>
						<td><?= h($rol['Rol']['modified']); ?>&nbsp;</td>
						<td class="actions text-center">
							<?= $this->Html->link('<i class="fa fa-eye"></i>', ['action' => 'view', $rol['Rol']['id']], ['class' => 'btn btn-info btn-xs', 'escape' => false]); ?>
							<?= $this->Html->link('<i class="fa fa-edit"></i>', ['action' => 'edit', $rol['Rol']['id']], ['class' => 'btn btn-warning btn-xs', 'escape' => false]); ?>
							<?= $this->Form->postLink('<i class="fa fa-trash"></i>', ['action' => 'delete', $rol['Rol']['id']], ['class' => 'btn btn-danger btn-xs', 'confirm' => __('Are you sure you want to delete # %s?', $rol['Rol']['id']), 'escape' => false]); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="6" class="actions text-center">
						<p><?= $this->Paginator->counter(array('format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')));?></p>
						<div class="pagination pagination-sm no-margin">
							<?php
		echo $this->Paginator->prev('<i class="fa fa-angle-left"></i>' , array(), null, ['class' => 'prev disabled btn btn-default btn-sm','escape' => false]);
		echo $this->Paginator->next('<i class="fa fa-angle-right"></i>', array(), null, ['class' => 'next disabled btn btn-default btn-sm','escape' => false]);
	?>
						</div>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
	<div class="box-footer clearfix">
		<?= $this->Html->link('<i class="fa fa-plus"></i>&nbsp;' . __('New Rol'), ['action' => 'add'], ['class' => 'btn btn-success pull-left', 'escape' => false]); ?>
		<?= $this->Html->link('<i class="fa fa-close"></i>&nbsp;Cerrar', ['action' => 'homepage'], ['class' => 'btn bg-maroon pull-right', 'escape' => false]); ?>
	</div>
</div>
