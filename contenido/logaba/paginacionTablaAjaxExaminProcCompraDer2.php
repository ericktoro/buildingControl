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
<button onclick="paginarTablaExamProCompraDer2(1,<?= $query; ?>,<?= $id; ?>);" class="btn ">Primera</button></li>
<button onclick="paginarTablaExamProCompraDer2(<?= $pagina; ?>,<?= $query; ?>,<?= $id; ?>);" class="btn">&laquo;</button></li>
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
<button onclick="paginarTablaExamProCompraDer2(<?= $i; ?>,<?= $query; ?>,<?= $id; ?>);" class="btn"><?= $i; ?></button> 
<?
}
}
if($pagina<$total_paginas){
$pagina++;	
?>

<button onclick="paginarTablaExamProCompraDer2(<?= $pagina; ?>,<?= $query; ?>,<?= $id; ?>);" class="btn" >&raquo;</button>
<button onclick="paginarTablaExamProCompraDer2(<?php echo $total_paginas; ?>,<?= $query; ?>,<?= $id; ?>);" class="btn">Ultima</button>

<?
}
}
?>
</div></div>
</center>

