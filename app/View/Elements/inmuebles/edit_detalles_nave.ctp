<?php $this->start('header'); ?>
<script type="text/javascript">
  var $traspasoCheck;
  $(document).ready(function() {
    if ($("#NaveTipoCalefaccionId").val() != '') {
      $(".subtipoCalefaccion").show();
    } else {
      $(".subtipoCalefaccion").hide();
    }
    $("#NaveTipoCalefaccionId").on("change", function() {
      if (this.value != '') {
        $(".subtipoCalefaccion").show();
      } else {
        $(".subtipoCalefaccion").hide();
      }
    });
  });
</script>
<?php $this->end(); ?>
<div class="row">
  <div class="col-xs-5 col-lg-4 col-sm-4"></div>
  <div class="col-xs-7 col-lg-8 col-sm-8"><p class="text-info"><em>use tecla "control" para seleccionar o desmarcar varios suelos.</em></p></div>
</div>
<?php echo $this->App->horizontalSelect('Inmueble.TipoSuelo', 'Suelos:', $tiposSuelo, array('size' => '9', 'multiple' => 'multiple')); ?>
<div class="row">
  <div class="col-xs-5 col-lg-4 col-sm-4"></div>
  <div class="col-xs-7 col-lg-8 col-sm-8"><p class="text-info"><em>use tecla "control" para seleccionar o desmarcar varias puertas.</em></p></div>
</div>
<?php echo $this->App->horizontalSelect('Inmueble.TipoPuerta', 'Puertas:', $tiposPuerta, array('size' => '4', 'multiple' => 'multiple')); ?>
<div class="row">
  <div class="col-xs-5 col-lg-4 col-sm-4"></div>
  <div class="col-xs-7 col-lg-8 col-sm-8"><p class="text-info"><em>use tecla "control" para seleccionar o desmarcar varias ventanas.</em></p></div>
</div>
<?php
echo $this->App->horizontalSelect('Inmueble.TipoVentana', 'Ventanas:', $tiposVentana, array('size' => '12', 'multiple' => 'multiple'));
echo $this->App->horizontalSelect('Nave.tipo_calefaccion_id', 'Calefacci&oacute;n:', $tiposCalefaccion, array('size' => 4, 'empty' => true));
echo $this->App->horizontalInput('Nave.subtipo_calefaccion', 'Tipo de calefacción:', array('datalist' => $subtiposCalefaccion, 'divClass' => 'subtipoCalefaccion oculto', 'placeholder' => 'puede escribir o seleccionar haciendo doble click.'));
echo $this->App->horizontalSelect('Nave.tipo_aa_id', 'Aire acondicionado:', $tiposAA, array('size' => 4, 'empty' => true));
echo $this->App->horizontalSelect('Nave.tipo_agua_caliente_id', 'Agua caliente:', $tiposAguaCaliente, array('size' => 3, 'empty' => true));


?>
<div class="form-group">
  <label class="control-label col-md-5 col-lg-4 col-sm-4">Detalles:</label>
  <div class="col-md-7 col-lg-8 col-sm-8">
    <?php
    echo $this->Form->checkbox('Nave.con_almacen', array('value' => 't', 'label' => 'almacén'));
    echo $this->Form->checkbox('Nave.con_cocina_equipada', array('value' => 't', 'label' => 'cocina equipada'));
    echo $this->Form->checkbox('Nave.con_salida_humos', array('value' => 't', 'label' => 'salida de humos'));
    ?>
  </div>
</div>

<div class="form-group">
  <label class="control-label col-md-5 col-lg-4 col-sm-4">Seguridad:</label>
  <div class="col-md-7 col-lg-8 col-sm-8">
    <?php
    echo $this->Form->checkbox('Nave.con_puerta_seguridad', array('value' => 't', 'label' => 'puerta de seguridad'));
    echo $this->Form->checkbox('Nave.con_camaras_seguridad', array('value' => 't', 'label' => 'cámaras de seguridad'));
    echo $this->Form->checkbox('Nave.con_alarma', array('value' => 't', 'label' => 'alarma'));
    echo $this->Form->checkbox('Nave.con_vigilancia_24h', array('value' => 't', 'label' => 'vigilancia 24h'));
    ?>
  </div>
</div>
<?php
$enTramite = $info['Nave']['calificacion_energetica_id'] == null || $info['Nave']['calificacion_energetica_id'] == '00';
$obligat = (!$enTramite && $info['Nave']['calificacion_energetica_id'] != '10') ? ' obligat':'';

echo $this->App->horizontalSelect('Nave.calificacion_energetica_id', 'Calificaci&oacute;n consumo de energ&iacute;a:', $califEnergeticas, ['size' => 9, 'labelClass' => 'obligat']);
if ($enTramite) {
	echo '<div class="form-group">
		<label class="control-label col-xs-5 col-lg-4 col-sm-4"></label>
		<div class="controls col-xs-7 col-lg-8 col-sm-8" style="color:red"><i>Recordamos que la Normativa de Consumo exige que todo inmueble
		comercializado debe disponer de su Certificado Energético publicado,
		pudiendo implicar importantes sanciones económicas en caso de inspección.</i></div>
		</div>';
}
echo $this->App->horizontalInput('Nave.consumo_energia', 'Consumo de energ&iacute;a:<br><span>(kwh/m<sup>2</sup> a&ntilde;o)', ['maxlength' => 6, 'labelClass' => "energia text-info$obligat"]);
echo $this->App->horizontalSelect('Nave.calificacion_emisiones_id', 'Calificaci&oacute;n de emisiones:', $califEmisiones, [ 'size' => 8, 'empty' => true, 'labelClass' => "energia$obligat" ] );
echo $this->App->horizontalInput('Nave.emisiones_co2', 'Emisiones CO<sub>2</sub>:<br><span>(kg CO/m<sup>2</sup> a&ntilde;o)</span>', ['maxlength' => 6, 'labelClass' => "energia text-info$obligat"]);

echo $this->App->horizontalInput('Nave.indice_energetico', 'Índice energético: <br><span>(obligatorio Pa&iacute;s Vasco)</span>', array('maxlength' => 6, 'labelClass' => 'text-info'));
echo $this->App->horizontalInput('Nave.num_registro_energetico', 'N. Registro energético:<br><span>(obligatorio Pa&iacute;s Vasco)</span>', array('maxlength' => 50, 'labelClass' => 'text-info'));

echo $this->App->horizontalSelect('Inmueble.calidad_precio', 'Calidad / precio:', array('' => '') + $calidadPrecio, array('size' => '4'));
