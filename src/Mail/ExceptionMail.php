<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Throwable;

class ExceptionMail extends Mailable
{
    public Throwable $exception;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Throwable $exception)
    {
        $this->exception = $exception;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('caijunduo/laravel-exception::emails.exception')
            ->subject($this->exception->getMessage())
            ->from(config('laravel-exception.mailers.exception.username'))
            ->to(config('laravel-exception.mailers.exception.username'))
            ->with('exception', $this->exception);
    }
}
