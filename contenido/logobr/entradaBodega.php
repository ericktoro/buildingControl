<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	$ver=$_GET['ver'];
	$fechaActual=date('Y-m-d');
	
	$sql="DELETE FROM movimientobodegadetalletemp WHERE usuario_id = '$nombreUsuario'";
	$base8->Execute($sql);
	
	$sql = "SELECT tipomovimiento_nombre, tipomovimiento_id 
			FROM tipomovimiento WHERE tipomovimiento_es = 'E' AND tipomovimiento_ess = 0 ORDER BY tipomovimiento_nombre";
	$menu_tipomovimiento = $base8->Execute($sql);	
	
	$sql = "SELECT proveedor_nombre, proveedor_id 
		    FROM proveedor ORDER BY proveedor_nombre";
	$menu_proveedor = $base9->Execute($sql);
	
	$sql = "SELECT documento_nombre, documento_codigo 
			FROM tipodocumento WHERE documento_codigo = 'E' ORDER BY documento_nombre";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql="
					SELECT 
					  ".$prefijo."innet.usuario.usuario_nombreapellido,
					  ".$prefijo."innet.usuario.usuario_nombre
					FROM
					  ".$prefijo."innet.usuario
					  INNER JOIN ".$prefijo."innet.acceso ON (".$prefijo."innet.usuario.usuario_nombre = ".$prefijo."innet.acceso.usuario_nombre)
					  INNER JOIN accesobras ON (".$prefijo."innet.usuario.usuario_nombre = accesobras.usuario_id)
					WHERE
					  ".$prefijo."innet.acceso.sistema_id = 10 AND 
					  (".$prefijo."innet.acceso.perfil_id = 10 OR 
					  ".$prefijo."innet.acceso.perfil_id = 40 OR 
					  ".$prefijo."innet.acceso.perfil_id = 50 OR 
					  ".$prefijo."innet.acceso.perfil_id = 60 OR 
					  ".$prefijo."innet.acceso.perfil_id = 80 OR 
					  ".$prefijo."innet.acceso.perfil_id = 100 OR 
					  ".$prefijo."innet.acceso.perfil_id = 110 OR 
					  ".$prefijo."innet.acceso.perfil_id = 120 OR 
					  ".$prefijo."innet.acceso.perfil_id = 150) AND 
					  accesobras.proyecto_codigo = $idProyecto
				   ORDER BY
				      ".$prefijo."innet.usuario.usuario_nombreapellido";	
	$menu_personal = $base2->Execute($sql);
    	
	$sql = "SELECT proyecto_nombre, proyecto_codigo FROM proyecto WHERE proyecto_tipo = 'P' ORDER BY proyecto_nombre";
	$menu_proyectos = $base6->Execute($sql);
    
	$sql="SELECT MAX(movimientobodega_id) FROM movimientobodega WHERE proyecto_id = '$idProyecto'";
	$movimientobodega_id= $base8->GetOne($sql);	
	
	$sql3= "SELECT pe.periodo_codigo FROM ".$prefijo."remuneracion.periodo AS pe INNER JOIN ".$prefijo."LOGOBR.periodoproyecto AS pp ON (pe.periodo_codigo = pp.periodo_codigo) WHERE pp.periodoproyecto_estado='A'  AND obra_codigo = $idProyecto ORDER BY pe.periodo_codigo DESC LIMIT 1";
	$resultado= $base8->Execute($sql3);
	$cuenta_registros=$resultado->RecordCount();
	$rs=$base8->GetArray($sql3);
	//print $contenido.=$sql3;
	$periodo = isset($rs[0]['periodo_codigo']) && $rs[0]['periodo_codigo']!=''  ? $rs[0]['periodo_codigo'] : date("Y-m");
    
	//if($cuenta_registros == 0){ $accion="disabled=disabled"; }
	//else{ $accion=""; } 
	//periodosDate();
	$script_body='onload="fechaCargar(); "';	
	if($ver == 1){ $vers=""; include_once('correosEnviarMovBod.php'); } 
	else{ $vers='none'; }
    
$contenido.='<div id="iddiv" style="display:'.$vers.';">
			 <table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
		     <tr height="25">
					<td width="100%" align="right"><a onclick="ventana(45,'.$movimientobodega_id.')"><img src="'.IMAGENES_DIR.'pdf.png" alt="PDF" border="0" width="45" height="45" /></a></td>
			 </tr>
			 </table>
			 </div>';
	 		 
//$contenido.='<center>FAVOR NO DIGITAR NADA!!!!!</center>';
$contenido.='<div class="hero-unit">
			<p>Entrada a Bodega</p>
			<input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="25%" align="left">Ingreso Segun Movimiento: </td>
				<td width="25%" align="left">'.$menu_tipomovimiento->GetMenu('tipomovimiento_id',$tipomovimiento_nombre,true,'','','id="tipomovimiento_id" onChange="cargar_menusTipoDocumento(this.options[this.selectedIndex].value)"').'</td>
				<td width="25%" align="left">N Orden Compra: </td>
				<td width="25%" align="left"><input type="text" id="orden_compra" disabled="disabled" onBlur="cargar_proveedores(this.value)" value="0"/></td>
			</tr>
			<tr height="25">
				<td width="25%" align="left">Documento de Respaldo: </td>
				<td width="25%" align="left">'.$menu_tipodocumento->GetMenu('documento_id',$documento_nombre,true,'','','id="documento_id" onChange="activarOptions(this.options[this.selectedIndex].value)"').'</td>
				<td width="25%" align="left">Numero: </td>
				<td width="25%" align="left"><input type="text" id="folio" onBlur="validarFolio(this.value)"/></td>			
			</tr>
			<tr height="25">
				<td width="25%" align="left">Proveedor: </td>
				<td width="25%" align="left"><div id="busqueda" style="display:none;"><a href="javascript:ventana(46)">Buscar</a></div>'.$menu_proveedor->GetMenu('proveedor_id',$proveedor_nombre,true,'','','id="proveedor_id" disabled="disabled"').'</td>
				<td width="25%" align="left">Personal Retira: </td>
				<td width="25%" align="left">'.$menu_personal->GetMenu('personal_id',$personal_nombre,true,'','','id="personal_id" disabled="disabled"').'</td>
			</tr> 
			<tr height="25">
				<td width="25%" align="left">Fecha Documento: </td>
				<td width="25%" align="left"><input name="start_date" id="start_date"  onkeydown="return false" value="'.$fechaActual.'" /></td>
				<td width="25%" align="left">Obra:</td>
				<td width="25%" align="left">'.$menu_proyectos->GetMenu('proyecto_destinoid',$proyecto_nombre,true,'','','id="proyecto_destinoid" disabled="disabled"').'</td>
			</tr> 
			<tr height="25">
				<td width="100%" align="center" colspan="4"><button class="btn btn-primary" '.$accion.' type="button" id="generar" onclick="refrescarTablaDetalleBodega()"><i class="icon-ok icon-white"></i> Cargar</button>  </td>
			</tr>
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center"><div id="detalle"></div></td>
			</tr>
			</table>
			</div>';
			

?>