<?php if (!isset($noBotones)) { ?>
<ul class="nav nav-pills nav-stacked">
  <li<?php echo $this->App->getActiveClass($this->request, 'inmuebles/index'); ?>><?php echo $this->Html->link('<i class="glyphicon glyphicon-th-list"></i> listado', '/inmuebles/index', array('escape' => false)) ?></li>
  <?php if (!$profile['is_consultor']) { ?>
      <li<?php echo $this->App->getActiveClass($this->request, 'inmuebles/add'); ?>><?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> nuevo', '/inmuebles/add', array('escape' => false)) ?></li>
  <?php } ?>
</ul>
<hr>
<?php }
