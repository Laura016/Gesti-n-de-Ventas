<div class="row">
  <div class="col-md-12 col-sm-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Registro de Ventas <small>Sessions</small></h2>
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
        <p>Para registrar una venta ingrese los datos requeridos</p>
        <div id="wizard" class="form_wizard wizard_horizontal">
          <ul class="wizard_steps">
            <li>
              <a href="#step-1">
                <span class="step_no">1</span>
                <span class="step_descr">Step 1<br /><small>Step 1 description</small></span>
              </a>
            </li>
          </ul>

            <form class="form-horizontal form-label-left" method="post">
              <div id="step-1">
              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Document Cliente<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input type="number" id="txtIdCliente" required="required" class="form-control" name="txtIdCliente" placeholder="Escriba la cedula del cliente">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align">Fecha Venta<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                  <input id="txtFecha" class="date-picker form-control" required="required" type="date" name="txtFecha" placeholder="Selecciona la Fecha de Venta">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Cantidad<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                <input type="number" id="txtCantidad" required="required" class="form-control" name="txtCantidad" placeholder="Escribe la cantidad">                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Subtotal<span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 ">
                <input type="number" id="txtSubtotal" required="required" class="form-control" name="txtSubtotal" placeholder="Escribe el subtotal">                </div>
              </div>

              <div class="form-group row">
                <label class="col-form-label col-md-3 col-sm-3 label-align" for="">Total</label>
                  <div class="col-md-6 col-sm-6 ">
                  <input type="number" id="txtTotalVenta" class="form-control" name="txtTotalVenta" placeholder="Ingrese el total">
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