<?php

include("../../lib/config.php");

if((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	
	$solicitud_id = $_GET['idSolicitud'];
	$estado = $_GET['estado'];
	
	
    $sql="SELECT * FROM detallesolicitudmaterial WHERE solicitudmaterial_id = '$solicitud_id' AND detallesolicitudmaterial_estado = 0";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	
	$results=$base8->GetArray($sql);
	
if($cuenta_registros>0){	
?>	
	
	
<fieldset>
<legend>Detalle Solicitud Material</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25" bgcolor="<?=$color1;?>">
    		<td width="8%" align="center">N Solicitud</td>
	  		<td width="8%" align="center">N Recurso</td>
	  		<td width="35%" align="left">Nombre</td>
			<td width="10%" align="center">UM</td>
			<td width="10%" align="center">Cantidad Sol.</td>
            
			<td width="10%" align="center"></td>
			
	</tr>
    
    <?php
    foreach($results as $result)
    {
    	//if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  	 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, u.umedida_corto, 
		 		   (pr.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad 
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON pr.partida_codigo = par.presupuestopartida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' AND
 				   rm.recursoumedida_tipo = 'P'";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, u.umedida_corto, 
     				   (pr.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad  
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON pr.partida_codigo = par.presupuestopartida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' AND
  					   rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, u.umedida_corto, 
     				   (pr.presupuestorecursos_recursocantidad * par.presupuestopartida_partidacantidad) AS recurso_cantidad   
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS par ON pr.partida_codigo = par.presupuestopartida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' 
					   AND  rm.recursoumedida_tipo = 'P'";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	//}	
     	//else{
     	if($result['recursoreferido_id'] != 0){
			$sql=" SELECT r.recurso_nombre, u.umedida_corto 
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' AND 
 				   rm.recursoumedida_tipo = 'P'";
		 	$recursoRefer=$base8->GetRow($sql);
			
			
			$nombre=$recursoRefer['recurso_nombre'];
			$nombreum=$recursoRefer['umedida_corto'];
			
			
     	}	 
		else
		{
			$nombre= $recurso['recurso_nombre'];
			$nombreum= $recurso['umedida_corto'];
		}
     	
     	if($recurso['presupuestorecursos_recursocantidad'] == ""){ $cant=0; }
     	else { $cant=$recurso['presupuestorecursos_recursocantidad']; }
	 ?>
  <tr height="25">
        <td align="center"><?=$solicitud_id?></td>
       <td align="center"><?=$result['detallesolicitudmaterial_id']; ?></td>
	   <td align="left"><?=$nombre; ?> </td>
	   <td align="center"><?=$nombreum; ?></td>
	   <td align="center"><?=$result['detallesolicitudmaterial_cantidad'];?></td>
      
       <td align="center">
       <a href="javascript:ventana(103,<?=$solicitud_id?>,<?=$result['detallesolicitudmaterial_id']?>,'<?=$nombre?>',<?=$result['detallesolicitudmaterial_cantidad']?>);">
       <img src="<?=IMAGENES_DIR; ?>delete.png" width="23px" height="23px" border="0" />
       </a>
       </td>
	  
  </tr>
    
    
    <?php
    }
  
}
else
{?>
	
	<br><br><br><center><h3>Solicitud Sin recursos Asociados</h3></center>
    
<?php	
}
}

?>