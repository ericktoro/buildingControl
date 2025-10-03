<?
include("../../lib/config.php");
//$base8->debug=true;
if ((isset($_REQUEST['accion'])) && ($_REQUEST['accion'] == "dameLaTabla")) {
    if (isset($_REQUEST['ordenCompra'])) {
        $ordenCompra = $_REQUEST['ordenCompra'];
        // print $ordenCompra;
    }
    if (isset($_REQUEST['tipoDocumento'])) {
        $tipoDocumento = $_REQUEST['tipoDocumento'];
        // print $tipoDocumento;
    }
    if (isset($_REQUEST['tipo'])) {
        $tipo = $_REQUEST['tipo'];
        //print $tipo;
    }
    if (isset($_REQUEST['folio'])) {
        $folio = $_REQUEST['folio'];
        //print $tipo;
    }

    $idProyecto = $_COOKIE['Obra'];
    session_start();
    $nombreUsuario = $_SESSION["datos_user"]["personal_usuariosistema"];

    //session_start();

    $sql = "SELECT procesocompra_id FROM ordencompra WHERE ordencompra_id = '$ordenCompra'";
    $procesocompra = $base2->GetOne($sql);
    //print $nombreUsuario;

    if ($tipoDocumento == 'GDESP') {

        $sql = "SELECT procesocompra_id FROM ordencompra WHERE ordencompra_id = '$ordenCompra'";
        $procesocompra = $base2->GetOne($sql);


        $sql = "SELECT
		  detallecotizacion.material_id,
		  umedida.umedida_corto,
		  umedida.umedida_nombre,
		  umedida.umedida_id,
		  recurso.recurso_nombre,
		  " . $prefijo . "LOGOBR.detallesolicitudmaterial.solicitudmaterial_id,
		  detallecotizacion.detallecotizacion_precio,
		  detallecotizacion.detallecotizacion_descuento,
		  
		  detallecotizacion.detallecotizacion_precio - detallecotizacion.detallecotizacion_descuento as detallecotizacion_precio,
		  
		  detallecotizacion.detallesolicitudmaterial_id,
		  SUM(detallecotizacion.detallecotizacion_cantidad) as detallecotizacion_cantidad,
		  cotizacion.moneda_id,
		  recursoumedida.recursoumedida_factor,   
		  (
		  SELECT
		  COALESCE(  SUM(" . $prefijo . "LOGOBR.movimientobodegadetalle.movimientobodegadetalle_cantidad), 0)
		  FROM
		  " . $prefijo . "LOGOBR.movimientobodega
		  INNER JOIN " . $prefijo . "LOGOBR.movimientobodegadetalle ON (" . $prefijo . "LOGOBR.movimientobodega.movimientobodega_id = " . $prefijo . "LOGOBR.movimientobodegadetalle.movimientobodega_id)
		  WHERE
		  " . $prefijo . "LOGOBR.movimientobodega.ordencompra_id = '$ordenCompra' AND
		  " . $prefijo . "LOGOBR.movimientobodegadetalle.recurso_id = detallecotizacion.material_id  AND
          " . $prefijo . "LOGOBR.movimientobodega.tipomovimiento_id <> 'SDPV'
  		  )
		  - 
		  (
		  SELECT
		  COALESCE(  SUM(" . $prefijo . "LOGOBR.movimientobodegadetalle.movimientobodegadetalle_cantidad), 0)
		  FROM
		  " . $prefijo . "LOGOBR.movimientobodega
		  INNER JOIN " . $prefijo . "LOGOBR.movimientobodegadetalle ON (" . $prefijo . "LOGOBR.movimientobodega.movimientobodega_id = " . $prefijo . "LOGOBR.movimientobodegadetalle.movimientobodega_id)
		  WHERE
		  " . $prefijo . "LOGOBR.movimientobodega.ordencompra_id = '$ordenCompra' AND
		  " . $prefijo . "LOGOBR.movimientobodegadetalle.recurso_id = detallecotizacion.material_id  AND
          " . $prefijo . "LOGOBR.movimientobodega.tipomovimiento_id = 'SDPV'
  		  ) as suma
		  FROM
		  detalleordencompra
		  INNER JOIN detallecotizacion ON (detalleordencompra.detallecotizacion_id = detallecotizacion.detallecotizacion_id)
		  INNER JOIN cotizacion ON (detallecotizacion.cotizacion_id = cotizacion.cotizacion_id)
		  INNER JOIN " . $prefijo . "LOGOBR.detallesolicitudmaterial ON (detallecotizacion.detallesolicitudmaterial_id = " . $prefijo . "LOGOBR.detallesolicitudmaterial.detallesolicitudmaterial_id)
		  INNER JOIN " . $prefijo . "LOGOBR.solicitudmaterial ON (" . $prefijo . "LOGOBR.detallesolicitudmaterial.solicitudmaterial_id = " . $prefijo . "LOGOBR.solicitudmaterial.solicitudmaterial_id)
		  LEFT JOIN " . $prefijo . "LOGPRE.presupuestopartida ON (" . $prefijo . "LOGOBR.solicitudmaterial.partida_id = " . $prefijo . "LOGPRE.presupuestopartida.presupuestopartida_id)
		  LEFT JOIN " . $prefijo . "LOGPRE.partida ON (" . $prefijo . "LOGPRE.presupuestopartida.partida_id = " . $prefijo . "LOGPRE.partida.partida_codigo)
		  INNER JOIN recurso ON (detallecotizacion.material_id = recurso.recurso_id)
		  INNER JOIN umedida ON (detallecotizacion.umedida_id = umedida.umedida_id)
		  INNER JOIN recursoumedida ON (detallecotizacion.material_id = recursoumedida.recurso_id)
		  AND (umedida.umedida_id = recursoumedida.umedida_id)
		  WHERE
		  detalleordencompra.ordencompra_id = '$ordenCompra' 
		  AND " . $prefijo . "LOGOBR.solicitudmaterial.obra_id = $idProyecto
		  AND detallecotizacion.detallecotizacion_precio > 0 
		  AND (detallecotizacion.umedida_id <> 11 AND detallecotizacion.umedida_id <> 21 AND detallecotizacion.umedida_id <> 27)
		  GROUP BY detallecotizacion.material_id";


        $resultado = $base2->Execute($sql);
        $cuenta_registros = $resultado->RecordCount();
        $results = $base2->GetArray($sql);
        //print $sql;
    }

    if ($tipo != 'EDBO' && ($tipoDocumento == 'VALCO' || $tipoDocumento == 'BOLET' || $tipoDocumento == 'FACTU' || $tipo == "EPTA")) {

        $sql = "SELECT `movimientobodegadetalletemp`.*,
			   `" . $prefijo . "LOGABA`.`recurso`.recurso_nombre,
			   `" . $prefijo . "LOGABA`.`umedida`.umedida_nombre
			  FROM
			   `movimientobodegadetalletemp`
			   INNER JOIN `" . $prefijo . "LOGABA`.`recurso` ON (`movimientobodegadetalletemp`.recurso_id = `" . $prefijo . "LOGABA`.`recurso`.recurso_id)
			   INNER JOIN `" . $prefijo . "LOGABA`.`umedida` ON (`movimientobodegadetalletemp`.umedida_id = `" . $prefijo . "LOGABA`.`umedida`.umedida_id)
			   WHERE `movimientobodegadetalletemp`.usuario_id = '$nombreUsuario'";

        $resultado = $base8->Execute($sql);
        $cuenta_registros = $resultado->RecordCount();
        $results = $base8->GetArray($sql);
    }

    if ($tipoDocumento == 'GINTE' && $tipo != "EPTA") {

        $sql = "SELECT *
			  FROM
			  movimientobodega
			  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
			  INNER JOIN tipomovimiento ON (movimientobodega.tipomovimiento_id = tipomovimiento.tipomovimiento_id)
			  INNER JOIN " . $prefijo . "LOGABA.recurso ON (movimientobodegadetalle.recurso_id = " . $prefijo . "LOGABA.recurso.recurso_id)
			  INNER JOIN " . $prefijo . "LOGABA.umedida ON (movimientobodegadetalle.umedida_id = " . $prefijo . "LOGABA.umedida.umedida_id)
			  WHERE
			  movimientobodega.movimientobodega_foliodoc = '$ordenCompra' AND 
			  tipomovimiento.tipomovimiento_es = 'S' AND movimientobodega.documento_id = 'GINTE'";

        // print $sql;
        $resultado = $base8->Execute($sql);
        $cuenta_registros = $resultado->RecordCount();
        $results = $base8->GetArray($sql);

    }

    if ($tipo == 'EDBO' && $tipoDocumento == 'VALCO') {
        //	print $folio;
        $sql = "  SELECT
				  movimientobodegadetalle.recurso_id,
				  movimientobodegadetalle.umedida_idbase,
				  movimientobodegadetalle.movimientobodegadetalle_cantidadbase,
				  movimientobodegadetalle.umedida_id,
				  movimientobodegadetalle.moneda_id,
				  movimientobodegadetalle.movimientobodegadetalle_cantidad,
				  movimientobodegadetalle.movimientobodegadetalle_punitario,
				  movimientobodegadetalle.movimientobodegadetalle_equivalencia,
				  `" . $prefijo . "LOGABA`.`recurso`.recurso_nombre,
				  `" . $prefijo . "LOGABA`.`umedida`.umedida_nombre,
				  (
                 SELECT
				 COUNT( mb.movimientobodega_foliodoc)
				FROM
				   movimientobodega as mb
				WHERE
				  mb.`movimientobodega_foliodoc` = `movimientobodega`.movimientobodega_id
                  ) AS cantidad
				FROM
				  movimientobodega
				  INNER JOIN movimientobodegadetalle ON (movimientobodega.movimientobodega_id = movimientobodegadetalle.movimientobodega_id)
				  INNER JOIN `" . $prefijo . "LOGABA`.`recurso` ON (movimientobodegadetalle.recurso_id = `" . $prefijo . "LOGABA`.`recurso`.recurso_id)
				  INNER JOIN `" . $prefijo . "LOGABA`.`umedida` ON (movimientobodegadetalle.umedida_id = `" . $prefijo . "LOGABA`.`umedida`.umedida_id)
				WHERE
				  movimientobodegadetalle.movimientobodega_id = $folio AND 
				  movimientobodega.tipomovimiento_id = 'SCON' AND 
				  movimientobodega.proyecto_id = $idProyecto 
				HAVING
		          cantidad = 0";

        $resultado = $base8->Execute($sql);
        $cuenta_registros = $resultado->RecordCount();
        $results = $base8->GetArray($sql);
        //print $sql;
    }
    //print $tipo;


    if ($tipoDocumento == 'GDESP' || $tipoDocumento == 'VALCO') {
        $op = 1;
    }
    if ($tipoDocumento == 'BOLET' || $tipoDocumento == 'FACTU' || $tipo == "EPTA") {
        $op = 2;
    }


    ?>

    <p>Detalle</p>
    <table class="table table-bordered table-striped">

    <?php
    if ($tipo != 'EDBO' && ($tipoDocumento == 'VALCO' || $tipoDocumento == 'BOLET' || $tipoDocumento == 'FACTU' || $tipo == "EPTA")) {
        ?>
        <tr height="20">
            <td colspan="7" width="100%" style="text-align: right">
                <button class="btn btn-primary" type="button"
                        onclick="ventana(37,'<?= $nombreUsuario; ?>',<?= $idProyecto; ?>,2,<?= $op ?>)"><i
                        class="icon-plus icon-white"></i></button>
            </td>
        </tr>

    <?php
    }

    ?>

    <tr>
        <th width="10%" style="text-align: center">Codigo</th>
        <th width="30%" style="text-align: center">Descripcion</th>
        <th width="20%" style="text-align: center">Cantidad</th>
        <th width="10%" style="text-align: center">U.M.</th>
        <th width="15%" style="text-align: center">P. Unitario</th>
        <th width="5%" style="text-align: center">Total</th>
        <th width="5%" style="text-align: center"></th>
    </tr>
    <?
    $x = 0;

    if ($tipoDocumento == 'GDESP' || $tipoDocumento == 'GINTE' && $tipo != "EPTA") {
        $sql = "DELETE FROM movimientobodegadetalletemp WHERE usuario_id = '$nombreUsuario'";
        $base8->Execute($sql);
        //print $sql;
    }

    if ($tipoDocumento == 'VALCO' && $tipo == "EDBO") {
        $sql = "DELETE FROM movimientobodegadetalletemp WHERE usuario_id = '$nombreUsuario'";
        $base8->Execute($sql);
        //print $sql;
    }

    ////////////////////////////////////LISTADO COMPLETO
    foreach ($results AS $result) {
        $z = $x;
        //print $result['suma'];
        if ($tipoDocumento == 'GDESP') {
            $sql = "SELECT u.umedida_nombre, u.umedida_id
     	   FROM umedida u
     	   JOIN recursoumedida r ON u.umedida_id = r.umedida_id 
     	   WHERE recurso_id = '" . $result['material_id'] . "' ORDER BY u.umedida_nombre";
            $combo_unidadMed . $z = $base2->Execute($sql);
            //print $x;
            $sql = "SELECT recursoumedida_factor, umedida_id
     	   FROM recursoumedida WHERE recurso_id = '" . $result['material_id'] . "'
     	   AND recursoumedida_tipo = 'P'";
            $umedidaP = $base2->GetRow($sql);

            $sql = "SELECT umedida_id
     	   FROM umedida
     	   WHERE umedida_corto = '" . $result['umedida_corto'] . "'";
            $umedidaIdS = $base2->GetOne($sql);

            $sql = "SELECT recursoumedida_factor
     	   FROM recursoumedida WHERE recurso_id = '" . $result['material_id'] . "'
     	   AND umedida_id = '$umedidaIdS'";
            $umedidaS = $base2->GetOne($sql);
            // print '<br>'.$result['material_id'].'-'.$umedidaS.'-'.$result['umedida_corto'];

            $cantidad = $result['detallecotizacion_cantidad'] - $result['suma'];
            $total = $cantidad * $result['detallecotizacion_precio'];
            //print '<br>'.$cantidad;
            if ($cantidad == 0) {
                $cantPrinc = 0;
            } else {
                //$cantPrinc= ($cantidad * $umedidaS) / $umedidaP['recursoumedida_factor'];
                $cantPrinc = $cantidad / $umedidaS;
                //print $result['detallecotizacion_cantidad'];
            }

				
            if ($cantidad > 0) {
                $valorBase = $result['detallecotizacion_precio'] / ($umedidaS * $cantidad);
                //$esArriendo = "NO";
                $sql = "INSERT INTO movimientobodegadetalletemp
		 	   (fila_numero, recurso_id, umedida_idbase, cantidad_base, umedida_id, cantidad_digitada, precio_unitario, usuario_id, cantidad_base2, precio_unitariobase) 
		  	   VALUES('$x','" . $result['material_id'] . "','" . $umedidaP['umedida_id'] . "', '$cantPrinc', '" . $result['umedida_id'] . "', '" . $cantidad . "', '" . $result['detallecotizacion_precio'] . "', '$nombreUsuario', '$cantidad', '$valorBase')";
                $base8->Execute($sql);

                if ($tipoDocumento == 'GDESP') {
                    $habilitar = 'disabled="disabled"';
                } else {
                    $habilitar = '';
                }


                ?>
                <tr>
                    <td style="text-align: center"><?= $result['material_id']; ?></td>
                    <td style="text-align: left"><?= $result['recurso_nombre']; ?> </td>
                    <td style="text-align: center"><input type="text" class="input-small" id="cantidad<?= $x ?>"
                                                          value="<?= $cantidad; ?>" <?= $habilitar ?> size="14"
                                                          onBlur="cambiarValoresEntradaBodega(this.value,<?= $x ?>,'<?= $nombreUsuario ?>')">
                    </td>
                    <td style="text-align: center"><? if ($tipoDocumento == 'GDESP') { ?><?= $combo_unidadMed . $z->GetMenu('presupuestopartida_id' . $x, $result['umedida_nombre'], false, '', '', 'id="presupuestopartida_id' . $x . '" onChange="cambiarValoresEntradaBodega2(this.options[this.selectedIndex].value,' . $x . ',\'' . $nombreUsuario . '\')" ' . $habilitar . ' class="input-small"') ?><?php } ?></td>
                    <td style="text-align: center"><input type="text" class="input-small" id="precio<?= $x ?>"
                                                          value="<?= formatoNumero2($result['detallecotizacion_precio'], 2); ?>"
                                                          size="8"
                                                          onBlur="cambiarValoresEntradaBodega3(this.value,<?= $x ?>,'<?= $nombreUsuario ?>')" <?= $habilitar ?>>
                    </td>
                    <td style="text-align: center"><input type="text" class="input-small" id="total<?= $x ?>"
                                                          value="<?= $total; ?>" disabled="disabled" size="14"></td>
                    <td style="text-align: center"><? if ($tipoDocumento == 'GDESP') { ?>
                        <button class="btn btn-primary" type="button" onclick="ventana(47,<?= $x; ?>)"><i
                                    class="icon-edit icon-white"></i></button><?php } ?></td>
                </tr>

            <?php
            }
        }

        //if ($esArriendo == "NO") {
            if ($tipo != 'EDBO' && ($tipoDocumento == 'VALCO' || $tipoDocumento == 'BOLET' || $tipoDocumento == 'FACTU' || $tipo == 'EPTA')) {

                $total = $result['cantidad_digitada'] * $result['precio_unitario'];

                ?>
                <tr>
                    <td style="text-align: center"><?= $result['recurso_id']; ?></td>
                    <td style="text-align: left"><?= $result['recurso_nombre']; ?> </td>
                    <td style="text-align: right"><?= $result['cantidad_digitada']; ?></td>
                    <td style="text-align: center"><?= $result['umedida_nombre']; ?></td>
                    <td style="text-align: right"><?= formatoNumero($result['precio_unitario']); ?></td>
                    <td style="text-align: center"><?= formatoNumero($total); ?> </td>
                    <td style="text-align: right">
                        <button class="btn btn-primary" type="button"
                                onclick="borrarTempSalidaBodega(<?= $result['movimientobodegadetalletemp_id']; ?>,2)"><i
                                class="icon-minus icon-white"></i></button>
                    </td>
                </tr>
            <?php

            }

            if ($tipoDocumento == 'GINTE' && $tipo != "EPTA") {

                $sql = "INSERT INTO movimientobodegadetalletemp
	 	   (fila_numero, recurso_id, umedida_idbase, cantidad_base, 												 							umedida_id, 				cantidad_digitada, 								precio_unitario, usuario_id) 
	  	   VALUES('$x','" . $result['recurso_id'] . "','" . $result['umedida_idbase'] . "', '" . $result['movimientobodegadetalle_cantidadbase'] . "', '" . $result['umedida_id'] . "', '" . $result['movimientobodegadetalle_cantidad'] . "', '" . $result['movimientobodegadetalle_punitario'] . "', '$nombreUsuario')";
                $base8->Execute($sql);
                // print $result['moneda_id'];

                $total = $result['movimientobodegadetalle_cantidad'] * $result['movimientobodegadetalle_punitario'];
                ?>
                <tr>
                    <td style="text-align: center"><?= $result['recurso_id']; ?></td>
                    <td style="text-align: left"><?= $result['recurso_nombre']; ?> </td>
                    <td style="text-align: right"><?= $result['movimientobodegadetalle_cantidad']; ?></td>
                    <td style="text-align: center"><?= $result['umedida_nombre']; ?></td>
                    <td style="text-align: right"><?= formatoNumero($result['movimientobodegadetalle_punitario']); ?></td>
                    <td style="text-align: right"><?= formatoNumero($total); ?></td>
                </tr>
            <?php

            }

            if ($tipo == 'EDBO' && ($tipoDocumento == 'VALCO' || $tipoDocumento == 'BOLET' || $tipoDocumento == 'FACTU' || $tipo == 'EPTA')) {

                $sql = "INSERT INTO movimientobodegadetalletemp
	 	   (fila_numero, recurso_id, umedida_idbase, cantidad_base, umedida_id,	cantidad_digitada, precio_unitario, usuario_id) 
	  	   VALUES('$x','" . $result['recurso_id'] . "','" . $result['umedida_idbase'] . "', '" . $result['movimientobodegadetalle_cantidadbase'] . "', '" . $result['umedida_id'] . "', '" . $result['movimientobodegadetalle_cantidad'] . "', '" . $result['movimientobodegadetalle_punitario'] . "', '$nombreUsuario')";
                $base8->Execute($sql);

                $total = $result['movimientobodegadetalle_cantidad'] * $result['movimientobodegadetalle_punitario'];

                ?>
                <tr>
                    <td style="text-align: center"><?= $result['recurso_id']; ?></td>
                    <td style="text-align: left"><?= $result['recurso_nombre']; ?> </td>
                    <td style="text-align: right"><?= $result['movimientobodegadetalle_cantidad']; ?></td>
                    <td style="text-align: center"><?= $result['umedida_nombre']; ?></td>
                    <td style="text-align: right"><?= formatoNumero($result['movimientobodegadetalle_punitario']); ?></td>
                    <td style="text-align: right"><?= formatoNumero($total); ?></td>
                    <td style="text-align: right">
                        <button class="btn btn-primary" type="button" onclick="ventana(47,<?= $x; ?>)"><i
                                class="icon-edit icon-white"></i></button>
                    </td>
                </tr>
            <?php

            }
        

        //print $x;
        $x++;


    }

    ?>

    <tr>
        <td colspan="7" style="text-align: center">Numero de registros encontrados:  <?= $x; ?></td>
    </tr>
    <?php if ($cuenta_registros > 0) { ?>
        <tr>
            <td colspan="7" style="text-align: center">
                <button class="btn btn-primary" type="button" id="guardars"
                        onclick="guardarEntradaBodega('<?= $nombreUsuario ?>',<?= $result['moneda_id'] ?>,<?= $idProyecto ?>,'<?= $tipoDocumento ?>')">
                    <i class="icon-ok icon-white"></i> Guardar
                </button>
            </td>
        </tr>
    <?php } ?>
    </table>

<?
}
?>
