<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	$idProyecto=$_COOKIE['Obra'];
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	//print $idProyecto;
	
	$sql="  SELECT 
			  *,
			  date_format(dv.solicitudmaterialvisacion_fecha, '%d-%m-%Y %H:%i:%s') AS solicitudmaterial_fechaingreso
			FROM
			  ".$prefijo."LOGOBR.detallesolicitudmaterial ds
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion dv ON (s.solicitudmaterial_id = dv.solicitudmaterial_id)
			WHERE
			  s.obra_id = $idProyecto AND 
			  dv.tipovisacion_id = 6 AND 
			  ds.detallesolicitudmaterial_estado = 0
			GROUP BY
     		  ds.`detallesolicitudmaterial_id`
			HAVING ds.detallesolicitudmaterial_id NOT IN (SELECT dpc.detallesolicitudmaterial_id
				  FROM ".$prefijo."LOGABA.detalleprocesocompra dpc
				  WHERE			
				  dpc.detalleprocesocompra_estado = 0 OR
				  dpc.detalleprocesocompra_estado = 2)";
	
	
	$results=$base8->GetArray($sql);
	//print $sql;
   //en tipovisacion_id = 1 -> cambiar por 6 (genera el cron)
   
	$sql="SELECT proyecto_nombre FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	$proyecto=$base6->GetOne($sql);
	//print $proyecto;
?>

<p>Detalle: <?=$proyecto;?></p>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="5%" style="text-align: center">Codigo</th>
	  		<th width="20%" style="text-align: center">Material</th>
	  		<th width="5%" style="text-align: center"></th>
	  		<th width="10%" style="text-align: center">UM</th>
	  		<th width="10%" style="text-align: center">Cantidad</th>
            <th width="10%" style="text-align: center">Fecha</th>
            <th width="20%" style="text-align: center">Partida</th>
			<th width="10%" style="text-align: center"></th>
	</tr>
<?     
 	 $x=0;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
     foreach($results as $result) 
     {	
     if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  		 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, u.umedida_corto 
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' AND 
  				   rm.recursoumedida_tipo = 'P'";
				$recurso=$base8->GetRow($sql);
				//print $sql;
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' 
     				   AND rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, u.umedida_corto 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' AND 
  					   rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, u.umedida_corto 
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' 
				   AND rm.recursoumedida_tipo = 'P'";
		 	$recurso=$base8->GetRow($sql);
     	}	 
     	
     		$sql="SELECT p.partida_nombre FROM partida AS p 
     		  	  JOIN presupuestopartida AS pp ON p.partida_codigo = pp.partida_id
     			  WHERE pp.presupuestopartida_id = '".$result['partida_id']."'";
     		$partida=$base4->GetOne($sql);

     		$sql="SELECT COUNT(solicitudmaterialvisacion_id) FROM solicitudmaterialvisacion  
     			  WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."' AND solicitudmaterialvisacion_comentario != ''";
			$comentarios= $base8->GetOne($sql);
			
			?>
	<tr>
	           <td style="text-align: center"><?=$result['solicitudmaterial_id'];?></td>              
	           <td style="text-align: left"><?=$recurso['recurso_nombre'];?> </td>               
	           <td style="text-align: center"><input type="checkbox" name="check<?=$x;?>" id="check<?=$x;?>" value="checkbox" onChange="asignarSolicitud(<?=$result['detallesolicitudmaterial_id'];?>,<?=$x;?>,'<?=$nombreUsuario;?>');" />
			   					  <input type="hidden" name="documento<?=$x;?>" id="documento<?=$x;?>" value="0" size="2" /></td>
	           <td style="text-align: center"><?=$recurso['umedida_corto'];?> </td>
			   <td style="text-align: center"><input type="text" class="input-small" name="cantidad<?=$x;?>" id="cantidad<?=$x;?>" size="8" value="<?=$result['detallesolicitudmaterial_cantidad'];?>"/></td>
			   <td style="text-align: center"><?=$result['solicitudmaterial_fechaingreso'];?> </td>
			   <td style="text-align: left"><?=$partida;?> </td>
			   <td style="text-align: center"><?php if($comentarios > 0) { ?><button class="btn btn-primary" type="button" name="ver" onclick="ventana(20,<?=$result['solicitudmaterial_id'];?>);"><i class="icon-search icon-white"></i> Ver</button><?php } ?></td>
	</tr>
				  
	<?php 			  
	$x++;

	}
	
?>
<tr height="20">
    <td></td>
    <td></td>
    <td style="text-align: center" colspan="2"><button class="btn btn-primary" type="button" name="pagar" onclick="ventana(19,<?=$x?>)"><i class="icon-thumbs-up icon-white"></i> Asignar</button></td>
    <td></td>
    <td></td>
    <td></td>
	<td></td>
  </tr>
<tr><td colspan="8" style="text-align: center">Numero de registros encontrados:  <?=$x; ?></td></tr></table>	

<?
}
?>
