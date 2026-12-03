<?php

declare(strict_types=1);

/**
 * Self-contained ISO/IEC 18004 QR Code (Byte mode, ECC-M) SVG renderer.
 */
final class QrCode
{
    /** @var array<int, array{size: int, data_bytes: int, ecc_per_block: int, blocks: array<int, array{count: int, data: int}>, align: int[]}> */
    private const VERSIONS = [
        1 => ['size' => 21, 'data_bytes' => 16, 'ecc_per_block' => 10, 'blocks' => [[1, 16]], 'align' => []],
        2 => ['size' => 25, 'data_bytes' => 28, 'ecc_per_block' => 16, 'blocks' => [[1, 28]], 'align' => [6, 18]],
        3 => ['size' => 29, 'data_bytes' => 44, 'ecc_per_block' => 26, 'blocks' => [[1, 44]], 'align' => [6, 22]],
        4 => ['size' => 33, 'data_bytes' => 64, 'ecc_per_block' => 18, 'blocks' => [[2, 32]], 'align' => [6, 26]],
        5 => ['size' => 37, 'data_bytes' => 86, 'ecc_per_block' => 24, 'blocks' => [[2, 43]], 'align' => [6, 30]],
        6 => ['size' => 41, 'data_bytes' => 108, 'ecc_per_block' => 16, 'blocks' => [[4, 27]], 'align' => [6, 34]],
        7 => ['size' => 45, 'data_bytes' => 124, 'ecc_per_block' => 18, 'blocks' => [[4, 31]], 'align' => [6, 22, 38]],
        8 => ['size' => 49, 'data_bytes' => 154, 'ecc_per_block' => 22, 'blocks' => [[2, 38], [2, 39]], 'align' => [6, 24, 42]],
        9 => ['size' => 53, 'data_bytes' => 182, 'ecc_per_block' => 22, 'blocks' => [[3, 36], [2, 37]], 'align' => [6, 26, 46]],
        10 => ['size' => 57, 'data_bytes' => 216, 'ecc_per_block' => 26, 'blocks' => [[4, 43], [1, 44]], 'align' => [6, 28, 50]],
    ];

    /** @var array<int, int> Version info BCH bits for versions 7..10 */
    private const VERSION_INFO = [
        7 => 0x07C94,
        8 => 0x085BC,
        9 => 0x09A99,
        10 => 0x0A4D3,
    ];

    /** @var array<int, int> Format info (ECC-M=00, masks 0..7) XOR 0x5412 */
    private const FORMAT_INFO_M = [
        0 => 0x5412,
        1 => 0x5125,
        2 => 0x5E7C,
        3 => 0x5B4B,
        4 => 0x45F9,
        5 => 0x40CE,
        6 => 0x4F97,
        7 => 0x4AA0,
    ];

    public static function svg(string $text, int $pxSize = 180, string $fg = '#082B4C', string $bg = '#FFFFFF'): string
    {
        $matrix = self::encodeMatrix($text);
        $count = count($matrix);
        $quiet = 3;
        $total = $count + ($quiet * 2);

        $paths = [];
        for ($y = 0; $y < $count; $y++) {
            for ($x = 0; $x < $count; $x++) {
                if ($matrix[$y][$x] === 1) {
                    $rx = $x + $quiet;
                    $ry = $y + $quiet;
                    $paths[] = "M{$rx},{$ry}h1v1h-1z";
                }
            }
        }

        $d = implode('', $paths);
        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %1$d %1$d" width="%2$d" height="%2$d" shape-rendering="crispEdges" role="img" aria-label="STU Pass QR Code"><rect width="%1$d" height="%1$d" fill="%3$s"/><path d="%4$s" fill="%5$s"/></svg>',
            $total,
            $pxSize,
            htmlspecialchars($bg, ENT_QUOTES, 'UTF-8'),
            $d,
            htmlspecialchars($fg, ENT_QUOTES, 'UTF-8')
        );
    }

    /** @return array<int, array<int, int>> */
    public static function encodeMatrix(string $text): array
    {
        $bytes = array_values(unpack('C*', $text) ?: []);
        $len = count($bytes);

        $version = 0;
        foreach (self::VERSIONS as $v => $spec) {
            $headerBits = $v <= 9 ? 12 : 20; // 4-bit mode + 8/16-bit length
            $neededBytes = (int) ceil(($headerBits + ($len * 8)) / 8);
            if ($neededBytes <= $spec['data_bytes']) {
                $version = $v;
                break;
            }
        }
        if ($version === 0) {
            $version = 10;
            $bytes = array_slice($bytes, 0, self::VERSIONS[10]['data_bytes'] - 3);
            $len = count($bytes);
        }

        $spec = self::VERSIONS[$version];
        $codewords = self::buildDataCodewords($bytes, $len, $version, $spec['data_bytes']);
        $finalStream = self::interleaveWithEcc($codewords, $spec['blocks'], $spec['ecc_per_block']);

        $size = $spec['size'];
        $grid = array_fill(0, $size, array_fill(0, $size, -1));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        self::placeFinder($grid, $reserved, 0, 0);
        self::placeFinder($grid, $reserved, $size - 7, 0);
        self::placeFinder($grid, $reserved, 0, $size - 7);
        self::placeTiming($grid, $reserved, $size);
        self::placeAlignment($grid, $reserved, $spec['align']);
        self::reserveFormatAndVersion($grid, $reserved, $size, $version);
        self::placeDataBits($grid, $reserved, $size, $finalStream);

        $bestMask = 0;
        $bestScore = PHP_INT_MAX;
        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = self::applyMask($grid, $reserved, $size, $mask);
            self::writeFormatAndVersion($candidate, $size, $version, $mask);
            $score = self::penaltyScore($candidate, $size);
            if ($score < $bestScore) {
                $bestScore = $score;
                $bestMask = $mask;
            }
        }

        $finalGrid = self::applyMask($grid, $reserved, $size, $bestMask);
        self::writeFormatAndVersion($finalGrid, $size, $version, $bestMask);
        return $finalGrid;
    }

    /** @return int[] */
    private static function buildDataCodewords(array $bytes, int $len, int $version, int $capacity): array
    {
        $bits = '0100'; // Byte mode
        $lenBits = $version <= 9 ? 8 : 16;
        $bits .= str_pad(decbin($len), $lenBits, '0', STR_PAD_LEFT);
        foreach ($bytes as $b) {
            $bits .= str_pad(decbin($b), 8, '0', STR_PAD_LEFT);
        }

        $maxBits = $capacity * 8;
        $terminator = min(4, $maxBits - strlen($bits));
        if ($terminator > 0) {
            $bits .= str_repeat('0', $terminator);
        }
        $mod8 = strlen($bits) % 8;
        if ($mod8 !== 0) {
            $bits .= str_repeat('0', 8 - $mod8);
        }

        $codewords = [];
        for ($i = 0, $n = strlen($bits); $i < $n; $i += 8) {
            $codewords[] = bindec(substr($bits, $i, 8));
        }

        $padToggle = true;
        while (count($codewords) < $capacity) {
            $codewords[] = $padToggle ? 0xEC : 0x11;
            $padToggle = !$padToggle;
        }

        return $codewords;
    }

    /** @return int[] */
    private static function interleaveWithEcc(array $data, array $blocksSpec, int $eccLen): array
    {
        $dataBlocks = [];
        $eccBlocks = [];
        $offset = 0;
        $gen = self::rsGenerator($eccLen);

        foreach ($blocksSpec as [$count, $blockSize]) {
            for ($i = 0; $i < $count; $i++) {
                $block = array_slice($data, $offset, $blockSize);
                $offset += $blockSize;
                $dataBlocks[] = $block;
                $eccBlocks[] = self::rsRemainder($block, $gen, $eccLen);
            }
        }

        $out = [];
        $maxDataLen = max(array_map('count', $dataBlocks));
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $out[] = $block[$i];
                }
            }
        }
        for ($i = 0; $i < $eccLen; $i++) {
            foreach ($eccBlocks as $eb) {
                $out[] = $eb[$i];
            }
        }

        return $out;
    }

    /** @return int[] */
    private static function rsGenerator(int $degree): array
    {
        $poly = [1];
        for ($i = 0; $i < $degree; $i++) {
            $poly = self::gfPolyMul($poly, [1, self::gfExp($i)]);
        }
        return $poly;
    }

    /** @return int[] */
    private static function rsRemainder(array $data, array $gen, int $eccLen): array
    {
        $res = array_merge($data, array_fill(0, $eccLen, 0));
        $dataCount = count($data);
        for ($i = 0; $i < $dataCount; $i++) {
            $coef = $res[$i];
            if ($coef !== 0) {
                for ($j = 0, $gLen = count($gen); $j < $gLen; $j++) {
                    $res[$i + $j] ^= self::gfMul($gen[$j], $coef);
                }
            }
        }
        return array_slice($res, $dataCount);
    }

    /** @return int[] */
    private static function gfPolyMul(array $a, array $b): array
    {
        $out = array_fill(0, count($a) + count($b) - 1, 0);
        foreach ($a as $i => $va) {
            foreach ($b as $j => $vb) {
                $out[$i + $j] ^= self::gfMul($va, $vb);
            }
        }
        return $out;
    }

    private static function gfExp(int $e): int
    {
        static $exp = null;
        if ($exp === null) {
            $exp = [];
            $v = 1;
            for ($i = 0; $i < 255; $i++) {
                $exp[$i] = $v;
                $v <<= 1;
                if ($v & 0x100) {
                    $v ^= 0x11D;
                }
            }
        }
        return $exp[$e % 255];
    }

    private static function gfLog(int $v): int
    {
        static $log = null;
        if ($log === null) {
            $log = [];
            for ($i = 0; $i < 255; $i++) {
                $log[self::gfExp($i)] = $i;
            }
        }
        return $log[$v];
    }

    private static function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        return self::gfExp((self::gfLog($a) + self::gfLog($b)) % 255);
    }

    private static function placeFinder(array &$grid, array &$reserved, int $ox, int $oy): void
    {
        $size = count($grid);
        for ($dy = -1; $dy <= 7; $dy++) {
            for ($dx = -1; $dx <= 7; $dx++) {
                $x = $ox + $dx;
                $y = $oy + $dy;
                if ($x < 0 || $y < 0 || $x >= $size || $y >= $size) {
                    continue;
                }
                $isBorder = ($dx === -1 || $dx === 7 || $dy === -1 || $dy === 7);
                $isDark = !$isBorder && (
                    $dx === 0 || $dx === 6 || $dy === 0 || $dy === 6
                    || ($dx >= 2 && $dx <= 4 && $dy >= 2 && $dy <= 4)
                );
                $grid[$y][$x] = $isDark ? 1 : 0;
                $reserved[$y][$x] = true;
            }
        }
    }

    private static function placeTiming(array &$grid, array &$reserved, int $size): void
    {
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0) ? 1 : 0;
            if (!$reserved[6][$i]) {
                $grid[6][$i] = $val;
                $reserved[6][$i] = true;
            }
            if (!$reserved[$i][6]) {
                $grid[$i][6] = $val;
                $reserved[$i][6] = true;
            }
        }
    }

    private static function placeAlignment(array &$grid, array &$reserved, array $centers): void
    {
        if ($centers === []) {
            return;
        }
        foreach ($centers as $cy) {
            foreach ($centers as $cx) {
                if ($reserved[$cy][$cx]) {
                    continue;
                }
                for ($dy = -2; $dy <= 2; $dy++) {
                    for ($dx = -2; $dx <= 2; $dx++) {
                        $x = $cx + $dx;
                        $y = $cy + $dy;
                        $isDark = (max(abs($dx), abs($dy)) === 2) || ($dx === 0 && $dy === 0);
                        $grid[$y][$x] = $isDark ? 1 : 0;
                        $reserved[$y][$x] = true;
                    }
                }
            }
        }
    }

    private static function reserveFormatAndVersion(array &$grid, array &$reserved, int $size, int $version): void
    {
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        $grid[$size - 8][8] = 1; // Dark module
        $reserved[$size - 8][8] = true;

        if ($version >= 7) {
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $reserved[$i][$size - 11 + $j] = true;
                    $reserved[$size - 11 + $j][$i] = true;
                }
            }
        }
    }

    private static function placeDataBits(array &$grid, array $reserved, int $size, array $stream): void
    {
        $bits = '';
        foreach ($stream as $byte) {
            $bits .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
        }
        $bitIdx = 0;
        $bitLen = strlen($bits);
        $up = true;

        for ($col = $size - 1; $col > 0; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $size; $step++) {
                $row = $up ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx <= 1; $dx++) {
                    $x = $col - $dx;
                    if (!$reserved[$row][$x]) {
                        $grid[$row][$x] = ($bitIdx < $bitLen && $bits[$bitIdx] === '1') ? 1 : 0;
                        $bitIdx++;
                    }
                }
            }
            $up = !$up;
        }
    }

    /** @return array<int, array<int, int>> */
    private static function applyMask(array $grid, array $reserved, int $size, int $mask): array
    {
        $out = $grid;
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if ($reserved[$y][$x]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => (($y + $x) % 2) === 0,
                    1 => ($y % 2) === 0,
                    2 => ($x % 3) === 0,
                    3 => (($y + $x) % 3) === 0,
                    4 => ((intdiv($y, 2) + intdiv($x, 3)) % 2) === 0,
                    5 => ((($y * $x) % 2) + (($y * $x) % 3)) === 0,
                    6 => (((($y * $x) % 2) + (($y * $x) % 3)) % 2) === 0,
                    7 => (((($y + $x) % 2) + (($y * $x) % 3)) % 2) === 0,
                    default => false,
                };
                if ($invert) {
                    $out[$y][$x] ^= 1;
                }
            }
        }
        return $out;
    }

    private static function writeFormatAndVersion(array &$grid, int $size, int $version, int $mask): void
    {
        $fmt = self::FORMAT_INFO_M[$mask];
        for ($i = 0; $i < 15; $i++) {
            $bit = ($fmt >> $i) & 1;
            if ($i < 6) {
                $grid[$i][8] = $bit;
            } elseif ($i < 8) {
                $grid[$i + 1][8] = $bit;
            } else {
                $grid[$size - 15 + $i][8] = $bit;
            }

            if ($i < 8) {
                $grid[8][$size - 1 - $i] = $bit;
            } elseif ($i < 9) {
                $grid[8][15 - $i] = $bit;
            } else {
                $grid[8][14 - $i] = $bit;
            }
        }

        if ($version >= 7 && isset(self::VERSION_INFO[$version])) {
            $vBits = self::VERSION_INFO[$version];
            for ($i = 0; $i < 18; $i++) {
                $bit = ($vBits >> $i) & 1;
                $r = intdiv($i, 3);
                $c = $size - 11 + ($i % 3);
                $grid[$r][$c] = $bit;
                $grid[$c][$r] = $bit;
            }
        }
    }

    private static function penaltyScore(array $grid, int $size): int
    {
        $score = 0;
        for ($i = 0; $i < $size; $i++) {
            $rowRun = 1;
            $colRun = 1;
            for ($j = 1; $j < $size; $j++) {
                if ($grid[$i][$j] === $grid[$i][$j - 1]) {
                    $rowRun++;
                } else {
                    if ($rowRun >= 5) {
                        $score += 3 + ($rowRun - 5);
                    }
                    $rowRun = 1;
                }
                if ($grid[$j][$i] === $grid[$j - 1][$i]) {
                    $colRun++;
                } else {
                    if ($colRun >= 5) {
                        $score += 3 + ($colRun - 5);
                    }
                    $colRun = 1;
                }
            }
            if ($rowRun >= 5) {
                $score += 3 + ($rowRun - 5);
            }
            if ($colRun >= 5) {
                $score += 3 + ($colRun - 5);
            }
        }

        for ($y = 0; $y < $size - 1; $y++) {
            for ($x = 0; $x < $size - 1; $x++) {
                $v = $grid[$y][$x];
                if ($v === $grid[$y][$x + 1] && $v === $grid[$y + 1][$x] && $v === $grid[$y + 1][$x + 1]) {
                    $score += 3;
                }
            }
        }

        return $score;
    }
}
