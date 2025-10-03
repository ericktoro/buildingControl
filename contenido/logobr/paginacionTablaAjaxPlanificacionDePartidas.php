<center>
<div class="btn-toolbar" ><div class="btn-group">
<?

if($total_paginas > 10){ 

$temp = $pagina + 10;
$temp2 = $pagina;
if($temp2 > 5){$temp2 = $pagina - 5; $temp = $temp - 5;}
if($temp > $total_paginas){ $temp=$total_paginas; 
							$temp2 = $total_paginas - 10;
						  }
}
else 
{
	$temp2 = 1;			
	$temp = $total_paginas;			  
}

if($pagina<=$total_paginas && $pagina > 1){
$pagina=$pagina-1;
?>
<button onclick="paginarRefrescarTablaPlanificacionDePartidas(1,0);" class="btn ">Primera</button></li>
<button onclick="paginarRefrescarTablaPlanificacionDePartidas(<?= $pagina; ?>);" class="btn">&laquo;</button></li>
<?
$pagina++;}

if ($total_paginas > 1){

	for ($i=$temp2;$i<=$temp;$i++){
		if ($pagina == $i) {
?>
<button class="btn btn-primary"><?= $pagina; ?></button>
<?
}
else {
?>
<button onclick="paginarRefrescarTablaPlanificacionDePartidas(<?= $i; ?>,0);" class="btn"><?= $i; ?></button> 
<?
}
}
if($pagina<$total_paginas){
$pagina++;	
?>

<button onclick="paginarRefrescarTablaPlanificacionDePartidas(<?= $pagina; ?>,0);" class="btn" >&raquo;</button>
<button onclick="paginarRefrescarTablaPlanificacionDePartidas(<?php echo $total_paginas; ?>,0);" class="btn">Ultima</button>

<?
}
}
?>
</div></div>
</center>


