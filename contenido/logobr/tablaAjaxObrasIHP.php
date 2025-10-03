<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 /*
	//print $idCargo;
	$sql="SELECT DISTINCT(p.proyecto_nombre), p.proyecto_codigocopre FROM LOGOBR.solicitudmaterial AS s 
	JOIN LOGOBR.detallesolicitudmaterial AS ds ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
	JOIN GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigocopre";
	*/
	$sql="SELECT DISTINCT(pr.proyecto_nombre), pr.proyecto_codigo 
		  FROM ".$prefijo."LOGABA.procesocompra p
		  JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON p.procesocompra_id = dp.procesocompra_id 
		  JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id
		  JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON ds.solicitudmaterial_id = s.solicitudmaterial_id 
		  JOIN ".$prefijo."GESPRO.proyecto AS pr ON s.obra_id = pr.proyecto_codigo";
	$results=$base8->GetArray($sql);
?>
<fieldset>
<legend>Obras</legend>
<table width="200px" border="0" cellpadding="1" cellspacing="1" align="center">
<?     
 	 $x=0;
	 $array = array(); 
	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {
		
     	$sql = "SELECT COUNT(ds.detallesolicitudmaterial_id) 
				FROM ".$prefijo."LOGOBR.solicitudmaterial AS s 
				JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
				JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigocopre 
				WHERE s.obra_id = '".$result['proyecto_codigocopre']."'";
     	$solicitudes=$base8->GetOne($sql);
     	
     	$sql = "SELECT COUNT(dss.detallesolicitudmaterial_id) 
				FROM ".$prefijo."LOGABA.detalleprocesocompra AS dss 
				JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds ON dss.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id
				JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
				JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigocopre 
				WHERE s.obra_id = '".$result['proyecto_codigocopre']."'";
     	$compras=$base8->GetOne($sql);
     	
     	//if($solicitudes > $compras){
	?>
	<tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:efectoObra()" onClick="IntroducirCookie(<?=$result['proyecto_codigo']?>)">- <?=$result['proyecto_nombre']?></a></td>
	</tr>
				  
	<?php 			  
	$x++;
	
	    //cambio de colores de las filas
		if ($color == $color1) $color = $color2; 
	    else $color = $color1;  
	//}
	}
	
?>
<tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:efectoObra()" onClick="IntroducirCookie(0)">- Todas</a></td>
	</tr>

</table>	
</fieldset>
<?
}
?>
