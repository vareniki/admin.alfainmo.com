<div class="navbar navbar-default" style="margin-top: 10px">

    <div class="navbar-header">

        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
            <span class="sr-only">Fijar</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
    <?php echo $this->Html->image('logotipo-franquicias-320.jpg', ['style' => 'width:50px']) ?>
	  <?php if (isset($agencia['Agencia'])) { ?>
            <?php if ($agencia['Agencia']['solo_central'] == 't') { ?>
        <a class="navbar-brand" href="#"><?php echo $agencia['Agencia']['nombre_agencia']; ?>&nbsp;</a>
            <?php } else { ?>
        <a class="navbar-brand" href="#">Oficina <?php echo $agencia['Agencia']['numero_agencia']; ?>&nbsp;</a>
            <?php } ?>
	  <?php } else { ?>
        <a class="navbar-brand" href="#">Alfa Inmobiliaria&nbsp;</a>
	  <?php } ?>

    </div>

    <div class="collapse navbar-collapse navbar-ex1-collapse">
      <?php $solicitudes = ((int)$solicitudes > 0) ? '<span class="badge">' . $solicitudes . '</span>'  : '' ?>

        <ul class="nav navbar-nav navbar-left">
            <li<?php echo $this->App->getActiveClass($this->request, ''); ?>><?php echo $this->Html->link('<i class="glyphicon glyphicon-home"></i>', '/', array('escape' => false)); ?></li>
            <li<?php echo $this->App->getActiveClass($this->request, 'avisos'); ?>><?php echo $this->Html->link('<i class="glyphicon glyphicon-envelope"></i> ' . $solicitudes . '</a>', '/avisos/index', array('escape' => false)); ?> </li>
            <li<?php echo $this->App->getActiveClass($this->request, 'agenda'); ?>><?php echo $this->Html->link('Agenda', '/agenda/index'); ?></li>
            <li<?php echo $this->App->getActiveClass($this->request, 'inmuebles'); ?>><?php echo $this->Html->link('Inmuebles', '/inmuebles/index'); ?></li>

            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Personas <b class="caret"></b></a>
                <ul class="dropdown-menu" role="menu">
                    <li<?php echo $this->App->getActiveClass($this->request, 'propietarios'); ?>><?php echo $this->Html->link('Propietarios', '/propietarios/index'); ?></li>
                    <li<?php echo $this->App->getActiveClass($this->request, 'demandantes'); ?>><?php echo $this->Html->link('Demandantes', '/demandantes/index'); ?></li>
            <?php if (empty($agente) || $profile['is_coordinador']): ?>
                    <li class="divider"></li>
                    <li<?php echo $this->App->getActiveClass($this->request, 'agentes'); ?>><?php echo $this->Html->link('Agentes', '/agentes/index'); ?></li>
            <?php endif; ?>
                </ul>
            </li>

            <li<?php echo $this->App->getActiveClass($this->request, 'agencias'); ?>><?php echo $this->Html->link('Agencias Alfa', '/agencias/index'); ?></li>
            <li<?php echo $this->App->getActiveClass($this->request, 'herramientas'); ?>><?php echo $this->Html->link('Herramientas', '/herramientas/index', array('escape' => false)); ?></li>
            <li style="margin-left: 5px"><a href="https://www.mindaliaradio.com/mindalia-radio-espana/" target="_blank">Radio</a></li>
            <li style="margin-left: 5px"><a href="https://web.whatsapp.com" target="_blank"><span style="color:#51CA5F;font-weight: bold">Whatsapp Web</span></a></li>
        </ul>

        <div class="navbar-right">
            <button id="btn-close" type="button" class="btn btn-default navbar-btn">Cerrar</button>
        </div>
    </div>
</div>
