<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QRCodeService
{
    /**
     * Render a QR code as an inline SVG string for a given token.
     */
    public function svg(string $token): string
    {
        $options = new QROptions([
            'version'      => QRCode::VERSION_AUTO,
            'outputType'   => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel'     => QRCode::ECC_L,
            'scale'        => 5,
            'imageBase64'  => false,
        ]);
        return (new QRCode($options))->render($token);
    }

    /**
     * Render a QR code as a data URI (PNG) for use in <img src>.
     */
    public function dataUri(string $token): string
    {
        $options = new QROptions([
            'version'    => QRCode::VERSION_AUTO,
            'outputType' => QRCode::OUTPUT_IMAGE_DATA_URI,
            'eccLevel'   => QRCode::ECC_L,
            'scale'      => 6,
        ]);
        return (new QRCode($options))->render($token);
    }
}