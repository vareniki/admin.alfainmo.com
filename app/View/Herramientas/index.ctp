<?php

// app/View/Inmuebles/view2top.ctp
$this->extend('/Common/view2top');
$this->set('title_for_layout', 'Herramientas');
$this->start('header');
$this->end(); ?>
<style>
    #contenido a[href^="http"] {
        background: none;
    }
    #contenido a, #contenido a[href^="http"] {
        padding-left: 4px;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $(".acceso_domibus").on("click", function () {
            $.ajax("<?php echo $this->base; ?>/herramientas/getUrlDomibus/", {
                success: function (data) {
                    window.open(data);
                }
            });
            return false;
        });
    });
</script>
<div class="text-center" style="margin-bottom: 20px">
    <div class="row">
        <div class="col-sm-6">
            <p style="font-size: 24px; padding: 10px; border: 1px solid #1966A0">
                <a href="https://www.franquicia-alfa.com/area-reservada/" role="button" target="_blank">Acceder al área reservada</a>
            </p>
        </div>
        <div class="col-sm-6">
            <p style="font-size: 24px; padding: 10px; border: 1px solid #1966A0">
		<?php echo $this->Html->link('Configuración Web Alfa', '/herramientas/config_web'); ?>
            </p>
        </div>
    </div>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Descargas</h3>
    </div>
    <div class="panel-body">
        <hr>
        <ul class="list-unstyled">
            <li><i class="glyphicon glyphicon-list"></i> <?php echo $this->Html->link('Generador de planos', 'https://www.alfainmo.com/descargas/generador-de-planos.pdf', array('escape' => false, 'target' => '_blank')); ?></li>
            <li><i class="glyphicon glyphicon-list"></i> <a href="https://youtu.be/x_VLxc7h0uY" target="_blank">Tutorial de procesos de captaci&oacute;n</a></li>
            <li><i class="glyphicon glyphicon-list"></i> <a href="https://youtu.be/deYazmdJtQk" target="_blank">Tutorial Aplicación/CRM</a></li>
            <li><i class="glyphicon glyphicon-list"></i> <a href="https://www.alfainmo.com/descargas/ficha-captacion-alfa-2023.pdf" target="_blank">Ficha de captaci&oacute;n</a></li>
            <li><i class="glyphicon glyphicon-list"></i> <a href="https://youtu.be/zATSSkSXq78" target="_blank">Vídeo presentación Alfa</a>
                (si no tiene tu Video personalizado, solicítalo en <a href="mailto:info@alfainmo.com" style="background: none;padding:0">info@alfainmo.com</a>)</li>
        </ul>
        <p></p>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Software Captaci&oacute;n / Valoraci&oacute;n</h3>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled">
                    <li><i class="glyphicon glyphicon-list"></i> <a href="#" class="acceso_domibus" role="button" target="domibus">Acceso a Domibus</a></li>
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://statefox.com/public/login" role="button" target="_blank">Acceso a StateFox</a></li>
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://mvi.registradores.org/web/mvi-compraventas/login" role="button" target="_blank">Acceso a Valoraciones MVI-Registro</a></li>
                </ul>
            </div>
        </div>

    </div>
    <div class="col-sm-3">

        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Financiaci&oacute;n</h3>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled">
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://www.gibobs.com/" role="button" target="_blank">Acceso a Gibobs Allbanks</a></li>
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://ops.prohipotecas.com/login" role="button" target="_blank">Acceso a ProHipotecas</a></li>
					<li><i class="glyphicon glyphicon-list"></i> <a href="https://www.alfacredit.es" role="button" target="_blank">Acceso a Alfa Credit</a></li>
                </ul>
            </div>
        </div>

    </div>
    <div class="col-sm-3">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Tour Virtual 360&deg;</h3>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled">
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://agency.floorfy.com/es/login" role="button" target="_blank">Acceso a Floorfy</a></li>
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://www.keepeyeonball.com/Account/Login" role="button" target="_blank">Acceso a KeepEyeonBall</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-sm-3">

        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Suministros</h3>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled">
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://qlipmaster.com/#/login" role="button" target="_blank">Acceso a Zenova (Qlip)</a></li>
                    <li><i class="glyphicon glyphicon-list"></i> <a href="https://app.papernest.es/home/" role="button" target="_blank">Acceso a Papernest</a></li>
                </ul>
            </div>
        </div>

    </div>
</div>

<?php if (!$profile['is_consultor']) { ?>
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">Listadores</h3>
    </div>
    <div class="panel-body">
        <ul class="list-unstyled">
            <li><i class="glyphicon glyphicon-list"></i> <?php echo $this->Html->link('Ayuda Listador en Excel 2003', 'https://www.alfainmo.com/descargas/listador-excel-2003.pdf',
							['escape' => false, 'target' => '_blank']); ?></li>
            <li><i class="glyphicon glyphicon-list"></i> <?php echo $this->Html->link('Ayuda Listador en Excel 365', 'https://www.alfainmo.com/descargas/listador-excel-365.pdf',
							['escape' => false, 'target' => '_blank']); ?></li>
        </ul>
        <ul class="list-unstyled">
            <li><i class="glyphicon glyphicon-list"></i>
				<?php echo $this->Html->link('Listado de inmuebles', 'lst_inmuebles/', array('escape' => false)); ?>
				| <?php echo $this->Html->link('Inmuebles captados', 'lst_inmuebles/captados', array('escape' => false)); ?>
				| <?php echo $this->Html->link('Inmuebles de baja', 'lst_inmuebles/bajas', array('escape' => false)); ?>
			</li>
            <li><i class="glyphicon glyphicon-list"></i>
				<?php echo $this->Html->link('Listado de demandantes', 'lst_demandantes/', array('escape' => false)); ?>
				| <?php echo $this->Html->link('Demandantes activos', 'lst_demandantes/activos', array('escape' => false)); ?>
				| <?php echo $this->Html->link('Demandantes no activos', 'lst_demandantes/noactivos', array('escape' => false)); ?>
				| <?php echo $this->Html->link('Demandantes de baja', 'lst_demandantes/bajas', array('escape' => false)); ?>
			</li>
            <li><i class="glyphicon glyphicon-list"></i> <?php echo $this->Html->link('Listado de propietarios', 'lst_propietarios/', array('escape' => false)); ?></li>
        </ul>

    </div>
</div>
<?php } ?>
