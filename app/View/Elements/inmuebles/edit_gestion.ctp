<script>
    $(document).ready(function() {

        $("#buscarDemandante").on("click", function() {
            buscador_ajax({
                action: '<?php echo $this->base; ?>/ajax/getDemandantesOficina/',
                help: 'Nombre, apellidos o tel&eacute;fono del demandante',
                title: 'Buscar demandantes'
            }, function(info) {

                $("#InmuebleRefComprador").val(info.numero_agencia + '/' + info.codigo);

            });

        });

    });

    function info_idealistaOnline() {
        alert("Idealista habilita una microsite, denominada “oficina online”, donde se puede ver todos los inmuebles que comercialice tu inmobiliaria," +
            "estén o no publicados. De esta forma, podrás tener una cartera de 15 inmuebles, y publicar sólo 9, pero los otros 6 podrán aparecer" +
            "en este apartado online.\n\nPara ello, deberás de marcar la opción \"Idealista *** on line ***\".");
    }
</script>
<?php
if ($profile['is_agencia'] || $profile['is_coordinador']) {
    echo $this->App->horizontalSelect('Inmueble.agente_id', 'Agente:', array('' => '(seleccionar agente)') + $agentes, array('labelClass' => 'obligat'));
}
?>

<?php if ($info['Inmueble']['estado_inmueble_id'] != '02') { ?>
    <div class="row" style="margin-top:5px">
        <div class="col-xs-8 col-xs-offset-4">
            <div class="alert alert-warning text-justify">
                <strong>Atenci&oacute;n</strong> Para que la aplicaci&oacute;n te acepte el inmueble como Captado, es obligatorio cumplimentar todos los campos
                que est&aacute;n en verde y fotos. De lo contrario se quedar&aacute; en el mercado por captar y ese inmueble puede ser captado por otro compa&ntilde;ero de la
                red y no sale publicado en ning&uacute;n medio de Internet.
            </div>
        </div>
    </div>
<?php
}
if (isset($info['TipoMoneda']['symbol'])) {
    $moneda = $info['TipoMoneda']['symbol'];
} else {
    $moneda = '&euro;';
}
$honorarios = $this->Inmuebles->getCalculoHonorarios($info);

echo $this->App->horizontalInput('Inmueble.fecha_captacion', 'Fecha de captación:', array('type' => 'text', 'readonly' => 'readonly'));
echo $this->App->horizontalSelect('Inmueble.estado_inmueble_id', 'Estado:', $estadosInmueble, array('size' => 5, 'labelClass' => 'obligat'));
?>
<div id="InmuebleInfoBaja">
    <?php
    echo $this->App->horizontalSelect('Inmueble.motivo_baja_id', 'Motivo de baja:', $motivosBaja, array('size' => 1, 'empty' => true, 'required' => true));
    echo $this->App->horizontalInput('Inmueble.fecha_baja', 'Fecha de baja:', array('type' => 'text', 'readonly' => 'readonly'));
    ?>
    <div class='text-right'>
        <p class="text-danger">Para dar de baja un inmueble simplemente seleccione un motivo de baja.<br>
            Las imágenes de las propiedades EN VENTA dadas de baja serán eliminadas a los 3 meses de producirse la baja.</p>
    </div>
</div>
<?php
if ($info['Inmueble']['tipo_contrato_id'] == 'EV') {
    $adicional = '<br><span style="color:red">El encargo verbal no se publica<br>en la Web ni en los portales</small>';
} else {
    $adicional = '';
}
$options['size'] = 9;
$solo_parvenca = ($info['Inmueble']['es_parvenca'] == 't' && $info['Inmueble']['es_venta'] != 't' && $info['Inmueble']['es_alquiler'] != 't');

if (!$solo_parvenca) {
    $options['labelClass'] = 'obligat';
}
echo $this->App->horizontalSelect('Inmueble.tipo_contrato_id', "Tipo de encargo:$adicional", ['' => ''] + $tiposContrato, $options);

if ($info['TipoContrato']['id'] == 'LC') {
    echo $this->App->horizontalSelect('Inmueble.tipo_parvenca_id', 'Tipo Parvenca:', $tiposParvenca, array('size' => 3, 'labelClass' => 'obligat'));
}

echo $this->App->horizontalInput('Inmueble.telefono_ip', 'Teléfono IP:<br><small>(Particular Vende Casa)</small>', array('maxlength' => 15));
echo $this->App->horizontalSelect('Inmueble.medio_captacion_id', 'Medio de captación:', $mediosCaptacion, array('size' => 11));
?>
<br>
<?php if (!$solo_parvenca) { ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4 obligat">Honorarios agencia<?php echo ($info['Inmueble']['es_venta'] && $info['Inmueble']['es_alquiler']) ? ' venta' : '' ?>:</label>
        <div class="controls col-xs-4 col-lg-4 col-sm-4">
            <?php
            echo $this->Form->input('Inmueble.honor_agencia', array(
                'type' => 'number',
                'min' => 1,
                'max' => '999999',
                'class' => 'form-control',
                'label' => false
            ));
            ?>
        </div>
        <div class="controls col-xs-1 col-lg-1 col-sm-1">
            <?php echo $this->Form->select('Inmueble.honor_agencia_unid', array('e' => $moneda, '%' => '%'), array('class' => 'form-control', 'label' => false)); ?>
        </div>

        <div class="control-label col-xs-1col-lg-1 col-sm-1">
            Honorarios:
        </div>
        <div class="col-xs-2 col-lg-2 col-sm-2">
            <?php
            if (isset($honorarios['hAgenciaV'])) {
                $honorariosVA = number_format($honorarios['hAgenciaV'], 0, '', '.') . ' €';
            } else if (isset($honorarios['hAgenciaA'])) {
                $honorariosVA = number_format($honorarios['hAgenciaA'], 0, '', '.') . ' €';
            }
            if (isset($honorariosVA)) {
                echo "<input type='text' disabled='disabled' class='form-control' value='$honorariosVA'>";
            }
            ?>
        </div>
    </div>
<?php } ?>
<?php if (($info['Inmueble']['es_venta'] == 't' || $info['Inmueble']['es_traspaso'] == 't') && $info['Inmueble']['es_alquiler'] == 't'): ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4 obligat">Honorarios alquiler:</label>
        <div class="controls col-xs-4 col-lg-4 col-sm-4">
            <?php
            echo $this->Form->input('Inmueble.honor_agencia_alq', array(
                'type' => 'number',
                'min' => 1,
                'max' => '999999',
                'class' => 'form-control',
                'label' => false
            ));
            ?>
        </div>
        <div class="controls col-xs-1 col-lg-1 col-sm-1">
            <?php echo $this->Form->select('Inmueble.honor_agencia_alq_unid', array('e' => $moneda, '%' => '%'), array('class' => 'form-control', 'label' => false)); ?>
        </div>
        <div class="control-label col-xs-1col-lg-1 col-sm-1">
            Honorarios:
        </div>
        <div class="col-xs-2 col-lg-2 col-sm-2">
            <?php
            if (isset($honorarios['hAgenciaA'])) {
                $honorariosA = number_format($honorarios['hAgenciaA'], 0, '', '.') . ' €';
            }
            if (isset($honorariosA) && $honorariosA > 0) {
                echo "<input type='text' disabled='disabled' class='form-control' value='$honorariosA'>";
            }
            ?>
        </div>
    </div>
<?php endif; ?>

<?php if ($info['Inmueble']['es_parvenca'] == 't'): ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4 obligat">Honorarios Parvenca:</label>
        <div class="controls col-xs-5 col-lg-6 col-sm-6">
            <?php
            echo $this->Form->input('Inmueble.honor_parvenca', array(
                'type' => 'number',
                'min' => 1,
                'max' => '999999',
                'class' => 'form-control',
                'label' => false
            ));
            ?>
        </div>
        <div class="controls col-xs-2 col-lg-2 col-sm-2">
            <?php echo $this->Form->select('Inmueble.honor_parvenca_unid', array('e' => $moneda, '%' => '%'), array('class' => 'form-control', 'label' => false)); ?>
        </div>
    </div>
<?php endif; ?>

<div class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4">Precio propietario:</label>
    <div class="controls col-xs-4 col-lg-4 col-sm-4">
        <input type="text" id="InmueblePrecioPropietario" name="precio_propietario" class="form-control" disabled="disabled" value="">
    </div>
    <div class="controls col-xs-1 col-lg-1 col-sm-1">
        <input type="text" name="precio_propietario_unid" class="form-control" disabled="disabled" value="<?php echo $moneda ?>">
    </div>
    <?php
    if ($info['Inmueble']['es_venta'] == 't') {
        echo '<div class="control-label col-xs-1col-lg-1 col-sm-1">P. Venta:</div>';

        $precioVenta = number_format($info['Inmueble']['precio_venta'], 0, '', '.') . ' €';
        echo '<div class="col-xs-2 col-lg-2 col-sm-2">';
        echo "<input type='text' disabled='disabled' class='form-control' value='$precioVenta'>";
        echo '</div>';
    }
    ?>
</div>
<div id="ParticularPrecioInfo" class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4 obligat">Precio particular vende:</label>
    <div class="controls col-xs-5 col-lg-6 col-sm-6">
        <?php
        echo $this->Form->input('Inmueble.precio_particular', array(
            'type' => 'number',
            'min' => 100,
            'max' => '9999999999',
            'class' => 'form-control',
            'label' => false
        ));
        ?>
    </div>
    <div class="controls col-xs-1 col-lg-1 col-sm-1">
        <input type="text" name="precio_particular_unid" class="form-control" disabled="disabled" value="<?php echo $moneda ?>">
    </div>
</div>
<br>
<?php
$alquilerNC = $info['Inmueble']['es_alquiler_nc'] == 't' && $info['Inmueble']['es_alquiler'];
$particularVende = isset($info['Inmueble']['tipo_contrato_id']) && $info['Inmueble']['tipo_contrato_id'] == 'PV';
if (!$solo_parvenca && !$alquilerNC && !$particularVende) {
?>
    <div id="HonorariosCompartidosInfo" class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4 obligat">Cesi&oacute;n de honorarios:</label>
        <div class="controls col-xs-5 col-lg-6 col-sm-6">
            <?php
            echo $this->Form->input('Inmueble.honor_compartidos', [
                'type' => 'number',
                'class' => 'form-control',
                'label' => false,
                'placeholder' => 'cantidad fija o porcentaje a recibir por el vendedor'
            ]);

            echo '<br>';
            if (isset($honorarios['hCedidosV'])) {
                $tHonorarios = 'Honorarios cedidos: <b>' . number_format($honorarios['hCedidosV'], 0, '', '.') . ' &euro;</b>. ';
                if ((int) $honorarios['hAgenciaV'] > 0 && (int) $honorarios['hCedidosV'] > (int) $honorarios['hAgenciaV']) {
                    $tHonorarios .= ' <span style="color:red">(el importe cedido es igual o superior al importe total de los honorarios agencia).</span>';
                }
                echo "$tHonorarios<br>";
            }
            if (isset($honorarios['hCedidosA'])) {
                $tHonorarios = 'Honorarios cedidos alquiler: <b>' . number_format($honorarios['hCedidosA'], 0, '', '.') . ' &euro;</b>. ';
                if ((int) $honorarios['hAgenciaA'] > 0 && (int) $honorarios['hCedidosA'] > (int) $honorarios['hAgenciaA']) {
                    $tHonorarios .= ' <span style="color:red">(el importe cedido es igual o superior al importe total de los honorarios agencia).</span>';
                }
                echo "$tHonorarios<br>";
            }
            ?>
        </div>
        <div class="controls col-xs-2 col-lg-2 col-sm-2">
            <?php
            $tiposUnid = ['%' => '% Honorarios', '#' => '% PVP', 'e' => $moneda];
            echo $this->Form->select('Inmueble.honor_compartidos_unid', $tiposUnid, ['class' => 'form-control', 'label' => false]);
            ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4">Honorarios comprador:</label>
        <div class="controls col-xs-2 col-lg-2 col-sm-2">
            <?php
            echo $this->Form->input('Inmueble.honor_comprador', array(
                'type' => 'number',
                'min' => 1,
                'max' => '999999',
                'class' => 'form-control',
                'label' => false
            ));
            ?>
        </div>
        <div class="controls col-xs-1 col-lg-1 col-sm-1">
            <?php echo $this->Form->select('Inmueble.honor_comprador_unid', array('e' => $moneda, '%' => '%'), array('class' => 'form-control', 'label' => false)); ?>
        </div>
        <div class="control-label col-xs-2 col-lg-2 col-sm-2">Ref. demandante:</div>
        <div class="controls col-xs-2 col-lg-2 col-sm-2">
            <?php
            echo $this->Form->input('Inmueble.ref_comprador', array(
                'type' => 'text',
                'maxlength' => 12,
                'class' => 'form-control',
                'label' => false
            ));
            ?>
        </div>
        <div class="controls col-xs-1 col-lg-1 col-sm-1">
            <button type="button" class="btn btn-default" id="buscarDemandante"><i class="glyphicon glyphicon-search"></i></button>
        </div>
    </div>
<?php
}
echo $this->App->horizontalTextarea(
    'Inmueble.observaciones_honorarios',
    'Observaciones honorarios:',
    ['type' => 'text', 'maxlength' => 256, 'placeholder' => 'observaciones honorarios']
);
echo '<hr>';
echo $this->App->horizontalInput('Inmueble.nombre_colaborador', 'Colaborador / prescriptor:', array(
    'type' => 'text',
    'maxlength' => 64,
    'placeholder' => 'nombre del colaborador o preescriptor'
));
?>
<div class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4">Honorarios colaborador:</label>
    <div class="controls col-xs-5 col-lg-6 col-sm-6">
        <?php
        echo $this->Form->input('Inmueble.honor_colaborador', array(
            'type' => 'number',
            'min' => 1,
            'max' => '100000',
            'class' => 'form-control',
            'label' => false,
            'placeholder' => 'escriba una cantidad fija o un porcentaje'
        ));
        ?>
    </div>
    <div class="controls col-xs-1 col-lg-1 col-sm-1">
        <?php echo $this->Form->select('Inmueble.honor_colaborador_unid', ['e' => $moneda, '%' => '%'], array('class' => 'form-control', 'label' => false)); ?>
    </div>
</div>
<hr>
<?php
echo $this->App->horizontalInput('Inmueble.observaciones', 'Observaciones internas:', [
    'type' => 'text',
    'rows' => 3,
    'placeholder' => 'ej. el propietario estará de viaje el mes que viene'
]);
?>
<br>
<?php
echo $this->App->horizontalInput('Inmueble.llaves', 'Observaciones llaves:', array(
    'type' => 'text',
    'maxlength' => 64,
    'placeholder' => 'ej. las llaves las tiene el portero'
));
?>
<div class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4">&nbsp;</label>
    <div class="controls col-xs-7 col-lg-8 col-sm-8">
        <?php
        echo $this->Form->checkbox('Inmueble.cartel', array('value' => 't', 'label' => 'Cartel'));
        echo $this->Form->checkbox('Inmueble.llaves_oficina', array('value' => 't', 'label' => 'Llaves oficina'));
        ?>
    </div>
</div>
<?php if ($visibleEnWeb && $info['Inmueble']['tipo_contrato_id'] != 'EV') { ?>
    <div class="row">
        <div class="col-xs-5 col-lg-4 col-sm-4"></div>
        <div class="col-xs-7 col-lg-8 col-sm-8">
            <h4>PUBLICACIONES</h4>
        </div>

    </div>
    <div class="row" style="margin-bottom: 10px">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4"><b>Publicar dirección:</b></label>
        <div class="col-xs-7 col-lg-8 col-sm-8">
            <p class="text-info" style="margin-bottom: 0">
                <?php
                $tipos = ['00' => 'Solo zona', '01' => 'Solo calle', '02' => 'Dirección completa'];
                echo $this->Form->select('Inmueble.publicar_direccion', $tipos, ['class' => 'form-control', 'label' => false]);
                ?>
            </p>
        </div>
    </div>

    <div class="form-group" style="margin-top:8px;">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4"><b>Web Alfa:</b></label>
        <div class="controls col-xs-7 col-lg-8 col-sm-8">
            <label class="checkbox">
                <input type="checkbox" name="destacado_web" id="id_destacado_web" value="t" <?php echo ($destacadoWeb == 't') ? 'checked="checked"' : '' ?>"> Destacado en mi Web</label>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-5 col-lg-4 col-sm-4"></div>
        <div class="col-xs-7 col-lg-8 col-sm-8">
            <p class="text-info" style="margin-bottom: 0"><em>use tecla "control" para seleccionar o desmarcar varios portales.</em></p>
        </div>
    </div>
    <?php
    $adicional = '<br><small><strong>Puede seleccionar hasta:</strong><br>25 en Pisos.com + Indomio.<br>2 Pisos.com exclusivo.<br>2 Pisos.com destacado.</small>';
    if (!isset($noMsgIdealista)) {
        $adicional .= '<br><small><strong>Idealista Online:</strong> <a href="javascript:info_idealistaOnline()">M&aacute;s&nbsp;info...</a></small>';
    }

    echo $this->App->horizontalSelect('Inmueble.Portal', "Portales inmobiliarios:$adicional", $portales, array('multiple' => 'multiple', 'size' => 11));
    echo $this->App->horizontalSelect('Inmueble.NoPortal', '', $noPortales, array('multiple' => 'multiple'));
} else {
    ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4">Publicación en Web y Portales:</label>
        <div class="controls col-xs-7 col-lg-8 col-sm-8">

            <div class="alert alert-warning" style="margin-top:5px">
                Grabar para verificar que se han cumplimentado los datos registrales / CRU y habilitar las opciones de publicación.
            </div>
        </div>
    </div>
<?php } ?>
<div class="row">
    <div class="col-xs-5 col-lg-4 col-sm-4"></div>
    <div class="col-xs-7 col-lg-8 col-sm-8">
        <p class="text-info"><em>Filtros adicionales.</em> <span style="color:red">[s&oacute;lo Central]</span></p>
    </div>
</div>
<?php
if ($profile['is_central']) {
    echo $this->App->horizontalSelect('Inmueble.CentralPortal', '', $centralPortales, ['multiple' => 'multiple']);
} else {
    echo $this->App->horizontalSelect(
        'Inmueble.CentralPortal',
        '',
        $centralPortales,
        ['name' => 'CentralPortal', 'multiple' => 'multiple', 'disabled' => 'disabled']
    );
}
?>
<div class="row">
    <div class="col-xs-5 col-lg-4 col-sm-4"></div>
    <div class="col-xs-7 col-lg-8 col-sm-8">
        <p class="text-info"><em>Observaciones internas.</em> <span style="color:red">[s&oacute;lo Central]</span></p>
    </div>
</div>
<?php
if ($profile['is_central']) {
    echo $this->App->horizontalInput('Inmueble.observaciones_central', '', ['rows' => 4, 'placeholder' => 'Motivo del filtro', 'maxlength' => '256']);
} else {
    echo $this->App->horizontalInput('Inmueble.observaciones_central', '', ['rows' => 4, 'disabled' => 'disabled']);
}
