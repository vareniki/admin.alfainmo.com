<?php

$this->set('title_for_layout', __d('alfainmo_es', 'Clientes'));
// app/View/Demandantes/view.ctp
$this->extend('/Common/view2top');

$title = "Búsqueda de demandantes";
$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('demandantes_top');
$this->end();

$this->start('header'); ?>
<script type="text/javascript">
    function cargarSubtiposInmueble(tipo) {
        $("#subtipo").html('<option value="">-- subtipo --</option>');

        $.ajax("<?php echo $this->base; ?>/ajax/getSubtiposInmueble/" + tipo, {
            dataType: 'json',
            success: function (data) {
                if (data == '') {
                    return;
                }
                $.each(data, function (i, obj) {
                    $("#subtipo").append('<option value="' + obj.id + '">' + obj.description + '</option>');
                });
            }
        });
    }

    $(document).ready(function () {
        $("#tipo").on("change", function () {
            cargarSubtiposInmueble(this.value);
        });

        $("#listado").find("thead").on("click", "a", function () {
            var href = this.href.split("#");
            if (href.length <= 1) {
                return;
            }
            var field = href[1];

            $("#sortBy").val(field);
            $("#searchForm").submit();
        });

        $("#busqueda-clear").on("click", function () {

            $("#searchForm").find(':input').each(function () {
                switch (this.type) {
                    case 'select-multiple':
                    case 'select-one':
                    case 'text':
                    case 'textarea':
                        $(this).val('');
                        break;
                    case 'checkbox':
                    case 'radio':
                        this.checked = false;
                }
            });

            $("#sortBy").val("");
            $("#mapInfo").val("");
            $("#dataPolygons").val("");
            $("#busqueda-mapBtn_clear").addClass("disabled");

            if (drawingManager !== null && drawingManager.getPrimitives()) {
                drawingManager.clear();
            } else {
                maps_initializeDialog((function () {
                    drawingManager.clear();
                })
                        );
            }

            return false;
        });

    });
</script>
<?php $this->end();
echo $this->Form->create(false, array('id' => 'searchForm', 'url' => '/demandantes/index', 'class' => 'busqueda inline-form'));
echo $this->Form->hidden('sortBy', array('name' => 'sortBy'));
?>
<div class="row">

    <div class="col-xs-4 col-sm-2">
    <?php echo $this->Form->select('tipo', $tiposInmueble, array('name' => 'tipo', 'class' => 'form-control')); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('subtipo', $subtiposInmueble, array('name' => 'subtipo', 'class' => 'form-control')); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('operacion', $operaciones, array('name' => 'operacion', 'class' => 'form-control', 'type' => 'number')); ?>
    </div>
    <div class="col-xs-2 col-sm-1">
    </div>
    <div class="col-xs-2 col-sm-1">
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->input('precio_min', array('name' => 'precio_min', 'class' => 'form-control', 'label' => false,
				'min' => 0, 'max' => '3000000', 'maxlength' => 7, 'placeholder' => 'precio m&iacute;nimo', 'escape' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->input('precio', array('name' => 'precio', 'class' => 'form-control', 'label' => false,
				'min' => 0, 'max' => '3000000', 'maxlength' => 7, 'placeholder' => 'precio m&aacute;ximo', 'escape' => false)); ?>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('tipo_equipamiento', $tiposEquipamiento, array('name' => 'tipo_equipamiento', 'class' => 'form-control', 'label' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('tipo_calefaccion', $tiposCalefaccion, array('name' => 'tipo_calefaccion', 'class' => 'form-control', 'label' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('habitaciones', $minimoDormitorios, array('name' => 'habitaciones', 'class' => 'form-control', 'label' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('banos', $minimoBannos, array('name' => 'banos', 'class' => 'form-control', 'label' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('estado_conservacion', $estadosConservacion, array('name' => 'estado_conservacion', 'class' => 'form-control', 'label' => false)); ?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php echo $this->Form->select('anios', $maximoAnios, array('name' => 'anios', 'class' => 'form-control', 'label' => false)); ?>
    </div>
</div>
<br>
<div class="row">
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('garaje', array('name' => 'garaje', 'value' => 't', 'label' => 'con garaje'));
		echo $this->Form->checkbox('ascensor', array('name' => 'ascensor', 'value' => 't', 'label' => 'con ascensor'));
		?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('trastero', array('name' => 'trastero', 'value' => 't', 'label' => 'con trastero'));
		echo $this->Form->checkbox('piscina', array('name' => 'piscina', 'value' => 't', 'label' => 'con piscina'));
		?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('no_bajo', array('name' => 'no_bajo', 'value' => 't', 'label' => 'no bajo'));
		echo $this->Form->checkbox('no_ultimo', array('name' => 'no_ultimo', 'value' => 't', 'label' => 'no último'));
		?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('con_terraza', array('name' => 'con_terraza', 'value' => 't', 'label' => 'con terraza'));
		echo $this->Form->checkbox('aire', array('name' => 'aire', 'value' => 't', 'label' => 'con aire acondicionado'));
		?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('mascotas', array('name' => 'mascotas', 'value' => 't', 'label' => 'mascotas'));
		echo $this->Form->checkbox('demanda_activa', array('name' => 'demanda_activa', 'value' => 't', 'label' => '<b>demanda activa</b>'));
		?>
    </div>
    <div class="col-xs-4 col-sm-2">
		<?php
		echo $this->Form->checkbox('financiacion', array('name' => 'financiacion', 'value' => 't', 'label' => 'necesita financiaci&oacute;n'));
		echo $this->Form->checkbox('inc_bajas', array('name' => 'inc_bajas', 'value' => 't', 'label' => 'encontrar altas y bajas'));
		?>
    </div>
</div>

<hr>
<div class="row">
    <div class="col-xs-2">
		<?php echo $this->Form->select('clasificacion', $clasificaciones, array('name' => 'clasificacion', 'class' => 'form-control')); ?>
    </div>

    <div class="col-xs-6">
		<?php
		echo $this->Form->input('q', array('label' => false, 'div' => false, 'class' => 'form-control no-prevent',
										   'name' => 'q', 'id' => 'search_q','placeholder' => 'población, provincia, nombre, teléfono, agente...'));
		?>
    </div>
    <div class="col-xs-2">
		<?php
		echo $this->Form->button('<i class="glyphicon glyphicon-remove-circle"></i> nueva b&uacute;squeda',
				['id' => 'busqueda-clear', 'type' => 'reset', 'class' => 'btn btn-default btn-sm', 'div' => false, 'escape' => false, 'style' => 'width:100%']);
		?>
    </div>
    <div class="col-xs-2">
		<?php
		echo $this->Form->submit('<i class="glyphicon glyphicon-search"></i> buscar',
				['class' => 'btn btn-primary btn-sm', 'div' => false, 'escape' => false, 'style' => 'width:100%']);
		?>
    </div>

</div>
<?php echo $this->Form->end(); ?>
<hr>
<br>
<table class="table table-striped vertical-align-middle" id="listado">
    <thead>
    <?php echo $this->Html->tableHeaders(array(
      '<a href="#referencia">Ref.</a>',
      '<a href="#nombre_contacto">Nombre</a>',
      '<a href="#email_contacto">Email</a>',
      'Precio&nbsp;max.',
      '<a href="#telefono1_contacto">Teléfonos</a>',
      '<a href="#whatsapp1">Whatsapp</a>',
      '<a href="#provincia">Provincia</a>',
      '<a href="#poblacion">Poblaci&oacute;n</a>',
      '<a href="#clasificacion_demandante_id">Clasificación</a>',
	    'Inmueble',
	    'V/A',
	  'Activa',
      '<a href="#created">Creado</a>', '')); ?>
    </thead>
    <tbody>
    <?php
    foreach ($info as $item) {

      $icons = '';
        if ($profile['is_central'] || $profile['is_agencia'] || ($profile['is_agente'] && $agente['Agente']['id'] == $item['Agente']['id'])) {
                $icons .= $this->Html->link('<i class="glyphicon glyphicon-edit"></i> editar', 'edit/' . $item['Demandante']['id'], array('escape' => false));
        }
      $link = 'view/' . $item['Demandante']['id'];
      $baja = (!empty($item['Demandante']['fecha_baja'])) ? ' baja' : '';

      $clasificacion = '';
      switch ($item['Demandante']['clasificacion_demandante_id']) {
        case '01':
          $clasificacion = 'corto plazo';
          break;
        case '02':
          $clasificacion = 'medio plazo';
          break;
        case '03':
          $clasificacion = 'largo plazo';
          break;
      }

      $tipoInmueble = '';
      switch ($item['Demanda']['tipo']) {
        case '01':
          $tipoInmueble = 'piso';
          break;
        case '02':
          $tipoInmueble = 'chalet/casa';
          break;
        case '03':
          $tipoInmueble = 'local';
          break;
        case '04':
          $tipoInmueble = 'oficina';
          break;
        case '05':
          $tipoInmueble = 'garaje';
          break;
        case '06':
          $tipoInmueble = 'terreno';
          break;
        case '07':
          $tipoInmueble = 'nave industrial';
          break;
        case '08':
          $tipoInmueble = 'propiedad';
          break;
      }

    // Comprobart si la demanda es activa
          $activa = '';
          if ( $item['Demanda']['data_polygons'] <> ''
                   && $item['Demanda']['tipo'] <> ''
                   && $item['Demanda']['operacion'] <> ''
                   && ($item['Demanda']['habitaciones'] <> '' || $item['Demanda']['tipo'] == '05' || $item['Demanda']['tipo'] == '06')
                   && ($item['Demanda']['banos'] <> '' || $item['Demanda']['tipo'] == '05' || $item['Demanda']['tipo'] == '06')
                   && $item['Demanda']['precio'] <> '' ) {

                  $activa = '<i class="glyphicon glyphicon-ok" style="color:green"></i>';
          }

	echo $this->Html->tableCells(array(
        $this->Html->link($item['Demandante']['referencia'], $link, array('escape' => false)),
        $this->Html->link($item['Demandante']['nombre_contacto'], $link, array('escape' => false)),
            $this->Html->link($item['Demandante']['email_contacto'], $link, array('escape' => false)),
		(!empty($item['Demanda']['precio']) ? number_format($item['Demanda']['precio'], 0, ',', ' ') . ' &euro;' : ''),
        $this->Html->link($item['Demandante']['telefono1_contacto'], $link, array('escape' => false)),
        $this->Html->link($item['Demandante']['whatsapp1'], $link, array('escape' => false)),
        $this->Html->link($item['Demandante']['provincia'], $link, array('escape' => false)),
	      $this->Html->link($item['Demandante']['poblacion'], $link, array('escape' => false)),

          ((!empty($clasificacion)) ? $this->Html->link($clasificacion, $link, array('escape' => false)) : ''),
          ((!empty($tipoInmueble)) ? $this->Html->link($tipoInmueble, $link, array('escape' => false)) : ''),

	      ((isset($item['Demanda']['operacion'])) ?
		      $this->Html->link($item['Demanda']['operacion'] . '.', $link, array('escape' => false)) : ''),

		[$activa, ['class' => 'text-center'] ],

        array($this->Html->link(substr($item['Demandante']['created'], 0, 10), $link, array('escape' => false)), array('class' => 'nowrap')),
        array($icons, array('class' => 'nowrap'))), array('class' => "odd$baja"), array('class' => "even$baja"));
    }
    ?>
    </tbody>
</table>
<div class="text-center">
    <ul class="pagination">
    <?php
    $this->Paginator->options(array('url' => $this->passedArgs));
    echo $this->Paginator->numbers();
    ?>
    </ul>
</div>
