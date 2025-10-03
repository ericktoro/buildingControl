<?
include('lib/config.php');
//$base4->debug=true;
$idProceso = $_GET['idProceso'];
$idProveedor = $_GET['idProveedor'];
$comentario = $_GET['comentario'];

     $hora=date('H:m:s');
     $fecha=date('d/m/Y');
	 
class PDF extends FPDF{ 
	function Header(){
	
		$this->SetFont("Arial","B",7);
	}
	
	
	function Footer(){
		//$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		//$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}	 
	 
$pdf=new PDF();
$pdf->AliasNbPages();

     
    session_start();
	$nombreUsuario=$_SESSION["datos_user"]["personal_usuariosistema"];
	
	 $sql="SELECT d.*, p.* 
     	   FROM ".$prefijo."LOGABA.detallecotizaciontempproveedor AS d 
     	   JOIN ".$prefijo."logistica.proveedor AS p ON d.proveedor_id = p.proveedor_id  
		   WHERE d.procesocompra_id = '$idProceso' AND d.usuario_id = '$nombreUsuario'";
	 $results2=$base2->GetArray($sql);

	foreach ($results2 as $result2){
	
  	 
  	 $sql="SELECT DISTINCT 
			  (ds.detallesolicitudmaterial_id) AS detallesolicitudmaterial_id,
			  ds.presupuestorecursos_id,
			  ds.recursoreferido_id,
			  ds.detallesolicitudmaterial_raiz,
			  s.partida_id,
			  smv.solicitudmaterial_id
			FROM
			  ".$prefijo."LOGOBR.detallesolicitudmaterial ds
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterial s ON (ds.solicitudmaterial_id = s.solicitudmaterial_id)
			  INNER JOIN ".$prefijo."LOGOBR.solicitudmaterialvisacion smv ON (s.solicitudmaterial_id = smv.solicitudmaterial_id)
			  INNER JOIN detalleprocesocompra ON (ds.detallesolicitudmaterial_id = detalleprocesocompra.detallesolicitudmaterial_id)
			WHERE
			  detalleprocesocompra.procesocompra_id = '$idProceso' AND 
			  detalleprocesocompra.detalleprocesocompra_estado = 0";
	 $results=$base2->GetArray($sql);

	 //////////////////////
	 
	 $sql="SELECT DISTINCT(p.proyecto_nombre) AS obra FROM LOGABA.detalleprocesocompra AS dpc 
	 	   JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial AS dsm ON dpc.detallesolicitudmaterial_id = dsm.detallesolicitudmaterial_id 
	 	   JOIN ".$prefijo."LOGOBR.solicitudmaterial AS s ON dsm.solicitudmaterial_id = s.solicitudmaterial_id
		   JOIN ".$prefijo."GESPRO.proyecto AS p ON s.obra_id = p.proyecto_codigo 
	 	   WHERE dpc.procesocompra_id = '$idProceso'";
	 $obra= $base2->GetOne($sql);
	 
	 //////////////////////
	 
	 $sql="SELECT * FROM empresa WHERE empresa_codigo = 10";
	 $empresa=$base3->GetRow($sql);
	 
	 $sql="SELECT CONCAT(personal_nombre,' ', personal_apaterno) AS nombre FROM personal WHERE personal_usuariosistema = '$nombreUsuario'";
	 $nombre=$base3->GetOne($sql);
	 	 
	 
$pdf->AddPage('P'); // Creamos una pagina
$pdf->SetMargins(15, 15, 15, 15);
$pdf->SetFont("Arial","U",10);

//titulo
$pdf->Cell(190,6,"FORMULARIO DE COTIZACION DE MATERIALES",0,0,'C',0);
$pdf->Ln();
$pdf->Ln();

//cuerpo

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"EMP",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,strtoupper($empresa['empresa_nombre']),0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"Fecha / Hora",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$fecha." ".$hora,0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Fono",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$empresa['empresa_fononumero'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"Fax",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Obra",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$obra,0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"",0,0,'L',0);
$pdf->Cell(3,6,"",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,"",0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Senores",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$result2['proveedor_nombre'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"RUT",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,formatoNumero($result2['proveedor_rut'])."-".$result2['proveedor_dv'],0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Direccion",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$result2['proveedor_direccion'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"Telefono",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$result2['proveedor_fononumero'],0,0,'L',0);
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"AT. Senor",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$result2['proveedor_contacto'],0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"Fax",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$result2['proveedor_faxnumero'],0,0,'L',0); 
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(32,6,"Proceso Compra",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(80,6,$idProceso,0,0,'L',0);
$pdf->SetFont("Arial","B",8);
$pdf->Cell(20,6,"Cotizador",0,0,'L',0);
$pdf->Cell(3,6,":",0,0,'C',0);
$pdf->SetFont("Arial","",8);
$pdf->Cell(60,6,$nombre,0,0,'L',0);
$pdf->Ln();
$pdf->Ln();

$pdf->SetFont("Arial","",8);
$pdf->Cell(200,6,"Por Medio de la presente solicitamos a ustedes, cotizar para nuestra empresa el siguiente material:",0,0,'L',0);
$pdf->Ln();
$pdf->Ln();

$pdf->SetFont("Arial","B",8);
$pdf->Cell(25,6,"N",1,0,'L',0);
$pdf->Cell(60,6,"DESCRIPCION",1,0,'C',0);
$pdf->Cell(30,6,"UM",1,0,'C',0);
$pdf->Cell(32,6,"CANTIDAD",1,0,'C',0);
$pdf->Cell(30,6,"DE",1,0,'L',0);
$pdf->Ln();


///////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////SUMAR TOTAL CAPITULOS ////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////
 	 $x=1; 	 
     foreach($results AS $result)
     {	
     if($result['recursoreferido_id'] == 0){
     		if($result['detallesolicitudmaterial_raiz'] == 1){  		 		
		 		$sql=" SELECT pr.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
			 	   FROM ".$prefijo."LOGPRE.presupuestorecursos AS pr
			 	   JOIN ".$prefijo."LOGABA.recurso AS r ON pr.recurso_id = r.recurso_id 
			 	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
			 	   WHERE presupuestorecursos_id = '".$result['presupuestorecursos_id']."' ";
				$recurso=$base8->GetRow($sql);
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 2){
     			$sql=" SELECT pr2.*, r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos2 AS pr2 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr2.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id2 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		if($result['detallesolicitudmaterial_raiz'] == 3){
     			$sql=" SELECT pr3.*, r.recurso_nombre, r.recurso_id, u.umedida_corto , u.umedida_nombre 
     				   FROM ".$prefijo."LOGPRE.presupuestorecursos3 AS pr3 
     				   JOIN ".$prefijo."LOGABA.recurso AS r ON pr3.recurso_id = r.recurso_id 
			 	   	   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id
			 	   	   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id
     				   WHERE pr2.presupuestorecursos_id3 = '".$result['presupuestorecursos_id']."' ";
		 		$recurso=$base8->GetRow($sql);   			
     		}
     		
     	}	
     	else{
     	
			$sql=" SELECT r.recurso_nombre, r.recurso_id, u.umedida_corto, u.umedida_nombre  
				   FROM ".$prefijo."LOGABA.recurso AS r 
				   JOIN ".$prefijo."LOGABA.recursoumedida AS rm ON r.recurso_id = rm.recurso_id 
				   JOIN ".$prefijo."LOGABA.umedida AS u ON u.umedida_id = rm.umedida_id 
				   WHERE r.recurso_id = '".$result['recursoreferido_id']."' ";
		 	$recurso=$base8->GetRow($sql);
     	}	 
     	
     		$sql="SELECT p.partida_nombre FROM partida AS p 
     		  	  JOIN presupuestopartida AS pp ON p.partida_codigo = pp.partida_id
     			  WHERE pp.presupuestopartida_id = '".$result['partida_id']."'";
     		$partida=$base4->GetOne($sql);

     		$sql="SELECT COUNT(solicitudmaterialvisacion_id) FROM solicitudmaterialvisacion  
     		WHERE solicitudmaterial_id = '".$result['solicitudmaterial_id']."' AND solicitudmaterialvisacion_comentario != ''";
			$comentarios= $base8->GetOne($sql);
			
			$sql="SELECT detalleprocesocompra_cantidad  
				  FROM detalleprocesocompra 
				  WHERE detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$cantidadProcCom= $base2->GetOne($sql);

			$sql="SELECT detalleprocesocompra_id FROM detalleprocesocompra 
				  WHERE detallesolicitudmaterial_id = '".$result['detallesolicitudmaterial_id']."'";
			$idDetalleCompra= $base2->GetOne($sql);
			$sql ="SELECT CONCAT(u.umedida_nombre,' - ',rm.recursoumedida_factor), u.umedida_id FROM recursoumedida AS rm 
				   JOIN umedida AS u ON rm.umedida_id = u.umedida_id 
				   WHERE rm.recurso_id = '".$recurso['recurso_id']."' AND rm.recursoumedida_tipo = 'S' ";
			$umedidas= $base2->Execute($sql);

			$sql="SELECT detallecotizaciontemp_cantidad, umedida_id FROM detallecotizaciontemp WHERE detalleprocesocompra_id = '$idDetalleCompra'";
			$temporales= $base2->GetRow($sql);
			
			$sql="SELECT u.umedida_nombre AS nombre FROM umedida AS u 
			JOIN recursoumedida AS rm ON u.umedida_id = rm.umedida_id 
			JOIN detallecotizaciontemp AS d ON rm.umedida_id = d.umedida_id 
			WHERE u.umedida_id = '".$temporales['umedida_id']."' AND rm.recurso_id='".$recurso['recurso_id']."'";
			$nombreMedida= $base2->GetOne($sql);

			$cantFinal = $temporales['detallecotizaciontemp_cantidad'] * 1;
			if($cantFinal == 0) { $cantFinal=$cantidadProcCom; $nombreMedida=$recurso['umedida_nombre']; $nombreMedida2=''; $cantidadProcCom=''; }
			else{ $nombreMedida2=$recurso['umedida_nombre'];  }
			
			
			
			$pdf->SetFont("Arial","",8);
			$pdf->Cell(25,6,$x,1,0,'L',0);
			$pdf->Cell(60,6,$recurso['recurso_nombre'],1,0,'L',0);
			$pdf->Cell(30,6,$nombreMedida,1,0,'C',0);
			$pdf->Cell(32,6,formatoNumero2($cantFinal,5),1,0,'R',0);
			$pdf->Cell(30,6,$cantidadProcCom." ".$nombreMedida2,1,0,'L',0);
			$pdf->Ln();
						   			  
	$x++;

	}
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont("Arial","",8);
	$pdf->Cell(50,6,"OTRAS OBSERVACIONES: ",0,0,'L',0);	
	$pdf->Cell(150,6,$comentario,0,0,'L',0);	
	$pdf->Ln();
	
	
	
	$pdf->Ln();
	$pdf->Ln();
	$pdf->SetFont("Arial","",8);
	$pdf->Cell(200,6,"Especificar que el proveedor debe incluir en su cotizacion los siguientes items:",0,0,'L',0);	
	$pdf->Ln();
	$pdf->SetFont("Arial","",8);
	$pdf->Cell(200,6,"Condiciones de la cotizacion",0,0,'L',0);	
	$pdf->Ln();
	$pdf->SetFont("Arial","",8);
	$pdf->Cell(200,6,"Descuento sobre el valor",0,0,'L',0);	
	$pdf->Ln();
	$pdf->SetFont("Arial","",8);
	$pdf->Cell(200,6,"Validez de la oferta",0,0,'L',0);	
	$pdf->Ln();
    $pdf->SetFont("Arial","",8);
	$pdf->Cell(200,6,"Disponibilidad de entrega",0,0,'L',0);	
	$pdf->Ln();
	
		
 
	}

$pdf -> Output('cotizacionMaterial.pdf', 'd');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  
	

?>