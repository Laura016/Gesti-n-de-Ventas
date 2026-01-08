<div class="row">
  <div class="col-md-12 col-sm-12 ">
    <div class="x_panel">
      <div class="x_title">
        <h2>Registro de Productos <small>Sessions</small></h2>
        <ul class="nav navbar-right panel_toolbox">
          <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><i class="fa fa-wrench"></i></a>
            <ul class="dropdown-menu" role="menu">
              <li><a href="#">Settings 1</a></li>
              <li><a href="#">Settings 2</a></li>
            </ul>
          </li>
          <li><a class="close-link"><i class="fa fa-close"></i></a></li>
        </ul>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <!-- Smart Wizard -->
        <p>Para registrar productos siga los siguientes pasos</p>
        <div id="wizard" class="form_wizard wizard_horizontal">
          <ul class="wizard_steps">
            <li>
              <a href="#step-1">
                <span class="step_no">1</span>
                <span class="step_descr">Step 1<br /><small>Step 1 description</small></span>
              </a>
            </li>
            <li>
              <a href="#step-2">
                <span class="step_no">2</span>
                <span class="step_descr">Step 2<br /><small>Step 2 description</small></span>
              </a>
            </li>
            <li>
              <a href="#step-3">
                <span class="step_no">3</span>
                <span class="step_descr">Step 3<br /><small>Step 3 description</small></span>
              </a>
            </li>
          </ul>

          <form class="form-horizontal form-label-left" method="post" enctype="multipart/form-data">
            <div id="step-1">

            <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align">Type Product</label>
                <div class="col-md-6 col-sm-6 ">
                  <select class="form-control" name="selIdCategoria">
                    <option>choose option</option>
                    <?php foreach ($categoria as $cat): ?>
                      <option value="<?php echo $cat['idCategoria']; ?>"><?php echo $cat['descripcionC']; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="form-group row">
              <label for="" class="col-form-label col-md-3 col-sm-3 label-align">Adjuntar</label>
                <div class="col-md-6 col-sm-6 ">
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" name="txtImg" id="txtImg" class="custom-file-input">
                      <label for="" class="custom-file-label">Seleccionar</label>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <div class="col-sm-12 my-1">
                <div class="form-group">
                  <label for="exampleInputFile">Adjuntar Imagen Producto</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="txtFoto" id="exampleInputFile">
                        <label class="custom-file-label" for="exampleInputFile">Seleccionar imagen</label>
                      </div>
                    <div class="input-group-append"></div>
                </div>   
              </div> -->

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Cantidad<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input type="text" id="txtCantidad" required="required" class="form-control" name="txtCantidad" placeholder="escribe la cantidad">
                </div>
              </div>
            </div>

            <div id="step-2">
              <h2 class="StepTitle">Step 2 Content</h2>
              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Precio Unitario <span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input type="text" id="txtPrecioUnitario" required="required" class="form-control" name="txtPrecioUnitario" placeholder="escribe el Precio Unitario">
                </div>
              </div>

              <div class="form-group row">
                <label for="" class="col-form-label col-md-3 col-sm-3 label-align">Precio Venta</label>
                <div class="col-md-6 col-sm-6 ">
                  <input id="txtPrecioVenta" class="form-control col" type="text" name="txtPrecioVenta" placeholder="escribe el Precio Venta">
                </div>
              </div>

            </div>

            <div id="step-3">
              <h2 class="StepTitle">Step 3 Content</h2>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align">Fecha Adquisicion <span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input id="txtFechaAdquisicion" class="date-picker form-control" required="required" type="date" name="txtFechaAdquisicion" placeholder="Selecciona la Fecha de Adquisicion">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Proveedor<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input type="text" id="txtProveedor" required="required" class="form-control" name="txtProveedor" placeholder="escribe el nombre del Proveedor">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Description</label>
                  <div class="col-md-6 col-sm-6 ">
                    <textarea id="txtDescripcion" class="form-control" name="txtDescripcion" placeholder="Enter Description"></textarea>
                  </div>
              </div>

              <div class="form-group row">
                <label for="" class="col-form-label col-md-3 col-sm-3 label-align">Nombre</label>
                <div class="col-md-6 col-sm-6 ">
                  <input id="txtNombre" class="form-control col" type="text" name="txtNombre" placeholder="digita el nombre">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-9 col-sm-9 offset-md-3">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-info" name="btnSubmit">Submit</button>
                </div>
              </div>
            </div>

          </form>
        </div>
        <!-- End SmartWizard Content -->
      </div>
    </div>
  </div>
</div>
<!-- /page content -->