<?php

$script_body='onload="cargarConsolidadoOrdenCompra(1);"';
$contenido.='
			<div class="hero-unit">
			<p>Reporte Consolidado de Compras</p>
			<table width="100%" align="center">
				<tr>
					<td >Nombre Proveedor</td>
					<td ><input name="" type="text" id="proveedor" /> </td>
					<td >N. O. C.</td>
					<td ><input name="" type="text" id="orden" /> </td>
					<td > <button class="btn btn-primary"  type="button" onclick="cargarConsolidadoOrdenCompra(1)"><i class="icon-search icon-white"></i> Buscar</button>
			<button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button></td>
				</tr>
			</table>
			<br>
			<div id="mantenedor" ></div>
			</div>
			';






?>