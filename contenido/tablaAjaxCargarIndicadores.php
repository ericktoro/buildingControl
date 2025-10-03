<?
include ("../lib/config.php");
//$base->debug=true;
if ((isset($_REQUEST['accion']))&&($_REQUEST['accion'] == "dameLaTabla"))
{ 
     if (isset($_REQUEST['uf']))
     {
          $uf = $_REQUEST['uf'];
     }
	 if (isset($_REQUEST['dolar']))
     {
          $dolar = $_REQUEST['dolar'];
     }
     
    $fecha=date('Y-m-d');
    
    $sql = "SELECT COUNT(dolar_valor) FROM dolar WHERE dolar_fecha = '$fecha'";
	$cantidad2=$base11->GetOne($sql);
    
	if($cantidad2 == 0){
		$sql = "INSERT INTO dolar (dolar_fecha, dolar_valor) VALUES ('$fecha','$dolar')";
		$base11->Execute($sql);
	}
	
	$sql = "SELECT COUNT(ufvalor) FROM uf WHERE uffecha = '$fecha'";
	$cantidad=$base11->GetOne($sql);
	
	if($cantidad == 0){	
		$sql = "INSERT INTO uf (uffecha, ufvalor) VALUES ('$fecha','$uf')";
		$base11->Execute($sql);
	}
}
?>
