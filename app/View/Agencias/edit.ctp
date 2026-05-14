<?php
// app/View/Inmuebles/add.ctp
$this->extend('/Common/view2');

$edit = (isset($info['Agencia']));

if ($edit) {
    $title = 'Modificar agencia ' . $info['Agencia']['numero_agencia'] . ' - ' . $info['Agencia']['nombre_agencia'];
    $action = 'edit';
} else {
    $title = "Alta de agencia";
    $action = 'add';
}

$hay_usr = !(empty($info['User']['id']));

$this->set('title_for_layout', $title);

$this->start('sidebar');
echo $this->element('agencias_left');
$this->end();

$this->start('header');
?>
<script type="text/javascript">
    function eliminarImagenOficina() {
        const imagen = document.getElementById('imagen_oficina');
        const field = document.getElementById('imagen_oficina_fld');
        imagen.src = '';
        field.value = '';
    }

    function actualizarPoblaciones(provId) {

        var $poblacionId = $("#AgenciaPoblacionId");

        $poblacionId.html('<option value="">(seleccionar población)</option>');
        $.ajax("<?php echo $this->base; ?>/ajax/getPoblacionesProvincia/" + provId, {
            dataType: 'json',
            success: function(data) {
                $.each(data, function(i, obj) {
                    $poblacionId.append('<option value="' + obj.id + '">' + obj.description + '</option>');
                });
            }
        });
    }

    $(document).ready(function() {

        $("#editForm").validate({
            errorClass: 'text-danger',
            errorPlacement: function(error, element) {
                error.appendTo(element.closest('div'));
            }
        });

        $("#AgenciaCodigoPostal").on("change", function() {
            actualizarPoblaciones(this.value.substring(0, 2));
        });

        const imagen_oficina = document.getElementById('imagen_oficina');
        const imagen_oficina_fld = document.getElementById('imagen_oficina_fld');
        imagen_oficina.src = imagen_oficina_fld.value;
        imagen_oficina.style.display = 'block';

    });
</script>
<?php
$this->end();

if ($profile['is_central'] && !$profile['is_consultor']) {

    echo $this->Form->create(false, array('id' => 'editForm', 'url' => $action, 'class' => 'form-horizontal aviso'));
?>
    <div id="save-buttons" class="text-right">
        <?php
        if ($edit):
            echo $this->Html->link('<i class="glyphicon glyphicon-list"></i> volver al listado', '/agencias/index', array('class' => 'btn btn-default btn-sm', 'escape' => false)) . "&nbsp;";
        endif;
        echo $this->Form->submit('grabar', array('class' => 'btn btn-sm btn-primary', 'div' => false));
        ?>
    </div>
    <hr>
    <?php
    echo $this->Form->hidden('Agencia.id');
    echo $this->Form->hidden('User.id');
    echo $this->Form->hidden('User.active');

    echo $this->Form->hidden('Agencia.bweb_certificado');
    echo $this->Form->hidden('Agencia.bweb_exc_oficinas');
    echo $this->Form->hidden('Agencia.imagen_oficina', ['id' => 'imagen_oficina_fld']);

    echo $this->App->horizontalInput('Agencia.nombre_agencia', '<span>[*]</span> Nombre de la agencia:', array('maxlength' => 50, 'required' => true));
    echo $this->App->horizontalInput('Agencia.nombre_fiscal', '<span>[*]</span> Nombre fiscal:', array('maxlength' => 80, 'required' => true));
    echo $this->App->horizontalInput('Agencia.cif', '<span>[*]</span> CIF:', array('maxlength' => 12, 'required' => true));
    echo $this->App->horizontalInput('Agencia.info_registro', 'Inscrito en el Registro Mercantil de:', array('maxlength' => 128, 'placeholder' => 'Obligatorio en caso de sociedad: provincia, tomo, folio, hoja'));
    echo $this->App->horizontalInput('Agencia.numero_agencia', '<span>[*]</span> Número de la agencia:', array('type' => 'number', 'required' => $edit, 'readonly' => $edit));
    echo $this->App->horizontalInput('User.username', '<span>[*]</span> Usuario:', array('minlength' => 4, 'maxlength' => 30, 'required' => true, 'readonly' => $hay_usr));

    echo $this->App->horizontalInput('User.password', '<span>[*]</span> Password:', array(
        'maxlength' => 20,
        'minlength' => 6,
        'autocomplete' => 'new-password',
        'aria-autocomplete' => 'none',
        'placeholder' => (($hay_usr) ? '**********' : 'escriba una contraseña'),
        'value' => '',
        'required' => ($hay_usr) ? false : true
    ));

    echo $this->App->horizontalSelect('Agencia.pais_id', '<span>[*]</span> Pa&iacute;s:', $paises);
    echo $this->App->horizontalInput('Agencia.web', '<span>[*]</span> Web', array('maxlength' => 64, 'required' => true));
    echo $this->App->horizontalInput('Agencia.url_video', 'URL Vídeo:', array('maxlength' => 96, 'placeholder' => 'URL de Youtube o Vimeo'));

    echo $this->App->horizontalInput('Agencia.telefono1_contacto', '<span>[*]</span> Teléfono principal:', array('maxlength' => 15, 'required' => true));
    echo $this->App->horizontalInput('Agencia.telefono2_contacto', 'Teléfono 2:', array('maxlength' => 15));
    echo $this->App->horizontalInput('Agencia.tel_whatsapp', 'Whatsapp:', array('maxlength' => 15));

    echo $this->App->horizontalInput('Agencia.url_facebook', 'URL Facebook:', array('maxlength' => 128));
    echo $this->App->horizontalInput('Agencia.url_youtube', 'URL YouTube:', array('maxlength' => 128));
    echo $this->App->horizontalInput('Agencia.url_twitter', 'URL Twitter:', array('maxlength' => 128));
    echo $this->App->horizontalInput('Agencia.url_instagram', 'URL Instagram:', array('maxlength' => 128));
    echo $this->App->horizontalInput('Agencia.url_linkedin', 'URL LinkedIn:', array('maxlength' => 128));
    echo $this->App->horizontalInput('Agencia.url_mybusiness', 'URL Google My Business:', array('maxlength' => 128));

    echo $this->App->horizontalInput('Agencia.url_simulador', 'URL Simulador Hipotecario:', array('maxlength' => 96));
    echo $this->App->horizontalInput('Agencia.url_valorador', 'URL Valorador Web:', array('maxlength' => 96));
    echo $this->App->horizontalInput('Agencia.url_estudio', 'URL Estudio de Mercado:', array('maxlength' => 96));
    ?>
    <div class="form-group">
        <label class="control-label col-xs-5 col-lg-4 col-sm-4">Foto de la oficina:</label>
        <div class="controls col-xs-7 col-lg-8 col-sm-8">
            <img id="imagen_oficina" alt="" style="width: 100%; margin-bottom: 20px">
            <input type="file" id="imagen_oficina_btn" accept="image/jpeg,image/png" data-imagen-id="imagen_oficina" data-imagen-fld="imagen_oficina_fld">
            <p style="margin-top: 10px"><a href="javascript:eliminarImagenOficina()">Eliminar...</a></p>
        </div>
    </div>
    <?php
    echo $this->App->horizontalInput(
        'Agencia.url_captacion',
        'URL Login Software Captación / Valoración:',
        array('maxlength' => 96, 'placeholder' => 'https://statefox.com/public/login')
    );
    echo $this->App->horizontalInput('Agencia.url_etico', 'URL Canal Ético / Canal Denuncias:', array('maxlength' => 255));
    echo $this->App->horizontalInput(
        'Agencia.email_trabaja',
        'EMail "Trabaja en una oficina" - Recursos humanos:',
        ['type' => 'email', 'maxlength' => 50, 'placeholder' => $info['Agencia']['email_contacto']]
    );

    echo '<hr>';

    echo $this->App->horizontalInput('Agencia.codigo_postal', '<span>[*]</span> Código postal:', array('maxlength' => 10, 'required' => true));
    echo $this->App->horizontalInput('Agencia.poblacion', '<span>[*]</span> Población:', array('maxlength' => 50, 'required' => true));
    echo $this->App->horizontalInput('Agencia.provincia', '<span>[*]</span> Provincia:', array('maxlength' => 30, 'required' => true));
    echo $this->App->horizontalInput('Agencia.nombre_calle', 'Nombre de calle / vía:', array('maxlength' => 100));
    echo $this->App->horizontalInput('Agencia.numero_calle', 'Número:', array('maxlength' => 32));
    echo '<hr>';
    echo $this->App->horizontalInput('Agencia.coord_x', 'Latitud:');
    echo $this->App->horizontalInput('Agencia.coord_y', 'Longitud:');
    echo '<hr>';
    echo $this->App->horizontalInput('Agencia.nombre_contacto', '<span>[*]</span> Nombre del contacto:', array('maxlength' => 50, 'required' => true));
    echo $this->App->horizontalInput('Agencia.email_contacto', '<span>[*]</span> EMail:', array('type' => 'email', 'maxlength' => 50, 'required' => true));
    echo $this->App->horizontalInput('Agencia.email_gdpr', 'EMail GDPR:', array('type' => 'email', 'maxlength' => 50));

    echo $this->App->horizontalInput('Agencia.codigo_postal_fiscal', 'Código postal GDPR:', array('maxlength' => 10));
    echo $this->App->horizontalInput('Agencia.poblacion_fiscal', 'Población GDPR:', array('maxlength' => 50));
    echo $this->App->horizontalInput('Agencia.provincia_fiscal', 'Provincia GDPR:', array('maxlength' => 30));
    echo $this->App->horizontalInput('Agencia.nombre_calle_fiscal', 'Nombre de calle / vía GDPR:', array('maxlength' => 100));
    echo $this->App->horizontalInput('Agencia.numero_calle_fiscal', 'Número calle GDPR:', array('maxlength' => 32));
    echo '<hr>';
    echo $this->App->horizontalInput('Agencia.link_imagen1', 'Link Colaborador 1:', array('maxlength' => 96));
    echo $this->App->horizontalInput('Agencia.link_imagen2', 'Link Colaborador 2:', array('maxlength' => 96));
    echo $this->App->horizontalInput('Agencia.link_imagen3', 'Link Colaborador 3:', array('maxlength' => 96));
    echo $this->App->horizontalInput('Agencia.link_imagen4', 'Link Colaborador 4:', array('maxlength' => 96));
    echo '<hr>';
    echo $this->App->horizontalTextarea('Agencia.observaciones', 'Observaciones:', array('rows' => 6));
    ?>
    <div class="form-group">
        <label class="control-label col-md-5 col-lg-4 col-sm-4">Estado:</label>
        <div class="col-md-7 col-lg-8 col-sm-8">
            <?php
            if ($edit) {
                echo $this->Form->checkbox('Agencia.active', array('value' => 't', 'label' => 'activo'));
            } else {
                echo $this->Form->checkbox('Agencia.active', array('value' => 't', 'label' => 'activo', 'checked' => true));
            }
            ?>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-md-5 col-lg-4 col-sm-4">Demo Alfa:</label>
        <div class="col-md-7 col-lg-8 col-sm-8">
            <?php
            if ($edit) {
                echo $this->Form->checkbox('Agencia.solo_central', array('value' => 't', 'label' => 'sí'));
            } else {
                echo $this->Form->checkbox('Agencia.solo_central', array('value' => 't', 'label' => 'sí', 'checked' => false));
            }
            ?>
        </div>
    </div>
    <?php if ($info['Agencia']['numero_agencia'] != 1) { ?>
        <div class="form-group">
            <label class="control-label col-md-5 col-lg-4 col-sm-4">Tours virtuales de pago:</label>
            <div class="col-md-7 col-lg-8 col-sm-8">
                <?php
                if ($edit) {
                    echo $this->Form->checkbox('Agencia.tours_virtuales', array('value' => 't', 'label' => 'sí'));
                } else {
                    echo $this->Form->checkbox('Agencia.tours_virtuales', array('value' => 't', 'label' => 'sí', 'checked' => false));
                }
                ?>
            </div>
        </div>
    <?php } else { ?>
        <div class="form-group">
            <label class="control-label col-md-5 col-lg-4 col-sm-4" style="color:#AAA">Tours virtuales de pago:</label>
            <div class="col-md-7 col-lg-8 col-sm-8">
                Deshabilitado para la Central
            </div>
        </div>
    <?php } ?>
    <div class="form-group">
        <label class="control-label col-md-5 col-lg-4 col-sm-4">Central en Web:</label>
        <div class="col-md-7 col-lg-8 col-sm-8">
            <?php
            if ($edit) {
                echo $this->Form->checkbox('Agencia.central_web', array('value' => 't', 'label' => 'sí'));
            } else {
                echo $this->Form->checkbox('Agencia.central_web', array('value' => 't', 'label' => 'sí', 'checked' => false));
            }
            ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-md-5 col-lg-4 col-sm-4">Agente asociado Alfa:</label>
        <div class="col-md-7 col-lg-8 col-sm-8">
            <?php
            echo $this->Form->checkbox('Agencia.agente_asociado', array('value' => 't', 'label' => 's&iacute;'));
            ?>
        </div>
    </div>
    <?php
    echo $this->App->horizontalInput('Agencia.codigo_idealista', 'Volcado Idealista (Código ILC):', ['maxlength' => 64]);
    echo $this->App->horizontalSelect('Agencia.exp_fotocasa', 'Exportación a Fotocasa', $exp_fotocasa);
    echo $this->App->horizontalSelect('Agencia.exp_facilitea', 'Exportación a Facilitea', $exp_facilitea);
    echo $this->App->horizontalSelect('Agencia.exp_todopisos', 'Exportación a TodoPisos', $exp_todopisos);
    ?>
    <div class="row">
        <div class="col-xs-5 col-lg-4 col-sm-4"></div>
        <div class="col-xs-7 col-lg-8 col-sm-8">
            <p class="text-info"><em>use tecla "control" para seleccionar o desmarcar varios portales.</em></p>
        </div>
    </div>
<?php
    echo $this->App->horizontalSelect('Agencia.Portal', 'Excluir:', $portales, array('multiple' => 'multiple', 'size' => 5));

    echo $this->App->horizontalInput('Agencia.max_agentes', 'M&aacute;ximo agentes:', array('type' => 'number'));
    echo $this->App->horizontalInput('Agencia.texto_honorarios', 'Texto personalizado Web:', array('maxlength' => 256, 'placeholder' => 'HONORARIOS DE AGENCIA INCLUIDOS EN EL PRECIO'));

    echo '<hr>';
    echo $this->App->horizontalTextarea('Agencia.codigo_head', 'Código Web:', array('rows' => 6));
    echo $this->App->horizontalTextarea('Agencia.codigo_body', 'Personalizaciones Web:', array('rows' => 8));

    echo $this->Form->end();
} else {
    echo "No es posible entrar a esta secci&oacute;n";
}
?>
<script>
    const TAMANO_MAXIMO = 10485760;
    const MAX_DIMENSION = 720;

    const ids = ['imagen_oficina_btn'];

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