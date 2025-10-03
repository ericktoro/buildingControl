<?
//$base4->debug= true;
//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=nuevo;
$id_get=$_GET["id_get"];
$idProceso=$_POST['idProceso'];

//recuperacion de variables
$rut=$_POST['rut'];
$rut_dv=$_POST['rut_dv'];
$nombre = $_POST["nombre"];
$nombre_fantasia=$_POST['nombre_fantasia'];
$nombre_corto=$_POST['nombre_corto'];
$direccion=$_POST['direccion']; 
$comuna=$_POST['comuna'];
$rubro=$_POST['rubro'];
$fono_codigo=$_POST['fono_codigo'];
$fono=$_POST['fono'];
$fax_codigo=$_POST['fax_codigo'];
$fax=$_POST['fax'];
$nombre_contacto=$_POST['nombre_contacto'];
$codigo_contacto=$_POST['codigo_contacto'];
$fono_contacto=$_POST['fono_contacto'];


///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="INSERT INTO proveedor (proveedor_rut, proveedor_dv, proveedor_nombre, proveedor_nombrefantasia, proveedor_nombrecorto, 
	proveedor_direccion, comuna_codigo, rubro_codigo, proveedor_fonoarea, proveedor_fononumero, proveedor_faxarea, proveedor_faxnumero, 
	proveedor_contacto, proveedor_contactofonoarea, proveedor_contactofononumero, proveedor_email) VALUES ('$rut', '$rut_dv', '$nombre', 
	'$nombre', '$nombre_corto', '$direccion', '$comuna', '$rubro', '$fono_codigo', '$fono', '$fax_codigo', '$fax', 
	'$nombre_contacto', '$codigo_contacto', '$fono_contacto', '$nombre_fantasia')";
	$base9->Execute($sql);
   // header("Location: ?go=proveedores");
  
 	
}


///////////////////////////////////// Opciones ////////////////////////////////////

    $boton='<input type="submit" id="guarda" value="Guardar" class="boton" />
		    <input name="operacion" type="hidden" class="boton" value="Guardar" />';	
    $titulo="Ingreso de ";
	$numeroFolio=0;
	$ordenCompra=0;



$sql = "SELECT comuna_nombre, comuna_codigo FROM comuna ORDER BY comuna_nombre";
		$menuComuna = $base6->Execute($sql);	
		
$sql = "SELECT rubro_nombre, rubro_codigo FROM rubro ORDER BY rubro_nombre";
		$menuRubro = $base9->Execute($sql);	
		
if($idProceso != ""){		
$script_body='onload="refrescarTablaProveedores2('.$idProceso.')"';
}
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////

$contenido='<center>
            <div STYLE="width:550px">
            <fieldset>
            <legend>'.$titulo.'Proveedor</legend>
            <form id="validacion" name="form1" method="post" action="?go=agregarProveedor" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  			<tr height="25">
  			
  			<input name="idProceso" type="hidden" size="2" value="'.$id_get.'"/>
  			
    			<td width="40%" align="right">Rut * </td>
    			<td width="60%" align="left"><input name="rut" type="text" id="rut" value="'.$results['proveedor_rut'].'" size="10" class="required" '.$disabled.' '.$disabled2.'/>
      			  							 <input name="rut_dv" type="text" id="rut_dv" size="2" value="'.$results['proveedor_dv'].'" class="required" '.$disabled.' '.$disabled2.'/></td>
  			</tr> 	 		
  			<tr height="25">
   				<td width="40%" align="right">Nombre * </td>
    			<td width="60%" align="left"><input name="nombre" type="text" id="nombre" '.$disabled.' value="'.$results['proveedor_nombre'].'" size="20" /></td>
  			</tr>  
  			<tr height="25">
    			<td width="40%" align="right">Mail * </td>
   				<td width="60%" align="left"><input name="nombre_fantasia" type="text" id="nombre_fantasia" size="12" class="required" value="'.$results['proveedor_email'].'" '.$disabled.' />
      			Nombre Corto * 
      			<input name="nombre_corto" type="text" id="nombre_corto" size="8" class="required" value="'.$results['proveedor_nombrecorto'].'" '.$disabled.'/></td>
      		</tr>
  			<tr height="25">
    			<td width="40%" align="right">Direccion * </td>
    			<td width="60%" align="left"><input name="direccion" type="text" id="direccion" size="6" class="required" value="'.$results['proveedor_direccion'].'" '.$disabled.'/>
     		 	Comuna *
				'.$menuComuna->GetMenu('comuna',$nombreComuna,true,'','','id="comuna" class="validate-selection" '.$disabled.'').'      			</td>
  			</tr>  
 			<tr height="25">
    			<td width="40%" align="right">Rubro * </td>
    			<td width="60%" align="left">'.$menuRubro->GetMenu('rubro',$nombreRubro,true,'','','id="rubro" '.$disabled.' class="validate-selection"').'</td>
  			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Fono * </td>
    			<td width="60%" align="left">
				<input name="fono_codigo" type="text" id="fono_codigo" class="required" value="'.$results['proveedor_fonoarea'].' " '.$disabled.' size="2"/>
  				<input name="fono" type="text" id="fono" class="required" value="'.$results['proveedor_fononumero'].'" '.$disabled.' size="12"/></td>
			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Fax * </td>
    			<td width="60%" align="left">
				<input name="fax_codigo" type="text" id="fax_codigo" class="required" value="'.$results['proveedor_faxarea'].' " '.$disabled.' size="2"/>
  				<input name="fax" type="text" id="fax" class="required" value="'.$results['proveedor_faxnumero'].'" '.$disabled.' size="12"/></td>
			</tr>
			<tr align="center">
    			<td width="100%" colspan="2">
      			-------Contacto-------</td>
  			</tr>
			<tr height="25">
    			<td width="40%" align="right">Nombre * </td>
    			<td width="60%" align="left">
				<input name="nombre_contacto" type="text" id="nombre_contacto" class="required" value="'.$results['proveedor_contacto'].' " '.$disabled.' size="20"/></td>
  			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Fono * </td>
    			<td width="60%" align="left">
				<input name="codigo_contacto" type="text" id="codigo_contacto" class="required" value="'.$results['proveedor_contactofonoarea'].' " '.$disabled.' size="2"/>
  				<input name="fono_contacto" type="text" id="fono_contacto" class="required" value="'.$results['proveedor_contactofononumero'].'" '.$disabled.' size="12"/></td>
			</tr>
 			<tr align="center">
    			<td width="100%" colspan="2">
      			'.$boton.'
	            <input type="button" name="Submit2" class="boton" value="Cancelar" onclick="javascript:history.go(-1);" />
				</td>
  			</tr>
			</table
			</fieldset>';
  
?>
