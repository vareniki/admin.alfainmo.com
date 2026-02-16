<?php

// app/View/Inmuebles/add.ctp
$this->extend('/Common/view2');

$title = 'Referencia ' . $info['Inmueble']['referencia'] . ' - ' . $info['TipoInmueble']['description'];
$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('inmuebles_left');
echo $this->element('inmuebles/common_view_left');
$this->end();

$this->start('header');
echo $this->Html->script(['alfainmo.docs']);
?>
<style type="text/css">
	.producto-bancario {
		background-color: red;
		color: white;
		padding: 12px 20px !important;
		border-radius: 5px;
		text-align: center;
		width: 250px;
	}
</style>
<script type="text/javascript">
    var eventsLoaded = false;
    var demandasLoaded = false;
    var solicitudesLoaded = false;
    $(document).ready(function () {
        initGalleryButtons();

        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {

            switch ($(e.target).prop("hash")) {
                case '#tab5':
                    if (!eventsLoaded) {
                        $("#eventsForm").ajaxSubmit({target: "#eventsForm_results"});
                        eventsLoaded = true;
                    }
                    break;
                case '#tab6':
                    if (!demandasLoaded) {
                        $("#demandasForm").ajaxSubmit({target: "#demandasForm_results"});
                        demandasLoaded = true;
                    }
                    break;

                case '#tab7':
                    if (!solicitudesLoaded) {
                        $("#solicitudesForm").ajaxSubmit({target: "#solicitudesForm_results"});
                        solicitudesLoaded = true;
                    }
                    break;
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

        // Obtiene las visitas
        $.ajax("<?php echo $this->base; ?>/ajax/getVisitasInmueble/" + "<?php echo $info['Inmueble']['id'] ?>", {
            //dataType: 'json',
            success: function (data) {
                $("#visitasId").append(data);
            }
        });

    });

    function solicitarVisita(inmuebleId, agenciaDstId, agenciaDstEmail, referencia) {

        var comentarios = prompt("SOLICITUD DE VISITA:\r\n\Indique el día y hora propuesta, y/o comentarios para la oficina:", "");
        if (comentarios != null && comentarios != '') {

            var comentBase64 = btoa(comentarios);
            var referenciaBase64 = btoa(referencia);
            $.ajax("<?php echo $this->base; ?>/ajax/getSolicitarVisita/" + inmuebleId + "/" + agenciaDstId + "/" + agenciaDstEmail + "/" + referenciaBase64 + "/" + comentBase64, {
                /*dataType: 'json',*/
                success: function (data) {
                    alert("Se ha solicitado la visita sobre la referencia " + referencia + " a la agencia captadora."
                            + " En el icono que representa una carta dentro del menú, podrá llevar el seguimiento de las solicitudes de visita.");
                }
            });
        }
    }

</script>
<?php
echo $this->element("inmuebles/ficha_tecnica");
$this->end();

$subinfo = $this->Inmuebles->getSubtipoInfo($info);
$ver_todo = $profile['is_central'] || ($agencia['Agencia']['id'] == $info['Agencia']['id'] && ($profile['is_coordinador'] || $profile['is_agencia'] || ($profile['is_agente'] && $agente['Agente']['id'] == $info['Inmueble']['agente_id'])));

if (isset($info['TipoMoneda']['symbol'])) {
$moneda = $info['TipoMoneda']['symbol'];
} else {
$moneda = '&euro;';
}
?>
<div class="tabbable">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab">Caracter&iacute;sticas</a></li>
        <li><a href="#tab2" data-toggle="tab">Gesti&oacute;n / internos</a></li>
        <li><a href="#tab3" data-toggle="tab">Fotos / v&iacute;deo</a></li>
        <?php if ($ver_todo): ?>
        <li><a href="#tab4" data-toggle="tab">Documentos</a></li>
        <?php endif; ?>
        <li><a href="#tab5" data-toggle="tab">Seguimiento</a></li>
        <li><a href="#tab6" data-toggle="tab">Demandantes</a></li>
        <li><a href="#tab7" data-toggle="tab">Solicitud de Visita</a></li>
    </ul>
    <div class="tab-content">
        <div id="tab1" class="tab-pane active ficha">
            <p class="titulo">Informaci&oacute;n</p>

            <div class="row">
                <div class="col-xs-12 col-sm-8">
					<?php
					if ($info['Inmueble']['es_activo_bancario'] == 't') {
						echo '<p class="producto-bancario">activo bancario</p>';
					}
					?>
                    <p><?php
                        $adicional = (!empty($subinfo['urbanizacion'])) ? 'Urbanizaci&oacute;n ' . $subinfo['urbanizacion'] : '';
                        echo $this->Inmuebles->printDescripcion($info, $adicional);
                        ?>
                    </p>
                    <ul>
                        <?php
                        if ($info['Inmueble']['es_venta'] == 't') {
                        	$this->Model->printIfExists($info, 'precio_venta', array('label' => 'Precio de venta', 'format' => 'currency'));

							if ($info['Inmueble']['es_nuda_propiedad'] == 't') {
								echo '<p class="text-info">(nuda propiedad)</p>';
							}
							if ($info['Inmueble']['es_proindiviso'] == 't') {
								echo '<p class="text-info">(proindiviso)</p>';
							}

                        }
                        if ($info['Inmueble']['es_alquiler'] == 't' || $info['Inmueble']['es_opcion_compra'] == 't') {
                        	$this->Model->printIfExists($info, 'precio_alquiler', array('label' => 'Precio de alquiler', 'format' => 'currency'));
                        }
                        if ($info['Inmueble']['es_traspaso'] == 't') {
                        	$this->Model->printIfExists($info, 'precio_traspaso', array('label' => 'Precio de traspaso', 'format' => 'currency'));
                        }
                        if ($info['Inmueble']['es_opcion_compra'] == 't') {
                        	echo '<p class="text-info">(el inmueble tiene opci&oacute;n a compra)</p>';
                        }

                        if ($info['Inmueble']['en_rentabilidad'] == 't') {
                        	echo '<p class="text-info">(inmueble en rentabilidad)</p>';
                        }
                        if ( isset($tipoInmueble) ) {
                        	$tipoUC = ucfirst($tipoInmueble);
                        	if ( isset($info[$tipoUC]['es_vpo']) && $info[$tipoUC]['es_vpo'] == 't' ) {
                        		echo '<p class="text-info">(el inmueble es VPO)</p>';
                        	}
                        }
                        ?>
                    </ul>
                    <?php
                    if ($info['Inmueble']['es_promocion'] == 't') {
                    echo '<p class="text-info">El inmueble forma parte de una promoci&oacute;n.</p>';
                    echo '<ul>';
                    $this->Model->printIfExists($info, 'nombre_promocion', array('label' => 'Nombre promoci&oacute;n'));
                    $this->Model->printIfExists($info, 'entrega_promocion', array('label' => 'Entrega promoci&oacute;n'));
                    echo '</ul>';
                    }

                    if (isset($tipoInmueble)) {
                    echo $this->element("inmuebles/view_info_$tipoInmueble");
                    }
                    ?>
                    <ul>
                        <?php
                        if (!empty($info['Inmueble']['calidad_precio']) && !empty($calidadPrecio[$info['Inmueble']['calidad_precio']])) {
                        echo '<li><span>Calidad / precio</span>' . $calidadPrecio[$info['Inmueble']['calidad_precio']] . '.</li>';
                        } ?>
                    </ul>
                    <?php
                    if (!empty($info['Inmueble']['descripcion'])) {
                    echo '<p class="titulo">Descripci&oacute;n completa:</p>';
                    $this->Model->printIfExists($info, 'descripcion', array('tag' => 'p'));
                    }

                    if (!empty($info['Inmueble']['descripcion_abreviada'])) {
                    echo '<p class="titulo">Descripci&oacute;n abreviada:</p>';
                    $this->Model->printIfExists($info, 'descripcion_abreviada', array('tag' => 'p'));
                    }
                    if (!empty($info['Inmueble']['observaciones_pvi'])) {
                    echo '<p class="titulo">Observaciones particular/vende:</p>';
                    $this->Model->printIfExists($info, 'observaciones_pvi', array('tag' => 'p'));
                    }
                    ?>
                </div>
                <div class="col-xs-12 col-sm-4">
                    <?php echo $this->Inmuebles->getFirstImage($info, 'm', array('class' => 'img-responsive')); ?>
                </div>
            </div>
        </div>

        <div id="tab2" class="tab-pane ficha">
            <p class="titulo">Localizaci&oacute;n</p>
            <?php $ciudad = $this->Inmuebles->printCiudad($info);

            if (!empty($ciudad)):
            $this->Inmuebles->printCiudad($info);
            ?>
            <ul>
                <li><?php echo $ciudad; ?>.</li>
                <?php if ($ver_todo): ?>
                <li><?php echo $this->Inmuebles->printDireccion($info); ?>.</li>
                <?php
                if (!empty($subinfo['kilometro'])) {
                echo '<li><span>Kil&oacute;metro</span>' . $this->Number->format((int)$subinfo['kilometro'], array('places' => 0, 'before' => false, 'thousands' => '.', 'decimals' => ',')) . '</li>';
                }
                if (!empty($subinfo['numero'])) {
                echo '<li><span>N&uacute;mero</span>' . $this->Number->format((int)$subinfo['numero'], array('places' => 0, 'before' => false, 'thousands' => '.', 'decimals' => ',')) . '</li>';
                }
                if (!empty($subinfo['numero_plaza'])) {
                echo '<li><span>N&uacute;mero de plaza</span>' . $this->Number->format((int)$subinfo['numero_plaza'], array('places' => 0, 'before' => false, 'thousands' => '.', 'decimals' => ',')) . '</li>';
                }
                ?>
                <?php if ($ver_todo && !empty($info['Inmueble']['coord_x']) && !empty($info['Inmueble']['coord_y'])): ?>
                <div class="text-right"><a
                        href="https://maps.google.com/?q=<?php echo $info['Inmueble']['coord_x'] ?>,<?php echo $info['Inmueble']['coord_y'] ?>"
                        target="_blank">Ver mapa m&aacute;s grande.</a></div>
                <?php endif; ?>
                <?php endif; ?>
            </ul>
            <?php endif; ?>

            <p class="titulo">Agencia</p>
            <ul>
                <?php
                if (!empty($info['Agencia']['coord_x']) && !empty($info['Agencia']['coord_y'])) {
                $adicional = '<a href="https://maps.google.com/?q=' . $info['Agencia']['coord_x'] . ',' . $info['Agencia']['coord_y'] . '" target="_blank">[localizar]</a>';
                } else {
                $adicional = '';
                }

                $this->Model->printIfExists($info, array('nombre_agencia', 'numero_agencia'), array('label' => 'Agencia', 'model' => 'Agencia', 'separator' => '-', 'adicional' => $adicional));
                $this->Model->printIfExists($info, array('poblacion', 'provincia'), array('label' => 'Localización', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, array('telefono1_contacto', 'telefono2_contacto'), array('label' => 'Teléfonos', 'format' => 'tel', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'email_contacto', array('label' => 'EMail', 'model' => 'Agencia', 'format' => 'email'));
                $this->Model->printIfExists($info, 'web', array('label' => 'Web', 'model' => 'Agencia', 'format' => 'web'));
                $this->Model->printIfExists($info, 'nombre_contacto', array('label' => 'Agente', 'model' => 'Agente'));
                $this->Model->printIfExists($info, 'telefono1_contacto', array('label' => 'Agente', 'model' => 'Tfno. agente'));
                ?>
            </ul>

            <p class="titulo">Gesti&oacute;n</p>
            <ul>
                <?php
                $this->Model->printIfExists($info, 'created', array('label' => 'Fecha de alta', 'format' => 'date'));
                $this->Model->printIfExists($info, 'modified', array('label' => 'Fecha de modificación', 'format' => 'date'));
                $this->Model->printIfExists($info, 'description', array('label' => 'Estado', 'model' => 'EstadoInmueble'));
                $this->Model->printIfExists($info, 'description', array('label' => 'Tipo de encargo', 'model' => 'TipoContrato'));
                $this->Model->printIfExists($info, 'telefono_ip', array('label' => 'Tel&eacute;fono IP'));
                $this->Model->printIfExists($info, 'description', array('label' => 'Medio captación', 'model' => 'MedioCaptacion'));
                $this->Model->printIfExists($info, 'fecha_captacion', array('label' => 'Fecha de captación', 'format' => 'date'));
                $this->Model->printIfExists($info, 'observaciones', array('label' => 'Observaciones internas', 'format' => 'links_html'));
                ?>
            </ul>
            <ul>
                <?php
                $this->Model->printIfExists($info, 'description', array('label' => 'Motivo de baja', 'model' => 'MotivoBaja'));
                $this->Model->printIfExists($info, 'fecha_baja', array('label' => 'Fecha de baja', 'format' => 'date'));
                ?>
            </ul>
            <?php if ($ver_todo): ?>
            <ul>
                <?php $this->Model->printBooleans($info, ['cartel' => 'cartel', 'llaves_oficina' => 'llaves oficina'],
                ['model' => 'Inmueble', 'label' => 'Más información']);
                ?>
            </ul>
            <p class="titulo">Contacto</p>
            <ul>
                <?php
                $this->Model->printIfExists($info, 'nombre_contacto', [ 'label' => 'Nombre', 'model' => 'Contacto' ] );
                $this->Model->printIfExists($info, 'email_contacto', [ 'label' => 'EMail', 'format' => 'email', 'model' => 'Contacto' ] );
                $this->Model->printIfExists($info, ['telefono1_contacto', 'telefono2_contacto' ], [ 'label' => 'Teléfonos', 'format' => 'tel', 'model' => 'Contacto'] );
                $this->Model->printIfExists($info, '["Contacto"]["HorarioContacto"]["description"]', [ 'label' => 'Horario de contacto', 'model' => 'expression' ] );
                $this->Model->printIfExists($info, 'llaves', [ 'label' => 'Llaves' ] );
                ?>
            </ul>
            <p class="titulo">Propietario</p>
            <ul>
                <?php
                $this->Model->printIfExists($info, 'nombre_contacto', [ 'label' => 'Nombre', 'model' => 'Propietario' ] );
                $this->Model->printIfExists($info, 'email_contacto', [ 'label' => 'EMail', 'format' => 'email', 'model' => 'Propietario' ] );
                $this->Model->printIfExists($info, [ 'telefono1_contacto', 'telefono2_contacto' ], [ 'label' => 'Teléfonos', 'format' => 'tel', 'model' => 'Propietario' ] );
                $this->Model->printIfExists($info, ['whatsapp1', 'whatsapp2'], ['label' => 'Whatsapp', 'format' => 'whatsapp', 'model' => 'Propietario']);
                ?>
            </ul>
            <?php endif; ?>
            <p class="titulo">Colaborador / comisiones</p>
            <?php if ($ver_todo): ?>
            <ul>
                <?php
                $this->Model->printIfExists($info, [ 'honor_agencia', 'honor_agencia_unid' ], [ 'label' => 'Honorarios agencia', 'separator' => '', 'format' => 'ud_moneda' ] );
                $this->Model->printIfExists($info, [ 'honor_agencia_alq', 'honor_agencia_alq_unid' ], [ 'label' => 'Honorarios alquiler', 'separator' => '', 'format' => 'ud_moneda' ] );
                ?>
                <li><span>Precio propietario:</span><?php echo $this->Inmuebles->getPrecioPropietario($info); ?></li>
                <?php
                $this->Model->printIfExists($info, 'nombre_colaborador', [ 'label' => 'Colaborador' ] );
                $this->Model->printIfExists($info, [ 'honor_colaborador', 'honor_colaborador_unid' ], [ 'label' => 'Honorarios colaborador', 'separator' => '', 'format' => 'ud_moneda' ] );

                $this->Model->printIfExists($info, [ 'honor_comprador', 'honor_comprador_unid' ], [ 'label' => 'Honorarios comprador', 'separator' => '', 'format' => 'ud_moneda' ] );
                $this->Model->printIfExists($info, 'ref_comprador', array('label' => 'Ref. demandante'));

                endif;

                // Realiza los cálculos necesarios para otras oficinas
                $honorarios = $this->Inmuebles->getCalculoHonorarios($info);
                if (isset($honorarios['hCedidosV'])) { ?>
                <li><span>Honorarios cedidos:</span><?php echo number_format($honorarios['hCedidosV'], 0, '', '.') . " $moneda";
                    if ((int) $honorarios['hAgenciaV'] > 0 && (int) $honorarios['hCedidosV'] > (int) $honorarios['hAgenciaV']) {
                    echo ' <span style="color:red">(el importe cedido es igual o superior al importe total de los honorarios agencia).</span>';
                    }
                    ?></li>
                <?php }
                if (isset($honorarios['hCedidosA']) && (!isset($honorarios['hCedidosV']) || $info['Inmueble']['honor_compartidos_unid'] != 'e')) { ?>
                <li><span>Honorarios cedidos alq.:</span><?php echo number_format($honorarios['hCedidosA'], 2, ',', '.') . " $moneda";
                    if ((int) $honorarios['hAgenciaA'] > 0 && (int) $honorarios['hCedidosA'] > (int) $honorarios['hAgenciaA']) {
                    echo ' <span style="color:red">(el importe cedido es igual o superior al importe total de los honorarios agencia).</span>';
                    }
                    ?></li>
                <?php }	?>
            </ul>
            <?php if ($ver_todo): ?>
            <p class="titulo">Datos registrales</p>
            <ul>
                <?php
                if ($info['Inmueble']['sin_ref_catastral'] == 't') {
                echo 'sin referencia catastral.';
                } else {
                $this->Model->printIfExists($info, 'ref_catastral', array('label' => 'Ref. Catastral'));
                }
                $this->Model->printIfExists($info, 'cod_registro_unico', array('label' => 'Cod. Registral &Uacute;nico'));
                $this->Model->printIfExists($info, 'registro_de', array('label' => 'Registro de'));
                $this->Model->printIfExists($info, 'registro_numero', array('label' => 'Número'));
                $this->Model->printIfExists($info, 'registro_tomo', array('label' => 'Tomo'));
                $this->Model->printIfExists($info, 'registro_finca', array('label' => 'Finca'));
                $this->Model->printIfExists($info, 'registro_libro', array('label' => 'Libro'));
                $this->Model->printIfExists($info, 'registro_folio', array('label' => 'Folio'));
                echo '<br>';
                $this->Model->printIfExists($info, 'registro_m2', array('label' => 'M2. Registro'));
                ?>
            </ul>
            <?php endif; ?>
        </div>

        <div id="tab3" class="tab-pane ficha">
            <?php if (!empty($info['Inmueble']['video'])): ?>
            <p class="titulo">V&iacute;deos</p>
            <div class='text-right'>
                <?php
                $videos = $this->Inmuebles->parseVideos($info['Inmueble']['video']);
                if (!empty($videos[0])) {
                foreach($videos[0] as $video) {
                $idVideo = $this->Inmuebles->getYoutubeIdFromUrl($video);
                if ($idVideo == false) {
                echo "<a href='$video' target='_blank'>$video</a><br>";
                } else {
                echo '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $idVideo . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                }
                }
                }
                if (!empty($videos[1])) {
                foreach($videos[1] as $video) {

                $idVideo = $this->Inmuebles->getYoutubeIdFromUrl($video);
                if ($idVideo == false) {
                echo "<a href='$video' target='_blank'>$video</a> (PVI)<br>";
                } else {
                echo 'V&iacute;deo PVI:<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $idVideo . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
                }

                }
                }
                ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($info['Inmueble']['tour_virtual'])): ?>
            <p class="titulo">Tours virtuales</p>
            <div class='text-right'>
                <?php
                $tours = $this->Inmuebles->parseVideos($info['Inmueble']['tour_virtual']);
                if (!empty($tours[0])) {
                foreach($tours[0] as $tour) {
                echo "<a href='$tour' target='_blank'>$tour</a><br>";
                }
                }

                if (!empty($tours[1])) {
                foreach($tours[1] as $tour) {
                echo "<a href='$tour' target='_blank'>$tour</a> (PVI)<br>";
                }
                }
                ?>
            </div>
            <?php endif; ?>
            <p class="titulo">Fotos</p>
            <div id='gallery-buttons' class="btn-group pull-right">
                <button type="button" class="btn btn-default btn-sm active" itemprop='p'><i class='glyphicon glyphicon-th'></i></button>
                <button type="button" class="btn btn-default btn-sm" itemprop='m'><i class='glyphicon glyphicon-th-large'></i></button>
                <button type="button" class="btn btn-default btn-sm" itemprop='g'><i class='glyphicon glyphicon-th-list'></i></button>
            </div>
            <br>
            <div class="image-gallery-panel">
                <div class='image-gallery tam-p'>
                    <?php
                    $images = $this->Inmuebles->getAllImages($info, ['class' => 'img-responsive', 'no_forzar' => true]);
                    foreach ($images as $image):
                    ?>
                    <div class="panel panel-default">
                        <div class="panel-heading text-center"><?php echo $image['type-desc'] ?></div>
                        <div class="panel-body">
                            <?php echo $image['url-p'] ?>
                        </div>
                        <?php if ($ver_todo): ?>
                        <div class="panel-footer text-center">
                            <a href="<?php echo $this->Html->assetUrl($image['src-x']) ?>" target="_blank" download="">descargar <span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span></a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php if ($ver_todo): ?>
        <div id="tab4" class="tab-pane">
            <ul class="list-group">
                <?php
                foreach ($this->Inmuebles->getAllDocuments($info) as $doc):
                ?>
                <li class="list-group-item"><i class="glyphicon glyphicon-link"></i> <a
                        href="<?php echo $doc['url'] ?>"><?php echo $doc['desc'] ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
        <div id="tab5" class="tab-pane">
            <?php
            echo $this->Form->create(false, array('id' => 'eventsForm', 'url' => array('action' => 'getEventosInmueble', 'controller' => 'ajax')));
            echo $this->Form->hidden('inmueble_id', array('name' => 'inmueble_id', 'value' => $info['Inmueble']['id']));
            echo $this->Form->end();
            ?>
            <div id="eventsForm_results"></div>
        </div>
        <div id="tab6" class="tab-pane">
            <?php
            $url_base_64 = base64_encode($this->Html->url($this->request->data));

            echo $this->Form->create(false, array('id' => 'demandasForm', 'url' => array('action' => 'getDemandasInmueble', 'controller' => 'ajax')));
            echo $this->Form->hidden('inmueble_id', array('name' => 'inmueble_id', 'value' => $info['Inmueble']['id']));
            echo $this->Form->hidden('url', array('name' => 'url', 'value' => $url_base_64));
            echo $this->Form->end();
            ?>
            <div id="demandasForm_results"></div>
        </div>
        <div id="tab7" class="tab-pane">
            <?php
            $url_base_64 = base64_encode($this->Html->url($this->request->data));

            echo $this->Form->create(false, array('id' => 'solicitudesForm', 'url' => array('action' => 'getSolicitudesVisitasInmueble', 'controller' => 'ajax')));
            echo $this->Form->hidden('inmueble_id', array('name' => 'inmueble_id', 'value' => $info['Inmueble']['id']));
            echo $this->Form->hidden('url', array('name' => 'url', 'value' => $url_base_64));
            echo $this->Form->end();
            ?>
            <div id="solicitudesForm_results"></div>
        </div>
    </div>
</div>
<?php if ($visibleEnWeb): ?>
<div style="border: 1px solid #DDD; background-color: #F4F4F4; padding: 5px; border-radius: 4px; margin-top:25px">
    <b>N&Uacute;MERO DE VISITAS WEB:</b>&nbsp;&nbsp; <span id="visitasId"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="https://<?php echo $agencia['Agencia']['web'] ?>/ref/<?php echo $info['Inmueble']['numero_agencia'] ?>-<?php echo $info['Inmueble']['codigo'] ?>"
       target="_blank">Consulta Ficha en la Web</a>
</div>
<hr>
<?php if ($visibleEnWeb) { ?>
<label class="checkbox">
    <input type="checkbox" name="destacado_web" id="id_destacado_web" value="t" <?php echo ($destacadoWeb=='t')?'checked="checked"':'' ?>"> Destacado en mi Web</label>
</label>
<?php } ?>
<?php endif; ?>
<hr>
<div class="row">
    <div class="col-xs-4">
        <?php if ($info['Inmueble']['estado_inmueble_id'] == '02' &&  $info['Inmueble']['agencia_id'] != $agencia['Agencia']['id']) {
        $inmuebleId = $info['Inmueble']['id'];
        $agenciaDstId = $info['Inmueble']['agencia_id'];
        $agenciaEmailDst = $info['Agencia']['email_contacto'];
        $referencia = $info['Inmueble']['referencia'];
        echo $this->Html->link('<i class="glyphicon glyphicon-flash"></i> solicitar visita', "javascript:solicitarVisita($inmuebleId, $agenciaDstId, '$agenciaEmailDst', '$referencia')", array('class' => 'btn btn-sm btn-default', 'escape' => false)) . "&nbsp;&nbsp;";
        }?>
    </div>
    <div class="col-xs-8 text-right">
        <?php if ( $info['Inmueble']['estado_inmueble_id'] == '02' ):
        $link = 'https://' . $agencia['Agencia']['web'] . '/referencia/?id=' . $info['Inmueble']['id'] . '&referencia=' . $info['Inmueble']['numero_agencia'] . '-' . $info['Inmueble']['codigo'];
        ?>
        <a href="javascript:navigator.clipboard.writeText('<?php echo $link ?>');" class="btn btn-sm btn-default">Copiar URL</a>
        <?php endif; ?>
        <?php
        echo $this->Html->link('<i class="glyphicon glyphicon-pencil"></i> agendar tarea', '/agenda/add/inmueble_id/' . $info['Inmueble']['id'], array('escape' => false, 'class' => 'btn btn-sm btn-default')) . "\n\n";
        ?>
        <div class="btn-group">
            <a class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown" href="#">
                Ficha de escaparate <span class="caret"></span>
            </a>
            <ul class="dropdown-menu">
                <li><?php echo $this->Html->link('Horizontal Detalle', 'fichaEscaparate/' . $info['Inmueble']['id'] . '/h', ['escape' => false]); ?></li>
                <li><?php echo $this->Html->link('Horizontal Nuevo', 'fichaEscaparate/' . $info['Inmueble']['id'] . '/h2', ['escape' => false]); ?></li>
                <li><?php echo $this->Html->link('Vertical Detalle', 'fichaEscaparate/' . $info['Inmueble']['id'] . '/v', ['escape' => false]); ?></li>
                <li><?php echo $this->Html->link('Vertical Nuevo', 'fichaEscaparate/' . $info['Inmueble']['id'] . '/v2', ['escape' => false]); ?></li>
            </ul>
        </div>
		<?php if ($info['Inmueble']['estado_inmueble_id'] == '02'): ?>
		<div class="btn-group">
			<a class="btn btn-sm btn-default dropdown-toggle" data-toggle="dropdown" href="#">
				Ficha técnica
				<span class="caret"></span>
			</a>
			<ul class="dropdown-menu">
				<li><a href="javascript:generarFichaTecnica(true)">CON datos de agencia</a></li>
				<li><a href="javascript:generarFichaTecnica(false)">SIN datos de agencia</a></li>
			</ul>
		</div>
		<?php endif; ?>
        <?php
        $can_edit = $this->Inmuebles->canEdit($profile, $info, $agencia, $agente);
        if ($can_edit) {
        $edit = 'edit/' . $info['Inmueble']['id'];
        echo $this->Html->link('<i class="glyphicon glyphicon-edit"></i> editar', $edit, array('class' => 'btn btn-sm btn-default', 'escape' => false)) . "&nbsp;\n";
        }
        ?>
	<br>
		<div id="mensaje" style="margin-top: 10px; display: none" class="alert alert-info">
			Procesando la ficha técnica... en breve estará disponible el PDF en tu carpeta "descargas"
		</div>
    </div>

</div>
<br><br><br><br>
