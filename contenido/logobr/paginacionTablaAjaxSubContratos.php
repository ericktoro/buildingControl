
<center><div class="pagination" STYLE="width: 97%; "><div align="center"><ul>
<?
$page = $pagina;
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
<li><a href="javascript:paginarTablaSubContratos(<?= $pagina; ?>)"; class="prevnext"><<</a></li>
<?
$pagina++;}

if ($total_paginas > 1){

	for ($i=$temp2;$i<=$temp;$i++){
		if ($pagina == $i) {
?>
<li><a href="#" class="currentpage"><?= $pagina; ?></a></li>
<?
}
else {
?>
<li><a href="javascript:paginarTablaSubContratos(<?= $i; ?>)"; class="currentpage_2"><?= $i; ?></a> </li>
<?
}
}
if($pagina<$total_paginas){
$pagina++;	
?>
<li><a href="javascript:paginarTablaSubContratos(<?= $pagina; ?>)"; class="prevnext" >>></a></li>
<?
}
?>
<li> Seleccionar Pagina: <select id="pagina" onChange="javascript:paginarTablaSubContratos(this.value)">

<? for($x=1;$x <= $total_paginas;$x++){ ?>
	                          <option value="<?=$x?>" <? if($page == $x) {  ?> selected="selected" <? } ?>><?=$x?></option>
<? } ?>
                          </select></li>
<?
}
?>
</ul></div></div>

