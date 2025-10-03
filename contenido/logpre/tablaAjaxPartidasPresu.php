<?
include ("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
     if (isset($_REQUEST['idCapitulo']))
     {
          $idCapitulo = $_REQUEST['idCapitulo'];
		  //print $idCapitulo;
     }
	 if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
	 }
	 if (isset($_REQUEST['opcion']))
     {
          $opcion = $_REQUEST['opcion'];
		  if($opcion == "eliminar"){ $bloquear='onkeydown="return false"'; }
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

	 $sql="SELECT pr.*, p.partida_nombre, u.umedida_corto 
	 FROM ".$prefijo."LOGPRE.presupuestopartida AS pr 
	 JOIN ".$prefijo."LOGPRE.partida AS p ON pr.partida_id = p.partida_codigo 
	 JOIN ".$prefijo."LOGABA.umedida AS u ON p.umedida_codigo = u.umedida_id
	 WHERE pr.presupuestocapitulo_id = '$idCapitulo' ORDER BY p.partida_nombre";
	 //print $sql;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 $results2= $base4->GetArray($sql);

//se empieza a armar la tabla:

?>
<p>Partidas</p>
<table >
<tr><td align="right"><button class="btn btn-primary" type="button" onclick="ventana(9,<?= $idPresupuesto; ?>,<?= $idCapitulo; ?>)"><i class="icon-search icon-white"></i></button>
					  <button class="btn btn-primary" type="button" onclick="ventana(5,<?= $idPresupuesto; ?>,<?= $idCapitulo; ?>)"><i class="icon-plus icon-white"></i></button>
</td></tr></table>
<table class="table table-bordered table-striped">
    <tr>
	  		<th width="10%" style="text-align: center">N</th>
	  		<th width="30%" style="text-align: center">Nombre</th>
			<th width="5%"  style="text-align: center">UM</th>
			<th width="10%" style="text-align: center">Cantidad</th>
			<th width="5%"  style="text-align: center"></th>
			<th width="35%" style="text-align: center">$ Unit.</th>
			<th width="5%"  style="text-align: center"></th>
	</tr>
<?   
////////////////////////////////////////////////SUMAS///////////////////////////////////////////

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
				// print $sumaManoObra1;
     			 $sumaManoObra=$sumaManoObra1;
				 //$valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
				 $valorUnitario=$valorUnitario1+$valorUnitario6+$sumaManoObra;
	         	 $sumaFinal2=$result['presupuestopartida_partidacantidad'] * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;         	 
	         	 //print $result['recurso_precio'];
	         	 //print $valorUnitario;
		
    //cambio de colores de las filas

	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
	$x=$x+1;
	$finales2=$finales2+$valorUnitario;
	$sumasfinales2=$sumasfinales2+$sumaFinal2;
     }

/////////////////////////////////////////////////////////////////////////////////////////////////

	 $x=1; 
     foreach($results AS $result)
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
	         	 //print $valorUnitario;
		
?>
  <tr>
       <td style="text-align: center"><?=$result['presupuestopartida_id']; ?></td>
	   <td style="text-align: left" onClick="refrescarTablaRecursosPresu(<?=$result['presupuestopartida_id']; ?>,'<?=$opcion; ?>')"><?=$result['partida_nombre']; ?></td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="cantidadPartida<?=$x;?>" value="<?=$result['presupuestopartida_partidacantidad']; ?>"/></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="guardarPresupuestoRecurso(<?=$result['presupuestopartida_id']; ?>,<?=$idCapitulo; ?>,'<?=$opcion; ?>',<?=$x;?>,<?=$pagina;?>)"><i class="icon-refresh icon-white"></i></button>
	   </td>
	   <td style="text-align: right" title="Precio Total $ <?= formatoNumero(redondearNumero($sumaFinal)); ?>"><?=formatoNumero($sumaFinal); ?></td>
	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarPartidaPresu(<?=$result['presupuestopartida_id']; ?>,<?=$idPresupuesto; ?>,<?=$pagina; ?>)"><i class="icon-minus icon-white"></i></button>
	   </td>
   </tr>
<?

	$x=$x+1;
	$finales=$finales+$sumaFinal;
	$sumasfinales=$sumasfinales+$sumaFinal;
     }
?>
   <tr height="20">
  	   <td style="text-align: center" colspan="5" ></td>
	   <td style="text-align: right" title="Precio Total $ <?= formatoNumero(redondearNumero($sumasfinales)); ?>">$ <?= formatoNumero($finales); ?></td>
       <td></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxPartidasPresu.php'); ?>
<?
}
?>
