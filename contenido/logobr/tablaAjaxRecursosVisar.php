<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idSolicitud']))
     {
          $idSolicitud = $_REQUEST['idSolicitud'];
     }
	 $sql="SELECT * FROM detallesolicitudmaterial WHERE solicitudmaterial_id = '$idSolicitud' AND detallesolicitudmaterial_estado = 0";
	 $results=$base8->GetArray($sql);
	 //QUERY LISTADO DATOS EN LA TABLA

	 

?>

<table class="table table-bordered table-striped">
    <tr height="25">
	  		<td width="5%" style="text-align: center">N</td>
	  		<td width="30%" style="text-align: center">Nombre</td>
			<td width="5%" style="text-align: center">UM</td>
			<td width="12%" style="text-align: center">Cantidad Sol.</td>
			<td width="12%" style="text-align: center">Cantidad Presu.</td>
			<td width="10%" style="text-align: center">Fecha(s)</td>
			<td width="10%" style="text-align: center"></td>
	</tr>
<?     
 	 $i=1;
	 $array = array(); 
	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////		 
     foreach($results AS $result) 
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
  <tr>
       <td style="text-align: center"><?=$result['detallesolicitudmaterial_id']; ?></td>
	   <td style="text-align: left"><?=$nombre; ?> </td>
	   <td style="text-align: center"><?=$nombreum; ?></td>
	   <td style="text-align: center"><input type="text" class="input-small" id="cantidad" value="<?=$result['detallesolicitudmaterial_cantidad']; ?>" onBlur="cambiarCantidadSolictudMaterial(this.value,<?=$result['detallesolicitudmaterial_id']; ?>,<?=$result['detallesolicitudmaterial_cantidad']; ?>,<?=$idSolicitud;?>)"></td>
	   <td style="text-align: right"><?=formatoNumero2($recurso['recurso_cantidad'],2); ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="ventana(17,<?=$result['detallesolicitudmaterial_id']; ?>)"><i class="icon-calendar icon-white"></i></button> </td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="refrescarTablaDetalleSolicitudCancelar(<?=$result['detallesolicitudmaterial_id']; ?>,<?=$idSolicitud;?>,0)"><i class="icon-minus icon-white"></i></button></td>
  </tr>
<?	

	$i++;

     }
	
?>

</table>	

<?
}
?>
