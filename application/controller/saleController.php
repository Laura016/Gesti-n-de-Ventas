<?php 
class saleController extends Controller{
    // se crea un atributo privado para la clase
    private $modelS;

    public function __construct(){
        // Instanciar los modelos que se lleguen a necesitar
        $this->modelS = $this->loadModel("mdlVentas");   
    }

    // Método para ver todas las ventas
    public function viewSale(){
        // Verificar si se haya actualizado
        if (isset($_POST['btnUpdate'])) {
            // Se asignan los valores recibidos del formulario a las propiedades del modelo
            $this->modelS->__SET('idVenta', $_POST['txtIdVenta']);  // Asegúrate de recibir el idVenta
            $this->modelS->__SET('idCliente', $_POST['txtIdCliente']);
            $this->modelS->__SET('fecha', $_POST['txtFecha']);
            $this->modelS->__SET('cantidad', $_POST['txtCantidad']);
            $this->modelS->__SET('subtotal', $_POST['txtSubtotal']);
            $this->modelS->__SET('totalVenta', $_POST['txtTotalVenta']);

            // Llama al método para actualizar la venta
            $update = $this->modelS->updateSale();
            
            // Redirigir a la vista de ventas
            header("Location: " . URL . "saleController/viewSale");
            exit();
        }

        // Obtiene la lista de ventas
        $sale = $this->modelS->viewSale();

        // Carga las vistas de ventas
        require_once APP . "view/_templates/header.php";
        require_once APP . "view/ventas/viewSale.php";
        require_once APP . "view/_templates/footer.php";
    }

    // Método para registrar una nueva
    public function registerSale() {
        // Botón que recibe los datos POST
        if (isset($_POST['btnSubmit'])) {
            // Traer los datos de entrada
            $this->modelS->__SET('idCliente', $_POST['txtIdCliente']);
            $this->modelS->__SET('fecha', $_POST['txtFecha']);
            $this->modelS->__SET('cantidad', $_POST['txtCantidad']);
            $this->modelS->__SET('subtotal', $_POST['txtSubtotal']);
            $this->modelS->__SET('totalVenta', $_POST['txtTotalVenta']);

            // Se llama al método insert del modelo para insertar los datos guardados
            $register = $this->modelS->registerSale();
           //var_dump($register);
            //exit;
            // Redirigir a la vista de ventas
            header("Location: " . URL . "saleController/viewSale");
            exit();
        }
        // Se pasa los datos a la vista registerSale
        require_once APP . "view/_templates/header.php";
        require_once APP . "view/ventas/registerSale.php";
        require_once APP . "view/_templates/footer.php";
    }


    // Método para eliminar
    public function deleteSale() {
        if (isset($_POST['idVenta'])) {
            $sale = $this->modelS->deleteSale($_POST['idVenta']);
            echo 1;  // Retorna una respuesta positiva
        } else {
            echo 0;  // Si no se encuentra el idVenta
        }
    }

    
}
?>