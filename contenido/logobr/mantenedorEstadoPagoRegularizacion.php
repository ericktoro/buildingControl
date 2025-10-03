<?php
//refrescarTablaSubContratos3(1)



$script_body='onload="cargarMantenedorEstadosPagoRegularizacion(1);"';	



$contenido.='
			
			<div class="hero-unit">
			<p>Mantenedor Estados de Pago</p>
			<center>
			Busqueda: 
			<input type="text" id="busqueda" />
			<button class="btn btn-primary" id="buscar" type="button" onclick="cargarMantenedorEstadosPagoRegularizacion(1)"><i class="icon-search icon-white"></i> Buscar</button>
		    <button class="btn btn-primary" id="refrescar" type="button" onclick="javascript:history.go(0);"><i class="icon-refresh icon-white"></i> Limpiar</button>
			<br>
			<div id="detalle"></div>
			<br>
			<div id="detalleSubContrato"></div>
            </center>
			</div>';

?>