<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252" />
<title>Documento sin t&iacute;tulo</title>
</head>
<?
include ("lib/config.php");
//require('../sueldos/incluidos/fpdf.php');
//$base4->debug=true;


$idProyecto = $_GET['idProyecto'];
$vers = $_GET['vers'];

$idProyecto = 1040;
$vers = 2;



?>
<body>
<table width="600" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td width="280" align="right">Copreq al </td>
    <td width="320"> <form id="form1" name="form1" method="GET" action="copreq.php">
      <select name="fecha" id="fecha">
	    <?
		$sql="SELECT `copreqperiodo`.copreqperiodo_id,
		DATE_FORMAT(`copreqperiodo`.copreqperiodo_fecha,'%d-%m-%Y') AS copreqperiodo_fecha
        FROM `copreqperiodo` ORDER BY `copreqperiodo`.copreqperiodo_id";
		$vPER= $base8->GetArray($sql);
		foreach($vPER AS $vPER)
		{
		?>
        <option value="<?=$vPER['copreqperiodo_id']?>"><?=$vPER['copreqperiodo_fecha']?></option>
		<?
		}
		?>
		
      </select>
      <input type="submit" name="Submit" value="Generar" />
    </form>
    </td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
</table>
</body>
</html>
