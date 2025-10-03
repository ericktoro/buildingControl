<?php
$solicitudId = $_GET['solicitud_id'];
$estado = $_GET['estado'];

$script_body='onload="refrescarTablaEliminarRecursos('.$solicitudId .')"';
$contenido='
<br>
<input name="" type="hidden" id="estado"  value="'.$estado.'"/>
<div id="mantenedor"></div>
';



?>