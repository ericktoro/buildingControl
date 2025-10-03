<?

//$base8->debug=true;

	$idProyecto=$_COOKIE['Obra'];
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	$idMovimientoBodega = $_GET['idMovimientoBodega'];
	$pagina = $_GET['pagina'];

	$fechaActual=date('Y-m-d');
	
	
	/////////////////////////////////////MODIFICAR//////////////////////////////////////
	
	
	//recuperacion de variables 
	$operacion=$_POST["operacion"];
	$idMovimientoBod=$_POST["idMovimientoBod"];
	$filas=$_POST["filas"];
  //  print 'ddddd'.$filas;
	for($x=1;$x<=$filas;$x++){
	
	       $cantidad  =$_POST[$x."folio"];
		   $idDetalleMovBod  =$_POST[$x."detalleMovBod"];
		   $partida  =$_POST["partida".$x];
		   
		   $sql = " SELECT 
					  ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor
					FROM
					  movimientobodegadetalle
					  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
					  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
					WHERE
					  movimientobodegadetalle.movimientobodegadetalle_id = $idDetalleMovBod";
		   $factor = $base8->GetOne($sql);
		   
		   $cantidadBase = $cantidad / $factor;
	      
		   $sql = "UPDATE movimientobodegadetalle 
		           SET partida_id = $partida 
				   WHERE movimientobodegadetalle_id = $idDetalleMovBod";
		   $resultados = $base8->GetRow($sql);

	}
	
	////////////////////////////////////////FIN/////////////////////////////////////////
	
    if($operacion != 'Modificar'){

    $sql = "SELECT * FROM movimientobodega WHERE movimientobodega_id = $idMovimientoBodega";
	$resultados = $base8->GetRow($sql);
	

	$contenido.='<br>
				<table class="table table-bordered table-striped">
				<tr height="25">
					<td width="25%" align="center">Folio: </td>
					<td width="25%" align="center"><input type="text" id="folio" value ="'.$resultados['movimientobodega_foliodoc'].'" disabled="disabled"></td>
					<td width="25%" align="center">Fecha: </td>
					<td width="25%" align="center"><input name="start_date" id="start_date" value ="'.$resultados['movimientobodega_fecha'].'" onkeydown="return false" disabled="disabled" /></td>
				</tr> 
				</table>

				<form name="form1" method="post" action="?go=editarMovimientoBodegaMatPar" >
				<table class="table table-bordered table-striped">';
				
	$contenido.='<tr height="25">
					<th width="10%" style="text-align: center">Codigo</th>
					<th width="30%" style="text-align: center">Descripcion</th>
					<th width="10%" style="text-align: center">Cantidad</th>
					<th width="10%" style="text-align: center">U.M.</th>
					<th width="10%" style="text-align: center">P.Unitario</th>
					<th width="30%" style="text-align: center">Partida</th>
				</tr> ';
				
	$sql= " SELECT 
			  ".$prefijo."LOGABA.recurso.recurso_nombre,
			  ".$prefijo."LOGABA.recurso.recurso_id,
			  ".$prefijo."LOGABA.recursoumedida.recursoumedida_factor,
			  ".$prefijo."LOGABA.umedida.umedida_corto,
			  movimientobodegadetalle.movimientobodegadetalle_cantidad,
			  movimientobodegadetalle.movimientobodegadetalle_punitario,
			  movimientobodegadetalle.partida_id,
			  movimientobodegadetalle.movimientobodegadetalle_id,
			  tipomovimiento.tipomovimiento_es,
  			  movimientobodega.ordencompra_id,
			  movimientobodegadetalle.umedida_id,
			  movimientobodegadetalle.umedida_idbase, 
			  movimientobodega.movimientobodega_fecha
			FROM
			  ".$prefijo."LOGABA.recurso
			  INNER JOIN movimientobodegadetalle ON (".$prefijo."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
			  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
			  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
			  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.recursoumedida.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
			  INNER JOIN `movimientobodega` ON (movimientobodegadetalle.movimientobodega_id = `movimientobodega`.movimientobodega_id)
			  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
			WHERE
			  movimientobodegadetalle.movimientobodega_id = $idMovimientoBodega";
	$results = $base8->GetArray($sql);		
	$x=1;
	$y=1;
	
	$sql="	SELECT p.partida_nombre AS nom, pp.presupuestopartida_id as id ,
	
	                  (SELECT 
				           ".$prefijo."LOGOBR.avance.avance_porcentaje
				       FROM
				           ".$prefijo."LOGOBR.avance
				       WHERE
				           ".$prefijo."LOGOBR.avance.presupuestopartida_id =  pp.presupuestopartida_id
				       ORDER BY
				           ".$prefijo."LOGOBR.avance.avance_id DESC
				       LIMIT 1) as avance,
				
				        DATEDIFF('$fechaActual',(SELECT 
				  	       ".$prefijo."LOGOBR.avance.avance_fecha
					    FROM
				  			".$prefijo."LOGOBR.avance
						WHERE
				  			".$prefijo."LOGOBR.avance.presupuestopartida_id = pp.presupuestopartida_id
						ORDER BY
				  			".$prefijo."LOGOBR.avance.avance_id DESC
						LIMIT 1)) AS fecha
	
	
						FROM presupuestopartida AS pp 
						JOIN partida AS p ON pp.partida_id = p.partida_codigo
						JOIN presupuesto AS pr ON pp.presupuesto_id = pr.presupuesto_id
						WHERE pr.proyecto_codigo = $idProyecto  
						AND presupuesto_version = (SELECT
						MAX(presupuesto_version) FROM presupuesto  WHERE
						proyecto_codigo = $idProyecto)
						
						
						HAVING (avance < 100) OR (avance IS NULL) OR (fecha <= 30)	
						
						
						ORDER BY p.partida_nombre";
	$partidas=$base4->GetArray($sql);
	
	/***************************/
	
	foreach($results as $result){
	
		if($result['partida_id'] > 0){
			
						$combo.$x='<select name="partida'.$y.'">';
				foreach($partidas as $partida){
				        if($result['partida_id'] == $partida['id']){ $seleccion = 'selected="selected"'; } else { $seleccion=''; }
						$combo.$x.='	<option value="'.$partida['id'].'" '.$seleccion.'>'.$partida['nom'].'</option>';
				}
						$combo.$x.='</select>';	
		}
		
			if($result['tipomovimiento_es'] == 'E'){
			
				$sql = "SELECT 
						  SUM(detallecotizacion.detallecotizacion_cantidad) AS cantidad
						FROM
						  detalleordencompra
						  INNER JOIN ordencompra ON (detalleordencompra.ordencompra_id = ordencompra.ordencompra_id)
						  INNER JOIN detallecotizacion ON (detalleordencompra.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
						WHERE
						  detallecotizacion.material_id = ".$result['recurso_id']." AND 
						  detallecotizacion.umedida_id = ".$result['umedida_id']." AND 
						  ordencompra.ordencompra_id = ".$result['ordencompra_id']."
						GROUP BY
						  detallecotizacion.material_id";
			   $cantidadOC=$base2->GetOne($sql);
			  
			  
			   $sql = " SELECT 
						  SUM(movimientobodegadetalle.movimientobodegadetalle_cantidad) AS cantidad
						FROM
						  ".$prefijo."LOGABA.recurso
						  INNER JOIN movimientobodegadetalle ON (".$prefijo."LOGABA.recurso.recurso_id = movimientobodegadetalle.recurso_id)
						  INNER JOIN ".$prefijo."LOGABA.recursoumedida ON (movimientobodegadetalle.recurso_id = ".$prefijo."LOGABA.recursoumedida.recurso_id)
						  AND (movimientobodegadetalle.umedida_id = ".$prefijo."LOGABA.recursoumedida.umedida_id)
						  INNER JOIN ".$prefijo."LOGABA.umedida ON (".$prefijo."LOGABA.recursoumedida.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
						  INNER JOIN `movimientobodega` ON (movimientobodegadetalle.movimientobodega_id = `movimientobodega`.movimientobodega_id)
						  INNER JOIN `tipomovimiento` ON (`movimientobodega`.tipomovimiento_id = `tipomovimiento`.tipomovimiento_id)
						WHERE
						  movimientobodegadetalle.recurso_id = ".$result['recurso_id']." AND 
						  movimientobodegadetalle.umedida_id = ".$result['umedida_id']." AND 
						  `movimientobodega`.ordencompra_id = ".$result['ordencompra_id']." AND  
						  movimientobodegadetalle.movimientobodegadetalle_id != ".$result['movimientobodegadetalle_id'];
			  $cantidadIng=$base8->GetOne($sql);
			  
			  $cantidadMax = $cantidadOC - $cantidadIng;
			
			}
			
				
			$contenido.='<tr >
							<td style="text-align: center">'.$result['recurso_id'].'</td>
							<td style="text-align: left">'.$result['recurso_nombre'].'</td>
							<td style="text-align: right">'.$result['movimientobodegadetalle_cantidad'].'
											  <input type="hidden" id="'.$y.'folio" name="'.$y.'folio" value ="'.$result['movimientobodegadetalle_cantidad'].'" size="9"  onBlur="validarCantidadesMovimBodega('.$y.','.$result['movimientobodegadetalle_id'].',\''.$result['tipomovimiento_es'].'\')" onKeypress="solo_numeros()">
											  <input type="hidden" id="'.$y.'folio2" name="'.$y.'folio2" value ="'.$cantidadMax.'" size="9">
											  <input type="hidden" id="'.$y.'folio3" name="'.$y.'folio3" value ="'.$result['movimientobodegadetalle_cantidad'].'" size="9">
											  <input type="hidden" id="'.$y.'detalleMovBod" name="'.$y.'detalleMovBod" value ="'.$result['movimientobodegadetalle_id'].'" size="9"></td>
							<td style="text-align: center">'.$result['umedida_corto'].'</td>
							<td style="text-align: right">$ '.formatoNumero($result['movimientobodegadetalle_punitario']).'</td>
							<td style="text-align: center">'.$combo.$x.'</td>
						</tr> ';
			$x++;
			$y++;
	}	
			$y--;	 
	$contenido.='
				 <tr >
					 <td style="text-align: center" colspan="6">
					                                 <button class="btn btn-primary" type="submit"><i class="icon-ok icon-white"></i> Modificar</button>
			    									<input name="operacion" type="hidden" value="Modificar" />
			    									<input type="hidden" id="filas" name="filas" value ="'.$y.'" size="9">
					                                <input type="hidden" id="idMovimientoBod" name="idMovimientoBod" value ="'.$idMovimientoBodega.'" size="9">
					 </td>
				 </tr>
				 </table>
				 </form>';

     }
     else{
	 $contenido.='
				<center><br><br><br><br><br><br><br>
				<div class="alert alert-info">
				    Modificacion Exitosa
				</div>';
	 
	 }






?>