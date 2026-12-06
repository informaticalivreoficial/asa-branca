<?php

namespace App\Mail\Web;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Markdown;

class AtendimentoRetorno extends Mailable
{
    use Queueable, SerializesModels;

    private $retorno;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $retorno)
    {
        $this->retorno = $retorno;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Resposta automática para o visitante, enviada pelo domínio autorizado
        // (Informática Livre) com Reply-To do Quiosque.
        return $this->replyTo(config('mail.contact.address'), config('mail.contact.name'))
            ->to($this->retorno['reply_email'], $this->retorno['reply_name'])
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('#Atendimento: ' . $this->retorno['sitename'])
            ->markdown('emails.atendimento-retorno', [
                'nome' => $this->retorno['reply_name'],
                'sitename' => $this->retorno['sitename']
        ]);
    }
}
