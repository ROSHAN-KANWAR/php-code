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

Class Fruits{
    function __construct(){
      echo "hello from parent";
    }
    public $name;
    protected $name1;

    function Apple(){
  echo "Hello Php coder";
    }
}

class FruitsZone extends Fruits{

function __construct($strs){
    $this->name = $strs;
    parent::__construct();
}

}

$obj = new FruitsZone("roshan bhai");

$obj->apple();
echo $obj->name;

?>
































</div>
</body>
</html>