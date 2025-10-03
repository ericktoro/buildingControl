<?
//$base4->debug= true;
//creacion de objeto para validacion
$validacion_obj='<script type="text/javascript">var validacion = new Validation(\'validacion\'); </script>';

//recuperacion de variables de accion
$operacion=$_POST["operacion"];
$opcion=$_POST["opcion"];
$id_get=$_POST["id_get"];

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
$mail=$_POST['mail'];
$formapago_id=$_POST['formapago_id'];
$proveedor_replegal=$_POST['proveedor_replegal'];
$proveedor_estado=$_POST['proveedor_estado'];
$proveedor_repleg_rut=$_POST['proveedor_repleg_rut'];
$proveedor_repleg_rut_dv=$_POST['proveedor_repleg_rut_dv'];

///////////////////////////////////// Operaciones ////////////////////////////////////
//eliminacion Usuario
if($operacion=="Guardar"){	
	$sql="INSERT INTO proveedor (proveedor_rut, proveedor_dv, proveedor_nombre, proveedor_nombrefantasia, proveedor_nombrecorto, 
	proveedor_direccion, comuna_codigo, rubro_codigo, proveedor_fonoarea, proveedor_fononumero, proveedor_faxarea, proveedor_faxnumero, 
	proveedor_contacto, proveedor_contactofonoarea, proveedor_contactofononumero, proveedor_email, formapago_id, proveedor_replegal, proveedor_repleg_rut, proveedor_repleg_rut_dv) 
	      VALUES ('$rut', '$rut_dv', '$nombre', 
	'$nombre_fantasia', '$nombre_corto', '$direccion', '$comuna', '$rubro', '$fono_codigo', '$fono', '$fax_codigo', '$fax', 
	'$nombre_contacto', '$codigo_contacto', '$fono_contacto', '$mail', '$formapago_id', '$proveedor_replegal', '$proveedor_repleg_rut', '$proveedor_repleg_rut_dv')";
	$base9->Execute($sql);
    header("Location: ?go=proveedores");
}
//modificacion Usuario
if($operacion=="Modificar"){
	$sql="UPDATE proveedor SET proveedor_nombre='$nombre', proveedor_nombrefantasia='$nombre_fantasia', 
	proveedor_nombrecorto='$nombre_corto', proveedor_direccion='$direccion', comuna_codigo='$comuna', 
	rubro_codigo='$rubro', proveedor_fonoarea='$fono_codigo', proveedor_fononumero='$fono', proveedor_faxarea='$fax_codigo', 
	proveedor_faxnumero='$fax', proveedor_contacto='$nombre_contacto', proveedor_contactofonoarea='$codigo_contacto', 
	proveedor_contactofononumero='$fono_contacto', proveedor_email='$mail', formapago_id='$formapago_id'
	, proveedor_replegal = '$proveedor_replegal', proveedor_estado = '$proveedor_estado',
	proveedor_repleg_rut = '$proveedor_repleg_rut', proveedor_repleg_rut_dv = '$proveedor_repleg_rut_dv' 
	WHERE proveedor_rut = '$rut'";
	$base9->Execute($sql);
	header("Location: ?go=proveedores");
}
//eliminacion Usuario
if($operacion=="Eliminar"){	
	$sql="DELETE FROM proveedor WHERE proveedor_rut = '$rut'";
	//$base9->Execute($sql);
    header("Location: ?go=proveedores");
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
	$sql="SELECT * FROM proveedor WHERE proveedor_rut = '$id_get'";
	$results=$base9->GetRow($sql);
	$boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			<input name="operacion" type="hidden" class="boton" value="Modificar" />';		
	$titulo="Modificacion de ";
	$disabled2='onKeyDown="return false"';
}
if ($opcion=="eliminar"){
    $sql="SELECT * FROM proveedor WHERE proveedor_rut = '$id_get'";
	$results=$base9->GetRow($sql);
	
    $boton='<button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Eliminar</button>
            <input name="operacion" type="hidden" class="boton" value="Eliminar" />';
	$disabled='onKeyDown="return false"';
    $titulo="Eliminar ";
}

$sql = "SELECT comuna_nombre, comuna_codigo FROM comuna ORDER BY comuna_nombre";
		$menuComuna = $base6->Execute($sql);	

if ($opcion!="nuevo"){		
$sql = "SELECT comuna_nombre FROM comuna WHERE comuna_codigo = '".$results['comuna_codigo']."'";		
		$nombreComuna=$base6->GetOne($sql);	}	
		
$sql = "SELECT rubro_nombre, rubro_codigo FROM rubro ORDER BY rubro_nombre";
$menuRubro = $base9->Execute($sql);	

if ($opcion!="nuevo"){		
$sql = "SELECT rubro_nombre FROM rubro WHERE rubro_codigo = ".$results['rubro_codigo'];		
		$nombreRubro=$base9->GetOne($sql);	}	
		
$sql = "SELECT formapago_nombre, formapago_id FROM formapago ORDER BY formapago_nombre";
		$menuFormaPago = $base2->Execute($sql);	

if ($opcion!="nuevo"){		
$sql = "SELECT formapago_nombre FROM formapago WHERE formapago_id = ".$results['formapago_id'];		
		$nombreFormaPago=$base2->GetOne($sql);	}		
		
$menuEstado = ' <select name="proveedor_estado">
				   <option value="1" '; if($results['proveedor_estado'] == 1){ $menuEstado .=' selected="selected" '; } $menuEstado .='>Inactivo</option>
				   <option value="0" '; if($results['proveedor_estado'] == 0){ $menuEstado .=' selected="selected" '; } $menuEstado .='>Activo</option>
				</select>';
 		
	//print 'ddd'.$results['proveedor_estado'];
/////////////////////////////////////CONTENIDO DE LA PAGINA////////////////////////////////////
//onBlur="esrut(this.value)"
$contenido='<div class="hero-unit">
            <center>
            <div STYLE="width:750px">
            <p>'.$titulo.'Proveedor</p>
            <form id="validacion" name="form1" method="post" action="?go=operacionProveedor" >
			<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" align="center">
  			<tr height="25">
    			<td width="40%" align="right">Rut * </td>
    			<td width="60%" align="left"><input name="rut" type="text" id="rut" value="'.$results['proveedor_rut'].'" size="10" class="required" '.$disabled.' '.$disabled2.' />
      			  							 <input name="rut_dv" class="input-small" type="text" id="rut_dv" size="2" value="'.$results['proveedor_dv'].'" class="required" '.$disabled.' '.$disabled2.' /></td>
  			</tr> 	 		
  			<tr height="25">
   				<td width="40%" align="right">Nombre * </td>
    			<td width="60%" align="left"><input name="nombre" type="text" id="nombre" '.$disabled.' value="'.$results['proveedor_nombre'].'" size="32" /></td>
  			</tr>  
  			<tr height="25">
    			<td width="40%" align="right">Nombre Fantasia * </td>
   				<td width="60%" align="left"><input name="nombre_fantasia" type="text" id="nombre_fantasia" size="12" class="required" value="'.$results['proveedor_nombrefantasia'].'" '.$disabled.' />
      			Nombre Corto * 
      			<input name="nombre_corto" type="text" id="nombre_corto" class="input-small" size="8" class="required" value="'.$results['proveedor_nombrecorto'].'" '.$disabled.'/></td>
      		</tr>
  			<tr height="25">
    			<td width="40%" align="right">Direccion * </td>
    			<td width="60%" align="left"><input name="direccion" type="text" id="direccion" class="required" value="'.$results['proveedor_direccion'].'" '.$disabled.' size="32"/>
			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Comuna </td>
				<td width="60%" align="left">'.$menuComuna->GetMenu('comuna',$nombreComuna,true,'','','id="comuna" class="validate-selection" '.$disabled.'').'      			</td>
  			</tr>  
 			<tr height="25">
    			<td width="40%" align="right">Rubro * </td>
    			<td width="60%" align="left">'.$menuRubro->GetMenu('rubro',$nombreRubro,true,'','','id="rubro" '.$disabled.' class="validate-selection"').'</td>
  			</tr>
  			
  			<tr height="25">
    			<td width="40%" align="right">E-Mail  </td>
    			<td width="60%" align="left"><input name="mail" type="text" id="mail"  value="'.$results['proveedor_email'].'" '.$disabled.'/>
			</tr>  			
  			
  			<tr height="25">
    			<td width="40%" align="right">Fono  </td>
    			<td width="60%" align="left">
				<input name="fono_codigo" type="text" id="fono_codigo" class="required" value="'.$results['proveedor_fonoarea'].' " '.$disabled.' size="2"/>
  				<input name="fono" type="text" id="fono" value="'.$results['proveedor_fononumero'].'" '.$disabled.' size="12"/></td>
			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Fax  </td>
    			<td width="60%" align="left">
				<input name="fax_codigo" type="text" id="fax_codigo"  value="'.$results['proveedor_faxarea'].' " '.$disabled.' size="2"/>
  				<input name="fax" type="text" id="fax"  value="'.$results['proveedor_faxnumero'].'" '.$disabled.' size="12"/></td>
			</tr>
			<tr height="25">
    			<td width="40%" align="right">Forma de Pago * </td>
    			<td width="60%" align="left">'.$menuFormaPago->GetMenu('formapago_id',$nombreFormaPago,true,'','','id="formapago_id" '.$disabled.' class="validate-selection"').'</td>
  			</tr>
			
			<tr height="25">
    			<td width="40%" align="right">Nombre Representante Legal  </td>
    			<td width="60%" align="left"><input name="proveedor_replegal" type="text" id="proveedor_replegal" value="'.$results['proveedor_replegal'].'" '.$disabled.' size="32"/>
			</tr>
			<tr height="25">
    			<td width="40%" align="right">Rut Representante Legal</td>
    			<td width="60%" align="left"><input name="proveedor_repleg_rut" type="text" id="proveedor_repleg_rut" value="'.$results['proveedor_repleg_rut'].'" size="10" '.$disabled.'/>
      			  							 <input name="proveedor_repleg_rut_dv" type="text" id="proveedor_repleg_rut_dv" size="2" value="'.$results['proveedor_repleg_rut_dv'].'" '.$disabled.'/></td>
  			</tr> 	
			<tr height="25">
    			<td width="40%" align="right">Estado * </td>
    			<td width="60%" align="left">'.$menuEstado.'</td>
  			</tr>
			<tr align="center">
    			<td width="100%" colspan="2">
      			-------Contacto-------</td>
  			</tr>
			<tr height="25">
    			<td width="40%" align="right">Nombre  </td>
    			<td width="60%" align="left">
				<input name="nombre_contacto" type="text" id="nombre_contacto" class="required" value="'.$results['proveedor_contacto'].' " '.$disabled.' size="20"/></td>
  			</tr>
  			<tr height="25">
    			<td width="40%" align="right">Fono  </td>
    			<td width="60%" align="left">
				<input name="codigo_contacto" type="text" id="codigo_contacto"  value="'.$results['proveedor_contactofonoarea'].' " '.$disabled.' size="2"/>
  				<input name="fono_contacto" type="text" id="fono_contacto"  value="'.$results['proveedor_contactofononumero'].'" '.$disabled.' size="12"/></td>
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