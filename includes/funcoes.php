<?php

function e(string|int|null $valor): string 
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Proteção contra CSFR (Cross-Site Request Fogery)
// incluir dentro de todo <form>

// Retorna o <input> oculto com o token CSFR
function campo_csfr(): string 
{
    return '<input type ="hidden" name="csfr" value="' . token_csfr() . '">';
}

// Gerar token CSFR
function token_csfr(): string 
{
    if (empty($_SESSION['csfr'])) {
        $_SESSION['csfr'] = bin2hex(random_bytes(32));
    }
    return $_SESSION ['csfr'];
}

// Validar token CSFR
function validar_csfr(): void
{
    if (!hash_equals(token_csfr(), post('csfr'))) {
        http_response_code(403);
        exit ('Requisição inválida. Volte, atualize a página  e tente novamente.');
    }
}