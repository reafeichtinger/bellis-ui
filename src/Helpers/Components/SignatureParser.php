<?php

declare(strict_types=1);

namespace Bellis\Helpers\Components;

use Exception;
use Symfony\Component\HttpFoundation\StreamedResponse;

use function is_array;

class SignatureParser
{
    /**
     * Parse the string output of the SignaturePad component into an array with all necessary data for rendering, saving or downloading.
     *
     * @param  ?string  $dataUri  The string output of the SignaturePad component.
     * @return array{uri: string, data: string, extension: string, mime: string,}
     */
    public function parse(?string $dataUri = null): array|bool
    {
        try {
            if ($dataUri === null) {
                return false;
            }

            $result = [
                'uri' => $this->getUri($dataUri),
                'data' => $this->getData($dataUri),
                'extension' => $this->getExtension($dataUri),
                'mime' => $this->getMime($dataUri),
            ];

            if (count(array_filter($result)) != 4) {
                return false;
            }

            return $result;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Stream download the contents of the SignaturePad component.
     *
     * @param  null|string|array  $dataUri  The string output of the SignaturePad component or the result of parse().
     */
    public function streamDownload(null|string|array $dataUri = null, ?string $filename = null): StreamedResponse
    {
        $filename ??= 'signature';
        $signature = is_array($dataUri) ? $dataUri : $this->parse($dataUri);

        return response()->streamDownload(function () use ($signature) {
            echo $signature['data'];
        }, "$filename.{$signature['extension']}", [
            'Content-Type' => $signature['mime'],
        ]);
    }

    #region Getters

    /**
     * Get the base64 string of the $dataUri if it's an image and the <svg>...</svg> string if it's an svg.
     *
     * @param  ?string  $dataUri  The string output of the SignaturePad component.
     */
    public function getUri(?string $dataUri = null): string
    {
        return match (true) {
            str_starts_with($dataUri, '<svg') => $dataUri ?? '',
            default => explode(',', $dataUri)[1] ?? '',
        };
    }

    /**
     * Get the base64 decoded data of the $dataUri if it's an image and the <svg>...</svg> string if it's an svg.
     *
     * @param  ?string  $dataUri  The string output of the SignaturePad component.
     */
    public function getData(?string $dataUri = null): string
    {
        return match (true) {
            str_starts_with($dataUri, '<svg') => $dataUri,
            default => base64_decode($this->getUri($dataUri)),
        };
    }

    /**
     * Get the correct extension for the given $dataUri without a leading dot.
     *
     * @param  ?string  $dataUri  The string output of the SignaturePad component.
     */
    public function getExtension(?string $dataUri = null): string
    {
        return match (true) {
            str_starts_with($dataUri, '<svg') => 'svg',
            default => explode('/', explode(':', substr($dataUri, 0, strpos($dataUri, ';')))[1])[1] ?? '',
        };
    }

    /**
     * Get the correct mime time for the given $dataUri.
     *
     * @param  ?string  $dataUri  The string output of the SignaturePad component.
     */
    public function getMime(?string $dataUri = null): string
    {
        return match (true) {
            str_starts_with($dataUri, '<svg') => 'image/svg+xml',
            default => "image/{$this->getExtension($dataUri)}",
        };
    }

    #endregion Getters
}
