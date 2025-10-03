<?PHP
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
     }
     $fecha=date('Y-m-d');
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 
	 
	//////////////////////////////////// MIS PROCESOS DE COMPRA /////////////////////////////////////

	$sql="  SELECT DISTINCT 
			  (p.procesocompra_id) AS procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y') AS procesocompra_fecha,
			  (SELECT COUNT(".$prefijo."LOGABA.ordencompra.procesocompra_id) AS FIELD_1 FROM ".$prefijo."LOGABA.ordencompra WHERE ".$prefijo."LOGABA.ordencompra.procesocompra_id = p.procesocompra_id) AS existe
			FROM
			  ".$prefijo."LOGABA.procesocompra p
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
			  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			WHERE
			  p.usuario_id = '$nombreUsuario' AND 
			  s.obra_id = '$idProyecto'
			GROUP BY
			  (p.procesocompra_id),
			  date_format(p.procesocompra_fecha, '%d-%m-%Y'),
			  p.procesocompra_id
			HAVING
			  existe = 0
		    ORDER BY procesocompra_id";	  
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
    //if($cuenta_registros > 0){
	$procesoscompra = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     
		  <p>Procesos de Compra</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">N P.C.</th>
	        	<th style="text-align: center">Fecha</th>
				<th style="text-align: center">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {		
	
	$procesoscompra++;
	
	?><tr>
	        <td><?=$result['procesocompra_id']?></td>
	        <td><?=$result['procesocompra_fecha']?></td>
			<td><?=$estado['diferencia']?></td>
	  </tr><?
 

	}
    ?><tr>
	        <th colspan="2" style="text-align: center">Cantidad de Procesos de Compra: <?=$procesoscompra?></th>
			<th ><? if($procesoscompra > 0){ ?><a href="?go=misProcesosCompras" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
	 
<?	 
	 
	 
	 
	 
}


?>	 
