<?php
class texto
{
    public $texto1="Yesica Rubí ";
    public $texto2="Soto ";
    public $texto3="Quezada ";
    public function imprimirtexto()
    {
        print $this->texto1;
        print $this->texto2;
        print $this->texto3;

    }
}
$obj1=new texto;
$obj1->imprimirtexto();
?>