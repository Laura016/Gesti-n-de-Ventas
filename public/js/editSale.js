function deleteSale(idVenta) {
    //alert(id);
    Swal.fire({
        title: "Would you like to Delete Sale?",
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
                title: 'delete Sale',
                confirmButtonText: "Ok",
                timer: 1500,
                willClose: () => { // Usa willClose para manejar la recarga
                    $.ajax({
                        type: "POST",
                        url: url + "SaleController/deleteSale",
                        data: { 'idVenta':idVenta }
                    }).done(function (result) {
                        window.location.href = url + "SaleController/viewSale";
                        window.reload()
                    }).fail(function (error) {
                        console.log(error);
                    });
                }
            });
        }
    });
}

function salesData(salesData) {
    document.getElementById("txtIdVenta").value = salesData.idVenta;
    document.getElementById("txtIdCliente").value = salesData.idCliente;
    document.getElementById("txtFecha").value = salesData.fecha;
    document.getElementById("txtCantidad").value = salesData.cantidad;
    document.getElementById("txtSubtotal").value = salesData.subtotal;
    document.getElementById("txtTotalVenta").value = salesData.totalVenta;
}