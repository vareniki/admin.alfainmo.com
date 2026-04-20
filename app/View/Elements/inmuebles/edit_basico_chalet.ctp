<?php
echo $this->Form->hidden('Chalet.id');
echo $this->Form->hidden('Chalet.inmueble_id');
echo $this->App->horizontalRadio('Chalet.tipo_chalet_id', '<span>[*]</span> Tipo de chalet/casa rústica:', $tiposChalet, array('required' => 'true'));
?>
<div class="form-group">
  <label class="control-label col-xs-5 col-lg-4 col-sm-4"><span>[*]</span> Operaci&oacute;n:</label>
  <div class="controls col-xs-7 col-lg-8 col-sm-8" id="tipoOperacion" style="display: inline-block">
    <?php
    echo $this->Form->checkbox('Inmueble.es_venta', array('value' => 't', 'label' => 'venta'));

	echo '<div class="oculto InmuebleEsVenta">';
	echo $this->Form->checkbox('Inmueble.es_nuda_propiedad', array('value' => 't', 'label' => 'venta - nuda propiedad'));
	echo $this->Form->checkbox('Inmueble.es_proindiviso', array('value' => 't', 'label' => 'venta - proindiviso'));
	echo '</div>';
	?>
	  <div class="oculto InmuebleEsNudaPropiedad InmuebleEsProindiviso" style="color: #777; font-style: italic; margin: 5px 0">
		  Informa en el campo de «Descripción detallada» las condiciones de la Nuda Propiedad / Proindiviso
	  </div>
	  <?php
    echo $this->Form->checkbox('Inmueble.es_alquiler', array('value' => 't', 'label' => 'alquiler'));
    echo $this->Form->checkbox('Inmueble.es_opcion_compra', array('value' => 't', 'label' => 'opción a compra'));
	echo '<div class="oculto InmuebleEsVenta">';
	echo $this->Form->checkbox('Inmueble.en_rentabilidad', array('value' => 't', 'label' => 'en rentabilidad'));
	?>
	  <div style="color: #777; font-style: italic; margin-bottom: 5px">
              <a href='javascript:alertaRentabilidad()'>+ INFO</a>
	  </div>
	  <?php
	echo '</div>';
    echo $this->Form->checkbox('Inmueble.es_promocion', array('value' => 't', 'label' => 'promoción obra nueva'));
    echo $this->Form->checkbox('Chalet.es_vpo', array('value' => 't', 'label' => 'vpo'));
    ?>
	  <div id="MensajeVPO" class="oculto" style="margin-top:5px">
              <div class="alert alert-warning" role="alert">
			  Has marcado VPO. Este inmueble no se publicará en la Web de Alfa ni resto de portales.
			  Deberás remitir a <a href="mailto:info@alfainmo.com">info@alfainmo.com</a> la documentación que acredite
			  que se está publicando el inmueble dentro de los precios máximos autorizados por el organismo competente,
			  para desfiltrar y publicar el inmueble.
              </div>
	  </div>
	  <?php
	  $placeholder = '<a href="javascript:ayudaProductoBancario()">+INFO</a>';
	  echo $this->Form->checkbox('Inmueble.es_activo_bancario', array('value' => 't', 'label' => "comercialización conjunta/producto bancario&nbsp;&nbsp;$placeholder"));
	  ?>
  </div>
</div>
<?php
echo $this->App->horizontalInput('Inmueble.nombre_promocion', '<span>[*]</span> Nombre de la promoción:', array(
  'required' => true, 'maxlength' => 64, 'divClass' => 'oculto divEsPromocion'));
echo $this->App->horizontalInput('Inmueble.entrega_promocion', 'Entrega aproximada:', array(
  'type' => 'text', 'maxlength' => 64, 'placeholder' => 'escriba una fecha aproximada de entrega', 'divClass' => 'oculto divEsPromocion'));
?>
<div class="oculto InmuebleEsVenta InmuebleEsAlquiler InmuebleEsOpcionCompra">
  <br>
  <?php
  echo $this->App->horizontalInput('Inmueble.precio_venta', '<span>[*]</span> Precio de venta:', array(
    'type' => 'number', 'required' => true, 'min' => 100, 'max' => 9999999999, 'divClass' => 'oculto InmuebleEsVenta InmuebleEsOpcionCompra', 'labelClass' => 'obligat'));

  echo $this->App->horizontalInput('Inmueble.precio_alquiler', '<span>[*]</span> Precio de alquiler:', array(
    'type' => 'number', 'required' => true, 'min' => 10, 'max' => 9999999, 'divClass' => 'oculto InmuebleEsAlquiler InmuebleEsOpcionCompra', 'labelClass' => 'obligat'));
?>
	<div class="oculto InmuebleEsAlquiler">
		<div class="form-group">
			<label class="control-label col-xs-5 col-lg-4 col-sm-4"></label>
			<div class="controls col-xs-7 col-lg-8 col-sm-8">
				<?php
				echo $this->Form->checkbox('Inmueble.es_alquiler_vacacional', array('value' => 't', 'label' => 'alquiler vacacional'));
				?>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-xs-5 col-lg-4 col-sm-4">&Iacute;ndice precio alquiler:</label>
			<div class="controls col-xs-2 col-lg-2 col-sm-2">
				<?php
				echo $this->Form->input('Chalet.i_precio_alquiler', array(
						'type' => 'number', 'min' => 1, 'max' => '99', 'maxlength' => '2', 'class' => 'form-control', 'label' => false));
				?>
			</div>
			<div class="controls col-xs-5 col-lg-6 col-sm-6">
				<a href="http://agenciahabitatge.gencat.cat/indexdelloguer/" target="_blank">(Consulta &Iacute;ndice de Precios M&aacute;ximo – S&Oacute;LO CATALU&Ntilde;A)</a>
				&nbsp;&nbsp;&nbsp;<a href="https://www.alfainmo.com/descargas/ley-alquiler-catalunya.pdf" target="_blank" style="color:red">+ INFO</a>
			</div>
		</div>
		<div class="form-group">
			<label class="control-label col-xs-5 col-lg-4 col-sm-4"></label>
			<div class="controls col-xs-7 col-lg-8 col-sm-8">
				<?php
				echo $this->Form->checkbox('Inmueble.es_alquiler_nc', array('value' => 't', 'label' => 'alquiler no compartido con otras oficinas', 'labelClass' => 'oculto InmuebleEsAlquiler'));
				?>
			</div>
		</div>
	</div>
<?php
  echo $this->App->horizontalSelect('Inmueble.moneda_id', '<span>[*]</span> Moneda:', $monedas, array('labelClass' => 'obligat', 'style' => 'width:100px'));
  ?>
	<hr>
	<?php
	echo $this->App->horizontalInput('Inmueble.precio_venta_ini', 'Precio de venta inicial:', array('divClass' => 'oculto InmuebleEsVenta InmuebleEsOpcionCompra', 'disabled' => 'disabled'));
	echo $this->App->horizontalInput('Inmueble.precio_alquiler_ini', 'Precio de alquiler inicial:', array('divClass' => 'oculto InmuebleEsAlquiler InmuebleEsOpcionCompra', 'disabled' => 'disabled'));
	?>

</div>
<!-- Gastos de comunidad e IBI -->
<?php
echo $this->App->horizontalInput('Chalet.gastos_comunidad', 'Gastos de comunidad:', array('type' => 'number', 'div' => false, 'min' => 5, 'max' => 10000));
echo $this->App->horizontalInput('Inmueble.ibi', 'IBI (&euro; / a&ntilde;o):', ['type' => 'number', 'div' => false, 'max' => 99999]);
echo $this->App->horizontalInput('Inmueble.basuras', 'Tasa de basuras (&euro; / a&ntilde;o):', ['type' => 'number', 'div' => false, 'max' => 99999]);

