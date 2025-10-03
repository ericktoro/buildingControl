<?
$id_get=$_GET['id_get'];

$script_body='onLoad="reenvios2()"';

$imagenPdf=IMAGENES_DIR."pdf.png";
?><br><br><br><br><br>
	<table width="100%" border="0" cellpadding="1" cellspacing="1" align="center">
    <tr height="25">
			<td width="100%" align="center"><a href="valeBodega.php?id_get=<?=$id_get?>"><img src="<?=$imagenPdf; ?>" alt="PDF" border="0" width="45" height="45" /></a></td>
	</tr>
	</table>
<?php 


?>