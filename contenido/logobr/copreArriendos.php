<?php 
//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$idPartida=$_GET['idPartida'];
	//print $idPartida;
	$fechaActual=$_GET['fecha'];
	
	$sql="SELECT copreqperiodo.copreqperiodo_fecha
		  FROM copreqperiodo
		  WHERE copreqperiodo.copreqperiodo_id = ".$fechaActual; 
	$fechaActual= $base8->GetOne($sql);
	
	
	$sql = "SELECT 
			  cajachica.cajachica_id,
			  cajachica.cajachica_foliodocto,
			  SUM(cajachica.cajachica_monto * `cajachica`.`cajachica_cantidad`) AS monto,
			  cajachica.recurso_id,
			  ".$prefijo."LOGABA.recurso.recurso_nombre
			FROM
			  cajachica
			  INNER JOIN ".$prefijo."LOGABA.recurso ON (cajachica.recurso_id = ".$prefijo."LOGABA.recurso.recurso_id)
			WHERE
			  cajachica.proyecto_id = $idProyecto AND 
			  cajachica.cajachica_fecha <= '$fechaActual' AND 
			  cajachica.presupuestopartida_id = $idPartida
			GROUP BY
			  cajachica.recurso_id";
	$resultados= $base8->Execute($sql);
	$cuenta_registros=$resultados->RecordCount();
	$results= $base8->GetArray($sql);
	//print $sql;
	
	$wdia=substr($fechaActual,8,2);
	$wmes=substr($fechaActual,5,2);
	$wano=substr($fechaActual,0,4);
						 
	$sql="SELECT arriendo.arriendo_valordia AS VALORDIA,
		      DATEDIFF(IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
		      '%Y-%m-%d') > date_format(arriendocontrol.arriendocontrol_fhasta,
		      '%Y-%m-%d'), date_format(arriendocontrol.arriendocontrol_fhasta,
		      '%Y-%m-%d'), date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'),
		      '%Y-%m-%d')), date_format(arriendocontrol.arriendocontrol_fdesde,
		      '%Y-%m-%d')) + 1 AS DIAS,
		      arriendoperiodo.arriendoperiodo_control1 AS CONSIDERA,
		      date_format(arriendocontrol.arriendocontrol_fdesde, '%d-%m-%Y') AS DESDE
		      ,
		      IF (date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%Y-%m-%d') >
		      date_format(arriendocontrol.arriendocontrol_fhasta, '%Y-%m-%d'),
		      date_format(arriendocontrol.arriendocontrol_fhasta, '%d-%m-%Y'),
		      date_format(STR_TO_DATE('$wdia,$wmes,$wano', '%d,%m,%Y'), '%d-%m-%Y')) AS HASTA
		      ,
		      arriendo.arriendo_id,
		      arriendo.arriendo_nombre
		 FROM arriendo
			  INNER JOIN arriendocontrol ON (arriendo.arriendo_id = arriendocontrol.arriendo_id)
			  INNER JOIN arriendoperiodo ON (arriendo.arriendoperiodo_id = arriendoperiodo.arriendoperiodo_id)
		 WHERE arriendo.proyecto_id = $idProyecto AND
			   arriendocontrol.presupuestopartida_id = $idPartida AND
			   arriendocontrol.arriendocontrol_fdesde < '$fechaActual'";
	$resultados2= $base8->Execute($sql);
	$cuenta_registros2=$resultados2->RecordCount();
	$results2= $base8->GetArray($sql);
	//print $sql;
$contenido.='<fieldset> 
			<legend>Detalle</legend>';
if($cuenta_registros>0){
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			    <tr>
			    	<td width="35%" align="left" valign="top">
						<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
							  		<th width="20%" align="center">Codigo</th>
							  		<th width="55%" align="center">Material</th>							  		
									<th width="25%" align="center">Monto</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results AS $result) 
						     {	
			if($result['monto'] > 0){			     
			$contenido.=' <tr height="25">
						       <td class="total" align="center" OnClick="refrescarTablaDetalleArriendo('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['cajachica_id'].'</td>
							   <td class="total" align="left" OnClick="refrescarTablaDetalleArriendo('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.$result['recurso_nombre'].'</td>
							   <td class="total" align="right" OnClick="refrescarTablaDetalleArriendo('.$result['recurso_id'].','.$idPartida.',\''.$fechaActual.'\')">'.formatoNumero2($result['monto'],0).'</td>
						  </tr>';
			}
							 $suma = $suma + $result['monto'];
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="3">'.formatoNumero2($suma,0).'</th>
						  </tr>';			     
						     
			$contenido.='</table>
					</td>
					<td width="65%" align="left" valign="top" rowspan="2"><div id="detalle"></div></td>
				</tr>
				</table>';
}				
if($cuenta_registros2>0){				
$contenido.='		<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
						    <tr height="25">
						    		<th width="30%" align="center">Arriendo</th>
							  		<th width="13%" align="center">Desde</th>
							  		<th width="13%" align="center">Hasta</th>							  		
									<th width="13%" align="center">Dias</th>
									<th width="13%" align="center">Valor Dia</th>
									<th width="13%" align="center">Total</th>
							</tr>';
						 
						 	 ////////////////////////////////////LISTADO COMPLETO		 
						     foreach($results2 AS $result2) 
						     {	
						     	
						 $considera=$result2['CONSIDERA'];
						 $periodo_desde=$result2['DESDE'];
						 $periodo_hasta=$result2['HASTA'];
						 $dias=$result2['DIAS'];
						/*
						 $cuentafueras=0;
						 $periodo_desde_ano=substr($periodo_desde,6,4);
						 $periodo_desde_mes=substr($periodo_desde,3,2);
						 $periodo_desde_dia=substr($periodo_desde,0,2);
						 $periodo_hasta_ano=substr($periodo_hasta,6,4);
						 $periodo_hasta_mes=substr($periodo_hasta,3,2);
						 $periodo_hasta_dia=substr($periodo_hasta,0,2);
						 //print $periodo_desde_mes;
						 for ($i = 0; $i <= $dias; $i++) 
						 {
						  $dia=date('Y-m-d',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  $marca='';
						 // print '<br>d'.$dia;
						  //FERIADO
						  //$link = conecta(3);
						  $sql="SELECT feriado_fecha FROM feriados WHERE feriado_fecha = '".$dia."'";
						  $fer_x = $base3->Execute($sql);
						  $fer_c = $fer_x->RecordCount();
						  if($fer_c>0)
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));  
							$marca='F';
						  }	  
						  else
						  {
							$tipo_dia=date('w',mktime(0,0,0,$periodo_desde_mes,$periodo_desde_dia+$i,$periodo_desde_ano));
						  }
						  if($tipo_dia==1){$xdia='L';}
						  if($tipo_dia==2){$xdia='M';}
						  if($tipo_dia==3){$xdia='X';}
						  if($tipo_dia==4){$xdia='J';}  
						  if($tipo_dia==5){$xdia='V';}
						  if($tipo_dia==6){$xdia='S';}  
						  if($tipo_dia==0){$xdia='D';}
						
						  if($tipo_dia==6 or $tipo_dia==0)
						  {
							   if(  !eregi($xdia,$considera)  ){$resta='S';$cuentafueras++; }else{$resta='N';}
						  }
						
						  if($marca=='F' and (  eregi($xdia,$considera)))
						  {
							   if(  eregi($xdia,$considera)  ){$resta='S';$cuentafueras++;}else{$resta='N';}  
						  }
						 }
						 $dias=$result2['DIAS']-$cuentafueras;
						 $vOT2 = ($result2['DIAS']-$cuentafueras)*$result2['VALORDIA'];
						 //----
						 print $vOT2m['DIAS'] .'-'.$cuentafueras.'-'.$vOT2m['VALORDIA'];		     	
						     	
						     	*/
								
			$vOT2 = $result2['DIAS'] * $result2['VALORDIA'];	
		     
			$contenido.=' <tr height="25">
						       <td class="total" align="left">'.$result2['arriendo_nombre'].'</td>
						       <td class="total" align="center">'.$result2['DESDE'].'</td>
							   <td class="total" align="center">'.$result2['HASTA'].'</td>
							   <td class="total" align="right">'.$result2['DIAS'].'</td>
							   <td class="total" align="right">'.formatoNumero2($result2['VALORDIA'],0).'</td>
							   <td class="total" align="right">'.formatoNumero2($vOT2,0).'</td>
						  </tr>';

							 $suma2 = $suma2 + $vOT2;
						     }
			$contenido.=' <tr height="25">
						       <th align="right" colspan="6">'.formatoNumero2($suma2,0).'</th>
						  </tr>';			     
						     
			$contenido.='</table>';
}			

			$sumaFinal = $suma2 + $suma;
			
$contenido.='<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
				   <tr height="25">
						<td class="total" width="100%" align="right">'.formatoNumero2($sumaFinal,0).'</td>
				   </tr>
			 </table>';		
$contenido.='</fieldset>';	
	
	
	
?>