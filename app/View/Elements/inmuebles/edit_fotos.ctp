<?php
$this->start('header');
if (!isset($info['Inmueble']['id'])) {
	return;
}
?>
<?php if (!$profile['is_consultor']) { ?>
<script type='text/javascript'>

	var errors = "";

	$(document).ready(function () {
		initGalleryDelFoto('<?php echo $this->Html->assetUrl("/inmuebles/delFoto/") ?>', <?php echo $info['Inmueble']['id']; ?>);
		initGalleryChangeTitle('<?php echo $this->Html->assetUrl("/inmuebles/updFoto/") ?>');
		initGalleryChangeType('<?php echo $this->Html->assetUrl("/inmuebles/updFoto/") ?>');
		initGallerySort('<?php echo $this->Html->assetUrl('/inmuebles/sortFotos/' . $info['Inmueble']['id'] . '/') ?>');
	});
</script>

<style>
	.upload-area {
		width: 100%;
		border: 2px dashed #ccc;
		border-radius: 8px;
		padding: 20px;
		text-align: center;
		background: #f9f9f9;
		cursor: pointer;
		transition: all 0.3s ease;
		margin-bottom: 20px;
	}

	.upload-area.dragover {
		background: #e1f5fe;
		border-color: #2196f3;
	}

	.upload-area:hover {
		background: #f0f0f0;
	}

	.upload-button {
		background: #2196f3;
		color: white;
		padding: 15px;
		border-radius: 6px;
		cursor: pointer;
		width: 100%;
		border: none;
		font-size: 16px;
		margin-bottom: 10px;
	}

	.upload-text {
		margin-top: 10px;
		color: #666;
	}

	/* Ocultar el input file original */
	.hidden-input {
		display: none !important;
	}

	.preview-container {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
		margin: 20px 0;
	}

	.preview-image {
		width: 200px;
		height: 200px;
		object-fit: cover;
		border-radius: 8px;
		border: 2px solid #ddd;
	}

	.preview-item {
		display: flex;
		flex-direction: column;
		align-items: center;
		position: relative;
	}

	.remove-btn {
		background: rgba(255, 0, 0, 0.8);
		color: white;
		border: none;
		padding: 5px 10px;
		border-radius: 4px;
		cursor: pointer;
		margin-top: 5px;
		transition: background 0.3s ease;
	}

	.remove-btn:hover {
		background: rgba(255, 0, 0, 1);
	}

	.submit-button {
		background: #4CAF50;
		color: white;
		padding: 15px;
		border-radius: 6px;
		cursor: pointer;
		width: 100%;
		border: none;
		font-size: 16px;
		margin-top: 20px;
	}

	.submit-button:hover {
		background: #45a049;
	}
</style>
<?php } ?>
<?php $this->end(); ?>
<br>

<!-- NUEVO ENVÍO DE IMÁGENES -->
<?php if (!$profile['is_consultor']) { ?>
<div id="uploadArea" class="upload-area">
	<button type="button" class="upload-button">Seleccionar fotos</button>
	<div style="font-size: 16px">o arrastra y suelta tus fotos aquí</div>
	<input type="file" id="fotos" multiple accept="image/*" class="hidden-input">
</div>
<div id="previewContainer" class="preview-container"></div>
<script>
	const fileInput = document.getElementById('fotos');
	const uploadArea = document.getElementById('uploadArea');
	const previewContainer = document.getElementById('previewContainer');
	const form = document.getElementById('editForm');
	const uploadButton = document.querySelector('.upload-button');
	const processedFiles = new Map();

	// Manejar clic en el botón o área de upload
	uploadArea.onclick = function() {
		fileInput.click();
	};

	// Prevenir que el navegador abra las imágenes por defecto
	uploadArea.addEventListener('dragover', function(e) {
		e.preventDefault();
		this.classList.add('dragover');
	});

	uploadArea.addEventListener('dragleave', function(e) {
		e.preventDefault();
		this.classList.remove('dragover');
	});

	uploadArea.addEventListener('drop', function(e) {
		e.preventDefault();
		this.classList.remove('dragover');

		const files = e.dataTransfer.files;
		handleFiles(files);
	});

	fileInput.addEventListener('change', function(e) {
		handleFiles(this.files);
	});

	async function handleFiles(files) {
		for(const file of files) {
			if (!file.type.startsWith('image/')) continue;

			const previewItem = document.createElement('div');
			previewItem.className = 'preview-item';

			const img = document.createElement('img');
			img.className = 'preview-image';

			const removeBtn = document.createElement('button');
			removeBtn.className = 'remove-btn';
			removeBtn.textContent = 'Eliminar';
			removeBtn.onclick = function(e) {
				e.stopPropagation(); // Prevenir que el clic llegue al área de upload
				previewItem.remove();
				processedFiles.delete(file.name);
			};

			const processedImage = await processImage(file);
			const url = URL.createObjectURL(processedImage);
			img.src = url;

			previewItem.appendChild(img);
			previewItem.appendChild(removeBtn);
			previewContainer.appendChild(previewItem);

			processedFiles.set(file.name, processedImage);
		}
	}

	async function processImage(file) {
		return new Promise((resolve) => {
			const img = new Image();
			img.onload = function() {
				URL.revokeObjectURL(img.src);

				const maxWidth = 1640;
				let width = img.width;
				let height = img.height;

				if (width > maxWidth) {
					height = (height * maxWidth) / width;
					width = maxWidth;
				}

				const canvas = document.createElement('canvas');
				canvas.width = width;
				canvas.height = height;

				const ctx = canvas.getContext('2d');
				ctx.drawImage(img, 0, 0, width, height);

				canvas.toBlob((blob) => {
					resolve(blob);
				}, 'image/jpeg', 0.70);
			};

			img.src = URL.createObjectURL(file);
		});
	}

	form.onsubmit = async function(e) {

		if (processedFiles.size == 0) {
			return;
		}

		e.preventDefault();

		// Crear FormData con todos los campos del formulario
		const formData = new FormData(form);

		// Eliminar las fotos originales del FormData (si las hay)
		formData.delete('fotos[]');

		// Agregar las imágenes procesadas
		for(const [fileName, blob] of processedFiles) {
			formData.append('fotos[]', blob, fileName);
		}

		try {
			const response = await fetch(form.action, {
				method: 'POST',
				body: formData
			});

			if(response.ok) {
				window.location.href = '<?php echo $this->Html->url("/inmuebles/edit/") .  $info['Inmueble']['id']; ?>' + '?selectedTab=' + formData.get('selectedTab');
			} else {
				alert('Error al enviar el formulario');
			}
		} catch(error) {
			alert('Error al enviar el formulario: ' + error.message);
		}
	};
</script>
<!-- FIN DEL ENVÍO -->

<p class="text-info" style="font-size:1.2em">Una vez seleccionadas las imágenes (jpeg / jpg / png) debes pulsar el botón
	<strong>"GRABAR"</strong> para que éstas se adjunten al inmueble. Podrás <span style="text-decoration: underline">etiquetarlas y ordenarlas</span> pulsando sobre
	la foto y arrastrándola a la posición deseada.
</p>

<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
	<div class="panel panel-default">
		<div class="panel-heading" role="tab" id="headingOne">
			<h4 class="panel-title">
				Para mejorar la calidad del anuncio tienes que hacer un plano y al menos 20 fotos etiquetadas:&nbsp;&nbsp;&nbsp;<i class='glyphicon glyphicon-plus'></i>
				<a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
					<span style="text-decoration: underline">Informaci&oacute;n de inter&eacute;s</span>
				</a>
			</h4>
		</div>
		<div id="collapseOne" class="panel-collapse collapse out" role="tabpanel" aria-labelledby="headingOne">
			<div class="panel-body">

				<p class="text-info">Te recomendamos que veas este v&iacute;deo para hacer unas buenas fotos: <a href="https://youtu.be/Izyeut6MshY" target="_blank">V&iacute;deo explicativo</a>.</p>
				<p class="text-info">Te recomendamos que veas esta presentación de cómo mejorar la imagen de tus viviendas: <a href="https://www.alfainmo.com/descargas/Home-Staging.ppt">Home Staging</a>.</p>
				<p class="text-info">Os enviamos otra manera de realizar los planos con PowerPoint: <a href="https://youtu.be/__lFe-jAGfU" target="_blank">V&iacute;deo explicativo</a> / <a href="https://www.alfainmo.com/descargas/iconos-generador-planos.ppt">Iconos necesarios</a>.</p>

				<p class="text-info">Un tutorial y un ejemplo para que puedas ver la forma en la cual realizar vídeos con Fotos de Microsoft: <a href="https://youtu.be/UX-yNQwR5oU" target="_blank">Tutorial</a> / <a href="https://youtu.be/_E7LpljdKb0" target="_blank">Ejemplo</a>.</p>
				<p class="text-info">Descarga de m&uacute;sica para vuestros v&iacute;deos: <a href="https://www.alfainmo.com/descargas/instrumental-sin-voz.wma">AQU&Iacute;</a>.</p>
				<p class="text-info">Descarga de m&uacute;sica y voz para vuestros v&iacute;deos: <a href="https://www.alfainmo.com/descargas/instrumental-con-voz.wma">AQU&Iacute;</a>.</p>
			</div>
		</div>
	</div>
</div>
<p><span style="color:red; font-size: 1.2em">¿Necesitas corregir algún defecto y objeto de la foto?:</span>&nbsp;&nbsp;&nbsp;&nbsp;
	<a href="https://cleanup.pictures/" target="_blank" style="background: #2196f3;	color: white; padding: 8px 20px; border-radius: 8px;">LIMPIAR FOTOS</a></p>
<hr>
<br>
<?php } ?>
<div id='gallery-buttons' class="btn-group pull-right">
	<button type="button" class="btn btn-default btn-sm active" itemprop='p'><i class='glyphicon glyphicon-th'></i></button>
	<button type="button" class="btn btn-default btn-sm" itemprop='m'><i class='glyphicon glyphicon-th-large'></i></button>
	<button type="button" class="btn btn-default btn-sm" itemprop='g'><i class='glyphicon glyphicon-th-list'></i></button>
</div>
<br>
<div class="image-gallery-panel">
	<ul class='image-gallery tam-p'>
		<?php
		$images = $this->Inmuebles->getAllImages($info, array('class' => 'img-responsive'));
		foreach ($images as $image):
			?>
			<li class="panel panel-default" itemprop="<?php echo $image['id'] ?>">
				<div class="panel-heading">
					<div class="chg-image-type btn-group" style="width: 100%">
						<?php if (!$profile['is_consultor']) { ?>
						<button type="button" class="btn btn-default btn-s dropdown-toggle" data-toggle="dropdown" style="width: 100%">
							<span class="description"><?php echo $image['type-desc'] ?></span> <span class="caret"></span>
						</button>
						<ul class="image-type dropdown-menu">
							<li class="item"><a href="javascript:void(0)" itemprop="99" style="color:red">-- NO PUBLICAR --</a></li>
							<li class="divider"></li>
							<li class="item"><a href="javascript:void(0)" itemprop="00">-- sin definir --</a></li>
							<li class="divider"></li>
							<li class="item"><a href="javascript:void(0)" itemprop="95" style="color:#1A6BB1">DESTACADO (Web)</a></li>
							<li class="item"><a href="javascript:void(0)" itemprop="96" style="color:#1A6BB1">RESERVADO (Web)</a></li>
							<li class="divider"></li>
							<li class="item"><a href="javascript:void(0)" itemprop="98">certificado energético</a></li>
							<li class="divider"></li>
							<?php foreach ($tiposImagen as $tipo): ?>
								<?php if ((int) $tipo['TipoImagen']['id'] < 90) { ?>
									<li class="item"><a href="javascript:void(0)" itemprop="<?php echo $tipo['TipoImagen']['id'] ?>"><?php echo $tipo['TipoImagen']['description'] ?></a></li>
								<?php } ?>
							<?php endforeach; ?>

						</ul>
						<?php } ?>
					</div>
				</div>
				<div class="panel-body">
					<?php echo $image['url-p'] ?>
				</div>

				<div class="panel-footer">
					<?php if (!$profile['is_consultor']) { ?>
					<div style="width:50%; float: left" class="text-left">
						<a href="javascript:void(0)" itemid="<?php echo $image['id'] ?>" class="text-danger delfoto" data-title="eliminar"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
					</div>
					<div style="width:50%; float: left" class="text-right">
						<a href="<?php echo $this->Html->assetUrl($image['src-x']) ?>" target="_blank" download=""><span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span></a>
					</div>
					<p style="clear:both"></p>
					<?php } ?>
				</div>

			</li>
		<?php endforeach; ?>
	</ul>
</div>
