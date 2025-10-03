<?
include('../../../lib/config.php');
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");

$sql="SELECT DISTINCT(recurso.recurso_id),recurso.recurso_nombre, familia.familia_nombre, umedida.umedida_corto, recurso.recurso_codigobarra FROM recurso JOIN familia ON recurso.familia_id = familia.familia_id JOIN recursoumedida ON recurso.recurso_id = recursoumedida.recurso_id JOIN umedida ON recursoumedida.umedida_id = umedida.umedida_id WHERE recursoumedida.recursoumedida_tipo = 'P'";
	$sql.=" ORDER BY recurso.recurso_nombre";	
	$resultado= $base2->Execute($sql);	
	$cuenta_registros=$resultado->RecordCount();
	$results= $base2->GetArray($sql);
	
	// print $sql;

//se empieza a armar la tabla:

?>

<table width="97%" border="1" cellpadding="1" cellspacing="1" align="center">

     <tr height="20">
	  		<th width="10%" align="center">Codigo</th>
	  		<th width="35%" align="center">Nombre</th>
			<th width="30%" align="center">Familia</th>
			<th width="10%" align="center">UM</th>
			<th width="20%" align="center">Codigo de Barra</th>
	</tr>
<?     
   
     foreach($results AS $result)
     {	 
?>
    <tr height="20">
       <td class="total" align="center"><?=$result['recurso_id']; ?></td>
	   <td class="total" align="left"><?=$result['recurso_nombre']; ?></td>
	   <td class="total" align="left"><?=$result['familia_nombre']; ?></td>
	   <td class="total" align="center"><?=$result['umedida_corto']; ?></td>
       <td class="total" align="center"><img src="http://barcode.tec-it.com/barcode.ashx?code=Code128&modulewidth=fit&data=<?=$result['recurso_codigobarra']?>&dpi=96&imagetype=jpg&rotation=0&color=&bgcolor=&fontcolor=&quiet=0&qunit=mm&download=true" alt="Generador de código de barra"/></td>
   </tr>
<? 

     }

?>
<tr height="25">
       <td class="total" align="center" colspan="5">Numero de registros encontrados: <?=$cuenta_registros?></td>
  </tr>
</table>

<?

?>
