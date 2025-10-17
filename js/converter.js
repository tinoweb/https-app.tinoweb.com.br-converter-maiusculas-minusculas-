// Conversor de Texto Avançado - TinoWeb
class TextConverter {
    constructor() {
        this.init();
    }

    init() {
        this.bindEvents();
        this.updateCharCount();
    }

    bindEvents() {
        // Eventos de input
        $('.origem').on('keyup input paste', () => {
            this.convertText();
            this.updateCharCount();
        });

        // Eventos de mudança de opção
        $('.opt-extra input[type="radio"]').on('change', () => {
            this.convertText();
        });

        // Botão de conversão
        $('.btn-convert').on('click', () => {
            this.convertText();
        });

        // Botão limpar
        $('.btn-clear').on('click', () => {
            this.clearAll();
        });

        // Atalhos de teclado
        $(document).on('keydown', (e) => {
            if (e.ctrlKey && e.key === 'Enter') {
                this.convertText();
            }
            if (e.ctrlKey && e.key === 'l') {
                e.preventDefault();
                this.clearAll();
            }
        });
    }

    convertText() {
        const texto = $('.origem').val();
        const opcao = $(".opt-extra input[type='radio']:checked").val();
        
        if (!texto.trim()) {
            $('.destino').val('');
            this.updateCharCount();
            return;
        }

        let resultado = '';

        switch(opcao) {
            case 'maiusculas':
                resultado = texto.toUpperCase();
                break;
            case 'minusculas':
                resultado = texto.toLowerCase();
                break;
            case 'primeiraletra':
                resultado = this.toTitleCase(texto);
                break;
            case 'sentencecase':
                resultado = this.toSentenceCase(texto);
                break;
            case 'alternating':
                resultado = this.toAlternatingCase(texto);
                break;
            case 'inverse':
                resultado = this.toInverseCase(texto);
                break;
            case 'camelcase':
                resultado = this.toCamelCase(texto);
                break;
            case 'pascalcase':
                resultado = this.toPascalCase(texto);
                break;
            case 'snakecase':
                resultado = this.toSnakeCase(texto);
                break;
            case 'kebabcase':
                resultado = this.toKebabCase(texto);
                break;
            case 'removeaccents':
                resultado = this.removeAccents(texto);
                break;
            case 'reverse':
                resultado = texto.split('').reverse().join('');
                break;
            default:
                resultado = texto;
        }

        $('.destino').val(resultado);
        this.updateCharCount();
        
        // Feedback visual
        $('.destino').addClass('animate-fade-in');
        setTimeout(() => {
            $('.destino').removeClass('animate-fade-in');
        }, 600);
    }

    toTitleCase(str) {
        return str.replace(/\w\S*/g, (txt) => {
            return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
        });
    }

    toSentenceCase(str) {
        return str.toLowerCase().replace(/(^\s*\w|[\.\!\?]\s*\w)/g, (c) => {
            return c.toUpperCase();
        });
    }

    toAlternatingCase(str) {
        return str.split('').map((char, index) => {
            if (char.match(/[a-zA-Z]/)) {
                return index % 2 === 0 ? char.toLowerCase() : char.toUpperCase();
            }
            return char;
        }).join('');
    }

    toInverseCase(str) {
        return str.split('').map(char => {
            if (char === char.toUpperCase() && char !== char.toLowerCase()) {
                return char.toLowerCase();
            } else if (char === char.toLowerCase() && char !== char.toUpperCase()) {
                return char.toUpperCase();
            }
            return char;
        }).join('');
    }

    toCamelCase(str) {
        return str.replace(/(?:^\w|[A-Z]|\b\w)/g, (word, index) => {
            return index === 0 ? word.toLowerCase() : word.toUpperCase();
        }).replace(/\s+/g, '');
    }

    toPascalCase(str) {
        return str.replace(/(?:^\w|[A-Z]|\b\w)/g, (word) => {
            return word.toUpperCase();
        }).replace(/\s+/g, '');
    }

    toSnakeCase(str) {
        return str.replace(/\W+/g, ' ')
            .split(/ |\B(?=[A-Z])/)
            .map(word => word.toLowerCase())
            .join('_');
    }

    toKebabCase(str) {
        return str.replace(/\W+/g, ' ')
            .split(/ |\B(?=[A-Z])/)
            .map(word => word.toLowerCase())
            .join('-');
    }

    removeAccents(str) {
        const accents = 'ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÿÑñ';
        const accentsOut = 'AAAAAAaaaaaaOOOOOOooooooEEEEeeeeÇcIIIIiiiiUUUUuuuuyNn';
        
        return str.split('').map(char => {
            const accentIndex = accents.indexOf(char);
            return accentIndex !== -1 ? accentsOut[accentIndex] : char;
        }).join('');
    }

    updateCharCount() {
        const origem = $('.origem').val();
        const destino = $('.destino').val();
        
        $('.char-count-origem').text(`${origem.length} caracteres`);
        $('.char-count-destino').text(`${destino.length} caracteres`);
        
        // Atualizar palavras
        const palavrasOrigem = origem.trim() ? origem.trim().split(/\s+/).length : 0;
        const palavrasDestino = destino.trim() ? destino.trim().split(/\s+/).length : 0;
        
        $('.word-count-origem').text(`${palavrasOrigem} palavras`);
        $('.word-count-destino').text(`${palavrasDestino} palavras`);
    }

    clearAll() {
        $('.origem').val('');
        $('.destino').val('');
        this.updateCharCount();
        $('.origem').focus();
        
        window.ToastNotification.show('🗑️ Campos limpos!', 'info', 1500);
    }
}

// Função global para compatibilidade
function run() {
    // Instanciar o conversor
    window.textConverter = new TextConverter();
    
    // Mixpanel tracking
    if (window.mixpanel) {
        mixpanel.track("Acessou - Converter Texto");
    }
}

// Auto-executar quando DOM estiver pronto
$(document).ready(() => {
    if (typeof run === "function") {
        run();
    }
});
