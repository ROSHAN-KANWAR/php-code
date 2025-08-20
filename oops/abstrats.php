<?php

echo "Hello Php Coder <br><br><br>";

abstract class Univercity{
   abstract function is12thPass();
}

class CollegeA extends Univercity{
    function is12thPass(){
  echo "You are eligble for this college - A <br>";
    }

}

class CollegeB extends Univercity{
    function is12thPass(){
  echo "You are eligble for this college - B";
    }

}


$objA = new CollegeA();

$objA->is12thPass();

$objB = new CollegeB();

$objB->is12thPass();
?>