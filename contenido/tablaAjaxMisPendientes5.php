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
	
	 $sql = "SELECT perfil_id FROM acceso WHERE usuario_nombre = '$nombreUsuario' AND sistema_id = '10'";
	 $perfilCodigo=$base->GetOne($sql);

	  $sql="SELECT 
			  `".$prefijo."remuneracion`.`empresa`.empresa_gerente
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`".$prefijo."GESPRO`.`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	 $gerenteConstr=$base->GetOne($sql);
	 //print $sql;
	 //////////////////////////////////// VISAR ANALISIS DE PRECIO /////////////////////////////////////
	 
	 if($gerenteConstr == $nombreUsuario){  //gerente construccion = 81
		$visa = 10; $visa2 = 10;
	}
	if($perfilCodigo == 70 || $perfilCodigo == 140) { //encargado abastecimiento = 131 / 172
		$visa = 9; $visa2 = 14;
	}	 

	$sql=" 	SELECT DISTINCT 
			  (p.procesocompra_id) AS procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
			  (SELECT COUNT(".$prefijo."LOGABA.ordencompra.procesocompra_id) AS FIELD_1 FROM ".$prefijo."LOGABA.ordencompra WHERE ".$prefijo."LOGABA.ordencompra.procesocompra_id = p.procesocompra_id) AS existe,
			  (SELECT MAX(".$prefijo."LOGABA.procesocompravisacion.tipovisacion_id) FROM ".$prefijo."LOGABA.procesocompravisacion WHERE ".$prefijo."LOGABA.procesocompravisacion.procesocompra_id = p.procesocompra_id) AS estado
			FROM
			  ".$prefijo."LOGABA.procesocompra p
			  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
			  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."GESPRO.proyecto pr ON (s.obra_id = pr.proyecto_codigo)
			WHERE
			  s.obra_id = '$idProyecto' AND
			  dp.detalleprocesocompra_estado = 0
			GROUP BY
			  (p.procesocompra_id),
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s')
			HAVING
			  existe = 0
			  AND (estado = $visa OR estado = $visa2) ";	  
	$results=$base2->GetArray($sql);
	//print $sql;
   
 	 $visarAnalisisPrecio=0;

	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	      <p>Analisis de Precio</p>
		  <table class="table table-bordered table-striped">
	 		<tr>
	        	<th style="text-align: center">N P.C.</th>
	        	<th style="text-align: center">Fecha</th>
				<th style="text-align: center">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {		
	
	$visarAnalisisPrecio++;
	
	?><tr>
	        <td ><?=$result['procesocompra_id']?></td>
	        <td ><?=$result['procesocompra_fecha']?></td>
			<td ><?=$estado['diferencia']?></td>
	  </tr><? 

	}
    ?><tr>
	        <th colspan="2" style="text-align: center">Cantidad de Procesos en Analisis: <?=$visarAnalisisPrecio?></th>
			<th ><? if($visarAnalisisPrecio > 0){ ?><a href="?go=analisisDePrecio" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
	 
<?	 
	 
	 
	 
	 
}


?>	 
