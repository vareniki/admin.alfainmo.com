<?php
// app/View/Inmuebles/add.ctp
$this->extend('/Common/view1');

$edit = (isset($info['Demandante']));
if ($edit) {
    $title = 'Modificar demandante ' . $info['Demandante']['referencia'] . ' - ' . $info['Demandante']['nombre_contacto'];
    $action = 'edit';
} else {
    $title = "Alta de demandante";
    $action = 'add';
}

if ($edit && $info['Demanda']['data_polygons'] <> '' && $info['Demanda']['tipo'] <> '' && $info['Demanda']['operacion'] <> '' && ($info['Demanda']['habitaciones'] <> '' || $info['Demanda']['tipo'] == '05' || $info['Demanda']['tipo'] == '06') && ($info['Demanda']['banos'] <> '' || $info['Demanda']['tipo'] == '05' || $info['Demanda']['tipo'] == '06') && $info['Demanda']['precio'] <> '') {
    $demandaActiva = true;
} else {
    $demandaActiva = false;
}

$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('demandantes_left');
$this->end();

$mapBtn_disabled = empty($this->request->data['Demanda']['data_polygons']);

$this->start('header');
echo $this->Html->script(['alfainmo.docs.js?ver=1.1.8']);

$moneda = '€';
?>
<style>
    #DemandaPrecio::placeholder {
        color: rgb(29, 172, 41);
    }
</style>
<script type="text/javascript">

    function cargarSubtiposInmueble(tipo) {
        $("#DemandaSubtipo").html('<option value="">-- subtipo --</option>');

        $.ajax("<?php echo $this->base; ?>/ajax/getSubtiposInmueble/" + tipo, {
            dataType: 'json',
            success: function (data) {
                $.each(data, function (i, obj) {
                    $("#DemandaSubtipo").append('<option value="' + obj.id + '">' + obj.description + '</option>');
                });
            }
        });
    }

    $(document).ready(function () {

        if ($("#DemandanteFechaBaja").val() !== '') {
            $("#DemandanteMotivoBajaId").attr("required", "required");
            $(".labelMotivoBaja").addClass("obligat");
        }

        $("#DemandanteFechaBaja").on("change", function () {
            if ($(this).val() === '') {
                $("#DemandanteMotivoBajaId").removeAttr("required");
                $("#DemandanteMotivoBajaId").val("");
                $(".labelMotivoBaja").removeClass("obligat");
            }
        });

<?php if ($edit) { ?>

    $("#Documentos").on("click", function () {
        if (!$("#DemandanteProteccionDatos").is(":checked")) {
            alert("Debe aceptar la cláusula de protección de datos.");
            return false;
        }
    });

    initGalleryDelDocument('<?php echo $this->Html->assetUrl("/demandantes/delDocumento/") ?>', <?php echo $info['Demandante']['id']; ?>);
    initGalleryChgDocumentTitle('<?php echo $this->Html->assetUrl("/demandantes/updDocumento/") ?>', <?php echo $info['Demandante']['id']; ?>);
<?php } ?>

        $("#DemandanteTelefono1Contacto, #DemandanteTelefono2Contacto").on("change", function () {

            $.ajax("<?php echo $this->base; ?>/ajax/getDemandantesTelefono/" + $(this).val(), {
                dataType: 'json',
                success: function (data) {
                    if (data.result == 'ko') {
                        alert("Teléfono duplicado con referencia " + data.referencia + ". Demandante: " + data.contacto + ".");
                    }
                }
            });

        });

        $("#editForm").validate({
            errorClass: 'text-danger',
            errorPlacement: function (error, element) {
                error.appendTo(element.closest('div'));
            }
        });

        $("#busqueda-mapBtn").on("click", function () {
            if ($modalMap != undefined) {
                $modalMap.modal();
            }
        });

        $("#busqueda-mapBtn_clear").on("click", function () {
            if ($(this).hasClass("disabled")) {
                return;
            }
            $("#mapInfo").val("");
            $("#dataPolygons").val("");

            $(this).addClass("disabled");

            if (drawingManager != null && drawingManager.getPrimitives()) {
                drawingManager.clear();
            }
        });

        $("#DemandaBusqueda").on("change", function () {
            $("#mapInfo").val("");
            $("#dataPolygons").val($("#dataPolygons_hidden").val());

            if (selectedShape) {
                selectedShape.setMap(null);
                maps_createShapes();
            }
        });

        // Busca los subtipos de inmueble
        $("#DemandaTipo").on("change", function () {
            cargarSubtiposInmueble(this.value);
        });

        $("#crearBaja_btn").on("click", function () {
            $("#DemandanteFechaBaja").val("<?php echo date('Y-m-d H:m:s'); ?>");
            $("#DemandanteMotivoBajaId").attr("required", "required");
            $(".labelMotivoBaja").addClass("obligat");
        });

        $("#eventsForm").ajaxSubmit({target: "#eventsForm_results"});

		$("#DemandanteBaseLegitimacion").on("change", function() {
			if ($(this).val() != '') {
				$("#DemandanteProteccionDatos").prop("checked", "checked");
			} else {
				$("#DemandanteProteccionDatos").prop("checked", "");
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

echo $this->element('common/map_dialog');

echo $this->Form->create(false, array('id' => 'editForm', 'url' => $action, 'class' => 'aviso', 'enctype' => 'multipart/form-data'));
echo $this->Form->hidden('referer');

echo $this->Form->hidden('Demandante.id');
echo $this->Form->hidden('Demandante.agencia_id', array('value' => $agencia['Agencia']['id']));
echo $this->Form->hidden('Demandante.numero_agencia', array('value' => $agencia['Agencia']['numero_agencia']));
echo $this->Form->hidden('Demanda.data_polygons', array('id' => 'dataPolygons'));
?>
<div id="save-buttons" class="text-right">
<?php
if ($edit):
    echo $this->Html->link('<i class="glyphicon glyphicon-pencil"></i> agendar tarea', '/agenda/add/demandante_id/' . $info['Demandante']['id'], array('escape' => false, 'class' => 'btn btn-sm btn-default')) . "\n";
    echo '&nbsp;&nbsp;&nbsp;';
endif;
echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver al listado', '/demandantes/index', array('class' => 'btn btn-default btn-sm', 'escape' => false)) . "&nbsp;";
?>
    <?php echo $this->Form->submit('grabar', array('class' => 'btn btn-sm btn-primary', 'div' => false)); ?>
</div>
<hr>

<ul id="myTabs" class="nav nav-tabs">
    <li class="active"><a href="#tab1" data-toggle="tab">Principal</a></li>
    <?php if ($edit) { ?>
        <li><a href="#tab2" data-toggle="tab">Documentos</a></li>
<?php } ?>
    <li><a href="#tab3" data-toggle="tab">Seguimiento</a></li>
</ul>
<div class="tab-content">
    <div id="tab1" class="form-horizontal tab-pane active">

    <?php
    if ($edit) {
        echo $this->App->horizontalInput('Demandante.referencia', 'Referencia:', array('readonly' => 'readonly'));
    }

    if ($profile['is_central'] || $profile['is_agencia'] || $profile['is_coordinador']) {
        echo $this->App->horizontalSelect('Demandante.agente_id', '<span>[*]</span> Agente:', array('' => '(seleccionar agente)') + $agentes, array('required' => 'required'));
        echo '<br>';
    } else if (!empty($agente)) {
        echo $this->Form->hidden('Demandante.agente_id', array('value' => $agente['Agente']['id']));
    }

    echo $this->App->horizontalSelect('Demandante.medio_captacion_id', 'Medio de captación:', $mediosCaptacion, array('size' => 11));
	?>
		<div class="form-group">
			<div class="col-xs-5 col-lg-4 col-sm-4" style="text-align: right;">
				<div class="checkbox">
					<?php
					echo $this->Form->checkbox('Demandante.proteccion_datos',
						['value' => 't', 'label' => '<b>protecci&oacute;n datos cliente</b>. <a data-toggle="collapse" href="#collapseExample" aria-expanded="false" aria-controls="collapseExample">+ INFO</a>']);
					?>
					<div class="collapse" id="collapseExample">
						<div class="well">
							La Normativa de Protección de Datos establece que el registro (tratamiento) de datos del cliente,
							debe estar expresamente autorizado. Marcar esta opción en caso de disponer de dicha autorización.
						</div>
					</div>
				</div>

			</div>
			<div class="controls col-xs-4 col-lg-4 col-sm-4" style="display: flex;">
				<p style="padding: 10px 20px 0 0;"><b>Base&nbsp;de&nbsp;legitimación:</b></p>
				<?php echo $this->Form->select('Demandante.base_legitimacion', $basesLegitimacion, array('class' => 'form-control')); ?>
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
    echo $this->App->horizontalInput('Demandante.nombre_contacto', '<span>[*]</span> Nombre:', array('maxlength' => 50, 'required' => 'required'));
    echo $this->App->horizontalInput('Demandante.email_contacto', 'EMail:', array('type' => 'email', 'maxlength' => 50));
    echo $this->App->horizontalInput('Demandante.telefono1_contacto', '<span>[*]</span> Teléfono principal:',
            ['maxlength' => 15, 'class' => 'telefono', 'required' => 'required', 'placeholder' => 'Número de teléfono con 9 dígitos, sin espacios, guiones o puntos']);
    echo $this->App->horizontalInput('Demandante.telefono2_contacto', 'Teléfono 2:',
            ['maxlength' => 15, 'class' => 'telefono', 'placeholder' => 'Número de teléfono con 9 dígitos, sin espacios, guiones o puntos']);
    echo $this->App->horizontalInput('Demandante.whatsapp1', 'WhatsApp 1:',
            ['maxlength' => 15, 'placeholder' => 'Número de Whatsapp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']);
    echo $this->App->horizontalInput('Demandante.whatsapp2', 'WhatsApp 2:',
            ['maxlength' => 15, 'placeholder' => 'Número de Whatsapp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']);
    echo $this->App->horizontalInput('Demandante.dni', 'DNI:', array('maxlength' => 12));

    echo $this->App->horizontalSelect('Demandante.pais_id', 'Pa&iacute;s:', $paises);

    echo $this->App->horizontalInput('Demandante.codigo_postal', 'Código postal:', array('maxlength' => 10));
    echo $this->App->horizontalInput('Demandante.poblacion', 'Población:', array('maxlength' => 50));
    echo $this->App->horizontalInput('Demandante.provincia', 'Provincia:', array('maxlength' => 30));
    echo $this->App->horizontalInput('Demandante.direccion', 'Direcci&oacute;n:', array('maxlength' => 100));
    echo $this->App->horizontalSelect('Demandante.clasificacion_demandante_id', 'Clasificación:', $clasificaciones, array('size' => 3));
    echo $this->App->horizontalSelect('Demandante.horario_contacto_id', 'Horario de contacto:', $horariosContacto, array('size' => 7));
    ?>
        <div class="form-group">
            <label class="control-label col-xs-5 col-lg-4 col-sm-4">Condiciones:</label>
            <div class="controls col-xs-7 col-lg-8 col-sm-8">
        <?php echo $this->Form->checkbox('Demandante.necesita_financiacion', array('value' => 't', 'label' => 'necesita financiaci&oacute;n')); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-xs-5 col-lg-4 col-sm-4">Honorarios comprador:</label>
            <div class="controls col-xs-5 col-lg-6 col-sm-6">
                <?php
                echo $this->Form->input('Demandante.honor_comprador', array(
                    'type' => 'number', 'min' => 1, 'max' => '100000', 'class' => 'form-control', 'label' => false,
                    'placeholder' => 'escriba una cantidad fija o un porcentaje'));
                ?>
            </div>
            <div class="controls col-xs-2 col-lg-2 col-sm-2">
                <?php echo $this->Form->select('Demandante.honor_comprador_unid',
                        ['e' => $moneda, '%' => '%'], array('class' => 'form-control', 'label' => false));
                ?>
            </div>
        </div>
                <?php
                echo $this->App->horizontalInput('Demandante.ref_inmueble', 'Ref. Inmueble:', array('maxlength' => 16));
                echo $this->App->horizontalTextarea('Demandante.observaciones', 'Observaciones:', array('rows' => 3));
                if ($edit) {
                    echo $this->App->horizontalInput('Demandante.fecha_baja', 'Baja:',
                            array('type' => 'text', 'placeholder' => 'fecha de baja', 'click' => array('text' => 'Baja', 'text' => 'Dar de baja', 'icon' => 'ok', 'id' => 'crearBaja_btn')));
                    echo $this->App->horizontalSelect('Demandante.motivo_baja_id', 'Motivo de baja:',
                            $motivosBaja, ['size' => 1, 'empty' => true, 'labelClass' => 'labelMotivoBaja']);
}
if ($demandaActiva) {
    echo '<hr><p class="text-center" style="font-size: 20px; color: green">DEMANDA ACTIVA</p><hr style="padding-bottom:10px">';
}
echo $this->App->horizontalInput('Demanda.zona', 'Población/Zona de Búsqueda:', array('maxlength' => 256, 'placeholder' => 'defina la población o zona de búsqueda'));
?>
        <p style="color:darkgreen">Rellena los campos de color verde para que se grabe como &quot;Demanda Activa&quot;, y puedan hacerse cruces con propiedades.</p>
        <div class="row">
            <div class="col-xs-8">
                <div class="input-group">
<?php
echo $this->Form->input('mapInfo', array('label' => false, 'div' => false,
    'readonly' => 'readonly', 'class' => 'form-control no-prevent obligat', 'id' => 'mapInfo',
    'placeholder' => 'defina &aacute;rea de b&uacute;squeda', 'escape' => false, 'value' => (($mapBtn_disabled) ? '' : 'defina área de búsqueda')));
?>
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default<?php echo (($mapBtn_disabled) ? ' disabled' : '') ?>" id="busqueda-mapBtn_clear"><i	class="glyphicon glyphicon-remove-circle"></i></button>
                        <button type="button" class="btn btn-default" id="busqueda-mapBtn"><i class="glyphicon glyphicon-map-marker"></i> b&uacute;squeda en mapa</button>
                    </span>
                </div>
            </div>
            <div class="col-xs-4">
                <?php echo $this->Form->input('Demanda.busqueda', array('label' => false, 'div' => false,
                    'class' => 'form-control no-prevent', 'placeholder' => 'referencia, contacto, tel&eacute;fono...', 'escape' => false));
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 10px">
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo', $tiposInmueble, array('class' => 'form-control obligat')); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.subtipo', $subtiposInmueble, array('class' => 'form-control')); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.operacion', $operaciones, array('class' => 'form-control obligat', 'type' => 'number')); ?>
            </div>
            <?php
            $obligat = ($info['Demanda']['tipo'] != '05' && $info['Demanda']['tipo'] != '06') ? ' obligat' : '';
            ?>
            <div class="col-xs-2 col-sm-1">
                <?php echo $this->Form->select('Demanda.habitaciones', $minimoDormitorios, array('class' => 'form-control' . $obligat, 'label' => false)); ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php echo $this->Form->select('Demanda.banos', $minimoBannos, array('class' => 'form-control' . $obligat, 'label' => false)); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->input('Demanda.precio_min', array('class' => 'form-control', 'label' => false,
                    'min' => 0, 'max' => '3000000', 'maxlength' => 7, 'placeholder' => 'precio m&iacute;nimo', 'escape' => false));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->input('Demanda.precio', array('class' => 'form-control obligat', 'label' => false,
                    'min' => 0, 'max' => '3000000', 'maxlength' => 7, 'placeholder' => 'precio m&aacute;ximo', 'escape' => false));
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 10px">
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.estado_conservacion', $estadosConservacion, array('class' => 'form-control', 'label' => false)); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.anios', $maximoAnios, array('class' => 'form-control', 'label' => false)); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_garaje', array('value' => 't', 'label' => 'con garaje'));
                ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php
                echo $this->Form->checkbox('Demanda.con_trastero', array('value' => 't', 'label' => 'trastero'));
                ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php
                echo $this->Form->checkbox('Demanda.con_terraza', array('value' => 't', 'label' => 'terraza'));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_ascensor', array('value' => 't', 'label' => 'con ascensor'));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_piscina', array('value' => 't', 'label' => 'piscina'));
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 5px">

            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo_equipamiento', $tiposEquipamiento, array('class' => 'form-control', 'label' => false)); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo_calefaccion', $tiposCalefaccion, array('class' => 'form-control', 'label' => false)); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_aire', array('value' => 't', 'label' => 'aire acondicionado'));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.no_bajo', array('value' => 't', 'label' => 'no bajo'));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.no_ultimo', array('value' => 't', 'label' => 'no último'));
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.mascotas', array('value' => 't', 'label' => 'mascotas'));
                ?>
            </div>
        </div>
    </div>
<?php if ($edit) { ?>
        <div id="tab2" class="tab-pane form-horizontal">
            <div class="doc-gallery-panel">
                <ul class="doc-gallery">
                    <?php
                    foreach ($info['Documento'] as $doc):
                        $doc['url'] = $this->Html->assetUrl('/noauth/documentDemandante/' . $doc['id'] . '/' . $doc['demandante_id']);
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
<?php
echo $this->Form->end();

echo $this->Form->create(false, array('id' => 'eventsForm', 'url' => array('action' => 'getEventosDemandante', 'controller' => 'ajax')));
echo $this->Form->hidden('demandante_id', array('name' => 'demandante_id', 'value' => $info['Demandante']['id']));
echo $this->Form->end();
