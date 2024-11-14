<?php

// app/View/Agencias/add.ctp
$this->extend('/Common/view2');

$title = 'Agencia ' . $info['Agencia']['numero_agencia'] . ' - ' . $info['Agencia']['nombre_agencia'];
$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('agencias_left');
$this->end();

$this->start( 'header' );
?>
<script type="text/javascript">

    $(document).ready(function () {
        $("#mapResult").empty();
    });

    var map;
    function mapCallBack() {
        map = new Microsoft.Maps.Map('#mapResult', {
            disableZooming: true,
            mapTypeId: Microsoft.Maps.MapTypeId.road, zoom: 15});

                <?php if (!empty($info['Agencia']['coord_x']) && !empty($info['Agencia']['coord_y'])): ?>
        var center = new Microsoft.Maps.Location(<?php echo $info['Agencia']['coord_x'] ?>, <?php echo $info['Agencia']['coord_y'] ?>);
        map.setView({center: center})

        var pins = [];
        pins.push(new Microsoft.Maps.Pushpin(center, {icon: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png'}));
        map.entities.push(pins);

        $("#mapResult").css('height', '400px');
                <?php endif; ?>
    }
</script>
<?php
$this->end();
?>

<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Informaci&oacute;n de agencia</h3>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-xs-12 col-sm-6 ficha">
                <ul>
                <?php
                $this->Model->printIfExists($info, 'numero_agencia', array('label' => 'Número de agencia', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'nombre_agencia', array('label' => 'Nombre de la agencia', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'nombre_fiscal', array('label' => 'Nombre fiscal', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'cif', array('label' => 'CIF', 'model' => 'Agencia'));

                $this->Model->printIfExists($info, 'nombre_contacto', array('label' => 'Contacto:', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'email_contacto', array('label' => 'EMail:', 'format' => 'email', 'model' => 'Agencia'));
                ?>
                </ul>
            </div>
            <div class="col-xs-12 col-sm-6 ficha">
                <ul>
                <?php
                $this->Model->printIfExists($info, 'codigo_postal', array('label' => 'C. Postal', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'poblacion', array('label' => 'Población', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'provincia', array('label' => 'Provincia', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'nombre_calle', array('label' => 'Calle / vía', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, 'numero_calle', array('label' => 'Número de vía', 'model' => 'Agencia'));
                $this->Model->printIfExists($info, ['telefono1_contacto', 'telefono2_contacto'], ['label' => 'Teléfonos', 'format' => 'tel', 'model' => 'Agencia']);
                ?>
                </ul>
            </div>
        </div>

    </div>
</div>

<div id="mapResult"></div>
<hr>
<div class='text-right'>
    <?php
    echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver al listado', '/agencias/index', array('class' => 'btn btn-default btn-sm', 'escape' => false)) . "&nbsp;";

    if ($profile['is_central']) {
        $edit = 'edit/' . $info['Agencia']['id'];
        echo $this->Html->link('<i class="glyphicon glyphicon-edit"></i> edici&oacute;n', $edit, array('class' => 'btn btn-sm btn-default', 'escape' => false)) . "\n";
    }
    ?>
</div>
