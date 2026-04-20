<?php $subinfo = $this->Inmuebles->getSubtipoInfo( $info ); ?>
[cs_row marginless_columns="false"]
[column type="1/2"]
<?php
	if ( !empty($info['Inmueble']['descripcion']) || !empty($info['Inmueble']['observaciones_pvi'])) {
		echo '[custom_headline type="left" level="h3" looks_like="h6" accent="true" class="mtn mbm"]Descripci&oacute;n[/custom_headline]';

		if ($pvi == 'N') {
          $this->Model->printIfExists( $info, 'descripcion', array( 'tag' => 'p' ) );
        } else {
          $this->Model->printIfExists( $info, 'observaciones_pvi', array( 'tag' => 'p' ) );
        }

		if (!empty($info['Inmueble']['video'])) {

          $videos = $this->Inmuebles->parseVideos($info['Inmueble']['video']);

          $i=1;
          foreach($videos[0] as $video) {
            echo "<p style='text-align: center; font-size: 20px'><a href='$video' target='_blank'>VER V&Iacute;DEO $i</a></p><br>";
            $i++;
          }

          if ($pvi == 'S') {
            if ( isset( $videos[1] ) ) {
              foreach ( $videos[1] as $video ) {
                echo "<p style='text-align: center; font-size: 20px'><a href='$video' target='_blank'>VER V&Iacute;DEO $i</a></p><br>";
                $i ++;
              }
            }
          }

		}
}?><br>
[custom_headline type="left" level="h3" looks_like="h6" accent="true" class="mtn mbm"]Localizaci&oacute;n[/custom_headline]
<p><?php
  $ciudad = $this->Inmuebles->printCiudad( $info );
  if (!empty($ciudad)) { echo $ciudad; }
?>
</p>
<br>[custom_headline type="left" level="h3" looks_like="h6" accent="true" class="mtn mbm"]Contacto[/custom_headline]
%datos_agencia%
[/column]
[column type="1/2" last="true"]
<div class="info-ficha">
    [custom_headline type="left" level="h3" looks_like="h6" accent="true" class="mtn mbm"]Informaci&oacute;n[/custom_headline]
<?php
	$adicional = '';
	echo $this->Inmuebles->printDescripcion( $info, $adicional );
	?>
<ul>
	<?php
	if ( $info['Inmueble']['es_venta'] == 't' ) {

	    $campo = ($pvi == 'S') ? 'precio_particular' : 'precio_venta';
		$this->Model->printIfExists( $info, $campo, array(
				'label'  => 'Precio de venta',
				'format' => 'currency'
		) );
	}
	if ( $info['Inmueble']['es_alquiler'] == 't' || $info['Inmueble']['es_opcion_compra'] == 't' ) {
		$this->Model->printIfExists( $info, 'precio_alquiler', array(
				'label'  => 'Precio de alquiler',
				'format' => 'currency'
		) );
	}
	if ( $info['Inmueble']['es_traspaso'] == 't' ) {
		$this->Model->printIfExists( $info, 'precio_traspaso', array(
				'label'  => 'Precio de traspaso',
				'format' => 'currency'
		) );
	}
	if ( $info['Inmueble']['es_opcion_compra'] == 't' ) {
		echo '<p class="text-info">(el inmueble tiene opci&oacute;n a compra)</p>';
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
if ( $info['Inmueble']['es_promocion'] == 't' ) {
	echo '<p class="text-info">El inmueble forma parte de una promoci&oacute;n.</p>';
	echo '<ul>';
	$this->Model->printIfExists( $info, 'nombre_promocion', array( 'label' => 'Nombre promoci&oacute;n: ' ) );
	$this->Model->printIfExists( $info, 'entrega_promocion', array( 'label' => 'Entrega promoci&oacute;n: ' ) );
	echo '</ul>';
}

if ( isset($tipoInmueble) ) {
	echo $this->element( "inmuebles/view_info_$tipoInmueble" );
}
?>
</div>
[/column]
[/cs_row]
[cs_row marginless_columns="true"]
[column type="1/1" last="true"]
<hr>
[block_grid type="four-up"]
<?php
$images = $this->Inmuebles->getAllImages( $info, array( 'no_forzar' => true ) );
foreach ( $images as $image ):
  $src_g = str_replace('/g/', '/gw/', $image['src-g']);
  ?>
    [block_grid_item]
    [image src="https://admin.alfainmo.com<?php echo $src_g ?>" link="true" type="thumbnail" lightbox_thumb="https://admin.alfainmo.com<?php echo $image['src-m'] ?>"]
    [/block_grid_item]
<?php endforeach; ?>
[lightbox thumbnails="true"]
[/block_grid]
[/column]
[/cs_row]