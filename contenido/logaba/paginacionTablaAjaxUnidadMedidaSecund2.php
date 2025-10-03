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
<button onclick="paginarTablaUnidadMedidaSecund2(1,<?= $idRecurso; ?>);" class="btn ">Primera</button></li>
<button onclick="paginarTablaUnidadMedidaSecund2(<?= $pagina; ?>,<?= $idRecurso; ?>);" class="btn">&laquo;</button></li>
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
<button onclick="paginarTablaUnidadMedidaSecund2(<?= $i; ?>,<?= $idRecurso; ?>);" class="btn"><?= $i; ?></button> 
<?
}
}
if($pagina<$total_paginas){
$pagina++;	
?>

<button onclick="paginarTablaUnidadMedidaSecund2(<?= $pagina; ?>,<?= $idRecurso; ?>);" class="btn" >&raquo;</button>
<button onclick="paginarTablaUnidadMedidaSecund2(<?php echo $total_paginas; ?>,<?= $idRecurso; ?>);" class="btn">Ultima</button>

<?
}
}
?>
</div></div>
</center>

paginarTablaUnidadMedidaSecund2(<?= $pagina; ?>,<?= $idRecurso; ?>)