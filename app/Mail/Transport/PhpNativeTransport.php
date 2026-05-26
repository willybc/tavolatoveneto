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
        $htmlBody = $email->getHtmlBody();
        $body = $htmlBody ?? $email->getTextBody() ?? '';

        $headers = clone $email->getHeaders();
        $headers->remove('To');
        $headers->remove('Subject');
        $headers->remove('Content-Type');
        $headers->remove('Content-Transfer-Encoding');
        $headers->remove('MIME-Version');

        if ($htmlBody !== null) {
            $body = quoted_printable_encode($body);
            $headers->addTextHeader('MIME-Version', '1.0');
            $headers->addTextHeader('Content-Type', 'text/html; charset=UTF-8');
            $headers->addTextHeader('Content-Transfer-Encoding', 'quoted-printable');
        }

        if (! mail($to, $subject, $body, $headers->toString())) {
            throw new \RuntimeException('PHP mail() returned false.');
        }
    }

    public function __toString(): string
    {
        return 'phpnative://default';
    }
}
