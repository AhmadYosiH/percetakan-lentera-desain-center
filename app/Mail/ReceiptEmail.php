<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReceiptEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $pesanans;
    public $orderId;
    public $totalHarga;

    public function __construct(User $user, $pesanans, $orderId, $totalHarga)
    {
        $this->user = $user;
        $this->pesanans = $pesanans;
        $this->orderId = $orderId;
        $this->totalHarga = $totalHarga;
    }

    public function build()
    {
        return $this->subject('Pembayaran Anda Berhasil - Lentera Design Center')
                    ->view('emails.receipt');
    }

    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Receipt Email',
    //     );
    // }

    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
