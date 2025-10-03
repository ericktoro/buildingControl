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
     
     $hora=date('H:m:s');
     $fecha=date('d/m/Y');

     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 $sql="SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 
  	 $sql="SELECT pr.*, p.partida_nombre, u.umedida_corto 
		   FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
		   JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
		   JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
		   WHERE pr.presupuesto_id = '".$idPresupuesto."'";
  	 
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base4->GetArray($sql);
	 $results2= $base4->GetArray($sql);
	 
//se empieza a armar la tabla:
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";
?>
<br>
<p>Incidencia de Partidas</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="6"><a href="reportePresupustoIncidenciaPartidaPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$vers?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" /></a></td>
	</tr>
	<tr height="25">
	  		<td width="10%" align="left"><b>Proyecto</b></td>
	  		<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left"><?= strtoupper($nombrePresupuesto['proyecto_nombre']);?></td>
			<td width="10%" align="left"><b>Hora</b></td>
			<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left"><?= $hora;?></td>
	</tr>
	<tr height="25">
	  		<td width="10%" align="left"><b>Direccion</b></td>
	  		<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left"><?= strtoupper($nombrePresupuesto['proyecto_direccionobra']);?></td>
			<td width="10%" align="left"><b>Fecha</b></td>
			<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left"><?= $fecha;?></td>
	</tr>
	<tr height="25">
	  		<td width="10%" align="left"><b>Cliente</b></td>
	  		<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="right"></td>
			<td width="10%" align="left"><b>Moneda($)</b></td>
			<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left">1,00</td>
	</tr>
	<tr height="25">
	  		<td width="10%" align="left"><b>Fecha Presupuesto</b></td>
	  		<td width="2%" align="center"><b>:</b></td>
			<td width="38%" align="left"><?= $press['presupuesto_fecha']; ?></td>
			<td width="10%" align="left"></td>
			<td width="2%" align="center"></td>
			<td width="38%" align="right"></td>
	</tr>
</table><br>
<table class="table table-bordered table-striped">	
    <tr >
	  		<th width="10%" style="text-align: center">ITEM</th>
	  		<th width="30%" style="text-align: center">DESCRIPCION</th>
			<th width="5%" style="text-align: center">UM</th>
			<th width="10%" style="text-align: center">CANTIDAD</th>
			<th width="15%" style="text-align: center">P. UNITARIO $</th>
			<th width="15%" style="text-align: center">TOTAL $</th>
			<th width="5%" style="text-align: center">%</th>
			<th width="15%" style="text-align: center">% ACUM.</th>
	</tr>
<?     


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
 	 $n=0;
 	  $totales=array();
 	  foreach($results2 AS $result)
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
		     	$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$result['presupuestopartida_id']."'";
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
						// print $sumaManoObra1;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinalTemp=$result['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;         	 
			         	 //print $result['recurso_precio'];
			         	 //print $valorUnitario;
			         	 $sumaFinalTempF=$sumaFinalTempF+$sumaFinalTemp;
			         	 //array_push($totales, $sumaFinalTemp);
			         	 //rsort($totales); 
			         	 $totales[$n] = array( 'total'=> $sumaFinalTemp,
			         	 					   'presupuestopartida_id'=> $result['presupuestopartida_id'],
               							   	   'partida_nombre'=> $result['partida_nombre'],
               							   	   'umedida_corto'=> $result['umedida_corto'],
               							   	   'presupuestopartida_partidacantidad'=> $result['presupuestopartida_partidacantidad'],
			         	 					   'punitario'=> $valorUnitario			         	 					   
            						   	);
         $n++;   						   	
            						   	
  	 }		         	 

 	 rsort($totales); 
 	 //print_r($totales);
     foreach($totales AS $result)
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
		     	$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$result['presupuestopartida_id']."'";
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
						// print $sumaManoObra1;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinal=$result['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;      
			         	 
			         	 //print $result['recurso_precio'];
			         	 //print $monto;
			         	 $incidencia=($sumaFinal*100)/$sumaFinalTempF;
						 if($X==1){ $incidenciaFin=$incidencia; }
  	    				 if($X>1){ $incidenciaFin=$incidenciaFin+$incidencia; }
		?>
		 <tr>
		       <td style="text-align: left"><?=$result['presupuestopartida_id']; ?></td>
			   <td style="text-align: left"><?=$result['partida_nombre']; ?></td>
			   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
			   <td style="text-align: right"><?=$result['presupuestopartida_partidacantidad']; ?></td>
			   <td style="text-align: right"><?=formatoNumero2($valorUnitario,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaFinal,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($incidencia,2); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($incidenciaFin,2); ?></td>
		 </tr>
		<?
			$finales=$finales+$valorUnitario;
			$sumasfinales=$sumasfinales+$sumaFinal;
			$sumasfinales2=$sumasfinales2+$sumaFinal;	
			
			$X++;
		     }

        ?>
        <tr>
		  	   <th ></th>
		  	   <th style="text-align: right"><b>TOTAL</b></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th style="text-align: right"><b><?= formatoNumero2($sumasfinales,0);?></b></th>
			   <th style="text-align: right"><b><?= formatoNumero2($incidenciaFin,2);?></b></th>
			   <th ></th>
  		</tr>
</table>	
<?
}
?>
