// scriptCadastro.js - Validações para cadastroUsuario.php e loginUsuario.php

document.addEventListener('DOMContentLoaded', function() {
    // Configurações de validação
    const config = {
        nome: {
            maxLength: 50,
            regex: /^[a-zA-ZÀ-ÿ\s']{2,}$/,
            message: 'Nome deve conter apenas letras e ter pelo menos 2 caracteres'
        },
        email: {
            maxLength: 80,
            regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
            message: 'Digite um email válido'
        },
        cpf: {
            maxLength: 14,
            regex: /^\d{3}\.\d{3}\.\d{3}-\d{2}$/,
            message: 'CPF deve estar no formato 000.000.000-00'
        },
        senha: {
            maxLength: 15,
            minLength: 6,
            message: 'Senha deve ter entre 6 e 15 caracteres'
        }
    };

    // Inicializar validações
    initValidations();

    function initValidations() {
        // Validação para página de cadastro
        const formCadastro = document.querySelector('form[action="cadastroUsuario.php"]');
        if (formCadastro) {
            initCadastroValidations(formCadastro);
        }

        // Validação para página de login
        const formLogin = document.querySelector('form[action="index.php"]');
        if (formLogin) {
            initLoginValidations(formLogin);
        }
    }

    function initCadastroValidations(form) {
        const campos = {
            nome: form.querySelector('input[name="txNome"]'),
            email: form.querySelector('input[name="txEmail"]'),
            cpf: form.querySelector('input[name="txCpf"]'),
            senha: form.querySelector('input[name="txSenha"]')
        };

        // Aplicar máscara CPF em tempo real
        if (campos.cpf) {
            campos.cpf.addEventListener('input', function() {
                aplicarMascaraCPF(this);
            });
        }

        // Validação no submit
        form.addEventListener('submit', function(e) {
            // Validar todos os campos
            const todosValidos = validarFormularioCadastro(campos);
            
            if (!todosValidos) {
                e.preventDefault();
                // Aplica estilos visuais nos campos inválidos
                aplicarEstilosValidacaoFormulario(campos);
            }
            // Se todos estiverem válidos, o formulário será enviado normalmente
            // para cadastroUsuario.php, que salvará os cookies e redirecionará
        });

        // Validação em tempo real para feedback visual
        Object.values(campos).forEach(campo => {
            if (campo) {
                campo.addEventListener('blur', function() {
                    validarCampoVisual(this);
                });
            }
        });
    }

    function initLoginValidations(form) {
        const campos = {
            email: form.querySelector('input[name="txEmail"]'),
            senha: form.querySelector('input[name="txSenha"]')
        };

        // Validação no submit
        form.addEventListener('submit', function(e) {
            if (!validarFormularioLogin(campos)) {
                e.preventDefault();
                aplicarEstilosValidacaoFormulario(campos);
            }
        });

        // Validação em tempo real para feedback visual
        Object.values(campos).forEach(campo => {
            if (campo) {
                campo.addEventListener('blur', function() {
                    validarCampoVisual(this);
                });
            }
        });
    }

    // Funções de validação
    function validarNome(campo) {
        const valor = campo.value.trim();
        return valor.length >= 2 && config.nome.regex.test(valor);
    }

    function validarEmail(campo) {
        const valor = campo.value.trim();
        return config.email.regex.test(valor);
    }

    function validarCPF(campo) {
        const valor = campo.value.trim();
        return config.cpf.regex.test(valor) && validarCPFNumerico(valor);
    }

    function validarSenha(campo) {
        const valor = campo.value;
        return valor.length >= config.senha.minLength && valor.length <= config.senha.maxLength;
    }

    // Validação visual em tempo real
    function validarCampoVisual(campo) {
        let isValid = false;
        
        if (campo.name === 'txNome') isValid = validarNome(campo);
        if (campo.name === 'txEmail') isValid = validarEmail(campo);
        if (campo.name === 'txCpf') isValid = validarCPF(campo);
        if (campo.name === 'txSenha') isValid = validarSenha(campo);
        
        aplicarEstiloValidacao(campo, isValid);
    }

    // Funções auxiliares
    function aplicarMascaraCPF(campo) {
        let valor = campo.value.replace(/\D/g, '');
        
        if (valor.length <= 11) {
            valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
            valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
            valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        }
        
        campo.value = valor.substring(0, 14);
    }

    function validarCPFNumerico(cpf) {
        const cpfNumerico = cpf.replace(/\D/g, '');
        return cpfNumerico.length === 11 && !/^(\d)\1+$/.test(cpfNumerico);
    }

    function aplicarEstiloValidacao(campo, isValid) {
        const insert0Div = campo.closest('.insert0');
        
        if (insert0Div) {
            insert0Div.classList.remove('campo-excedido', 'campo-atencao');
            
            if (campo.value.trim() !== '' && !isValid) {
                insert0Div.classList.add('campo-excedido');
            }
        }
    }

    function aplicarEstilosValidacaoFormulario(campos) {
        Object.values(campos).forEach(campo => {
            if (campo) {
                validarCampoVisual(campo);
            }
        });
    }

    // Validações de formulário completo
    function validarFormularioCadastro(campos) {
        const validacoes = [
            validarNome(campos.nome),
            validarEmail(campos.email),
            validarCPF(campos.cpf),
            validarSenha(campos.senha)
        ];

        return validacoes.every(valid => valid);
    }

    function validarFormularioLogin(campos) {
        const validacoes = [
            validarEmail(campos.email),
            validarSenha(campos.senha)
        ];

        return validacoes.every(valid => valid);
    }
});