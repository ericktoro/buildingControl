<?
//$base8->debug=true;

$recurso_codigo=$_GET['recurso_codigo'];
$idInventario=$_GET['idInventario'];
//$idProyecto=$_COOKIE['Obra'];

//$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

$script_body='onload="refrescarTablaInventarioRegularizar('.$recurso_codigo.','.$idInventario.'); refrescarTablaInventarioRegularizar2('.$recurso_codigo.','.$idInventario.')"';	

$contenido='<table width="100%" border="0" cellpadding="1" cellspacing="1">
    
				<tr>
				 	<td width="100%" align="center"><div id="examinador"></div></td>
			    </tr>
				<tr>
				 	<td width="100%" align="center"><div id="examinador2"></div></td>
			    </tr>
			 </table>';




?>
