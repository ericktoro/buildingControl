<?
include("../../lib/config.php");

$idProyecto=$_COOKIE['Obra'];

$sql="SELECT
		persever_GESPRO.proyecto.proyecto_codigo,
		persever_GESPRO.proyecto.proyecto_nombre,
		persever_remuneracion.empresa.empresa_nombre,
		persever_GESPRO.proyecto.empresa_codigo
		FROM
		persever_GESPRO.proyecto
		INNER JOIN persever_remuneracion.empresa ON persever_GESPRO.proyecto.empresa_codigo = persever_remuneracion.empresa.empresa_codigo
		WHERE
		persever_GESPRO.proyecto.proyecto_codigo = $idProyecto";
	$proyecto=$base6->GetRow($sql);

$proyectoNombre = $proyecto['proyecto_nombre'];
$empresaNombre = $proyecto['empresa_nombre'];

// QUERY PRINCIPAL TRAE TODO EL PRESUPUESTO CON CAPITULO, PARTIDA Y RECURSOS (CANTIDADES, PRECIO UNITARIO, PRECIO TOTAL)
$sql = "SELECT
		persever_LOGPRE.presupuesto.presupuesto_nombre as obraNombre,
		persever_LOGPRE.presupuesto.presupuesto_id as obraID,
		persever_LOGPRE.capitulo.capitulo_codigo as capituloID,
		persever_LOGPRE.capitulo.capitulo_nombre as capituloNombre,
		persever_LOGPRE.partida.partida_codigo as partidaID,
		persever_LOGPRE.partida.partida_nombre as partidaNombre,
		persever_LOGABA.recurso.recurso_id as recursoID,
		persever_LOGABA.recurso.recurso_nombre as recursoNombre,
		persever_LOGABA.umedida.umedida_corto as UM,
		persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad as recursoCantidadPre,
		persever_LOGPRE.presupuestorecursos.recurso_precio as precioUnitarioPre,
		(persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad) * persever_LOGPRE.presupuestorecursos.recurso_precio as precioTotalPre,
		persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden as orden
		FROM
		persever_LOGPRE.presupuesto
		INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestocapitulo.presupuesto_id = persever_LOGPRE.presupuesto.presupuesto_id
		INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
		INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
		INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
		INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.capitulo.capitulo_codigo = persever_LOGPRE.presupuestocapitulo.capitulo_id
		INNER JOIN persever_LOGABA.recurso ON persever_LOGABA.recurso.recurso_id = persever_LOGPRE.presupuestorecursos.recurso_id
		INNER JOIN persever_LOGABA.recursoumedida ON persever_LOGABA.recursoumedida.recurso_id = persever_LOGABA.recurso.recurso_id
		INNER JOIN persever_LOGABA.umedida ON persever_LOGABA.umedida.umedida_id = persever_LOGABA.recursoumedida.umedida_id
		WHERE
		persever_LOGPRE.presupuesto.proyecto_codigo = $idProyecto AND
		persever_LOGABA.recursoumedida.recursoumedida_tipo = 'P'
		ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc, persever_LOGABA.recurso.recurso_id asc";
$resultado= $base4->GetArray($sql);

$contenido = "
			<div style='text-align:right'>
				<a href='contenido/logobr/exportaciones/reporteInformePresupuestoExcel.php'><img src='imagenes/xls.png' width='25px' height='25px' border='0' /></a>
				<a href='informePresupuestoPDF.php'><img src='imagenes/pdf.png' width='25px' height='25px' border='0' /></a>
				
			</div>
			<table width='100%' border='0' cellpadding='1' cellspacing='1' align='center'>
			    <tr height='25'>
				  		<td width='100%' align='left'>Informe de Presupuesto</td>
				</tr>
				<tr height='25'>
				  		<td width='100%' align='left'>".$empresaNombre."</td>
				</tr>
				<tr height='25'>
				  		<td width='100%' align='left'>Proyecto: ".$proyectoNombre."</td>
				</tr>
			    <tr height='25'>
				  		<td width='100%' align='left'>Fecha: ".date('d-m-Y')."</td>
				</tr>
			</table>
			<br><br>
			<table class='table table-bordered table-striped'>
				<tr>
					<td></td>
					<td></td>
					<td colspan='4' style='text-align:center'>Presupuestado</td>
					<td colspan='3' style='text-align:center'>Comprado</td>
					<td></td>
				</tr>
				<tr>
					<td style='width:5%'></td>
					<td style='width:31%'>Descripcion de recursos</td>
					<td style='width:5%'>UM</td>
					<td style='width:7%'>Cantidad</td>
					<td style='width:9%'>Precio Unitario</td>
					<td style='width:9%'>Precio Total</td>
					<td style='width:7%'>Cantidad</td>
					<td style='width:9%'>Precio Unitario</td>
					<td style='width:9%'>Precio Total</td>
					<td style='width:9%'>Diferencia</td>
				</tr>";
				$capitulo = '';
				$numeroCap = 0;
				$partida = '';
				$numeroPar = 0;
				$recurso = 0;
				$numeroRec = 0;
				$totalRegistros = 0;
			// COMIENZA LA TABLA ESCRIBIENDO TODO DE LA QUERY 1 TOTAL DE PRESUPUESTO
			foreach ($resultado as $result) {
				$totalRegistros = $totalRegistros +1;
				// ESCRIBO CADA CAPITULO

				if($capitulo != $result['capituloID']){
					$sql="SELECT
						capitulo.capitulo_codigo,
						capitulo.capitulo_nombre,
						partida.partida_codigo,
						partida.partida_nombre,
						SUM((persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad) * persever_LOGPRE.presupuestorecursos.recurso_precio) as totalCapitulo
						FROM
						presupuesto
						INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
						INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
						INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
						INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
						INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
						WHERE
						presupuesto.proyecto_codigo = $idProyecto
						AND capitulo.capitulo_codigo = $capitulo
						GROUP BY capitulo.capitulo_codigo
						ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
				$resultado3= $base4->GetRow($sql);
			// ESTO ES PARA TOTALIZAR LA ULTIMA PARTIDA DEL CAPITULO

					if(($capitulo == $resultado3['capitulo_codigo'])&&($numeroCap>=1)){
						if($numeroPar!=0){
							// PARA EL TOTAL DE LA PARTIDA
							$sqlEsp="SELECT
								capitulo.capitulo_codigo,
								capitulo.capitulo_nombre,
								partida.partida_codigo,
								partida.partida_nombre,
								SUM((persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad) * persever_LOGPRE.presupuestorecursos.recurso_precio) as totalPartida
								FROM
								presupuesto
								INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
								INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
								INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
								INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
								INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
								WHERE
								presupuesto.proyecto_codigo = $idProyecto
								AND partida.partida_codigo = $partida
								AND presupuestorecursos.recurso_id > 0
								GROUP BY partida.partida_codigo
								ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
							
							$resultado8= $base4->GetRow($sqlEsp);
							// PARA EL TOTAL DE LA COMPRA POR PARTIDA
							$sqlEsp2="SELECT
								persever_LOGPRE.capitulo.capitulo_codigo,
								persever_LOGPRE.capitulo.capitulo_nombre,
								persever_LOGPRE.partida.partida_codigo,
								persever_LOGPRE.partida.partida_nombre,
								persever_LOGPRE.presupuestorecursos.recurso_id,
								SUM(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) as compraPrecioTotal
								FROM
								persever_LOGOBR.solicitudmaterial
								INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
								INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
								INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
								INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
								INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
								INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
								INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
								INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
								INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
								WHERE
									persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
									AND persever_LOGPRE.partida.partida_codigo = $partida
								GROUP BY persever_LOGPRE.partida.partida_codigo
								ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc
								";
							$resultado9= $base4->GetRow($sqlEsp2);
							// RESULTADO DEL TOTAL DE LA COMPRA
							$totalPartida = ceil($resultado8['totalPartida']);
							$totalCapitulo = ceil($resultado3['totalCapitulo']);

							if($resultado9['compraPrecioTotal']){
								$ultimoSubTotalPartidaCompra = ceil($resultado9['compraPrecioTotal']);
								// $difSubTotalPartida = $resultado8['totalPartida'] - $ultimoSubTotalPartidaCompra;
							}
							else{
								$ultimoSubTotalPartidaCompra = 0;
								$difSubTotalPartida = 0;
							}
							
	$contenido.="			<tr>
								<td colspan='2' style='text-align:right'><b>Sub Total Partida</b></td>
								<td colspan='4' style='text-align:right'>$ ".number_format($totalPartida,0,',','.')."</td>
								<td colspan='3' style='text-align:right'>$ ".number_format($ultimoSubTotalPartidaCompra,0,',','.')."</td>
								<td style='text-align:right'>$ ".number_format($diferenciaA,0,',','.')."</td>
							</tr>";
						} // FIN if($numeroPar!=0)
$contenido.="			<tr>
							<td colspan='2' style='text-align:right'><b>Sub Total Capitulo</b></td>
							<td colspan='4' style='text-align:right'>$ ".number_format($totalCapitulo,0,',','.')."</td>";
						
						// PARA EL TOTAL DE LA COMPRA POR CAPITULO
						$sqlCompra="SELECT
							persever_LOGPRE.capitulo.capitulo_codigo,
							persever_LOGPRE.capitulo.capitulo_nombre,
							persever_LOGPRE.partida.partida_codigo,
							persever_LOGPRE.partida.partida_nombre,
							persever_LOGPRE.presupuestorecursos.recurso_id,

							SUM(IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad)) AS totalCompraPrecioCapitulo
							FROM
							persever_LOGOBR.solicitudmaterial
							INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
							INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
							INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
							INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
							INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
							INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
							INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
							INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
							INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
							INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha

							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
 								AND persever_LOGPRE.capitulo.capitulo_codigo = $capitulo
							GROUP BY persever_LOGPRE.capitulo.capitulo_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc
							";
						$resultado7= $base4->GetRow($sqlCompra);
						
						if($resultado7['totalCompraPrecioCapitulo']){
							$totalCompraPrecioCapitulo = ceil($resultado7['totalCompraPrecioCapitulo']);
							$difSubTotalCapitulo = $resultado3['totalCapitulo'] - $totalCompraPrecioCapitulo;

$contenido.="			<td colspan='3' style='text-align:right'>$ ".number_format($totalCompraPrecioCapitulo,0,',','.')."</td>
						<td style='text-align:right'>$ ".number_format($diferenciaC,0,',','.')."</td>";
						}else{
$contenido.="			<td colspan='3' style='text-align:right'>$ 0</td>
						<td style='text-align:right'>$ 0</td>";
						}
$contenido .="		</tr>";		

					}// FIN TOTALIZAR EL CAPITULO
					// SE ESCRIBEN LOS NUEVOS CAPITULOS
					$numeroCap = $numeroCap +1;
	$contenido.="	<tr>
						<td style='width:5%'>".$numeroCap."</td>
						<td style='width:20%'>".$result['capituloNombre']."</td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>";
					$capitulo = $result['capituloID'];
					$numeroPar = 0;
					$diferenciaC = 0;
					//$diferenciaA = 0;
				}// FIN CAPITULO
				// COMIENZO DE LA PARTIDA
				if(($capitulo == $result['capituloID'])&&($partida!=$result['partidaID'])){
					$sql="SELECT
						capitulo.capitulo_codigo,
						capitulo.capitulo_nombre,
						partida.partida_codigo,
						partida.partida_nombre,
						SUM((persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad) * persever_LOGPRE.presupuestorecursos.recurso_precio) as totalPartida
						FROM
						presupuesto
						INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
						INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
						INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
						INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
						INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
						WHERE
						presupuesto.proyecto_codigo = $idProyecto
						AND partida.partida_codigo = $partida
						GROUP BY partida.partida_codigo
						ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
					$resultado4= $base4->GetRow($sql);
					$totalPartida = ceil($resultado4['totalPartida']);
					$numeroPar = $numeroPar +1;
					if(($partida == $resultado4['partida_codigo'])&&($numeroPar>1)){
	$contenido.="	<tr>
						<td colspan='2' style='text-align:right'><b>Sub Total Partida</b></td>
						<td colspan='4' style='text-align:right'>$ ".number_format($totalPartida,0,',','.')."</td>";
						// SUB TOTAL COMPRA POR PARTIDA
						$sqlCompra="SELECT
							persever_LOGPRE.capitulo.capitulo_codigo,
							persever_LOGPRE.capitulo.capitulo_nombre,
							persever_LOGPRE.partida.partida_codigo,
							persever_LOGPRE.partida.partida_nombre,
							persever_LOGPRE.presupuestorecursos.recurso_id,
							SUM(IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad)) AS compraPrecioTotal

							-- SUM(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) as compraPrecioTotal
							FROM
							persever_LOGOBR.solicitudmaterial
							INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
							INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
							INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
							INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
							INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
							INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
							INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
							INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
							INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
							INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha
							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
								AND persever_LOGPRE.partida.partida_codigo = $partida
							GROUP BY persever_LOGPRE.partida.partida_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc
							";
							$resultado6= $base4->GetRow($sqlCompra);
						if($resultado6['compraPrecioTotal']){
							$totalCompraPrecio = ceil($resultado6['compraPrecioTotal']);
							//$difSubTotalPartida = $resultado4['totalPartida'] - $totalCompraPrecio;
							//$difSubTotalPartida = 1;
	$contenido.="		<td colspan='3' style='text-align:right'>$ ".number_format($totalCompraPrecio,0,',','.')."</td>
						<td style='text-align:right'>$ ".number_format($diferenciaA,0,',','.')."</td>";
							}else{
	$contenido.="		<td colspan='3' style='text-align:right'>$ 0</td>
						<td style='text-align:right'>$ 0</td>";
						}
$contenido.="		</tr>";

					}

				
	$contenido.="	<tr>
						<td style='width:5%'>".$numeroCap.".".$numeroPar."</td>
						<td style='padding-left: 30px; width:20%'>".$result['partidaNombre']."</td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
					</tr>";
					$partida = $result['partidaID'];

				
				
					$numeroRec = 0;
					$diferenciaA = 0;
				}//FIN PARTIDA
				if(($capitulo == $result['capituloID'])&&($partida==$result['partidaID'])&&($recurso!=$result['recursoID'])){
				$numeroRec = $numeroRec + 1;
				$recursoCantidad = ceil($result['recursoCantidadPre']);
				//$recursoCantidad = number_format($recursoCantidad,0,',','.');
				//$recursoCantidad = str_replace('.',',',$result['recursoCantidadPre']);
				$precioUnitario = ceil($result['precioUnitarioPre']);
				$precioTotalPre = ceil($result['precioTotalPre']);
				//$precioUnitario = number_format($precioUnitario,0,',','.');
$contenido.="	
				<tr>
					<td style='width:5%'>".$numeroCap.".".$numeroPar.".".$numeroRec."</td>
					<td style='padding-left: 60px; width:20%'>".$result['recursoNombre']."</td>
					<td style='text-align:center'>".$result['UM']."</td>
					<td style='text-align:center'>".number_format($recursoCantidad,0,',','.')."</td>
					<td style='text-align:right'>$ ".number_format($precioUnitario,0,',','.')."</td>
					<td style='text-align:right'>$ ".number_format($precioTotalPre,0,',','.')."</td>";
					$recursoID = $result['recursoID'];
					$partidaID = $result['partidaID'];
                    $sql2 = "SELECT
								persever_LOGOBR.solicitudmaterial.obra_id,
								persever_LOGPRE.presupuestopartida.presupuestopartida_id,
								persever_LOGPRE.capitulo.capitulo_codigo,
								persever_LOGPRE.capitulo.capitulo_nombre,
								persever_LOGPRE.partida.partida_codigo,
								persever_LOGPRE.partida.partida_nombre,
								persever_LOGPRE.presupuestorecursos.recurso_id,
								persever_LOGABA.recurso.recurso_nombre,
								IF(persever_LOGABA.cotizacion.moneda_id = 2,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio) AS compraPrecioUnitario,
								persever_LOGABA.detallecotizacion.detallecotizacion_cantidad as compraCantidad,

								IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) AS compraPrecioTotal
							FROM
								persever_LOGOBR.solicitudmaterial
								INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
								INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
								INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
								INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
								INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
								INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
								INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
								INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
								INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
								INNER JOIN persever_LOGABA.recurso ON persever_LOGPRE.presupuestorecursos.recurso_id = persever_LOGABA.recurso.recurso_id
								INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
								INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha
							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
								AND persever_LOGPRE.presupuestorecursos.recurso_id = $recursoID
								AND persever_LOGPRE.partida.partida_codigo = $partidaID
								ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc, persever_LOGABA.recurso.recurso_id asc";
							$resultado2= $base4->GetRow($sql2);

					if(($resultado2['compraCantidad'])&&($resultado2['compraPrecioTotal'])){
						//$precioUnitarioCompra = $resultado2['compraPrecio'] / $resultado2['compraCantidad'];
						$recursoCantidadCompra = ceil($resultado2['compraCantidad']);
						//$recursoCantidadCompra = number_format($recursoCantidadCompra,0,',','.');
						
						//$diferencia = $result['precioTotalPre'] - $resultado2['compraPrecioTotal'];

						$compraPrecioUnitario = ceil($resultado2['compraPrecioUnitario']);
						
						$compraPrecioTotal = ceil($resultado2['compraPrecioTotal']);

						$valorA = $recursoCantidadCompra * $precioUnitario;
						$valorB = $recursoCantidadCompra * $compraPrecioUnitario;

						$diferencia = $valorA - $valorB;
						$diferencia = ceil($diferencia);
						//$diferencia = "normal";

						if($recursoCantidadCompra > $recursoCantidad){
							$cantidadDif = $recursoCantidadCompra - $recursoCantidad;
							
							$cantidadDifPrecio = $cantidadDif * $compraPrecioUnitario;
							$cantidadDifPrecio = ceil($cantidadDifPrecio);
							
							$diferencia = (0 - $cantidadDifPrecio) + $diferencia;
							$diferencia = ceil($diferencia);
							//$diferencia = "mayor";

						}

						
						// $diferenciaC = 0;
						

$contenido.="			<td style='text-align:center'>".number_format($recursoCantidadCompra,0,',','.')."</td>
						<td style='text-align:right'>$ ".number_format($compraPrecioUnitario,0,',','.')."</td>
						<td style='text-align:right'>$ ".number_format($compraPrecioTotal,0,',','.')."</td>
						<td style='text-align:right'>$ ".number_format($diferencia,0,',','.')."</td>";
					}else{
						$diferencia = 0;
$contenido.="			<td style='text-align:center'>0</td>
						<td style='text-align:right'>$ 0</td>
						<td style='text-align:right'>$ 0</td>
						<td style='text-align:right'>$ ".number_format($diferencia,0,',','.')."</td>";						
					}
						
$contenido.="		
					</tr>
				";
				$recurso = $result['recursoID'];
				$diferenciaA = $diferenciaA + $diferencia;
				$diferenciaC = $diferenciaC + $diferencia;
				
				$diferenciaF = $diferenciaF + $diferencia;
				}
			//$diferenciaA = 2;
			}//fin foreach presupuesto
			// TOTAL PRESUPUESTO
			$sql="SELECT
					SUM(
						(
							persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad
						)* persever_LOGPRE.presupuestorecursos.recurso_precio
					)AS totalPresupuesto
							FROM
							presupuesto
							INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
							INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
							INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
							INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
							WHERE
							presupuesto.proyecto_codigo = $idProyecto
							AND presupuestorecursos.recurso_id > 0
							GROUP BY presupuesto.presupuesto_id
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
				$resultado5= $base4->GetRow($sql);
				
				// ULTIMO SUB TOTAL PARTIDA
				$sqlEsp3="SELECT
							capitulo.capitulo_codigo,
							capitulo.capitulo_nombre,
							partida.partida_codigo,
							partida.partida_nombre,
							SUM((persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad) * persever_LOGPRE.presupuestorecursos.recurso_precio) as totalPartida
							FROM
							presupuesto
							INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
							INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
							INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
							INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
							WHERE
							presupuesto.proyecto_codigo = $idProyecto
							AND partida.partida_codigo = $partida
							AND presupuestorecursos.recurso_id > 0
							GROUP BY partida.partida_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
						
				$resultado10= $base4->GetRow($sqlEsp3);

				// ULTIMO SUB TOTAL CAPITULO
					$sqlEsp4="SELECT
							capitulo.capitulo_codigo,
							capitulo.capitulo_nombre,
							partida.partida_codigo,
							partida.partida_nombre,
							SUM(
								(
									persever_LOGPRE.presupuestorecursos.presupuestorecursos_recursocantidad * persever_LOGPRE.presupuestopartida.presupuestopartida_partidacantidad
								)* persever_LOGPRE.presupuestorecursos.recurso_precio
							)AS totalCapitulo
							FROM
							presupuesto
							INNER JOIN presupuestocapitulo ON presupuestocapitulo.presupuesto_id = presupuesto.presupuesto_id
							INNER JOIN presupuestopartida ON presupuestopartida.presupuestocapitulo_id = presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN presupuestorecursos ON presupuestorecursos.partida_codigo = presupuestopartida.presupuestopartida_id
							INNER JOIN partida ON presupuestopartida.partida_id = partida.partida_codigo
							INNER JOIN capitulo ON capitulo.capitulo_codigo = presupuestocapitulo.capitulo_id
							WHERE
							presupuesto.proyecto_codigo = 90
							AND capitulo.capitulo_codigo = $capitulo
							AND presupuestorecursos.recurso_id > 0
							GROUP BY capitulo.capitulo_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc";
				$resultado11= $base4->GetRow($sqlEsp4);
				//echo $sqlEsp4;
				//ULTIMO SUB TOTAL COMPRA PARTIDA
				$sqlCompra2="SELECT
							persever_LOGPRE.capitulo.capitulo_codigo,
							persever_LOGPRE.capitulo.capitulo_nombre,
							persever_LOGPRE.partida.partida_codigo,
							persever_LOGPRE.partida.partida_nombre,
							persever_LOGPRE.presupuestorecursos.recurso_id,
							SUM(IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad)) AS compraPrecioTotal
							FROM
							persever_LOGOBR.solicitudmaterial
							INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
							INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
							INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
							INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
							INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
							INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
							INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
							INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
							INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
							INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha
							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
								AND persever_LOGPRE.partida.partida_codigo = $partida
							GROUP BY persever_LOGPRE.partida.partida_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc
							";
							$resultado12= $base4->GetRow($sqlCompra2);
				// ULTIMO SUB TOTAL COMPRA CAPITULO
				$sqlCompra="SELECT
							persever_LOGPRE.capitulo.capitulo_codigo,
							persever_LOGPRE.capitulo.capitulo_nombre,
							persever_LOGPRE.partida.partida_codigo,
							persever_LOGPRE.partida.partida_nombre,
							persever_LOGPRE.presupuestorecursos.recurso_id,
							SUM(IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad)) AS totalCompraPrecioCapitulo

							FROM
							persever_LOGOBR.solicitudmaterial
							INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
							INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
							INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
							INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
							INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
							INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
							INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
							INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
							INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
							INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha
							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto
 								AND persever_LOGPRE.capitulo.capitulo_codigo = $capitulo
							GROUP BY persever_LOGPRE.capitulo.capitulo_codigo
							ORDER BY persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_orden asc, persever_LOGPRE.partida.partida_codigo asc
							";
						$resultado13= $base4->GetRow($sqlCompra);

				$sqlTotalCompra = "SELECT
							SUM(IF(persever_LOGABA.cotizacion.moneda_id = 2,(persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad) * persever_lambda.uf.ufvalor,persever_LOGABA.detallecotizacion.detallecotizacion_precio * persever_LOGABA.detallecotizacion.detallecotizacion_cantidad)) AS totalCompraPresupuesto

							FROM
							persever_LOGOBR.solicitudmaterial
							INNER JOIN persever_LOGPRE.presupuestopartida ON persever_LOGPRE.presupuestopartida.presupuestopartida_id = persever_LOGOBR.solicitudmaterial.partida_id
							INNER JOIN persever_LOGOBR.detallesolicitudmaterial ON persever_LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = persever_LOGOBR.solicitudmaterial.solicitudmaterial_id
							INNER JOIN persever_LOGPRE.presupuestorecursos ON persever_LOGPRE.presupuestorecursos.presupuestorecursos_id = persever_LOGOBR.detallesolicitudmaterial.presupuestorecursos_id AND persever_LOGPRE.presupuestorecursos.partida_codigo = persever_LOGPRE.presupuestopartida.presupuestopartida_id
							INNER JOIN persever_LOGABA.detalleprocesocompra ON persever_LOGABA.detalleprocesocompra.detallesolicitudmaterial_id = persever_LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id
							INNER JOIN persever_LOGABA.detallecotizacion ON persever_LOGABA.detallecotizacion.detallecotizacion_id = persever_LOGABA.detalleprocesocompra.detallecotizacion_id
							INNER JOIN persever_LOGABA.detalleordencompra ON persever_LOGABA.detalleordencompra.detalleprocesocompra_id = persever_LOGABA.detalleprocesocompra.procesocompra_id
							INNER JOIN persever_LOGPRE.partida ON persever_LOGPRE.presupuestopartida.partida_id = persever_LOGPRE.partida.partida_codigo
							INNER JOIN persever_LOGPRE.presupuestocapitulo ON persever_LOGPRE.presupuestopartida.presupuestocapitulo_id = persever_LOGPRE.presupuestocapitulo.presupuestocapitulo_id
							INNER JOIN persever_LOGPRE.capitulo ON persever_LOGPRE.presupuestocapitulo.capitulo_id = persever_LOGPRE.capitulo.capitulo_codigo
							INNER JOIN persever_LOGABA.cotizacion ON persever_LOGABA.cotizacion.cotizacion_id = persever_LOGABA.detallecotizacion.cotizacion_id
							INNER JOIN persever_lambda.uf ON DATE_FORMAT(persever_lambda.uf.uffecha,'%Y-%m-%d') = persever_LOGABA.cotizacion.cotizacion_fecha
							WHERE
								persever_LOGOBR.solicitudmaterial.obra_id = $idProyecto";
						$resultado14= $base4->GetRow($sqlTotalCompra);
						//$difSubTotalPartida = $diferenciaA;
						//$difSubTotalCapitulo = $diferenciaC;
						//$difTotalPresupuesto = $resultado5['totalPresupuesto'] - $resultado14['totalCompraPresupuesto'];
						$totalPartidaT = ceil($resultado10['totalPartida']);
						$compraPrecioTotalT = ceil($resultado12['compraPrecioTotal']);
						$totalCapituloT = ceil($resultado11['totalCapitulo']);
						$totalCompraPrecioCapituloT = ceil($resultado13['totalCompraPrecioCapitulo']);
						$totalPresupuestoT = ceil($resultado5['totalPresupuesto']);
						$totalCompraPresupuestoT = ceil($resultado14['totalCompraPresupuesto']);
$contenido.="
				<tr>
					<td colspan='2' style='text-align:right'><b>Sub Total Partida:</b></td>
					<td colspan='4' style='text-align:right'>$ ".number_format($totalPartidaT,0,',','.')."</td>
					<td colspan='3' style='text-align:right'>$ ".number_format($compraPrecioTotalT,0,',','.')."</td>
					<td style='text-align:right'>$ ".number_format($diferenciaA,0,',','.')."</td>
				</tr>
				<tr>
					<td colspan='2' style='text-align:right'><b>Sub Total Capitulo:</b></td>
					<td colspan='4' style='text-align:right'>$ ".number_format($totalCapituloT,0,',','.')."</td>
					<td colspan='3' style='text-align:right'>$ ".number_format($totalCompraPrecioCapituloT,0,',','.')."</td>
					<td style='text-align:right'>$ ".number_format($diferenciaC,0,',','.')."</td>
				</tr>
				<tr>
					<td colspan='2' style='text-align:right'><b>Total Presupuestado:</b></td>
					<td colspan='4' style='text-align:right'>$ ".number_format($totalPresupuestoT,0,',','.')."</td>
					<td colspan='3' style='text-align:right'>$ ".number_format($totalCompraPresupuestoT,0,',','.')."</td>
					<td style='text-align:right'>$ ".number_format($diferenciaF,0,',','.')."</td>
				</tr>
			</table>

	";

?>