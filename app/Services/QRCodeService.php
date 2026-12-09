<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Common\Version;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;

class QRCodeService
{
    /**
     * Render a QR code as an inline SVG string for a given token.
     */
    public function svg(string $token): string
    {
        $options = new QROptions([
            'version'         => Version::AUTO,
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::L,
            'scale'           => 5,
            'outputBase64'    => false,
        ]);
        return (new QRCode($options))->render($token);
    }

    /**
     * Render a QR code as a data URI (PNG) for use in <img src>.
     */
    public function dataUri(string $token): string
    {
        $options = new QROptions([
            'version'         => Version::AUTO,
            'outputInterface' => QRGdImagePNG::class,
            'eccLevel'        => EccLevel::L,
            'scale'           => 6,
            'outputBase64'    => true,
        ]);
        return (new QRCode($options))->render($token);
    }
}