<?
//$base4->debug= true;
//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

//recuperacion de variables
$rubro_nombre=$_POST['rubro_nombre'];

///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="INSERT INTO rubro (rubro_nombre) VALUES ('$rubro_nombre')";
	$base9->Execute($sql);
    //print $sql;
	header("Location: ?go=rubros");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$sql="UPDATE rubro SET rubro_nombre='$rubro_nombre' WHERE rubro_codigo = '$id_get'";
	$base9->Execute($sql);
	//print $sql;
	header("Location: ?go=rubros");
}
//eliminacion Usuario
if($operacion=="Eliminar"){	
	$sql="DELETE FROM rubro WHERE rubro_codigo = '$id_get'";
	//$base9->Execute($sql);
    header("Location: ?go=rubros");
}
///////////////////////////////////// Opciones ////////////////////////////////////
if ($opcion=="nuevo"){
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Guardar</button>
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
	$numeroFolio=0;
	$ordenCompra=0;
}
if ($opcion=="modificar"){
	$sql="SELECT * FROM rubro WHERE rubro_codigo = '$id_get'";
	$results=$base9->GetRow($sql);
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';		
	$titulo="Modificacion de ";
	$disabled2='onKeyDown="return false"';
}
if ($opcion=="eliminar"){
    $sql="SELECT * FROM rubro WHERE rubro_codigo = '$id_get'";
	$results=$base9->GetRow($sql);
	
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
            <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='onKeyDown="return false"';
    $titulo="Eliminar ";
}		
		
	
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='<div class="hero-unit">
            <center>
            <div STYLE="width:600px">
            <p>'.$titulo.'Rubro</p>
            <form id="validacion" name="form1" method="post" action="?go=operacionRubros" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  				
			<input name="id_get" type="hidden" id="id_get" value="'.$id_get.'" size="32" />	
				
  			<tr height="25">
   				<td width="40%" align="right">Rubro * </td>
    			<td width="60%" align="left"><input name="rubro_nombre" type="text" id="rubro_nombre" '.$disabled.' value="'.$results['rubro_nombre'].'" size="32" /></td>
  			</tr>  
  			  			
 			<tr align="center">
    			<td width="100%" colspan="2">
      			'.$boton.'
	             <button class="btn btn-primary" type="button" onclick="javascript:history.go(-1);"><i class="icon-ban-circle icon-white"></i> Cancelar</button>
				</td>
  			</tr>
			</table
			</div>
			</div>';
  
?>