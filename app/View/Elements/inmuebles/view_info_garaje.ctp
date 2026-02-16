<ul>
  <?php
  $this->Model->printIfExists($info, 'area_total', [ 'label' => 'Área total', 'model' => 'Garaje', 'format' => 'area' ] );
  ?>
</ul>
<ul>
  <?php
  $this->Model->printBooleans($info, ['plaza_cubierta' => 'plaza cubierta'],
		  [ 'model' => 'Garaje', 'label' => 'Características' ] );

  $this->Model->printBooleans($info, ['con_ascensor' => 'ascensor', 'con_puerta_automatica' => 'puerta automática'],
		  [ 'model' => 'Garaje', 'label' => 'Instalaciones' ] );

  $this->Model->printBooleans($info, [
    'con_camaras_seguridad' => 'cámaras de seguridad',
    'con_personal_seguridad' => 'personal de seguridad',
    'con_alarma' => 'alarma',
    'con_vigilancia_24h' => 'vigilancia 24h'
  ], array( 'model' => 'Garaje', 'label' => 'Seguridad'));
  ?>
</ul>
<ul>
  <?php
  $this->Model->printIfExists($info, 'gastos_comunidad', [ 'label' => 'Gastos de comunidad', 'model' => 'Garaje', 'format' => 'currency', 'places' => 2 ] );
  $this->Model->printIfExists($info, 'ibi', array('label' => 'IBI', 'format' => 'currency'));
  $this->Model->printIfExists($info, 'basuras', array('label' => 'Tasa de basuras', 'format' => 'currency'));

  $this->Model->printBooleans($info, [
    '["Garaje"]["EstadoConservacion"]["description"]' => ''
  ], array( 'model' => 'expression', 'label' => 'Conservación'));
  ?>
</ul>
