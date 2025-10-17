<?php
  header('Access-Control-Allow-Origin: *');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:image" content="https://app.tinoweb.com.br/img/mauisculMenuscula.svg"/>
    <meta property="og:url" content="https://app.tinoweb.com.br/converter-maiusculas-minusculas/">
    <meta property="og:site_name" content="app.tinoweb.com.br">
    <meta property="og:type" content="website">
    <meta property="og:title" content="🔤 Converter Texto Maiúsculas e Minúsculas - 12 Tipos de Conversão"/>
    <meta property="og:description" content="Ferramenta completa para converter texto: maiúsculas, minúsculas, camelCase, snake_case, kebab-case e muito mais. Conversão em tempo real!"/>
    <meta name="author" content="TinoWeb">
    <meta name="keywords" content="converter texto, maiúsculas, minúsculas, camelCase, snake_case, kebab-case, PascalCase, sentence case, alternating case, remover acentos">
    <meta name="description" content="🔤 Conversor de texto avançado com 12 tipos de conversão: maiúsculas, minúsculas, camelCase, snake_case, kebab-case, PascalCase e mais. Grátis!">
    <meta name="theme-color" content="#6130b0">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="#6130b0">
    <meta name="apple-mobile-web-app-title" content="Converter Texto">
    <meta name="msapplication-TileColor" content="#6130b0">
    
    <title>🔤 Converter Texto Maiúsculas e Minúsculas - 12 Tipos | TinoWeb</title>
    <link rel="shortcut icon" type="image/x-icon" href="https://app.tinoweb.com.br/logo/favicon.png">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-W6H3KBQ');</script>
    <!-- End Google Tag Manager -->

    <!-- Google Fonts -->
    <?php include('components/fontes.php') ?>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    
    <!-- Estilos Locais -->
    <link href="css/converter-texto.css" rel="stylesheet">
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W6H3KBQ"
    height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>

    <?php include('components/nav.php') ?>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row text-center justify-content-center">
                <div class="col-lg-10">
                    <h1 class="display-3 mb-3 animate-fade-in">🔤 Converter Texto</h1>
                    <p class="lead mb-0" style="color: rgba(255,255,255,0.9); font-size: 1.2rem;">
                        Ferramenta completa com 12 tipos de conversão de texto em tempo real
                    </p>
                </div>
            </div>
        </div>
    </div>

    <main>
        <div class="container my-5">
            <!-- Card Principal -->
            <div class="card animate-fade-in">
                <div class="card-body">
                    <div class="row">
                        <!-- Área de Input -->
                        <div class="col-lg-5 mb-4">
                            <div class="legenda">
                                <i class="fas fa-edit"></i> Digite ou cole seu texto:
                            </div>
                            <textarea 
                                name="origem" 
                                class="form-control origem" 
                                placeholder="Digite ou cole seu texto aqui para converter..."
                                rows="8"
                            ></textarea>
                            
                            <div class="d-flex justify-content-between mt-2">
                                <small class="char-count-origem text-muted">0 caracteres</small>
                                <small class="word-count-origem text-muted">0 palavras</small>
                            </div>

                            <!-- Botões de Ação -->
                            <div class="d-flex gap-2 mt-3">
                                <button type="button" class="btn btn-warning btn-clear">
                                    <i class="fas fa-trash"></i> Limpar
                                </button>
                                <button type="button" class="btn btn-primary btn-convert">
                                    <i class="fas fa-sync-alt"></i> Converter
                                </button>
                            </div>
                        </div>

                        <!-- Botão Central -->
                        <div class="col-lg-2 d-flex align-items-center justify-content-center mb-4">
                            <button type="button" class="btn btn-convert d-none d-lg-block">
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>

                        <!-- Área de Output -->
                        <div class="col-lg-5 mb-4">
                            <div class="result-section">
                                <div class="result-header">
                                    <div class="legenda">
                                        <i class="fas fa-check-circle"></i> Resultado:
                                    </div>
                                </div>
                                
                                <textarea 
                                    name="destino" 
                                    class="form-control destino" 
                                    id="textAreaResultado"
                                    placeholder="O resultado aparecerá aqui..."
                                    rows="8"
                                    readonly
                                ></textarea>
                                
                                <div class="d-flex justify-content-between mt-2">
                                    <small class="char-count-destino text-muted">0 caracteres</small>
                                    <small class="word-count-destino text-muted">0 palavras</small>
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-success" onclick="copiarResult()">
                                        <i class="fas fa-copy"></i> Copiar Resultado
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Opções de Conversão -->
                    <div class="conversion-options">
                        <h6><i class="fas fa-cogs"></i> Tipos de Conversão:</h6>
                        <div class="opt-extra option-grid">
                            <div class="option-item">
                                <input type="radio" name="tipo" id="maiusculas" value="maiusculas" checked>
                                <label for="maiusculas">MAIÚSCULAS</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="minusculas" value="minusculas">
                                <label for="minusculas">minúsculas</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="primeiraletra" value="primeiraletra">
                                <label for="primeiraletra">Primeira Letra</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="sentencecase" value="sentencecase">
                                <label for="sentencecase">Sentence case</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="alternating" value="alternating">
                                <label for="alternating">aLtErNaTiNg CaSe</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="inverse" value="inverse">
                                <label for="inverse">iNVERSE cASE</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="camelcase" value="camelcase">
                                <label for="camelcase">camelCase</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="pascalcase" value="pascalcase">
                                <label for="pascalcase">PascalCase</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="snakecase" value="snakecase">
                                <label for="snakecase">snake_case</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="kebabcase" value="kebabcase">
                                <label for="kebabcase">kebab-case</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="removeaccents" value="removeaccents">
                                <label for="removeaccents">Remover Acentos</label>
                            </div>
                            <div class="option-item">
                                <input type="radio" name="tipo" id="reverse" value="reverse">
                                <label for="reverse">Reverter Texto</label>
                            </div>
                        </div>
                    </div>

                    <!-- Dicas de Uso -->
                    <div class="mt-4 p-3" style="background: var(--dark-blue); border-radius: 8px; border: 1px solid var(--medium-blue);">
                        <h6 class="text-warning mb-2"><i class="fas fa-lightbulb"></i> Dicas de Uso:</h6>
                        <div class="row small">
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li>• <strong>Ctrl + Enter:</strong> Converter texto</li>
                                    <li>• <strong>Ctrl + L:</strong> Limpar campos</li>
                                    <li>• <strong>camelCase:</strong> Para variáveis JS</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    <li>• <strong>snake_case:</strong> Para Python/SQL</li>
                                    <li>• <strong>kebab-case:</strong> Para URLs/CSS</li>
                                    <li>• <strong>PascalCase:</strong> Para classes</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seção de Informações -->
            <div class="row mt-5">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="corTitulo">Sobre o Conversor de Texto</h2>
                            <p>
                                Nossa ferramenta de conversão de texto oferece <strong>12 tipos diferentes</strong> de transformação, 
                                sendo essencial para desenvolvedores, escritores, estudantes e profissionais que trabalham com texto.
                            </p>
                            <p>
                                <strong>Principais recursos:</strong>
                            </p>
                            <ul>
                                <li><strong>Conversão em tempo real</strong> - Veja o resultado enquanto digita</li>
                                <li><strong>12 tipos de conversão</strong> - Desde básico até formatos de programação</li>
                                <li><strong>Contador de caracteres e palavras</strong> - Acompanhe o tamanho do texto</li>
                                <li><strong>Cópia com um clique</strong> - Copie o resultado instantaneamente</li>
                                <li><strong>Atalhos de teclado</strong> - Trabalhe mais rapidamente</li>
                                <li><strong>Interface responsiva</strong> - Funciona em qualquer dispositivo</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="text-warning">🚀 Casos de Uso</h5>
                            <ul class="list-unstyled small">
                                <li><strong>Desenvolvedores:</strong> Converter nomes de variáveis</li>
                                <li><strong>Escritores:</strong> Ajustar formatação de texto</li>
                                <li><strong>Estudantes:</strong> Formatar trabalhos acadêmicos</li>
                                <li><strong>SEO:</strong> Criar URLs amigáveis</li>
                                <li><strong>Designers:</strong> Preparar textos para layouts</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include('components/footer-tinoweb.php') ?>

    <!-- Scripts -->
    <script src="js/mixpanel.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    
    <script src="js/notifications.js"></script>
    <script src="js/converter.js"></script>
    
    <script>
        // Inicialização
        if (typeof run === "function") {
            run();
        }
        
        // Mixpanel tracking
        if (window.mixpanel) {
            mixpanel.init('29b5fb5e9252c3a96567c2a87e1bbbd1', {debug: true});
            mixpanel.track("Acessou - Converter Texto Avançado");
        }
    </script>
</body>
</html>
