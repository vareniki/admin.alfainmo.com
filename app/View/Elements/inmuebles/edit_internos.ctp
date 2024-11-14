<?php
$this->start('header');
?>
<script type="text/javascript">

    $(document).ready(function () {
        $("#registrales input").attr("disabled", $("#InmuebleSinDatosRegistrales").is(':checked'));
        $("#InmuebleSinDatosRegistrales").on("click", function () {
            $("#registrales input").attr("disabled", this.checked);
        });
    });
</script>
<?php
$this->end();
?>
<h3 class="section">Datos registrales</h3>
<p class="text-info text-center">Los datos registrales o CRU son obligatorios para que los inmuebles se publiquen en Web y salgan publicados en los portales, excepto alquileres.</p>
<div id="registrales">
    <?php
    echo $this->App->horizontalInput('Inmueble.registro_de', 'Registro de:', array('maxlength' => 32, 'labelClass' => 'obligat-web'));
    echo $this->App->horizontalInput('Inmueble.registro_numero', 'Registro número:', array('type' => 'number', 'type' => 'number', 'min' => 1, 'maxlength' => 4, 'labelClass' => 'obligat-web'));
    echo $this->App->horizontalInput('Inmueble.registro_tomo', 'Tomo:', array('type' => 'number', 'min' => 1, 'maxlength' => 4, 'labelClass' => 'obligat-web'));
    echo $this->App->horizontalInput('Inmueble.registro_finca', 'Finca:', array('maxlength' => 32, 'labelClass' => 'obligat-web'));
    echo $this->App->horizontalInput('Inmueble.registro_libro', 'Libro:', array('type' => 'number', 'min' => 1, 'maxlength' => 5, 'labelClass' => 'obligat-web'));
    echo $this->App->horizontalInput('Inmueble.registro_folio', 'Folio:', array('type' => 'number', 'min' => 0, 'maxlength' => 4, 'labelClass' => 'obligat-web'));
    echo '<hr>';
    echo $this->App->horizontalInput('Inmueble.registro_m2', 'M2 Registro:', array('type' => 'number', 'min' => 1, 'maxlength' => 10));
    ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4">&nbsp;</label>
        <div class="controls col-xs-7 col-lg-8 col-sm-8">
            <a href="https://www.registradores.org/el-colegio/registro-de-la-propiedad" target="_blank">PEDIR NOTA SIMPLE</a>
        </div>
    </div>
</div>
<div class="codRegistroUnico">
	<?php echo $this->App->horizontalInput('Inmueble.cod_registro_unico', 'C&oacute;digo de registro &uacute;nico (CRU):', ['maxlength' => 14, 'labelClass' => 'obligat-web']); ?>
	<div class="form-group">
		<label class="control-label col-xs-5 col-lg-4 col-sm-4">&nbsp;</label>
		<div class="controls col-xs-7 col-lg-8 col-sm-8"><a href="https://terrenos.es/blog/codigo-registral-unico-que-es-y-donde-encontrarlo" target="_blank">¿Qué es el código registral único?</a></div>
	</div>
</div>
