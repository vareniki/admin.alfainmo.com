<?php

$title = __d('alfainmo_es', 'Alfa Inmobiliaria');

$this->Html->script(['//code.jquery.com/jquery-3.7.1.min.js', '//netdna.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js'], ['inline' => false]);
$this->Html->css('//netdna.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css', null, array('inline' => false));
?>
<!DOCTYPE html>
<html lang="es">
    <head>
    <?php echo $this->Html->charset(); ?>
        <title><?php echo $title ?>: Login</title>
    <?php
    echo $this->Html->meta('icon');

    echo $this->fetch('meta');
    echo $this->fetch('css');
    echo $this->fetch('script');
    ?>
        <style type="text/css">
            body {
                padding-top: 40px;
                padding-bottom: 40px;
                background-color: #f5f5f5;
            }

            .form-signin {
                max-width: 300px;
                padding: 19px 29px 29px;
                margin: 0 auto 20px;
                background-color: #fff;
                border: 1px solid #e5e5e5;
                border-radius: 5px;
                box-shadow: 0 1px 2px rgba(0,0,0,.05);
            }
            .form-signin .form-signin-heading,
            .form-signin .checkbox {
                margin-bottom: 10px;
            }
            .form-signin input[type="text"],
            .form-signin input[type="password"] {
                font-size: 16px;
                height: auto;
                margin-bottom: 15px;
                padding: 7px 9px;
            }
        </style>
        <script>
            var visible = false;
            function f_showPassword() {
                if (!visible) {
                    $("#UserPassword").attr("type", "text");
                    visible = true;
                    $("#visibilidad").removeClass("glyphicon-eye-open").addClass("glyphicon-eye-close");
                } else {
                    $("#UserPassword").attr("type", "password");
                    visible = false;
                    $("#visibilidad").removeClass("glyphicon-eye-close").addClass("glyphicon-eye-open");
                }
            }
        </script>
    </head>
    <body>
        <div class="container">
      <?php
      echo $this->Form->create('User', array('class' => 'form-signin'));
      echo '<p class="text-center" style="font-weight:bold; font-size: 0.97em; margin: 10px 0 15px 0">Login de acceso al CRM Inmobiliario</p>
		<p style="font-size: 1.2em; border-top:1px solid #EEE; border-bottom:1px solid #EEE;" class="text-center">ESPA&Ntilde;A</p>';
      echo $this->Html->image('logo-alfa-franquicias.jpg', ['style' => 'width:100%']);
      echo '<br><br>';
      echo $this->Form->input('username', array('label' => false, 'div' => false, 'class' => 'form-control', 'placeholder' => 'Usuario'));
      echo $this->Form->input('password', array('type' => 'password', 'label' => false, 'div' => false, 'class' => 'form-control', 'placeholder' => 'Password'));
      echo '<div style="margin:-10px 0 10px 0; text-align:right"><a href="#" onclick="f_showPassword()"><i id="visibilidad" class="glyphicon glyphicon glyphicon-eye-open" style="color:#AAA"></i></a></div>';
      echo $this->Html->div('', $this->Session->flash());
      echo $this->Form->submit('Entrar', array('div' => array('class' => 'text-right'), 'class' => 'btn btn-medium btn-primary'));
      ?>
            <div class="row" style="margin-top: 20px; border-top: 1px solid #EEE; padding: 10px 0 0 0">
                <div class="col-sm-6">Alfa Inmobiliaria</div>
                <div class="col-sm-6"><a href="mailto:info@alfainmo.com">info@alfainmo.com</a></div>
            </div>
        <?php echo $this->Form->end(); ?>
        </div>
    </body>
</html>



