<?php
class mdlVentas{
    //crear atributos
    public $db;
    public $idVenta;
    public $idCliente;
    public $fecha;
    public $cantidad;
    public $subtotal;
    public $totalVenta;

    //traer  los metodos get y set de la clase padre
    //solo se traen los metodos costruc set y get cuando no tiene herencia
    //metodo para setear o fijar datos
    public function __SET($attr, $value){
        //instanciar el attr
        $this->$attr = $value;
    }
    //se utiliza para obtener
    public  function __GET($attr){
        //retonar e instanciar
        return $this->$attr;
    }

    //crear el constructor 
    public  function __construct($db){
        $this->db = $db;
        try {
            $this->db=$db;
        }catch(PDOException $e){
            exit("error, connecting Database");
        }
    }

    public function viewSale() {
        // Crear la consulta
        $sql = "SELECT * FROM ventas";
        // Preparar la consulta
        $query = $this->db->prepare($sql);
        // Ejecutar la consulta
        $query->execute();
        // Extraer los datos
        $sale = $query->fetchAll(PDO::FETCH_ASSOC);
        return $sale;
    }


    public function registerSale() {
        // Crear la consulta SQL
        $sql = "INSERT INTO ventas (idCliente, fecha, cantidad, subtotal, totalVenta)
                VALUES(?,?,?,?,?)";
        
        // Preparar la consulta
        $stm = $this->db->prepare($sql);

        // Ejecutar la consulta, enlazando los parámetros a los valores
        $stm->bindParam(1, $this->idCliente);
        $stm->bindParam(2, $this->fecha);
        $stm->bindParam(3, $this->cantidad);
        $stm->bindParam(4, $this->subtotal);
        $stm->bindParam(5, $this->totalVenta);

        // Ejecutar la consulta
        $result = $stm->execute();
        return $result;
    }

    public function deleteSale($idVenta) {
        // Crear la consulta SQL para eliminar el producto
        $sql = "DELETE FROM ventas WHERE idVenta = ?";
    
        // Preparar la consulta
        $query = $this->db->prepare($sql);
        
        // Vincular el parámetro ID del producto
        $query->bindParam(1, $idVenta);
        
        // Ejecutar la consulta
        return $query->execute();
    }
    
    //metodo para filtrar ventas por id
    public function filtrarVentaId($idVenta){
        //crear consulta}
        $sql="SELECT * FROM ventas WHERE idVenta = ? LIMIT 1";
        //preparar consulta
        $query = $this -> db -> prepare($sql);
        $query -> bindParam(1, $idVenta);
        $query -> execute();
        return $query ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateSale(){
        //crear la consulta
        $sql="UPDATE ventas SET idCliente = ?, fecha = ?, cantidad = ?, subtotal = ?, totalVenta = ? WHERE idVenta = ?";        // preparar la consulta
        $stm=$this->db->prepare($sql);

        // ejecutar la consulta
        // bindParam se utiliza para preparar y asociar valores a los parámetros de una consulta SQL, lo que ayuda a prevenir ataques de inyección SQL y permite una ejecución más eficiente de las consultas.
        $stm->bindParam(1, $this->idCliente);
        $stm->bindParam(2, $this->fecha);
        $stm->bindParam(3, $this->cantidad);
        $stm->bindParam(4, $this->subtotal);
        $stm->bindParam(5, $this->totalVenta);
        $stm->bindParam(6, $this->idVenta);
        // enlazar parámetros a una consulta SQL preparada. el número 1 indica el primer parámetro en la consulta SQL que se está preparando, $this->document es el valor que se va a enlazar a ese parámetro.
        // ejecutar la consulta
        $result=$stm->execute();
        return $result;
    }
  
}

?>
