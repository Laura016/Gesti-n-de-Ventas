<?php
//se crea la clase controlador
class productController extends controller {
   //se crea un atributo privado de la clase 
   private $modelP;

   //se llama al constructor de la clase que arga el mdlProdcut
   public function __construct() {
      $this->modelP = $this->loadModel("mdlProduct");
   }

   // Método para ver todos los productos registrados
   public function viewProducts() {
       // Verifica si se ha hecho clic en el botón de actualización
       if (isset($_POST['btnUpdate'])) {
           // Asigna los valores recibidos del formulario a las propiedades del modelo

           $this->modelP->__SET('nombre', $_POST['txtNombre']);
           $this->modelP->__SET('cantidad', $_POST['txtCantidad']);
           $this->modelP->__SET('precioUnitario', $_POST['txtPrecioUnitario']);
           $this->modelP->__SET('precioVenta', $_POST['txtPrecioVenta']);
           $this->modelP->__SET('fechaAdquisicion', $_POST['txtFechaAdquisicion']);
           $this->modelP->__SET('proveedor', $_POST['txtProveedor']);
           $this->modelP->__SET('descripcion', $_POST['txtDescripcion']);
           $this->modelP->__SET('idProducto', $_POST['txtIdProducto']);

           // Llama al método para actualizar el producto
           $update = $this->modelP->updateProduct();
           header("Location: " . URL . "productController/viewProducts");
            exit();
        }

       // Obtiene la lista de productos y categorías para mostrar en la vista
       $product = $this->modelP->viewProducts();

       // Carga las vistas de cabecera, vista de productos y pie de página
       require_once APP . "view/_templates/header.php";
       require_once APP . "view/products/viewProducts.php";
       require_once APP . "view/_templates/footer.php";
   }   

   

   // Método para registrar un nuevo producto
    // Método para registrar un nuevo producto
    public function registerProduct() {
      if (isset($_POST['btnSubmit'])) {
          // Validar y asignar datos al modelo
          $this->modelP->__SET('idCategoria', $_POST['selIdCategoria']);
          $this->modelP->__SET('nombre', $_POST['txtNombre']);
          $this->modelP->__SET('cantidad', $_POST['txtCantidad']);
          $this->modelP->__SET('precioUnitario', $_POST['txtPrecioUnitario']);
          $this->modelP->__SET('precioVenta', $_POST['txtPrecioVenta']);
          $this->modelP->__SET('fechaAdquisicion', $_POST['txtFechaAdquisicion']);
          $this->modelP->__SET('proveedor', $_POST['txtProveedor']);
          $this->modelP->__SET('descripcion', $_POST['txtDescripcion']);
  
          // Procesar la imagen
          if (isset($_FILES['txtImg']) && $_FILES['txtImg']['error'] === UPLOAD_ERR_OK) {
              $this->modelP->__SET('imagen', file_get_contents($_FILES['txtImg']['tmp_name']));
          } else {
              $this->modelP->__SET('imagen', null);
          }
  
          // Registrar el producto
          $register = $this->modelP->registerProduct();
  
          if ($register) {
              // Obtener el último ID si es necesario
              $lastId = $this->modelP->viewLastProduct();
              $lastIdValue = is_array($lastId) ? ($lastId['lastId'] ?? null) : $lastId;
              $this->modelP->__SET('idProducto', $lastIdValue);
  
              // Redirigir a la vista de productos
              header("Location: " . URL . "productController/viewProducts");
              exit();
          } else {
              echo "Error: No se pudo registrar el producto.";
          }
      }
  
      // Cargar categorías y vistas
      $categoria = $this->modelP->viewTypeProduct();
      require_once APP . "view/_templates/header.php";
      require_once APP . "view/products/registerProduct.php";
      require_once APP . "view/_templates/footer.php";
  }

   // Método para eliminar un producto
   //public function deleteProduct() {
     //  if (isset($_POST['id_Producto'])) {
       //    $idProducto = $_POST['id_Producto'];
         //  $delete = $this->modelP->deleteProduct($idProducto);
       //}
   //}

   //metodo para eliminar
   public function deleteProduct() {
    $status = $this -> modelP ->deleteProduct($_POST['idProducto']);
    echo 1;                
}

   // Método para cambiar el estado de un producto (habilitar/deshabilitar)
//    public function changeStatus() {
//        if (isset($_POST['id_Producto'])) {
//            $idProducto = $_POST['id_Producto'];
//            $statusChanged = $this->modelP->changeStatus($idProducto);
//            if ($statusChanged) {
//                echo 1;
//            } else {
//                echo 0;
//            }
//        }
//    }
        public function changeStatusP(){
            $status = $this -> modelP ->changeStatusP($_POST['idProducto']);
        }
}
?>