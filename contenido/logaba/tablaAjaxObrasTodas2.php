<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	/*
	$sql="SELECT altabaja.cargos_codigo
		  FROM personal
		  INNER JOIN altabaja ON (personal.personal_codigo = altabaja.personal_codigo)
		  WHERE personal.personal_usuariosistema = '$nombreUsuario'";
	$idCargo=$base3->GetOne($sql);
	*/
	
	$sql="SELECT COUNT(empresa_gerente) FROM empresa WHERE empresa_gerente = '$nombreUsuario'";
	$gerente=$base3->GetOne($sql);
	
	
	if($gerente > 0){
	 
	$sql="SELECT DISTINCT 
		  (".$prefijo."GESPRO.proyecto.proyecto_nombre),
		  ".$prefijo."GESPRO.proyecto.proyecto_codigo
		  FROM
		  empresa
		  INNER JOIN ".$prefijo."GESPRO.proyecto ON (empresa.empresa_codigo = ".$prefijo."GESPRO.proyecto.empresa_codigo)
		  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial ON (".$prefijo."GESPRO.proyecto.proyecto_codigo = ".$prefijo."LOGOBR.solicitudmaterial.obra_id)
		  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ON (".$prefijo."LOGOBR.solicitudmaterial.solicitudmaterial_id = ".$prefijo."LOGOBR.detallesolicitudmaterial.solicitudmaterial_id)
		  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra ON (".$prefijo."LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id = ".$prefijo."LOGABA.detalleprocesocompra.detallesolicitudmaterial_id)
		  INNER JOIN ".$prefijo."LOGABA.procesocompra ON (".$prefijo."LOGABA.detalleprocesocompra.procesocompra_id = ".$prefijo."LOGABA.procesocompra.procesocompra_id)
		  INNER JOIN ".$prefijo."LOGABA.procesocompravisacion ON (".$prefijo."LOGABA.procesocompra.procesocompra_id = ".$prefijo."LOGABA.procesocompravisacion.procesocompra_id)
		  INNER JOIN personal ON (empresa.empresa_gerente = personal.personal_usuariosistema)
		  WHERE
		  personal.personal_usuariosistema = '$nombreUsuario' AND 
		  ".$prefijo."GESPRO.proyecto.proyecto_tipo = 'P' AND 
		  ".$prefijo."LOGABA.procesocompravisacion.tipovisacion_id = 9";	
	$results=$base3->GetArray($sql);	
	}
	
	else{
	$sql="SELECT DISTINCT(pr.proyecto_nombre), pr.proyecto_codigo 
		  FROM ".$prefijo."LOGABA.procesocompra p
		  JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON p.procesocompra_id = dp.procesocompra_id 
		  JOIN ".$prefijo."LOGABA.procesocompravisacion pcv ON p.procesocompra_id = pcv.procesocompra_id 
		  JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id
		  JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON ds.solicitudmaterial_id = s.solicitudmaterial_id 
		  JOIN ".$prefijo."GESPRO.proyecto AS pr ON s.obra_id = pr.proyecto_codigo
		  WHERE pcv.tipovisacion_id = 9";
	$results=$base8->GetArray($sql);
	}
	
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
	           <td class="sized1"><a href="javascript:refrescarTablaAnalisisPrecioVisar(); efectoObra()" onClick="IntroducirCookie(<?=$result['proyecto_codigo']?>)">- <?=$result['proyecto_nombre']?></a></td>
	</tr>
				  
	<?php 			  
	$x++;
	
	    //cambio de colores de las filas
		if ($color == $color1) $color = $color2; 
	    else $color = $color1;  
	//}
	}
	
?>

</table>	
</fieldset>
<?
}
?>
