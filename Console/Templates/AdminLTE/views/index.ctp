<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       Cake.Console.Templates.default.views
 * @since         CakePHP(tm) v 1.2.0.5234
 * @license       https://opensource.org/licenses/mit-license.php MIT License
*/
?>
<div class="box box-solid box-purple">
	<div class="box-header with-border">
		<h3 class="box-title"><?= "<?= __('{$pluralHumanName}'); ?>"; ?></h3>
		<div class="box-tools">
			<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
			<?= "<?= \$this->Html->link('<i class=\"fa fa-close\"></i>', ['action' => 'homepage'], ['class' => 'btn btn-box-tool', 'escape' => false]); ?>\n"; ?>
		</div>
	</div>
	<div class="box-body table-responsive no-padding">		
		<table class="table table-striped table-hover table-condensed">
			<thead>
				<tr>
		<?php foreach ($fields as $field): ?>
			<th><?= "<?= \$this->Paginator->sort('{$field}'); ?>"; ?></th>
		<?php endforeach; ?>
			<th class="actions text-center"><?= "<?= __('Actions'); ?>"; ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
					echo "<?php foreach (\${$pluralVar} as \${$singularVar}): ?>\n";
					echo "\t\t\t\t\t<tr>\n";
					foreach ($fields as $field) 
					{
						$isKey = false;
						if (!empty($associations['belongsTo'])) 
						{
							foreach ($associations['belongsTo'] as $alias => $details) 
							{
								if ($field === $details['foreignKey']) 
								{
									$isKey = true;
									echo "\t\t<td>\n\t\t\t<?php echo \$this->Html->link(\${$singularVar}['{$alias}']['{$details['displayField']}'], array('controller' => '{$details['controller']}', 'action' => 'view', \${$singularVar}['{$alias}']['{$details['primaryKey']}'])); ?>\n\t\t</td>\n";
									break;
								}
							}
						}
						if ($isKey !== true) 
						{
							echo "\t\t\t\t\t\t<td><?= h(\${$singularVar}['{$modelClass}']['{$field}']); ?>&nbsp;</td>\n";
						}
					}
					echo "\t\t\t\t\t\t<td class=\"actions text-center\">\n";
					echo "\t\t\t\t\t\t\t<?= \$this->Html->link('<i class=\"fa fa-eye\"></i>', ['action' => 'view', \${$singularVar}['{$modelClass}']['{$primaryKey}']], ['class' => 'btn btn-info btn-xs', 'escape' => false]); ?>\n";
					echo "\t\t\t\t\t\t\t<?= \$this->Html->link('<i class=\"fa fa-edit\"></i>', ['action' => 'edit', \${$singularVar}['{$modelClass}']['{$primaryKey}']], ['class' => 'btn btn-warning btn-xs', 'escape' => false]); ?>\n";
					echo "\t\t\t\t\t\t\t<?= \$this->Form->postLink('<i class=\"fa fa-trash\"></i>', ['action' => 'delete', \${$singularVar}['{$modelClass}']['{$primaryKey}']], ['class' => 'btn btn-danger btn-xs', 'confirm' => __('Are you sure you want to delete # %s?', \${$singularVar}['{$modelClass}']['{$primaryKey}']), 'escape' => false]); ?>\n";
					echo "\t\t\t\t\t\t</td>\n";
					echo "\t\t\t\t\t</tr>\n";
					echo "\t\t\t\t<?php endforeach; ?>\n";
				?>
			</tbody>
			<tfoot>
				<tr>
					<td colspan="<?= count($fields) + 1; ?>" class="actions text-center">
						<p><?= "<?= \$this->Paginator->counter(array('format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')));?>"; ?></p>
						<div class="pagination pagination-sm no-margin">
							<?php
								echo "<?php\n";
								echo "\t\techo \$this->Paginator->prev('<i class=\"fa fa-angle-left\"></i>' , array(), null, ['class' => 'prev disabled btn btn-default btn-sm','escape' => false]);\n";
								//echo "\t\techo \$this->Paginator->numbers(array('separator' => ''));\n";
								echo "\t\techo \$this->Paginator->next('<i class=\"fa fa-angle-right\"></i>', array(), null, ['class' => 'next disabled btn btn-default btn-sm','escape' => false]);\n";
								echo "\t?>\n";
							?>
						</div>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
	<div class="box-footer clearfix">
		<?= "<?= \$this->Html->link('<i class=\"fa fa-plus\"></i>&nbsp;' . __('New {$singularHumanName}'), ['action' => 'add'], ['class' => 'btn btn-success pull-left', 'escape' => false]); ?>\n"; ?>
		<?= "<?= \$this->Html->link('<i class=\"fa fa-close\"></i>&nbsp;Cerrar', ['action' => 'homepage'], ['class' => 'btn bg-maroon pull-right', 'escape' => false]); ?>\n"; ?>
	</div>
</div>
