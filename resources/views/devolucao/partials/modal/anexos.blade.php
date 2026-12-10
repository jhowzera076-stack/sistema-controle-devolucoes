<div
    class="modal fade"
    id="modalAnexos"
    tabindex="-1"
    aria-labelledby="modalAnexosLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="modalAnexosLabel">

                    <i class="bi bi-paperclip me-2"></i>

                    Anexos da Devolução

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Fechar">
                </button>

            </div>

            <form
                id="formAnexos"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-body">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Selecionar arquivos

                        </label>

                        <input
                            type="file"
                            name="arquivos[]"
                            class="form-control"
                            multiple
                            accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx">

                        <div class="form-text">

                            É possível selecionar vários arquivos.

                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">

                        Arquivos anexados

                    </h6>

                    <div id="listaAnexos">

                        <div class="alert alert-light border mb-0">

                            Os anexos serão carregados quando o modal for aberto.

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Fechar

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-upload me-2"></i>

                        Enviar arquivos

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
