<?php

if ($info['Otro']['tipo_otro_id'] == '05') {
    echo $this->App->horizontalSelect('Otro.tipologia_inmueble', 'Tipología inmueble compartido:', $tipologiasOtro, ['labelClass' => 'obligat']);
  }
  echo $this->App->horizontalInput('Otro.area_total', 'Inmueble - Área total constru&iacute;da (m&sup2;):', array('min' => 0, 'maxlength' => 5, 'labelClass' => 'obligat'));
  
  if ($info['Otro']['tipo_otro_id'] == '05') {
    echo $this->App->horizontalInput('Otro.numero_companeros_piso', 'Total compa&ntilde;eros de piso:', array('min' => 0, 'max' => 99, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.numero_habitaciones', 'Habitaciones:', array('min' => 0, 'max' => 99, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.numero_banos', 'Baños:', array('min' => 0, 'max' => 99, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.numero_aseos', 'Aseos:', array('min' => 0, 'max' => 99, 'maxlength' => 2));
    echo $this->App->horizontalSelect('Otro.tipo_tendedero_id', 'Tendedero:', $tiposTendedero, array('size' => '3', 'empty' => true)); 
    echo $this->App->horizontalSelect('Otro.tipo_cama', 'Tipo de cama incluida:', $tiposCama, array('size' => '4', 'labelClass' => 'obligat'));
    echo $this->App->horizontalSelect('Otro.vistas_ventana', 'Vistas ventana:', $vistasVentana, array('size' => '3', 'labelClass' => 'obligat'));
    echo $this->App->horizontalSelect('Otro.genero', 'Género:', $generos, array('size' => '3'));
    echo $this->App->horizontalInput('Otro.disponible_desde', 'Disponible desde:<br><span>(ej: 2023-04)</span>', 
            array('minlength' => 7, 'maxlength' => 7, 'placeholder' => 'aaaa-mm', 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.edad_minima', 'Edad m&iacute;nima inquilinos:', 
            array('min' => 18, 'max' => 99, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.edad_maxima', 'Edad m&aacute;xima inquilinos:', 
            array('min' => 18, 'max' => 99, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.estancia_minima', 'Estancia m&iacute;nima (1 a 6 meses):', 
            array('min' => 1, 'max' => 6, 'maxlength' => 1, 'labelClass' => 'obligat'));
    ?>

<div class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4"></label>
    <div class="controls col-xs-7 col-lg-8 col-sm-8">
    <?php
        echo $this->Form->checkbox('Otro.con_terraza', array('value' => 't', 'label' => 'con terraza'));
        echo $this->Form->checkbox('Otro.con_trastero', array('value' => 't', 'label' => 'con trastero'));
        echo $this->Form->checkbox('Otro.ascensor', ['value' => 't', 'label' => 'ascensor']);
    ?>
    </div>
</div>
<div class="form-group">
  <label class="control-label col-md-5 col-lg-4 col-sm-4">Varios:</label>
  <div class="col-md-7 col-lg-8 col-sm-8">
    <?php
    echo $this->Form->checkbox('Otro.admite_mascotas', ['value' => 't', 'label' => 'admite mascotas']);
    echo $this->Form->checkbox('Otro.posible_fumar', ['value' => 't', 'label' => 'se puede fumar']);
    echo $this->Form->checkbox('Otro.admite_parejas', ['value' => 't', 'label' => 'admite parejas']);
    echo $this->Form->checkbox('Otro.propietario_vive_ahora', ['value' => 't', 'label' => 'el propietario vive ahora']);
    ?>
  </div>
</div>
 <?php
  }

  if ($info['Otro']['tipo_otro_id'] != '05') {
    echo $this->App->horizontalInput('Otro.area_total_util', 'Área total &uacute;til (m&sup2;):', array('min' => 0, 'maxlength' => 5));
    echo $this->App->horizontalInput('Otro.altura', 'Altura (m):', array('min' => 0, 'maxlength' => 5));
    echo $this->App->horizontalInput('Otro.plantas_edificio', 'Plantas edificio:', array('min' => 0, 'max' => 57, 'maxlength' => 2, 'labelClass' => 'obligat'));
    echo $this->App->horizontalInput('Otro.plazas_parking', 'Plazas de parking:', array('min' => 0, 'max' => 999, 'maxlength' => 3));
  }
  
  echo $this->App->horizontalInput('Otro.anio_construccion', 'A&ntilde;o de construcci&oacute;n:', array('maxlength' => 4, 'datalist' => 'aniosList', 'type' => 'text', 'labelClass' => 'obligat'));
  echo $this->App->horizontalSelect('Otro.estado_conservacion_id', 'Estado de conservaci&oacute;n:', $estadosConservacion, array('size' => 4));
