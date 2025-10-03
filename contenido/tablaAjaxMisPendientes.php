<?PHP
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{

     if (isset($_REQUEST['idProyecto']))
     {
          $idProyecto = $_REQUEST['idProyecto'];
     }
     $fecha=date('Y-m-d');
     session_start();
     $nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 $sql = "SELECT perfil_codigo FROM acceso WHERE usuario_codigo = '$nombreUsuario' AND sistema_codigo = '14'";
	 $perfilCodigo=$base->GetOne($sql);
	 
	  $sql="SELECT 
			  `remuneracion`.`empresa`.empresa_gerente
			FROM
			  `GESPRO`.`proyecto`
			  INNER JOIN `remuneracion`.`empresa` ON (`GESPRO`.`proyecto`.empresa_codigo = `remuneracion`.`empresa`.empresa_codigo)
			WHERE
			  `GESPRO`.`proyecto`.proyecto_codigo = $idProyecto";
	 $gerenteConstr=$base->GetOne($sql);
?>	 
	<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">  
		<tr height="25px">
		<td width="33%" valign="top">   
<?PHP
   $x=0;
     
	 //////////////////////////////////// VISAR SOLICITUD MATERIAL /////////////////////////////////////

	$sql="SELECT proyecto_profesional FROM proyecto WHERE proyecto_profesional = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$profesional=$base6->GetOne($sql);
	
	$sql="SELECT proyecto_supervisor  FROM proyecto WHERE proyecto_supervisor = '$nombreUsuario' AND proyecto_codigo = '$idProyecto'";
	$supervisor=$base6->GetOne($sql);
	
	$sql="SELECT s.*, date_format(s.solicitudmaterial_fechaingreso,'%d-%m-%Y') AS solicitudmaterial_fechaingreso, p.partida_nombre 
		  FROM LOGOBR.solicitudmaterial AS s 
		  JOIN LOGPRE.presupuestopartida AS pp ON s.partida_id = pp.presupuestopartida_id 
		  JOIN LOGPRE.partida AS p ON pp.partida_id = p.partida_codigo 
		  WHERE s.obra_id = '$idProyecto'";
	$resultado= $base8->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base8->GetArray($sql);
    //if($cuenta_registros > 0){
	$solicMaterial = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>Solicitudes de Materiales</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">N° Solicitud</th>
	        	<th width="30%">Fecha Solicitud</th>
				<th width="30%">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {	
     $sql=" SELECT 
			  MAX(tipovisacion_id) AS tipovisacion_id,
			  solicitudmaterialvisacion.solicitudmaterialvisacion_fecha AS solicitudmaterialvisacion_fecha2,
			  DATEDIFF('$fecha',solicitudmaterialvisacion.solicitudmaterialvisacion_fecha) AS diferencia
			FROM
			  solicitudmaterialvisacion
			WHERE
			  solicitudmaterialvisacion.solicitudmaterial_id = '".$result['solicitudmaterial_id']."'";
	 $estado= $base8->GetRow($sql);
	// print $sql;
	 list($pro1,$pro2,$pro3) = explode(";",$profesional);
	 list($sup1,$sup2,$sup3) = explode(";",$supervisor);
	 
	if((($pro1 == $nombreUsuario || $pro2 == $nombreUsuario || $pro3 == $nombreUsuario) && $estado['tipovisacion_id'] == 1) || 
	(($sup1 == $nombreUsuario || $sup2 == $nombreUsuario || $sup3 == $nombreUsuario) && $estado['tipovisacion_id'] == 2)){				
	
	$solicMaterial++;
	
	?><tr height="25px">
	        <td class="total"><?=$result['solicitudmaterial_id']?></td>
	        <td class="total"><?=$result['solicitudmaterial_fechaingreso']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr><?
 
	}
	}
    ?><tr height="25px">
	        <th colspan="2">Cantidad de Solicitudes: <?=$solicMaterial?></th>
			<th ><? if($solicMaterial > 0){ ?><a href="?go=visarSolicitudObra" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
	  </td>
	  <?
   // }
?>







<td width="33%" valign="top">



<?

////////////////////////////////////////////////////VISAR SUBCONTRATO////////////////////////////////////////////////////	
    
	 $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 0 ";
     if($perfilCodigo == 200){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 1 "; }
	 if($perfilCodigo == 60){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 2 "; }
	 if($perfilCodigo == 50){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 3 "; }
	 if($perfilCodigo == 150){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 3 "; }
	 if($perfilCodigo == 120){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 4 "; }
	 if($perfilCodigo == 80){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 6 "; }
	 if($perfilCodigo == 150 && $gerenteConstr == $nombreUsuario){ $query=" AND LOGOBR.subcontratoF.subcontrato_estado = 5 "; }
  // print $perfilCodigo;
$sql=" SELECT 
		  LOGOBR.subcontratoF.subcontrato_id,
		  LOGOBR.subcontratoF.subcontrato_nombre,		  
		  date_format(LOGOBR.subcontratoF.subcontrato_fecha,'%d-%m-%Y') AS subcontrato_fecha,
		  DATEDIFF('$fecha',LOGOBR.subcontratoF.subcontrato_fecha) AS diferencia
		FROM
		  LOGOBR.subcontratoF
		WHERE
		  LOGOBR.subcontratoF.proyecto_id = $idProyecto $query";
$results=$base6->GetArray($sql);
//print $sql;

 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>Subcontratos</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">N° Subcon.</th>
	        	<th width="30%">Fecha Solicitud</th>
				<th width="30%">Dias en Asig.</th>
	  		</tr>
	  <?
	 $subcontratos=0; 
     foreach($results as $result) 
     {				
	
	$subcontratos++;
	
	?>
	  <tr height="25px">
	        <td class="total"><?=$result['subcontrato_id']?></td>
	        <td class="total"><?=$result['subcontrato_fecha']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr>
	<?
 
	}

    ?><tr height="25px">
	        <th colspan="2">Cantidad de Subcontratos: <?=$subcontratos?></th>
			<th ><? if($subcontratos > 0){ ?><a href="?go=visarSubContrato" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
	  </td>




<td width="33%" valign="top">



<?

////////////////////////////////////////////////////VISAR ESTADO DE PAGO////////////////////////////////////////////////////	

     $query=" AND estadopagoF.estadopago_estado = 0 ";
     if($perfilCodigo == 120){ $query=" AND estadopagoF.estadopago_estado = 1 "; }
	 if($perfilCodigo == 60){ $query=" AND estadopagoF.estadopago_estado = 2 "; }
	 if($perfilCodigo == 50){ $query=" AND estadopagoF.estadopago_estado = 3 "; }
	 if($perfilCodigo == 150){ $query=" AND estadopagoF.estadopago_estado = 3 "; }
	 if($perfilCodigo == 200){ $query=" AND estadopagoF.estadopago_estado = 4 "; }
	 if($perfilCodigo == 80){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
	 if($perfilCodigo == 10){ $query=" AND estadopagoF.estadopago_estado = 6 "; }
	 if($perfilCodigo == 150 && $gerenteConstr == $nombreUsuario){ $query=" AND estadopagoF.estadopago_estado = 5 "; }
   
$sql=" SELECT 
			  SUM(estadopagoF.estadopago_valor) AS valor,
			  SUM(estadopagoF.estadopago_porcentaje) / COUNT(estadopagoF_id) AS porcentaje,
			  estadopagoF.estadopago_transaccion,
			  DATE_FORMAT(estadopagoF.estadopago_fecha,'%d-%m-%Y') as estadopago_fecha,
			  subcontratodetalle.subcontrato_id,
			  subcontratoF.subcontrato_nombre,
			  subcontratoF.proveedor_id,
			  `logistica`.`proveedor`.proveedor_nombre,
			  estadopagoF.estadopago_estado
			FROM
			  subcontratodetalle
			  INNER JOIN estadopagoF ON (subcontratodetalle.subcontratodetalle_id = estadopagoF.subcontratodetalle_id)
			  INNER JOIN subcontratoF ON (subcontratodetalle.subcontrato_id = subcontratoF.subcontrato_id)
			  INNER JOIN `logistica`.`proveedor` ON (subcontratoF.proveedor_id = `logistica`.`proveedor`.proveedor_id)
			WHERE
			   subcontratoF.proyecto_id = $idProyecto $query 
		    GROUP BY
  			  estadopagoF.estadopago_transaccion";
$results=$base6->GetArray($sql);

//print $sql;

 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>Estados de Pago</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">Folio E.P.</th>
	        	<th width="30%">Fecha</th>
				<th width="30%">Dias en Asig.</th>
	  		</tr>
	  <?	 
	 $estadosdepago=0;
     foreach($results as $result) 
     {	

			
	
	$estadosdepago++;
	
	?><tr height="25px">
	        <td class="total"><?=$result['estadopago_transaccion']?></td>
	        <td class="total"><?=$result['estadopago_fecha']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr><?
 
	}

    ?><tr height="25px">
	        <th colspan="2">Cantidad de Estados de Pago: <?=$estadosdepago?></th>
			<th ><? if($estadosdepago > 0){ ?><a href="?go=visarSubContrato" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
	  </td>
</tr>
<tr height="25px">


<td width="33%" valign="top">   
<?PHP
   $x=0;
     
	 //////////////////////////////////// MIS PROCESOS DE COMPRA /////////////////////////////////////

	$sql="  SELECT DISTINCT 
			  (p.procesocompra_id) AS procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y') AS procesocompra_fecha,
			  (SELECT COUNT(LOGABA.ordencompra.procesocompra_id) AS FIELD_1 FROM LOGABA.ordencompra WHERE LOGABA.ordencompra.procesocompra_id = p.procesocompra_id) AS existe
			FROM
			  LOGABA.procesocompra p
			  INNER JOIN LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
			  INNER JOIN LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
			  INNER JOIN LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			WHERE
			  p.usuario_id = '$nombreUsuario' AND 
			  s.obra_id = '$idProyecto'
			GROUP BY
			  (p.procesocompra_id),
			  date_format(p.procesocompra_fecha, '%d-%m-%Y'),
			  p.procesocompra_id
			HAVING
			  existe = 0
		    ORDER BY procesocompra_id";	  
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
    //if($cuenta_registros > 0){
	$procesoscompra = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>Procesos de Compra</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">N° P.C.</th>
	        	<th width="30%">Fecha</th>
				<th width="30%">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {		
	
	$procesoscompra++;
	
	?><tr height="25px">
	        <td class="total"><?=$result['procesocompra_id']?></td>
	        <td class="total"><?=$result['procesocompra_fecha']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr><?
 

	}
    ?><tr height="25px">
	        <th colspan="2">Cantidad de Procesos de Compra: <?=$procesoscompra?></th>
			<th ><? if($procesoscompra > 0){ ?><a href="?go=misProcesosCompras" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
    </td>
	  <?
   // }
?>


<td width="33%" valign="top">   
<?PHP
   $x=0;
     
	 //////////////////////////////////// VISAR ANALISIS DE PRECIO /////////////////////////////////////
	 
	 if($gerenteConstr == $nombreUsuario){  //gerente construccion = 81
		$visa = 10; $visa2 = 10;
	}
	if($perfilCodigo == 70 || $perfilCodigo == 140) { //encargado abastecimiento = 131 / 172
		$visa = 9; $visa2 = 14;
	}	 

	$sql=" 	SELECT DISTINCT 
			  (p.procesocompra_id) AS procesocompra_id,
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s') AS procesocompra_fecha,
			  (SELECT COUNT(LOGABA.ordencompra.procesocompra_id) AS FIELD_1 FROM LOGABA.ordencompra WHERE LOGABA.ordencompra.procesocompra_id = p.procesocompra_id) AS existe,
			  (SELECT MAX(LOGABA.procesocompravisacion.tipovisacion_id) FROM LOGABA.procesocompravisacion WHERE LOGABA.procesocompravisacion.procesocompra_id = p.procesocompra_id) AS estado
			FROM
			  LOGABA.procesocompra p
			  INNER JOIN LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
			  INNER JOIN LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
			  INNER JOIN LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  INNER JOIN GESPRO.proyecto pr ON (s.obra_id = pr.proyecto_codigo)
			WHERE
			  s.obra_id = '$idProyecto' AND
			  dp.detalleprocesocompra_estado = 0
			GROUP BY
			  (p.procesocompra_id),
			  date_format(p.procesocompra_fecha, '%d-%m-%Y %H:%i:%s')
			HAVING
			  existe = 0
			  AND (estado = $visa OR estado = $visa2) ";	  
	$results=$base2->GetArray($sql);
	//print $sql;
   
 	 $visarAnalisisPrecio=0;

	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>Analisis de Precio</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">N° P.C.</th>
	        	<th width="30%">Fecha</th>
				<th width="30%">Dias en Asig.</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {		
	
	$visarAnalisisPrecio++;
	
	?><tr height="25px">
	        <td class="total"><?=$result['procesocompra_id']?></td>
	        <td class="total"><?=$result['procesocompra_fecha']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr><? 

	}
    ?><tr height="25px">
	        <th colspan="2">Cantidad de Procesos en Analisis: <?=$visarAnalisisPrecio?></th>
			<th ><? if($visarAnalisisPrecio > 0){ ?><a href="?go=analisisDePrecio" onClick="IntroducirCookie(<?=$idProyecto?>)">Ir a Visar</a><? } ?></th>
	  </tr>
	  </table>
	  </fieldset>
    </td>
	  <?
   // }
?>


<td width="33%" valign="top">
</td>
</tr>
</table>

<fieldset>
		  <legend>Alertas !!</legend>
<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">  
		<tr height="25px">
		<td width="33%" valign="top">   
<?PHP
   $x=0;
     
	 //////////////////////////////////// ORDENES DE COMPRA SIN INGRESOS /////////////////////////////////////

	
	$sql="SELECT 
			  ordencompra.ordencompra_id,
			  ordencompra.ordencompra_fecha,
			  DATE_FORMAT(ordencompra.ordencompra_fecha,'%d-%m-%Y') as fecha2
			FROM
			  cotizacion
			  INNER JOIN ordencompra ON (cotizacion.cotizacion_id = ordencompra.cotizacion_id)
			  INNER JOIN detallecotizacion ON (cotizacion.cotizacion_id = detallecotizacion.cotizacion_id)
			  INNER JOIN LOGOBR.detallesolicitudmaterial ON (detallecotizacion.detallesolicitudmaterial_id = LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
			  INNER JOIN LOGOBR.solicitudmaterial ON (LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = LOGOBR.solicitudmaterial.solicitudmaterial_id)
			WHERE
			  LOGOBR.solicitudmaterial.obra_id = $idProyecto
			GROUP BY
			  ordencompra.ordencompra_id ";
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
    //if($cuenta_registros > 0){
	$ordenesCompra = 0;
	 ////////////////////////////////////LISTADO COMPLETO	
	 ?>
	     <fieldset>
		  <legend>O.C. Sin Ingreso a Bodega (+ 30 Dias)</legend><br>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
	 		<tr height="25px">
	        	<th width="30%">N° O.C.</th>
	        	<th width="30%">Fecha Creación</th>
				<th width="30%">Dias sin Ingreso</th>
	  		</tr>
	  <?	 
     foreach($results as $result) 
     {	
	 
     $sql=" SELECT 
			  `LOGOBR`.`movimientobodega`.ordencompra_id,
			  `LOGOBR`.`movimientobodega`.movimientobodega_digitacion
			FROM
			  `LOGOBR`.`movimientobodega`
			WHERE
			  `LOGOBR`.`movimientobodega`.proyecto_id = $idProyecto AND 
			  `LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."'";
	 $resultadox= $base2->Execute($sql);	
	 $cuenta_registrosx=$resultadox->RecordCount();		  
	 $estado= $base2->GetRow($sql);
	 		
	if($cuenta_registrosx == 0){
	$ordenesCompra++;
	
	?><tr height="25px">
	        <td class="total"><?=$result['ordencompra_id']?></td>
	        <td class="total"><?=$result['fecha2']?></td>
			<td class="total"><?=$estado['diferencia']?></td>
	  </tr><?
    }
	}
	
    ?><tr height="25px">
	        <th colspan="3">Cantidad de Ordenes de Compra: <?=$ordenesCompra?></th>
	  </tr>
	  </table>
	  </fieldset>
	  </td>
	  <?
   // }
?>







<td width="33%" valign="top">



 </td>




<td width="33%" valign="top">



	  </td>
</tr>
<tr height="25px">


<td width="33%" valign="top">   

    </td>



<td width="33%" valign="top">   

    </td>



<td width="33%" valign="top">
</td>
</tr>
</table>

</fieldset>

      <?PHP
}
?>

