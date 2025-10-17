// Sistema de Notificações Toast Moderno
class ToastNotification {
    constructor() {
        this.container = null;
        this.init();
    }

    init() {
        // Criar container para toasts
        this.container = document.createElement('div');
        this.container.id = 'toast-container';
        this.container.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
        `;
        document.body.appendChild(this.container);
    }

    show(message, type = 'success', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        
        const colors = {
            success: { bg: '#28a745', border: '#20c997' },
            error: { bg: '#dc3545', border: '#fd7e14' },
            warning: { bg: '#ffc107', border: '#f87903' },
            info: { bg: '#17a2b8', border: '#6130b0' }
        };

        const color = colors[type] || colors.success;

        toast.style.cssText = `
            background: linear-gradient(135deg, ${color.bg} 0%, ${color.border} 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transform: translateX(100%);
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
        `;

        const icons = {
            success: '✓',
            error: '✗',
            warning: '⚠',
            info: 'ℹ'
        };

        toast.innerHTML = `
            <span style="display: flex; align-items: center;">
                <span style="margin-right: 8px; font-size: 1.2rem;">${icons[type] || icons.success}</span>
                ${message}
            </span>
            <button onclick="this.parentElement.remove()" style="
                background: none;
                border: none;
                color: white;
                font-size: 1.2rem;
                cursor: pointer;
                padding: 0;
                margin-left: 10px;
            ">×</button>
        `;

        this.container.appendChild(toast);

        // Animação de entrada
        setTimeout(() => {
            toast.style.transform = 'translateX(0)';
        }, 10);

        // Auto remover
        setTimeout(() => {
            if (toast.parentElement) {
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.remove();
                    }
                }, 300);
            }
        }, duration);

        return toast;
    }
}

// Instanciar globalmente
window.ToastNotification = new ToastNotification();

// Função de compatibilidade
function copiarResult() {
    const textarea = document.getElementById('textAreaResultado');
    if (textarea && textarea.value.trim()) {
        navigator.clipboard.writeText(textarea.value).then(() => {
            window.ToastNotification.show('✓ Texto copiado com sucesso!', 'success', 2500);
        }).catch(() => {
            // Fallback para browsers antigos
            textarea.select();
            document.execCommand('copy');
            window.ToastNotification.show('✓ Texto copiado com sucesso!', 'success', 2500);
        });
    } else {
        window.ToastNotification.show('⚠ Nenhum texto para copiar!', 'warning', 2500);
    }
}
