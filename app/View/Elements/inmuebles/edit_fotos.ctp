<?php
$this->start('header');
if (!isset($info['Inmueble']['id'])) {
    return;
}
?><script type='text/javascript'>

    var errors = "";

    $(document).ready(function () {
        initGalleryDelFoto('<?php echo $this->Html->assetUrl("/inmuebles/delFoto/") ?>', <?php echo $info['Inmueble']['id']; ?>);
        //initGalleryRotarFoto('<?php echo $this->Html->assetUrl("/inmuebles/rotarFoto/") ?>', <?php echo $info['Inmueble']['id']; ?>);
        initGalleryChangeTitle('<?php echo $this->Html->assetUrl("/inmuebles/updFoto/") ?>');
        initGalleryChangeType('<?php echo $this->Html->assetUrl("/inmuebles/updFoto/") ?>');
        initGallerySort('<?php echo $this->Html->assetUrl('/inmuebles/sortFotos/' . $info['Inmueble']['id'] . '/') ?>');
    });
</script>
<?php $this->end(); ?>
<br>
<div class="form-group">
    <label class="control-label col-xs-5 col-lg-4 col-sm-4">Adjuntar im&aacute;genes:</label>
    <div class="controls col-xs-7 col-lg-8 col-sm-8">
        <div class="input-group">
            <input type="file" name="fotos[]" multiple="true" class="form-control" value="Enviar" accept="image/gif, image/jpeg, image/png">
        </div>
    </div>
</div>

<p class="text-info">Una vez seleccionada la imagen o imágenes debes pulsar el botón &quot;grabar&quot; para que &eacute;stas se adjunten al inmueble.
    Para seleccionar archivos, mant&eacute;n presionada la tecla <strong>Ctrl</strong> y, a continuaci&oacute;n, haz clic en cada uno de
    los elementos que desees seleccionar. <span style="color:blue;">Podr&aacute;s subir imágenes en bloques de 25 MB M&aacute;ximo. Formatos permitidos (JPEG / PNG)</span>.
</p>
<p><strong>Para mejorar la calidad del anuncio tienes que hacer un plano y al menos 20 fotos etiquetadas.</strong></p>
<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
    <div class="panel panel-default">
        <div class="panel-heading" role="tab" id="headingOne">
            <h4 class="panel-title">
                <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <i class='glyphicon glyphicon-plus'></i> Informaci&oacute;n de inter&eacute;s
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
<p><span style="color:red">Limpia defectos, objetos o personas con «Cleanup.pictures». Herramienta gratuita:</span>
    <a href="https://cleanup.pictures/" target="_blank">https://cleanup.pictures/</a></p>
<hr>
<div>
    
</div>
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
                        <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown" style="width: 100%">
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
                    </div>
                </div>
                <div class="panel-body">
                    <?php echo $image['url-p'] ?>
                </div>
                <div class="panel-footer">
                    <div style="width:50%; float: left" class="text-left">
                        <a href="javascript:void(0)" itemid="<?php echo $image['id'] ?>" class="text-danger delfoto" data-title="eliminar"><span class="glyphicon glyphicon-trash" aria-hidden="true"></span></a>
                    </div>
                    <div style="width:50%; float: left" class="text-right">
                        <!--<a href="javascript:void(0)" itemid="<?php echo $image['id'] ?>" class="rotarfoto" data-title="rotar"><span class="glyphicon glyphicon-repeat" aria-hidden="true"></span></a>&nbsp;&nbsp;-->
                        <a href="<?php echo $this->Html->assetUrl($image['src-x']) ?>" target="_blank" download=""><span class="glyphicon glyphicon-download-alt" aria-hidden="true"></span></a>
                    </div>
                    <p style="clear:both"></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
