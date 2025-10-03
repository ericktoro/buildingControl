<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');

//$script_body='onload="refrescarTablaMisProcesoCompra(); refrescarTablaObrasTodas()"';
$script_body='onload="refrescarTablaMisProcesoCompra()"';

$contenido.='
			<div class="hero-unit">
            <p>Mis Procesos de Compra</p>
            <div id="procesoCompra"></div>
            <div id="procesoCompraGenerados"></div>
			<input id="fechaOperacion" type="hidden" size="15" value="'.$fechaOperacionProceso.'">
			</div>';

?>