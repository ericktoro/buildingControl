<?
include ("lib/config.php");
//$base4->debug=true;
$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];
     
     $hora=date('H:m:s');
     $fecha=date('d/m/Y');

     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 $sql="SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 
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
	 
//se empieza a armar la tabla:
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 
$pdf = new HTML2FPDF();// Creamos una instancia de la clase HTML2FPDF	
$pdf->AddPage('L'); // Creamos una pagina
$pdf->SetMargins(15, 15, 15, 15);
$pdf->SetFont("Arial","U",10);

//titulo
$pdf->Cell(277,6,"PRESUPUESTO DETALLADO",0,0,'C',0);
$pdf->Ln();

//cuerpo

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Proyecto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(175,6,strtoupper($nombrePresupuesto['proyecto_nombre']),0,0,'L',0);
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
$pdf->Cell(175,6,strtoupper($nombrePresupuesto['proyecto_direccionobra']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$fecha,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(175,6,"",0,0,'L',0);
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

$pdf->Cell(140,6,"",0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fecha Presupuesto",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(175,6,$press['presupuesto_fecha'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"",0,0,'L',0);
$pdf->Cell(3,6,"",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->Ln();


///////////////////////////////////////

$pdf->SetFont("Arial","B",7);
$pdf->Cell(10,6,"ITEM",1,0,'C',0);
$pdf->Cell(80,6,"DESCRIPCION",1,0,'C',0);
$pdf->Cell(15,6,"UM",1,0,'C',0);
$pdf->Cell(20,6,"CANTIDAD",1,0,'C',0);
$pdf->Cell(20,6,"P. UNITARIO $",1,0,'C',0);
$pdf->Cell(20,6,"HD",1,0,'C',0);
$pdf->Cell(20,6,"M. OBRA",1,0,'C',0);
$pdf->Cell(20,6,"MATER.",1,0,'C',0);
$pdf->Cell(20,6,"EQUIPOS",1,0,'C',0);
$pdf->Cell(20,6,"SUBC.",1,0,'C',0);
$pdf->Cell(20,6,"TOTAL $",1,0,'C',0);
$pdf->Ln();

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
	 
$pdf->SetFont("Arial","B",7);
$pdf->Cell(10,6,$result['presupuestocapitulo_orden'],0,0,'L',0);
$pdf->Cell(80,6,$result['capitulo_nombre'],0,0,'L',0);
$pdf->Cell(15,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Cell(20,6,"",0,0,'C',0);
$pdf->Ln();
    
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

				
		
		
		$pdf->SetFont("Arial","",6);
		$pdf->Cell(10,6,$X.".".$y,0,0,'L',0);
		$pdf->Cell(80,6,$resultS['partida_nombre'],0,0,'L',0);
		$pdf->Cell(15,6,$resultS['umedida_corto'],0,0,'C',0);
		$pdf->Cell(20,6,$resultS['presupuestopartida_partidacantidad'],0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($valorUnitario,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2(0,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioMan,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioMat,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioEqu,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioSub,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaFinal,0),0,0,'R',0);
		$pdf->Ln();
		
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
        	
		$pdf->SetFont("Arial","B",7);
		$pdf->Cell(10,6,"",0,0,'L',0);
		$pdf->Cell(80,6,"TOTAL ".$result['capitulo_nombre'],0,0,'R',0);
		$pdf->Cell(15,6,"",0,0,'C',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioManFin,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioMatFin,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioEquFin,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumaTotalUnitarioSubFin,0),0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumasfinales,0),0,0,'R',0);
		$pdf->Ln();
    
   }
   
   		$pdf->SetFont("Arial","B",7);
		$pdf->Cell(10,6,"",0,0,'L',0);
		$pdf->Cell(80,6,"TOTAL PRESUPUESTO",0,0,'R',0);
		$pdf->Cell(15,6,"",0,0,'C',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,"",0,0,'R',0);
		$pdf->Cell(20,6,formatoNumero2($sumasfinales2,0),0,0,'R',0);
		$pdf->Ln(50);
		
		
	//	$sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 //   $idPresupuesto= $base4->GetOne($sql);
		
		$sql=" SELECT 
				  presupuestovisacion.usuario_codigo,
				  presupuesto.presupuestoestado_id
				FROM
				  presupuesto
				  INNER JOIN presupuestovisacion ON (presupuesto.presupuesto_id = presupuestovisacion.presupuesto_id)
				WHERE
				  presupuestovisacion.presupuesto_id = $idPresupuesto";
  	    $idEstado= $base4->GetRow($sql);
		
		
		
		//$pdf->Image(IMAGENES_DIR."linea_bodeguero.jpg",130,250,40);
		$pdf->Cell(30,6,"_____________________",0,0,'R',0);
	    if($idEstado == 2){
	    $pdf->Image(IMAGENES_DIR.'firmas/'.$idEstado['usuario_codigo'].'.jpg',130,225,40);
	    }

	 
	    $pdf->Cell(60,6,"_____________________",0,0,'R',0);
	    if($idEstado == 3){
	    $pdf->Image(IMAGENES_DIR.'firmas/'.$idEstado['usuario_codigo'].'.jpg',40,225,40);
	    }

	    
	    $pdf->Cell(60,6,"_____________________",0,0,'R',0);
	    if($idEstado == 5){
	    $pdf->Image(IMAGENES_DIR.'firmas/'.$idEstado['usuario_codigo'].'.jpg',40,225,40);
	    }

	    
	    $pdf->Cell(60,6,"_____________________",0,0,'R',0);
	    if($idEstado == 7){
	    $pdf->Image(IMAGENES_DIR.'firmas/'.$idEstado['usuario_codigo'].'.jpg',40,225,40);
	    }

		
		$pdf->Cell(60,6,"_____________________",0,0,'R',0);
	    if($idEstado == 9){
	    $pdf->Image(IMAGENES_DIR.'firmas/'.$idEstado['usuario_codigo'].'.jpg',40,225,40);
	    }



$pdf -> Output('reporteInformePresupuestoDetallado.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
