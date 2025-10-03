<?PHP
//$base8->debug=true;
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$fechaOperacionProceso=date('Y-m-d H:i:s');
$id_get=$_GET['id_get'];

$script_body='onload="refrescarModificacionOrdenDeCompra('.$id_get.')"';

$contenido.='<div id="detalle"></div>';

?>