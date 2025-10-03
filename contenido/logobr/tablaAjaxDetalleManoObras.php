<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

	 if (isset($_REQUEST['recurso']))
     {
          $recurso = $_REQUEST['recurso'];
		  if ($recurso != '') $condicion.="  concat(`remuneracion`.`personal`.personal_apaterno,' ',`remuneracion`.`personal`.personal_amaterno,' ',`remuneracion`.`personal`.personal_nombre) LIKE '%".$_REQUEST['recurso']."%' AND ";
     }
	 if (isset($_REQUEST['start_date']))
     {
          $start_date = $_REQUEST['start_date'];
		  if ($start_date != '') $condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') >= '".$_REQUEST["start_date"]."' AND ";
     }
	 if (isset($_REQUEST['end_date']))
     {
          $end_date = $_REQUEST['end_date'];
		  if ($end_date != '') $condicion.=" DATE_FORMAT( `manoobra`.manoobra_fecha,'%Y-%m-%d') <= '".$_REQUEST["end_date"]."' AND ";
     }
	 if (isset($_REQUEST['partida']))
     {
          $partida = $_REQUEST['partida'];
		  if ($partida != '') $condicion.=" partida.partida_nombre LIKE '%".$_REQUEST['partida']."%' AND ";
     }
	 if (isset($_REQUEST['cargo']))
     {
          $cargo = $_REQUEST['cargo'];
		  if ($cargo != '') $condicion.=" `".PREFIJO."remuneracion`.`cargos`.cargos_nombre LIKE '%".$_REQUEST['cargo']."%' AND ";
     }
     $idProyecto=$_COOKIE['Obra'];
	 
	 $TAMANO_PAGINA = 500;	 
	 $pagina = $_REQUEST['pagina'];
	 if ($pagina == 'undefined' || !$pagina) {
	 	$inicio = 0;
	 	$pagina=1;
	 }
	 else {
		$inicio = ($pagina - 1) * $TAMANO_PAGINA;
	 }	 
	
?>	 

           <table class="table table-bordered table-striped">
		    <tr height="20">
			  <td width="97%" align="right" colspan="6"><a href="contenido/logobr/exportaciones/excelDetalleManoObra.php?recurso=<?=$recurso?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>&partida=<?=$partida?>&cargo=<?=$cargo?>"><img src="imagenes/xls.png" width="40px" height="40px" border="0" /></a>
			  											 <a href="pdfDetalleManoObra.php?recurso=<?=$recurso?>&start_date=<?=$start_date?>&end_date=<?=$end_date?>&partida=<?=$partida?>&cargo=<?=$cargo?>"><img src="imagenes/pdf.png" width="40px" height="40px" border="0" /></a></td>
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
						  obraspresupuesto.presupuesto_id
						FROM
						  obraspresupuesto
						WHERE
						  obraspresupuesto.proyecto_codigo = $idProyecto";
				$idPresupuesto=$base4->GetOne($sql);
					 
				$sql="  SELECT 
						  obraspresupuesto.proyecto_codigo
						FROM
						  obraspresupuesto
						WHERE
						  obraspresupuesto.presupuesto_id = $idPresupuesto";
				$proyectosCodigos=$base4->GetArray($sql);
						
				$x=0;
				$results = array();
						  
				foreach($proyectosCodigos as $proyectoCodigo){
				
				$sql="
					SELECT
						".PREFIJO."remuneracion.personal.personal_nombres,
						".PREFIJO."remuneracion.personal.personal_apaterno,
						".PREFIJO."remuneracion.personal.personal_amaterno,
						".PREFIJO."remuneracion.cargos.cargos_nombre,
						".PREFIJO."LOGOBR.manoobra.turno_id,
						".PREFIJO."LOGOBR.manoobra.manoobra_valor,
						".PREFIJO."LOGPRE.partida.partida_nombre,
						".PREFIJO."LOGOBR.manoobra.manoobra_fecha
					FROM
						".PREFIJO."remuneracion.personal
						INNER JOIN ".PREFIJO."remuneracion.ingresosalida ON ".PREFIJO."remuneracion.ingresosalida.personal_codigo = ".PREFIJO."remuneracion.personal.personal_codigo
						INNER JOIN ".PREFIJO."remuneracion.cargos ON ".PREFIJO."remuneracion.cargos.cargos_codigo = ".PREFIJO."remuneracion.ingresosalida.cargos_codigo
						INNER JOIN ".PREFIJO."LOGOBR.manoobra ON ".PREFIJO."LOGOBR.manoobra.proyecto_codigo = ".PREFIJO."remuneracion.ingresosalida.proyecto_codigo AND ".PREFIJO."LOGOBR.manoobra.personal_codigo = ".PREFIJO."remuneracion.personal.personal_rut
						INNER JOIN ".PREFIJO."LOGPRE.presupuestopartida ON ".PREFIJO."LOGPRE.presupuestopartida.presupuestopartida_id = ".PREFIJO."LOGOBR.manoobra.presupuestopartida_id
						INNER JOIN ".PREFIJO."LOGPRE.partida ON ".PREFIJO."LOGPRE.partida.partida_codigo = ".PREFIJO."LOGPRE.presupuestopartida.partida_id
					WHERE $condicion
						".PREFIJO."remuneracion.ingresosalida.proyecto_codigo = $idProyecto
					GROUP BY
						".PREFIJO."LOGOBR.manoobra.personal_codigo,
						".PREFIJO."LOGOBR.manoobra.turno_id,
						".PREFIJO."LOGOBR.manoobra.manoobra_fecha
					ORDER BY manoobra.manoobra_fecha"; 
		$resultado=$base8->Execute($sql);
		//print $sql;
		//break;
		//$resultas=$base8->GetArray($sql);	
		 $resultado= $base8->Execute($sql);
	 	 $cuenta_registros=$resultado->RecordCount();
		 $total_paginas = ceil($cuenta_registros / $TAMANO_PAGINA);
	 	 $results= $base8->GetArray($sql." LIMIT  $inicio , $TAMANO_PAGINA");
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
				<td class="total"  align="left"><?=$result['personal_apaterno']?> <?=$result['personal_amaterno']?> <?=$result['personal_nombres']?> </td>
				<td class="total"  align="left"><?=$result['cargos_nombre']?></td>
				<td class="total"  align="left"><?=$result['turno_id']?></td>
				<td class="total"  align="left"><?=$result['partida_nombre']?></td>
				<td class="total"  align="right">$ <?=number_format($result['manoobra_valor'],0,",",".")?></td>				
				<td class="total"  align="center"><?=$result['manoobra_fecha']?></td>
			</tr>
			<?
				
				}
			?>
			
			
       		<!--<tr height="20">				
				<td class="total" align="right" colspan="4">TOTAL</td>
				<td class="total" align="right"><b>$ '.number_format($sumaCosto,0,",",".").'</b></td>
				<td class="total"></td>
			</tr>-->
			
             <tr><td class="total"align="center" colspan="6">Numero de registros encontrados: <?=$cuenta_registros?></td></tr></table>	 
	 
	 
<?
	include_once('paginacionTablaAjaxDetalleManoObras.php'); 
	 
}
	 
	 
	 
?>