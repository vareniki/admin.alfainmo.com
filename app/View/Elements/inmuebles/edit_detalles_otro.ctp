<script type="text/javascript">
    $(document).ready(function() {
        // Si hay cambios en calificación energética
        $("#OtroClasificacionEdificio").on("change", function () {
            if ($.inArray('06', $(this).val()) >= 0) {
                $(".clasificacionOtro").show();
                $(".OtroClasificacionEdificioOtro").addClass("obligat");
            } else {
                $(".clasificacionOtro").hide();
                $(".OtroClasificacionEdificioOtro").removeClass("obligat");
            }
        });
        
        if ($.inArray('06', $("#OtroClasificacionEdificio").val()) >= 0) {
            $(".clasificacionOtro").show();
            $(".clasificacionOtro").addClass("obligat");
        } else {
            $(".clasificacionOtro").hide();
            $(".clasificacionOtro").removeClass("obligat");
        }

    });
</script>

<?php
if ($info['Otro']['tipo_otro_id'] == '03') { ?> 
<div class="row">
  <div class="col-xs-5 col-lg-4 col-sm-4"></div>
  <div class="col-xs-7 col-lg-8 col-sm-8"><p class="text-info"><em>use tecla "control" para seleccionar o desmarcar varias ventanas.</em></p></div>
</div>
<?php
    echo $this->App->horizontalSelect('Otro.ClasificacionEdificio', 'Usos del edificio:', $clasificacionesEdificio, ['size' => '6', 'multiple' => 'multiple', 'labelClass' => 'obligat']);
    echo $this->App->horizontalInput('Otro.clasificacion_edificio_otro', 'Otro uso:', ['divClass' => 'clasificacionOtro oculto', 'placeholder' => 'clasificación del edificio.']);
    if ($info['Inmueble']['en_rentabilidad'] == 't' && $info['Inmueble']['es_venta'] == 't') {
        echo $this->App->horizontalSelect('Otro.inquilinos', 'Inquilinos:', ['t' => 'SI', '' => 'NO'], []);
    }
}
if ($info['Otro']['tipo_otro_id'] != '05') {
echo $this->App->horizontalSelect('Inmueble.calidad_precio', 'Calidad / precio:', array('' => '') + $calidadPrecio, array('size' => '4')); ?>
<div class="form-group">
  <label class="control-label col-md-5 col-lg-4 col-sm-4">Seguridad:</label>
  <div class="col-md-7 col-lg-8 col-sm-8">
    <?php
    echo $this->Form->checkbox('Otro.accesible_24h', ['value' => 't', 'label' => 'accesible 24h']);
    echo $this->Form->checkbox('Otro.vigilado_24h', ['value' => 't', 'label' => 'vigilancia 24h']);
    ?>
  </div>
</div>
<div class="form-group">
  <label class="control-label col-xs-5 col-lg-4 col-sm-4">Precio medio / m<sup>2</sup>:</label>
  <div class="controls col-xs-7 col-lg-8 col-sm-8" id="InmueblePrecioMetro" style="padding-top:7px">
    <?php echo $this->Inmuebles->getPrecioMedioMetro($info, null); ?>
  </div>
</div>
<div class="form-group">
  <label class="control-label col-md-5 col-lg-4 col-sm-4">Varios:</label>
  <div class="col-md-7 col-lg-8 col-sm-8">
    <?php
    echo $this->Form->checkbox('Otro.zona_carga_descarga', ['value' => 't', 'label' => 'zona carga/descarga']);
    ?>
  </div>
</div>
<?php } ?>