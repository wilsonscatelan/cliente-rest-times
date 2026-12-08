<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/ApiException.php';

/**
 * Centraliza toda a comunicação HTTP com o Web Service REST de times.
 *
 * A interface nunca usa cURL diretamente. Assim, alterações de endereço,
 * cabeçalhos ou autenticação podem ser feitas em um único local.
 */
class TimeApi
{
    private string $baseUrl;

    public function __construct(string $baseUrl = API_BASE_URL)
    {
        $this->baseUrl = $baseUrl;
    }

    /** @return array<int, array<string, mixed>> */
    public function listar(): array
    {
        $resposta = $this->requisitar('GET');

        // A API Java devolve diretamente um array JSON; "content" é aceito por segurança.
        if (isset($resposta['content']) && is_array($resposta['content'])) {
            return $resposta['content'];
        }

        // Compatível com PHP 8.0 (array_is_list foi adicionada apenas no 8.1).
        $chavesSequenciais = array_keys($resposta) === range(0, count($resposta) - 1);
        return empty($resposta) || $chavesSequenciais ? $resposta : [];
    }

    /** @return array<string, mixed> */
    public function buscar(int $id): array
    {
        return $this->requisitar('GET', '/' . $id);
    }

    /** @param array<string, mixed> $time */
    public function cadastrar(array $time): array
    {
        return $this->requisitar('POST', '', $time);
    }

    /** @param array<string, mixed> $time */
    public function atualizar(int $id, array $time): array
    {
        return $this->requisitar('PUT', '/' . $id, $time);
    }

    public function excluir(int $id): void
    {
        $this->requisitar('DELETE', '/' . $id);
    }

    /**
     * Executa a chamada cURL, converte o JSON e transforma falhas em exceções.
     *
     * @param array<string, mixed>|null $dados Dados enviados em POST ou PUT.
     * @return array<mixed> Corpo JSON convertido em array; vazio no HTTP 204.
     */
    private function requisitar(string $metodo, string $caminho = '', ?array $dados = null): array
    {
        if (!extension_loaded('curl')) {
            throw new ApiException('A extensão cURL do PHP não está habilitada no XAMPP.');
        }

        $url = rtrim($this->baseUrl, '/') . $caminho;
        $curl = curl_init($url);

        if ($curl === false) {
            throw new ApiException('Não foi possível inicializar o cURL.');
        }

        $cabecalhos = ['Accept: application/json'];
        $opcoes = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $metodo,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => API_TIMEOUT_SECONDS,
            CURLOPT_HTTPHEADER => $cabecalhos,
        ];

        if ($dados !== null) {
            $json = json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $opcoes[CURLOPT_POSTFIELDS] = $json;
            $cabecalhos[] = 'Content-Type: application/json; charset=UTF-8';
            $opcoes[CURLOPT_HTTPHEADER] = $cabecalhos;
        }

        curl_setopt_array($curl, $opcoes);
        $corpo = curl_exec($curl);
        $erroCurl = curl_error($curl);
        $statusHttp = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($corpo === false) {
            throw new ApiException('Falha ao conectar ao Web Service: ' . $erroCurl);
        }

        if ($statusHttp < 200 || $statusHttp >= 300) {
            throw new ApiException($this->extrairMensagemErro((string) $corpo, $statusHttp), $statusHttp);
        }

        if ($statusHttp === 204 || trim((string) $corpo) === '') {
            return [];
        }

        try {
            $resultado = json_decode((string) $corpo, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new ApiException('O Web Service respondeu com um JSON inválido.', $statusHttp);
        }

        if (!is_array($resultado)) {
            throw new ApiException('O formato da resposta do Web Service não era o esperado.', $statusHttp);
        }

        return $resultado;
    }

    /**
     * Monta a mensagem de erro a partir do JSON padronizado da API Java
     * (ErroResposta: status, erro, mensagem, caminho e campos).
     */
    private function extrairMensagemErro(string $corpo, int $statusHttp): string
    {
        $mensagem = 'O Web Service retornou o erro HTTP ' . $statusHttp . '.';
        $json = json_decode($corpo, true);

        if (!is_array($json)) {
            return $mensagem;
        }

        foreach (['mensagem', 'message', 'erro', 'error'] as $campo) {
            if (isset($json[$campo]) && is_string($json[$campo])) {
                $mensagem .= ' ' . $json[$campo];
                break;
            }
        }

        // Erros de validação (HTTP 400) trazem o detalhe de cada campo em "campos".
        if (!empty($json['campos']) && is_array($json['campos'])) {
            $detalhes = [];
            foreach ($json['campos'] as $campo => $erro) {
                if (is_string($erro)) {
                    $detalhes[] = $campo . ': ' . $erro;
                }
            }
            if ($detalhes !== []) {
                $mensagem .= ' (' . implode('; ', $detalhes) . ')';
            }
        }

        return $mensagem;
    }
}
