<?
include('lib/config.php');
//$base4->debug=true;

$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];

	 $hora=date('H:m:s');
     $fecha=date('d/m/Y');
	 
     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 
  	 $sql = "SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = '$idProyecto'";
	 $nombreProyecto = $base6->GetRow($sql);

	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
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


$pdf = new HTML2FPDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	
$pdf->SetTopMargin(20); 
$pdf->AddPage('P'); // Creamos una pagina

$pdf->SetFont("Arial","U",10);

//titulo
$pdf->Cell(190,6,"INFORME DEL PRESUPUESTO",0,0,'C',0);
$pdf->Ln();
//cuerpo

//INICIO CABECERA
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Proyecto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,strtoupper($nombreProyecto['proyecto_nombre']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Hora",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$hora,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Direccion",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,strtoupper($nombreProyecto['proyecto_direccionobra']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$fecha,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Cliente",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Moneda($)",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"1,00",0,0,'L',0);
$pdf->Ln();
	 
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"UF ".$press['presupuesto_fecha'],0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(35,6,formatoNumero2($press['presupuesto_uf'],2),0,0,'L',0);

$pdf->Cell(25,6,"",0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha Presupuesto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(175,6,$press['presupuesto_fecha'],0,0,'L',0);
$pdf->Ln();
//FIN CABECERA

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"CODIGO",1,0,'L',0);
$pdf->Cell(90,6,"RESUMEN",1,0,'C',0);
$pdf->Cell(30,6,"PESOS",1,0,'L',0);
$pdf->Cell(20,6,"UF",1,0,'L',0);
$pdf->Cell(18,6,"INCID.",1,0,'L',0);
$pdf->Ln();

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

$pdf->SetFont("Arial","",7);
$pdf->Cell(32,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell(90,6,$result['capitulo_nombre'],0,0,'L',0);
$pdf->Cell(30,6,formatoNumero($sumaFinal),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($presuUF,2),0,0,'R',0);
$pdf->Cell(18,6,formatoNumero2($incidencia,2),0,0,'R',0);
$pdf->Ln();

    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1; 
	$finales=$finales+$sumaFinal;
	$presuUFFinal=$presuUFFinal+$presuUF;
	$incidenciaFinal=$incidenciaFinal+$incidencia;
	$ivaPeso=($finales*6.65)/100;
	$ivaUf=($presuUFFinal*6.65)/100;
	$totalPeso=$finales+$ivaPeso;
	$totalUf=$presuUFFinal+$ivaUf;
   }

$pdf->SetFont("Arial","B",7);
$pdf->Cell(122,6,"TOTAL NETO",0,0,'L',0);
$pdf->Cell(30,6,formatoNumero($finales),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($presuUFFinal,2),0,0,'R',0);
$pdf->Cell(18,6,formatoNumero2($incidenciaFinal,2),0,0,'R',0);
$pdf->Ln(); 

$pdf->SetFont("Arial","B",7);
$pdf->Cell(122,6,"IVA(6,66%)",0,0,'L',0);
$pdf->Cell(30,6,formatoNumero($ivaPeso),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($ivaUf,2),0,0,'R',0);
$pdf->Ln(); 

$pdf->SetFont("Arial","B",7);
$pdf->Cell(122,6,"TOTAL",0,0,'L',0);
$pdf->Cell(30,6,formatoNumero($totalPeso),0,0,'R',0);
$pdf->Cell(20,6,formatoNumero2($totalUf,2),0,0,'R',0);
$pdf->Ln(); 
  

$pdf -> Output('reporteInformePresupuesto.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  

?>
