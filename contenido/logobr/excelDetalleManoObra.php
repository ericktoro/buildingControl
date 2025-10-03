<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");


	 if (isset($_GET['recurso']))
     {
          $recurso = $_GET['recurso'];
		  if ($recurso != '') $condicion.="  concat(`remuneracion`.`personal`.personal_apaterno,' ',`remuneracion`.`personal`.personal_amaterno,' ',`remuneracion`.`personal`.personal_nombre) LIKE '%".$_GET['recurso']."%' AND ";
     }
	 if (isset($_GET['start_date']))
     {
          $start_date = $_GET['start_date'];
		  if ($start_date != '') $condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') >= '".$_GET["start_date"]."' AND ";
     }
	 if (isset($_GET['end_date']))
     {
          $end_date = $_GET['end_date'];
		  if ($end_date != '') $condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') <= '".$_GET["end_date"]."' AND ";
     }
	 if (isset($_GET['partida']))
     {
          $partida = $_GET['partida'];
		  if ($partida != '') $condicion.=" partida.partida_nombre LIKE '%".$_GET['partida']."%' AND ";
     }
	 if (isset($_GET['cargo']))
     {
          $cargo = $_GET['cargo'];
		  if ($cargo != '') $condicion.=" `remuneracion`.`cargos`.cargos_nombre LIKE '%".$_GET['cargo']."%' AND ";
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $TAMANO_PAGINA = 500;	 
	 $pagina = $_GET['pagina'];
	 if ($pagina == 'undefined' || !$pagina) {
	 	$inicio = 0;
	 	$pagina=1;
	 }
	 else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
	 }	 
	 
?>	 

  <a href="#"><img src="'.IMAGENES_DIR.'pdf.png" width="17px" height="17px" border="0" onClick="pfdDetalleManoO('."'pdfDetalleManoObra.php','?go=detalleManoObra'".');" /></a>

           <table width="100%" cellpadding="2" cellspacing="1" >
		    <tr height="20">
			  <td width="100%" align="right" colspan="6"><a href="contenido/logobr/exportaciones/excelDetalleManoObra.php?recurso=<?=$recurso?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>&partida=<?=$partida?>&cargo=<?=$cargo?>"><img src="imagenes/xls.png" width="17px" height="17px" border="0" /></a></td>
		    </tr>
			<tr height="20">
			  <th width="25%">Nombre</th>
			  <th width="20%">Cargo</th>
			  <th width="10%">Turno</th>
			  <th width="20%">Partida</th>
			  <th width="10%">Costo</th>
			  <th width="15%">Fecha</th>
			</tr>
<?			
			$folio=0;
			$cantidadRegs=0;			
				
				
				
				$sql="  SELECT 
						  LOGPRE.obraspresupuesto.presupuesto_id
						FROM
						  LOGPRE.obraspresupuesto
						WHERE
						  LOGPRE.obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base3->GetOne($sql);
					 
				$sql="  SELECT 
						  LOGPRE.obraspresupuesto.proyecto_codigo
						FROM
						  LOGPRE.obraspresupuesto
						WHERE
						  LOGPRE.obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base3->GetArray($sql);
						
				$x=0;
				$results = array();
						  
				foreach($proyectosCodigos as $proyectoCodigo){
				
				$sql="SELECT
					  concat(`remuneracion`.`personal`.personal_apaterno,' ',`remuneracion`.`personal`.personal_amaterno,' ',`remuneracion`.`personal`.personal_nombre) AS nombre,
					  `remuneracion`.`cargos`.cargos_nombre AS cargo,
					  `turno`.turno_nombre AS turno,
					  `LOGPRE`.`partida`.partida_nombre AS partida,
					  `manoobra`.manoobra_valor AS haberes,
					  `manoobra`.manoobra_prov1 AS leyes,
					  `manoobra`.manoobra_prov2 AS finiquito,
					   DATE_FORMAT( `manoobra`.manoobra_fecha,'%d-%m-%Y') AS fecha, 
					   manoobra.manoobra_id,
					   manoobra.personal_nif
					FROM
					  `LOGOBR`.`manoobra`
					  INNER JOIN `turno` ON (`manoobra`.turno_id = `turno`.turno_id)
					  INNER JOIN `remuneracion`.`altabaja` ON (`manoobra`.personal_nif = `remuneracion`.`altabaja`.personal_nif)
					  INNER JOIN `remuneracion`.`personal` ON (`remuneracion`.`altabaja`.personal_codigo = `remuneracion`.`personal`.personal_codigo)
					  INNER JOIN `remuneracion`.`cargos` ON (`remuneracion`.`altabaja`.cargos_codigo = `remuneracion`.`cargos`.cargos_codigo)
					  INNER JOIN `LOGPRE`.`presupuestopartida` ON (`manoobra`.presupuestopartida_id = `LOGPRE`.`presupuestopartida`.presupuestopartida_id)
					  INNER JOIN `LOGPRE`.`partida` ON (`LOGPRE`.`presupuestopartida`.partida_id = `LOGPRE`.`partida`.partida_codigo)
					WHERE $condicion 
					  `manoobra`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']." AND 
					   `remuneracion`.`altabaja`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."
					
					ORDER BY nombre,`manoobra`.manoobra_fecha "; 
		//$resultado=$base8->Execute($sql);
		
		//break;
		//$resultas=$base8->GetArray($sql);	
		 $resultado= $base8->Execute($sql);
	 	 $cuenta_registros=$resultado->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	 $results= $base8->GetArray($sql);
		// print $sql;
		/*
						foreach($resultas as $result){
						
							if($proyectoCodigo['proyecto_codigo'] != $idProyecto){
							
							  $sql="SELECT 
									  `GESPRO`.`proyecto`.proyecto_nombre
									FROM
									  `GESPRO`.`proyecto`
									WHERE
									  `GESPRO`.`proyecto`.proyecto_codigo = ".$proyectoCodigo['proyecto_codigo']."";
							  $pertenece= $base3->GetOne($sql);
							  $pertenece = " - (".$pertenece.")";
							}
							else{ $pertenece = ""; }
						
							 $results[$x] = array();
							 $results[$x]['nombre'] = $result['nombre'].' '.$pertenece;
							 $results[$x]['cargo'] = $result['cargo'];							 
							 $results[$x]['turno'] = $result['turno'];
							 $results[$x]['partida'] = $result['partida'];
							 $results[$x]['haberes'] = $result['haberes'];							 
							 $results[$x]['leyes'] = $result['leyes'];
							 $results[$x]['finiquito'] = $result['finiquito'];
							 $results[$x]['fecha'] = $result['fecha'];
							 $results[$x]['manoobra_id'] = $result['manoobra_id'];							 
							 $results[$x]['obra'] = $proyectoCodigo['proyecto_codigo'];
							 $x++;
						 
						} 
		
		
		}
		*/
		}
			foreach ($results as $result){
		//print '<br>'.$sql;
				//$cantidadRegs++;
				
				$totalx = $result['haberes'] + $result['leyes'] ;
				
				//$sumaCosto=number_format($totalx,2,",","")+$sumaCosto;
				//'.$result['manoobra_id'].'
?>
            <tr height="20">							
				<td class="total"  align="left"><?=$result['nombre']?> <?=$result['personal_nif']?></td>
				<td class="total"  align="left"><?=$result['cargo']?></td>
				<td class="total"  align="left"><?=$result['turno']?></td>
				<td class="total"  align="left"><?=$result['partida']?></td>
				<td class="total"  align="right">$ <?=number_format($totalx,0,",",".")?></td>				
				<td class="total"  align="center"><?=$result['fecha']?></td>
			</tr>
			<?
				$sumaCosto = $sumaCosto + $totalx;
				}
			?>
			
			
       		<tr height="20">				
				<td class="total" align="right" colspan="4">TOTAL</td>
				<td class="total" align="right"><b>$ <?= number_format($sumaCosto,0,",",".")?></b></td>
				<td class="total"></td>
			</tr>
			
             <tr><td class="total"align="center" colspan="6">Numero de registros encontrados: <?=$cuenta_registros?></td></tr></table>	 
	 
	 
<?
	
	 

	 
	 
	 
?>