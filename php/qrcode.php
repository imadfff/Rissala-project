<?php
/*
 * Simple QR Code Generator
 * Generates a basic QR-like pattern for demonstration purposes
 */

class QRCode {
    public static function png($text, $outfile = false, $level = 'L', $size = 4, $margin = 4) {
        // Generate a simple pattern based on the text
        $qrSize = 25; // Fixed size for simplicity
        $data = [];
        
        // Create pattern from text hash
        $hash = md5($text);
        for ($y = 0; $y < $qrSize; $y++) {
            $data[$y] = [];
            for ($x = 0; $x < $qrSize; $x++) {
                $index = ($y * $qrSize + $x) % strlen($hash);
                $bit = hexdec($hash[$index]) % 2;
                $data[$y][$x] = $bit;
            }
        }
        
        // Add position markers (corners)
        self::addPositionMarker($data, 0, 0);
        self::addPositionMarker($data, $qrSize - 7, 0);
        self::addPositionMarker($data, 0, $qrSize - 7);
        
        // Create image
        $imgSize = ($qrSize + 2 * $margin) * $size;
        $image = imagecreatetruecolor($imgSize, $imgSize);
        
        if (!$image) {
            die("Failed to create image. GD library may not be available.");
        }
        
        // Colors
        $black = imagecolorallocate($image, 0, 0, 0);
        $white = imagecolorallocate($image, 255, 255, 255);
        
        // Fill background
        imagefill($image, 0, 0, $white);
        
        // Draw QR code
        for ($y = 0; $y < $qrSize; $y++) {
            for ($x = 0; $x < $qrSize; $x++) {
                if ($data[$y][$x]) {
                    imagefilledrectangle(
                        $image,
                        ($x + $margin) * $size,
                        ($y + $margin) * $size,
                        ($x + $margin + 1) * $size - 1,
                        ($y + $margin + 1) * $size - 1,
                        $black
                    );
                }
            }
        }
        
        // Set headers if outputting directly
        if (!$outfile) {
            header('Content-Type: image/png');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('Expires: 0');
        }
        
        // Output or save
        if ($outfile) {
            imagepng($image, $outfile);
        } else {
            imagepng($image);
        }
        
        imagedestroy($image);
    }
    
    private static function addPositionMarker(&$data, $x, $y) {
        // 7x7 position marker pattern
        $pattern = [
            [1,1,1,1,1,1,1],
            [1,0,0,0,0,0,1],
            [1,0,1,1,1,0,1],
            [1,0,1,1,1,0,1],
            [1,0,1,1,1,0,1],
            [1,0,0,0,0,0,1],
            [1,1,1,1,1,1,1]
        ];
        
        for ($dy = 0; $dy < 7; $dy++) {
            for ($dx = 0; $dx < 7; $dx++) {
                if (isset($data[$y + $dy]) && isset($data[$y + $dy][$x + $dx])) {
                    $data[$y + $dy][$x + $dx] = $pattern[$dy][$dx];
                }
            }
        }
    }
}
?>
