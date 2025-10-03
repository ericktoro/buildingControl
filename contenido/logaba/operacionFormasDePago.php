<?
//$base4->debug= true;
//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$formapago_nombre=$_POST['formapago_nombre'];
$formapago_dias=$_POST['formapago_dias'];

///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="INSERT INTO formapago (formapago_nombre, formapago_dias) VALUES ('$formapago_nombre', '$formapago_dias')";
	$base2->Execute($sql);
    header("Location: ?go=formasDePago");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$sql="UPDATE formapago SET formapago_nombre='$formapago_nombre', formapago_dias='$formapago_dias' WHERE formapago_id = '$id_get'";
	$base2->Execute($sql);
	header("Location: ?go=formasDePago");
}
//eliminacion Usuario
if($operacion=="Eliminar"){	
	$sql="DELETE FROM formapago WHERE formapago_id = '$id_get'";
	//$base9->Execute($sql);
    header("Location: ?go=formasDePago");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" id="guarda"  type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
	$numeroFolio=0;
	$ordenCompra=0;
}
if ($opcion=="modificar"){
	$sql="SELECT * FROM formapago WHERE formapago_id = '$id_get'";
	$results=$base2->GetRow($sql);
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';		
	$titulo="Modificacion de ";
	$disabled2='onKeyDown="return false"';
}
if ($opcion=="eliminar"){
    $sql="SELECT * FROM formapago WHERE formapago_id = '$id_get'";
	$results=$base2->GetRow($sql);
	
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
            <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='onKeyDown="return false"';
    $titulo="Eliminar ";
}		
		
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='<div class="hero-unit">
            <center>
            <div STYLE="width:550px">
            <p>'.$titulo.'Forma de Pago</p>
            <form id="validacion" name="form1" method="post" action="?go=operacionFormasDePago" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  				
			<input name="id_get" type="hidden" id="id_get" value="'.$id_get.'" size="32" />	
				
  			<tr height="25">
   				<td width="40%" align="right">Forma de Pago * </td>
    			<td width="60%" align="left"><input name="formapago_nombre" type="text" id="formapago_nombre" '.$disabled.' value="'.$results['formapago_nombre'].'" size="32" /></td>
  			</tr>  
  			<tr height="25">
    			<td width="40%" align="right">Dias * </td>
   				<td width="60%" align="left"><input name="formapago_dias" type="text" id="formapago_dias" size="12" class="required" value="'.$results['formapago_dias'].'" '.$disabled.' /></td>
      		</tr>
  			
 			<tr align="center">
    			<td width="100%" colspan="2">
      			'.$boton.'
	            <button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
				</td>
  			</tr>
			</table>
			</div>
			</div>';
  
?>