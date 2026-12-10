document.addEventListener('DOMContentLoaded', () => {

    aplicarMascaraCpfCnpj();

});

function aplicarMascaraCpfCnpj() {

    const campos = document.querySelectorAll('.cpf-mask, .cpf-cnpj-mask');

    campos.forEach(campo => {

        campo.addEventListener('input', function () {

            let valor = this.value.replace(/\D/g, '');

            if (valor.length <= 11) {

                valor = valor.substring(0, 11);

                valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
                valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
                valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');

            }

            else {

                valor = valor.substring(0, 14);

                valor = valor.replace(/^(\d{2})(\d)/, '$1.$2');
                valor = valor.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
                valor = valor.replace(/\.(\d{3})(\d)/, '.$1/$2');
                valor = valor.replace(/(\d{4})(\d)/, '$1-$2');

            }

            this.value = valor;

        });

    });

}
