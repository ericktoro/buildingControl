<?PHP
//$base->debug= true;

$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
if($nombreUsuario == 'sistemas' || $nombreUsuario == 'drf'){

$script_body='onload="refrescarTablaUnidadesDeMedidas(1)"';

$contenido.='<div class="hero-unit">
             <p>Unidades de Medidas</p>
             <div id="examinador"></div>
             </div>';
			 
}

?>