<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=informeCargos.xls");
header("Pragma: no-cache");
header("Expires: 0");
//$base8->debug=true;

 $sql=" SELECT 
			  cargos.cargos_sueldobase,
			  cargos.cargos_nombre,
			  cargos.cargos_codigo
			FROM
			  cargos
			WHERE
			  cargos.cargos_nombre LIKE '%$var2temp%'
			ORDER BY
			  cargos.cargos_nombre";

	 $resultado= $base3->Execute($sql);
	 $cuenta_registros=$resultado->RecordCount();
	 $results= $base3->GetArray($sql);


?>

<table width="100%" cellpadding="1" cellspacing="1" border="1">
	<tr>
	  		<th width="5%"  style="text-align: center">Codigo</th>
	  		<th width="10%" style="text-align: center">Cargo</th>
			<th width="10%" style="text-align: center">Sueldo Base</th>
	</tr>
<?     
 	 ////////////////////////////////////LISTADO COMPLETO		 
     foreach($results AS $result) 
     {	
?>
  <tr >
       <td style="text-align: center"><?=$result['cargos_codigo']; ?></td>
	   <td style="text-align: left"><?=$result['cargos_nombre']; ?> </td>
	   <td style="text-align: right"><?=formatoNumero($result['cargos_sueldobase'],0); ?></td>
	   </tr>
<?	
     }
	
?>
<tr><td colspan="3" style="text-align: center">Numero de registros encontrados:  <?= $cuenta_registros ?></td></tr></table>	

<? 

?>
