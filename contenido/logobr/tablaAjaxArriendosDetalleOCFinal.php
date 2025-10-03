<?
include("../../lib/config.php");
$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	 if (isset($_REQUEST['ocompra']))
     {
          $ocompra = $_REQUEST['ocompra'];
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $fechaActual=date('Y-m-d');
	 
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 $sql = "SELECT 
			  detalleordencompra.ordencompra_id,
			  detalleordencompra.detalleordencompra_id,
			  detallecotizacion.material_id,
			  detallecotizacion.umedida_id,
			  detallecotizacion_cantidadarriendo,
			  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento as detallecotizacion_precio,
			  recurso.recurso_nombre,
			  umedida.umedida_nombre,
			  detallecotizacion.detallecotizacion_cantidad,
			  (SELECT
			  COUNT(`".$prefijo."LOGOBR`.`arriendo`.arriendo_id)
			FROM
			  `".$prefijo."LOGOBR`.`arriendo`
			WHERE
			  `".$prefijo."LOGOBR`.`arriendo`.detalleordencompra_id = detalleordencompra.detalleordencompra_id AND
			  `".$prefijo."LOGOBR`.`arriendo`.ordencompra_id = detalleordencompra.ordencompra_id) cantidad,
			  `umedida`.umedida_corto, 
			   umedida.umedida_dias,
			   `cotizacion`.moneda_id
			FROM
			  detallecotizacion
			  INNER JOIN detalleordencompra ON (detallecotizacion.detallecotizacion_id = detalleordencompra.detallecotizacion_id)
			  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
			  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
			  INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (detallecotizacion.detallesolicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
  			  INNER JOIN `".$prefijo."LOGOBR`.`solicitudmaterial` ON (`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id = `".$prefijo."LOGOBR`.`solicitudmaterial`.solicitudmaterial_id)
              INNER JOIN `cotizacion` ON (detallecotizacion.cotizacion_id = `cotizacion`.cotizacion_id)
			  INNER JOIN `familia` ON (recurso.familia_id = `familia`.familia_id)
  			  INNER JOIN `clase` ON (`familia`.clase_id = `clase`.clase_id)
			WHERE
			  detalleordencompra.ordencompra_id = $ocompra AND
			  `".$prefijo."LOGOBR`.`solicitudmaterial`.obra_id = $idProyecto
			HAVING cantidad < detallecotizacion.detallecotizacion_cantidad";
     //print $sql;
	 $resultado= $base2->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base2->GetArray($sql);
    // print $sql;
?>
 

<table class="table table-bordered table-striped">
    <tr>
	  		<th width="10%" style="text-align: center">Codigo</th>
	  		<th width="30%" style="text-align: center">Material</th>
			<th width="10%" style="text-align: center">Valor</th>
			<th width="10%" style="text-align: center">U.M</th>
			<th width="10%" style="text-align: center">Dias</th>
			<th width="10%" style="text-align: center">Valor Dia</th>
			<th width="15%" style="text-align: center"></th>
	</tr>
<?     
$x=1;
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	 
	 			if($result['moneda_id'] == 3){ 
		 				$sql = "SELECT dolar_valor FROM dolar WHERE dolar_fecha = '$fechaActual'";
						$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($result['moneda_id'] == 2){ 
		 				$sql="SELECT ufvalor FROM uf WHERE uffecha = '$fechaActual'";
	    				$equivalencia=$base11->GetOne($sql);
		 		}
		 		if($result['moneda_id'] == 1){
		 			    $equivalencia=1;
		 		}	
				
	 $diasTot = $result['umedida_dias'] * $result['detallecotizacion_cantidadarriendo'];
	 
	 if($diasTot < 1){ $diasTot = 1; }
	 
     $valorDia = ($result['detallecotizacion_precio'] * $equivalencia) / $diasTot;
	 $precioCotizacion = $result['detallecotizacion_precio'] * $equivalencia;
	// if($result['umedida_id'] == 27){ $disabled='onKeyDown="return false"'; }
	// else{ $disabled=''; }
	 
	
?>
  <tr>
       <td style="text-align: center"><?=$result['detalleordencompra_id']; ?></td>
	   <td style="text-align: left"><?=$result['recurso_nombre']; ?> / <?=$result['umedida_nombre']; ?> </td>
	   <td style="text-align: right"><?=formatoNumero($precioCotizacion); ?><input type="hidden" size="4" id="precio<?=$x;?>" value="<?=$precioCotizacion; ?>" /></td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="factor<?=$x;?>" onkeydown="return false" onChange="cambiarValorDia(this.value,<?=$x;?>)" value="<?=formatoNumero($diasTot);?>" <?=$disabled?>/></td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="valordia<?=$x;?>" value="<?=$valorDia; ?>" onKeyDown="return false"/></td>
 	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="agregarArriendoFinal(<?=$idProyecto;?>,'<?=$nombreUsuario;?>',<?=$result['detalleordencompra_id'];?>,<?=$ocompra;?>,<?=$x;?>,<?=$opcion;?>)"><i class="icon-plus icon-white"></i></button></td>
  </tr> 
<?	
	$x++;
 
     }
	
?>
</table>	
<?
}
?>
