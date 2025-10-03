<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>  
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta HTTP-EQUIV="Cache-Control" CONTENT ="no-cache" />
<title></title>
</head>

<?
include("../../lib/config.php");
//$base8->debug=true;
$id_get=$_GET['id_get'];
$opcion=$_GET['opcion'];

if($_POST['guardar'] == 1){

	$estado=$_POST['estado'];
	$comentario=$_POST['comentario'];
	$opcion=$_POST['opcion'];
	$idMovimientoBodega=$_POST['idMovimientoBodega'];
	if($opcion == 0){
		$sql="UPDATE movimientobodega SET movimientobodega_visaprof = 1, movimientobodega_fechavisaprof = '".date('Y-m-d')."' WHERE movimientobodega_id = $idMovimientoBodega";
    	$base8->Execute($sql);
		
	}
	if($opcion == 1){
	    $sql="UPDATE arriendo SET arriendo_visaprof = 1, arriendo_fechavisaprof = '".date('Y-m-d')."' WHERE arriendo_id = $idMovimientoBodega";
    	$base8->Execute($sql);
	}
	
	print '<center>Ingreso Visado Correctamente';
	//href='../../valeBodega.php?id_get='.$idMovimientoBodega;
?>
<body onLoad="parent.location='../../valeBodega.php?id_get=<?=$idMovimientoBodega?>'" >
<?
}
else{
//if($opcion == 0){
?>
<br><br><br><br><br><br>
<form name="form1" method="post" action="visarIngresoObraBodProf.php">
<fieldset>
<legend>Visar Ingreso a Bodega</legend>
<center><table width="50%" border="0">
  <tr bgcolor="#C1D3EE">
    <td align="right" width="50%">Aprobar / Rechazar</td>
    <td align="left" width="50%"><select name="estado">
								 <option value="1" selected="selected">Aprobar</option>
								 <option value="2">Rechazar</option>
							  	 </select></td>
  </tr>
  <tr>
    <td align="right" width="50%">Comentario</td>
    <td align="left" width="50%"><textarea name="comentario" rows="4" cols="40"></textarea></td>
  </tr>
  <tr bgcolor="#C1D3EE">
    <td colspan="2" align="center"><input type="submit" name="Submit" value="Aceptar"><input type="hidden" name="opcion" value="<?=$opcion?>"><input type="hidden" name="guardar" value="1"><input type="hidden" name="idMovimientoBodega" value="<?=$id_get?>"></td>
  </tr>
</table>
</fieldset>
</form>

<?php

}

?>
</body>
</html>
