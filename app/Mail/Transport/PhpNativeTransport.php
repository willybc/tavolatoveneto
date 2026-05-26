<?php

namespace App\Mail\Transport;

use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;

class PhpNativeTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $to = implode(', ', array_map(
            fn ($r) => $r->getAddress(),
            $message->getEnvelope()->getRecipients(),
        ));

        $subject = $email->getSubject() ?? '';
        $body = $email->getTextBody() ?? strip_tags((string) $email->getHtmlBody());

        $headers = clone $email->getHeaders();
        $headers->remove('To');
        $headers->remove('Subject');

        if (! mail($to, $subject, $body, $headers->toString())) {
            throw new \RuntimeException('PHP mail() returned false.');
        }
    }

    public function __toString(): string
    {
        return 'phpnative://default';
    }
}
