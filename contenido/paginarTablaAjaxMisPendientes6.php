
<center><div class="pagination" STYLE="width: 100%; "><div align="center"><ul>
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
<li><a href="javascript:paginarcargar_misPendientes6(<?= $pagina; ?>,<?= $idProyecto; ?>)"; class="prevnext"><<</a></li>
<?
$pagina++;}

if ($total_paginas > 1){
	
	//for ($i=1;$i<=$total_paginas;$i++){
		for ($i=$temp2;$i<=$temp;$i++){
			if ($pagina == $i) {
			?>
			<li><a href="#" class="currentpage"><?= $pagina; ?></a></li>
			<?
			}
			else {	
				?>
				<li><a href="javascript:paginarcargar_misPendientes6(<?= $i; ?>,<?= $idProyecto; ?>)"; class="currentpage_2"><?= $i; ?></a> </li>
				<?
			}
	//	}
}
if($pagina<$total_paginas){
$pagina++;	
?>
<li><a href="javascript:paginarcargar_misPendientes6(<?= $pagina; ?>,<?= $idProyecto; ?>)"; class="prevnext" >>></a></li>
<?
}
}
?>
</ul></div></div>

