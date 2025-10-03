<?
include("../../lib/config.php");
//$base4->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
 
     if (isset($_REQUEST['idPartida']))
     {
          $idPartida = $_REQUEST['idPartida'];
     }
	 if (isset($_REQUEST['valor']))
     {
          $valor = $_REQUEST['valor'];
     }
	 if (isset($_REQUEST['idPresupuesto']))
     {
          $idPresupuesto = $_REQUEST['idPresupuesto'];
     }
	 if (isset($_REQUEST['raiz']))
     {
          $raiz = $_REQUEST['raiz'];          
     }
	 if (isset($_REQUEST['idRecurso']))
     {
          $idRecurso = $_REQUEST['idRecurso'];          
     }
     if ($raiz == 'undefined' || !$raiz) {
     	  $raiz=1;
     	 // print $raiz;
     }
		//print $raiz .'--'.$idRecurso;
		//paginar 
	 	$TAMANO_PAGINA = 50;	 
		$pagina = $_REQUEST['pagina'];
		if ($pagina == 'undefined' || !$pagina) {
		$inicio = 0;
		$pagina=1;
		}
		else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
		}	  

		

	 //QUERY LISTADO DATOS EN LA TABLA
     //$sql="SELECT r.recurso_nombre, r.recurso_id, pr.partidarecurso_rendimiento, pr.partidarecurso_rendimiento, u.umedida_corto  FROM ".$prefijo."LOGABA.recursoumedida AS rm JOIN ".$prefijo."LOGABA.recurso AS r ON rm.recurso_id = r.recurso_id JOIN ".$prefijo."LOGPRE.partidarecurso AS pr ON rm.recurso_id = pr.recurso_codigo JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id  WHERE rm.recursoumedida_tipo = 'P' AND pr.partida_codigo = '$idPartida'";
	 /*
	 $sql="SELECT r.recurso_nombre, r.recurso_id, 
prs.presupuestorecursos_rendimiento, prs.recurso_precio, u.umedida_corto, 
prs.presupuestorecursos_id, prs.presupuestorecursos_partidacantidad, 
prs.presupuestorecursos_rendimiento_perdida, prs.presupuestorecursos_id FROM ".$prefijo."LOGPRE.presupuestorecursos AS prs JOIN ".$prefijo."LOGABA.recurso AS r ON prs.recurso_id = r.recurso_id JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON prs.recurso_id = rm.recurso_id JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id WHERE rm.recursoumedida_tipo = 'P' AND prs.partida_codigo = '$idPartida' AND prs.presupuesto_id = '$idPresupuesto' AND prs.recurso_idpadre = '0'";
	*/
	if($raiz == 1){
	$sql="SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P'
     UNION 
     SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto'
     UNION 
     SELECT presu.presupuestorecursos_id, presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 c.cargos_nombre, 'DIA' 
     FROM ".$prefijo."LOGPRE.presupuestorecursos AS presu 
     JOIN ".$prefijo."remuneracion.cargos AS c ON presu.cargo_id = c.cargos_codigo 
     WHERE presu.partida_codigo = '$idPartida' AND presu.cargo_id <> 0 AND 
     presu.recurso_id = 0 AND presu.presupuesto_id = '$idPresupuesto'     ";
	}
	if($raiz > 1){
	 $sql="SELECT presu.presupuestorecursos_id".$raiz." AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 rec.recurso_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos".$raiz." AS presu 
     JOIN ".$prefijo."LOGABA.recurso AS rec ON presu.recurso_id = rec.recurso_id
     JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON rec.recurso_id = rm.recurso_id
     JOIN ".$prefijo."LOGABA.umedida AS um ON rm.umedida_id = um.umedida_id
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' 
     AND rm.recursoumedida_tipo = 'P' AND presu.recurso_idpadre = '$idRecurso'
     UNION      
     SELECT presu.presupuestorecursos_id".$raiz.", presu.presupuesto_id, presu.capitulo_codigo, 
	 presu.partida_codigo, presu.presupuestorecursos_partidacantidad, presu.recurso_id, 
	 presu.cargo_id, presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 p.partida_nombre , um.umedida_corto
     FROM ".$prefijo."LOGPRE.presupuestorecursos".$raiz." AS presu 
     JOIN ".$prefijo."LOGPRE.partida AS p ON presu.recurso_id = p.partida_codigo
     JOIN ".$prefijo."LOGABA.umedida AS um ON p.umedida_codigo = um.umedida_id
     WHERE presu.partida_codigo = '$idPartida' AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '$idRecurso'
     UNION 
     SELECT presu.presupuestorecursos_id".$raiz." AS presupuestorecursos_id, 
	 presu.presupuesto_id, presu.capitulo_codigo, presu.partida_codigo, 
	 presu.presupuestorecursos_partidacantidad, presu.recurso_id, presu.cargo_id, 
	 presu.recurso_precio, presu.presupuestorecursos_recursocantidad, 
	 presu.presupuestorecursos_rendimiento, presu.presupuestorecursos_rendimiento_perdida, 
	 c.cargos_nombre, 'DIA' 
     FROM ".$prefijo."LOGPRE.presupuestorecursos".$raiz." AS presu 
     JOIN ".$prefijo."remuneracion.cargos AS c ON presu.cargo_id = c.cargos_codigo 
     WHERE presu.partida_codigo = '$idPartida' AND presu.cargo_id <> 0 AND 
     presu.recurso_id = 0 AND presu.presupuesto_id = '$idPresupuesto' AND presu.recurso_idpadre = '$idRecurso'";	     		
	}
	//print $sql;
	 $resultas= $base4->Execute($sql);
	 $cuenta_registros=$resultas->RecordCount();
	 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 $results= $base4->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
	 $results2= $base4->GetArray($sql);
	
	 $sql="SELECT presupuestocapitulo_id FROM presupuestopartida WHERE presupuestopartida_id = '$idPartida'";
	 $idCapitulo=$base4->GetOne($sql);

//se empieza a armar la tabla:
if ($idPartida != 'undefined') {
	
if($raiz == 1){
	$sql="SELECT p.partida_nombre FROM presupuestopartida AS pp JOIN partida AS p ON pp.partida_id = p.partida_codigo WHERE pp.presupuestopartida_id = '$idPartida'";
	$cabezera=$base4->GetOne($sql);
}
else{
	if($raiz==2){
		$sql="SELECT recurso_id FROM presupuestorecursos WHERE presupuestorecursos_id = '$idRecurso'";
		$recurso=$base4->GetOne($sql);
		if($recurso>0){	
			if($recurso > '100000'){
				$sql="SELECT rec.recurso_nombre FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr JOIN ".$prefijo."LOGABA.recurso AS rec ON pr.recurso_id = rec.recurso_id WHERE pr.presupuestorecursos_id = '$idRecurso'";
			}
			else{
				$sql="SELECT partida_nombre FROM presupuestorecursos JOIN partida ON presupuestorecursos.recurso_id = partida.partida_codigo WHERE presupuestorecursos_id = '$idRecurso'";	
			}
			$cabezera=$base4->GetOne($sql);
		}	
		else{
			$sql="SELECT c.cargos_nombre FROM ".$prefijo."remuneracion.cargos AS c JOIN ".$prefijo."LOGPRE.presupuestorecursos AS pr ON c.cargos_codigo = pr.cargo_id WHERE pr.presupuestorecursos_id = '$idRecurso'";
			$cabezera=$base3->GetOne($sql);
		}
	}
	if($raiz==3){
		$sql="SELECT recurso_id FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'";
		$recurso=$base4->GetOne($sql);
		if($recurso>0){	
			if($recurso > '100000'){
				$sql="SELECT rec.recurso_nombre FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr JOIN ".$prefijo."LOGABA.recurso AS rec ON pr.recurso_id = rec.recurso_id WHERE pr.presupuestorecursos_id2 = '$idRecurso'";
			}
			else{
				$sql="SELECT partida_nombre FROM presupuestorecursos2 JOIN partida ON presupuestorecursos2.recurso_id = partida.partida_codigo WHERE presupuestorecursos_id2 = '$idRecurso'";	
			}
			$cabezera=$base4->GetOne($sql);
		}	
		else{
			$sql="SELECT c.cargos_nombre FROM ".$prefijo."remuneracion.cargos AS c JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS pr ON c.cargos_codigo = pr.cargo_id WHERE pr.presupuestorecursos_id2 = '$idRecurso'";
			$cabezera=$base3->GetOne($sql);
		}
		$sql="SELECT recurso_idpadre FROM presupuestorecursos2 WHERE presupuestorecursos_id2 = '$idRecurso'"; 
		$idRecurso=$base4->GetOne($sql);
	}
}
//print $idPartida." -".$idCapitulo." - ".$idPresupuesto." - ".$idRecurso. " - ".$raiz;
if($raiz == 1){ $nivel='- "NIVEL 1"'; }
if($raiz == 2){ $nivel='- "NIVEL 2"'; }
if($raiz == 3){ $nivel='- "NIVEL 3"'; }
?>

<p>Precio Unitario de Partida</p>
<table >
	<tr>
		<td style="text-align: left; "><?php if($raiz > 1) { ?><a href="javascript:refrescarTablaRecursosPresu(<?=$idPartida; ?>,0,<?=$pagina;?>,<?=$raiz2=$raiz-1;?>,<?=$idRecurso; ?>)"><?php } ?><?= $cabezera;?> <?= $nivel;?><?php if($raiz > 1) { ?></a> <?php } ?></td>
		<td style="text-align: right; "><?php if($raiz == 1) { ?> ------- 
			                                                  <button class="btn btn-primary" type="button" onclick="ventana(11,<?= $idPresupuesto; ?>,<?= $idPartida; ?>,0,<?= $raiz; ?>)"><i class="icon-search icon-white"></i></button>
															  <button class="btn btn-primary" type="button" onclick="ventana(6,<?= $idPresupuesto; ?>,<?= $idPartida; ?>,<?= $raiz; ?>)"><i class="icon-plus icon-white"></i></button><?php } ?>
		</td>
	</tr>
</table>
<table class="table table-bordered table-striped">
    <tr height="20">
	  		<th style="text-align: center" width="5%" >N</th>
	  		<th style="text-align: center"  width="25%">Nombre</th>
			<th style="text-align: center" width="5%">UM</th>
			<th style="text-align: center" width="5%"></th>
			<th style="text-align: center" width="5%"></th>
			<th style="text-align: center" width="8%">Rendim.</th>
			<th style="text-align: center" width="7%">Perdida</th>
			<th style="text-align: center" width="10%">Cantidad</th>
			<th style="text-align: center" width="10%">$ Valor</th>
			<th style="text-align: center" width="10%">$ Unit.</th>
			<th style="text-align: center" width="10%">$ Total</th>
			<th style="text-align: center" width="5%"></th>
	</tr>
<?     

//////////////////////////////////////////////SUMAS////////////////////////////////////////////

 foreach($results2 AS $result) 
     {	
	      	if($raiz==1){
	      		$valorUnitario=0;
	         	$sumaManoObra=0;
	         	$sumaManoObra1=0;
	         	$sumaManoObra2=0;
	         	$sumaManoObra3=0;
	         	$sumaManoObra4=0;
	         	$sumaManoObra5=0;
	         	
	         	//$sumaManoObra6=0; 	   
	         	$valorUnitario1=0;
	         	$valorUnitario2=0;
	         	$valorUnitario3=0;
	         	$valorUnitario4=0;
	         	$valorUnitario5=0;	    
	         	$cantidad=$result['presupuestorecursos_recursocantidad'];
	         	
				$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result['presupuestorecursos_id']."'";
		 		$results_2= $base4->Execute($sql);
	 			$cuenta_registros2=$results_2->RecordCount();
				$results2= $base4->GetArray($sql);
				if($cuenta_registros2 > 0){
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
				}
				else{
						
						$valorUnitario1= $result['recurso_precio'];
						if($result['cargo_id']!=0){
	         						$sumaManoObra6= $sumaManoObra6 + (($result['presupuestorecursos_recursocantidad'] * $result['recurso_precio']) * 0.35);
	         						//print $sumaManoObra6;
						}
			    }	
			     //print $sumaManoObraTemp;
				//$sumaManoObra2=$sumaManoObra+$sumaManoObra2;
				 $sumaManoObra=$sumaManoObra1+$sumaManoObra2+$sumaManoObra5;
				 $sumaManoObraTemp=$sumaManoObra1+$sumaManoObra5+$sumaManoObra6;
				 $valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
	         	 $sumaFinal=$cantidad * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;
	         	 //print $sumaManoObra2;	         	 
	         	 //print $result['recurso_precio'];
	         	 //print $sumaManoObra;
	         	 //print $sumaManoObra6;
	         	 //if($cuenta_registros2 == 0){
	         	 	//print $sumaManoObra;
	         	 //	$sumaManoObra=$sumaManoObra6;
	         	 //}	
	        }
	         
	         ////////////////////////////////////////////////////////////////////////////
	         if($raiz==2){
	         	 $valorUnitario=0;
	         	 $sumaManoObra=0;
	         	 $cantidad=$result['presupuestorecursos_recursocantidad'];	         	 
	         	 
	         	 $sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result['presupuestorecursos_id']."'";
		 		 $results_2= $base4->Execute($sql);
	 			 $cuenta_registros2=$results_2->RecordCount();
	         	 $results2= $base4->GetArray($sql);
		 		 //print $sql;
	         	 if($cuenta_registros2 > 0){
			 		 foreach($results2 AS $result2)	{
		     		 	 $valorUnitario=$valorUnitario + ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
			 			 if($result2['cargo_id']!=0){
	         				$sumaManoObra= $sumaManoObra + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
	         			 }
			 		 }
			 		 $valorUnitario=$valorUnitario+$sumaManoObra;
	         	 }		 
	         	 else{
					 $valorUnitario=$result['recurso_precio'];
	         	 }	
	         	 if($result['cargo_id']!=0){
	         		$sumaManoObra3= ($cantidad * $valorUnitario) * 0.35;
	         		$sumaManoObra2=$sumaManoObra2+$sumaManoObra3;
	         	 }
	         	 //$sumaManoObra2=$sumaManoObra+$sumaManoObra2;
	         	 $sumaFinal=$cantidad * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;
	         	 $sumaManoObra=$sumaManoObra2;
	         	 //print $sumaManoObra2;
	         }
	         ////////////////////////////////////////////////////////////////////////////
	         if($raiz==3){	
	         	$cantidad=$result['presupuestorecursos_recursocantidad'];	
	         	$valorUnitario=$result['recurso_precio'];
	         	$sumaFinal=$cantidad * $valorUnitario;
	         	$cuenta_registros=0;
	         	if($result['cargo_id']!=0){
	         		$sumaManoObra= $sumaManoObra + (($result['presupuestorecursos_recursocantidad'] * $result['recurso_precio']) * 0.35);
	         	}
	         }	

	 $raiz2=$raiz+1;

	
	$i++;
    //cambio de colores de las filas
	if ($color == $color1) $color = $color2; 
    else $color = $color1;  
    $sumaFinalTotal2=$sumaFinalTotal2 + $sumaFinal;
     }
	//$i=$i-1;
	
	if($raiz==1){ $sumaManoObra=$sumaManoObraTemp; }
	if($sumaManoObra != 0){

	$sumaFinalTotal2=$sumaFinalTotal2+$sumaManoObra;
	}

///////////////////////////////////////////////////////////////////////////////////////////////

 	 $i=1;
     $par ="even"; 
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
	      	if($raiz==1){
	      		$valorUnitario=0;
	         	$sumaManoObra=0;
	         	$sumaManoObra1=0;
	         	$sumaManoObra2=0;
	         	$sumaManoObra3=0;
	         	$sumaManoObra4=0;
	         	$sumaManoObra5=0;
	         	//$sumaManoObra6=0; 	   
	         	$valorUnitario1=0;
	         	$valorUnitario2=0;
	         	$valorUnitario3=0;
	         	$valorUnitario4=0;
	         	$valorUnitario5=0;	    
	         	$cantidad=$result['presupuestorecursos_recursocantidad'];
	         	
				$sql="SELECT * FROM presupuestorecursos2 WHERE recurso_idpadre = '".$result['presupuestorecursos_id']."'";
		 		$results_2= $base4->Execute($sql);
	 			$cuenta_registros2=$results_2->RecordCount();
				$results2= $base4->GetArray($sql);
				if($cuenta_registros2 > 0){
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
				}
				else{
						
						$valorUnitario1= $result['recurso_precio'];
						if($result['cargo_id']!=0){
	         						$sumaManoObra6= $sumaManoObra6 + (($result['presupuestorecursos_recursocantidad'] * $result['recurso_precio']) * 0.35);
	         						//print $sumaManoObra6;
						}
			    }	
			     //print $sumaManoObraTemp;
				//$sumaManoObra2=$sumaManoObra+$sumaManoObra2;
				 $sumaManoObra=$sumaManoObra1+$sumaManoObra2+$sumaManoObra5;
				 $sumaManoObraTemp=$sumaManoObra1+$sumaManoObra5+$sumaManoObra6;
				 $valorUnitario=$valorUnitario1+$valorUnitario2+$valorUnitario5+$sumaManoObra;
	         	 $sumaFinal=$cantidad * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;
	         	 //print $sumaManoObra2;	         	 
	         	 //print $result['recurso_precio'];
	         	 //print $sumaManoObra;
	         	 //print $sumaManoObra6;
	         	 //if($cuenta_registros2 == 0){
	         	 	//print $sumaManoObra;
	         	 //	$sumaManoObra=$sumaManoObra6;
	         	 //}	
	        }
	         
	         ////////////////////////////////////////////////////////////////////////////
	         if($raiz==2){
	         	 $valorUnitario=0;
	         	 $sumaManoObra=0;
	         	 $cantidad=$result['presupuestorecursos_recursocantidad'];	         	 
	         	 
	         	 $sql="SELECT * FROM presupuestorecursos3 WHERE recurso_idpadre = '".$result['presupuestorecursos_id']."'";
		 		 $results_2= $base4->Execute($sql);
	 			 $cuenta_registros2=$results_2->RecordCount();
	         	 $results2= $base4->GetArray($sql);
		 		 //print $sql;
	         	 if($cuenta_registros2 > 0){
			 		 foreach($results2 AS $result2)	{
		     		 	 $valorUnitario=$valorUnitario + ($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']);
			 			 if($result2['cargo_id']!=0){
	         				$sumaManoObra= $sumaManoObra + (($result2['presupuestorecursos_recursocantidad'] * $result2['recurso_precio']) * 0.35);
	         			 }
			 		 }
			 		 $valorUnitario=$valorUnitario+$sumaManoObra;
	         	 }		 
	         	 else{
					 $valorUnitario=$result['recurso_precio'];
	         	 }	
	         	 if($result['cargo_id']!=0){
	         		$sumaManoObra3= ($cantidad * $valorUnitario) * 0.35;
	         		$sumaManoObra2=$sumaManoObra2+$sumaManoObra3;
	         	 }
	         	 //$sumaManoObra2=$sumaManoObra+$sumaManoObra2;
	         	 $sumaFinal=$cantidad * $valorUnitario;
	         	 $cuenta_registros=$cuenta_registros2;
	         	 $sumaManoObra=$sumaManoObra2;
	         	 //print $sumaManoObra2;
	         }
	         ////////////////////////////////////////////////////////////////////////////
	         if($raiz==3){	
	         	$cantidad=$result['presupuestorecursos_recursocantidad'];	
	         	$valorUnitario=$result['recurso_precio'];
	         	$sumaFinal=$cantidad * $valorUnitario;
	         	$cuenta_registros=0;
	         	if($result['cargo_id']!=0){
	         		$sumaManoObra= $sumaManoObra + (($result['presupuestorecursos_recursocantidad'] * $result['recurso_precio']) * 0.35);
					
	         	}
	         }	

	 $raiz2=$raiz+1;

	 ?>
  <tr>
       <td style="text-align: center"><?=$result['presupuestorecursos_id']; ?></td>
	   <td style="text-align: left" <?php if($raiz < 3) { ?>onclick="refrescarTablaRecursosPresu(<?=$idPartida; ?>,0,<?=$pagina;?>,<?=$raiz2;?>,<?=$result['presupuestorecursos_id']; ?>)" <?php } ?>><?=$result['recurso_nombre']; ?> (<?=$cuenta_registros;?>)</td>
	   <td style="text-align: center"><?=$result['umedida_corto']; ?></td>
	   <td style="text-align: center"><?php if($raiz < 3 && $result['recurso_id'] < '100000' && $result['recurso_id'] > '0') { ?><button class="btn btn-primary" type="button" onclick="ventana(8,<?= $idPresupuesto; ?>,<?= $idPartida; ?>,<?=$result['presupuestorecursos_id']; ?>,<?=$raiz;?>)"><i class="icon-plus icon-white"></i></button><?php } ?></td>
	   <td style="text-align: center"><?php if($raiz < 2 && $result['recurso_id'] < '100000' && $result['recurso_id'] > '0') { ?><button class="btn btn-primary" type="button" onclick="ventana(11,<?= $idPresupuesto; ?>,<?= $idPartida; ?>,<?=$result['presupuestorecursos_id']; ?>,<?=$raiz;?>)"><i class="icon-search icon-white"></i></button><?php } ?></td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="factorRecurso<?=$i; ?>" value="<?=$result['presupuestorecursos_rendimiento']; ?>" size="4" onblur="cambiarFactorPresupuesto(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,4,<?=$pagina; ?>,<?=$raiz; ?>)"/></td>
	   <td style="text-align: center"><input type="text" class="input-mini" id="factorRecursoPerd<?=$i; ?>" value="<?=$result['presupuestorecursos_rendimiento_perdida']; ?>" size="4" onblur="cambiarFactorPresupuestoPerd(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,4,<?=$pagina; ?>,<?=$raiz; ?>,<?=$i; ?>)"/></td>
	   <td style="text-align: right"><?= $cantidad; ?></td>
	   <td style="text-align: center"><input type="text" class="input-mini"  id="precio<?=$i; ?>" value="<?= redondearNumero($valorUnitario); ?>" size="5" onblur="cambiarValorPresupuesto(this.value,<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,1,<?=$pagina; ?>,<?=$raiz; ?>)" /> </td>
	   <td style="text-align: right">$ <?= formatoNumero(redondearNumero($valorUnitario)); ?></td>
 	   <td style="text-align: right"><input type="hidden" id="totalPrecio<?=$i; ?>" value="<?= $sumaFinal; ?>"  />$ <?= formatoNumero($sumaFinal); ?></td>
 	   <td style="text-align: center"><button class="btn btn-primary" type="button" onclick="borrarRecursoPresu(<?=$result['presupuestorecursos_id']; ?>,<?=$idPartida; ?>,<?=$pagina; ?>,<?=$raiz; ?>)"><i class="icon-minus icon-white"></i></button></td>
  </tr>
<?	
	$i++;

    $sumaFinalTotal=$sumaFinalTotal + $sumaFinal;
     }
	//$i=$i-1;
	
	if($raiz==1){ $sumaManoObra=$sumaManoObraTemp; }
	if($sumaManoObra != 0){
?>
  <tr height="20">
       <td style="text-align: center">-</td>
	   <td style="text-align: left"> LEYES SOCIALES 35%</td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
	   <td style="text-align: center"></td>
 	   <td style="text-align: right">$ <?= formatoNumero($sumaManoObra/2); ?></td>
 	   <td style="text-align: center"></td>
  </tr>
<?php 
	$sumaFinalTotal=$sumaFinalTotal+$sumaManoObra;
	}
?>

  <tr height="20">
  	   <td style="text-align: center" colspan="10"></td>
	   <td style="text-align: right"><input type="hidden" id="totalSuma" value="<?= $sumaFinalTotal2; ?>" size="8" onkeydown="return false" />$ <?= formatoNumero($sumaFinalTotal2); ?></td>
       <td style="text-align: center"></td>
  </tr>
</table>	
<? include_once('paginacionTablaAjaxRecursosPresu.php'); ?>

<?
}
}
?>
