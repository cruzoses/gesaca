<?php if($this->layout == 'default') : ?>
    <?= $this->set('title_for_layout','Bienvenidos') ?>
    <div class="logoandlink">
        <?= $this->Html->link($this->Html->image('site/logouptbal.png',['class' => 'img-responsive', 'alt' => 'Logotipo']),
            ['controller' => 'Pages', 'action' => 'display'], ['escape' => false] )
        ?>
    </div>
    <div class="showsiglas">
        <h1><b><?= Configure::read('Sistema.Siglas') ?></b></h1>
    </div>
<?php endif ; ?>
