<?php

$script_body='onload="refrescarTablaMantenedorArriendos(1);"';	
$contenido.='<div class="hero-unit">
             <p>Arriendos</p>
            <input type="hidden" name="txtPeriodo" id="txtPeriodo" value="'.$periodo.'" />
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="33%" align="right" >Busqueda: </td>
				<td align="center"  width="33%" ><input type="text" id="busqueda" /></td>
				<td width="33%" align="left">
				<button class="btn btn-primary" type="button" id="buscar" onclick="refrescarTablaMantenedorArriendos(1)"><i class="icon-search icon-white"></i> Buscar</button>
				<button class="btn btn-primary" type="button" id="limpiar" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			</tr> 
			</table>
			<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
			<tr height="25">
				<td width="100%" align="center" colspan="7"><div id="detalle" ></div></td>
			</tr>
			</table>
			</div>';


?>