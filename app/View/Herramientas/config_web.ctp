<?php
// app/View/Inmuebles/add.ctp
$this->extend('/Common/view2');

$this->start('sidebar');
$this->end();

echo $this->Form->create(false, array('id' => 'editForm', 'url' => 'config_web', 'class' => 'form-horizontal aviso'));
echo $this->Form->hidden('Agencia.id', array('value' => $agencia['Agencia']['id']));

echo $this->Form->hidden('Agencia.imagen1', [ 'id' => 'imagen1_fld']);
echo $this->Form->hidden('Agencia.imagen2', [ 'id' => 'imagen2_fld']);
echo $this->Form->hidden('Agencia.imagen3', [ 'id' => 'imagen3_fld']);
echo $this->Form->hidden('Agencia.imagen4', [ 'id' => 'imagen4_fld']);
echo $this->Form->hidden('Agencia.imagen_oficina', [ 'id' => 'imagen_oficina_fld']);

$this->start('header');

echo $this->Html->css(['//ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/themes/base/jquery-ui.min.css'], null, ['inline' => false]);
echo $this->Html->script(['//ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.min.js']);
?>
<style>
	.my-box {
		border: 1px solid #EEE;
		border-radius: 3px;
		padding: 10px;
		height: 100%;
	}
</style>
<script type="text/javascript">

	function getGalleryOrderedIds() {
		var j = 0;
		var ids = new Array();
		var elements = $('ul.image-gallery li.panel');
		for (var i = 0; i < elements.length; i++) {
			var itemprop = elements[i].getAttribute("itemprop");
			if (itemprop != null) {
				ids[j++] = itemprop;
			}
		}
		return ids.toString();
	}

	function initGallerySort(ajaxUrl) {

		$("ul.image-gallery").sortable({
			revert: true,
			update: function () {
				$.ajax({
					type: "GET",
					url: ajaxUrl + getGalleryOrderedIds()
				});

			}
		});
	}

	$(document).ready(function() {
		const imagen1 = document.getElementById('imagen1');
		const imagen1_fld = document.getElementById('imagen1_fld');
		imagen1.src = imagen1_fld.value;
		imagen1.style.display = 'block';

		const imagen2 = document.getElementById('imagen2');
		const imagen2_fld = document.getElementById('imagen2_fld');
		imagen2.src = imagen2_fld.value;
		imagen2.style.display = 'block';

		const imagen3 = document.getElementById('imagen3');
		const imagen3_fld = document.getElementById('imagen3_fld');
		imagen3.src = imagen3_fld.value;
		imagen3.style.display = 'block';

		const imagen4 = document.getElementById('imagen4');
		const imagen4_fld = document.getElementById('imagen4_fld');
		imagen4.src = imagen4_fld.value;
		imagen4.style.display = 'block';

		const imagen_oficina = document.getElementById('imagen_oficina');
		const imagen_oficina_fld = document.getElementById('imagen_oficina_fld');
		imagen_oficina.src = imagen_oficina_fld.value;
		imagen_oficina.style.display = 'block';

		initGallerySort('<?php echo $this->Html->assetUrl('/herramientas/sortDestacados/') ?>');

	});

	function eliminarImagenOficina() {
		const imagen = document.getElementById('imagen_oficina');
		const field = document.getElementById('imagen_oficina_fld');
		imagen.src = '';
		field.value = '';
	}

	function eliminarInfoFoto(numero) {
		const imagen = document.getElementById('imagen' + numero);
		const url = document.getElementById('AgenciaLinkImagen' + numero);
		const field = document.getElementById('imagen' + numero + '_fld');
		imagen.src = '';
		url.value = '';
		field.value = '';
	}

    function info_certificadoEnergetico() {
        alert("El responsable del contenido de la publicidad de tu página Web eres tú. Por ello, se inactiva esta opción para publicar"
                + " sólo los inmuebles que cumplan con la Normativa de Consumo relativa a la obligatoriedad de publicar inmuebles"
                + " con el certificado energético.\n\nSi deseas publicar toda la base de datos, aunque no dispongan de Certificado Energético,"
                + " activa esta opción.");
    }

	function info_expFotocasa() {
		alert("Antes de activar el volcado, tendrás que solicitar a tu gestor comercial de Fotocasa, esta posibilidad, para que lo habiliten internamente."
		+ "\n\nDespués podrás optar por exportar todo, o solamente lo que hayas seleccionado. En la ficha del inmueble quedaría habilitada la opción de publicidad Fotocasa.");
	}

    function info_textoHonorarios() {
        alert("Este espacio se puede utilizar para poner mensajes en tu web,"
                + " como NO COBRAMOS HONORARIOS AL COMPRADOR o HONORARIOS AGENCIA INCLUIDOS EN EL PRECIO.");
    }
</script>
<style>
    #aside-left {
        width: 8%;
    }
    .form-horizontal .control-label {
        text-align: left;
    }
</style>
<?php
$this->end();
?>
<div style="text-align: center; margin-bottom: 20px">
    <h2>Configuración Web Alfa - Personalización de Enlaces</h2>
</div>
<div id="save-buttons" class="text-right">
    <?php
    echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver', '/herramientas/index', array('class' => 'btn btn-default btn-sm', 'escape' => false)) . "&nbsp;&nbsp;&nbsp;&nbsp;";
	echo $this->Form->submit('grabar', array('class' => 'btn btn-sm btn-primary', 'div' => false));
    ?>
</div>

<div class="tabbable ficha">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab">Exportaci&oacute;n a mi Web / Portales</a></li>
        <li><a href="#tab2" data-toggle="tab">LINKs externos</a></li>
		<li><a href="#tab3" data-toggle="tab">Colaboradores</a></li>
		<li><a href="#tab4" data-toggle="tab">Ordenar destacados</a></li>
    </ul>
    <div class="tab-content">
        <div id="tab1" class="tab-pane active" style="padding-top: 20px">
            <div class="form-group">
                <label class="control-label col-md-6 col-lg-6 col-sm-6">
                    Incluir referencias de otras oficinas sin Certificado Energ&eacute;tico. <a href="javascript:info_certificadoEnergetico()">M&aacute;s&nbsp;info...</a></label>
                <div class="col-md-6 col-lg-6 col-sm-6">
                    <?php echo $this->Form->checkbox('Agencia.bweb_certificado', ['value' => 't', 'label' => '']); ?>
                </div>
            </div>
            <?php
            echo $this->App->horizontalInput('Agencia.texto_honorarios',
                    'Texto personalizado mi Web: <a href="javascript:info_textoHonorarios()">M&aacute;s&nbsp;info...</a>',
                    ['type' => 'text', 'placeholder' => '']);
            echo $this->App->horizontalInput('Agencia.cesion_minima',
                    'Filtrar inmuebles en venta con cesión menor a:',
                    ['type' => 'number', 'placeholder' => 'importe mínimo de cesión de inmuebles en venta de otras oficinas para mostrar en Web']);

            echo $this->App->horizontalInput('Agencia.bweb_exc_oficinas',
                    'Excluir todos los inmuebles de la/s oficina/s:', ['maxlength' => 256, 'placeholder' => 'oficina u oficinas separadas por comas']);
            echo '<hr style="border-top: 1px solid #999; padding-bottom: 5px">';
            $txt = ' (para publicidad externa)';
            echo $this->App->horizontalInput('Agencia.codigo_idealista', "Volcado Idealista (Código ILC): <span style='color:#BBB'>$txt</span>", ['maxlength' => 64]);

			echo $this->App->horizontalSelect('Agencia.exp_fotocasa', 'Volcado de exportación a Fotocasa: <a href="javascript:info_expFotocasa()">M&aacute;s&nbsp;info...</a>', $exp_fotocasa);
			echo $this->App->horizontalSelect('Agencia.exp_facilitea', 'Volcado de exportación a Facilitea:', $exp_facilitea);
			echo $this->App->horizontalSelect('Agencia.exp_todopisos', 'Volcado de exportación a TodoPisos:', $exp_todopisos);
            ?>
			<hr style="margin: 5px 0">
			<div class="form-group">
				<div class="controls col-md-6">
					<div class="my-box">
					FOTO DE LA OFICINA
					<img id="imagen_oficina" alt="" style="width: 100%; margin-bottom: 20px">
					<input type="file" id="imagen_oficina_btn" accept="image/jpeg,image/png" data-imagen-id="imagen_oficina" data-imagen-fld="imagen_oficina_fld">
						<p style="margin-top: 10px"><a href="javascript:eliminarImagenOficina()">Eliminar...</a></p>
					</div>
				</div>
				<div class="controls col-md-6">
					<?php
					echo $this->Form->input('Agencia.url_video', ['type' => 'text', 'label' => 'Link video de presentación de la oficina', 'class' => 'form-control', 'placeholder' => 'URL de Youtube o Vimeo']);
					?>
				</div>
			</div>
        </div>
        <div id="tab2" class="tab-pane" style="padding-top: 20px">
            <?php
            echo $this->App->horizontalInput('Agencia.tel_whatsapp', 'Whatsapp:', array('maxlength' => 15, 'placeholder' => 'Número de Whatsapp sin prefijo de país (sólo números)'));

            echo $this->App->horizontalInput('Agencia.url_facebook', 'URL Facebook:', array('maxlength' => 128, 'placeholder' => 'Ej.: https://www.facebook.com/AlfaArganzuela'));
            echo $this->App->horizontalInput('Agencia.url_youtube', 'URL YouTube:', array('maxlength' => 128, 'placeholder' => 'Ej.: https://www.youtube.com/channel/UCsyTS6WZhYzAS4xxxxxxxx'));
            echo $this->App->horizontalInput('Agencia.url_twitter', 'URL Twitter:', array('maxlength' => 128, 'placeholder' => 'Ej.: https://twitter.com/alfaarganzuela'));
            echo $this->App->horizontalInput('Agencia.url_instagram', 'URL Instagram:', array('maxlength' => 128, 'placeholder' => 'Ej.: https://www.instagram.com/alfaarganzuela/?hl=es'));
            echo $this->App->horizontalInput('Agencia.url_linkedin', 'URL LinkedIn:', array('maxlength' => 128, 'placeholder' => 'Ej.: https://www.linkedin.com/company/9999999/admin/'));
            echo $this->App->horizontalInput('Agencia.url_mybusiness', 'URL Google My Business:', array('maxlength' => 128, 'placeholder' => 'Ej. https://www.google.com/maps/place//data=!0x0x0x0x0x0x0x0x0x0x0?source=g.page.m.rc._'));

            echo $this->App->horizontalInput('Agencia.url_simulador', 'URL Simulador Hipotecario:', array('maxlength' => 96, 'placeholder' => 'Link facilitado por el proveedor'));
            echo $this->App->horizontalInput('Agencia.url_valorador', 'URL Valorador Web:', array('maxlength' => 96, 'placeholder' => 'Link facilitado por el proveedor'));
			echo $this->App->horizontalInput('Agencia.url_estudio', 'URL Estudio de Mercado:', array('maxlength' => 96, 'placeholder' => 'Link facilitado por el proveedor'));
            echo $this->App->horizontalInput('Agencia.url_solar', 'URL Solar Profit:', array('maxlength' => 96, 'placeholder' => 'Link facilitado por el proveedor'));
			echo $this->App->horizontalInput('Agencia.url_captacion', 'URL Login Software Captación / Valoración:', array('maxlength' => 96, 'placeholder' => 'https://statefox.com/public/login'));
			echo $this->App->horizontalInput('Agencia.url_etico', 'URL Canal Ético / Canal Denuncias:', array('maxlength' => 255));
            echo $this->App->horizontalInput('Agencia.email_trabaja', 'EMail "Trabaja en una oficina" - Recursos humanos:',
                    [ 'type' => 'email', 'maxlength' => 50, 'placeholder' => $info['Agencia']['email_contacto'] ]);
            ?>
        </div>
		<div id="tab3" class="tab-pane" style="padding-top: 20px">
			<p style="color:#888">En este apartado podrás incorporar foto y enlace de los proveedores con los que tengas acuerdos de colaboración.
				Recomendable que el enlace sea el acceso al formulario asociado a tu cuenta, para que el cliente se te vincule.</p>
			<div class="form-group">
				<div class="controls col-md-6">
					<div class="my-box">
					<p>Foto 1</p>
					<img id="imagen1" alt="" style="width: 100%; margin-bottom: 20px">
					<input type="file" id="imagen1_btn" accept="image/jpeg,image/png" data-imagen-id="imagen1" data-imagen-fld="imagen1_fld">
					<?php
					echo $this->Form->input('Agencia.link_imagen1', ['type' => 'text', 'label' => 'Enlace 1', 'class' => 'form-control']);
					?>
						<p style="margin-top: 10px"><a href="javascript:eliminarInfoFoto(1)">Eliminar...</a></p>
					</div>
				</div>
				<div class="controls col-md-6">
					<div class="my-box">
					<p>Foto 2</p>
					<img id="imagen2" alt="" style="width: 100%; margin-bottom: 20px">
					<input type="file" id="imagen2_btn" accept="image/jpeg,image/png" data-imagen-id="imagen2" data-imagen-fld="imagen2_fld">
					<?php
					echo $this->Form->input('Agencia.link_imagen2', ['type' => 'text', 'label' => 'Enlace 2', 'class' => 'form-control']);
					?>
						<p style="margin-top: 10px"><a href="javascript:eliminarInfoFoto(2)">Eliminar...</a></p>
					</div>
				</div>
			</div>
			<div class="form-group">
				<div class="controls col-md-6">
					<div class="my-box">
					<p>Foto 3</p>
					<img id="imagen3" alt="" style="width: 100%; margin-bottom: 20px">
					<input type="file" id="imagen3_btn" accept="image/jpeg,image/png" data-imagen-id="imagen3" data-imagen-fld="imagen3_fld">
					<?php
					echo $this->Form->input('Agencia.link_imagen3', ['type' => 'text', 'label' => 'Enlace 3', 'class' => 'form-control']);
					?>
						<p style="margin-top: 10px"><a href="javascript:eliminarInfoFoto(3)">Eliminar...</a></p>
					</div>
				</div>
				<div class="controls col-md-6">
					<div class="my-box">
					<p>Foto 4</p>
					<img id="imagen4" alt="" style="width: 100%; margin-bottom: 20px">
					<input type="file" id="imagen4_btn" accept="image/jpeg,image/png" data-imagen-id="imagen4" data-imagen-fld="imagen4_fld">
					<?php
					echo $this->Form->input('Agencia.link_imagen4', ['type' => 'text', 'label' => 'Enlace 4', 'class' => 'form-control']);
					?>
						<p style="margin-top: 10px"><a href="javascript:eliminarInfoFoto(4)">Eliminar...</a></p>
					</div>
				</div>
			</div>
		</div>

		<div id="tab4" class="tab-pane" style="padding-top: 20px">
			<p style="color:#888"><b>Organizar Destacados</b>: Ordénalos para modificar el orden</p>

			<div class="image-gallery-panel">
				<ul class='image-gallery tam-p'>
					<?php
					foreach ($destacados as $image):
						?>
						<li class="panel panel-default" itemprop="<?php echo $image['inmueble_id'] ?>">
							<div class="panel-heading" style="text-align: center">
								REF. <?php echo $image['referencia']; ?>
							</div>
							<div class="panel-body">
								<?php echo $this->Html->image($image['url']); ?>
							</div>
							<div class="panel-footer">
								<p style="text-align: center">
								<?php
								$link = '/inmuebles/view/' . $image['inmueble_id'];
								echo $this->Html->link("Ver Propiedad", $link, ['target' => '_blank',  'escape' => false]);
								?>
								</p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
    </div>
</div>
<?php
echo $this->Form->end();
?>
<script>
	const TAMANO_MAXIMO = 10485760;
	const MAX_DIMENSION = 720;

	const ids = ['imagen1_btn', 'imagen2_btn', 'imagen3_btn', 'imagen4_btn', 'imagen_oficina_btn'];

	ids.forEach(id => {
		const elemento = document.getElementById(id);
		if (elemento) { // Verifica que el elemento exista
			elemento.addEventListener('change', function(e) {
				const archivo = e.target.files[0];

				if (archivo.size > TAMANO_MAXIMO) {
					alert('El archivo excede el tamaño máximo de 10 megas.');
					return;
				}

				if (!archivo.type.match('image/(jpeg|png)')) {
					mensajeError.textContent = 'Solo se permiten imágenes en formato JPG y PNG';
				}
				const imageId = elemento.getAttribute('data-imagen-id');
				const imageFld = elemento.getAttribute('data-imagen-fld');

				const reader = new FileReader();

				reader.onload = (e) => {
					const img = new Image();
					img.src = e.target.result;

					img.onload = () => {
						const canvas = document.createElement('canvas');
						let width = img.width;
						let height = img.height;

						if (width > height) {
							if (width > 720) {
								height *= 720 / width;
								width = 720;
							}
						} else {
							if (height > 720) {
								width *= 720 / height;
								height = 720;
							}
						}

						canvas.width = width;
						canvas.height = height;
						const ctx = canvas.getContext('2d');
						ctx.drawImage(img, 0, 0, width, height);

						const compressedBase64 = canvas.toDataURL('image/jpeg', 0.8); // Calidad de compresión (0.8 = 80%)

						document.getElementById(imageFld).value = compressedBase64;
						const imagenPreview = document.getElementById(imageId);
						imagenPreview.src = compressedBase64;

						console.log("Base64 de la imagen comprimida:", compressedBase64); // Mostrar en la consola
					};
				};

				reader.readAsDataURL(archivo);
			});
		}
	});
</script>
