<?php
//se crea la clase modelo 
class mdlProduct{
    // se crean los atributos publicos para todo el proyecto
    public $nombre;
    public $idProducto;
    public $imagen;
    public $cantidad;
    public $precioUnitario;
    public $precioVenta;
    public $fechaAdquisicion;
    public $proveedor;
    public $descripcion;
    public $estado;
    public $idCategoria;
    public $db;

    // Método para setear o fijar datos
    public function __SET($attr, $value){
        // Instanciar el atributo dinámicamente
        $this->$attr = $value;
    }

    // Método para obtener datos
    public function __GET($attr){
        // Retornar el atributo instanciado
        return $this->$attr;
    }

    // Constructor para la clase, que recibe la conexión a la base de datos
    public function __construct($db) {
        $this->db = $db;
        try {
            // Intentar establecer la conexión a la base de datos
            $this->db = $db;
        } catch (PDOException $e) {
            // En caso de error, mostrar mensaje y detener la ejecución
            exit("Error, connecting to the database: ");
        }
    }

    public function viewProducts() {
        // Crear la consulta
        $sql = "SELECT * FROM productos AS P INNER JOIN categorias AS C ON P.idCategoria = C.idCategoria;";
        // Preparar la consulta
        $query = $this->db->prepare($sql);
        // Ejecutar la consulta
        $query->execute();
        // Extraer los datos
        $product = $query->fetchAll(PDO::FETCH_ASSOC);
        return $product;
    }

    //metodo para traer todos los tipos de productos
    public function viewTypeProduct(){
        //crear la consulta
        $sql="SELECT * FROM categorias";
        $query= $this->db->prepare($sql);
        //ejecutar la consulta
        $query->execute();
        // extraer datos
        $categoria=$query->fetchAll(PDO::FETCH_ASSOC);
        return $categoria;
    }

    public function viewLastProduct() {
        // Crear consulta
        $sql = "SELECT MAX(idProducto) AS lastId FROM productos";
        // Preparar la consulta
        $query = $this->db->prepare($sql);
        // Ejecutar la consulta
        $query->execute();
        // Extraer los datos
        $lastId = $query->fetch(PDO::FETCH_ASSOC);
        return $lastId;
    }

    public function registerProduct() {
        // Crear la consulta SQL
        $sql = "INSERT INTO productos (imagen, nombre, cantidad, precioUnitario, precioVenta, fechaAdquisicion, proveedor, descripcion, idCategoria, estado)
                VALUES(?,?,?,?,?,?,?,?,?,?)";
        
        // Preparar la consulta
        $stm = $this->db->prepare($sql);
         //estado del usuario siempre queda activo no hace falta mandarlo desde  el formulario
         $estado=1;

        // Ejecutar la consulta, enlazando los parámetros a los valores
        $stm->bindParam(1, $this->imagen);
        $stm->bindParam(2, $this->nombre);
        $stm->bindParam(3, $this->cantidad);
        $stm->bindParam(4, $this->precioUnitario);
        $stm->bindParam(5, $this->precioVenta);
        $stm->bindParam(6, $this->fechaAdquisicion);
        $stm->bindParam(7, $this->proveedor);
        $stm->bindParam(8, $this->descripcion);
        $stm->bindParam(9, $this->idCategoria);
        $stm->bindParam(10, $estado);
        
        // Ejecutar la consulta
        $result = $stm->execute();
        return $result;
    }

    public function changeStatusP($idProducto){
        //crear la consulta
        $sql = "UPDATE productos SET estado = CASE WHEN estado = 1 THEN 0 ELSE 1 END WHERE idProducto = ?";
        $query = $this -> db -> prepare($sql);
        $query -> bindParam(1, $idProducto);
        return  $query -> execute();

    }
    public function deleteProduct($idProducto) {
        // Crear la consulta SQL para eliminar el producto
        $sql = "DELETE FROM productos WHERE idProducto = ?";
    
        // Preparar la consulta
        $query = $this->db->prepare($sql);
        
        // Vincular el parámetro ID del producto
        $query->bindParam(1, $idProducto);
        
        // Ejecutar la consulta
        return $query->execute();
    }
    
    //metodo para filtrar usuarios por id
    public function productId($idProducto){
        //crear consulta}
        $sql="SELECT * FROM productos WHERE idProducto = ? LIMIT 1";
        //preparar consulta
        $query = $this -> db -> prepare($sql);
        $query -> bindParam(1, $idProducto);
        $query -> execute();
        return $query ->fetchAll(PDO::FETCH_ASSOC);
    }


    // Método para actualizar un producto
public function updateProduct() {
    // Crear la consulta SQL para actualizar el producto
    $sql = "UPDATE productos SET
                nombre = ?, 
                cantidad = ?, 
                precioUnitario = ?, 
                precioVenta = ?, 
                fechaAdquisicion = ?, 
                proveedor = ?, 
                descripcion = ?
            WHERE idProducto = ?";

    // Preparar la consulta
    $stm = $this->db->prepare($sql);

    // Ejecutar la consulta
    // bindParam se utiliza para asociar los valores a los parámetros de la consulta SQL
    $stm->bindParam(1, $this->nombre);
    $stm->bindParam(2, $this->cantidad);
    $stm->bindParam(3, $this->precioUnitario);
    $stm->bindParam(4, $this->precioVenta);
    $stm->bindParam(5, $this->fechaAdquisicion);
    $stm->bindParam(6, $this->proveedor);
    $stm->bindParam(7, $this->descripcion);
    $stm->bindParam(8, $this->idProducto);  // El id del producto que se va a actualizar

    // Ejecutar la consulta
    $result = $stm->execute();
    return $result;
}
}

?>