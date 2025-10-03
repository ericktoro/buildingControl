<?PHP
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');

$tipomovimiento_id=$_POST['tipomovimiento_id'];

$documento_codigo=$_POST['documento_id']; 

$idProveedor=$_POST['idProveedor'];


	$sql = "SELECT concat(IF(tipomovimiento.tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',tipomovimiento.tipomovimiento_nombre)
			FROM tipomovimiento WHERE tipomovimiento_id='$tipomovimiento_id'";
	$tipomovimiento_nombre=$base8->GetOne($sql);

    $sql = "SELECT tipodocumento.documento_nombre  FROM finanzas.tipodocumento
 		    WHERE documento_codigo='$documento_codigo'";
 	$documento_nombre=$base10->GetOne($sql);


	$sql="SELECT proveedor_nombre FROM proveedor WHERE  proveedor_id='$idProveedor'";
	$proveedor_nombre=$base9->GetOne($sql);

	//RESCATO LAS VARIABLES DEL FORMULARIO
	if ($_POST["tipomovimiento_id"]){
	$condicion.=' tipomovimiento.tipomovimiento_id = "'.$_POST["tipomovimiento_id"].'" AND';
	}
	
	if ($_POST["documento_codigo"]){
	$condicion.=' movimientobodega.documento_id = "'.$_POST["documento_codigo"].'" AND';
	}
	
	if ($_POST[" movimientobodega_foliodoc"]){
	$condicion.=" movimientobodega.movimientobodega_foliodoc = '".$_POST['movimientobodega_foliodoc']."' AND";
	}
	
	if ($_POST["recurso_nombre"]){
	$condicion.=" recurso.recurso_nombre LIKE '%".$_POST['recurso_nombre']."%' AND";
	}
	
	if ($_POST["idProveedor"]){
	$condicion.=" movimientobodega.proveedor_id = '".$_POST['idProveedor']."' AND";
	}
	
	if ($_POST["ordencompra_id"] && $_POST["ordencompra_id"]<>0){
	$condicion.=" movimientobodega.ordencompra_id = '".$_POST['ordencompra_id']."' AND";
	}

	if ($_POST["start_date"]){
	$condicion.=" DATE_FORMAT(movimientobodega.movimientobodega_fecha,'%Y-%m-%d') >= '".$_POST['start_date']."' AND";
	}
	
	if ($_POST["end_date"]){
	$condicion.=" DATE_FORMAT(movimientobodega.movimientobodega_fecha,'%Y-%m-%d') <= '".$_POST['end_date']."' AND";
	}


	  $sql="SELECT 
			  movimientobodega.movimientobodega_id,
			  movimientobodega.proyecto_obraid,
			  movimientobodega.movimientobodega_fecha,
			  tipomovimiento.tipomovimiento_es,
			  concat(IF(tipomovimiento.tipomovimiento_es = 'E', 'ENTRADA ', 'SALIDA '), ' ', tipomovimiento.tipomovimiento_nombre) AS MOVIMIENTO,
			  LOGABA.recurso.recurso_nombre,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad,
			  LOGABA.umedida.umedida_corto,
			  movimientobodega.documento_id,
			  movimientobodega.movimientobodega_foliodoc,
			  movimientobodega.proveedor_id,
			  movimientobodega.ordencompra_id,
			  `LOGPRE`.`partida`.partida_nombre
			FROM
			  movimientobodega
			  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN LOGABA.recurso ON (movimientobodegadetalle.recurso_id = LOGABA.recurso.recurso_id)
			  INNER JOIN LOGABA.umedida ON (movimientobodegadetalle.umedida_id = LOGABA.umedida.umedida_id)
			  LEFT JOIN `LOGPRE`.`presupuestopartida` ON (movimientobodegadetalle.partida_id = `LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  LEFT JOIN `LOGPRE`.`partida` ON (`LOGPRE`.`presupuestopartida`.partida_id = `LOGPRE`.`partida`.partida_codigo)
			WHERE $condicion movimientobodega.proyecto_id =$idProyecto";
	  $resultado=$base8->Execute($sql);
	  $cantidadregistro=$resultado->RecordCount();
	  $results=$base8->Execute($sql);	
      //print $sql;
	$sql = "SELECT  
		    concat(IF(`tipomovimiento`.tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',`tipomovimiento`.tipomovimiento_nombre) AS tipomovimiento_nombre, 
		   `tipomovimiento`.tipomovimiento_id
			FROM tipomovimiento";
	$menu_tipomovimiento = $base8->Execute($sql);
	
	$sql = "SELECT  `tipodocumento`.documento_nombre, `tipodocumento`.documento_codigo
  			FROM finanzas. `tipodocumento`
			WHERE `tipodocumento`.documento_movbod = -1";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql="SELECT proveedor_nombre, proveedor_id FROM proveedor ORDER BY proveedor_nombre";
	$menuProveedor=$base9->Execute($sql);
	
	$sql = "SELECT CONCAT(p.personal_apaterno,' ',p.personal_amaterno,' ',p.personal_nombre) AS nombre, p.personal_codigo 
			FROM altabaja AS a INNER JOIN personal AS p ON (a.personal_codigo = p.personal_codigo)
			WHERE a.cargos_codigo = 28 AND 
		    a.personal_ingreso <= DATE_FORMAT(NOW(),'%Y-%m-%d') AND
	  	    a.personal_egreso >= DATE_FORMAT(NOW(),'%Y-%m-%d') AND a.proyecto_codigo = '$idProyecto' ORDER BY p.personal_apaterno";
	$menu_personal = $base3->Execute($sql);
	
	$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
	$UsuarioProy=$base6->GetOne($sql);
	//print 'user'.$UsuarioProy;
	
$script_body='onload="refrescarTablaObrasExamSol(); fechasValida()"';	

$contenido.='<fieldset>
			<legend>Examinador de Movimiento Bodega</legend>';
if($UsuarioProy == 0){
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%"></td>
				<td align="center" width="33%">
				<a href="#" onclick="efectoObra(); return false;">Mostrar Obras</a>
				<div id="div_obras" style="background:'.$color10.'; display:none;">
 				 	<div id="obras"></div>
 				</div>		
				</td>
				<td width="33%"></td>
			</tr>
			</table>';
}

$contenido.='<form id="form" action="?go=examinadorMovimientoBodega" method="post" >
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
			    <td align="left">Tipo:</td>
 			    <td align="left">'.$menu_tipomovimiento->GetMenu('tipomovimiento_id',$tipomovimiento_nombre,true,'','','id="tipomovimiento_id" onChange="cargar_menusTipoDocumento2(this.options[this.selectedIndex].value)"').'</td>
			    <td align="left">Documento</td>
			    <td align="left">'.$menu_tipodocumento->GetMenu('documento_id',$documento_nombre,true,'','','id="documento_id"').'</td>
  			    <td align="left">Numero:</td>
			    <td align="left"><input name="solicitudmaterial_id" type="text" id="solicitudmaterial_id" value="'.$_POST["solicitudmaterial_id"].'"></td>
			    <td align="left"></td>
			    <td align="left"></td>
			</tr>
			<tr height="25">
				<td width="25%" align="left">Periodo: </td>
				<td width="25%" align="left"><input name="start_date" id="start_date" onkeydown="return false" /></td><td width="25%" align="left">Hasta: </td>
				<td width="25%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$_POST["end_date"].'"/></td>
				<td width="25%" align="left">Proveedor</td>
				<td width="25%" align="left">'.$menuProveedor->GetMenu('idProveedor',$proveedor_nombre,true,'','','id="idProveedor"').'</td>
				
			  </tr> 
  			
			<tr height="25">
				<td width="25%" align="left">Recurso: </td>
				<td width="25%" align="left"><input type="text" name="recurso_nombre" id="recurso_nombre" value="'.$_POST["recurso_nombre"].'"/></td>
				<td width="25%" ><input type="submit" id="buscar" class="boton" value="Buscar"/></td>
				<td width="25%" ><input type="reset" id="limpiar" class="boton" value="Limpiar" onClick="limpiarExaminadorMovimientoBodega();"/></td>
				<td align="left">N Documento</td>
			  	<td align="left"><input name="ordencompra_id" type="text" id="ordencompra_id" value="'.$_POST["ordencompra_id"].'"></td>
			</tr>
			</table>
			</form><table width="100%" id="theTable" cellpadding="0" cellspacing="0" class="sortable-onload-3-reverse colstyle-alt paginate-15 max-pages-7" >
			<thead>
			<tr height="25">
				<th width="5%">SIS</th>
				<th width="10%">Folio</th>
				<th width="10%">Fecha</th>
				<th width="20%">Movimiento</th>
				<th  width="20%">Recurso</th>
				<th width="10%">Cantidad S.</th>
				<th width="10%">Cantidad E.</th>
				<th width="10%">UM</th>
				<th width="5%">&nbsp;</th>
				
				
			</tr>
			</thead>
			<tbody>';
			
			$folio=0;
			$cantidadRegs=0;
			foreach ($results as $result){
			if ($result['tipomovimiento_es']=="E"){
			$entrada=$result['movimientobodegadetalle_cantidad'];
			$salida='';
			$partida='';
			}
			else{
			$salida=$result['movimientobodegadetalle_cantidad'];
			$entrada='';
			$partida='/ '.$result['partida_nombre'];
			}
			
				
				if($_POST["start_date"] || $_POST["recurso_nombre"] || $_POST["idProveedor"] || $_POST["movimientobodega_foliodoc"] || $_POST["tipomovimiento_id"] || $_POST["documento_codigo"]  || $_POST["ordencompra_id"]){
				$cantidadRegs++;
				$contenido.='<tr height="25">
							
				<td class="total"  align="center">'.$result['movimientobodega_id'].'</td>
				<td class="total"  align="right">'.$result['movimientobodega_foliodoc'].'</td>
				<td class="total"  align="center">'.$result['movimientobodega_fecha'].'</td>
				<td class="total"  align="left">'.$result['MOVIMIENTO'].' '.$partida.'</td>
				<td class="total"  align="left">'.$result['recurso_nombre'].'</td>
				<td class="total"  align="right">'.$salida.'</td>
				<td class="total"  align="right">'.$entrada.'</td>
				<td class="total"  align="center">'.$result['umedida_corto'].'</td>
				<td class="total"></td>
				
			</tr>
			';  
				
				}
			
			}
			
 $contenido.='</tbody></table>';
 $contenido.='<table width="100%"><tr><td align="center" colspan="16">'.$cantidadRegs.' Registros Encontrados</td></tr></tbody></table>
			
	  </fieldset>';
?>