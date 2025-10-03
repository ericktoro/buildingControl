<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');

//$script_body='onload="refrescarTablaAnalisisPrecioVisar(); refrescarTablaObrasTodas2()"';
$script_body='onload="refrescarTablaAnalisisPrecioVisar()"';

$contenido.='<div class="hero-unit">
            <p>Visacion Analisis Precio</p>
			<div id="analisisPrecio"></div>
			<div id="procesoCompraGenerados"></div>
			<input id="fechaOperacion" type="hidden" size="15" value="'.$fechaOperacionProceso.'">
			';

?>