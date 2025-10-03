<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
     }
	 if (isset($_REQUEST['vers']))
     {
          $vers = $_REQUEST['vers'];
     }

     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);

	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM ".$prefijo."LOGPRE.partida AS p JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM ".$prefijo."LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);
	 $results2= $base4->GetArray($sql);
//se empieza a armar la tabla:
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d-%m-%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";
?>
<br>
<p>Informe del Presupuesto</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
	  		<td width="25%" align="left">UF <?= $press['presupuesto_fecha'];?></td>
	  		<td width="70%" align="left"><?= formatoNumero2($press['presupuesto_uf'],2);?></td>
			<td width="5%" align="right" colspan="3"><a href="reporteInformePresupustoPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$vers?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" /></a></td>

	</tr>
</table>
<table class="table table-bordered table-striped">
    <tr >
	  		<th width="10%" style="text-align: center">CODIGO</th>
	  		<th width="40%" style="text-align: center">RESUMEN</th>
			<th width="20%" style="text-align: center">PESOS</th>
			<th width="15%" style="text-align: center">UF</th>
			<th width="15%" style="text-align: center">INCID.</th>
	</tr>
<?     


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////

foreach($results2 AS $result)
     {	
			$valorUnitario9=0;
	     	$sql="SELECT * FROM presupuestopartida WHERE presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."'";
	     	$results_01= $base4->Execute($sql);
		 	$cuenta_registros01=$results_01->RecordCount();
			$results01= $base4->GetArray($sql);
			foreach($results01 AS $result01) 
			{
     		    $valorUnitario=0;
			    $sumaManoObra=0;
			    $sumaManoObra1=0;
			    $sumaManoObra2=0;
			    $sumaManoObra3=0;
			    $sumaManoObra4=0;
			    $sumaManoObra5=0;
			    $valorUnitario1=0;
			    $valorUnitario2=0;
			    $valorUnitario3=0;
			    $valorUnitario4=0;
			    $valorUnitario5=0;
			    $valorUnitario6=0;	
			    $valorUnitario7=0;
				
				$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$result01['presupuestopartida_id']."'";
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{
							if($cuenta_registros0 > 0){			 		
				     			$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				 				$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
									$valorUnitario7=0;
									$valorUnitario2=0;
									$valorUnitario5=0;
									$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		     			
				     						$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
					 								foreach($results3 AS $result3) 
				     								{		     				
				     									$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 				
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
													$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     					}		
				     					$valorUnitario7=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     					$valorUnitario7=$valorUnitario7*$result0['presupuestorecursos_recursocantidad'];
				     					$valorUnitario6=$valorUnitario6+$valorUnitario7;
				     					//print '<br>'.$valorUnitario6; 	     			
								 }
							else{
													$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				 
     	
				 }	
				 // print $valorUnitario1;
     			 $sumaManoObra=$sumaManoObra1;
				 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
				 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
	         	 //print '<br>'.$result01['presupuestopartida_partidacantidad'];
				 $valorUnitario7=$result01['presupuestopartida_partidacantidad'] * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;         	 
	         	 //print '<br>'.$valorUnitario7;
	         	 $valorUnitario9=$valorUnitario9+$valorUnitario7;
				 
			}
			$sumaFinal=$valorUnitario9;
			$finalesS=$finalesS+$sumaFinal;	
     }			
	
////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////
 
     foreach($results AS $result)
     {	
			$valorUnitario9=0;
	     	$sql="SELECT * FROM presupuestopartida WHERE presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."'";
	     	$results_01= $base4->Execute($sql);
		 	$cuenta_registros01=$results_01->RecordCount();
			$results01= $base4->GetArray($sql);
			foreach($results01 AS $result01) 
			{
     		    $valorUnitario=0;
			    $sumaManoObra=0;
			    $sumaManoObra1=0;
			    $sumaManoObra2=0;
			    $sumaManoObra3=0;
			    $sumaManoObra4=0;
			    $sumaManoObra5=0;
			    $valorUnitario1=0;
			    $valorUnitario2=0;
			    $valorUnitario3=0;
			    $valorUnitario4=0;
			    $valorUnitario5=0;
			    $valorUnitario6=0;	
			    $valorUnitario7=0;
				
				$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$result01['presupuestopartida_id']."'";
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{
							if($cuenta_registros0 > 0){			 		
				     			$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				 				$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
									$valorUnitario7=0;
									$valorUnitario2=0;
									$valorUnitario5=0;
									$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		     			
				     						$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
					 								foreach($results3 AS $result3) 
				     								{		     				
				     									$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 				
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
													$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     						
				     					}		
				     					$valorUnitario7=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     					$valorUnitario7=$valorUnitario7*$result0['presupuestorecursos_recursocantidad'];
				     					$valorUnitario6=$valorUnitario6+$valorUnitario7;
				     					//print '<br>'.$valorUnitario6; 	     			
								 }
							else{
													$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				 
     	
				 }	
				 // print $valorUnitario1;
     			 $sumaManoObra=$sumaManoObra1;
				 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
				 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
	         	 //print '<br>'.$result01['presupuestopartida_partidacantidad'];
				 $valorUnitario7=$result01['presupuestopartida_partidacantidad'] * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;         	 
	         	 //print '<br>'.$valorUnitario7;
	         	 $valorUnitario9=$valorUnitario9+$valorUnitario7;
				 
			}
			$sumaFinal=$valorUnitario9;
			//print $valorUnitario9;
			$presuUF=$sumaFinal/$press['presupuesto_uf'];
     	    $incidencia=($sumaFinal*100)/$finalesS;
     	
?>
	
  <tr>
       <td style="text-align: center"><?=$result['presupuestocapitulo_orden']; ?></td>
	   <td style="text-align: left"><?=$result['capitulo_nombre']; ?></td>
	   <td style="text-align: right">$ <?=formatoNumero($sumaFinal); ?></td>
 	   <td style="text-align: right"><?=formatoNumero2($presuUF,2); ?></td>
 	   <td style="text-align: right"><?=formatoNumero2($incidencia,2);?> %</td>
 </tr>
<? 

	$finales=$finales+$sumaFinal;
	$presuUFFinal=$presuUFFinal+$presuUF;
	$incidenciaFinal=$incidenciaFinal+$incidencia;
	$ivaPeso=($finales*6.65)/100;
	$ivaUf=($presuUFFinal*6.65)/100;
	$totalPeso=$finales+$ivaPeso;
	$totalUf=$presuUFFinal+$ivaUf;
   }
?>
  <tr height="25">
  	   <td style="text-align: left" colspan="2"><b>TOTAL NETO</b></td>
	   <td style="text-align: right"><b>$ <?= formatoNumero($finales); ?></b></td>
	   <td style="text-align: right"><b><?= formatoNumero2($presuUFFinal,2);?></b></td>
	   <td style="text-align: right"><b><?= formatoNumero2($incidenciaFinal,2);?> %</b></td>
  </tr>
  <tr height="25">
  	   <td style="text-align: left" colspan="2"><b>IVA(6,66%)</b></td>
	   <td style="text-align: right"><b>$ <?= formatoNumero($ivaPeso); ?></b></td>
	   <td style="text-align: right"><b><?= formatoNumero2($ivaUf,2);?></b></td>
	   <td style="text-align: right"></td>
  </tr>
  <tr height="25">
  	   <th style="text-align: left" colspan="2"><b>TOTAL</b></th>
	   <th style="text-align: right"><b>$ <?= formatoNumero($totalPeso); ?></b></th>
	   <th style="text-align: right"><b><?= formatoNumero2($totalUf,2);?></b></th>
	   <th align="left"></th>
  </tr>
</table>	

<?
}
?>
