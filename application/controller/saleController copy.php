<?php
class saleController extends controller{
    //se crea un atributo privado para la clase
    private $modelS;

    public function __construct(){
        //isntanciar los modelos que se lleguen a necesitar
     $this-> modelS = $this->loadModel("mdlVentas");   
    }

     //metodo para ver todas las ventas
     public function viewSale(){

        //Carga las vistas de ventas
        $sale = $this -> modelS -> viewSale();
       require_once APP . "view/_templates/header.php";
       require_once APP . "view/ventas/viewSale.php";
       require_once APP . "view/_templates/footer.php";
    }
}
?>