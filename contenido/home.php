<?php

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$fecha=date('Y-m-d');
$hora=date('H:i:s');
//print 'ddd'.$_SERVER["REMOTE_ADDR"];

$script_body='onload="cargar_misPendientes('.$_COOKIE['Obra'].')"';
//cargarIndicadores();
/*
$contenido='<div id="login" style="display:none;">
Email <input name="email" type="text" /> Password <input name="password" type="text" /></div>
<a href="#" onclick="Effect.toggle(\'login\',\'appear\'); return false;">Login</a>';
*/
//$contenido='<div id="div"></div>';



if($_COOKIE['Obra'] == ''){
	
	$contenido.='<br><br><br><br><br><br><br><center>	
						<div class="bs-docs-example">
				          <div class="alert alert-info fade in">				            
				            <h4 class="alert-heading">Favor Seleccionar Obra</h4>
				          </div>
				        </div>';
	
	
}
else{


$contenido.='
			 <div class="hero-unit">
             <p>Pendientes y Alertas</p>
             
			 <div class="container-fluid">
			    <div class="row-fluid">
			    	<div class="span4" id="detalle1"></div>
			    	<div class="span4" id="detalle2"></div>
			    	<div class="span4" id="detalle3"></div>
			    </div>
			     <div class="row-fluid">
			    	<div class="span4" id="detalle4"></div>
			    	<div class="span4" id="detalle5"></div>
			    	<div class="span4" id="detalle6"></div>
			    </div>
	        </div>			 
                                 
			</div>
			 ';
}

?>





