<?php 
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
			
$idProyecto=$_COOKIE['Obra'];

//$script_body='onload="refrescarTablaObrasLiberarSM(); refrescarTablaLiberarSolicitudMaterial()"';	
$script_body='onload="refrescarTablaLiberarSolicitudMaterial()"';	

$contenido.='<div class="hero-unit">
			 <p>Solicitudes de Material</p>';

$contenido.='<div id="detalle"></div>
			 </div>';




















?>