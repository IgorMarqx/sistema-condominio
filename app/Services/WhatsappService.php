<?php

namespace App\Services;

use App\Exceptions\RegraNegocio;
use App\Support\ContatoRecuperacao;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Texto pelo WhatsApp na API nova do Gzappy (PongZap): `POST /instances/{inst}/messages` com
 * `to` em E.164. A instância é a conectada da organização, guardada por um dia.
 *
 * @see https://docs.pongzap.com/como-fazer/enviar-mensagens
 */
class WhatsappService
{
    private const CHAVE_INSTANCIA = 'gzappy:instancia-api-nova';

    private const INDISPONIVEL = 'O envio por WhatsApp está indisponível. Tente por e-mail ou procure o síndico.';

    public function enviarTexto(string $telefone, string $mensagem): void
    {
        $celular = ContatoRecuperacao::celular($telefone);

        if ($celular === null || ! config('services.gzappy.api_key')) {
            throw new RegraNegocio(self::INDISPONIVEL);
        }

        $this->cliente()
            ->withHeaders(['Idempotency-Key' => (string) Str::uuid()])
            ->post('instances/'.$this->instancia().'/messages', [
                'type' => 'text',
                'to' => '+55'.$celular,
                'text' => $mensagem,
            ])->throw();
    }

    private function instancia(): string
    {
        $guardada = Cache::get(self::CHAVE_INSTANCIA);

        if (is_string($guardada)) {
            return $guardada;
        }

        $dados = $this->cliente()->get('instances', ['limit' => 100])->throw()->json('data');
        $instancias = array_values(array_filter(is_array($dados) ? $dados : [], 'is_array'));
        $conectadas = array_values(array_filter($instancias, fn (array $instancia): bool => ($instancia['status'] ?? null) === 'connected'));
        $id = ($conectadas[0] ?? $instancias[0] ?? [])['id'] ?? null;

        if (! is_string($id)) {
            throw new RegraNegocio(self::INDISPONIVEL);
        }

        Cache::put(self::CHAVE_INSTANCIA, $id, now()->addDay());

        return $id;
    }

    private function cliente(): PendingRequest
    {
        return Http::acceptJson()
            ->baseUrl(rtrim((string) config('services.gzappy.api_url'), '/').'/')
            ->withToken((string) config('services.gzappy.api_key'))
            ->timeout((int) config('services.gzappy.timeout'))
            ->connectTimeout((int) config('services.gzappy.connect_timeout'));
    }
}
