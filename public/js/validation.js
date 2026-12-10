// base
function setInvalid(input, message, errorId) {
    input.classList.add("is-invalid");
    input.classList.remove("is-valid");
    if (errorId && document.getElementById(errorId))
        document.getElementById(errorId).innerText = message;
}

function setValid(input, errorId) {
    input.classList.remove("is-invalid");
    input.classList.add("is-valid");
    if (errorId && document.getElementById(errorId))
        document.getElementById(errorId).innerText = "";
}

// cpf
function validarCPF(cpf) {
    if (/^(\d)\1+$/.test(cpf)) return false;

    let soma = 0;
    for (let i = 0; i < 9; i++)
        soma += cpf[i] * (10 - i);

    let resto = (soma * 10) % 11;
    if (resto === 10) resto = 0;
    if (resto != cpf[9]) return false;

    soma = 0;
    for (let i = 0; i < 10; i++)
        soma += cpf[i] * (11 - i);

    resto = (soma * 10) % 11;
    if (resto === 10) resto = 0;

    return resto == cpf[10];
}

// cnpj
function validarCNPJ(cnpj) {
    if (/^(\d)\1+$/.test(cnpj)) return false;

    let tamanho = cnpj.length - 2;
    let numeros = cnpj.substring(0, tamanho);
    let digitos = cnpj.substring(tamanho);

    let soma = 0;
    let pos = tamanho - 7;

    for (let i = tamanho; i >= 1; i--) {
        soma += numeros[tamanho - i] * pos--;
        if (pos < 2) pos = 9;
    }

    let resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos[0]) return false;

    tamanho++;
    numeros = cnpj.substring(0, tamanho);

    soma = 0;
    pos = tamanho - 7;

    for (let i = tamanho; i >= 1; i--) {
        soma += numeros[tamanho - i] * pos--;
        if (pos < 2) pos = 9;
    }

    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

    return resultado == digitos[1];
}

// cpf/cnpj input
function aplicarValidacaoCpfCnpj(inputId, errorId) {

    const input = document.getElementById(inputId);
    if (!input) return;

    // evita duplicação de evento
    if (input.dataset.maskApplied === "true") return;
    input.dataset.maskApplied = "true";

    input.addEventListener("input", (e) => {

        let v = e.target.value.replace(/\D/g, "");

        // máscara de CPF/CNPJ
        if (v.length <= 11) {
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
        } else {
            v = v.replace(/^(\d{2})(\d)/, "$1.$2");
            v = v.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
            v = v.replace(/\.(\d{3})(\d)/, ".$1/$2");
            v = v.replace(/(\d{4})(\d)/, "$1-$2");
        }

        e.target.value = v;

        const clean = v.replace(/\D/g, "");

        // só valida depois que termina de digitar
        if (clean.length < 11) {
            input.classList.remove("is-invalid");
            input.classList.remove("is-valid");
            if (errorId && document.getElementById(errorId))
                document.getElementById(errorId).innerText = "";
            return;
        }

        if (clean.length <= 11) {
            if (!validarCPF(clean)) {
                setInvalid(input, "CPF inválido.", errorId);
                return;
            }
        } else {
            if (clean.length < 14) {
                input.classList.remove("is-invalid");
                return;
            }

            if (!validarCNPJ(clean)) {
                setInvalid(input, "CNPJ inválido.", errorId);
                return;
            }
        }

        setValid(input, errorId);
    });
}

// genericos
function validarNome(inputId, errorId) {
    const el = document.getElementById(inputId);
    if (!el) return;

    el.addEventListener("input", () => {
        if (el.value.trim().length < 3)
            setInvalid(el, "Digite pelo menos 3 caracteres.", errorId);
        else
            setValid(el, errorId);
    });
}

function validarPedido(inputId, errorId) {
    const el = document.getElementById(inputId);
    if (!el) return;

    el.addEventListener("input", () => {
        if (!/^[A-Za-z0-9]{4,}$/.test(el.value))
            setInvalid(el, "Deve conter no mínimo 4 caracteres.", errorId);
        else
            setValid(el, errorId);
    });
}

function validarNumero(inputId, errorId) {
    const el = document.getElementById(inputId);
    if (!el) return;

    el.addEventListener("input", () => {
        if (el.value && !/^\d+$/.test(el.value))
            setInvalid(el, "Use apenas números.", errorId);
        else
            setValid(el, errorId);
    });
}

// form
function bloquearSubmitSeInvalido(formId) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener("submit", function (e) {
        if (document.querySelectorAll(".is-invalid").length > 0) {
            e.preventDefault();
            alert("Corrija os campos em vermelho antes de salvar.");
        }
    });
}
