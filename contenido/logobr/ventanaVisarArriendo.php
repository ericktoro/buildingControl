<?php
$arriendoControlId=$_POST['arriendoControlId'];
$arriendoId=$_POST['arriendoId'];
$perfilCodigo = $_POST['perfilCodigo'];
?>
		
<div style="text-align: center; margin-top: 4%">¿Está seguro que desea realizar la aprobación?</div>
<div>
	<center>
		<div style="margin: 20px">
			<button id="si" onclick="visarArriendo(<?=$arriendoControlId?>,<?=$arriendoId?>,<?=$perfilCodigo?>)" class="btn btn-primary" style="margin-right: 30px;">Si</button>
			<button id="no" onclick="cancelarVisacion()" class="btn btn-primary">No</button>
		</div>
	</center>
</div>

<?='*'?>

