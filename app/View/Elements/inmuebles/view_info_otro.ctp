<ul>
  <?php
  	$this->Model->printIfExists($info, 'ibi', array('label' => 'IBI', 'format' => 'currency'));
    $this->Model->printIfExists($info, 'basuras', array('label' => 'Tasa de basuras', 'format' => 'currency'));

    if (!empty($info['Otro']['tipologia_inmueble']) && !empty($tipologiasOtro[$info['Otro']['tipologia_inmueble']])) {
       echo '<li><span>Tipología</span>' . $tipologiasOtro[$info['Otro']['tipologia_inmueble']] . '.</li>';
    }

    $this->Model->printIfExists($info, 'anio_construccion', array('label' => 'Año', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'area_total', array('label' => 'Área total const.', 'model' => 'Otro', 'format' => 'area'));
    $this->Model->printIfExists($info, 'area_total_util', array('label' => 'Área total &uacute;til', 'model' => 'Otro', 'format' => 'area'));
    $this->Model->printIfExists($info, 'altura', array('label' => 'Altura', 'model' => 'Otro', 'format' => 'longitud'));
    $this->Model->printIfExists($info, 'plantas_edificio', array('label' => 'Plantas edificio', 'model' => 'Otro', 'format' => 'longitud'));
    $this->Model->printIfExists($info, 'plazas_parking', array('label' => 'Plazas parking', 'model' => 'Otro', 'format' => 'longitud'));

    $this->Model->printIfExists($info, 'numero_companeros_piso', array('label' => 'Número compañeros piso', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'numero_habitaciones', array('label' => 'Número de habitaciones', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'numero_banos', array('label' => 'Baños', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'numero_aseos', array('label' => 'Aseos', 'model' => 'Otro', 'format' => 'number'));

    $this->Model->printIfExists($info, 'edad_minima', array('label' => 'Edad mínima inquilinos', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'edad_maxima', array('label' => 'Edad máxima inquilinos', 'model' => 'Otro', 'format' => 'number'));
    $this->Model->printIfExists($info, 'estancia_minima', array('label' => 'Estancia mínima', 'model' => 'Otro', 'format' => 'number'));

    if (!empty($info['Otro']['tipo_cama']) && !empty($tiposCama[$info['Otro']['tipo_cama']])) {
       echo '<li><span>Tipo de cama</span>' . $tiposCama[$info['Otro']['tipo_cama']] . '.</li>';
    }
    if (!empty($info['Otro']['genero']) && !empty($generos[$info['Otro']['genero']])) {
       echo '<li><span>Género</span>' . $generos[$info['Otro']['genero']] . '.</li>';
    }
    if (!empty($info['Otro']['vistas_ventana']) && !empty($vistasVentana[$info['Otro']['vistas_ventana']])) {
       echo '<li><span>Vistas ventana</span>' . $vistasVentana[$info['Otro']['vistas_ventana']] . '.</li>';
    }
  ?>
</ul>
<ul>
    <?php
    $this->Model->printIfExists($info, '["Otro"]["ClasificacionEdificio"]', ['label' => 'Usos del edificio', 'model' => 'expression']);
    $this->Model->printBooleans($info, [
        '["Otro"]["EstadoConservacion"]["description"]' => 'estado',
        '["Otro"]["TipoTendedero"]["description"]' => 'tendedero'], ['model' => 'expression', 'label' => 'Características']);

    $this->Model->printIfExists($info, 'clasificacion_edificio_otro', array('label' => 'Otro tipo de uso', 'model' => 'Otro'));
    $this->Model->printIfExists($info, 'disponible_desde', array('label' => 'Disponible desde', 'model' => 'Otro'));
    $this->Model->printBooleans($info, [
        'inquilinos' => 'inquilinos',
        'accesible_24h' => 'accesible 24h',
        'vigilado_24h' => 'vigilancia 24h',
        'zona_carga_descarga' => 'zona de carga y descarga',
        'admite_mascotas' => 'admite mascotas',
        'posible_fumar' => 'se permite fumar',
        'admite_parejas' => 'admite parejas',
        'con_terraza' => 'con terraza',
        'con_trastero' => 'con trastero',
        'ascensor' => 'con ascensor',
        'propietario_vive_ahora' => 'el propietario vive ahora'], ['model' => 'Otro', 'label' => 'M&aacute;s info.']);
    ?>
</ul>
