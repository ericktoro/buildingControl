<?php
include('lib/config.php');
//$base2->debug=true;

$idSubContrato=$_GET['idProceso'];
$version=$_GET['version'];

$sql=" SELECT subcontratoF.subcontrato_id,
		       subcontratoF.subcontrato_nombre,
		       subcontratoF.subcontrato_fecha,
		       subcontratoF.subcontrato_estado,
		       subcontratoF.usuario_id,
		       subcontratoF.subcontrato_folioobra,
		       subcontratoF.subcontrato_tipodocumentos,
		       subcontratoF.subcontrato_documentosanexos,
		       subcontratoF.subcontrato_retencion,
		       ".$prefijo."logistica.proveedor.proveedor_nombre,
		       ".$prefijo."GESPRO.proyecto.proyecto_nombre,
		       ".$prefijo."remuneracion.empresa.empresa_nombre,
		       ".$prefijo."remuneracion.empresa.empresa_rut,
		       ".$prefijo."remuneracion.empresa.empresa_rutnum,
		       ".$prefijo."remuneracion.empresa.empresa_dv,
		       ".$prefijo."remuneracion.empresa.empresa_direccion,
		       ".$prefijo."remuneracion.empresa.empresa_replegnombre,
		       ".$prefijo."remuneracion.empresa.empresa_replegrut,
		
		       subcontratoF.subcontratotipo_id,
		       date_format(subcontratoF.subcontrato_fecha, '%d') AS dia,
		       date_format(subcontratoF.subcontrato_fecha, '%m') AS mes,
		       date_format(subcontratoF.subcontrato_fecha, '%Y') AS ano,
		       ".$prefijo."logistica.proveedor.proveedor_replegal,
		       ".$prefijo."logistica.proveedor.proveedor_direccion,
		       ".$prefijo."logistica.proveedor.proveedor_rut,
		       ".$prefijo."logistica.proveedor.proveedor_dv,
		       c.comuna_nombre AS comuna,
		       c.comuna_ciudad AS ciudad,
		       e.empresa_nombre AS inmobiliaria,
		       date_format(subcontratoF.subcontrato_fechainicio, '%d') AS diaI,
		       date_format(subcontratoF.subcontrato_fechainicio, '%m') AS mesI,
		       date_format(subcontratoF.subcontrato_fechainicio, '%Y') AS anoI,
		       date_format(subcontratoF.subcontrato_fechafinal, '%d') AS diaT,
		       date_format(subcontratoF.subcontrato_fechafinal, '%m') AS mesT,
		       date_format(subcontratoF.subcontrato_fechafinal, '%Y') AS anoT
		FROM ".$prefijo."logistica.proveedor
		     INNER JOIN subcontratoF ON (".$prefijo."logistica.proveedor.proveedor_id = subcontratoF.proveedor_id)
		     INNER JOIN ".$prefijo."GESPRO.proyecto ON (subcontratoF.proyecto_id = ".$prefijo."GESPRO.proyecto.proyecto_codigo)
		     INNER JOIN ".$prefijo."remuneracion.empresa ON (".$prefijo."GESPRO.proyecto.empresa_codigo = ".$prefijo."remuneracion.empresa.empresa_codigo)
		     INNER JOIN ".$prefijo."GESPRO.comuna c ON (".$prefijo."logistica.proveedor.comuna_codigo = c.comuna_codigo)
		     LEFT JOIN ".$prefijo."remuneracion.empresa e ON (".$prefijo."GESPRO.proyecto.proyecto_inmobiliaria = e.empresa_codigo)
		WHERE subcontratoF.subcontrato_id = $idSubContrato";
	//print $sql;  
//o.procesocompra_id = '$idProceso' AND
//$resultado= $base8->Execute($sql);	
//$cuenta_registros=$resultado->RecordCount();
$subcontrato= $base8->GetRow($sql);


/////////////////////////////////////////PDF/////////////////////////////////////////////
class PDF extends FPDF{ 

	function Header(){
	
		$this->SetFont("Arial","B",7);
	}
	
	
	function Footer(){
		$this->SetY(-15);
		$this->SetFont('Arial','I',7);
		$this->Cell(0,10,$this->PageNo(),0,0,'C');
	}

}

///////////////////////////////////////////////////////////////////////////////////////

$pdf = new PDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	

$pdf->AliasNbPages();

$pdf->SetTopMargin(20); 
$pdf->SetFont("Arial","B",10);
$pdf->AddPage('P'); // Creamos una pagina
if ($subcontrato['anexo_estado']==0){
			//$ruta=IMAGENES_DIR."novalida.jpg";
			//$pdf->Image($ruta,30,50);
			
			}

$pdf->SetY(-260);

if($subcontrato['mes'] == '01') { $mes="Enero"; }
if($subcontrato['mes'] == '02') { $mes="Febrero"; }
if($subcontrato['mes'] == '03') { $mes="Marzo"; }
if($subcontrato['mes'] == '04') { $mes="Abril"; }
if($subcontrato['mes'] == '05') { $mes="Mayo"; }
if($subcontrato['mes'] == '06') { $mes="Junio"; }
if($subcontrato['mes'] == '07') { $mes="Julio"; }
if($subcontrato['mes'] == '08') { $mes="Agosto"; }
if($subcontrato['mes'] == '09') { $mes="Septiembre"; }
if($subcontrato['mes'] == '10') { $mes="Octubre"; }
if($subcontrato['mes'] == '11') { $mes="Noviembre"; }
if($subcontrato['mes'] == '12') { $mes="Diciembre"; }

if($subcontrato['mesI'] == '01') { $mesI="Enero"; }
if($subcontrato['mesI'] == '02') { $mesI="Febrero"; }
if($subcontrato['mesI'] == '03') { $mesI="Marzo"; }
if($subcontrato['mesI'] == '04') { $mesI="Abril"; }
if($subcontrato['mesI'] == '05') { $mesI="Mayo"; }
if($subcontrato['mesI'] == '06') { $mesI="Junio"; }
if($subcontrato['mesI'] == '07') { $mesI="Julio"; }
if($subcontrato['mesI'] == '08') { $mesI="Agosto"; }
if($subcontrato['mesI'] == '09') { $mesI="Septiembre"; }
if($subcontrato['mesI'] == '10') { $mesI="Octubre"; }
if($subcontrato['mesI'] == '11') { $mesI="Noviembre"; }
if($subcontrato['mesI'] == '12') { $mesI="Diciembre"; }

if($subcontrato['mesT'] == '01') { $mesT="Enero"; }
if($subcontrato['mesT'] == '02') { $mesT="Febrero"; }
if($subcontrato['mesT'] == '03') { $mesT="Marzo"; }
if($subcontrato['mesT'] == '04') { $mesT="Abril"; }
if($subcontrato['mesT'] == '05') { $mesT="Mayo"; }
if($subcontrato['mesT'] == '06') { $mesT="Junio"; }
if($subcontrato['mesT'] == '07') { $mesT="Julio"; }
if($subcontrato['mesT'] == '08') { $mesT="Agosto"; }
if($subcontrato['mesT'] == '09') { $mesT="Septiembre"; }
if($subcontrato['mesT'] == '10') { $mesT="Octubre"; }
if($subcontrato['mesT'] == '11') { $mesT="Noviembre"; }
if($subcontrato['mesT'] == '12') { $mesT="Diciembre"; }

if($subcontrato['mesA'] == '01') { $mesA="Enero"; }
if($subcontrato['mesA'] == '02') { $mesA="Febrero"; }
if($subcontrato['mesA'] == '03') { $mesA="Marzo"; }
if($subcontrato['mesA'] == '04') { $mesA="Abril"; }
if($subcontrato['mesA'] == '05') { $mesA="Mayo"; }
if($subcontrato['mesA'] == '06') { $mesA="Junio"; }
if($subcontrato['mesA'] == '07') { $mesA="Julio"; }
if($subcontrato['mesA'] == '08') { $mesA="Agosto"; }
if($subcontrato['mesA'] == '09') { $mesA="Septiembre"; }
if($subcontrato['mesA'] == '10') { $mesA="Octubre"; }
if($subcontrato['mesA'] == '11') { $mesA="Noviembre"; }
if($subcontrato['mesA'] == '12') { $mesA="Diciembre"; }

$pdf->SetFont("Arial","B",10);
$pdf->Cell(195,6,"ANEXO AL CONTRATO DE SUBCONTRATISTA",0,0,'C',0);
$pdf->Ln(15);

$pdf->SetFont("Arial","B",9);
$pdf->Cell(30,6,"SUBCONTRATO DE",'TB',0,'L',0);
$pdf->Cell(5,6,":",'TB',0,'C',0);
$pdf->Cell(125,6,$subcontrato['subcontrato_nombre'],'TB',0,'L',0);
$pdf->Cell(15,6,"N S.C.",'TB',0,'C',0);
$pdf->SetFont("Arial","B",9);
$pdf->Cell(20,6,$subcontrato['subcontrato_id'],'TB',0,'C',0);
$pdf->SetFont("Arial","B",9);
$pdf->Ln();
$pdf->Ln();
$pdf->Cell(30,6,"SUBCONTRATISTA",'TB',0,'L',0);
$pdf->Cell(5,6,":",'TB',0,'C',0);
$pdf->Cell(160,6,$subcontrato['proveedor_nombre'],'TB',0,'L',0);
$pdf->Ln();
$pdf->Ln();
$pdf->Cell(30,6,"OBRA",'TB',0,'L',0);
$pdf->Cell(5,6,":",'TB',0,'C',0);
$pdf->Cell(160,6,$subcontrato['proyecto_nombre'],'TB',0,'L',0);
$pdf->Ln();
$pdf->Ln();

$pdf->SetFont("Arial","B",8);

$parrafo="En Santiago de Chile, a ".$subcontrato['dia']." de ".$mes." del ".$subcontrato['ano'].", entre ".$subcontrato['empresa_nombre'].", RUT ".$subcontrato['empresa_rut'].", representada por Don ".$subcontrato['empresa_replegnombre'].", chileno, cedula de identidad N ".$subcontrato['empresa_replegrut']." , todos con domicilio en ".$subcontrato['empresa_direccion'].", por una parte como el Contratista Principal y ".$subcontrato['proveedor_nombre']." representada legalmente por ".$subcontrato['proveedor_replegal'].", ambos con domicilio  en  ".$subcontrato['proveedor_direccion'].", Comuna de ".$subcontrato['comuna'].", Ciudad de ".$subcontrato['ciudad'].", en adelante el Subcontratista, se ha convenido en la celebracion del siguiente Anexo de contrato con fecha ".$subcontrato['diaA']." de ".$mesA." del ".$subcontrato['anoA'].".";

//$pdf->Cell(10,4,'2.1   ',0,'J');
$pdf->MultiCell(196,4,$parrafo,0,'J');

$pdf->Ln();
$pdf->SetFont("Arial","B",10);
$pdf->Cell(18,4,'PRIMERO',0,'J');
$pdf->SetFont("Arial","B",8);
$pdf->MultiCell(178,4,'Se modifica la clausula primera en el punto 1.2 del contrato de subcontratista, por lo siguiente:',0,'J');

$pdf->Ln();
$pdf->SetFont("Arial","B",10);
$pdf->Cell(22,4,'Donde dice:',0,'J');
$pdf->SetFont("Arial","B",8);
$pdf->MultiCell(174,4,'El Contratista Principal encomienda al Subcontratista, para quien acepta y se compromete a ejecutar su representante, al suministro de los siguientes items:',0,'J');

$pdf->Ln();
$pdf->SetFont("Arial","B",10);
$pdf->Cell(10,4,'1   ',0,'J');
$pdf->MultiCell(186,4,'MATERIA DEL SUBCONTRATO',0,'J');

$parrafo="El Contratista Principal se encuentra ejecutando para ".$subcontrato['inmobiliaria'].",  en adelante la Propietaria, la obra denominada ".$subcontrato['proyecto_nombre'].".";

$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->Cell(10,4,'1.1   ',0,'J');
$pdf->MultiCell(186,4,$parrafo,0,'J');

$parrafo="El Contratista Principal encomienda al Subcontratista, para quien acepta y se compromete a ejecutar su representante, la ejecucion de las siguientes obras:";

$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->Cell(10,4,'1.2   ',0,'J');
$pdf->MultiCell(186,4,$parrafo,0,'J');

////////////////////////////////////////////////DETALLE SUBCONTRATO////////////////////////////////////////////

$pdf->Ln();
$pdf->Cell(7,6,'',1,0,'R',0);
$pdf->Cell(65,6,'DESCRIPCION',1,0,'C',0);
$pdf->Cell(65,6,'PARTIDA',1,0,'C',0);
$pdf->Cell(15,6,'CANTIDAD',1,0,'C',0);
$pdf->Cell(22,6,'P. UNITARIO',1,0,'C',0);
$pdf->Cell(22,6,'TOTAL',1,0,'C',0);
$pdf->Ln();

		  
$sql="	SELECT 
          `subcontratodetalleversion`.subcontratodetalle_descripcion,
		  `subcontratodetalleversion`.subcontratodetalle_cantidad,
		  `subcontratodetalleversion`.subcontratodetalle_punitario,
		  `subcontratodetalleversion`.subcontratodetalle_total,
		  ".$prefijo."LOGPRE.partida.partida_nombre,
		  ".$prefijo."LOGABA.umedida.umedida_nombre
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN `subcontratodetalleversion` ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = `subcontratodetalleversion`.presupuestopartida_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (`subcontratodetalleversion`.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		WHERE
		  `subcontratodetalleversion`.subcontrato_id = ".$idSubContrato." AND 
		  `subcontratodetalleversion`.subcontratodetalle_version = 1 
		ORDER BY 
		   `subcontratodetalleversion`.subcontratodetalle_descripcion";		  
		//  print $sql;
$resultado= $base8->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

$x=1;
foreach($results as $result){

$cuentaString = strlen($result['subcontratodetalle_descripcion']);
		
	    $string = chunk_split($result['subcontratodetalle_descripcion'],47,'~');
	    list($string1,$string2) = explode("~",$string);

$pdf->SetFont("Arial","B",7);
$pdf->Cell(7,6,$x,1,0,'R',0);
$pdf->SetFont("Arial","B",6);
$pdf->Cell(65,6,$string1,1,0,'L',0);
$pdf->SetFont("Arial","B",7);
$pdf->Cell(65,6,$result['partida_nombre'],1,0,'L',0);
$pdf->Cell(15,6,formatoNumero($result['subcontratodetalle_cantidad']),1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($result['subcontratodetalle_punitario']),1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($result['subcontratodetalle_total']),1,0,'R',0);
$pdf->Ln();

		if($cuentaString > 47){	
			
			$pdf->Cell(7,5,'',1,0,'R',0);
			$pdf->SetFont("Arial","B",6);
			$pdf->Cell(65,5,$string2,1,0,'L',0);
			$pdf->SetFont("Arial","B",7);
			$pdf->Cell(65,5,'',1,0,'L',0);
			$pdf->Cell(15,5,'',1,0,'R',0);
			$pdf->Cell(22,5,'',1,0,'R',0);
			$pdf->Cell(22,5,'',1,0,'R',0);
			$pdf->Ln();
		
			
		}

$total = $total + $result['subcontratodetalle_total'];

$x++;
}

$pdf->Cell(7,6,'',0,0,'R',0);
$pdf->Cell(65,6,'',0,0,'L',0);
$pdf->Cell(65,6,'',0,0,'L',0);
$pdf->Cell(15,6,'',0,0,'R',0);
$pdf->Cell(22,6,'TOTAL',1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($total),1,0,'R',0);
$pdf->Ln();
$pdf->Ln();

$montoPagare = ($total * $subcontrato['subcontrato_retencion']) / 100;



//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

$pdf->Ln();
$pdf->SetFont("Arial","B",10);
$pdf->Cell(22,4,'Debe decir:',0,'J');
$pdf->SetFont("Arial","B",8);
$pdf->MultiCell(174,4,'El Contratista Principal encomienda al Subcontratista, para quien acepta y se compromete a ejecutar su representante, al suministro de los siguientes items:',0,'J');



$pdf->Ln();
$pdf->SetFont("Arial","B",10);
$pdf->Cell(10,4,'1   ',0,'J');
$pdf->MultiCell(186,4,'MATERIA DEL SUBCONTRATO',0,'J');

$parrafo="El Contratista Principal se encuentra ejecutando para ".$subcontrato['inmobiliaria'].",  en adelante la Propietaria, la obra denominada ".$subcontrato['proyecto_nombre'].".";

$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->Cell(10,4,'1.1   ',0,'J');
$pdf->MultiCell(186,4,$parrafo,0,'J');

$parrafo="El Contratista Principal encomienda al Subcontratista, para quien acepta y se compromete a ejecutar su representante, la ejecucion de las siguientes obras:";

$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->Cell(10,4,'1.2   ',0,'J');
$pdf->MultiCell(186,4,$parrafo,0,'J');

////////////////////////////////////////////////DETALLE SUBCONTRATO////////////////////////////////////////////

if($x > 1 && $x < 7){ $pdf->AddPage('P');  }

$pdf->Ln();
$pdf->Cell(7,6,'',1,0,'R',0);
$pdf->Cell(65,6,'DESCRIPCION',1,0,'C',0);
$pdf->Cell(65,6,'PARTIDA',1,0,'C',0);
$pdf->Cell(15,6,'CANTIDAD',1,0,'C',0);
$pdf->Cell(22,6,'P. UNITARIO',1,0,'C',0);
$pdf->Cell(22,6,'TOTAL',1,0,'C',0);
$pdf->Ln();

$versionSub = $version + 1;
$sql="SELECT COUNT(`subcontratodetalleversion`.subcontrato_id) AS cantidad
          
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN `subcontratodetalleversion` ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = `subcontratodetalleversion`.presupuestopartida_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (`subcontratodetalleversion`.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		WHERE
		  `subcontratodetalleversion`.subcontrato_id = ".$subcontrato['subcontrato_id']." AND
		  `subcontratodetalleversion`.subcontratodetalle_version = $versionSub
		ORDER BY
		   `subcontratodetalleversion`.subcontratodetalle_descripcion";
$cantid= $base8->GetOne($sql);



if($cantid > 0){
	
	$sql="	SELECT 
          `subcontratodetalleversion`.subcontratodetalle_descripcion,
		  `subcontratodetalleversion`.subcontratodetalle_cantidad,
		  `subcontratodetalleversion`.subcontratodetalle_punitario,
		  `subcontratodetalleversion`.subcontratodetalle_total,
		  ".$prefijo."LOGPRE.partida.partida_nombre,
		  ".$prefijo."LOGABA.umedida.umedida_nombre
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN `subcontratodetalleversion` ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = `subcontratodetalleversion`.presupuestopartida_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (`subcontratodetalleversion`.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		WHERE
		  `subcontratodetalleversion`.subcontrato_id = ".$subcontrato['subcontrato_id']." AND 
		  `subcontratodetalleversion`.subcontratodetalle_version = $versionSub 
		ORDER BY 
		   `subcontratodetalleversion`.subcontratodetalle_descripcion";	
	
	}

else{

$sql="	SELECT 
          `subcontratodetalle`.subcontratodetalle_descripcion,
		  `subcontratodetalle`.subcontratodetalle_cantidad,
		  `subcontratodetalle`.subcontratodetalle_punitario,
		  `subcontratodetalle`.subcontratodetalle_total,
		  ".$prefijo."LOGPRE.partida.partida_nombre,
		  ".$prefijo."LOGABA.umedida.umedida_nombre
		FROM
		  ".$prefijo."LOGPRE.presupuestopartida
		  INNER JOIN ".$prefijo."LOGPRE.partida ON (".$prefijo."LOGPRE.presupuestopartida.partida_id = ".$prefijo."LOGPRE.partida.partida_codigo)
		  INNER JOIN `subcontratodetalle` ON (".$prefijo."LOGPRE.presupuestopartida.presupuestopartida_id = `subcontratodetalle`.presupuestopartida_id)
		  INNER JOIN ".$prefijo."LOGABA.umedida ON (`subcontratodetalle`.umedida_id = ".$prefijo."LOGABA.umedida.umedida_id)
		WHERE
		  `subcontratodetalle`.subcontrato_id = ".$idSubContrato." 
		ORDER BY 
		   `subcontratodetalle`.subcontratodetalle_descripcion";


}

$cuenta_registros=$resultado->RecordCount();
$results= $base8->GetArray($sql);

$x=1;
foreach($results as $result){

$pdf->SetFont("Arial","B",7);
$pdf->Cell(7,6,$x,1,0,'R',0);
$pdf->Cell(65,6,$result['subcontratodetalle_descripcion'],1,0,'L',0);
$pdf->Cell(65,6,$result['partida_nombre'],1,0,'L',0);
$pdf->Cell(15,6,formatoNumero($result['subcontratodetalle_cantidad']),1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($result['subcontratodetalle_punitario']),1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($result['subcontratodetalle_total']),1,0,'R',0);
$pdf->Ln();

$total2 = $total2 + $result['subcontratodetalle_total'];

$x++;
}

$pdf->Cell(7,6,'',0,0,'R',0);
$pdf->Cell(65,6,'',0,0,'L',0);
$pdf->Cell(65,6,'',0,0,'L',0);
$pdf->Cell(15,6,'',0,0,'R',0);
$pdf->Cell(22,6,'TOTAL',1,0,'R',0);
$pdf->Cell(22,6,'$ '.formatoNumero($total2),1,0,'R',0);
$pdf->Ln();
$pdf->Ln();


$parrafo="Se firma el presente anexo al contrato de subcontratista en tres ejemplares del mismo tenor, dejando expresa constancia que en este acto el subcontratista recibir uno de ellos.";

$pdf->Ln();
$pdf->SetFont("Arial","B",8);
$pdf->MultiCell(196,4,$parrafo,0,'J');



$pdf->Ln(20);
$pdf->Cell(196,6,$subcontrato['empresa_replegnombre'],0,0,'C',0);
$pdf->Ln();
$pdf->Cell(196,6,'Sociedad '.$subcontrato['empresa_nombre'],0,0,'C',0);
$pdf->Ln();
$pdf->Cell(196,6,'Rut: '.$subcontrato['empresa_rut'],0,0,'C',0);

$pdf->Ln(20);
$pdf->Cell(196,6,$subcontrato['proveedor_nombre'],0,0,'C',0);
$pdf->Ln();
$pdf->Cell(196,6,'Rut: '.formatoNumero($subcontrato['proveedor_rut']).'-'.$subcontrato['proveedor_dv'],0,0,'C',0);


$pdf -> Output('ANEXO_SUBCONTRATO_'.$idSubContrato.'.pdf', 'D');//Volcamos el pdf generado con nombre ?doc.pdf?. En este caso con el parametro ?D? forzamos la descarga del mismo.			 			  


?>
