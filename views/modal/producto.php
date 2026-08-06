<div class="modal fade" id="modalProducto" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h4 class="modal-title">

                    Detalle del Producto

                </h4>

                <button

                    class="btn-close"

                    data-bs-dismiss="modal">

                </button>

            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6 text-center">

                        <img

                            id="modalImagen"

                            class="img-fluid rounded">

                    </div>

                    <div class="col-md-6">

                        <h2 id="modalNombre"></h2>

                        <h3

                            id="modalPrecio"

                            class="text-danger">

                        </h3>

                        <p>

                            <strong>Categoría:</strong>

                            <span id="modalCategoria"></span>

                        </p>

                        <p>

                            <strong>Stock:</strong>

                            <span id="modalStock"></span>

                        </p>

                        <p id="modalDescripcion"></p>

                        <div class="my-4">

                            <label class="fw-bold mb-2">

                                Cantidad

                            </label>

                            <div class="d-flex align-items-center">

                                <button

                                    class="btn btn-outline-danger"

                                    id="btnMenos">

                                    -

                                </button>

                                <input

                                    type="number"

                                    id="cantidadProducto"

                                    class="form-control text-center mx-2"

                                    value="1"

                                    min="1"

                                    style="width:90px;">

                                <button

                                    class="btn btn-outline-success"

                                    id="btnMas">

                                    +

                                </button>

                            </div>

                        </div>

                        <button

                            class="btn btn-danger btn-lg w-100"

                            id="btnAgregarCarrito">

                            🛒 Agregar al carrito

                        </button>

                        <hr>

                        <h5 class="mt-4">

                            Productos relacionados

                        </h5>

                        <div

                            class="row mt-3"

                            id="productosRelacionados">

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>