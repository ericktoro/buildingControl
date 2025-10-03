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
  	 
	 $sql="SELECT presupuesto_uf, date_format(presupuesto_fecha,'%d/%m/%Y') AS presupuesto_fecha FROM presupuesto WHERE presupuesto_id = '$idPresupuesto'";
	 $press= $base4->GetRow($sql);
	 $imagenPdf=IMAGENES_DIR."pdf.png";

	 $sql="SELECT clase_id, clase_nombre FROM clase";
	 $clases= $base2->GetArray($sql);	 
	 
	 $sql="SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, p.presupuestopartida_partidacantidad, 
	 	   r.presupuestorecursos_recursocantidad, r.recurso_precio
	   	   FROM ".$prefijo."LOGPRE.partida AS pa 
	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
	   	   JOIN ".$prefijo."LOGPRE.presupuestopartida AS p ON pa.partida_codigo = p.partida_id 
	   	   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r ON p.presupuestopartida_id = r.partida_codigo 
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r.presupuesto_id = pres.presupuesto_id
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers' GROUP BY pa.partida_codigo 
		   
		   UNION 
		   SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, 
		   r2.presupuestorecursos_partidacantidad AS presupuestopartida_partidacantidad, 
		   r2.presupuestorecursos_recursocantidad, r2.recurso_precio
		   FROM ".$prefijo."LOGPRE.partida AS pa 
		   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		   JOIN ".$prefijo."LOGPRE.presupuestorecursos AS r2 ON pa.partida_codigo = r2.recurso_id
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r2.presupuesto_id = pres.presupuesto_id 
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers'  GROUP BY pa.partida_codigo 
		   
 		   UNION 
		   SELECT pa.partida_codigo, pa.partida_nombre, u.umedida_corto, 
		   r2.presupuestorecursos_partidacantidad AS presupuestopartida_partidacantidad, 
		   r2.presupuestorecursos_recursocantidad, r2.recurso_precio 
		   FROM ".$prefijo."LOGPRE.partida AS pa 
		   JOIN ".$prefijo."LOGABA.umedida AS u ON pa.umedida_codigo = u.umedida_id 
		   JOIN ".$prefijo."LOGPRE.presupuestorecursos2 AS r2 ON pa.partida_codigo = r2.recurso_id
		   JOIN ".$prefijo."LOGPRE.presupuesto AS pres ON r2.presupuesto_id = pres.presupuesto_id
	   	   WHERE pres.presupuesto_id = '$idPresupuesto' AND pres.presupuesto_version = '$vers' GROUP BY pa.partida_codigo
	   	   ";
	$results= $base4->GetArray($sql);

	 $sql="SELECT clase_id, clase_nombre FROM clase";
	 $clases= $base2->GetArray($sql);
?>
<br><fieldset>
<legend>LISTADO DE INSUMOS</legend>
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="right" colspan="6"><a href="reportePresupustoPrecioUnitarioPdf.php?idProyecto=<?=$idProyecto?>&vers=<?=$vers?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="35" height="35" /></a></td>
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
<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">	
    
<?     


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $X=1;
	 
	 $n=0;
	 foreach($results as $result){
	 
	 					 $totales[$n] = array( 'partida_nombre'=> $result['partida_nombre'],
			         	 					   'partida_codigo'=> $result['partida_codigo'],
               							   	   'umedida_corto'=> $result['umedida_corto'],
               							   	   'presupuestopartida_partidacantidad'=> $result['presupuestopartida_partidacantidad']		         	 					   
            						   		 );
         $n++;   						   	
	 
	 }
	 
	 sort($totales);
 	 
 	 foreach($totales as $result)
 	 {
 	 $totaLClase=0;
 	 $precioFinalToCla=0;
 	 $cantidadToCla=0;
 	 ?>		
	 	<tr bgcolor="<?=$color1;?>" height="25">
	  		<th width="10%" align="left"><b>1.<?=$X;?></b></th>
	  		<th width="25%" align="left"><b><?=$result['partida_nombre'];?></b></th>
			<th width="5%" align="center"><b><?=$result['umedida_corto'];?></b></th>
			<th width="10%" align="center"><b><?=formatoNumero2($result['presupuestopartida_partidacantidad'],2);?></b></th>
			<th width="15%" align="center"></th>
			<th width="15%" align="center"></th>
			<th width="10%" align="center"></th>
			<th width="10%" align="center"></th>
		 </tr>	
		 <tr bgcolor="<?=$color2;?>" height="25">
	  		<th align="left">CODIGO</th>
	  		<th align="left">RESUMEN</th>
			<th align="center">UM</th>
			<th align="left">REND.</th>
			<th align="center">CANTIDAD TOTAL</th>
			<th align="center">P. UNITARIO ($)</th>
			<th align="center">TOTAL ($)</th>
			<th align="center">V. TOTAL ($)</th>
		 </tr>
		 
		<?			
		$sql="SELECT presupuestopartida_id FROM presupuestopartida 
		WHERE partida_id = '".$result['partida_codigo']."' AND presupuesto_id = '$idPresupuesto'";
		$idPartida=$base4->GetOne($sql);
		
		foreach($clases as $clase){
			$precioFinal=0;
			$precioFinalTo=0;
			$cantidadTo=0;
		?>
		<tr height="25">
	  		<td class="sized1" align="left"><b><?= $clase['clase_nombre'];?></b></td>
	  		<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
			<td class="sized1" align="center"></td>
		 </tr>
		<?php
			if($clase['clase_id'] != 4){
			$sql="SELECT pr.*, r.recurso_nombre, um.umedida_corto 
				  FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
				  JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id
				  JOIN ".$prefijo."LOGABA.recursoumedida AS rum ON r.recurso_id = rum.recurso_id
				  JOIN ".$prefijo."LOGABA.umedida AS um ON rum.umedida_id = um.umedida_id
				  JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id
				  JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id
				  WHERE pr.partida_codigo = '$idPartida' AND c.clase_id = '".$clase['clase_id']."' AND 
  				  rum.recursoumedida_tipo = 'P'";
			$results2=$base4->GetArray($sql);
			//print $sql;
			}
			if($clase['clase_id'] == 4){
			$sql="SELECT pr.*, r.recurso_nombre, um.umedida_corto 
				  FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
				  JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id
				  JOIN ".$prefijo."LOGABA.recursoumedida AS rum ON r.recurso_id = rum.recurso_id
				  JOIN ".$prefijo."LOGABA.umedida AS um ON rum.umedida_id = um.umedida_id
				  JOIN ".$prefijo."LOGABA.familia AS f ON r.familia_id = f.familia_id
				  JOIN ".$prefijo."LOGABA.clase AS c ON f.clase_id = c.clase_id
				  WHERE pr.partida_codigo = '$idPartidas' AND c.clase_id = '".$clase['clase_id']."' AND 
  				  rum.recursoumedida_tipo = 'P'";
			$results2=$base4->GetArray($sql);
			
		     }
		     foreach ($results2 as $result2) {
		     	
		     	$cantid = $result['presupuestopartida_partidacantidad'] * $result2['presupuestorecursos_recursocantidad'];
			    $precioFinal = $cantid * $result2['recurso_precio'];				
		     	?>				
			 	<tr height="25">
			       <td class="sized1" align="left"></td>
				   <td class="sized1" align="left"><?=$result2['recurso_nombre']; ?></td>
				   <td class="total" align="center"><?=$result2['umedida_corto']; ?></td>
			 	   <td class="total" align="right"><?=$result2['presupuestorecursos_recursocantidad']; ?></td>
			 	   <td class="total" align="right"><?=formatoNumero2($cantid,2); ?></td>
			 	   <td class="total" align="right"><?=formatoNumero2($result2['recurso_precio'],2); ?></td> 
			 	   <td class="total" align="right"><?=formatoNumero2($cantid,2); ?></td> 
			 	   <td class="total"align="right"><?=formatoNumero2($precioFinal,2); ?></td> 
			 	</tr>
				<? 
		     	$cantidadTo=$cantidadTo+$cantid;
		     	$precioFinalTo=$precioFinalTo+$precioFinal;

		     }		     
		     
		     ////////////////////////////////////////////////////////////////////////////
		     
		     ?>
			
		 	<tr height="25">
		       <td class="sized1" align="left"></td>
			   <td class="sized1" align="right"><b>TOTAL <?=$clase['clase_nombre']; ?></b></td>
			   <td class="sized1" align="center"></td>
		 	   <td class="sized1" align="right"></td>
		 	   <td class="sized1" align="right"></td>
		 	   <td class="sized1" align="right"></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($cantidadTo,2); ?></b></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($precioFinalTo,2); ?></td> 
		 	</tr>
			<? 
			 $cantidadToCla=$cantidadToCla+$cantidadTo;
		     $precioFinalToCla=$precioFinalToCla+$precioFinalTo;
		     }	///fin clase
		        $X++;
		      
		    ?>
		    <tr height="25">
		       <td class="sized1" align="left"></td>
			   <td class="sized1" align="right"><B>PRECIO UNITARIO</B></td>
			   <td class="sized1" align="center"></td>
		 	   <td class="sized1" align="right"></td>
		 	   <td class="sized1" align="right"><b></b></td>
		 	   <td class="sized1" align="right"></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($cantidadToCla,2); ?></b></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($precioFinalToCla,2); ?></b></td> 
		 	</tr>
		    <tr height="25">
		       <td class="sized1" align="left"></td>
			   <td class="sized1" align="right"><B>TOTAL PARTIDA</B></td>
			   <td class="sized1" align="center"></td>
		 	   <td class="sized1" align="right"></td>
		 	   <td class="sized1" align="right"><b></b></td>
		 	   <td class="sized1" align="right"></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($precioFinalToCla,2); ?></b></td> 
		 	   <td class="total" align="right"><b><?=formatoNumero2($precioFinalToCla,2); ?></b></td> 
		 	</tr>
		    <?php 
		     $precioFinalToCla3=$precioFinalToCla3+$precioFinalToCla;
 	 		}
	
?>   
</table>	
</fieldset>
<?
}
?>
