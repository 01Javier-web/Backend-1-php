<?php

require_once "../class/persona.php";

$Javier = new persona();

$Javier->saludar();

require_once "../class/animal.php";

$perro = new perro();

$perro->ladrar();
?>