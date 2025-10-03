<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	
		$sql=	"SELECT DISTINCT 
				  (pr.proyecto_nombre),
				  pr.proyecto_codigo
				FROM
				  ".$prefijo."LOGABA.procesocompra p
				  INNER JOIN ".$prefijo."LOGABA.detalleprocesocompra dp ON (p.procesocompra_id = dp.procesocompra_id)
				  INNER JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial ds ON (dp.detallesolicitudmaterial_id = ds.detallesolicitudmaterial_id)
				  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
				  INNER JOIN ".$prefijo."GESPRO.proyecto pr ON (s.obra_id = pr.proyecto_codigo)
				  INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (pr.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
				WHERE
				  `".$prefijo."remuneracion`.`empresa`.empresa_gerente = '$nombreUsuario'";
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
	           <td class="sized1"><a href="javascript:history.go(0); efectoObra()" onClick="IntroducirCookie(<?=$result['proyecto_codigo']?>)">- <?=$result['proyecto_nombre']?></a></td>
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
