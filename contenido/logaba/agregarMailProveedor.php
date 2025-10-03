<?
//$base4->debug= true;
//creacion de objeto para validacion
//$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=nuevo;
$idProceso=$_GET["idProceso"];
$idProveedor=$_GET['idProveedor'];

if(isset($_GET["idProceso"])){ $idProceso=$_GET["idProceso"]; }
else { $idProceso=$_POST["idProceso"]; }
if(isset($_GET["idProveedor"])){ $idProveedor=$_GET["idProveedor"]; }
else { $idProveedor=$_POST["idProveedor"]; }

//recuperacion de variables
session_start();
$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
$proveedor_email = $_POST["proveedor_email"];

///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="UPDATE proveedor SET proveedor_email = '$proveedor_email' WHERE proveedor_id = '$idProveedor'";
	$base9->Execute($sql);
	$sql="INSERT INTO detallecotizaciontempproveedor (proveedor_id, usuario_id, procesocompra_id) VALUES ('$idProveedor', '$nombreUsuario', '$idProceso')";
	$base2->Execute($sql);
}

	$sql="SELECT proveedor_email FROM proveedor WHERE proveedor_id = '$idProveedor'";
	$email=$base9->GetOne($sql);
	
	$sql="SELECT COUNT(proveedor_id) FROM detallecotizaciontempproveedor 
		  WHERE proveedor_id = '$idProveedor' AND procesocompra_id = '$idProceso'";
	$asignadoProveedor=$base2->GetOne($sql);

///////////////////////////////////// Opciones ////////////////////////////////////

    $boton='<input type="submit" id="guarda" value="Asignar" class="boton" />
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
		
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

if($idProceso != ""){		
$script_body='onload="refrescarTablaProveedores2('.$idProceso.')"';
}  
if($asignadoProveedor == 0){
$contenido='<center>
            <div STYLE="width:100%">
            <fieldset>
            <legend>Correo Proveedor</legend>
            <form name="form1" method="post" action="?go=agregarMailProveedor" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  			<tr height="25">
  			
  			<input name="idProceso" type="hidden" size="2" value="'.$idProceso.'"/>
  			<input name="idProveedor" type="hidden" size="2" value="'.$idProveedor.'"/>
  			
    			<td width="40%" align="right">Mail * </td>
    			<td width="60%" align="left"><input name="proveedor_email" type="text" id="proveedor_email" value="'.$email.'" size="10"/></td>
  			</tr> 	 		
 			<tr align="center">
    			<td width="100%" colspan="2">
      			'.$boton.'	           
				</td>
  			</tr>
			</table
			</fieldset>';
}
 else{
 	$contenido='<center>
            <div STYLE="width:100%">
            <fieldset>
            <legend>Correo Proveedor</legend>
            <form name="form1" method="post" action="?go=agregarMailProveedor" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">	
 			<tr align="center">
    			<td width="100%" colspan="2" bgcolor="'.$color2.'">
      			Proveedor Asignado a esta Cotizacion!!	           
				</td>
  			</tr>
			</table
			</fieldset>';
 
 }
?>
