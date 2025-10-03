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
	 
//se empieza a armar la tabla:
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";
?>
<br>
<p>Presupuesto Detallado</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="6"><a href="reportePresupustoDetalladoPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$vers?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" /></a></td>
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
    <tr>
	  		<th width="7%" style="text-align: center">ITEM</th>
	  		<th width="25%" style="text-align: center">DESCRIPCION</th>
			<th width="7%" style="text-align: center">UM</th>
			<th width="7%" style="text-align: center">CANTIDAD</th>
			<th width="12%" style="text-align: center">P. UNITARIO $</th>
			<th width="7%" style="text-align: center">HD</th>
			<th width="7%" style="text-align: center">M. OBRA</th>
			<th width="7%" style="text-align: center">MATER.</th>
			<th width="7%" style="text-align: center">EQUIPOS</th>
			<th width="7%" style="text-align: center">SUBC.</th>
			<th width="7%" style="text-align: center">TOTAL $</th>
	</tr>
<?     


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
 	 
     foreach($results AS $result)
     {	
     $sumasfinales=0;
	 $sumaTotalUnitarioManFin=0;
	 $sumaTotalUnitarioMatFin=0;
	 $sumaTotalUnitarioEquFin=0;
	 $sumaTotalUnitarioSubFin=0;
?>
	
  <tr>
       <th style="text-align: left"><?=$result['presupuestocapitulo_orden']; ?></th>
	   <th style="text-align: left"><b><?=$result['capitulo_nombre']; ?></b></th>
	   <th></th>
 	   <th></th>
 	   <th></th>
 	   <th></th> 
 	   <th></th> 
 	   <th></th> 
 	   <th></th> 
 	   <th></th> 
 	   <th></th> 
 </tr>
<? 

    
    
    ///////////////////////////////////PARTIDAS////////////////////////////////////////
     	
     	$sql="SELECT pr.*, p.partida_nombre, u.umedida_corto 
			 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
			 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
			 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
			 WHERE pr.presupuestocapitulo_id = '".$result['presupuestocapitulo_id']."' ORDER BY p.partida_nombre";
			 $resultsS= $base4->GetArray($sql);
			 //print $sql;
			 
			 $y=1;
		     foreach($resultsS AS $resultS)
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
			    $valorUnitario3_M_E=0;
			    $valorUnitario3_E_E=0;
			    $valorUnitario3_S_E=0;
			    $valorUnitario3_MO_E=0;
			    $valorUnitario1_M=0;
				$valorUnitario1_S=0;
				$valorUnitario1_E=0;
				$valorUnitario1_MO=0;
				$valorUnitario6_M_E=0;
			    $valorUnitario6_E_E=0;
			    $valorUnitario6_S_E=0;
			    $valorUnitario6_MO_E=0;
				$valorUnitario1_M_E=0;
			    $valorUnitario1_E_E=0;
			    $valorUnitario1_S_E=0;
				$valorUnitario1_MO_E=0;


		     	//$sql="SELECT * FROM presupuestorecursos WHERE partida_codigo = '".$resultS['presupuestopartida_id']."'";
		     	$sql="SELECT pr.*, f.clase_id
					  FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr 
					  LEFT JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
					  LEFT JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
					  WHERE pr.partida_codigo = '".$resultS['presupuestopartida_id']."'";
		     	
		     	$results_0= $base4->Execute($sql);
			 	$cuenta_registros0=$results_0->RecordCount();
				$results0= $base4->GetArray($sql);
				foreach($results0 AS $result0) 
				{

							if($cuenta_registros0 > 0){		 		
				     			//$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
							
				     			$sql="SELECT pr.*, f.clase_id
									  FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr 
									  LEFT JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
									  LEFT JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
									  WHERE pr.recurso_idpadre = '".$result0['presupuestorecursos_id']."'";
				     			$results_2= $base4->Execute($sql);
			 					$cuenta_registros2=$results_2->RecordCount();
								$results2= $base4->GetArray($sql);
								if($cuenta_registros2 > 0){
								$valorUnitario_6=0;
								$valorUnitario5=0;
								$valorUnitario2=0;
								$sumaManoObra2=0;
					 					foreach($results2 AS $result2) 
				     					{		
				     						$valorUnitario4_M=0;
						     				$valorUnitario4_S=0;
						     				$valorUnitario4_E=0;
						     				$valorUnitario4_MO=0;  
						     				$valorUnitario2_M=0;
									     	$valorUnitario2_S=0;
									     	$valorUnitario2_E=0;
									     	$valorUnitario2_MO=0;  
									     	$valorUnitario6_M=0;
									     	$valorUnitario6_S=0;
									     	$valorUnitario6_E=0;
									     	$valorUnitario6_MO=0;   			
				     						//$sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
					 						$sql="SELECT pr.*, f.clase_id
												  FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr 
												  LEFT JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
												  LEFT JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
												  WHERE pr.recurso_idpadre = '".$result2['presupuestorecursos_id2']."'";
				     						//print $sql;
				     						$results_3= $base4->Execute($sql);
			 								$cuenta_registros3=$results_3->RecordCount();
				     						$results3= $base4->GetArray($sql);
				     						if($cuenta_registros3 > 0){
				     						$valorUnitario3=0;
				     						$sumaManoObra3=0;
				     						$sumaManoObra5=0;
				     						
				     						
					 								foreach($results3 AS $result3) 
				     								{		     		
				     								$valorUnitario3_M=0;
						     						$valorUnitario3_S=0;
						     						$valorUnitario3_E=0;
						     						$valorUnitario3_MO=0;
						     						
				     										if($result3['clase_id'] == 1){
				     											$valorUnitario_3_M=($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     											$valorUnitario3_M=$valorUnitario3_M+$valorUnitario_3_M;
				     											$valorUnitario3_M_E=$valorUnitario3_M;
				     										}
				     										if($result3['clase_id'] == 2){
				     											$valorUnitario_3_E=($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     											$valorUnitario3_E=$valorUnitario3_E+$valorUnitario_3_E;
				     											$valorUnitario3_E_E=$valorUnitario3_E;
				     										}
				     										if($result3['clase_id'] == 3){
				     											$valorUnitario_3_S=($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     											$valorUnitario3_S=$valorUnitario3_S+$valorUnitario_3_S;
				     											$valorUnitario3_S_E=$valorUnitario3_S;
				     										}
				     										if($result3['clase_id'] == NULL){
				     											$valorUnitario_3_MO=($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     											$valorUnitario3_MO=$valorUnitario3_MO+$valorUnitario_3_MO;
				     											$valorUnitario3_MO_E=$valorUnitario3_MO;
				     										}

				     									$valorUnitario_3=$valorUnitario3_M+$valorUnitario3_E+$valorUnitario3_S+$valorUnitario3_MO;					     									
				     									//$valorUnitario_3= ($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']);
				     									
				     									$valorUnitario3=$valorUnitario3+$valorUnitario_3;
				     									
				     									if($result3['cargo_id']!=0){
			         											$sumaManoObra_3= (($result3['presupuestorecursos_recursocantidad'] * $result3['recurso_precio']) * 0.35);
			         			 								$sumaManoObra3=$sumaManoObra3+$sumaManoObra_3;
				     									}			     						     					
				     								}	
		 										    
				     								$valorUnitario3=$valorUnitario3+$sumaManoObra3;
				     								
				     								
				     								//$valorUnitario4=$result2['presupuestorecursos_recursocantidad']*$valorUnitario3;
				     								
				     										//////
				     								
				     										if($result2['clase_id'] == 1){
				     											$valorUnitario_4_M=($result2['presupuestorecursos_recursocantidad'] * $valorUnitario3);
				     											$valorUnitario4_M=$valorUnitario4_M+$valorUnitario_4_M;
				     											$valorUnitario4_M_E=$valorUnitario4_M;
				     										}
				     										if($result2['clase_id'] == 2){
				     											$valorUnitario_4_E=($result2['presupuestorecursos_recursocantidad'] * $valorUnitario3);
				     											$valorUnitario4_E=$valorUnitario4_E+$valorUnitario_4_E;
				     											$valorUnitario4_E_E=$valorUnitario4_E;
				     										}
				     										if($result2['clase_id'] == 3){
				     											$valorUnitario_4_S=($result2['presupuestorecursos_recursocantidad'] * $valorUnitario3);
				     											$valorUnitario4_S=$valorUnitario4_S+$valorUnitario_4_S;
				     											$valorUnitario4_S_E=$valorUnitario4_S;
				     										}
				     										if($result2['clase_id'] == NULL){
				     											$valorUnitario_4_MO=($result2['presupuestorecursos_recursocantidad'] * $valorUnitario3);
				     											$valorUnitario4_MO=$valorUnitario4_MO+$valorUnitario_4_MO;
				     											$valorUnitario4_MO_E=$valorUnitario4_MO;
				     										}
				     								
				     								/////////
				     								$valorUnitario4=$valorUnitario4_M+$valorUnitario4_E+$valorUnitario4_S+$valorUnitario4_MO;					     									
				     								
				     								$valorUnitario5=$valorUnitario5+$valorUnitario4;			 			
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra5= $valorUnitario4 * 0.35;
				     								}	
				     				
				     						}
				     						else{
																					
				     										if($result2['clase_id'] == 1){
				     											$valorUnitario_2_M=($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     											$valorUnitario2_M=$valorUnitario2_M+$valorUnitario_2_M;
				     											$valorUnitario2_M_E=$valorUnitario2_M;
				     										}
				     										if($result2['clase_id'] == 2){
				     											$valorUnitario_2_E=($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     											$valorUnitario2_E=$valorUnitario2_E+$valorUnitario_2_E;
				     											$valorUnitario2_E_E=$valorUnitario2_E;
				     										}
				     										if($result2['clase_id'] == 3){
				     											$valorUnitario_2_S=($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     											$valorUnitario2_S=$valorUnitario2_S+$valorUnitario_2_S;
				     											$valorUnitario2_S_E=$valorUnitario2_S;
				     										}
				     										if($result2['clase_id'] == NULL){
				     											$valorUnitario_2_MO=($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     											$valorUnitario2_MO=$valorUnitario2_MO+$valorUnitario_2_MO;
				     											$valorUnitario2_MO_E=$valorUnitario2_MO;
				     										}
													//$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     								$valorUnitario_2=$valorUnitario2_M+$valorUnitario2_E+$valorUnitario2_S+$valorUnitario2_MO;					     									
				     																					
													$valorUnitario2=$valorUnitario2+$valorUnitario_2;
				     								if($result2['cargo_id']!=0){
			         										$sumaManoObra2= $sumaManoObra2 + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
			         			 					}
				     						}	
				     						
				     						$valorUnitario_6=$valorUnitario5+$valorUnitario2+$sumaManoObra2;
				     						
				     						if($result0['clase_id'] == 1){
				     								$valorUnitario_6_M=($result0['presupuestorecursos_recursocantidad'] * $valorUnitario_6);
				     								$valorUnitario6_M=$valorUnitario6_M+$valorUnitario_6_M;
				     								$valorUnitario6_M_E=$valorUnitario6_M;
				     						}
				     						if($result0['clase_id'] == 2){
				     								$valorUnitario_6_E=($result0['presupuestorecursos_recursocantidad'] * $valorUnitario_6);
				     								$valorUnitario6_E=$valorUnitario6_E+$valorUnitario_6_E;
				     								$valorUnitario6_E_E=$valorUnitario6_E;
				     						}
				     						if($result0['clase_id'] == 3){
				     								$valorUnitario_6_S=($result0['presupuestorecursos_recursocantidad'] * $valorUnitario_6);
				     								$valorUnitario6_S=$valorUnitario6_S+$valorUnitario_6_S;
				     								$valorUnitario6_S_E=$valorUnitario6_S;
				     						}
				     						if($result0['clase_id'] == NULL){
				     								$valorUnitario_6_MO=($result0['presupuestorecursos_recursocantidad'] * $valorUnitario_6);
				     								$valorUnitario6_MO=$valorUnitario6_MO+$valorUnitario_6_MO;
				     								$valorUnitario6_MO_E=$valorUnitario6_MO;
				     						}
															     						
				     						
				     					}			
				     					//$valorUnitario_2= ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
				     						$valorUnitario7=$valorUnitario6_M+$valorUnitario6_E+$valorUnitario6_S+$valorUnitario6_MO;
				     						//$valorUnitario6= ($result0['presupuestorecursos_recursocantidad'] * $valorUnitario6);					     									
				     						//$valorUnitario6=$valorUnitario6*$result0['presupuestorecursos_recursocantidad'];
				     						$valorUnitario6 = $valorUnitario6 + $valorUnitario7;
				     					  // print '<br>'.$valorUnitario6;		
								 }
								 
							else{
								
											if($result0['clase_id'] == 1){
				     								$valorUnitario_1_M=($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1_M=$valorUnitario1_M+$valorUnitario_1_M;
				     								$valorUnitario1_M_E=$valorUnitario1_M;
				     						}
				     						if($result0['clase_id'] == 2){
				     								$valorUnitario_1_E=($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1_E=$valorUnitario1_E+$valorUnitario_1_E;
				     								$valorUnitario1_E_E=$valorUnitario1_E;
				     						}
				     						if($result0['clase_id'] == 3){
				     								$valorUnitario_1_S=($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1_S=$valorUnitario1_S+$valorUnitario_1_S;
				     								$valorUnitario1_S_E=$valorUnitario1_S;
				     						}
				     						if($result0['clase_id'] == NULL){
				     								$valorUnitario_1_MO=($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
				     								$valorUnitario1_MO=$valorUnitario1_MO+$valorUnitario_1_MO;
				     								$valorUnitario1_MO_E=$valorUnitario1_MO;
				     						}
								
								
											//$valorUnitario_1= ($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']);
											
				     						$valorUnitario1=$valorUnitario1_M+$valorUnitario1_E+$valorUnitario1_S+$valorUnitario1_MO;					     									
				     						//print '<br>'.$valorUnitario_1;
				     						//$valorUnitario1=$valorUnitario1+$valorUnitario_1;
				     								if($result0['cargo_id']!=0){
			         										$sumaManoObra1= $sumaManoObra1 + (($result0['presupuestorecursos_recursocantidad'] * $result0['recurso_precio']) * 0.35);
			         			 					}
					    		}		
				     	   }
				}	
						 $sumaValorUnitarioMat = $valorUnitario6_M_E + $valorUnitario1_M_E;
						 $sumaValorUnitarioEqu = $valorUnitario6_E_E + $valorUnitario1_E_E;
						 $sumaValorUnitarioSub = $valorUnitario6_S_E + $valorUnitario1_S_E;
						 $sumaValorUnitarioMan = $valorUnitario6_MO_E + $valorUnitario1_MO_E + $sumaManoObra1;
						 //print $valorUnitario1_MO_E;
		     			 $sumaManoObra=$sumaManoObra1;
						 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
						 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
			         	 $sumaFinal=$resultS['presupuestopartida_partidacantidad'] * $valorUnitario;
			         	 $cuenta_registros=$cuenta_registros2;         	 
			         	 //print $result['recurso_precio'];
			         	 //print $valorUnitario;
						 $sumaTotalUnitarioMat = $sumaValorUnitarioMat * $resultS['presupuestopartida_partidacantidad'];
						 $sumaTotalUnitarioEqu = $sumaValorUnitarioEqu * $resultS['presupuestopartida_partidacantidad'];
						 $sumaTotalUnitarioSub = $sumaValorUnitarioSub * $resultS['presupuestopartida_partidacantidad'];
						 $sumaTotalUnitarioMan = $sumaValorUnitarioMan * $resultS['presupuestopartida_partidacantidad'];
				
		?>
		  <tr>
		       <td style="text-align: left"><?=$X; ?>.<?=$y; ?></td>
			   <td style="text-align: left"><?=$resultS['partida_nombre']; ?></td>
			   <td style="text-align: left"><?=$resultS['umedida_corto']; ?></td>
			   <td style="text-align: right"><?=$resultS['presupuestopartida_partidacantidad']; ?></td>
			   <td style="text-align: right"><?=formatoNumero2($valorUnitario,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2(0,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaTotalUnitarioMan,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaTotalUnitarioMat,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaTotalUnitarioEqu,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaTotalUnitarioSub,0); ?></td>
			   <td style="text-align: right"><?= formatoNumero2($sumaFinal,0); ?></td>
		 </tr>
		<?
		    //cambio de colores de las filas
		
			$y++;
			$finales=$finales+$valorUnitario;
			$sumasfinales=$sumasfinales+$sumaFinal;
			$sumasfinales2=$sumasfinales2+$sumaFinal;
			
			$sumaTotalUnitarioManFin= $sumaTotalUnitarioManFin + $sumaTotalUnitarioMan;
			$sumaTotalUnitarioMatFin= $sumaTotalUnitarioMatFin + $sumaTotalUnitarioMat;
			$sumaTotalUnitarioEquFin= $sumaTotalUnitarioEquFin + $sumaTotalUnitarioEqu;
			$sumaTotalUnitarioSubFin= $sumaTotalUnitarioSubFin + $sumaTotalUnitarioSub;
					
		     }
     	
		
			
     	////////////////////////////////////////////////////////////////////////////////////
     	    
    $X++;
        //cambio de colores de las filas
        ?>
        <tr>
		  	   <td ></td>
		  	   <td  style="text-align: right"><b>TOTAL <?=$result['capitulo_nombre']; ?></b></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td style="text-align: right"><b><?= formatoNumero2($sumaTotalUnitarioManFin,0);?></b></td>
			   <td style="text-align: right"><b><?= formatoNumero2($sumaTotalUnitarioMatFin,0);?></b></td>
			   <td style="text-align: right"><b><?= formatoNumero2($sumaTotalUnitarioEquFin,0);?></b></td>
			   <td style="text-align: right"><b><?= formatoNumero2($sumaTotalUnitarioSubFin,0);?></b></td>
			   <td style="text-align: right"><b><?= formatoNumero2($sumasfinales,0);?></b></td>
  		</tr>
        <?php 
    
   }
?>		
		<tr>
		  	   <td ></td>
		  	   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
			   <td ></td>
  		</tr>
  		<tr>		  	   
  			   <th ></th>
		  	   <th style="text-align: right"><b>TOTAL PRESUPUESTO</b></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th ></th>
			   <th style="text-align: right"><b><?= formatoNumero2($sumasfinales2,0);?></b></th>
  		</tr>
</table>	
</fieldset>
<?
}
?>
