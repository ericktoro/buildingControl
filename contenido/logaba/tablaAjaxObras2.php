<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 
	//print $idCargo;
	$sql="SELECT DISTINCT(p.proyecto_nombre), p.proyecto_codigo FROM ".$prefijo."LOGOBR.solicitudmaterial AS s 
	JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
	JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigo";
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
		
     	$sql = "SELECT DISTINCT(ds.detallesolicitudmaterial_id) 
				FROM ".$prefijo."LOGOBR.solicitudmaterial AS s 
				JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
				JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigo 
				WHERE s.obra_id = '".$result['proyecto_codigo']."'";
		$resultado = $base8->Execute($sql);	
		$solicitudes = $resultado->RecordCount();
     	
     	$sql = "SELECT DISTINCT(dss.detallesolicitudmaterial_id)
				FROM ".$prefijo."LOGABA.detalleprocesocompra AS dss 
				JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS ds ON dss.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id
				JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON s.solicitudmaterial_id = ds.solicitudmaterial_id 
				JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigo 
				WHERE s.obra_id = '".$result['proyecto_codigo']."'";
		$resultado = $base8->Execute($sql);	
		$compras = $resultado->RecordCount();

						
		
		
     	if($solicitudes > $compras){
	?>
	<tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:refrescarTablaProcesoCompra(); efectoObra()" onClick="IntroducirCookie(<?=$result['proyecto_codigo']?>)">- <?=$result['proyecto_nombre']?></a></td>
	</tr>
				  
	<?php 			  
	$x++;
	
	    //cambio de colores de las filas
		if ($color == $color1) $color = $color2; 
	    else $color = $color1;  
	}
	}
	
?>

</table>	
</fieldset>
<?
}
?>
