<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaActual=date('Y-m-d');

$script_body='onload="refrescarTablaExaminadorPartidas()"';

$contenido.='<div class="hero-unit">
			 <p>Examinador de Partidas</p>
			 <div id="detalle"></div>
			 </div>';

?>