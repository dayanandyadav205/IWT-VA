<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>

  <?php include '../include/header.php'; ?>

  <?php
  $xml = new DOMDocument();
  $xml->load('books.xml');

  $xsl = new DOMDocument();
  $xsl->load('books.xsl');

  $proc = new XSLTProcessor();
  $proc->importStylesheet($xsl);
  echo $proc->transformToXML($xml);
  ?>

  <?php include '../include/footer.php'; ?>
</body>

</html>