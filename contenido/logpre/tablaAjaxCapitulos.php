<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
     }

		//paginar
	 	$TAMANO_PAGINA = 100;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql = "SELECT p.*, u.umedida_corto FROM LOGPRE.partida AS p JOIN LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id  WHERE NOT EXISTS (SELECT pb.partida_codigo FROM LOGPRE.presupuestobasepartida AS pb WHERE p.partida_codigo = pb.partida_codigo AND pb.presupuestobase_id = '$idPresupuesto')" ;
	 $sql="SELECT * FROM capitulo JOIN presupuestocapitulo 
	 ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
	  WHERE capitulo.capitulo_activo = 'A' AND capitulo.capitulo_tipo = 'P' 
	  AND presupuestocapitulo.presupuesto_id = '".$idPresupuesto."' ORDER BY presupuestocapitulo_orden";
	 //print $sql;
	 $resultado= $base4->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 $results2= $base4->GetArray($sql);
//se empieza a armar la tabla:

?>
<p>Capitulos</p>
<table >
<tr>
	<td align="left"><button class="btn btn-primary" type="button" onclick="ventana(10,<?= $idPresupuesto; ?>)"><i class="icon-refresh icon-white"></i></button>
		             <button class="btn btn-primary" type="button" onclick="ventana(4,<?= $idPresupuesto; ?>)"><i class="icon-search icon-white"></i></button>
					 <button class="btn btn-primary" type="button" onclick="ventana(3,<?= $idPresupuesto; ?>)"><i class="icon-plus icon-white"></i></button>
					 	
	 </td>
</tr>
</table>
<table class="table table-bordered table-striped">
    <tr >
	  		<th style="text-align: center" width="10%">N</th>
	  		<th style="text-align: center" width="50%">Nombre</th>
			<th style="text-align: center" width="30%">$</th>
			<th style="text-align: center" width="10%"></th>
	</tr>
<?     



///////////////////////////////////////////SUMA FINAL////////////////////////////////////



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
				     					//print  '<br>'.$valorUnitario7;   	   			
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
			//print $sumaFinal;
			//print '<br>'.$sumaFinal;
		$finales2	= $finales2 + $sumaFinal;
			
    }


/////////////////////////////////////////////////////////////////////////////////////////
 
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
				     					//print  '<br>'.$valorUnitario7;   	   			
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
			//print $sumaFinal;
			//print '<br>'.$sumaFinal;
     	
     	
?>
	
  <tr height="20">
       <td align="center"><?=$result['capitulo_codigo']; ?></td>
	   <td align="left" onClick="refrescarTablaPartidasPresu(<?=$result['presupuestocapitulo_id']; ?>,'<?=$pag; ?>','<?=$opcion; ?>'); refrescarTablaRecursosPresu()"><?=$result['capitulo_nombre']; ?></td>
	   <td style="text-align: right"><?=formatoNumero($sumaFinal); ?></td>
 	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarCapituloPresupuesto(<?= $result['presupuestocapitulo_id']; ?>,<?= $idPresupuesto; ?>,<?= $pagina; ?>)"><i class="icon-minus icon-white"></i></button>
 	   </td>
 </tr>
<? 

	$finales=$finales+$sumaFinal;
   }
?>
  <tr height="20">
  	   <td style="text-align: center" colspan="2"></td>
	   <td style="text-align: right">$ <?= formatoNumero($finales2); ?></td>
	   <td ></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxCapitulos.php'); ?>

<?
}
?>
