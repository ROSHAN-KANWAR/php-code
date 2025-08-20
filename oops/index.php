<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Hello Php Coder - Welcome to MY Workspace</title>
</head>
<body>
<div class="center_code">
    <h2>Roshan Kanwar from korba</h2>

<?php

class Fruits {

 private $name;

  function __construct($srt){
    echo "hello i am contrustructror";
    $this->name = $srt;
  }


  private function Apple(){
    echo "roshan hakk";
  }
} 

$obj = new fruits("roshan kanwar");
echo $obj->name;



?>
































</div>
</body>
</html>