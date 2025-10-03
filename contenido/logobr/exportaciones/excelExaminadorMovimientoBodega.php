<?PHP
//$base8->debug=true;
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");  
	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$fechaActual=date('Y-m-d');

$tipomovimiento_id=$_GET['tipomovimiento_id'];

$documento_codigo=$_GET['documento_id']; 

$idProveedor=$_GET['idProveedor'];


	$sql = "SELECT concat(IF(tipomovimiento.tipomovimiento_es='E','ENTRADA ','SALIDA '),' ',tipomovimiento.tipomovimiento_nombre)
			FROM tipomovimiento WHERE tipomovimiento_id='$tipomovimiento_id'";
	$tipomovimiento_nombre=$base8->GetOne($sql);

    $sql = "SELECT tipodocumento.documento_nombre  FROM finanzas.tipodocumento
 		    WHERE documento_codigo='$documento_codigo'";
 	$documento_nombre=$base10->GetOne($sql);


	$sql="SELECT proveedor_nombre FROM proveedor WHERE  proveedor_id='$idProveedor'";
	$proveedor_nombre=$base9->GetOne($sql);

	//RESCATO LAS VARIABLES DEL FORMULARIO
	if ($_GET["tipomovimiento_id"]){
	$condicion.=' tipomovimiento.tipomovimiento_id = "'.$_GET["tipomovimiento_id"].'" AND';
	}
	
	if ($_GET["documento_codigo"]){
	$condicion.=' movimientobodega.documento_id = "'.$_GET["documento_codigo"].'" AND';
	}
	
	if ($_GET[" movimientobodega_foliodoc"]){
	$condicion.=" movimientobodega.movimientobodega_foliodoc = '".$_GET['movimientobodega_foliodoc']."' AND";
	}
	
	if ($_GET["recurso_nombre"]){
	$condicion.=" recurso.recurso_nombre LIKE '%".$_GET['recurso_nombre']."%' AND";
	}
	
	if ($_GET["idProveedor"]){
	$condicion.=" movimientobodega.proveedor_id = '".$_GET['idProveedor']."' AND";
	}
	
	if ($_GET["ordencompra_id"] && $_GET["ordencompra_id"]<>0){
	$condicion.=" movimientobodega.ordencompra_id = '".$_GET['ordencompra_id']."' AND";
	}

	if ($_GET["start_date"]){
	$condicion.=" DATE_FORMAT(movimientobodega.movimientobodega_fecha,'%Y-%m-%d') >= '".$_GET['start_date']."' AND";
	}
	
	if ($_GET["end_date"]){
	$condicion.=" DATE_FORMAT(movimientobodega.movimientobodega_fecha,'%Y-%m-%d') <= '".$_GET['end_date']."' AND";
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


$contenido='<table width="100%" border="1" cellpadding="0" cellspacing="0" >
			<tr height="25">
				<th width="5%">Folio</th>
				<th width="10%">N Documento</th>
				<th width="10%">Fecha</th>
				<th width="20%">Movimiento</th>
				<th  width="20%">Recurso</th>
				<th width="10%">Cantidad S.</th>
				<th width="10%">Cantidad E.</th>
				<th width="10%">UM</th>
				<th width="5%">O.C</th>
				
				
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
			
				
				/* if($_GET["start_date"] || $_GET["recurso_nombre"] || $_GET["idProveedor"] || $_GET["movimientobodega_foliodoc"] || $_GET["tipomovimiento_id"] || $_GET["documento_codigo"]  || $_GET["ordencompra_id"]){ */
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
				<td class="total" align="center">'.$result['ordencompra_id'].'</td>
				
			</tr>
			';  
				
				/* } */
			
			}
			

echo $contenido.='><tr><td align="center" colspan="9">Cantidad de Registros Encontrados: '.$cantidadRegs.'</td></tr></tbody></table>
			
	 ';
?>