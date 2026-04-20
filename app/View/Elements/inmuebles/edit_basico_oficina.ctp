<?php
echo $this->Form->hidden('Oficina.id');
echo $this->Form->hidden('Oficina.inmueble_id');
echo $this->App->horizontalRadio('Oficina.tipo_oficina_id', '<span>[*]</span> Tipo de oficina:', $tiposOficina, array('required' => 'true'));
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
    echo $this->Form->checkbox('Inmueble.es_traspaso', array('value' => 't', 'label' => 'traspaso'));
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
<div class="oculto InmuebleEsVenta InmuebleEsAlquiler InmuebleEsOpcionCompra InmuebleEsTraspaso">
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
				echo $this->Form->checkbox('Inmueble.es_alquiler_nc', array('value' => 't', 'label' => 'alquiler no compartido con otras oficinas', 'labelClass' => 'oculto InmuebleEsAlquiler'));
				?>
			</div>
		</div>
	</div>
	<?php
  echo $this->App->horizontalInput('Inmueble.precio_traspaso', '<span>[*]</span> Precio de traspaso:', array(
    'type' => 'number', 'required' => true, 'min' => 100, 'max' => 9999999999, 'divClass' => 'oculto InmuebleEsTraspaso', 'labelClass' => 'obligat'));
  echo $this->App->horizontalSelect('Inmueble.moneda_id', '<span>[*]</span> Moneda:', $monedas, array('labelClass' => 'obligat', 'style' => 'width:100px'));
  ?>
	<hr>
	<?php
	echo $this->App->horizontalInput('Inmueble.precio_venta_ini', 'Precio de venta inicial:', array('divClass' => 'oculto InmuebleEsVenta InmuebleEsOpcionCompra', 'disabled' => 'disabled'));
	echo $this->App->horizontalInput('Inmueble.precio_alquiler_ini', 'Precio de alquiler inicial:', array('divClass' => 'oculto InmuebleEsAlquiler InmuebleEsOpcionCompra', 'disabled' => 'disabled'));
	echo $this->App->horizontalInput('Inmueble.precio_traspaso_ini', 'Precio de traspaso:', array('divClass' => 'oculto InmuebleEsTraspaso', 'disabled' => 'disabled'));
	?>
</div>
<!-- Gastos de comunidad -->
<?php
echo $this->App->horizontalInput('Oficina.gastos_comunidad', 'Gastos de comunidad:', array('type' => 'number', 'div' => false, 'min' => 5, 'max' => 10000));
echo $this->App->horizontalInput('Inmueble.ibi', 'IBI (&euro; / a&ntilde;o):', ['type' => 'number', 'div' => false, 'max' => 99999]);
echo $this->App->horizontalInput('Inmueble.basuras', 'Tasa de basuras (&euro; / a&ntilde;o):', ['type' => 'number', 'div' => false, 'max' => 99999]);
