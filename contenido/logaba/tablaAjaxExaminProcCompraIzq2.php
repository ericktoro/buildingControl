<?PHP
include ("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 if (isset($_REQUEST['opcion'])) 
     {
          $opcion = $_REQUEST['opcion'];
          //print $opcion;
	 }
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 7 ";
	
	$resultas= $base2->Execute($sql);
	$cantidadAsignados=$resultas->RecordCount();	
	$results=$base2->GetArray($sql);
	//print $sql;
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 8 OR 
			  MAX(procesocompravisacion.tipovisacion_id) = 12 OR 
			  MAX(procesocompravisacion.tipovisacion_id) = 14"; 
	
	$resultas= $base2->Execute($sql);
	$cantidadCotizacion=$resultas->RecordCount();
	
$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 9 ";
	$resultas= $base2->Execute($sql);
	$cantidadAnalicisPrecio=$resultas->RecordCount();
	//print $sql;
$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id)";
if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion'"; }		
	$sql.=" GROUP BY
			  procesocompravisacion.procesocompra_id
			HAVING
			  MAX(procesocompravisacion.tipovisacion_id) = 10 ";
	$resultas= $base2->Execute($sql);
	$cantidadAnalicisPrecioGC=$resultas->RecordCount();
	
	$sql = "SELECT 
			  procesocompravisacion.procesocompra_id,
			  MAX(procesocompravisacion.tipovisacion_id) AS tipovisacion, 
			  (SELECT COUNT(procesocompra_id) FROM ordencompra
      		   WHERE ordencompra.`procesocompra_id` = `procesocompra`.`procesocompra_id`) AS cantidad
			FROM
			  `procesocompra`
			  INNER JOIN procesocompravisacion ON (`procesocompra`.procesocompra_id = procesocompravisacion.procesocompra_id) ";
	if($opcion != '0'){ $sql.=" WHERE procesocompra.usuario_id = '$opcion' "; }			
	$sql.="	GROUP BY procesocompravisacion.procesocompra_id
			HAVING (tipovisacion = 11 OR tipovisacion = 13) AND cantidad = 0 ";
	//print $sql;
	$resultas= $base2->Execute($sql);
	$cantidadPendientes=$resultas->RecordCount();
	
	
	$sql="SELECT *
		  FROM
  		 `ordencompra`
  		INNER JOIN `procesocompra` ON (`ordencompra`.procesocompra_id = `procesocompra`.procesocompra_id) 
  		WHERE ordencompra.ordencompra_estado = 0";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }
	$resultas= $base2->Execute($sql);
	$cantidadOC=$resultas->RecordCount();
	
	$sql="SELECT *
		  FROM
  		 `ordencompra`
  		INNER JOIN `procesocompra` ON (`ordencompra`.procesocompra_id = `procesocompra`.procesocompra_id) 
  		WHERE ordencompra.ordencompra_estado = 1";
	if($opcion != '0'){ $sql.=" AND procesocompra.usuario_id = '$opcion' "; }
	$resultas= $base2->Execute($sql);
	$cantidadOCA=$resultas->RecordCount();
	
	//}
?>
            <fieldset>
			<legend>Cantidades de P.C</legend>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,1)">Asignadas: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,1)"><?=$cantidadAsignados;?></td>
			</tr>
			<tr height="25">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,2)">Cotizaciones: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,2)"><?=$cantidadCotizacion;?></td>
			</tr>
			<tr height="25"">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,3)">V.B. Abastecimiento: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,3)"><?=$cantidadAnalicisPrecio;?></td>
			</tr>
			<tr height="25"">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,4)">V.B Gerente Const.: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,4)"><?=$cantidadAnalicisPrecioGC;?></td>
			</tr>
			<tr height="25"">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,5)">O.C. Pendientes: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,5)"><?=$cantidadPendientes;?></td>
			</tr>
			<tr height="25"">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,6)">O.C. Generadas: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,6)"><?=$cantidadOC;?></td>
			</tr>
			<tr height="25"">
				<td class="total" width="50%" align="right" onClick="refrescaTablas(2,7)">O.C. Anuladas: </td>
				<td class="total" width="50%" align="left" onClick="refrescaTablas(2,7)"><?=$cantidadOCA;?></td>
			</tr>
			</table>
			</fieldset>			
<?php 
}
?>