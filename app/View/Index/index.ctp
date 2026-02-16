<?php
$this->set('title_for_layout', __d('alfainmo_es', 'Inmuebles'));
// app/View/Inmuebles/pdf.ctp
$this->extend('/Common/view1');

$title = "ALFA INMOBILIARIA";
$this->set('title_for_layout', $title);

$this->start('header');

$url_ajax_domibus = $this->Html->assetUrl('');
?>
<style>
    #actualidad figure {
        padding: 10px 0;
    }
    #actualidad img {
        max-width: 100%
    }

	.panel-body {
		padding: 5px;
	}

</style>
<?php $this->end(); ?>
<div>
    <?php if (!empty($agente)): ?>

        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title"><?php echo ($profile['is_coordinador']) ? 'Coordinador' : 'Agente'; ?></h3>
            </div>
            <div class="panel-body">
                <?php echo $agente['Agente']['nombre_contacto']; ?> /
                <a href="tel:<?php echo $agente['Agente']['telefono1_contacto']; ?>"><?php echo $agente['Agente']['telefono1_contacto']; ?></a> /
                <?php echo $this->Text->autoLinkEMails($agente['Agente']['email_contacto']) ?>.
            </div>
        </div>

    <?php endif; ?>
    <?php if (isset($agencia)): ?>
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Agencia n&uacute;mero <?php echo $agencia['Agencia']['numero_agencia'] . ' - ' . $agencia['Agencia']['nombre_agencia']; ?></h3>
            </div>
            <div class="panel-body">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Representante:</th>
                        <td>
                            <?php echo $agencia['Agencia']['nombre_contacto']; ?> /
                            <a href="tel:<?php echo $agencia['Agencia']['telefono1_contacto']; ?>"><?php echo $agencia['Agencia']['telefono1_contacto']; ?></a> /
                            <?php echo $this->Text->autoLinkEMails($agencia['Agencia']['email_contacto']) ?>.
                        </td>
                    </tr>
                    <tr>
                        <th>Direcci&oacute;n:</th>
                        <td>
                            <?php echo $agencia['Agencia']['nombre_calle'] . ' n. ' . $agencia['Agencia']['numero_calle']; ?>.
                            <?php echo $agencia['Agencia']['codigo_postal'] . ' - ' . $agencia['Agencia']['poblacion'] . ' (' . $agencia['Agencia']['provincia'] . ') - ' . $agencia['Pais']['description'] ?>.
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
    <?php if (isset($agencia) && empty($agente) && empty($agentes)): ?>
        <div class="alert alert-danger text-justify" style="font-size: 18px; padding: 30px; text-align: center;">
            <strong>Atenci&oacute;n</strong>: Te recordamos que antes de comenzar a operar, deberás crear un Agente.<br>
            Pulsa en la pestaña de "Personas -> Agentes -> Nuevo", para poder asociar tus gestiones.</div>
    <?php endif; ?>
</div>
<!-- Total Red Alfa -->
<div class="row" style="text-align: center; margin-top: 24px">
	<div class="col-xs-12">
		<h2 style="border-radius: 3px">Toda la Red de Alfa España</h2>
	</div>
</div>

<div class="row" style="text-align: center;">
	<div class="col-xs-12">
		<p style="font-size:20px">Alfa Inmobiliaria pone a tu alcance la fuerza de toda la Red</p>
	</div>
</div>
<div class="row">
	<div class="col-sm-4">

		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;Inmuebles Captados</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #f8ff80">
				<h4><b><?php echo $total_captados; ?></b></h4>
			</div>
		</div>

	</div>

	<div class="col-sm-4">
		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;Operaciones Cerradas</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #ff8989">
				<h4><b><?php echo $total_bajas; ?></b></h4>
			</div>
		</div>
	</div>

	<div class="col-sm-4">

		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-user"></i>&nbsp;&nbsp;Demandantes Activos</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #7ca6fb">
				<h4><b><?php echo $total_demandantes_activos; ?></b></h4>
			</div>
		</div>

	</div>

</div>

<div class="row" style="text-align: center;">
	<div class="col-xs-12">
		<p style="font-size:16px">Conecta, comparte y aprovecha el potencial de la comunidad Alfa para acelerar tus resultados.</p>
	</div>
</div>

<!-- Tu oficina -->
<div class="row" style="text-align: center; margin-top: 8px">
	<div class="col-xs-12">
		<h2 style="border-radius: 3px">Tu oficina</h2>
	</div>
</div>
<div class="row">
	<div class="col-sm-4">

		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;Inmuebles Captados</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #96F2A3">
				<h4><b><?php echo $oficina_captados; ?></b></h4>
			</div>
		</div>

	</div>
	<div class="col-sm-4">
		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;Inmuebles por Captar</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #EFE3AF">
				<h4><b><?php echo $oficina_por_captar; ?></b></h4>
			</div>
		</div>
	</div>
	<div class="col-sm-4">
		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-home"></i>&nbsp;&nbsp;Inmuebles de Baja</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #E2C8C8">
				<h4><b><?php echo $oficina_bajas; ?></b></h4>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-sm-4">

		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-user"></i>&nbsp;&nbsp;Demandantes Activos</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #96F2A3">
				<h4><b><?php echo $oficina_demandantes_activos; ?></b></h4>
			</div>
		</div>

	</div>
	<div class="col-sm-4">

		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-user"></i>&nbsp;&nbsp;Demandantes Inactivos</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #EFE3AF">
				<h4><b><?php echo $oficina_demandantes_inactivos; ?></b></h4>
			</div>
		</div>

	</div>
	<div class="col-sm-4">
		<div class="panel panel-primary" style="border: 1px solid #FFF">
			<div class="panel-heading" style="background-color: #333; border-bottom: 1px solid #333">
				<h3 class="panel-title text-center"><i class="glyphicon glyphicon-user"></i>&nbsp;&nbsp;Demandantes de Baja</h3>
			</div>
			<div class="panel-body text-center" style="background-color: #E2C8C8">
				<h4><b><?php echo $oficina_demandantes_baja; ?></b></h4>
			</div>
		</div>
	</div>
</div>

<iframe src="https://www.alfainmo.com/home-admin-alfainmo-com/" width="100%" height="1900" style="border:1px solid #EEE; padding: 10px; border-radius: 2px"></iframe>
<!--
<div style="text-align: center">
    <?php echo $this->Html->image('logo-alfa-franquicias.jpg', ['style' => 'width:100%']); ?><br><br>
</div>
<br>
<div class="text-center">
    <a href="#" id="acceso_domibus" role="button" target="domibus">Acceso a Domibus</a>
</div>
-->
