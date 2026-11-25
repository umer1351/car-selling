<?php

declare(strict_types=1);

$source = __DIR__.'/../public/assets/images/logo.jpg';
$outputPng = __DIR__.'/../public/assets/images/logo-transparent.png';
$outputWebp = __DIR__.'/../public/assets/images/logo-transparent.webp';

$src = imagecreatefromjpeg($source);
$width = imagesx($src);
$height = imagesy($src);

$dst = imagecreatetruecolor($width, $height);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
imagefill($dst, 0, 0, $transparent);
imagecopy($dst, $src, 0, 0, 0, 0, $width, $height);

$luminance = static function (int $r, int $g, int $b): float {
    return 0.299 * $r + 0.587 * $g + 0.114 * $b;
};

$saturation = static function (int $r, int $g, int $b): float {
    $max = max($r, $g, $b);
    $min = min($r, $g, $b);

    return $max > 0 ? ($max - $min) / $max : 0.0;
};

$isBackground = static function (int $r, int $g, int $b, bool $loose = false) use ($luminance, $saturation): bool {
  $l = $luminance($r, $g, $b);
  $s = $saturation($r, $g, $b);

  if ($loose) {
      return $l <= 118 && $s <= 0.2;
  }

  return $l <= 95 && $s <= 0.32;
};

$isForeground = static function (int $r, int $g, int $b) use ($luminance, $saturation): bool {
    $l = $luminance($r, $g, $b);
    $s = $saturation($r, $g, $b);

    if ($l >= 118) {
        return true;
    }
    if ($s >= 0.26) {
        return true;
    }
    if ($r >= 95 && $g >= 72 && $b <= 95) {
        return true;
    }

    return false;
};

$visited = array_fill(0, $height, array_fill(0, $width, false));
$queue = new SplQueue();
$enqueue = static function (int $x, int $y) use (
    &$queue,
    $src,
    $isBackground,
    &$visited,
    $width,
    $height
): void {
    if ($x < 0 || $y < 0 || $x >= $width || $y >= $height || $visited[$y][$x]) {
        return;
    }
    $rgb = imagecolorat($src, $x, $y);
    $r = ($rgb >> 16) & 0xFF;
    $g = ($rgb >> 8) & 0xFF;
    $b = $rgb & 0xFF;
    if (! $isBackground($r, $g, $b)) {
        return;
    }
    $visited[$y][$x] = true;
    $queue->enqueue([$x, $y]);
};

for ($x = 0; $x < $width; $x++) {
    $enqueue($x, 0);
    $enqueue($x, $height - 1);
}
for ($y = 0; $y < $height; $y++) {
    $enqueue(0, $y);
    $enqueue($width - 1, $y);
}
while (! $queue->isEmpty()) {
    [$x, $y] = $queue->dequeue();
    imagesetpixel($dst, $x, $y, $transparent);
    foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
        $enqueue($x + $dx, $y + $dy);
    }
}

$opaque = array_fill(0, $height, array_fill(0, $width, false));
for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        $a = (imagecolorat($dst, $x, $y) >> 24) & 0x7F;
        $opaque[$y][$x] = $a < 127;
    }
}

$protected = array_fill(0, $height, array_fill(0, $width, false));
$radius = 5;
for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        if (! $opaque[$y][$x]) {
            continue;
        }
        $rgb = imagecolorat($dst, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        if (! $isForeground($r, $g, $b)) {
            continue;
        }
        for ($dy = -$radius; $dy <= $radius; $dy++) {
            for ($dx = -$radius; $dx <= $radius; $dx++) {
                $nx = $x + $dx;
                $ny = $y + $dy;
                if ($nx < 0 || $ny < 0 || $nx >= $width || $ny >= $height) {
                    continue;
                }
                if ($dx * $dx + $dy * $dy <= $radius * $radius) {
                    $protected[$ny][$nx] = true;
                }
            }
        }
    }
}

for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        if (! $opaque[$y][$x] || $protected[$y][$x]) {
            continue;
        }
        $rgb = imagecolorat($dst, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        if ($isBackground($r, $g, $b, true)) {
            imagesetpixel($dst, $x, $y, $transparent);
        }
    }
}

// Dark fringe cleanup on edges (JPEG halos)
for ($pass = 0; $pass < 2; $pass++) {
    for ($y = 1; $y < $height - 1; $y++) {
        for ($x = 1; $x < $width - 1; $x++) {
            $a = (imagecolorat($dst, $x, $y) >> 24) & 0x7F;
            if ($a === 127) {
                continue;
            }
            $rgb = imagecolorat($dst, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            if (! $isBackground($r, $g, $b, true)) {
                continue;
            }
            $transparentNeighbors = 0;
            foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
                $na = (imagecolorat($dst, $x + $dx, $y + $dy) >> 24) & 0x7F;
                if ($na === 127) {
                    $transparentNeighbors++;
                }
            }
            if ($transparentNeighbors >= 2) {
                imagesetpixel($dst, $x, $y, $transparent);
            }
        }
    }
}

for ($y = $height - 1; $y >= (int) ($height * 0.84); $y--) {
    $contentPixels = 0;
    for ($x = 0; $x < $width; $x++) {
        $rgba = imagecolorat($dst, $x, $y);
        $a = ($rgba >> 24) & 0x7F;
        if ($a === 127) {
            continue;
        }
        $r = ($rgba >> 16) & 0xFF;
        $g = ($rgba >> 8) & 0xFF;
        $b = $rgba & 0xFF;
        if ($luminance($r, $g, $b) > 85 || $saturation($r, $g, $b) > 0.2) {
            $contentPixels++;
        }
    }
    if ($contentPixels < $width * 0.01) {
        for ($x = 0; $x < $width; $x++) {
            imagesetpixel($dst, $x, $y, $transparent);
        }
    } else {
        break;
    }
}

$minX = $width;
$minY = $height;
$maxX = 0;
$maxY = 0;
for ($y = 0; $y < $height; $y++) {
    for ($x = 0; $x < $width; $x++) {
        if (((imagecolorat($dst, $x, $y) >> 24) & 0x7F) < 127) {
            $minX = min($minX, $x);
            $minY = min($minY, $y);
            $maxX = max($maxX, $x);
            $maxY = max($maxY, $y);
        }
    }
}

$pad = 6;
$minX = max(0, $minX - $pad);
$minY = max(0, $minY - $pad);
$maxX = min($width - 1, $maxX + $pad);
$maxY = min($height - 1, $maxY + $pad);
$cropW = $maxX - $minX + 1;
$cropH = $maxY - $minY + 1;

$cropped = imagecreatetruecolor($cropW, $cropH);
imagealphablending($cropped, false);
imagesavealpha($cropped, true);
imagefill($cropped, 0, 0, $transparent);
imagecopy($cropped, $dst, 0, 0, $minX, $minY, $cropW, $cropH);

imagepng($cropped, $outputPng, 9);
imagewebp($cropped, $outputWebp, 92);

imagedestroy($src);
imagedestroy($dst);
imagedestroy($cropped);

echo "logo {$cropW}x{$cropH}\n";