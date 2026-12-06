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
		<h3 class="box-title">
			<i class="fa fa-edit"></i>&nbsp;
			<?php printf("<?= __('%s %s'); ?>", __(Inflector::humanize($action)), $singularHumanName); ?>
		</h3>
		<div class="box-tools">
			<?= "<?= \$this->Html->link('<i class=\"fa fa-close\"></i>', ['action' => 'index'], ['class' => 'btn btn-box-tool', 'escape' => false]); ?>\n"; ?>
		</div>
	</div>
	<div class="box-body">
		<?= "<?= \$this->Form->create('{$modelClass}',['horizontal' => true ,'cols' => ['label' => 2, 'input' => 9,'error' => 1]]); ?>\n"; ?>
		<fieldset>
			<legend><?php /*printf("<?= __('%s %s'); ?>", Inflector::humanize($action), $singularHumanName); */?></legend>
			<?php
				echo "<?php\n";
				foreach ($fields as $field) 
				{
					if (strpos($action, 'add') !== false && $field === $primaryKey) {
						continue;
					} elseif (!in_array($field, array('created', 'modified', 'updated'))) {
						echo "\t\t\t\techo \$this->Form->input('{$field}',['prepend' => '<i class=\"fa fa-asterisk\"></i>']);\n";
					}
				}
				if (!empty($associations['hasAndBelongsToMany'])) 
				{
					foreach ($associations['hasAndBelongsToMany'] as $assocName => $assocData) 
					{
						echo "\t\t\t\techo \$this->Form->input('{$assocName}',['prepend' => '<i class=\"fa fa-asterisk\"></i>']);\n";
					}
				}
				echo "\t\t\t?>\n";
			?>
		</fieldset>
	</div>
	<div class="box-footer clear-fix">
		<?= "<?= \$this->Form->button('<i class=\"fa fa-save\"></i>&nbsp;Grabar',
			['type' => 'submit', 'class' => 'btn btn-success pull-left'],['escape' => false]);"
		?>
		<?= "\n\t\t?>" ?>
		<?= "\n\t\t<?= \$this->Html->link('<i class=\"fa fa-close\"></i>&nbsp;Cerrar',
			['action' => 'index'], ['class' => 'btn btn-danger pull-right','escape' => false]);"
		?>
		<?= "\n\t\t?>\n" ?>
		<?= "<?= \$this->Form->end(); ?>\n"; ?>
	</div>
</div>
