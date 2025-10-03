<?php 
include('lib/config.php');


$idProyecto=$_POST['idProyecto'];
$sql="SELECT 
	  ".$prefijo."GESPRO.proyecto.proyecto_nombre,
	  ".$prefijo."GESPRO.proyecto.proyecto_nombrecorto,
	  ".$prefijo."GESPRO.proyecto.proyecto_sigla,
	  ".$prefijo."GESPRO.proyecto.proyecto_codigo, 
	  ".$prefijo."remuneracion.empresa.empresa_nombre,
	  ".$prefijo."remuneracion.empresa.empresa_codigo
	FROM
		  ".$prefijo."GESPRO.proyecto
		  INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
	WHERE
	  ".$prefijo."GESPRO.proyecto.proyecto_codigocopre=$idProyecto";
	$results=$base8->GetArray($sql);
	foreach ($results as $result){
	$proyecto_nombre=$result[proyecto_nombre];
	$empresa_nombre=$result[empresa_nombre];
	$empresa_codigo=$result[empresa_codigo];
	}
	
 if ($_POST["sinretirar"]==1){
 $ticket2=' checked="checked" ';
 $condicion.=" detallecotizacion.detallecotizacion_cantidad * recursoumedida.recursoumedida_factor > (

SELECT
COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0)
FROM
  `".$prefijo."LOGOBR`.`movimientobodega`
  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
WHERE
  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = detalleordencompra.ordencompra_id AND
  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = recurso.recurso_id



  ) AND (

SELECT
COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0)
FROM
  `".$prefijo."LOGOBR`.`movimientobodega`
  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
WHERE
  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = detalleordencompra.ordencompra_id AND
  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = recurso.recurso_id



  ) = 0 AND";
}

 if ($_POST["pendiente"]==1){
 $ticket=' checked="checked" ';
 $condicion.=" SUM(detallecotizacion.detallecotizacion_cantidad) * recursoumedida.recursoumedida_factor > (

SELECT
COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0)
FROM
  `".$prefijo."LOGOBR`.`movimientobodega`
  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
WHERE
  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = detalleordencompra.ordencompra_id AND
  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = recurso.recurso_id



  ) AND (

SELECT
COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0)
FROM
  `".$prefijo."LOGOBR`.`movimientobodega`
  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
WHERE
  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = detalleordencompra.ordencompra_id AND
  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = recurso.recurso_id



  ) > 0 AND";
}

$sql=" SELECT 
				  `".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id,
				  `detallesolicitudmaterial`.detallesolicitudmaterial_cantidad,
				  `".$prefijo."LOGABA`.`recurso`.recurso_nombre,
				  `".$prefijo."LOGPRE`.`partida`.partida_nombre,
  				   ".$prefijo."LOGABA.detallecotizacion.material_id,
  				   detallesolicitudmaterial.detallesolicitudmaterial_id,
  				   ".$prefijo."LOGABA.detallecotizacion.umedida_id
				FROM
				  `".$prefijo."LOGABA`.`detalleordencompra`
				  INNER JOIN `".$prefijo."LOGABA`.`ordencompra` ON (`".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id)
				  INNER JOIN `".$prefijo."LOGABA`.`detallecotizacion` ON (`".$prefijo."LOGABA`.`detalleordencompra`.detallecotizacion_id = `".$prefijo."LOGABA`.`detallecotizacion`.detallecotizacion_id)
				  INNER JOIN `detallesolicitudmaterial` ON (`".$prefijo."LOGABA`.`detallecotizacion`.detallesolicitudmaterial_id = `detallesolicitudmaterial`.detallesolicitudmaterial_id)
				  INNER JOIN `solicitudmaterial` ON (`detallesolicitudmaterial`.solicitudmaterial_id = `solicitudmaterial`.solicitudmaterial_id)
				  INNER JOIN `".$prefijo."LOGABA`.`recurso` ON (`".$prefijo."LOGABA`.`detallecotizacion`.material_id = `".$prefijo."LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`presupuestopartida` ON (`solicitudmaterial`.partida_id = `".$prefijo."LOGPRE`.`presupuestopartida`.presupuestopartida_id)
				  INNER JOIN `".$prefijo."LOGPRE`.`partida` ON (`".$prefijo."LOGPRE`.`presupuestopartida`.partida_id = `".$prefijo."LOGPRE`.`partida`.partida_codigo)
				WHERE
				  `solicitudmaterial`.obra_id = '$idProyecto' ";
		if ($_REQUEST["recurso_nombre"]){
		$sql.=" AND `".$prefijo."LOGABA`.`recurso`.recurso_nombre LIKE '%".$_REQUEST['recurso_nombre']."%' ";
		}
		
		if ($_REQUEST["ordencompra_id"] && $_REQUEST["ordencompra_id"]<>0){
		$sql.=" AND `".$prefijo."LOGABA`.`detalleordencompra`.ordencompra_id = '".$_REQUEST['ordencompra_id']."' ";
		}
		
		if ($_REQUEST["partida_nombre"]){
		$sql.=" AND `".$prefijo."LOGPRE`.`partida`.partida_nombre LIKE '%".$_REQUEST['partida_nombre']."%' ";
		}		  
				  
		 $sql.="ORDER BY
				  `".$prefijo."LOGABA`.`ordencompra`.ordencompra_id,
				  `".$prefijo."LOGABA`.`recurso`.recurso_nombre";			
				  
		$resultado=$base8->Execute($sql);
		$cantidadregistro=$resultado->RecordCount();
		$results=$base8->GetArray($sql);	



class PDF extends FPDF{ 
	function Header(){
	global $proyecto_nombre;
	global $empresa_nombre;
	$this->SetFont("Arial","B",12);
		$this->Cell(164,6,"ESTADO ORDENES DE COMPRA",'1',0,'C',0);
	   $this->SetFont("Arial","B",6);
	   $this->Cell(30,6,"N ".utf8_decode('º')." DE PAGINA".$this->PageNo().'/{nb}',"RTB",0,'R',0);
	   $this->Ln(8);
	   $this->Cell(30,3,"NOMBRE EMPRESA",1,0,'L',0);
	   $this->Cell(80,3,$empresa_nombre,1,0,'L',0);
	   $this->Cell(49,5,"",0,0,'C',0);
	   $this->Ln(3);
		
	   $this->Cell(30,3,"OBRA",1,0,'L',0);
	   $this->Cell(80,3,$proyecto_nombre,1,0,'L',0);
	   $this->Ln(3);
	   
	   $this->SetFont("Arial","B",6);	  
	   $this->SetFillColor(184,224,255);
	   
	   /* if($_POST["pendiente"] || $_POST["sinretirar"] || $_POST["start_date"] || $_POST["recurso_nombre"] || $_POST["idProveedor"] || $_POST["movimientobodega_foliodoc"] || $_POST["tipomovimiento_id"] || $_POST["documento_codigo"]  || $_POST["ordencompra_id"] || $_POST["partida_nombre"]){ */
	    if ($_POST["partida_nombre"]){
		$this->Cell(30,3,"PARTIDA",1,0,'L',0);
	   $this->Cell(80,3,$_POST["partida_nombre"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   
	    if ($_POST["recurso_nombre"]){
		$this->Cell(30,3,"RECURSO NOMBRE",1,0,'L',0);
	   $this->Cell(80,3,$_POST["recurso_nombre"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   
	    if ($_POST["ordencompra_id"]){
	   $this->Cell(30,3,"N".utf8_decode('º')." ORDEN",1,0,'L',0);
	   $this->Cell(80,3,$_POST["ordencompra_id"],1,0,'L',0);
	   $this->Ln(3);
	   }
	   if ($_POST["pendiente"]){
	   
	   $this->Cell(30,3,"FILTRADO POR",1,0,'L',0);
	   $this->Cell(80,3,"Pendiente",1,0,'L',0);
	   $this->Ln(3);
	   }
	  if ($_POST["sinretirar"]){
	  
	   $this->Cell(30,3,"FILTRADO POR",1,0,'L',0);
	   $this->Cell(80,3,"Sin Retirar",1,0,'L',0);
	   $this->Ln(5);
	  }
	   
	 $this->Cell(110,5,"","0",0,'C',0);
	 $this->Cell(24,5,"SOLICITADO","1",0,'C',1);
	 $this->Cell(36,5,"INGRESADO BODEGA","1",0,'C',1);
	 $this->Cell(24,5,"PENDIENTE","1",0,'C',1);
	 $this->Cell(50,5,"","0",0,'C',0);
	 $this->Ln(5);
	 $this->Cell(10,5,"N".utf8_decode('º')." Orden","1",0,'C',1);
	 $this->Cell(50,5,"Recurso ","1",0,'C',1);
	 $this->Cell(50,5,"Partida","1",0,'C',1);
	 $this->Cell(12,5,"Cantidad","1",0,'C',1);
	 $this->Cell(12,5,"U.M.","1",0,'C',1);
	 $this->Cell(12,5,"Cantidad","1",0,'C',1);
	 $this->Cell(12,5,"U.M.","1",0,'C',1);
	 $this->Cell(12,5,"Precio","1",0,'C',1);
	 $this->Cell(12,5,"Cantidad","1",0,'C',1);
	 $this->Cell(12,5,"Precio","1",0,'C',1);
	 $this->Ln(5);
	}
	
	
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}




$pdf=new PDF();
$pdf->AliasNbPages();


$pdf->AddPage('P');	


   
  
  $pdf->SetFont("Arial","B",4);	
  $pdf->SetFillColor(255,255,255); 
//foreach ($results as $result){
$sumaPrecioUnitario=number_format(($result['preciounitario']*$result['FIELD_3']),2,",","")+$sumaPrecioUnitario;
//$sumaPrecioUnitarioPendiente=number_format(($result['preciounitario']*($result['FIELD_1']-$result['FIELD_3'])),2,",","")+$sumaPrecioUnitarioPendiente;
/* if($_POST["pendiente"] || $_POST["sinretirar"] || $_POST["start_date"] || $_POST["recurso_nombre"] || $_POST["idProveedor"] || $_POST["movimientobodega_foliodoc"] || $_POST["tipomovimiento_id"] || $_POST["documento_codigo"]  || $_POST["ordencompra_id"] || $_POST["partida_nombre"]){ */
				$cantidadRegs++;
				
	$sql= " SELECT 
					  `".$prefijo."LOGABA`.`umedida`.umedida_corto
					FROM
					  `".$prefijo."LOGABA`.`umedida`
					  INNER JOIN `".$prefijo."LOGABA`.`recursoumedida` ON (`".$prefijo."LOGABA`.`umedida`.umedida_id = `".$prefijo."LOGABA`.`recursoumedida`.umedida_id)
					WHERE
					  `".$prefijo."LOGABA`.`recursoumedida`.recurso_id = '".$result['material_id']."' AND 
					  `".$prefijo."LOGABA`.`recursoumedida`.recursoumedida_tipo = 'P'";
			$solicitadoUm= $base8->GetOne($sql);
			//print $sql;
			
			$sql="  SELECT 
					  `detallesolicitudmaterial`.detallesolicitudmaterial_cantidad
					FROM
					  `detallesolicitudmaterial`
					WHERE
					  `detallesolicitudmaterial`.detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$solicitadoCant= $base8->GetOne($sql);
			
			$sql = "SELECT
					COALESCE(SUM(`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_cantidadbase),0) AS FIELD_3
					FROM
					  `".$prefijo."LOGOBR`.`movimientobodega`
					  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
					WHERE
					  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."' AND
					  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id ='".$result['material_id']."'";
				$ingresado= $base8->GetOne($sql); 
			
				//print $sql;
				$sql = "SELECT
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.umedida_idbase
					FROM
					  `".$prefijo."LOGOBR`.`movimientobodega`
					  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodegadetalle` ON (`".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id)
					WHERE
					  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."' AND
					  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id ='".$result['material_id']."'";
				$umIng= $base8->GetOne($sql);  
				
				$sql= " SELECT 
						  `".$prefijo."LOGABA`.`umedida`.umedida_corto
						FROM
						  `".$prefijo."LOGABA`.`umedida`
						WHERE
						  `".$prefijo."LOGABA`.`umedida`.umedida_id = $umIng";
				$ingresadoUM= $base8->GetOne($sql);	
				
					$sql =" SELECT 
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodegadetalle_punitario
						FROM
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`
						  INNER JOIN `".$prefijo."LOGOBR`.`movimientobodega` ON (`".$prefijo."LOGOBR`.`movimientobodegadetalle`.movimientobodega_id = `".$prefijo."LOGOBR`.`movimientobodega`.movimientobodega_id)
						WHERE
						  `".$prefijo."LOGOBR`.`movimientobodegadetalle`.recurso_id = '".$result['material_id']."' AND 
						  `".$prefijo."LOGOBR`.`movimientobodega`.ordencompra_id = '".$result['ordencompra_id']."'";
				$precioUnitario= $base2->GetOne($sql);	
				
				if($precioUnitario == '' || $precioUnitario == 0){
					$sql =" SELECT 
							  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento AS precio
							FROM
							  `detalleordencompra`
							  INNER JOIN detallecotizacion ON (`detalleordencompra`.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
							WHERE
							  `detalleordencompra`.ordencompra_id = '".$result['ordencompra_id']."' AND 
							  detallecotizacion.material_id = '".$result['material_id']."'";
					$precioUnitario= $base2->GetOne($sql);	
				}	
			
				//print '<br>'.$solicitadoUM;			
				
				
				$cantidadFactor=$result['detallecotizacion_cantidad']*$ingresadoUM[1];
				if ($solicitadoUM[1]<>$ingresadoUM[1]){
				$cantidadFactor=$result['detallecotizacion_cantidad']*$solicitadoUM[1];
				}				 

				$cantidadRegs++;
				//$sumaPrecioUnitario=number_format(($result['preciounitario']*$ingresado),2,",","")+$sumaPrecioUnitario;
				//$sumaPrecioUnitarioPendiente=number_format(($result['preciounitario']*($cantidadFactor-$ingresado)),2,",","")+$sumaPrecioUnitarioPendiente;
				//$cantPend= ($result['detallecotizacion_cantidad'] / $solicitadoUM[1]) - $ingresado;
				//$valorPend = $cantPend * $result['preciounitario'];
				
				$precioIngresado = $precioUnitario * $ingresado;
				$cantPend = $solicitadoCant - $ingresado;
				$totalPend = $cantPend * $precioUnitario;
							
				
  $pdf->Cell(10,3,$result['ordencompra_id'],"1",0,'C',1);
  $pdf->Cell(50,3,$result['recurso_nombre',"1",0,'L',1);
  $pdf->Cell(50,3,$result['partida_nombre'],"1",0,'L',1);
  $pdf->Cell(12,3,number_format($solicitadoCant,2,",","."),"1",0,'R',1);
  $pdf->Cell(12,3,$solicitadoUm,"1",0,'L',1);
  $pdf->Cell(12,3,number_format($ingresado,2,",","."),"1",0,'R',1);
  $pdf->Cell(12,3,$ingresadoUM,"1",0,'L',1);
  $pdf->Cell(12,3,number_format($precioIngresado,0,",","."),"1",0,'R',1);
  $pdf->Cell(12,3,number_format($cantPend,2,",","."),"1",0,'R',1);
  $pdf->Cell(12,3,number_format($solicitadoUm,2,",","."),"1",0,'R',1);
  $pdf->Ln(3);

				
				//}
			$sumaPrecioUnitario = $sumaPrecioUnitario + $precioIngresado;
			$sumaPrecioUnitarioPendiente = $sumaPrecioUnitarioPendiente + $totalPend;

}
 $pdf->SetFillColor(204,204,204);
  $pdf->Cell(158,3,"TOTAL","1",0,'R',1);
 $pdf->Cell(12,3,number_format($sumaPrecioUnitario,2,",","."),"1",0,'R',1);
 $pdf->Cell(12,3,"","1",0,'R',1);
 $pdf->Cell(12,3,number_format($sumaPrecioUnitarioPendiente,2,",","."),"1",0,'R',1);
  $pdf->Ln(3);
$pdf -> Output('estadoOrdenesCompra'.date("d-m-Y").'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.	 			  

?>