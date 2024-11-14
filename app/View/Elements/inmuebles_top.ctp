<div class="row">
	<div class="col-xs-6">
		<ul class="nav nav-pills">
			<?php if (!$profile['is_consultor']) { ?>
				<li class="active"><?php echo $this->Html->link('<i class="glyphicon glyphicon-plus"></i> nuevo', '/inmuebles/add', array('escape' => false)) ?></li>
			<?php } ?>
		</ul>
	</div>
	<div class="col-xs-6">
		<ul style="float:right; list-style-type: none">
			<?php
				if (isset($this->viewVars['agencia']['Agencia']['url_captacion'])) {
					$url_captacion = $this->viewVars['agencia']['Agencia']['url_captacion'];
				} else {
					$url_captacion = '';
				}

				if (empty($url_captacion)) {
					$url_captacion = 'https://statefox.com/public/login';
				}
			?>
			<li style="text-decoration: none; border: 1px solid #1c92c7; padding: 10px 15px 10px 15px; border-radius: 10px"><a href="<?php echo $url_captacion ?>" target="_blank">Captaci&oacute;n y Valoraci&oacute;n</a></li>
	</div>
</div>


