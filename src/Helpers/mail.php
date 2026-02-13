<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;

/**
 * @param string|array $mailer
 * @param string|array $to
 * @param string|array $cc
 * @param string|array $bcc
 * @param string $subject
 * @param string $content
 * @param boolean $instant
 * @param $attachment
 * @return ResponseInterface
 * @throws GuzzleException
 */
function sendMail(string|array $mailer = 'smtp', string|array $to = '', string|array $cc = '', string|array $bcc = '', string $subject = '', string $content = '', $attachment = null, bool $instant = false): ResponseInterface
{
    $isProduction = env('APP_ENV') == 'production';

    $errorMessage = 'Mail gagal terkirim. Data dikembalikan ke semula. ';

    if (is_array($to)) $to = array_filter($to);
    if (is_array($cc)) $cc = array_filter($cc);
    if (is_array($bcc)) $bcc = array_filter($bcc);

    if (!$isProduction) {
        $to = env('TESTING_EMAIL');
        $cc = $bcc = '';
    }

    $data = [
        'mailer' => $mailer,
        'to' => $to,
        'cc' => $cc,
        'bcc' => $bcc,
        'subject' => $subject,
        'content' => $content
    ];

    $multipart = [];
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            foreach ($value as $item) {
                $multipart[] = ['name' => $key . '[]', 'contents' => $item];
            }
        } elseif (!empty($value)) {
            $multipart[] = ['name' => $key, 'contents' => $value];
        }
    }

    if ($attachment) {
        if (is_array($attachment)) {
            foreach ($attachment as $file) {
                $multipart[] = [
                    'name' => 'attachment[]',
                    'contents' => fopen($file->getPathName(), 'r'),
                    'filename' => $file->getClientOriginalName()
                ];
            }
        } else {
            $multipart[] = [
                'name' => 'attachment',
                'contents' => fopen($attachment->getPathName(), 'r'),
                'filename' => $attachment->getClientOriginalName()
            ];
        }
    }

    $mailUrl = $instant ? 'instant' : 'queue';
    $client = new Client(['base_uri' => env('MIKROMAIL_API_URL')]);
    $response = $client->request('POST', 'api/send/' . $mailUrl, [
        'multipart' => $multipart
    ]);

    if ($response->getStatusCode() != 200) {
        if (!is_null($attachment)) {
            unlink($attachment->getPathName());
        }
        throw new Exception($errorMessage . (!$isProduction ? $response->getBody() : ''), $response->getStatusCode());
    }

    return $response;
}