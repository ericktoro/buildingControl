<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];

	$sql="  SELECT 
			  `procesocompra`.procesocompra_id,
			  date_format(procesocompra_fecha,'%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
			  `procesocompra`.usuario_id
			FROM
			  `procesocompra`
			  INNER JOIN detalleprocesocompra AS d ON (d.`procesocompra_id`=procesocompra.`procesocompra_id`)
			WHERE
			  `procesocompra`.procesocompra_estado = 0 AND 
			  `procesocompra`.proyecto_codigo = $idProyecto  AND d.`detalleprocesocompra_estado` <>2 GROUP BY procesocompra_id";
	$results=$base2->GetArray($sql);
	//print $sql;
	
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
	//print $proyecto;
?>

<p><?=$proyecto;?></p>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="30%" style="text-align: center">P. Compra (Solicitud(es))</th>
	  		<th width="15%" style="text-align: center">Fecha</th>
	  		<th width="15%" style="text-align: center">Asignado</th>
	  		<th width="25%" style="text-align: center"></th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 

	 foreach($results as $result) 
     {	
			
		$sql="SELECT COUNT(".$prefijo."LOGABA.ordencompra.procesocompra_id)  FROM ".$prefijo."LOGABA.ordencompra WHERE ".$prefijo."LOGABA.ordencompra.procesocompra_id = ".$result['procesocompra_id']."";
		$existe=$base2->GetOne($sql);
		
		if($existe == 0){
		
		$sql= " SELECT 
				  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id
				FROM
				  `".$prefijo."LOGOBR`.`detallesolicitudmaterial`
				  INNER JOIN detalleprocesocompra ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id = detalleprocesocompra.detallesolicitudmaterial_id)
				WHERE
				  detalleprocesocompra.procesocompra_id = ".$result['procesocompra_id']."";
		$solicitudes=$base2->GetArray($sql);
		$solicitudx='';
		foreach($solicitudes as $solicitud){
		     
		       $solicitudx = $solicitudx.' '.$solicitud['solicitudmaterial_id'].'/';
		}
		

     	
     	?>
			
	<tr height="20">
	           <td style="text-align: left"><?=$result['procesocompra_id'];?> (<?= $solicitudx; ?>)</td>
	           <td style="text-align: center"><?=$result['procesocompra_fecha'];?> </td>
			   <td style="text-align: left"><?=$result['usuario_id'];?></td>
			   <td style="text-align: center"><button class="btn btn-primary" type="button" id="deshabilitar" onclick="ventana(84,<?=$result['procesocompra_id']?>)"><i class="icon-thumbs-down icon-white"></i> Deshabilitar (Quitar de Mis Procesos)</button>
			   </td>

	</tr>
				  
<?php 			  
	$x++;
  }
	
   }
?>

<tr><td colspan="4" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
