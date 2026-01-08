
function changeStatusP(idProducto) {
    //alert(idProducto);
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
                        url: url + "productController/changeStatusP",
                        data: { 'idProducto':idProducto }
                    }).done(function (result) {
                        window.location.href = url + "productController/viewProducts";
                        window.reload()
                    }).fail(function (error) {
                        console.log(error);
                    });
                }
            });
        }
    });
}

function deleteProduct(idProducto) {
    //alert(id);
    Swal.fire({
        title: "Would you like to Delete Product?",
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
                title: 'delete Product',
                confirmButtonText: "Ok",
                timer: 1500,
                willClose: () => { // Usa willClose para manejar la recarga
                    $.ajax({
                        type: "POST",
                        url: url + "productController/deleteProduct",
                        data: { 'idProducto':idProducto }
                    }).done(function (result) {
                        window.location.href = url + "productController/viewProducts";
                        window.reload()
                    }).fail(function (error) {
                        console.log(error);
                    });
                }
            });
        }
    });
}

function productData(productData) {
    document.getElementById("txtIdProducto").value = productData.idProducto;
    document.getElementById("txtNombre").value = productData.nombre;
    document.getElementById("txtCantidad").value = productData.cantidad;
    document.getElementById("txtPrecioUnitario").value = productData.precioUnitario;
    document.getElementById("txtPrecioVenta").value = productData.precioVenta;
    document.getElementById("txtThcContenido").value = productData.thcContenido;
    document.getElementById("txtCbdContenido").value = productData.cbdContenido;
    document.getElementById("txtFechaAdquisicion").value = productData.fechaAdquisicion;
    document.getElementById("txtProveedor").value = productData.proveedor;
    document.getElementById("txtDescripcion").value = productData.descripcion;
}