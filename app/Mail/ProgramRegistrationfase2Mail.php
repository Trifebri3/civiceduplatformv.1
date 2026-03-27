<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Program;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue; // <--- Penting untuk performa
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProgramRegistrationfase2Mail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $program;

    public function __construct(User $user, Program $program)
    {
        $this->user = $user;
        $this->program = $program;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔓 Akses Fase 2 Terbuka: ' . $this->program->nama_program,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.program_fase2', // Sesuaikan nama file view email
        );
    }
}