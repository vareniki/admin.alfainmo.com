<?php

/** @var array $info */
/** @var array $agencia */
/** @var array $agentes */
/** @var array $mediosCaptacion */
/** @var array $tiposInmueble */
/** @var array $subtiposInmueble */
/** @var array $operaciones */
/** @var int $minimoDormitorios */
/** @var int $minimoBannos */
/** @var array $profile */
/** @var array $paises */
/** @var array $clasificaciones */
/** @var array $horariosContacto */

/** @var string $selectedTab */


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
            success: function(data) {
                $.each(data, function(i, obj) {
                    $("#DemandaSubtipo").append('<option value="' + obj.id + '">' + obj.description + '</option>');
                });
            }
        });
    }

    $(document).ready(function() {

        if ($("#DemandanteFechaBaja").val() !== '') {
            $("#DemandanteMotivoBajaId").attr("required", "required");
            $(".labelMotivoBaja").addClass("obligat");
        }

        $("#DemandanteFechaBaja").on("change", function() {
            if ($(this).val() === '') {
                $("#DemandanteMotivoBajaId").removeAttr("required");
                $("#DemandanteMotivoBajaId").val("");
                $(".labelMotivoBaja").removeClass("obligat");
            }
        });

        <?php if ($edit) { ?>

            $("#Documentos").on("click", function() {
                if (!$("#DemandanteProteccionDatos").is(":checked")) {
                    alert("Debe aceptar la cláusula de protección de datos.");
                    return false;
                }
            });

            initGalleryDelDocument('<?php echo $this->Html->assetUrl("/demandantes/delDocumento/") ?>', <?php echo $info['Demandante']['id']; ?>);
            initGalleryChgDocumentTitle('<?php echo $this->Html->assetUrl("/demandantes/updDocumento/") ?>', <?php echo $info['Demandante']['id']; ?>);
        <?php } ?>

        $("#DemandanteTelefono1Contacto, #DemandanteTelefono2Contacto").on("change", function() {

            $.ajax("<?php echo $this->base; ?>/ajax/getDemandantesTelefono/" + $(this).val(), {
                dataType: 'json',
                success: function(data) {
                    if (data.result == 'ko') {
                        alert("Teléfono duplicado con referencia " + data.referencia + ". Demandante: " + data.contacto + ".");
                    }
                }
            });

        });

        $("#editForm").validate({
            errorClass: 'text-danger',
            errorPlacement: function(error, element) {
                error.appendTo(element.closest('div'));
            }
        });

        $("#busqueda-mapBtn").on("click", function() {
            if ($modalMap != undefined) {
                $modalMap.modal();
            }
        });

        $("#busqueda-mapBtn_clear").on("click", function() {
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

        $("#DemandaBusqueda").on("change", function() {
            $("#mapInfo").val("");
            $("#dataPolygons").val($("#dataPolygons_hidden").val());

            if (selectedShape) {
                selectedShape.setMap(null);
                maps_createShapes();
            }
        });

        // Busca los subtipos de inmueble
        $("#DemandaTipo").on("change", function() {
            cargarSubtiposInmueble(this.value);
        });

        $("#crearBaja_btn").on("click", function() {
            $("#DemandanteFechaBaja").val("<?php echo date('Y-m-d H:m:s'); ?>");
            $("#DemandanteMotivoBajaId").attr("required", "required");
            $(".labelMotivoBaja").addClass("obligat");
        });

        $("#eventsForm").ajaxSubmit({
            target: "#eventsForm_results"
        });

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

        $('#myTabs a').click(function(e) {
            var id = $(this).attr('href').substring(1);
            $('#selectedTab').val(id);
        });

        function calcularHipoteca() {
            var ingresos = parseFloat($('#DemandanteIngresosMensuales').val()) || 0;
            var ingresosConyuge = parseFloat($('#DemandanteIngresosConyuge').val()) || 0;
            var cuotaDeudas = parseFloat($('#DemandanteCuotaMensualDeudas').val()) || 0;
            var cuotaHipoteca = parseFloat($('#DemandanteCuotaEstimadaHipoteca').val()) || 0;
            var ahorros = parseFloat($('#DemandanteAhorrosDisponibles').val()) || 0;
            var valorInmueble = parseFloat($('#DemandanteValorInmueble').val()) || 0;
            var tasacionEstimada = parseFloat($('#DemandanteTasacionEstimada').val()) || 0;

            var totalIngresos = ingresos + ingresosConyuge;
            var totalDeudasCuotas = cuotaDeudas + cuotaHipoteca;
            var ratioEndeudamiento = totalIngresos > 0 ? (totalDeudasCuotas / totalIngresos) * 100 : 0;
            if (ratioEndeudamiento < 0) ratioEndeudamiento = 0;

            var porcentajeTasacion = valorInmueble > 0 ? (((valorInmueble * 1.10) - ahorros) * 100) / valorInmueble : 0;
            if (porcentajeTasacion < 0) porcentajeTasacion = 0;
            if (porcentajeTasacion > 100) porcentajeTasacion = 100;

            var porcentajeTasacionEstimada = tasacionEstimada > 0 ? ((valorInmueble * 1.10) - ahorros) * 100 / tasacionEstimada : 0;
            if (porcentajeTasacionEstimada < 0) porcentajeTasacionEstimada = 0;
            if (porcentajeTasacionEstimada > 100) porcentajeTasacionEstimada = 100;

            function formatNumber(num) {
                return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            $('#ratioEndeudamientoValor').text(formatNumber(ratioEndeudamiento) + '%');
            $('#ratioDeudas').text(formatNumber(cuotaDeudas));
            $('#ratioHipoteca').text(formatNumber(cuotaHipoteca));
            $('#ratioIngresos').text(formatNumber(ingresos));
            $('#ratioConyuge').text(formatNumber(ingresosConyuge));

            var resultadoRatioEndeudamiento = $('#resultadoRatioEndeudamiento');
            if (ratioEndeudamiento < 35) {
                resultadoRatioEndeudamiento.css('border-color', 'green').css('background-color', '#e8f5e9');
                $('#ratioEndeudamientoValor').css('color', 'green');
            } else if (ratioEndeudamiento >= 35 && ratioEndeudamiento < 45) {
                resultadoRatioEndeudamiento.css('border-color', 'orange').css('background-color', '#fff3e0');
                $('#ratioEndeudamientoValor').css('color', 'orange');
            } else {
                resultadoRatioEndeudamiento.css('border-color', 'red').css('background-color', '#ffebee');
                $('#ratioEndeudamientoValor').css('color', 'red');
            }

            $('#porcentajeTasacionValor').text(formatNumber(porcentajeTasacion) + '%');
            $('#tasacionAhorros').text(formatNumber(ahorros));
            $('#tasacionValor').text(formatNumber(valorInmueble));
            var valorInmuebleMas10 = valorInmueble * 1.10;
            var formulaText = '(((' + formatNumber(valorInmueble) + ' × 1.10) - ' + formatNumber(ahorros) + ') × 100) / ' + formatNumber(valorInmueble);
            $('#resultadoPorcentajeTasacion').find('.formula-text').text(formulaText);

            $('#porcentajeTasacionEstimadaValor').text(formatNumber(porcentajeTasacionEstimada) + '%');
            var formulaTextEstimada = '(((' + formatNumber(valorInmueble) + ' × 1.10) - ' + formatNumber(ahorros) + ') × 100) / ' + formatNumber(tasacionEstimada);
            $('#resultadoTasacionEstimada').find('.formula-text').text(formulaTextEstimada);

            var resultadoTasacionEstimada = $('#resultadoTasacionEstimada');
            if (porcentajeTasacionEstimada < 80) {
                resultadoTasacionEstimada.css('border-color', 'green').css('background-color', '#e8f5e9');
                $('#porcentajeTasacionEstimadaValor').css('color', 'green');
            } else if (porcentajeTasacionEstimada >= 81 && porcentajeTasacionEstimada <= 90) {
                resultadoTasacionEstimada.css('border-color', 'orange').css('background-color', '#fff3e0');
                $('#porcentajeTasacionEstimadaValor').css('color', 'orange');
            } else {
                resultadoTasacionEstimada.css('border-color', 'red').css('background-color', '#ffebee');
                $('#porcentajeTasacionEstimadaValor').css('color', 'red');
            }

            var resultadoTasacion = $('#resultadoPorcentajeTasacion');
            if (porcentajeTasacion >= 80) {
                resultadoTasacion.css('border-color', 'green').css('background-color', '#e8f5e9');
                $('#porcentajeTasacionValor').css('color', 'green');
            } else {
                resultadoTasacion.css('border-color', 'orange').css('background-color', '#fff3e0');
                $('#porcentajeTasacionValor').css('color', 'orange');
            }

            if (ratioEndeudamiento > 35 || porcentajeTasacion < 80) {
                resultadoTasacion.css('border-color', 'green').css('background-color', '#e8f5e9');
                $('#porcentajeTasacionValor').css('color', 'green');
            } else {
                resultadoTasacion.css('border-color', 'orange').css('background-color', '#fff3e0');
                $('#porcentajeTasacionValor').css('color', 'orange');
            }

            if (ratioEndeudamiento > 35 && porcentajeTasacion > 80) {
                $('#alertaAlfaCredit').show();
                $('#alertaAlfaHipotecas').hide();
            } else if (ratioEndeudamiento < 35 && porcentajeTasacion < 80) {
                $('#alertaAlfaCredit').hide();
                $('#alertaAlfaHipotecas').show();
            } else {
                $('#alertaAlfaCredit').hide();
                $('#alertaAlfaHipotecas').hide();
            }
        }

        $('#DemandanteIngresosMensuales, #DemandanteIngresosConyuge, #DemandanteCuotaMensualDeudas, #DemandanteCuotaEstimadaHipoteca, #DemandanteAhorrosDisponibles, #DemandanteValorInmueble, #DemandanteTasacionEstimada').on('input', calcularHipoteca);

        calcularHipoteca();

    });
</script>

<?php
$this->end();

echo $this->element('common/map_dialog');

echo $this->Form->create(false, ['id' => 'editForm', 'url' => $action, 'class' => 'aviso', 'enctype' => 'multipart/form-data']);
echo $this->Form->hidden('referer');

echo $this->Form->hidden('Demandante.id');
echo $this->Form->hidden('Demandante.agencia_id', ['value' => $agencia['Agencia']['id']]);
echo $this->Form->hidden('Demandante.numero_agencia', ['value' => $agencia['Agencia']['numero_agencia']]);
echo $this->Form->hidden('Demanda.data_polygons', ['id' => 'dataPolygons']);
?>
<input type='hidden' name='selectedTab' id='selectedTab' value='<?php echo $selectedTab ?>'>
<div id="save-buttons" class="text-right">
    <?php
    if ($edit):
        echo $this->Html->link('<i class="glyphicon glyphicon-pencil"></i> agendar tarea', '/agenda/add/demandante_id/' . $info['Demandante']['id'], ['escape' => false, 'class' => 'btn btn-sm btn-default']) . "\n";
        echo '&nbsp;&nbsp;&nbsp;';
    endif;
    echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver al listado', '/demandantes/index', ['class' => 'btn btn-default btn-sm', 'escape' => false]) . "&nbsp;";
    ?>
    <?php echo $this->Form->submit('grabar', ['class' => 'btn btn-sm btn-primary', 'div' => false]); ?>
</div>
<hr>

<ul id="myTabs" class="nav nav-tabs">
    <li<?php echo ($selectedTab == 'tab1') ? ' class="active"' : '' ?>><a href="#tab1" data-toggle="tab">Principal</a></li>
        <?php if ($edit) { ?>
            <li<?php echo ($selectedTab == 'tab2') ? ' class="active"' : '' ?>><a href="#tab2" data-toggle="tab">Documentos</a></li>
                <li<?php echo ($selectedTab == 'tab3') ? ' class="active"' : '' ?>><a href="#tab3" data-toggle="tab">Capacidad Económica</a></li>
                <?php } ?>
                <li<?php echo ($selectedTab == 'tab4') ? ' class="active"' : '' ?>><a href="#tab4" data-toggle="tab">Seguimiento</a></li>
</ul>
<div class="tab-content">
    <div id="tab1" class="form-horizontal tab-pane<?php echo ($selectedTab == 'tab1') ? ' active' : '' ?>">

        <?php
        if ($edit) {
            echo $this->App->horizontalInput('Demandante.referencia', 'Referencia:', ['readonly' => 'readonly']);
        }

        if ($profile['is_central'] || $profile['is_agencia'] || $profile['is_coordinador']) {
            echo $this->App->horizontalSelect('Demandante.agente_id', '<span>[*]</span> Agente:', ['' => '(seleccionar agente)'] + $agentes, ['required' => 'required']);
            echo '<br>';
        } else if (!empty($agente)) {
            echo $this->Form->hidden('Demandante.agente_id', ['value' => $agente['Agente']['id']]);
        }

        echo $this->App->horizontalSelect('Demandante.medio_captacion_id', 'Medio de captación:', $mediosCaptacion, ['size' => 11]);
        ?>
        <div class="form-group">
            <div class="col-xs-5 col-lg-4 col-sm-4" style="text-align: right;">
                <div class="checkbox">
                    <?php
                    echo $this->Form->checkbox(
                        'Demandante.proteccion_datos',
                        ['value' => 't', 'label' => '<b>protecci&oacute;n datos cliente</b>. <a data-toggle="collapse" href="#collapseExample" aria-expanded="false" aria-controls="collapseExample">+ INFO</a>']
                    );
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
                <?php echo $this->Form->select('Demandante.base_legitimacion', $basesLegitimacion, ['class' => 'form-control']); ?>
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
        echo $this->App->horizontalInput('Demandante.nombre_contacto', '<span>[*]</span> Nombre:', ['maxlength' => 50, 'required' => 'required']);
        echo $this->App->horizontalInput('Demandante.email_contacto', 'EMail:', ['type' => 'email', 'maxlength' => 50]);
        echo $this->App->horizontalInput(
            'Demandante.telefono1_contacto',
            '<span>[*]</span> Teléfono principal:',
            ['maxlength' => 15, 'class' => 'telefono', 'required' => 'required', 'placeholder' => 'Número de teléfono con 9 dígitos, sin espacios, guiones o puntos']
        );
        echo $this->App->horizontalInput(
            'Demandante.telefono2_contacto',
            'Teléfono 2:',
            ['maxlength' => 15, 'class' => 'telefono', 'placeholder' => 'Número de teléfono con 9 dígitos, sin espacios, guiones o puntos']
        );
        echo $this->App->horizontalInput(
            'Demandante.whatsapp1',
            'WhatsApp 1:',
            ['maxlength' => 15, 'placeholder' => 'Número de Whatsapp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']
        );
        echo $this->App->horizontalInput(
            'Demandante.whatsapp2',
            'WhatsApp 2:',
            ['maxlength' => 15, 'placeholder' => 'Número de Whatsapp en formato internacional (ej. +34666123456), sin espacios, guiones o puntos']
        );
        echo $this->App->horizontalInput('Demandante.dni', 'DNI:', ['maxlength' => 12]);

        echo $this->App->horizontalSelect('Demandante.pais_id', 'Pa&iacute;s:', $paises);

        echo $this->App->horizontalInput('Demandante.codigo_postal', 'Código postal:', ['maxlength' => 10]);
        echo $this->App->horizontalInput('Demandante.poblacion', 'Población:', ['maxlength' => 50]);
        echo $this->App->horizontalInput('Demandante.provincia', 'Provincia:', ['maxlength' => 30]);
        echo $this->App->horizontalInput('Demandante.direccion', 'Direcci&oacute;n:', ['maxlength' => 100]);
        echo $this->App->horizontalSelect('Demandante.clasificacion_demandante_id', 'Clasificación:', $clasificaciones, ['size' => 3]);
        echo $this->App->horizontalSelect('Demandante.horario_contacto_id', 'Horario de contacto:', $horariosContacto, ['size' => 7]);
        ?>
        <div class="form-group">
            <label class="control-label col-xs-5 col-lg-4 col-sm-4">Condiciones:</label>
            <div class="controls col-xs-7 col-lg-8 col-sm-8">
                <?php echo $this->Form->checkbox('Demandante.necesita_financiacion', ['value' => 't', 'label' => 'necesita financiaci&oacute;n']); ?>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-xs-5 col-lg-4 col-sm-4">Honorarios comprador:</label>
            <div class="controls col-xs-5 col-lg-6 col-sm-6">
                <?php
                echo $this->Form->input('Demandante.honor_comprador', [
                    'type' => 'number',
                    'min' => 1,
                    'max' => '100000',
                    'class' => 'form-control',
                    'label' => false,
                    'placeholder' => 'escriba una cantidad fija o un porcentaje'
                ]);
                ?>
            </div>
            <div class="controls col-xs-2 col-lg-2 col-sm-2">
                <?php echo $this->Form->select(
                    'Demandante.honor_comprador_unid',
                    ['e' => $moneda, '%' => '%'],
                    ['class' => 'form-control', 'label' => false]
                );
                ?>
            </div>
        </div>
        <?php
        echo $this->App->horizontalInput('Demandante.ref_inmueble', 'Ref. Inmueble:', ['maxlength' => 16]);
        echo $this->App->horizontalTextarea('Demandante.observaciones', 'Observaciones:', ['rows' => 3]);
        if ($edit) {
            echo $this->App->horizontalInput(
                'Demandante.fecha_baja',
                'Baja:',
                ['type' => 'text', 'placeholder' => 'fecha de baja', 'click' => ['text' => 'Baja', 'text' => 'Dar de baja', 'icon' => 'ok', 'id' => 'crearBaja_btn']]
            );
            echo $this->App->horizontalSelect(
                'Demandante.motivo_baja_id',
                'Motivo de baja:',
                $motivosBaja,
                ['size' => 1, 'empty' => true, 'labelClass' => 'labelMotivoBaja']
            );
        }
        if ($demandaActiva) {
            echo '<hr><p class="text-center" style="font-size: 20px; color: green">DEMANDA ACTIVA</p><hr style="padding-bottom:10px">';
        }
        echo $this->App->horizontalInput('Demanda.zona', 'Población/Zona de Búsqueda:', ['maxlength' => 256, 'placeholder' => 'defina la población o zona de búsqueda']);
        ?>
        <p style="color:darkgreen">Rellena los campos de color verde para que se grabe como &quot;Demanda Activa&quot;, y puedan hacerse cruces con propiedades.</p>
        <div class="row">
            <div class="col-xs-8">
                <div class="input-group">
                    <?php
                    echo $this->Form->input('mapInfo', array(
                        'label' => false,
                        'div' => false,
                        'readonly' => 'readonly',
                        'class' => 'form-control no-prevent obligat',
                        'id' => 'mapInfo',
                        'placeholder' => 'defina &aacute;rea de b&uacute;squeda',
                        'escape' => false,
                        'value' => (($mapBtn_disabled) ? '' : 'defina área de búsqueda')
                    ));
                    ?>
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-default<?php echo (($mapBtn_disabled) ? ' disabled' : '') ?>" id="busqueda-mapBtn_clear"><i class="glyphicon glyphicon-remove-circle"></i></button>
                        <button type="button" class="btn btn-default" id="busqueda-mapBtn"><i class="glyphicon glyphicon-map-marker"></i> b&uacute;squeda en mapa</button>
                    </span>
                </div>
            </div>
            <div class="col-xs-4">
                <?php echo $this->Form->input('Demanda.busqueda', [
                    'label' => false,
                    'div' => false,
                    'class' => 'form-control no-prevent',
                    'placeholder' => 'referencia, contacto, tel&eacute;fono...',
                    'escape' => false
                ]);
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 10px">
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo', $tiposInmueble, ['class' => 'form-control obligat']); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.subtipo', $subtiposInmueble, ['class' => 'form-control']); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.operacion', $operaciones, ['class' => 'form-control obligat', 'type' => 'number']); ?>
            </div>
            <?php
            $obligat = ($info['Demanda']['tipo'] != '05' && $info['Demanda']['tipo'] != '06') ? ' obligat' : '';
            ?>
            <div class="col-xs-2 col-sm-1">
                <?php echo $this->Form->select('Demanda.habitaciones', $minimoDormitorios, ['class' => 'form-control' . $obligat, 'label' => false]); ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php echo $this->Form->select('Demanda.banos', $minimoBannos, ['class' => 'form-control' . $obligat, 'label' => false]); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->input('Demanda.precio_min', [
                    'class' => 'form-control',
                    'label' => false,
                    'min' => 0,
                    'max' => '3000000',
                    'maxlength' => 7,
                    'placeholder' => 'precio m&iacute;nimo',
                    'escape' => false
                ]);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->input('Demanda.precio', [
                    'class' => 'form-control obligat',
                    'label' => false,
                    'min' => 0,
                    'max' => '3000000',
                    'maxlength' => 7,
                    'placeholder' => 'precio m&aacute;ximo',
                    'escape' => false
                ]);
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 10px">
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.estado_conservacion', $estadosConservacion, ['class' => 'form-control', 'label' => false]); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.anios', $maximoAnios, ['class' => 'form-control', 'label' => false]); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_garaje', ['value' => 't', 'label' => 'con garaje']);
                ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php
                echo $this->Form->checkbox('Demanda.con_trastero', ['value' => 't', 'label' => 'trastero']);
                ?>
            </div>
            <div class="col-xs-2 col-sm-1">
                <?php
                echo $this->Form->checkbox('Demanda.con_terraza', ['value' => 't', 'label' => 'terraza']);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_ascensor', ['value' => 't', 'label' => 'con ascensor']);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_piscina', ['value' => 't', 'label' => 'piscina']);
                ?>
            </div>
        </div>
        <div class="row" style="margin-top: 5px">

            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo_equipamiento', $tiposEquipamiento, ['class' => 'form-control', 'label' => false]); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php echo $this->Form->select('Demanda.tipo_calefaccion', $tiposCalefaccion, ['class' => 'form-control', 'label' => false]); ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.con_aire', ['value' => 't', 'label' => 'aire acondicionado']);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.no_bajo', ['value' => 't', 'label' => 'no bajo']);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.no_ultimo', ['value' => 't', 'label' => 'no último']);
                ?>
            </div>
            <div class="col-xs-4 col-sm-2">
                <?php
                echo $this->Form->checkbox('Demanda.mascotas', ['value' => 't', 'label' => 'mascotas']);
                ?>
            </div>
        </div>
    </div>
    <?php if ($edit) { ?>
        <div id="tab2" class="tab-pane<?php echo ($selectedTab == 'tab2') ? ' active' : '' ?> form-horizontal">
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
        <div id="tab3" class="tab-pane<?php echo ($selectedTab == 'tab3') ? ' active' : '' ?>">

            <div class="form-horizontal">
                <?php
                echo '<h3 class="section">Ingresos</h3>';
                echo $this->App->horizontalInput('Demandante.ingresos_mensuales', 'Ingresos mensuales:', ['maxlength' => 12]);
                echo $this->App->horizontalInput('Demandante.ingresos_conyuge', 'Ingresos del cónyuge:', ['maxlength' => 12]);
                echo '<h3 class="section">Ahorros / Deudas</h3>';
                echo $this->App->horizontalInput('Demandante.ahorros_disponibles', 'Ahorros disponibles:', ['maxlength' => 12]);
                echo $this->App->horizontalInput('Demandante.cuota_mensual_deudas', 'Cuota mensual deudas:', ['maxlength' => 12]);
                echo '<h3 class="section">Operación Inmobiliaria</h3>';
                echo $this->App->horizontalInput('Demandante.valor_inmueble', 'Valor inmueble:', ['maxlength' => 12]);
                echo $this->App->horizontalInput('Demandante.tasacion_estimada', 'Tasación estimada:', ['maxlength' => 12]);
                echo $this->App->horizontalInput('Demandante.cuota_estimada_hipoteca', 'Cuota estimada hipoteca:', ['maxlength' => 12]);
                ?>
                <div class="calculadora-hipotecaria" style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 5px;">
                    <h4 style="margin-bottom: 15px;">Calculadora Hipotecaria</h4>
                    <div class="row">
                        <div class="col-xs-4">
                            <div id="resultadoRatioEndeudamiento" style="padding: 10px; border: 2px solid #ccc; border-radius: 4px; text-align: center;">
                                <strong>Ratio Endeudamiento:</strong><br>
                                <span id="ratioEndeudamientoValor" style="font-size: 24px;">0%</span>
                                <div style="margin-top: 5px; font-size: 12px; color: #666;">
                                    (<span id="ratioDeudas">0</span> + <span id="ratioHipoteca">0</span>) / (<span id="ratioIngresos">0</span> + <span id="ratioConyuge">0</span>)
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <div id="resultadoPorcentajeTasacion" style="padding: 10px; border: 2px solid #ccc; border-radius: 4px; text-align: center;">
                                <strong>% Financiación:</strong><br>
                                <span id="porcentajeTasacionValor" style="font-size: 24px;">0%</span>
                                <div style="margin-top: 5px; font-size: 12px; color: #666;" class="formula-text">
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-4">
                            <div id="resultadoTasacionEstimada" style="padding: 10px; border: 2px solid #ccc; border-radius: 4px; text-align: center;">
                                <strong>% de Tasación Estimada:</strong><br>
                                <span id="porcentajeTasacionEstimadaValor" style="font-size: 24px;">0%</span>
                                <div style="margin-top: 5px; font-size: 12px; color: #666;" class="formula-text">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="alertaAlfaCredit" style="display: none; margin-top: 15px; padding: 12px; background: #ff9800; color: white; border-radius: 4px; text-align: center;">
                        <strong>⚠ Contactar con Alfa Credit:</strong><br>
                        <a href="mailto:diana@alfacredit.es" style="color: white; text-decoration: underline;">diana@alfacredit.es</a> · 642 23 37 73
                    </div>
                    <div id="alertaAlfaHipotecas" style="display: none; margin-top: 15px; padding: 12px; background: #4caf50; color: white; border-radius: 4px; text-align: center;">
                        <strong>✓ Contactar con Alfa Hipotecas:</strong><br>
                        <a href="https://gerion.alfahipotecas.com/login" target="_blank" style="color: white; text-decoration: underline;">Acceso a Alfa Hipotecas</a>
                    </div>
                </div>
            </div>

        </div>
    <?php } ?>
    <div id="tab4" class="tab-pane<?php echo ($selectedTab == 'tab4') ? ' active' : '' ?>">
        <div id="eventsForm_results"></div>
    </div>
</div>
<?php
echo $this->Form->end();

echo $this->Form->create(false, ['id' => 'eventsForm', 'url' => ['action' => 'getEventosDemandante', 'controller' => 'ajax']]);
echo $this->Form->hidden('demandante_id', ['name' => 'demandante_id', 'value' => $info['Demandante']['id']]);
echo $this->Form->end();
