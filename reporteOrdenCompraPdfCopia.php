<?php
include('lib/config.php');
//$base2->debug=true;

$idProceso=$_GET['idProceso'];
$idOrdenCompra=$_GET['idOrdenCompra'];
$original=$_GET['original'];

$sql="SELECT DISTINCT(c.cotizacion_id), o.*, p.*, date_format(o.ordencompra_fecha,'%d-%m-%Y') AS ordencompra_fecha, 
	  sm.obra_id, proy.proyecto_nombre, m.moneda_nombre, r.retiro_nombre, fp.formapago_nombre,m.moneda_signo, c.cotizacion_iva, 
	  c.cotizacion_descuento1, c.cotizacion_descuento2, c.cotizacion_descuento3   
	  FROM ".$prefijo."LOGABA.ordencompra o 
	  JOIN ".$prefijo."LOGABA.retiro r ON o.ordencompra_retiro = r.retiro_id 
	  JOIN ".$prefijo."LOGABA.cotizacion c ON o.cotizacion_id = c.cotizacion_id	
	  JOIN ".$prefijo."LOGABA.formapago fp ON c.formapago_id = fp.formapago_id
	  JOIN ".$prefijo."LOGABA.moneda m ON c.moneda_id = m.moneda_id 
	  JOIN ".$prefijo."logistica.proveedor p ON c.proveedor_id = p.proveedor_id
	  JOIN ".$prefijo."LOGABA.detallecotizacion dc ON c.cotizacion_id = dc.cotizacion_id
	  JOIN ".$prefijo."LOGOBR.detallesolicitudmaterial dsm ON dc.detallesolicitudmaterial_id = dsm.detallesolicitudmaterial_id 
	  JOIN ".$prefijo."LOGOBR.solicitudmaterial sm ON dsm.solicitudmaterial_id = sm.solicitudmaterial_id 
	  JOIN ".$prefijo."GESPRO.proyecto proy ON sm.obra_id = proy.proyecto_codigo
	  WHERE  o.ordencompra_id = '$idOrdenCompra'";
//o.procesocompra_id = '$idProceso' AND
$resultado= $base2->Execute($sql);	
$cuenta_registros=$resultado->RecordCount();
$results= $base2->GetArray($sql);


$sql="SELECT procesocompra_id FROM ordencompra  
	  WHERE ordencompra_id = '$idOrdenCompra' ";
$idProceso= $base2->GetOne($sql);

//ESTADO ORDEN DE COMPRA
$sql="SELECT ordencompra_estado FROM ordencompra  
	  WHERE ordencompra_id = '$idOrdenCompra' ";
$estadoorden= $base2->GetOne($sql);

/////////////////////////////////////////PDF/////////////////////////////////////////////

class PDF extends FPDF
{
//Page header
function Header()
{


  /*   //Logo
    $this->Image('logo_pb.png',10,8,33);
    //Arial bold 15
    $this->SetFont('Arial','B',15);
    //Move to the right
    $this->Cell(80);
    //Title
    $this->Cell(30,10,'Title',1,0,'C');
    //Line break
    $this->Ln(20); */
}

//Page footer
function Footer()
{
    //Position at 1.5 cm from bottom
    $this->SetY(-15);
    //Arial italic 8
    $this->SetFont('Arial','I',8);
    //Page number
    //$this->Cell(0,10,'Page '.$this->LineNo().'/{nb}',0,0,'C');
}
}

///////////////////////////////////////////////////////////////////////////////////////

$pdf = new FPDF('P','mm','Letter'); // Creamos una instancia de la clase HTML2FPDF	

foreach ($results as $result){
$totalFinal=0;
$iva=0;
$descuentoFinal=0;
$valorTotal=0;
$totalNeto=0;
$solmat='';
$sl=0;

//$pdf->AliasNbPages();

$pdf->SetTopMargin(20); 
$pdf->SetFont("Times","B",10);
$pdf->AddPage('P'); // Creamos una pagina
if ($estadoorden==1){
			$ruta=IMAGENES_DIR."nula.jpg";
			$pdf->Image($ruta,30,50);
			
			}
if ($original==0 && $estadoorden<>1){
			$ruta=IMAGENES_DIR."copia.jpg";
			$pdf->Image($ruta,30,50);
			
			}
$pdf->SetY(-260);


$sql="SELECT 
		`".$prefijo."remuneracion`.`empresa`.empresa_nombre,
		`".$prefijo."remuneracion`.`empresa`.empresa_rut,
       `".$prefijo."remuneracion`.`empresa`.empresa_direccion as DIR,
       CONCAT('(', `".$prefijo."remuneracion`.`empresa`.empresa_fonoarea, ')',`".$prefijo."remuneracion`.`empresa`.empresa_fononumero) as FONO
		FROM
		`proyecto`
		INNER JOIN `".$prefijo."remuneracion`.`empresa` ON (`proyecto`.empresa_codigo = `".$prefijo."remuneracion`.`empresa`.empresa_codigo)
		
		WHERE
		`proyecto`.proyecto_codigo = ".$result['obra_id'];
		//$emp_q= $base6->Execute($sql);	
$emp_d= $base6->GetRow($sql);

$sql="SELECT 
concat(proyecto.proyecto_direccionobra, ', ', comuna.comuna_nombre, ', ', comuna.comuna_ciudad) AS DIROBRA
FROM proyecto
INNER JOIN comuna ON (proyecto.proyecto_comunaobra = comuna.comuna_codigo)
WHERE proyecto.proyecto_codigo = ".$result['obra_id'];
$pyt_d= $base6->GetRow($sql);  


$pdf->SetFont("Times","B",10);
$pdf->Cell(100,6,strtoupper($emp_d['empresa_nombre']),0,0,'L',0);
$pdf->Cell(100,6,"DEPTO DE ABASTECIMIENTO",0,0,'R',0);
$pdf->Ln();
$pdf->SetFont("Times","B",8);
$pdf->Cell(95,5,"R.U.T. :".$emp_d['empresa_rut'],0,0,'L',0);
$pdf->Ln();
$pdf->Cell(150,5,strtoupper($emp_d['DIR']),0,0,'L',0);
$pdf->Cell(50,5,"NUMERO",0,0,'C',0);
$pdf->Ln();

$pdf->Cell(150,5,"FONO ".$emp_d['FONO'],0,0,'L',0);
$pdf->SetFont("Times","B",14);
$pdf->Cell(50,6,$result['ordencompra_id'],0,0,'C',0);
$pdf->Ln();

//titulo
$pdf->Cell(200,6,"ORDEN DE COMPRA",'B',0,'C',0);
$pdf->Ln();
//cuerpo

$pdf->SetFont("Times","",8);
$pdf->Cell(25,4,"Senores",'L',0,'L',0);
$pdf->Cell(40,4,$result['proveedor_nombre'],0,0,'L',0);
$pdf->Cell(25,4,"R.U.T.",0,0,'R',0);
$pdf->Cell(25,4,formatoNumero($result['proveedor_rut'])."-".$result['proveedor_dv'],0,0,'L',0);
$pdf->Cell(25,4,"Fecha Orden",0,0,'L',0);
$pdf->Cell(60,4,$result['ordencompra_fecha'],'R',0,'L',0);
$pdf->Ln();

$pdf->SetFont("Times","",8);
$pdf->Cell(25,4,"Direccion",'L',0,'L',0);
$pdf->Cell(90,4,$result['proveedor_direccion'],0,0,'L',0);
$pdf->Cell(25,4,"Obra",0,0,'L',0);
$pdf->Cell(60,4,$result['proyecto_nombre'],'R',0,'L',0);
$pdf->Ln();

$pdf->SetFont("Times","",8);
$pdf->Cell(25,4,"Atencion",'L',0,'L',0);
$pdf->Cell(90,4,$result['proveedor_contacto'],0,0,'L',0);
$pdf->Cell(25,4,"P.C",0,0,'L',0);
$pdf->Cell(60,4,$result['procesocompra_id'],'R',0,'L',0);
$pdf->Ln();

// RESCATA LAS SOLICITUDES ASOCIADAS AL PROCESO DE COMPRA

$sql="SELECT DISTINCT(`".$prefijo."LOGOBR`.`detallesolicitudmaterial`.solicitudmaterial_id) as numsol
FROM `detalleprocesocompra`
INNER JOIN `".$prefijo."LOGOBR`.`detallesolicitudmaterial` ON (`detalleprocesocompra`.detallesolicitudmaterial_id = `".$prefijo."LOGOBR`.`detallesolicitudmaterial`.detallesolicitudmaterial_id)
WHERE `detalleprocesocompra`.procesocompra_id = '$idProceso' 
AND detalleprocesocompra.detalleprocesocompra_estado=0";
//$resultado= $base2->Execute($sql);	
//$cuenta_registros=$resultado->RecordCount();
$results4= $base2->GetArray($sql);
foreach ($results4 as $result4){
    $solmat=$solmat.$result4['numsol'].' ';
}  


$pdf->SetFont("Times","",8);
$pdf->Cell(25,4,'','L',0,'L',0);
$pdf->Cell(90,4,'',0,0,'L',0);
$pdf->Cell(25,4,"S.M",0,0,'L',0);
$pdf->Cell(60,4,$solmat,'R',0,'L',0);
$pdf->Ln();

$pdf->SetFont("Times","",8);
$pdf->Cell(25,4,"Telefono",'L',0,'L',0);
$pdf->Cell(40,4,$result['proveedor_fononumero'],0,0,'L',0);
$pdf->Cell(20,4,"Fax",0,0,'R',0);
$pdf->Cell(30,4,$result['proveedor_faxnumero'],0,0,'L',0);
$pdf->Cell(25,4,"Moneda",0,0,'L',0);
$pdf->Cell(60,4,$result['moneda_nombre'],'R',0,'L',0);


//////
/*
$sql="SELECT proy.proyecto_codigo
	  FROM LOGABA.ordencompra o
	  JOIN LOGABA.retiro r ON o.ordencompra_retiro = r.retiro_id
	  JOIN LOGABA.cotizacion c ON o.cotizacion_id = c.cotizacion_id	
	  JOIN LOGABA.formapago fp ON c.formapago_id = fp.formapago_id
	  JOIN LOGABA.moneda m ON c.moneda_id = m.moneda_id
	  JOIN logistica.proveedor p ON c.proveedor_id = p.proveedor_id
	  JOIN LOGABA.detallecotizacion dc ON c.cotizacion_id = dc.cotizacion_id
	  JOIN LOGOBR.detallesolicitudmaterial dsm ON dc.detallesolicitudmaterial_id = dsm.detallesolicitudmaterial_id
	  JOIN LOGOBR.solicitudmaterial sm ON dsm.solicitudmaterial_id = sm.solicitudmaterial_id
	  JOIN GESPRO.proyecto proy ON sm.obra_id = proy.proyecto_codigo
	  WHERE  o.ordencompra_id = '$idOrdenCompra'";
	  $proyecto_codigo = $base2->GetOne($sql); 
*/
$sql="SELECT proyecto.proyecto_bodeguero FROM proyecto WHERE proyecto.proyecto_codigo = ".$result['obra_id']."";
$bodeguero = $base6->GetOne($sql); 

list($proyecto_bodeguero) = explode(';',$bodeguero);
/*
$sql=" SELECT 
concat(p.personal_nombre, ' ', p.personal_apaterno) AS nombre
FROM
altabaja a
INNER JOIN remuneracion.personal as p ON (a.personal_codigo = p.personal_codigo)
INNER JOIN remuneracion.cargos as c ON (a.cargos_codigo = c.cargos_codigo) 
WHERE
p.personal_usuariosistema ='".$proyecto_bodeguero."'"; 
$nombre = $base3->GetOne($sql);			  
*/
$sql="  SELECT
		persever_innet.usuario.usuario_nombreapellido,
		persever_innet.usuario.usuario_celular
		FROM
		persever_innet.usuario
		WHERE
		persever_innet.usuario.usuario_nombre ='".$proyecto_bodeguero."'";
$datosBodeguero = $base3->GetRow($sql);			  
 
$pdf->Ln();
$pdf->SetFont("Times","",8);
//$pdf->Cell(25,4,'Despacho','L',0,'L',0);
if($result['retiro_nombre']=='Retiro Cliente'){$texret='RETIRA CLIENTE, CONTACTO * EN OBRA: '.$datosBodeguero[1].', FONO : '.$datosBodeguero[0].'';}
else{$texret='DESPACHAR A : '.strtoupper($pyt_d['DIROBRA']).' * CONTACTO  EN OBRA: '.$datosBodeguero[0].', FONO : '.$datosBodeguero[1].'';}
//////////////////////////////////////////////////
$cuentaString = strlen($texret);


list($coment1,$coment2) = explode("*",$texret);

$pdf->Cell(115,4,$coment1,'L',0,'L',0);
$pdf->Cell(25,4,"Forma de Pago",0,0,'L',0);
$pdf->Cell(60,4,$result['formapago_nombre'],'R',0,'L',0);

if($cuentaString>=64)
{
	$pdf->Ln();
	$pdf->Cell(115,4,$coment2,'LB',0,'L',0);
	$pdf->SetFont("Times","",8);
	$pdf->Cell(25,4,"Plazo Entrega",'B',0,'L',0);
	$pdf->Cell(60,4,"Ver Detalle",'RB',0,'L',0);
	$pdf->Ln();
}	
else
{
	$pdf->SetFont("Times","",8);
	$pdf->Ln();
	$pdf->Cell(115,4,'','LB',0,'L',0);
	$pdf->Cell(25,4,"Plazo Entrega",'LB',0,'L',0);
	$pdf->Cell(60,4,"Ver Detalle",'RB',0,'L',0);
	$pdf->Ln();	
}

//////////////////////



$pdf->Ln();
$pdf->SetFont("Times","B",8);
$pdf->SetFillColor(153,204,255);
$pdf->Cell(12,5,"Codigo",1,0,'C',1);
$pdf->Cell(20,5,"Cantidad",1,0,'C',1);
$pdf->Cell(12,5,"Unidad",1,0,'C',1);
$pdf->Cell(100,5,"Descripcion de Recurso",1,0,'C',1);
$pdf->Cell(18,5,$result['moneda_signo']." Unitario",1,0,'C',1);
$pdf->Cell(17,5,$result['moneda_signo']." Descto.",1,0,'C',1);
$pdf->Cell(20,5,$result['moneda_signo']." Total",1,0,'C',1);
$pdf->Ln();

          $sql="SELECT 
				  COUNT(detallecotizacion.material_id) AS cantidad,
				  detallecotizacion.material_id,
				  SUM(detallecotizacion.detallecotizacion_cantidad) AS detallecotizacion_cantidad,
				  umedida.umedida_corto,
				  recurso.recurso_nombre,
				  detallecotizacion.detallecotizacion_precio,
				  detallecotizacion.detallecotizacion_descuento,
				  detallecotizacion.detallesolicitudmaterial_id,
				  detallecotizacion.detallecotizacion_cantidadarriendo
				FROM
				  detallecotizacion
				  INNER JOIN detalleprocesocompra ON (detallecotizacion.detallecotizacion_id = detalleprocesocompra.detallecotizacion_id)
				  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
				  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
				WHERE
				  detallecotizacion.cotizacion_id = '".$result['cotizacion_id']."' 
				  AND detalleprocesocompra.detalleprocesocompra_estado = 0 
				GROUP BY
				  detallecotizacion.material_id ";

				
		$results2=$base2->GetArray($sql);

	 //////////////////////////////////////LISTADO COMPLETO/////////////////////////////////////////		 
    $z=1; 
    $t=0;
	foreach ($results2 as $result2){
	 $t++;
	 //if($t > 17){ $pdf->AddPage('P'); $t=0; }
     $cantidadmaterial=0;	
     $descuentos = $result2['detallecotizacion_cantidad'] * $result2['detallecotizacion_descuento'];
	 $total = ($result2['detallecotizacion_cantidad'] * $result2['detallecotizacion_precio']) - $descuentos;
	
	 ////////////////////////////////////////////////////////////////////////////////////
	 
	//$x=1;
		if($result2['cantidad']==1){
				$sql="SELECT date_format(f.fechasolicitudmaterial_fecha,'%d-%m-%Y') AS fechasolicitudmaterial_fecha, f.fechasolicitudmaterial_cantidad 
					  FROM detallesolicitudmaterial ds
					  INNER JOIN fechasolicitudmaterial f ON ds.detallesolicitudmaterial_id = f.detallesolicitudmaterial_id 
					  WHERE ds.detallesolicitudmaterial_id = '".$result2['detallesolicitudmaterial_id']."'";
				$resultado3 = $base8->Execute($sql);	
			    $cuenta_registros3 = $resultado3->RecordCount();
				$results3 = $base8->GetRow($sql);
				
				if($cuenta_registros3==1){				
						$fecha=$results3['fechasolicitudmaterial_fecha'];		
				}
				else{
					$fecha="Ver * :".$z;
				}
		}
		else{
			$fecha="Ver * :".$z;
		}
	    ////////////////////////////////////////////////////////////////////////////////////
	    // TRAE LA MARCA
	    $sql="SELECT DISTINCT marca.marca_nombre FROM detallecotizacion
        INNER JOIN marca ON (detallecotizacion.marca_id = marca.marca_id)
        WHERE detallecotizacion.cotizacion_id = ".$result['cotizacion_id']." AND detallecotizacion.material_id = ".$result2['material_id'];
	    $marcamat = $base2->GetOne($sql); 
		
		if($result2['detallecotizacion_cantidadarriendo'] > 0){ $cantArriendo = '('.$result2['detallecotizacion_cantidadarriendo'].' '.$result2['umedida_corto'].' C/U)'; $um='UNIDAD'; }
		else { $cantArriendo = ''; $um=$result2['umedida_corto']; } 
	    
	    $cuentaString = strlen($result2['recurso_nombre'].' '.$marcamat.' '.$cantArriendo);
	    
	   // if($cuentaString > 40){  }
	   // else{ }    
		
		
	    $string = chunk_split($result2['recurso_nombre'].' '.$marcamat.' '.$cantArriendo,52,'~');
	    list($string1,$string2) = explode("~",$string);	 	
		
		if($result['moneda_signo'] == '$'){ $redondea = 0; }
		if($result['moneda_signo'] == 'UF') { $redondea = 3; }
		if($result['moneda_signo'] == 'US$') { $redondea = 3; }
	    
	 	$pdf->SetFont("Times","",8);
		$pdf->Cell(12,4,$result2['material_id'],1,0,'C',0);
		$pdf->Cell(20,4,formatoNumero2($result2['detallecotizacion_cantidad'],2),1,0,'R',0);
		$pdf->Cell(12,4,$um,1,0,'C',0);
		$pdf->Cell(100,4,$string1,1,0,'L',0);  
		$pdf->Cell(18,4,formatoNumero2($result2['detallecotizacion_precio'],$redondea),1,0,'R',0);
		$pdf->Cell(17,4,formatoNumero2($result2['detallecotizacion_descuento'],$redondea),1,0,'R',0);
		$pdf->Cell(20,4,formatoNumero2($total,2),1,0,'R',0);
		$pdf->Ln();	
		 
		if($cuentaString > 52){
			
			$pdf->SetFont("Times","",8);
			$pdf->Cell(12,4,'',1,0,'C',0);
			$pdf->Cell(20,4,'',1,0,'R',0);
			$pdf->Cell(12,4,'',1,0,'C',0);
			$pdf->Cell(100,4,$string2,1,0,'L',0);
			$pdf->Cell(18,4,'',1,0,'R',0);
			$pdf->Cell(17,4,'',1,0,'R',0);
			$pdf->Cell(20,4,'',1,0,'R',0);
			$pdf->Ln();
			
		}

		
		$totalFinal = $totalFinal + $total;
		//$descuentoFinal = $descuentoFinal + $result2['detallecotizacion_descuento'];
		
	$z++;	
	    $cantidadmaterial=$result2['cantidad'];
	}
	$x=1;
	$n=0;
	

	
			foreach ($results2 as $result2){
					$sql="SELECT date_format(f.fechasolicitudmaterial_fecha,'%d-%m-%Y') AS fechasolicitudmaterial_fecha, f.fechasolicitudmaterial_cantidad 
						  FROM detallesolicitudmaterial ds
						  INNER JOIN fechasolicitudmaterial f ON ds.detallesolicitudmaterial_id = f.detallesolicitudmaterial_id 
						  WHERE ds.detallesolicitudmaterial_id = '".$result2['detallesolicitudmaterial_id']."'";
					$resultado3 = $base8->Execute($sql);	
				    $cuenta_registros3 = $resultado3->RecordCount();
					$results3 = $base8->GetArray($sql);
					if($cuenta_registros3>1){
						$n++;
					}
			
			}
					if($n>0){
					$pdf->Ln();
					$pdf->SetFont("Times","B",8);
					$pdf->Cell(20,6,"*",1,0,'C',0);
					$pdf->Cell(30,6,"Fecha",1,0,'C',0);
					$pdf->Cell(30,6,"Cantidad",1,0,'R',0);
					$pdf->Ln();	
					}
			foreach ($results2 as $result2){
				$sql="SELECT date_format(f.fechasolicitudmaterial_fecha,'%d-%m-%Y') AS fechasolicitudmaterial_fecha, f.fechasolicitudmaterial_cantidad 
					  FROM detallesolicitudmaterial ds
					  INNER JOIN fechasolicitudmaterial f ON ds.detallesolicitudmaterial_id = f.detallesolicitudmaterial_id 
					  WHERE ds.detallesolicitudmaterial_id = '".$result2['detallesolicitudmaterial_id']."'";
				$resultado3 = $base8->Execute($sql);	
			    $cuenta_registros3 = $resultado3->RecordCount();
				$results3 = $base8->GetArray($sql);
					if($cuenta_registros3>1){
						foreach ($results3 as $result3){
							
							$pdf->SetFont("Times","",8);
							$pdf->Cell(20,6,$x,1,0,'C',0);
							$pdf->Cell(30,6,$result3['fechasolicitudmaterial_fecha'],1,0,'C',0);
							$pdf->Cell(30,6,formatoNumero2($result3['fechasolicitudmaterial_cantidad'],2),1,0,'R',0);
							$pdf->Ln();				
							
						}
						$x++;
					}
				if($z > 20){ $pdf->Ln(); }
			}
			
if($z < 16) { $pdf->SetY(-105); }
//if($pdf->SetY(-95)){ $pdf->Ln(); }

$pdf->SetFont("Times","B",8);
$pdf->Cell(190,6,"NOTA: PRESENTAR CERTIFICADO DE CALIDAD EMITIDO POR ORGANISMO AUTORIZADO",0,0,'C',0);
$pdf->Ln();	
	
$pdf->Cell(95,6,"APROBADO POR JEFE DE LOGISTICA",0,0,'C',0);
$pdf->Cell(95,6,"APROBADO POR GERENCIA",0,0,'C',0);
$pdf->Ln();	

$sql="  SELECT 
		  procesocompra.usuario_id
		FROM
		  procesocompra
		WHERE
		  procesocompra.procesocompra_id = ".$idProceso;
$firma1 = $base2->GetOne($sql);

$sql="  SELECT procesocompravisacion.usuario_id
		FROM procesocompravisacion
		WHERE
		procesocompravisacion.procesocompra_id = ".$idProceso." AND 
		procesocompravisacion.tipovisacion_id = 13";
$firx = $base2->Execute($sql);	
$firc=0; $firc = $firx->RecordCount();
//if($firc==0)
//{
$sql="  SELECT procesocompravisacion.usuario_id
		FROM procesocompravisacion
		WHERE
		procesocompravisacion.procesocompra_id = ".$idProceso." AND 
		(procesocompravisacion.tipovisacion_id = 10 OR procesocompravisacion.tipovisacion_id = 11)";
//}
$firma2 = $base2->GetRow($sql);

//if($firX==0)
//{
$sql="  SELECT procesocompravisacion.usuario_id
		FROM procesocompravisacion
		WHERE
		procesocompravisacion.procesocompra_id = ".$idProceso." AND 
		procesocompravisacion.tipovisacion_id = 13";
//}
$firma3 = $base2->GetRow($sql);

//if($z <= 20){ 

$pdf->Cell(95,6,$firma2['nombre'],0,0,'C',0);
$pdf->Cell(95,6,$firma3['nombre'],0,0,'C',0);
//$pdf->Image(IMAGENES_DIR.'firmas/'.$firma2['usuario_id'].'.jpg',90,180,15);

if($firma2['usuario_id'] != ""){ $pdf->Image(IMAGENES_DIR.'firmas/'.$firma2['usuario_id'].'.jpg',90,180,15); }
else{ $pdf->Image(IMAGENES_DIR.'firmas/nofirma.jpg',180,180,15); }

$pdf->Ln();	

//}
//else{
$pdf->Cell(95,6,$firma2['nombre'],0,0,'C',0);
$pdf->Cell(95,6,$firma3['nombre'],0,0,'C',0);
//$pdf->Image(IMAGENES_DIR.'firmas/'.$firma2['usuario_id'].'.jpg',90,27,15);

if($firma3['usuario_id'] != ""){ $pdf->Image(IMAGENES_DIR.'firmas/'.$firma3['usuario_id'].'.jpg',180,180,15); }
else{ $pdf->Image(IMAGENES_DIR.'firmas/nofirma.jpg',180,180,15); }

$pdf->Ln();	

//}

//$pdf->Image(IMAGENES_DIR.'firmas/wbustos.jpg',80,$z+7,35,10);

$sql="SELECT ordencompra_comentario FROM `ordencompra` WHERE ordencompra_id = $idOrdenCompra";
$comentario = $base2->GetOne($sql);

//$longitud = strlen($comentario);
//$comentariox = substr($comentario, 0, 140);

 //$cuentaString = strlen($result2['recurso_nombre'].' '.$marcamat);
 $comentariox = chunk_split($comentario,135,'~');
 list($coment1,$coment2) = explode("~",$comentariox);

$pdf->SetFont("Times","B",6);
$pdf->Cell(200,5,"OBSERVACIONES: ".strtoupper($coment1),'LTR',0,'L',1);	
$pdf->Cell(200,5,strtoupper($coment2),'LR',0,'L',0);	


$pdf->SetFont("Times","B",6);
$pdf->Cell(200,5,"SOLO CURSAREMOS PARA SU PAGO LAS FACTURAS QUE ADJUNTEN LO SIGUIENTE:",'LTR',0,'L',0);
$pdf->Ln();	

$sql="SELECT * FROM empresa WHERE empresa_codigo = '".$result['ordencompra_facturar']."'";
$proyecto=$base3->GetRow($sql);

$parrafo="Recepcion conforme de lo especificado en esta Orden, en cuanto a cantidad, calidad y precio. Facturar, en cuadriplicado, haciendo referencia al numero de esta Orden de compra, adjuntando copia de la misma y Guia de Despacho con Timbre de Recepcion Conforme de de Obra.  Despacho solo con guias. Las facturas no deben ser factorizadas y deben ser entregadas solo en, Av. Las Condes 9460, Of 606, Las Condes";

$pdf->SetFont("Times","B",6);
$pdf->MultiCell(200,4,strtoupper($parrafo),'LBR','J',0);
$pdf->Ln(0);	


$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"Facturar a",'LT',0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(125,6,$proyecto['empresa_nombre'],'T',0,'L',0);
$pdf->Cell(25,6,"",'LT',0,'C',0);
$pdf->Cell(25,6,"",'LRT',0,'C',0);
$pdf->Ln();

$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"",'L',0,'L',0);
$pdf->Cell(125,6,"R.U.T. ".$proyecto['empresa_rut'],0,0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"SUB TOTAL",'L',0,'L',0);
$pdf->Cell(25,6,formatoNumero2($totalFinal,2),'LR',0,'R',0);
$pdf->Ln(); 

$sql="SELECT (
		SELECT  count(`detalleordencompra`.detalleordencompra_id)
		FROM  `ordencompra`
  		INNER JOIN `detalleordencompra` ON (`ordencompra`.ordencompra_id = `detalleordencompra`.ordencompra_id)
		WHERE `ordencompra`.procesocompra_id = '".$result['procesocompra_id']."' and `ordencompra`.`ordencompra_id`= '".$result['ordencompra_id']."') as 1,
	  (SELECT count(`detalleprocesocompra`.procesocompra_id) as 2
		FROM `detalleprocesocompra`
		WHERE `detalleprocesocompra`.procesocompra_id = '".$result['procesocompra_id']."' AND detalleprocesocompra_estado = 0)";
$descuentosx=$base2->GetRow($sql);

$descuentoFinal = $result['cotizacion_descuento1'] + $result['cotizacion_descuento2'] + $result['cotizacion_descuento3']; 

//$descuento1  = ($result['cotizacion_descuento1'] * 100) / $totalFinal;


$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"",'L',0,'L',0);
$pdf->Cell(125,6,$proyecto['empresa_direccion'],0,0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"DESCUENTOS",'L',0,'L',0);
$pdf->Cell(25,6,formatoNumero2($descuentoFinal,2),'LR',0,'R',0);
$pdf->Ln();

$totalNeto = $totalFinal - $descuentoFinal;

$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"",'L',0,'L',0);
$pdf->Cell(125,6,$proyecto['empresa_fononumero'],0,0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"NETO",'L',0,'L',0);
$pdf->Cell(25,6,formatoNumero2($totalNeto,2),'LR',0,'R',0);
$pdf->Ln();

if($result['cotizacion_iva'] == 0){ $iva = 0; }
else { $iva = $totalNeto * 0.19; }

$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"",'L',0,'L',0);
$pdf->Cell(125,6,"Adjuntar a la Factura orden de compra y guia de despacho.",0,0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"I.V.A",'L',0,'L',0);
$pdf->Cell(25,6,formatoNumero2($iva,2),'LR',0,'R',0);
$pdf->Ln();

$valorTotal = $iva + $totalNeto;

$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"",'LB',0,'L',0);
$pdf->Cell(125,6,"Preparado Por Abastecimiento - ".$firma1." - ".date('d-m-Y h:i:s'),'B',0,'L',0);
$pdf->SetFont("Times","B",8);
$pdf->Cell(25,6,"TOTAL",'LB',0,'L',0);
$pdf->Cell(25,6,formatoNumero2($valorTotal,2),'LBR',0,'R',0);
$pdf->Ln();

}

/*
 * //First create each Field Name
//Gray color filling each Field Name box
$pdf->SetFillColor(232,232,232);
//Bold Font for Field Name
$pdf->SetFont('Arial','B',11);
$pdf->SetY($Y_Fields_Name_position);
$pdf->Image('titulo.jpg',10,8,63); 
 * 
 * 
 */
$pdf -> Output('OC_'.$result['ordencompra_id'].'.pdf', 'D');//Volcamos el pdf generado con nombre �doc.pdf�. En este caso con el parametro �D� forzamos la descarga del mismo.			 			  


?>
