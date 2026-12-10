<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DashboardImages
{
    /**
     * Insere uma imagem em Base64 na planilha.
     *
     * @param Worksheet $sheet
     * @param string|null $base64
     * @param string $coordinate
     * @param int $width
     * @param int $height
     * @param int $offsetX
     * @param int $offsetY
     */
    public function insertBase64(
        Worksheet $sheet,
        ?string $base64,
        string $coordinate,
        int $width = 420,
        int $height = 240,
        int $offsetX = 5,
        int $offsetY = 5
    ): void {

        if (empty($base64)) {
            return;
        }

        $image = $this->createImageResource($base64);

        if (!$image) {
            return;
        }

        $drawing = new MemoryDrawing();

        $drawing->setName('Dashboard');
        $drawing->setDescription('Dashboard');

        $drawing->setImageResource($image);

        $drawing->setRenderingFunction(
            MemoryDrawing::RENDERING_PNG
        );

        $drawing->setMimeType(
            MemoryDrawing::MIMETYPE_PNG
        );

        $drawing->setCoordinates($coordinate);

        $drawing->setOffsetX($offsetX);
        $drawing->setOffsetY($offsetY);

        $drawing->setWidth($width);
        $drawing->setHeight($height);

        $drawing->setWorksheet($sheet);
    }

    /**
     * Insere uma logo.
     */
    public function insertLogo(
        Worksheet $sheet,
        ?string $base64,
        string $coordinate = 'A1'
    ): void {

        $this->insertBase64(
            sheet: $sheet,
            base64: $base64,
            coordinate: $coordinate,
            width: 70,
            height: 70,
            offsetX: 10,
            offsetY: 5
        );
    }

    /**
     * Insere um gráfico.
     */
    public function insertChart(
        Worksheet $sheet,
        ?string $base64,
        string $coordinate
    ): void {

        $this->insertBase64(
            sheet: $sheet,
            base64: $base64,
            coordinate: $coordinate,
            width: 520,
            height: 280,
            offsetX: 8,
            offsetY: 8
        );
    }

    /**
     * Converte Base64 em recurso GD.
     */
    private function createImageResource(?string $base64): mixed
    {
        if (empty($base64)) {
            return null;
        }

        if (str_contains($base64, ',')) {
            [, $base64] = explode(',', $base64, 2);
        }

        $binary = base64_decode($base64);

        if ($binary === false) {
            return null;
        }

        $image = @imagecreatefromstring($binary);

        if ($image === false) {
            return null;
        }

        return $image;
    }
}
