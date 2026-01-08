<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Ventas Realizadas<small>Sales</small></h2>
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
                                Gestion de ventas
                            </p>
                            <table id="datatable" class="table table-striped table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>IdVenta</th>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Cantidad</th>
                                        <th>Subtotal</th>
                                        <th>Total</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sale as $sale): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($sale['idVenta'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($sale['idCliente'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($sale['fecha'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($sale['cantidad'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($sale['subtotal'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($sale['totalVenta'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-xs" data-toggle="modal" 
                                                data-target="#modal-edit" 
                                                onclick="salesData(<?= htmlspecialchars(json_encode($sale), ENT_QUOTES, 'UTF-8') ?>)">
                                                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-xs" 
                                                onclick="deleteSale('<?= htmlspecialchars($sale['idVenta'], ENT_QUOTES, 'UTF-8') ?>')">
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
        </div>
    </div>
</div>

<!-- Modal for editing sales -->
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="modal-edit">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Update Sale</h4>
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"></span></button>
            </div>
            <div class="modal-body">
                <form method="post">
                    <input type="text" name="txtIdVenta" id="txtIdVenta" hidden>
                    <div class="form-group">
                        <label for="txtIdCliente">Document Client</label>
                        <input type="number" id="txtIdCliente" class="form-control" name="txtIdCliente" required>
                    </div>
                    <div class="form-group">
                        <label for="txtFecha">Date</label>
                        <input type="date" id="txtFecha" class="form-control" name="txtFecha" required>
                    </div>
                    <div class="form-group">
                        <label for="txtCantidad">Cantidad</label>
                        <input type="number" id="txtCantidad" class="form-control" name="txtCantidad" required>
                    </div>
                    <div class="form-group">
                        <label for="txtSubtotal">Subtotal</label>
                        <input type="number" id="txtSubtotal" class="form-control" name="txtSubtotal" required>
                    </div>
                    <div class="form-group">
                        <label for="txtTotalVenta">Total</label>
                        <input type="number" id="txtTotalVenta" class="form-control" name="txtTotalVenta" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="btnUpdate">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>