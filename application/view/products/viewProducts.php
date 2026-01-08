<div class="row">
    <div class="col-md-12 col-sm-12 ">
        <div class="x_panel">
            <div class="x_title">
                <h2>Existencias<small>Products</small></h2>
                <ul class="nav navbar-right panel_toolbox">
                    <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Settings 1</a>
                            <a class="dropdown-item" href="#">Settings 2</a>
                        </div>
                    </li>
                    <li><a class="close-link"><i class="fa fa-close"></i></a></li>
                </ul>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card-box table-responsive">
                            <p class="text-muted font-13 m-b-30">
                                Gestion de productos
                            </p>
                            <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Descripcion</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Sale Price</th>
                                        <th>Imagen</th>
                                        <th>Actions</th>
                                        <th>Status</th>                                       

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    foreach($product as $product): 
                                    // Prepara los datos del producto actual en un arreglo
                                    $productData = [
                                        'idProducto' => $product['idProducto'],
                                        'nombre' => $product['nombre'],
                                        'cantidad' => $product['cantidad'],
                                        'precioUnitario' => $product['precioUnitario'],
                                        'precioVenta' => $product['precioVenta'],
                                        'estado' => $product['estado'],
                                        'fechaAdquisicion' => $product['fechaAdquisicion'],
                                        'proveedor' => $product['proveedor'],
                                        'descripcion' => $product['descripcion']
                                    ];
                                    ?>
                                    <tr>
                                        <td><?php echo $product['idProducto']; ?></td>
                                        <td><?php echo $product['nombre']; ?></td>
                                        <td><?php echo $product['descripcionC']; ?></td>
                                        <td><?php echo $product['descripcion']; ?></td>
                                        <td><?php echo $product['cantidad']; ?></td>
                                        <td><?php echo $product['precioUnitario']; ?></td>
                                        <td><?php echo $product['precioVenta']; ?></td>
                                    <td>
                                    <img height="50px" width="50px" src="data:image/jpeg;base64,<?php echo base64_encode($product['imagen']); ?>" />
                                    </td>
                                    
                                        <td>
                                            <?php if($product['estado']==1): ?>
                                                <label class="badge badge-pill badge-success">disponible</label>
                                            <?php else: ?>
                                                <label class="badge badge-pill badge-danger">No Disponible</label>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <td>
                                            <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" 
                                                data-target="#modal-edit" 
                                                onclick="productData(<?php echo htmlspecialchars(json_encode($productData), ENT_QUOTES, 'UTF-8'); ?>)">
                                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-xs" 
                                                onclick="changeStatusP('<?php echo $product['idProducto']; ?>')">
                                                <i class="fa fa-exchange" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-xs" 
                                                onclick="deleteProduct('<?php echo $product['idProducto']; ?>')">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal for editing product -->
            <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-edit">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Update Product</h4>
                            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"></span></button>
                        </div>
                        <div class="modal-body">
                            <form method="post">
                                <input type="text" name="txtIdProducto" id="txtIdProducto" hidden>
                                <div class="form-group row">
                                        <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Name </label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input type="text" id="txtNombre" name="txtNombre"  class="form-control" placeholder="Enter Product Name">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Quantity</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtCantidad" class="form-control col" type="number" name="txtCantidad" placeholder="Enter Quantity">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Unit Price</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtPrecioUnitario" class="form-control col" type="number" name="txtPrecioUnitario" placeholder="Enter Unit Price">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Sale Price</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtPrecioVenta" class="form-control col" type="number" name="txtPrecioVenta" placeholder="Enter Sale Price">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">THC Content</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtThcContenido" class="form-control col" type="number" name="txtThcContenido" placeholder="Enter THC Content">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">CBD Content</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtCbdContenido" class="form-control col" type="number" name="txtCbdContenido" placeholder="Enter CBD Content">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Acquisition Date</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input type="date" id="txtFechaAdquisicion" name="txtFechaAdquisicion" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">dealer</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <input id="txtProveedor" class="form-control col" type="text" name="txtProveedor" placeholder="Enter dealer">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Description</label>
                                    <div class="col-md-6 col-sm-6 ">
                                        <textarea id="txtDescripcion" class="form-control" name="txtDescripcion" placeholder="Enter Description"></textarea>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-9 col-sm-9 offset-md-3">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-info" name="btnUpdate">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>