<?
//include ('../../lib/config.php');

$nombreArchivo = basename($_FILES["archivo"]['name']);
$id = $_POST['idHidden'];
$vieneDe = $_POST['vieneDe'];
$ruta = RUTA_REPOSITORIO;

if($nombreArchivo!=""){
	if($vieneDe == "arriendos"){
		$movimiento = "Arr";
		$dir = "arriendos";
		$sql="update arriendo set arriendo_nombreArchivo = '$movimiento-$id-$nombreArchivo' where arriendo_id = $id";
	}else{
		$movimiento = "Mat";
		$dir = "valesImprimir";
		$sql="update movimientobodega set movimientobodega_archivo = '$movimiento-$id-$nombreArchivo' where movimientobodega_id = '$id'";
	}
	
	$ruta = chmod($ruta,0777);
	$ruta =$movimiento."-$id-".basename($_FILES['archivo']['name']);
	if(move_uploaded_file($_FILES['archivo']['tmp_name'],RUTA_REPOSITORIO.$ruta)) {
		$nombreArchivo= utf8_decode($nombreArchivo);			
		if($base8->Execute($sql)===FALSE){
			?>
			<script type="text/javascript">
				alert("Ha ocurrido un error interno en el servidor. <br> Error: <?=$base8->ErrorMsg()?>");
		  	</script>
			<?
		}
	}else{
		?>
		<script type="text/javascript">
			alert("El archivo seleccionado no logró ser subido al servidor. Si la falla persiste, comuníquese con el administrador");
		</script>
		<?
	}
	//header('Location:administrador.php?go='.$dir.'');	
}else{
	?>
	<script type="text/javascript">
		alert("No se adjuntó una guía de despacho válida. Por favor, adjunte la guía al sistema con formato JPG, PNG o PDF.");
	</script>
	<?
}
?>
<script>
	window.location.href="administrador.php?go=<?=$dir?>";
</script>
