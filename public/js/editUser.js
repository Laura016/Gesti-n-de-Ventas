function changeStatus(id) {
    //alert(id);
    Swal.fire({
        title: "Would you like to change Status?",
        icon: 'warning', // Cambiado a minúsculas
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, change it'
    }).then((result) => {
        if (result.isConfirmed) {
            // Muestra mensaje de éxito
            Swal.fire({
                icon: 'success',
                title: 'Status changed',
                confirmButtonText: "Ok",
                timer: 1500,
                willClose: () => { // Usa willClose para manejar la recarga
                    $.ajax({
                        type: "POST",
                        url: url + "userController/changeStatus",
                        data: { 'id':id }
                    }).done(function (result) {
                        window.location.href = url + "userController/viewUsers";
                        window.reload()
                    }).fail(function (error) {
                        console.log(error);
                    });
                }
            });
        }
    });
}

function deleteUser(id) {
    //alert(id);
    Swal.fire({
        title: "Would you like to Delete User?",
        icon: 'warning', // Cambiado a minúsculas
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Muestra mensaje de éxito
            Swal.fire({
                icon: 'success',
                title: 'delete User',
                confirmButtonText: "Ok",
                timer: 1500,
                willClose: () => { // Usa willClose para manejar la recarga
                    $.ajax({
                        type: "POST",
                        url: url + "userController/deleteUser",
                        data: { 'id':id }
                    }).done(function (result) {
                        window.location.href = url + "userController/viewUsers";
                        window.reload()
                    }).fail(function (error) {
                        console.log(error);
                    });
                }
            });
        }
    });
}

//metodo editar
function dataUser(userData){
    // alert(userData.idUser)
 //asignar cada data del usuario a su respectivo campo del formulario del modal
 document.getElementById("txtIdUser").value = userData.idUser;
 document.getElementById("txtDocument").value = userData.Document;
 document.getElementById("txtNames").value = userData.Names;
 document.getElementById("txtLastname").value = userData.Lastname;
 document.getElementById("txtUsername").value = userData.userName;
 document.getElementById("txtEmail").value = userData.Email;
 document.getElementById("txtPhone").value = userData.Phone;
 document.getElementById("txtAddress").value = userData.Address;
 document.getElementById("txtPassword").value = userData.PASSWORD;
}
