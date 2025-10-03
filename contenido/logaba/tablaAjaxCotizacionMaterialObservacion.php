<?
include ("../../lib/config.php");
//$base2->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{     
     if (isset($_REQUEST['idProceso'])) 
     {
          $idProceso = $_REQUEST['idProceso'];
	 }	    
	 
	 $sql=" SELECT solicitudmaterialvisacion_comentario 
			FROM ".$prefijo."LOGOBR.solicitudmaterialvisacion AS smv 
			JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS dsm ON smv.solicitudmaterial_id = dsm.solicitudmaterial_id 
			JOIN ".$prefijo."LOGABA.detalleprocesocompra AS dpc ON dsm.detallesolicitudmaterial_id = dpc.detallesolicitudmaterial_id 
			JOIN ".$prefijo."LOGABA.procesocompra AS pc ON dpc.procesocompra_id = pc.procesocompra_id 
			WHERE smv.tipovisacion_id = 2 AND pc.procesocompra_id = '$idProceso'";
	 $results=$base2->GetArray($sql);
	 
?>	 
			<table width="60%" border="0" cellpadding="1" cellspacing="1" align="center">
    		 <tr height="25">
			  		<td width="30%">Observaciones Cotizacion</td>
			  		<td width="70%"><textarea id="comentarios" rows="4" cols="50"><?php foreach ($results as $result) {  print "--".$result['solicitudmaterialvisacion_comentario'];  } ?></textarea></td>
			 </tr>
			 </table>
<?php 	 	  
}

?>