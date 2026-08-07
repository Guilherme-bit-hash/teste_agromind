<?php

namespace App\Mail;

use App\Models\Autor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/*
 * Mailable é uma classe do Laravel que representa um e-mail.
 * Cada e-mail diferente do sistema vira um Mailable separado.
 *
 * Este é disparado quando um novo autor é cadastrado.
 * Envia as credenciais de acesso (e-mail + senha temporária).
 */
class BoasVindasAutor extends Mailable
{
    // Queueable → permite enviar o e-mail em fila (assíncrono)
    // SerializesModels → serializa os models para a fila funcionar
    use Queueable, SerializesModels;

    /*
     * O construtor recebe os dados necessários para montar o e-mail.
     * "public" torna as variáveis disponíveis automaticamente na view.
     */
    public function __construct(
        public Autor  $autor,
        public string $senhaTemporaria,
        public string $urlSistema,
    ) {}

    /*
     * Envelope define o assunto e remetente do e-mail.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bem-vindo ao SDA — Seus dados de acesso',
        );
    }

    /*
     * Content define qual view (blade) será usada para o corpo do e-mail.
     * A view fica em resources/views/emails/boas-vindas-autor.blade.php
     */
    public function content(): Content
    {
        return new Content(
            html: 'emails.boas-vindas-autor',
        );
    }
}