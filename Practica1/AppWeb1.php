<?php
//Progra,a para imprimir mensaje de Bienvenida
//Creado por Yesica Rubi Soto Quezada
//Fecha 9/septiembre/2025
//appweb1.php
class texto
{
    public $texto1="Bienvenidos a programación de App Web ";
    public function imprimirtexto()
    {
        echo $this->texto1;
        print $this->texto1;
        //usaremos solo print de aqui en adelante
    }
}
$obj1=new texto;
$obj1->imprimirtexto();
?>