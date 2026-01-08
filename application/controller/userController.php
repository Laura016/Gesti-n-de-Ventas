<?php
//crear el objeto y heredar
class userController extends controller{
    //atributos
    private $modelU;

    //el controlador requiere del constructor
    public function __construct(){
        //isntanciar los modelos que se lleguen a necesitar
     $this-> modelU = $this->loadModel("mdlUsers");   
    }
    
    public function index() {
    $error = false;

    if (isset($_POST['btnLogin'])) {
        // Sanitización de datos de entrada
        $username = filter_input(INPUT_POST, 'txtUsername', FILTER_SANITIZE_STRING);
        $password = filter_input(INPUT_POST, 'txtPassword', FILTER_SANITIZE_STRING);

        // Establecer los valores en el modelo
        $this->modelU->__SET('username', $username);
        $this->modelU->__SET('password', $password);

        // Validar usuario
        $validate = $this->modelU->validateUser ();

        // Condicional para usar el sweetalert
        if ($validate) {
            $_SESSION['alert'] = "Swal.fire({
                position: '',
                icon: 'success',
                title: 'Done',
                showConfirmButton: false,
                timer: 1500
            })";

            // Activamos la sesión
            $_SESSION['SESSION_START'] = true;
            $_SESSION['Names'] = $validate['Names'];
            $_SESSION['idUser '] = $validate['idUser '];
            $_SESSION['LastName'] = $validate['LastName'];
            $_SESSION['Document'] = $validate['Document'];
            $_SESSION['userName'] = $validate['userName'];
            $_SESSION['Description'] = $validate['Description'];

            header("Location: " . URL . "userController/main");
            exit();
        } else {
            $_SESSION['alert'] = "Swal.fire({
                position: 'center',
                icon: 'error',
                title: 'mistake',
                showConfirmButton: false,
                timer: 1500
            })";

            header("Location: " . URL . "userController/index");
            exit();
        }
    }

    require_once APP . "view/users/login.php";
}

    //metodo para el admin 
    public function main(){
        require_once APP."view/_templates/header.php";
        require_once APP."view/users/main.php";
        require_once APP."view/_templates/footer.php";
    }

    //metodo para ver todos los usuarios registrados
    public function viewUsers(){
        if(isset($_POST['btnUpdate'])){
            
            $this->modelU->__SET('document', $_POST['txtDocument']);
            $this->modelU->__SET('names', $_POST['txtNames']);
            $this->modelU->__SET('lastname', $_POST['txtLastname']);
            $this->modelU->__SET('phone', $_POST['txtPhone']);
            $this->modelU->__SET('email', $_POST['txtEmail']);
            $this->modelU->__SET('address', $_POST['txtAddress']);
            $this->modelU->__SET('username', $_POST['txtUsername']);
            $this->modelU->__SET('password', $_POST['txtPassword']);
            $this->modelU->__SET('idUser', $_POST['txtIdUser']);

            $update =$this->modelU->updateUser();
            // var_dump($update);
            // exit;
            header("Location: ". URL . "userController/viewUsers");
        }
        $users=$this->modelU->viewUsers();
        $roles=$this->modelU->viewRoles();
        require_once APP."view/_templates/header.php";
        require_once APP."view/users/viewUsers.php";
        require_once APP."view/_templates/footer.php";
    }

    //metodo para registrar usuarios
    public function registerUser(){
        //validamos si existen los atributos del modelo y los name del formulario
        if(isset($_POST['btnSubmit'])){
            $this->modelU->__SET('idTypeDocument', $_POST['selDocument']);
            $this->modelU->__SET('document', $_POST['txtDocument']);
            $this->modelU->__SET('names', $_POST['txtNames']);
            $this->modelU->__SET('lastname', $_POST['txtLastNames']);
            $this->modelU->__SET('birthDate', $_POST['txtBirthDate']);
            $this->modelU->__SET('phone', $_POST['txtPhone']);
            $this->modelU->__SET('email', $_POST['txtEmail']);
            $this->modelU->__SET('address', $_POST['txtAddress']);
            $this->modelU->__SET('gender', $_POST['txtGender']);


            $people=$this->modelU->registerPeople();
            //mandar registro
            if($people== true){
                $lastId=$this->modelU->viewLastId();
                $lastIdValue=null;
                    foreach($lastId as $value){
                        $lastIdValue=$value['lastId'];
                    }
                }
                $this->modelU ->__SET('idPerson', $lastIdValue);
                $this->modelU->__SET('username', $_POST['txtUsername']);
                $this->modelU->__SET('password', $_POST['txtPassword']);
                $this->modelU->__SET('idRol', $_POST['selRol']);

                $user =$this->modelU->registerUser();
                header("Location: ". URL . "userController/viewUsers");
            }
                $roles=$this->modelU->viewRoles();
                $documentType=$this->modelU->viewDocumentType();
                require_once APP."view/_templates/header.php";
                require_once APP."view/users/registerUser.php";
                require_once APP."view/_templates/footer.php";
            }
            //funcion o metodo para cambiar estado
            public function changeStatus(){
                $status = $this -> modelU ->changeStatus($_POST['id']);
            }
            //metodo para eliminar
            public function deleteUser(){
                $status = $this -> modelU ->deleteUser($_POST['id']);
                echo 1;                
            }

            public function logOut(){
                if (isset($_SESSION['SESSION_START'])) {
                    session_destroy();
                }
                header("Location: ". URL . "home/index");
            }

            public function registerLogin () {
                // Validamos si existen los atributos del modelo y los name del formulario
                if (isset($_POST['btnSubmit'])) {
                    // Aquí puedes reutilizar el código existente
                    $this->modelU->__SET('idTypeDocument', $_POST['selDocument']);
                    $this->modelU->__SET('document', $_POST['txtDocument']);
                    $this->modelU->__SET('names', $_POST['txtNames']);
                    $this->modelU->__SET('lastname', $_POST['txtLastNames']);
                    $this->modelU->__SET('birthDate', $_POST['txtBirthDate']);
                    $this->modelU->__SET('phone', $_POST['txtPhone']);
                    $this->modelU->__SET('email', $_POST['txtEmail']);
                    $this->modelU->__SET('address', $_POST['txtAddress']);
                    $this->modelU->__SET('gender', $_POST['txtGender']);
            
                    // Registrar persona
                    $people = $this->modelU->registerPeople();
                    if ($people == true) {
                        $lastId = $this->modelU->viewLastId();
                        $lastIdValue = null;
                        foreach ($lastId as $value) {
                            $lastIdValue = $value['lastId'];
                        }
                        $this->modelU->__SET('idPerson', $lastIdValue);
                        $this->modelU->__SET('username', $_POST['txtUsername']);
                        $this->modelU->__SET('password', $_POST['txtPassword']);
                        $this->modelU->__SET('idRol', $_POST['selRol']);
            
                        // Registrar usuario
                        $user = $this->modelU->registerUser ();
                        header("Location: " . URL . "userController/viewUsers");
                    }
                }
            
                // Cargar roles y tipos de documento si es necesario
                $roles = $this->modelU->viewRoles();
                $documentType = $this->modelU->viewDocumentType();
                
                require_once APP . "view/_templates/header.php";
                require_once APP . "view/users/registerLogin.php"; // Puedes reutilizar esta vista si la necesitas
                require_once APP . "view/_templates/footer.php";
            }
        }  
    ?>