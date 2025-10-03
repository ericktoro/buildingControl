<?
include ("lib/config.php");
/*header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=archivo.xls");
header("Pragma: no-cache");
header("Expires: 0");*/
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

//$proyectoNombre = $proyecto['proyecto_nombre'];
//$empresaNombre = $proyecto['empresa_nombre'];

$_SESSION['info_presupuesto']['empresaNombre']=$proyecto['empresa_nombre']; 
$_SESSION['info_presupuesto']['proyectoNombre']=$proyecto['proyecto_nombre'];
$_SESSION['info_presupuesto']['fechaHoy']=date("d-m-Y");

class PDF extends FPDF
{
    
	function Header()
	{


	$this->SetFont("Arial","B",10);
	$this->Cell( 100,4,'',0,0,'L',0);
	$this->Cell( 18,4,'',0,0,'L',0);
	$this->Cell( 120,4,$_SESSION['info_presupuesto']['empresaNombre'],1,0,'C',0);
	$this->Ln();

	$this->SetFont("Arial","B",6);
	$this->Cell( 100,4,'',0,0,'L',0);
	$this->Cell( 18,4,'',0,0,'L',0);
	$this->Cell( 120,4,'Proyecto: '.$_SESSION['info_presupuesto']['proyectoNombre'],1,0,'C',0);
	$this->Ln();
	

	$this->Cell( 100,4,$proyecto_nombre,0,0,'L',0);
	$this->Cell( 18,4,'',0,0,'L',0);	
	$this->Cell( 120,4,'Fecha: '.$_SESSION['info_presupuesto']['fechaHoy'],1,0,'C',0);
	$this->Ln();
	
	$this->SetFont("Arial","B",6);
	$this->Cell(118,4,"",0,0,'C',0);
	$this->Cell(120,4,"Informe de presupuesto",1,0,'C',0);
	
	$this->Ln();
	$this->Ln();
	
	// columna en blanco para numero y nombre de capitulo, partida y recurso
	$this->Cell(86,4,"","BR",0,'C',0);
	// columna para lo presupuestado
	$this->Cell(110,4,"Presupuestado","LTBR",0,'C',0);
	// columna para lo comprado
	$this->Cell(90,4,"Comprado","LTBR",0,'C',0);
	// columna para la diferencia
	$this->Cell(40,4,"","LB",0,'C',0);
	// Salto de linea
	$this->Ln();
	
	// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
	$this->Cell(20,4,"","LTBR",0,'C',0);
	$this->Cell(66,4,"Descripcion de Partida","LTBR",0,'C',0);
	// columna para los detalles de lo presupuestado
	$this->Cell(20,4,"UM","LBR",0,'C',0);
	$this->Cell(20,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(35,4,"Precio Unitario","LBR",0,'C',0);
	$this->Cell(35,4,"Precio Total","LBR",0,'C',0);
	// columna para los detalles de lo comprado
	$this->Cell(20,4,"Cantidad","LBR",0,'C',0);
	$this->Cell(35,4,"Precio Unitario","LBR",0,'C',0);
	$this->Cell(35,4,'Precio Total',"LBR",0,'C',0);
	// columna para la difetencia
	$this->Cell(40,4,'Diferencia',"LBR",0,'C',0);
	
	$this->Ln(4);
    //$ruta=IMAGENES_DIR."copia.jpg";$this->Image($ruta,30,50);$this->SetY(-260);
    
	}
}
	 
$pdf = new PDF('L','mm','Legal'); // Creamos una instancia de la clase HTML2FPDF	 

$pdf->AddPage(); // Creamos una pagina

$pdf->SetFont("Arial","",6);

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
					if($resultado9['compraPrecioTotal']){
						$ultimoSubTotalPartidaCompra = ceil($resultado9['compraPrecioTotal']);
						//$difSubTotalPartida = $resultado8['totalPartida'] - $ultimoSubTotalPartidaCompra;
					}
					else{
						$ultimoSubTotalPartidaCompra = 0;
						//$difSubTotalPartida = $resultado8['totalPartida'];
					}

				// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
				$pdf->Cell(86,4,"Sub Total Partida","LTBR",0,'R',0);
				// columna para los detalles de lo presupuestado
				$pdf->Cell(110,4,"$ ".number_format($totalPartida,0,',','.'),"LBR",0,'R',0);
				// columna para los detalles de lo comprado
				$pdf->Cell(90,4,"$ ".number_format($ultimoSubTotalPartidaCompra,0,',','.'),"LBR",0,'R',0);
				// columna para la difetencia
				$pdf->Cell(40,4,"$ ".number_format($diferenciaA,0,',','.'),"LBR",0,'R',0);
				$pdf->Ln(4);

				} // FIN if($numeroPar!=0)

				$totalCapitulo = ceil($resultado3['totalCapitulo']);
				// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
				$pdf->Cell(86,4,"Sub Total Capitulo","LTBR",0,'R',0);
				// columna para los detalles de lo presupuestado
				$pdf->Cell(110,4,"$ ".number_format($totalCapitulo,0,',','.'),"LBR",0,'R',0);
				

				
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
					//$difSubTotalCapitulo = $resultado3['totalCapitulo'] - $totalCompraPrecioCapitulo;
				// columna para los detalles de lo comprado
				$pdf->Cell(90,4,"$ ".number_format($totalCompraPrecioCapitulo,0,',','.'),"LBR",0,'R',0);
				// columna para la difetencia
				$pdf->Cell(40,4,"$ ".number_format($diferenciaC,0,',','.'),"LBR",0,'R',0);

				}else{
				// columna para los detalles de lo comprado
				$pdf->Cell(90,4,"$ 0","LBR",0,'R',0);
				// columna para la difetencia
				$pdf->Cell(40,4,"$ 0","LBR",0,'R',0);

				}
			$pdf->Ln(4);
	

		}// FIN TOTALIZAR EL CAPITULO
		// SE ESCRIBEN LOS NUEVOS CAPITULOS
		$numeroCap = $numeroCap +1;
		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(20,4,$numeroCap,"LTBR",0,'L',0);
		$pdf->Cell(66,4,$result['capituloNombre'],"LTBR",0,'L',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(110,4,"","LBR",0,'C',0);
		// columna para los detalles de lo comprado
		$pdf->Cell(90,4,"","LBR",0,'C',0);
		// columna para la difetencia
		$pdf->Cell(40,4,"","LBR",0,'C',0);
		
		$pdf->Ln(4);

		$capitulo = $result['capituloID'];
		$numeroPar = 0;
		$diferenciaC = 0;
		}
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

		$numeroPar = $numeroPar +1;
	if(($partida == $resultado4['partida_codigo'])&&($numeroPar>1)){
		$totalPartida = ceil($resultado4['totalPartida']);
		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(86,4,"Sub Total Partida","LTBR",0,'R',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(110,4,"$ ".number_format($totalPartida,0,',','.'),"LBR",0,'R',0);

			// SUB TOTAL COMPRA POR PARTIDA
			$sqlCompra="SELECT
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
					$resultado6= $base4->GetRow($sqlCompra);
				if($resultado6['compraPrecioTotal']){
					$totalCompraPrecio = ceil($resultado6['compraPrecioTotal']);
					//$difSubTotalPartida = $resultado4['totalPartida'] - $totalCompraPrecio;
					$totalPartida = ceil($resultado4['totalPartida']);
					
					// columna para los detalles de lo comprado
					$pdf->Cell(90,4,"$ ".number_format($totalCompraPrecio,0,',','.'),"LBR",0,'R',0);
					// columna para la difetencia
					$pdf->Cell(40,4,"$ ".number_format($diferenciaA,0,',','.'),"LBR",0,'R',0);

				}else{
					// columna para los detalles de lo comprado
					$pdf->Cell(90,4,"$ 0","LBR",0,'R',0);
					// columna para la difetencia
					$pdf->Cell(40,4,"$ 0","LBR",0,'R',0);

				}
				$pdf->Ln(4);

	}

			
			// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
			$pdf->Cell(20,4,$numeroCap.".".$numeroPar,"LTBR",0,'L',0);
			$pdf->Cell(66,4,$result['partidaNombre'],"LTBR",0,'L',0);
			// columna para los detalles de lo presupuestado
			$pdf->Cell(110,4,"","LBR",0,'C',0);
			// columna para los detalles de lo comprado
			$pdf->Cell(90,4,"","LBR",0,'C',0);
			// columna para la difetencia
			$pdf->Cell(40,4,"","LBR",0,'C',0);
			
			$pdf->Ln(4);	

		$partida = $result['partidaID'];
		
		$numeroRec = 0;
		$diferenciaA = 0;
		}
		if(($capitulo == $result['capituloID'])&&($partida==$result['partidaID'])&&($recurso!=$result['recursoID'])){
		$numeroRec = $numeroRec + 1;
		$recursoCantidad = ceil($result['recursoCantidadPre']);
		//$recursoCantidad = number_format($recursoCantidad,0,',','.');
		
		//$recursoCantidad = str_replace('.',',',$result['recursoCantidadPre']); 
		$precioUnitario = ceil($result['precioUnitarioPre']);
		$precioTotalPre = ceil($result['precioTotalPre']);
		
		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(20,4,$numeroCap.".".$numeroPar.".".$numeroRec,"LTBR",0,'L',0);
		$pdf->Cell(66,4,$result['recursoNombre'],"LTBR",0,'L',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(20,4,$result['UM'],"LBR",0,'C',0);
		$pdf->Cell(20,4,number_format($recursoCantidad,0,',','.'),"LBR",0,'C',0);
		$pdf->Cell(35,4,number_format($precioUnitario,0,',','.'),"LBR",0,'C',0);
		$pdf->Cell(35,4,number_format($precioTotalPre,0,',','.'),"LBR",0,'C',0);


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
				$compraPrecioUnitario = ceil($resultado2['compraPrecioUnitario']);
				$compraPrecioTotal = ceil($resultado2['compraPrecioTotal']);
				//$recursoCantidadCompra = number_format($recursoCantidadCompra,0,',','.');
				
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

				// columna para los detalles de lo comprado
				$pdf->Cell(20,4,number_format($recursoCantidadCompra,0,',','.'),"LBR",0,'C',0);
				$pdf->Cell(35,4,"$ ".number_format($compraPrecioUnitario,0,',','.'),"LBR",0,'R',0);
				$pdf->Cell(35,4,"$ ".number_format($compraPrecioTotal,0,',','.'),"LBR",0,'R',0);
				// columna para la difetencia
				$pdf->Cell(40,4,"$ ".number_format($diferencia,0,',','.'),"LBR",0,'R',0);
			}else{
				$diferencia = 0;
				// columna para los detalles de lo comprado
				$pdf->Cell(20,4,"0","LBR",0,'C',0);
				$pdf->Cell(35,4,"$ 0","LBR",0,'R',0);
				$pdf->Cell(35,4,"$ 0","LBR",0,'R',0);
				// columna para la difetencia
				$pdf->Cell(40,4,"$ ".number_format($diferencia,0,',','.'),"LBR",0,'R',0);					
			}
				
			$pdf->Ln(4);

		$recurso = $result['recursoID'];
		$diferenciaA = $diferenciaA + $diferencia;
		$diferenciaC = $diferenciaC + $diferencia;
		
		$diferenciaF = $diferenciaF + $diferencia;
		}
	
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
		$difSubTotalPartida = $resultado10['totalPartida'] - $resultado12['compraPrecioTotal'];
		$difSubTotalCapitulo = $resultado11['totalCapitulo'] - $resultado13['totalCompraPrecioCapitulo'];
		$difTotalPresupuesto = $resultado5['totalPresupuesto'] - $resultado14['totalCompraPresupuesto'];

		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(86,4,"Sub Total Partida","LTBR",0,'R',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(110,4,"$ ".number_format($resultado10['totalPartida'],0,',','.'),"LBR",0,'R',0);
		// columna para los detalles de lo comprado
		$pdf->Cell(90,4,"$ ".number_format($resultado12['compraPrecioTotal'],0,',','.'),"LBR",0,'R',0);
		// columna para la difetencia
		$pdf->Cell(40,4,"$ ".number_format($diferenciaA,0,',','.'),"LBR",0,'R',0);
		$pdf->Ln(4);

		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(86,4,"Sub Total Capitulo","LTBR",0,'R',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(110,4,"$ ".number_format($resultado11['totalCapitulo'],0,',','.'),"LBR",0,'R',0);
		// columna para los detalles de lo comprado
		$pdf->Cell(90,4,"$ ".number_format($resultado13['totalCompraPrecioCapitulo'],0,',','.'),"LBR",0,'R',0);
		// columna para la difetencia
		$pdf->Cell(40,4,"$ ".number_format($diferenciaC,0,',','.'),"LBR",0,'R',0);
		$pdf->Ln(4);

		// columna para los detalles de los numeros y nombre de capitulo, partida y recurso
		$pdf->Cell(86,4,"Total Presupuestado","LTBR",0,'R',0);
		// columna para los detalles de lo presupuestado
		$pdf->Cell(110,4,"$ ".number_format($resultado5['totalPresupuesto'],0,',','.'),"LBR",0,'R',0);
		// columna para los detalles de lo comprado
		$pdf->Cell(90,4,"$ ".number_format($resultado14['totalCompraPresupuesto'],0,',','.'),"LBR",0,'R',0);
		// columna para la difetencia
		$pdf->Cell(40,4,"$ ".number_format($diferenciaF,0,',','.'),"LBR",0,'R',0);
		$pdf->Ln(4);


$pdf -> Output('informe.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� ?>