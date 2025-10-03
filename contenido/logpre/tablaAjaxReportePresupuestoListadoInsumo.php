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
     
     session_start();
	 $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];     

     $hora=date('H:m:s');
     $fecha=date('d/m/Y');

     $sql="SELECT presupuesto_id FROM presupuesto WHERE proyecto_codigo = $idProyecto AND presupuesto_version = $vers";
  	 $idPresupuesto= $base4->GetOne($sql);
  	 $sql="SELECT proyecto_nombre, proyecto_direccionobra FROM proyecto WHERE proyecto_codigo = $idProyecto";
  	 $nombrePresupuesto= $base6->GetRow($sql);
  	 
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";

	 $sql="SELECT clase_id, clase_nombre FROM clase";
	 $clases= $base2->GetArray($sql);	 
?>
<br>
<p>Listado de Insumos</p>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="6"><a href="reportePresupustoListadoInsumoPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$vers?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" /></a></td>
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

<?     


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
 	 $sql="DELETE FROM reporteTemp WHERE usuario_id = '$nombreUsuario'";
 	 $base4->Execute($sql);
 	 
 	 foreach($clases as $clase)
 	 {
 	 $totaLClase=0;
 	 $precioFinalToCla=0;

		if($clase['clase_id'] != 4){ 
	$sql=" SELECT pr.presupuestorecursos_id AS presupuestorecursos_id, pr.recurso_id, 
			pr.recurso_precio, pr.presupuestorecursos_recursocantidad, r.recurso_nombre, 
			u.umedida_corto, c.clase_nombre, c.clase_id 
			FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr 
			JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id 						
			UNION
			SELECT pr.presupuestorecursos_id2 AS presupuestorecursos_id, pr.recurso_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, 
	 	    r.recurso_nombre, u.umedida_corto, c.clase_nombre, c.clase_id  
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr
	 	    JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id  
			UNION
			SELECT pr.presupuestorecursos_id3 AS presupuestorecursos_id, pr.recurso_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, 
	 	    r.recurso_nombre, u.umedida_corto, c.clase_nombre, c.clase_id  
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr
	 	    JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
			JOIN ".$prefijo."LOGABA.umedida AS u ON rm.umedida_id = u.umedida_id 
			JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id 
			JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id 
			WHERE pr.presupuesto_id = '$idPresupuesto' AND pr.recurso_id >= 100000 
			AND c.clase_id = '".$clase['clase_id']."' GROUP BY pr.recurso_id ";
	 $resul=$base4->Execute($sql);
	 $cuentaPrecioRec=$resul->RecordCount();
	 $results= $base4->GetArray($sql);
 	 //print $sql;
		     foreach($results AS $result)
		     {	
		     $cantidadTo=0;
		     $precioFinalTo=0;
		     
		     $total = $result['presupuestorecursos_recursocantidad'] * $result['recurso_precio'];
		

			 if ($color == $color1) $color = $color2; 
		     else $color = $color1;
		     $totaLClase=$totaLClase+$total;
		     $totaLPresu=$totaLPresu+$total;    
		     
		     ////////////////////////////////////PARTIDAS////////////////////////////////
		     
		      $sql="SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r.presupuestorecursos_recursocantidad,
		      	   r.recurso_precio 
		     	   FROM ".$prefijo."LOGPRE.partida AS pa 
		     	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		     	   WHERE r.recurso_id = '".$result['recurso_id']."' AND r.presupuesto_id = '$idPresupuesto' 
				   UNION 
				   SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON r.presupuestorecursos_id = r2.recurso_idpadre 
				   WHERE r2.recurso_id = '".$result['recurso_id']."' AND r.presupuesto_id = '$idPresupuesto' 
 				   UNION SELECT pa.* , u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r ON p.presupuestopartida_id = r.partida_codigo
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos3 AS r2 ON r.presupuestorecursos_id2 = r2.recurso_idpadre
				   WHERE r2.recurso_id = '".$result['recurso_id']."'  AND r.presupuesto_id = '$idPresupuesto'
		     	   ";
	 		 $results2= $base4->GetArray($sql);
		     //print $sql;
		     
		     foreach ($results2 as $result2) {
		     	$cantid = $result2['presupuestopartida_partidacantidad'] * $result2['presupuestorecursos_recursocantidad'];
			    $precioFinal = $cantid * $result['recurso_precio'];
		     	
		     	$cantidadTo=$cantidadTo+$cantid;
		     	$precioFinalTo=$precioFinalTo+$precioFinal;
		     }		     
		     
		     ///////////////////////////////////////////////////////////////////////////////////////
		     
		     $sql="SELECT COUNT(item) FROM reporteTemp WHERE item = '".$result['recurso_id']."' AND usuario_id = '$nombreUsuario'";
		 	 $cantidad=$base4->GetOne($sql);
		 	 if($cantidad == 0){
		 	 	$total = $cantidadTo * $result['recurso_precio'];
			     $sql="INSERT INTO reporteTemp(item, descripcion, um, cantidad, punitario, total, clase_id, usuario_id) 
			     						VALUES('".$result['recurso_id']."', '".$result['recurso_nombre']."', '".$result['umedida_corto']."', '$cantidadTo', '".$result['recurso_precio']."', '$total', '".$clase['clase_id']."', '$nombreUsuario')";
			     $base4->Execute($sql);
			     //print $sql;
		 	 }					 
		     
		     ///////////////////////////////////////////////////////////////////////////////////////
		    
		     $precioFinalToCla=$precioFinalToCla+$precioFinalTo;
		     }		     
		     
		    $precioFinalToCla3=$precioFinalToCla3+$precioFinalToCla;
		}     
		if($clase['clase_id'] == 4){
			$sql="SELECT pr.presupuestorecursos_id AS presupuestorecursos_id, pr.cargo_id, 
	 	    pr.recurso_precio, pr.presupuestorecursos_recursocantidad, c.cargos_nombre 
	 	    FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
	 	    JOIN ".$prefijo."remuneracion.cargos AS c ON pr.cargo_id = c.cargos_codigo 
	 	    WHERE pr.presupuesto_id = '$idPresupuesto' GROUP BY pr.cargo_id";
	 		$results2= $base4->GetArray($sql);
	 		
		foreach($results2 AS $result)
		     {	
		     $cantidadTo2=0;	
		     $precioFinalTo2=0;
		 
			 if ($color == $color1) $color = $color2; 
		     else $color = $color1;
		     $totaLClase=$totaLClase+$total;
		     $totaLPresu=$totaLPresu+$total;
		     
		     ////////////////////////////////////PARTIDAS////////////////////////////////
		     
		      $sql="SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r.presupuestorecursos_recursocantidad,
		      	   r.recurso_precio 
		     	   FROM ".$prefijo."LOGPRE.partida AS pa 
		     	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
		     	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		     	   WHERE r.cargo_id = '".$result['cargo_id']."' AND r.presupuesto_id = '$idPresupuesto' 
				   UNION 
				   SELECT pa.*, u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON r.presupuestorecursos_id = r2.recurso_idpadre 
				   WHERE r2.cargo_id = '".$result['cargo_id']."' AND r.presupuesto_id = '$idPresupuesto' 
 				   UNION SELECT pa.* , u.*, p.presupuestopartida_partidacantidad, r2.presupuestorecursos_recursocantidad,
		      	   r2.recurso_precio 
				   FROM ".$prefijo."LOGPRE.partida AS pa
				   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id
				   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r ON p.presupuestopartida_id = r.partida_codigo
				   JOIN ".$prefijo."LOGPRE.presupuestorecursos3 AS r2 ON r.presupuestorecursos_id2 = r2.recurso_idpadre
				   WHERE r2.cargo_id = '".$result['cargo_id']."'  AND r.presupuesto_id = '$idPresupuesto'
		     	   ";
	 		 $results3= $base4->GetArray($sql);
		     //print $sql;
		     foreach ($results3 as $result3) {
		     	$cantid2 = $result3['presupuestopartida_partidacantidad'] * $result3['presupuestorecursos_recursocantidad'];
			    $precioFinal2 = $cantid2 * $result['recurso_precio'];
		     	
		     	$cantidadTo2=$cantidadTo2+$cantid2;
		     	$precioFinalTo2=$precioFinalTo2+$precioFinal2;
		     }		
		     
		     ///////////////////////////////////////////////////////////////////////////////////////
		     
		     $sql="SELECT COUNT(item) FROM reporteTemp WHERE item = '".$result['cargo_id']."' AND usuario_id = '$nombreUsuario'";
		 	 $cantidad=$base4->GetOne($sql);
		 	 if($cantidad == 0){
		 	 	 $total = $cantidadTo2 * $result['recurso_precio'];
			     $sql="INSERT INTO reporteTemp(item, descripcion, um, cantidad, punitario, total, clase_id, usuario_id) 
			     						VALUES('".$result['cargo_id']."', '".$result['cargos_nombre']."', 'DIA', '$cantidadTo2', '".$result['recurso_precio']."', '$total', '".$clase['clase_id']."', '$nombreUsuario')";
			     $base4->Execute($sql);
			     //print $sql;
		 	 }			
		     
		     
		     $precioFinalToCla2=$precioFinalToCla2+$precioFinalTo2;
		     }		     
		     $precioF =$precioFinalToCla2 * 0.35;
		     $precioFinalToCla2 = $precioFinalToCla2 + $precioF;
		   

		     }
			
	
 	 }	     
 	 $totaLPresu=$precioFinalToCla3+$precioFinalToCla2;
 	 
?>   
<table class="table table-bordered table-striped">	
    <tr>
	  		<th width="10%" style="text-align: center">ITEM</th>
	  		<th width="35%" style="text-align: center">DESCRIPCION</th>
			<th width="10%" style="text-align: center">UM</th>
			<th width="15%" style="text-align: center">CANTIDAD</th>
			<th width="15%" style="text-align: center">P. UNITARIO $</th>
			<th width="15%" style="text-align: center">TOTAL</th>
	</tr>
<?php 
	foreach($clases as $clase)
 	 {
	$cantidadZ = 0; 
	$totalZ = 0;
	$sql="SELECT * FROM reporteTemp WHERE usuario_id = '$nombreUsuario' AND clase_id = '".$clase['clase_id']."' ORDER BY descripcion";
	$results2=$base4->GetArray($sql);	
    //print $sql;
		foreach($results2 AS $result){
?>		

			<tr>
			  		<td style="text-align: center"><?=$result['item']?></td>
			  		<td style="text-align: left"><?=$result['descripcion']?></td>
					<td style="text-align: center"><?=$result['um']?></td>
					<td style="text-align: right"><?=formatoNumero2($result['cantidad'],5)?></td>
					<td style="text-align: right"><?=formatoNumero2($result['punitario'],0)?></td>
					<td style="text-align: right"><?=formatoNumero2($result['total'],0)?></td>
			</tr>
		
<?php 	
		$cantidadZ= $cantidadZ + $result['cantidad'];
		$totalZ= $totalZ + $result['total'];
		if($result['clase_id'] == 4){ $totalMO= $totalMO + $result['total']; }
		
		}
		if($result['clase_id'] == 4){ $totalMO = $totalMO * 0.35; $totalZ = $totalMO + $totalZ; }
		?>
		
			<tr>
			  		<th ></th>
			  		<th style="text-align: left">TOTAL <?=$clase['clase_nombre']?></th>
					<th ></th>
					<th ></th>
					<th style="text-align: center">$</th>
					<th style="text-align: right"><?=formatoNumero2($totalZ,0)?></th>
			</tr>
		
		<?php 
		
	}

?>	
			<tr height="25">
			  		<th></th>
			  		<th style="text-align: left">TOTAL</th>
					<th ></th>
					<th ></th>
					<th style="text-align: center">$</th>
					<th style="text-align: right"><?=formatoNumero2($totaLPresu,0)?></th>
			</tr>
</table>	
<?
}
?>
