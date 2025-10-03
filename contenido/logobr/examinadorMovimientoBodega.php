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

    $sql = "SELECT tipodocumento.documento_nombre  FROM tipodocumento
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
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  movimientobodega.documento_id,
			  movimientobodega.movimientobodega_foliodoc,
			  movimientobodega.proveedor_id,
			  movimientobodega.ordencompra_id,
			  `".$prefijo."LOGPRE`.`partida`.partida_nombre
			FROM
			  movimientobodega
			  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  LEFT JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (movimientobodegadetalle.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
			  LEFT JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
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
  			FROM ".$prefijo."finanzas. `tipodocumento`
			WHERE `tipodocumento`.documento_movbod = -1";
	$menu_tipodocumento = $base10->Execute($sql);
	
	$sql="SELECT proveedor_nombre, proveedor_id FROM proveedor ORDER BY proveedor_nombre";
	$menuProveedor=$base9->Execute($sql);
	

	
	$sql="SELECT COUNT(proyecto_codigo) FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' OR proyecto_supervisor = '$nombreUsuario' OR proyecto_bodeguero = '$nombreUsuario'";
	$UsuarioProy=$base6->GetOne($sql);
	//print 'user'.$UsuarioProy;
	
//$script_body='onload="refrescarTablaObrasExamSol(); fechasValida()"';	
$script_body='onload="fechasValida()"';	

$contenido.='
			<div class="hero-unit">
			<p>Examinador de Movimiento Bodega</p>';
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
				<td width="25%" align="left"><input name="start_date" id="start_date" onkeydown="return false"  value="'.$_POST["start_date"].'"/></td><td width="25%" align="left">Hasta: </td>
				<td width="25%" align="left"><input name="end_date" id="end_date" onkeydown="return false" value="'.$_POST["end_date"].'"/></td>
				<td width="25%" align="left">Proveedor</td>
				<td width="25%" align="left">'.$menuProveedor->GetMenu('idProveedor',$proveedor_nombre,true,'','','id="idProveedor"').'</td>
				
			  </tr> 
  			
			<tr height="25">
				<td width="25%" align="left">Recurso: </td>
				<td width="25%" align="left"><input type="text" name="recurso_nombre" id="recurso_nombre" value="'.$_POST["recurso_nombre"].'"/></td>
				<td width="25%" ><button class="btn btn-primary" id="buscar" type="submit" ><i class="icon-search icon-white"></i> Buscar</button></td>
				<td width="25%" ><button class="btn btn-primary" id="limpiar" type="button" onclick="limpiarExaminadorMovimientoBodega();"><i class="icon-refresh icon-white"></i> Limpiar</button></td>
				<td align="left">N Documento</td>
			  	<td align="left"><input name="ordencompra_id" type="text" id="ordencompra_id" value="'.$_POST["ordencompra_id"].'"></td>
			</tr>
			<tr height="25">		
			  	<td align="right" colspan="6"><a href="contenido/logobr/exportaciones/excelExaminadorMovimientoBodega.php?ordencompra_id='.$_POST["ordencompra_id"].'&tipomovimiento_id='.$_POST["tipomovimiento_id"].'&documento_codigo='.$_POST["documento_codigo"].'&movimientobodega_foliodoc='.$_POST["movimientobodega_foliodoc"].'&recurso_nombre='.$_POST["recurso_nombre"].'&idProveedor='.$_POST["idProveedor"].'&start_date='.$_POST["start_date"].'&end_date='.$_POST["end_date"].'" target="_blank"><img border="0" src="imagenes/xls.png"  width="45px" height="45px" alt="Exportar a Excel" /></a></td>
			</tr>
			
			</table>
			</form>
			<table class="table table-bordered table-striped">
			<tr>
				<th width="5%" style="text-align: center">Folio</th>
				<th width="10%" style="text-align: center">N Doc</th>
				<th width="10%" style="text-align: center">Fecha</th>
				<th width="20%" style="text-align: center">Movimiento</th>
				<th  width="20%" style="text-align: center">Recurso</th>
				<th width="10%" style="text-align: center">Cantidad S.</th>
				<th width="10%" style="text-align: center">Cantidad E.</th>
				<th width="10%" style="text-align: center">UM</th>
				<th width="5%" style="text-align: center">O.C</th>				
			</tr>';
			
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
				$contenido.='<tr>
							
				<td style="text-align: center">'.$result['movimientobodega_id'].'</td>
				<td style="text-align: right">'.$result['movimientobodega_foliodoc'].'</td>
				<td style="text-align: center">'.$result['movimientobodega_fecha'].'</td>
				<td style="text-align: left">'.$result['MOVIMIENTO'].' '.$partida.'</td>
				<td style="text-align: left">'.$result['recurso_nombre'].'</td>
				<td style="text-align: right">'.$salida.'</td>
				<td style="text-align: right">'.$entrada.'</td>
				<td style="text-align: center">'.$result['umedida_corto'].'</td>
				<td style="text-align: center">'.$result['ordencompra_id'].'</td>
				
			</tr>
			';  
				
				}
			
			}
			
 $contenido.='</table>';
 $contenido.='<table width="100%"><tr><td style="text-align: center" colspan="16">Cantidad de Registros Encontrados: '.$cantidadRegs.' </td></tr></table>
			
	  </div>';
?>