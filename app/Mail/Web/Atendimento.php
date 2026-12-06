<?php

namespace App\Mail\Web;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Markdown;

class Atendimento extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // O remetente precisa ser de um domínio autorizado no provedor de e-mail
        // (Informática Livre). O e-mail do site vai como destinatário.
        return $this->replyTo($this->data['reply_email'], $this->data['reply_name'])
            ->to(config('mail.contact.address'), config('mail.contact.name'))
            ->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('#Atendimento: ' . $this->data['reply_name'])
            ->markdown('emails.atendimento', [
                'nome' => $this->data['reply_name'],
                'email' => $this->data['reply_email'],
                'mensagem' => $this->data['mensagem']
        ]);
    }
}
