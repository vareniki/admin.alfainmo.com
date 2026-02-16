<?php

// app/View/Inmuebles/add.ctp
$this->extend('/Common/view1');

$edit = (isset($info['Propietario']));

$title = 'Modificar propietario ' . $info['Inmueble']['referencia'] . ' - ' . $info['Propietario']['nombre_contacto'];
$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('propietarios_left');
$this->end();

$this->start('header');
?>
<script type="text/javascript">
    $(document).ready(function () {

        $("#eventsForm").ajaxSubmit({target: "#eventsForm_results"});
        $("#addForm").validate({
            errorClass: 'text-danger',
            errorPlacement: function (error, element) {
                error.appendTo(element.closest('div'));
            }
        });

		$("#PropietarioBaseLegitimacion").on("change", function() {
			if ($(this).val() != '') {
				$("#PropietarioProteccionDatos").prop("checked", "checked");
			} else {
				$("#PropietarioProteccionDatos").prop("checked", "");
			}
		});

	});
</script>
	<script>
		// Esperar a que el DOM esté completamente cargado
		document.addEventListener('DOMContentLoaded', function() {
			// Teléfonos
			let phoneInputs = document.querySelectorAll('.telefono');

			phoneInputs.forEach(function(input) {

				let phoneNumber = input.value.replace(/\D+/g, ''); // Elimina caracteres no numéricos
				if (phoneNumber.length === 9) { // Ajusta según el largo esperado
					input.value = `${phoneNumber.substring(0, 3)} ${phoneNumber.substring(3, 6)} ${phoneNumber.substring(6, 9)}`;
				}

				input.addEventListener('blur', function() {
					let phoneNumber = this.value.replace(/\D+/g, ''); // Elimina caracteres no numéricos
					if (phoneNumber.length === 9) { // Ajusta según el largo esperado
						this.value = `${phoneNumber.substring(0, 3)} ${phoneNumber.substring(3, 6)} ${phoneNumber.substring(6, 9)}`;
					}
				});

				input.addEventListener('focus', function() {
					this.value = this.value.replace(/\D+/g, ''); // Elimina caracteres no numéricos
				});
			});

		});
	</script>
<?php
$this->end();

echo $this->Form->create(false, array('id' => 'editForm', 'url' => 'edit', 'class' => 'form-horizontal aviso', 'enctype' => 'multipart/form-data'));
?>
<div id="save-buttons" class="text-right">
	<?php

        echo $this->Html->link( '<i class="glyphicon glyphicon-pencil"></i> agendar tarea',
                '/agenda/add/propietario_id/' . $info['Propietario']['id'], [ 'escape' => false, 'class'  => 'btn btn-sm btn-default']) . "\n";
	echo '&nbsp;&nbsp;&nbsp;';
	echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver al listado', '/propietarios/index',
					['class' => 'btn btn-default btn-sm', 'escape' => false]) . "&nbsp;";
	echo $this->Form->submit('grabar', array('class' => 'btn btn-sm btn-primary', 'div' => false));
	?>
</div>
<hr>
<div class="tabbable">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab">Informaci&oacute;n</a></li>
		<?php if ($edit) { ?>
			<li><a href="#tab2" data-toggle="tab">Documentos</a></li>
		<?php } ?>
        <li><a href="#tab3" data-toggle="tab">Seguimiento</a></li>
    </ul>
    <div class="tab-content">
        <div id="tab1" class="tab-pane active">
      <?php
      echo $this->Form->hidden('Propietario.id');
      echo $this->Form->hidden('Contacto.id');
      echo $this->Form->hidden('Propietario.agencia_id', array('value' => $agencia['Agencia']['id']));

      echo $this->App->horizontalInput('Inmueble.referencia', 'Referencia inmueble:', array('readonly' => 'readonly'));
	  ?>
			<div class="form-group">
				<div class="col-xs-5 col-lg-4 col-sm-4" style="text-align: right;">
					<div class="checkbox">
						<?php
						echo $this->Form->checkbox('Propietario.proteccion_datos',
							['value' => 't', 'label' => '<b>protecci&oacute;n datos propietario</b>. <a data-toggle="collapse" href="#collapseExample" aria-expanded="false" aria-controls="collapseExample">+ INFO</a>']);
						?>
						<div class="collapse" id="collapseExample">
							<div class="well">
								La Normativa de Protección de Datos establece que el registro (tratamiento) de datos del propietario,
								debe estar expresamente autorizado. Marcar esta opción en caso de disponer de dicha autorización.
							</div>
						</div>
					</div>

				</div>
				<div class="controls col-xs-4 col-lg-4 col-sm-4" style="display: flex;">
					<p style="padding: 10px 20px 0 0;">Base&nbsp;de&nbsp;legitimación:</p>
					<?php echo $this->Form->select('Propietario.base_legitimacion', $basesLegitimacion, array('class' => 'form-control')); ?>
				</div>

			</div>

			<div class="form-group">
				<label class="control-label col-xs-5 col-lg-4 col-sm-4">Adjuntar documentos:</label>
				<div class="controls col-xs-3 col-lg-4 col-sm-4">
					<div class="input-group">
						<input type="file" id="Documentos" name="documentos[]" multiple="true" class="form-control" value="Enviar" accept="">
					</div>
				</div>

			</div>
			<?php
      echo $this->App->horizontalInput('Propietario.nombre_contacto', 'Propietario/s:', array('maxlength' => 50));
      echo $this->App->horizontalInput('Propietario.email_contacto', 'EMail:', array('type' => 'email', 'maxlength' => 50));
      echo $this->App->horizontalInput('Propietario.telefono1_contacto', '<span>[*]</span> Teléfono principal:', array('class' => 'telefono', 'maxlength' => 15, 'required' => 'required'));
      echo $this->App->horizontalInput('Propietario.telefono2_contacto', 'Teléfono 2:', array('class' => 'telefono', 'maxlength' => 15));
      echo $this->App->horizontalInput('Propietario.whatsapp1', 'WhatsApp 1:',
				['maxlength' => 15, 'placeholder' => 'Número de WhatsApp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']);
        echo $this->App->horizontalInput('Propietario.whatsapp2', 'WhatsApp 2:',
				['maxlength' => 15, 'placeholder' => 'Número de WhatsApp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']);
      echo $this->App->horizontalInput('Propietario.dni', 'DNI:', array('maxlength' => 15));

      echo $this->App->horizontalSelect('Propietario.pais_id', '<span>[*]</span>Pa&iacute;s:', $paises);
      echo $this->App->horizontalInput('Propietario.codigo_postal', 'Código postal:', array('maxlength' => 10));
      echo $this->App->horizontalInput('Propietario.poblacion', 'Población:', array('maxlength' => 50));
      echo $this->App->horizontalInput('Propietario.provincia', 'Provincia:', array('maxlength' => 30));
      echo $this->App->horizontalInput('Propietario.direccion', 'Calle:', array('maxlength' => 100));

      echo $this->App->horizontalTextarea('Propietario.observaciones', 'Observaciones:', array('rows' => 6));

      echo '<h3 class="section">Datos de contacto</h3>';
      echo $this->App->horizontalInput('Contacto.nombre_contacto', 'Contacto:', array('maxlength' => 50));
      echo $this->App->horizontalInput('Contacto.telefono1_contacto', 'Teléfono principal:', array('maxlength' => 15));
      echo $this->App->horizontalInput('Contacto.telefono2_contacto', 'Teléfono 2:', array('maxlength' => 30));
      echo $this->App->horizontalInput('Contacto.email_contacto', 'EMail:', array('maxlength' => 50));

      echo $this->App->horizontalTextarea('Propietario.direccion_completa', 'Direcci&oacute;n completa:', array('rows' => 6));

      echo $this->App->horizontalSelect('Contacto.horario_contacto_id', 'Horario de contacto:', $horariosContacto, array('size' => 7));
      echo $this->App->horizontalTextarea('Contacto.observaciones', 'Observaciones:', array('rows' => 3));
      ?>
        </div>

		<?php if ($edit) { ?>
			<div id="tab2" class="tab-pane form-horizontal">
				<div class="doc-gallery-panel">
					<ul class="doc-gallery">
						<?php
						foreach ($info['Documento'] as $doc):
							$doc['url'] = $this->Html->assetUrl('/noauth/documentPropietario/' . $doc['id'] . '/' . $doc['propietario_id']);
							?>
							<li class="panel" data-itemid="<?php echo $doc['id'] ?>">
								<div class="input-group">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-default deldoc"><i class="glyphicon glyphicon-remove text-danger"></i></button>
                                </span>
									<input type="text" name="nombre" value="<?php echo $doc['descripcion'] ?>" class="form-control name" maxlength="64">
									<span class="input-group-btn">
                                    <a href="<?php echo $doc['url'] ?>" class="btn btn-default"><i class="glyphicon glyphicon-link"></i></a>
                                </span>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php } ?>

        <div id="tab3" class="tab-pane">
            <div id="eventsForm_results"></div>
        </div>
    </div>

</div>
<?php
echo $this->Form->end();
echo $this->Form->create(false, array('id' => 'eventsForm', 'url' => array('action' => 'getEventosPropietario', 'controller' => 'ajax')));
echo $this->Form->hidden('propietario_id', array('name' => 'propietario_id', 'value' => $info['Propietario']['id']));
echo $this->Form->end();
