<?php

// app/View/Inmuebles/edit.ctp
$this->extend('/Common/view2');

$title = 'Modificar referencia ' . $info['Inmueble']['referencia']  . ' - ' . $info['TipoInmueble']['description'];
$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('inmuebles_left');
echo $this->element('inmuebles/common_view_left');
$this->end();
$isConsultor = $profile['is_consultor'];

$this->start('header');
echo $this->Html->css(['//code.jquery.com/ui/1.13.1/themes/base/jquery-ui.min.css'], null, ['inline' => false]);
echo $this->Html->script(['//code.jquery.com/ui/1.13.1/jquery-ui.min.js',
		'//cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js', 'alfainmo.ajax.js?ver=1.1.0', 'alfainmo.docs.js?ver=1.1.9']);
?>
<script type="text/javascript">

    var eventsLoaded = false;
    var demandasLoaded = false;

    function ayudaDescripcion() {
        <?php if ($info['Inmueble']['es_alquiler'] == 't') { ?>
           alert('Se recomienda resaltar este texto: "ESTA OFICINA CUMPLE CON LA NORMATIVA VIGENTE EN MATERIA DE ARRENDAMIENTOS. TRATO DIRECTO CON LA PROPIEDAD, TOTAL TRANSPARENCIA. Además se deberá aporta información para que los portales inmobiliarios posicionen correctamente el inmueble. Datos como el tipo de inmueble, habitaciones, zona, municipio, colegios, metro, autobús, centros comerciales, centros de ocio, farmacia, biblioteca… son palabras claves utilizadas por los portales."');
        <?php } else { ?>
           alert('Se recomienda resaltar este texto: "TRATO DIRECTO CON LA PROPIEDAD, TOTAL TRANSPARENCIA. NO COBRAMOS HONORARIOS AL COMPRADOR o NO INCLUIDO X% DE HONORARIOS+21%IVA EN EL PRECIO. Además se deberá aporta información para que los portales inmobiliarios posicionen correctamente el inmueble. Datos como el tipo de inmueble, habitaciones, zona, municipio, colegios, metro, autobús, centros comerciales, centros de ocio, farmacia, biblioteca… son palabras claves utilizadas por los portales."');
        <?php } ?>

    }

	function ayudaProductoBancario() {
		alert('Marcar esta opción si este inmueble pertenece a una cartera de inmuebles bancarios, como SOLVIA, UCI, HAYA, SERVIHABITAT, o una comercialización conjunta a través de un promotor sin exclusividad en la venta.');
	}

    function alertaRentabilidad() {
        alert('Esta opción se utiliza para propiedades que tengan activo un alquiler, garantizando una rentabilidad al nuevo comprador. Incluir en descripción completa,  el detalle del alquiler, importe, duración, % rentabilidad respecto al precio de compra.');
    }

    function numberWithPoints(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function mostrarPrecios() {
        $("div[class*=InmuebleEs]").hide();
        var visibles = "";
        if ($("#InmuebleEsVenta").is(":checked"))
            visibles += ",.InmuebleEsVenta";
        if ($("#InmuebleEsAlquiler").is(":checked"))
            visibles += ",.InmuebleEsAlquiler";
        if ($("#InmuebleEsTraspaso").is(":checked"))
            visibles += ",.InmuebleEsTraspaso";
        if ($("#InmuebleEsOpcionCompra").is(":checked"))
            visibles += ",.InmuebleEsOpcionCompra";

		if ($("#InmuebleEsNudaPropiedad").is(":checked"))
			visibles += ",.InmuebleEsNudaPropiedad";
		if ($("#InmuebleEsProindiviso").is(":checked"))
			visibles += ",.InmuebleEsProindiviso";

        if (visibles != "") {
            visibles = visibles.substring(1);
        }
        $(visibles).show();
    }

    function mostrarRefCatastral() {
        if ($("#InmuebleSinRefCatastral").is(":checked")) {
            $(".divReferenciaCat").hide();
            $(".divNoReferenciaCat").show();
        } else {
            $(".divReferenciaCat").show();
            $(".divNoReferenciaCat").hide();
        }
    }

    function mostrarPromocion() {
        if ($("#InmuebleEsPromocion").is(":checked")) {
            $(".divEsPromocion").show();
        } else {
            $(".divEsPromocion").hide();
        }
    }

    function calcularHonorarios() {
        var precioInmueble = parseInt($("#InmueblePrecioVenta").val());
        if (isNaN(precioInmueble) || precioInmueble == 0) {
            precioInmueble = parseInt($("#InmueblePrecioAlquiler").val());
            if (isNaN(precioInmueble) || precioInmueble == 0) {
                precioInmueble = parseInt($("#InmueblePrecioTraspaso").val());
            }
        }
        if (isNaN(precioInmueble)) {
            precioInmueble = 0;
        }

        var honor = $("#InmuebleHonorAgencia").val();
        honor = $.trim(honor);
        if (honor == "") {
            $("#InmueblePrecioPropietario").val("");
            return;
        }

        honor = parseFloat(honor);
        if (isNaN(honor)) {
            honor = 0;
        }

        var unid = $("#InmuebleHonorAgenciaUnid").val();

        var precioProp = 0;
        if (unid != '%') {
            // Euros
            precioProp = numberWithPoints(precioInmueble - honor);
            $("#InmuebleHonorAgencia").attr("max", 999999);

        } else {
            // Porcentaje
            var precioProp = precioInmueble - (precioInmueble * honor / 100);
            precioProp = numberWithPoints(Math.round(precioProp));
            $("#InmuebleHonorAgencia").attr("max", 999);
        }
        $("#InmueblePrecioPropietario").val(precioProp);
    }

    function mostrarInfoBaja() {
        if ($("#InmuebleEstadoInmuebleId").val() == '05') {
            $("#InmuebleInfoBaja").show();
        } else {
            $("#InmuebleInfoBaja").hide();
        }
    }

    function mostrarParticularVende() {
        if ($("#InmuebleTipoContratoId").val() == 'AI' || $("#InmuebleTipoContratoId").val() == 'PV') {
            $("#ParticularPrecioInfo").show();
        } else {
            $("#ParticularPrecioInfo").hide();
        }

        if ($("#InmuebleTipoContratoId").val() == 'PV') {
            $("#HonorariosCompartidosInfo").hide();
        } else {
            $("#HonorariosCompartidosInfo").show();
        }
    }

    function mostrarAvisoVPO() {
        if ($("#PisoEsVpo, #ChaletEsVpo").is(":checked")) {
            $("#MensajeVPO").show();
        } else {
            $("#MensajeVPO").hide();
        }
    }

    $(document).ready(function () {

        $("[rel=popover]").popover({'trigger': 'hover', 'html': true});
        $("#editForm").validate({
            errorClass: 'text-danger',
            errorPlacement: function (error, element) {
                error.appendTo(element.closest('div'));
            }
        });

        mostrarPrecios();
        $("#tipoOperacion").on("click", "input[type=checkbox]", function () {
            mostrarPrecios();
        });

        mostrarRefCatastral();
        $("#InmuebleSinRefCatastral[readonly!=readonly]").on("click", function () {
            mostrarRefCatastral();
        });

        mostrarPromocion();
        $("#InmuebleEsPromocion").on("click", function () {
            mostrarPromocion();
        });

        calcularHonorarios();
        $("#InmuebleHonorAgencia, #InmuebleHonorAgenciaUnid, #InmueblePrecioVenta, #InmueblePrecioAlquiler, #InmueblePrecioTraspaso, #InmueblePrecioParvenca").on("change", function () {
            calcularHonorarios();
        });

        mostrarAvisoVPO();

        $("#InmuebleHonorAgenciaUnid").on("change", function () {
            if (this.value == '%') {
                $("#InmuebleHonorAgencia").attr("max", 999999);
            } else {
                $("#InmuebleHonorAgencia").attr("max", 999);
            }

            $("#editForm").validate();
        });

        mostrarInfoBaja();
        $("#InmuebleEstadoInmuebleId").on("click", function () {
            mostrarInfoBaja();
        });

        mostrarParticularVende();
        $("#InmuebleTipoContratoId").on("click", function () {
            mostrarParticularVende();
        });

        // Si hay cambios en calificación energética
        $("#PisoCalificacionEnergeticaId,#ChaletCalificacionEnergeticaId,#LocalCalificacionEnergeticaId,#OficinaCalificacionEnergeticaId,#NaveCalificacionEnergeticaId").on("change", function () {
            if (this.value != '00' && this.value != '10') {
                $(".energia").addClass("obligat");
            } else {
                $(".energia").removeClass("obligat");
            }
        });

		$("#GarajeTipoGarajeId06").on("click", function () {
			if ($(this).is(":checked")) {
				alert("No olvides detallar las dimensiones de cada propiedad en el campo Descripción detallada.");
			}
		});

    <?php if ($agencia['Agencia']['numero_agencia'] != 1521) {
        if (in_array($info['Inmueble']['tipo_inmueble_id'], ['01', '02']) && $info['Inmueble']['es_alquiler'] == 't') {
            $txt = 'EN CUMPLIMIENTO CON LA LEY 12/2023 DE LA LEY DEL DERECHO A LA VIVIENDA ESTA AGENCIA NO COBRA HONORARIOS AL INQUILINO.'
                . ' TRATO DIRECTO CON LA PROPIEDAD, TOTAL TRANSPARENCIA.';
        } else {
            $txt = 'NO COBRAMOS HONORARIOS AL COMPRADOR. TRATO DIRECTO CON LA PROPIEDAD, TOTAL TRANSPARENCIA.';
        }

        ?>
    <?php } else {
        $txt = 'HONORARIOS AGENCIA INCLUIDOS EN EL PRECIO. TRATO DIRECTO CON LA PROPIEDAD, TOTAL TRANSPARENCIA.';
        ?>

    <?php }
        $txt .= ' AL FINAL DEL ANUNCIO PUEDE VER NUESTRO TOUR VIRTUAL Y NUESTRO VÍDEO.';
    ?>
        initGalleryButtons();

        $('#myTabs a').click(function (e) {
            var id = $(this).attr('href').substring(1);
            $('#selectedTab').val(id);
            <?php if (!$isConsultor && $info['Inmueble']['estado_inmueble_id'] == '01') { ?>
            if (id === 'tab2') {
                $("#submitBtn").text("comprobar duplicado y grabar");
                $("#checkdup").val("1");
            } else {
                $("#submitBtn").text("grabar");
                $("#checkdup").val("");
            }
      <?php } ?>

            if (id === 'tab10') {
                if (!demandasLoaded) {
                    $("#demandasForm").ajaxSubmit({target: "#demandasForm_results"});
                    demandasLoaded = true;
                }
            }

            if (id === 'tab11') {
                if (!eventsLoaded) {
                    $("#eventsForm").ajaxSubmit({target: "#eventsForm_results"});
                    eventsLoaded = true;
                }
            }
        });

        if ($("#PisoConTerraza").is(":checked") || $("#ChaletConTerraza").is(":checked")) {
            $(".areaTerraza").css("color", "rgb(29, 172, 41)");
        }
        $("#PisoConTerraza, #ChaletConTerraza").on("click", function () {
            if ($(this).is(":checked")) {
                $(".areaTerraza").css("color", "rgb(29, 172, 41)");
            } else {
                $(".areaTerraza").css("color", "");
            }
        });

        $("#PisoEsVpo, #ChaletEsVpo").on("click", function () {
            mostrarAvisoVPO();
        });

        $("#InmueblePortal").on("click", function () {
            var val = $(this).val()[0];

            // Pisos.com
            if (val === '15' || val === '14' || val === '07' || val === '08') {
                $("#InmueblePortal option[value='03']").prop('selected', true);
            }

            // Idealista
            if (val === '13' || val === '16') {
                if ($("#InmueblePortal option[value='19']").prop('selected') != true) {
                    $("#InmueblePortal option[value='01']").prop('selected', true);
                } else if ($("#InmueblePortal option[value='01']").prop('selected') != true) {
                    $("#InmueblePortal option[value='19']").prop('selected', true);
                }
            }

            if ($("#InmueblePortal option[value='19']").prop('selected') == true) {
                $("#InmueblePortal option[value='01']").prop('selected', false);
            } else if ($("#InmueblePortal option[value='01']").prop('selected') == true) {
                $("#InmueblePortal option[value='19']").prop('selected', false);
            }

            // Web - sólo calle / dirección completa
            if ($("#InmueblePortal option[value='21']").prop('selected') == true) {
                $("#InmueblePortal option[value='22']").prop('selected', false);
            } else if ($("#InmueblePortal option[value='22']").prop('selected') == true) {
                $("#InmueblePortal option[value='21']").prop('selected', false);
            }
        });

        $("#id_destacado_web").on("click", function (e) {

            var inmuebleId = <?php echo $info['Inmueble']['id'] ?>;
            var agenciaId = <?php echo $agencia['Agencia']['id'] ?>;
            var campo = e.currentTarget.name;
            var valor = ($(this).is(':checked')) ? 't' : 'f';

            $.ajax("<?php echo $this->base; ?>/ajax/actDestacadoWeb/" + inmuebleId + "/" + agenciaId + "/" + campo + "/" + valor, {
                /*dataType: 'json',*/
                success: function (data) {
                    //alert("");
                }
            });

        });

		$("#InmuebleEsTraspaso").on("click", function () {
			if ($(this).is(":checked")) {

				if (!$("#InmuebleEsVenta").is(":checked") && !$("#InmuebleEsAlquiler").is(":checked")) {
					alert("Solo aquellos inmuebles en venta o alquiler pueden establecerse como traspaso.");
					$("#InmuebleEsTraspaso").prop("checked", false);
				}
			}
		});

    });
</script>
	<script>
		// Esperar a que el DOM esté completamente cargado
		document.addEventListener('DOMContentLoaded', function() {
			// Contador de TextArea
			// Obtenemos el elemento textarea y el contador
			const textarea = document.getElementById('InmuebleDescripcion');
			const contador = document.getElementById('descripcionChars');

			// Función para actualizar el contador
			function actualizarContador() {
				const numeroCaracteres = textarea.value.length;
				contador.textContent = numeroCaracteres + ' / 3500 caracteres';
			}

			// Evento input para detectar cambios en tiempo real
			textarea.addEventListener('input', actualizarContador);

			// También podemos usar estos eventos para mayor compatibilidad
			textarea.addEventListener('keyup', actualizarContador);
			textarea.addEventListener('paste', function() {
				// Pequeño retraso para asegurar que el pegado se complete
				setTimeout(actualizarContador, 10);
			});

			// Inicializar contador
			actualizarContador();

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

<style>
.form-control { padding: 6px; }
</style>
<?php
$this->end();
$check_dup = ($info['Inmueble']['estado_inmueble_id'] == '01' && $selectedTab == 'tab2');

echo $this->Form->create(false, array('id' => 'editForm', 'url' => 'edit', 'class' => 'form-horizontal aviso', 'enctype' => 'multipart/form-data'));
echo $this->Form->hidden('referer');
echo $this->Form->hidden('checkdup', array('name' => '_checkdup', 'value' => ($check_dup ? '1':'') ));
echo $this->Form->hidden('Inmueble.id');
echo $this->Form->hidden('Inmueble.tipo_inmueble_id');

echo $this->Form->hidden('Inmueble.agencia_id');
echo $this->Form->hidden('Inmueble.referencia');

if (isset($info['Imagen']) && !empty($info['Imagen'])) {
  echo '<input type="hidden" name="_has_imagenes" value="S">';
}
echo $this->Form->hidden('Imagen.id');
echo $this->Form->hidden('_estado_inmueble_id', array('name' => '_estado_inmueble_id', 'value' => $info['Inmueble']['estado_inmueble_id']));
?>
<input type='hidden' name='selectedTab' id='selectedTab' value='<?php echo $selectedTab ?>'>

<div id="save-buttons" class="text-right">
    <?php
    $link_view = 'view/' . $info['Inmueble']['id'];
	if (!$isConsultor) {
		echo $this->Html->link('<i class="glyphicon glyphicon-pencil"></i> agendar tarea', '/agenda/add/inmueble_id/' . $info['Inmueble']['id'], array('escape' => false, 'class' => 'btn btn-sm btn-default')) . "\n\n";
	}
    echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> listado', '/inmuebles/index', array('class' => 'btn btn-default btn-sm', 'escape' => false)) . "\n";

    if ($check_dup) {
      $btn_txt = 'comprobar duplicado y grabar';
    } else {
      $btn_txt = 'grabar';
    }

	if (!$isConsultor) {
		echo $this->Form->submit($btn_txt, array('id' => 'submitBtn','class' => 'btn btn-sm btn-primary', 'div' => false));
	}
    ?>
</div>
<hr>
<ul id="myTabs" class="nav nav-tabs">
    <li<?php echo($selectedTab == 'tab1') ? ' class="active"' : '' ?>><a href="#tab1" data-toggle="tab">Precio</a></li>
    <li<?php echo($selectedTab == 'tab2') ? ' class="active"' : '' ?>><a href="#tab2" data-toggle="tab">Localizaci&oacute;n</a></li>
    <li<?php echo($selectedTab == 'tab3') ? ' class="active"' : '' ?>><a href="#tab3" data-toggle="tab">Caracter&iacute;sticas</a></li>
    <li<?php echo($selectedTab == 'tab4') ? ' class="active"' : '' ?>><a href="#tab4" data-toggle="tab">Detalles</a></li>
    <li<?php echo($selectedTab == 'tab5') ? ' class="active"' : '' ?>><a href="#tab5" data-toggle="tab">Contacto</a></li>
    <li<?php echo($selectedTab == 'tab6') ? ' class="active"' : '' ?>><a href="#tab6" data-toggle="tab">Internos</a></li>
    <li<?php echo($selectedTab == 'tab7') ? ' class="active"' : '' ?>><a href="#tab7" data-toggle="tab">Gesti&oacute;n</a></li>
    <li<?php echo($selectedTab == 'tab8') ? ' class="active"' : '' ?>><a href="#tab8" data-toggle="tab">Fotos</a></li>
    <li<?php echo($selectedTab == 'tab9') ? ' class="active"' : '' ?>><a href="#tab9" data-toggle="tab">Docs</a></li>
    <li<?php echo($selectedTab == 'tab10') ? ' class="active"' : '' ?>><a href="#tab10" data-toggle="tab">Demandantes</a></li>
    <li<?php echo($selectedTab == 'tab11') ? ' class="active"' : '' ?>><a href="#tab11" data-toggle="tab">Seguimiento</a></li>
</ul>
<div class="tab-content">
    <div id="tab1" class="tab-pane<?php echo($selectedTab == 'tab1') ? ' active' : '' ?>">
    <?php echo $this->element("inmuebles/edit_basico_$tipoInmueble"); ?>
    </div>
    <div id="tab2" class="tab-pane<?php echo($selectedTab == 'tab2') ? ' active' : '' ?>">
    <?php echo $this->element('inmuebles/edit_localizacion'); ?>
    </div>
    <div id="tab3" class="tab-pane<?php echo($selectedTab == 'tab3') ? ' active' : '' ?>">
    <?php echo $this->element("inmuebles/edit_caracteristicas_$tipoInmueble"); ?>
    </div>
    <div id="tab4" class="tab-pane<?php echo($selectedTab == 'tab4') ? ' active' : '' ?>">
    <?php echo $this->element("inmuebles/edit_detalles_$tipoInmueble"); ?>
        <div class="form-group" style="margin-bottom:5px">
            <label class="control-label col-md-5 col-lg-4 col-sm-4"></label>
            <div class="col-md-7 col-lg-8 col-sm-8">
                <a href="https://chat.openai.com/" target="_blank">Optimiza el texto del anuncio con ChatGPT</a>
            </div>
        </div>
        <?php
      $placeholder2 = '<span style="font-weight: 500">Para la calidad del anuncio escribir un m&iacute;nimo de 500 caracteres. No exceder de 3.500 caracteres</span>';
      $placeholder = '<a href="javascript:ayudaDescripcion()" style="color:red">+INFO</a>';
      echo $this->App->horizontalInput('Inmueble.descripcion', "Descripci&oacute;n completa:<br>$placeholder<br>$placeholder2</small>", array('rows' => 6));
		?>
		<div class="form-group">
			<label class="control-label col-xs-5 col-lg-4 col-sm-4"></label>
			<div class="controls col-xs-7 col-lg-8 col-sm-8" id="descripcionChars" style="color: lightslategrey"></div>
		</div>
	<?php
	  echo $this->App->horizontalInput('Inmueble.descripcion_abreviada', 'Descripci&oacute;n abreviada:<br><span>(max. 500 caracteres)</span>', array('rows' => 4, 'maxlength' => 500));
      echo $this->App->horizontalInput('Inmueble.observaciones_pvi', 'Observaciones particular vende:<br><span>(max. 250 caracteres)</span>', array('rows' => 2, 'maxlength' => 250));
      echo $this->App->horizontalTextarea('Inmueble.video', 'Vídeos:', array('rows' => 3, 'placeholder' => 'pegue la URL o URLs separadas por salto de línea. Las URLs deben comenzar por HTTP o HTTPS'));
      //$avisoTour = '<span style="color:red">Si el Tour es de Floorfy, el enlace debe finalizar en "?play=no" para que se publique correctamente en Idealista.';
      echo $this->App->horizontalTextarea('Inmueble.tour_virtual', 'Tours virtuales:', array('rows' => 3, 'placeholder' => 'pegue la URL o URLs separadas por salto de línea'));
    ?>
        <p style="text-align: center"><a href="https://www.alfainmo.com/wp-content/uploads/2019/07/Tutorial-como-subir-videos-youtube.pdf" target="_blank">&iquest;Como insertar los vídeos?</a>.</p>
    </div>
    <div id="tab5" class="tab-pane<?php echo($selectedTab == 'tab5') ? ' active' : '' ?>">
    <?php echo $this->element('inmuebles/edit_contacto'); ?>
    </div>
    <div id="tab6" class="tab-pane<?php echo($selectedTab == 'tab6') ? ' active' : '' ?>">
    <?php echo $this->element('inmuebles/edit_internos'); ?>
    </div>
    <div id="tab7" class="tab-pane<?php echo($selectedTab == 'tab7') ? ' active' : '' ?>">
    <?php echo $this->element('inmuebles/edit_gestion'); ?>
    </div>
    <div id="tab8" class="tab-pane<?php echo($selectedTab == 'tab8') ? ' active' : '' ?>">
    <?php echo $this->element('inmuebles/edit_fotos'); ?>
    </div>
    <div id="tab9" class="tab-pane<?php echo($selectedTab == 'tab9') ? ' active' : '' ?>">
		<?php echo $this->element('inmuebles/edit_documentos'); ?>
    </div>
    <div id="tab10" class="tab-pane<?php echo($selectedTab == 'tab10') ? ' active' : '' ?>">
        <div id="demandasForm_results"></div>
    </div>
    <div id="tab11" class="tab-pane<?php echo($selectedTab == 'tab11') ? ' active' : '' ?>">
        <div id="eventsForm_results"></div>
    </div>
</div>
<?php
echo $this->Form->end();

echo $this->Form->create(false, ['id' => 'demandasForm', 'url' => array('action' => 'getDemandasInmueble', 'controller' => 'ajax')]);
echo $this->Form->hidden('inmueble_id', array('name' => 'inmueble_id', 'value' => $info['Inmueble']['id']));
echo $this->Form->end();

echo $this->Form->create(false, ['id'  => 'eventsForm', 'url' => array( 'action' => 'getEventosInmueble', 'controller' => 'ajax' )]);
echo $this->Form->hidden('inmueble_id', ['name' => 'inmueble_id', 'value' => $info['Inmueble']['id']]);
echo $this->Form->end();
