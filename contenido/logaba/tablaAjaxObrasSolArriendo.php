<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
	 
	//print $idCargo;
	$sql=" SELECT 
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo,
			  `".$prefijo."GESPRO`.`proyecto`.proyecto_nombre,
			  (SELECT
				  COUNT(`solicitudarriendo`.solicitudarriendo_id)
			   FROM
				  `arriendo`
				  INNER JOIN `solicitudarriendo` ON (`arriendo`.arriendo_id = `solicitudarriendo`.arriendo_id)
			   WHERE
				  `arriendo`.proyecto_id = `".$prefijo."GESPRO`.`proyecto`.proyecto_codigo AND
				  `solicitudarriendo`.solicitudarriendo_estado = 0) AS cantidad
			FROM
			  `".$prefijo."GESPRO`.`proyecto`
			HAVING
			  cantidad > 0";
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

	?>
	<tr height="25" bgcolor="#FFFFFF">
	           <td class="sized1"><a href="javascript:refrescarTablaArriendosExtensionSolicitud(); efectoObra()" onClick="IntroducirCookie(<?=$result['proyecto_codigo']?>)">- <?=$result['proyecto_nombre']?></a></td>
	</tr>
				  
	<?php 			  
	$x++;
	
	    //cambio de colores de las filas
		if ($color == $color1) $color = $color2; 
	    else $color = $color1;  
	}
	
?>

</table>	
</fieldset>
<?
}
?>
