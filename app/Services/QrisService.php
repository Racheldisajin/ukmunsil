<?php

namespace App\Services;

use App\Models\UkmVirtualAccount;

class QrisService
{
    /**
     * Alignment pattern positions per QR version (1..10).
     *
     * @var array<int, list<int>>
     */
    private const ALIGNMENT_CENTERS = [
        1 => [],
        2 => [6, 18],
        3 => [6, 22],
        4 => [6, 26],
        5 => [6, 30],
        6 => [6, 34],
        7 => [6, 22, 38],
        8 => [6, 24, 42],
        9 => [6, 26, 46],
        10 => [6, 28, 50],
    ];

    /**
     * Error-Correction Level L block specifications per version (1..10):
     * list of [blockCount, dataCodewordsPerBlock, eccCodewordsPerBlock].
     *
     * @var array<int, list<array{int, int, int}>>
     */
    private const EC_L_BLOCKS = [
        1 => [[1, 19, 7]],
        2 => [[1, 34, 10]],
        3 => [[1, 55, 15]],
        4 => [[1, 80, 20]],
        5 => [[1, 108, 26]],
        6 => [[2, 68, 18]],
        7 => [[2, 78, 20]],
        8 => [[2, 97, 24]],
        9 => [[2, 116, 30]],
        10 => [[2, 68, 18], [2, 69, 18]],
    ];

    /**
     * Build a Bank Indonesia EMVCo QRIS dynamic Merchant Presented Mode payload string
     * bound to a Rectorate Virtual Account.
     */
    public function buildQrisPayload(UkmVirtualAccount $va): string
    {
        $ukmName = strtoupper(preg_replace('/[^A-Za-z0-9 \-]/', '', (string) ($va->ukm?->name ?? 'UKM UNSIL')) ?? 'UKM UNSIL');
        $ukmName = substr($ukmName, 0, 25);

        $merchantAccount = $this->tlv('00', 'ID.CO.QRIS.WWW')
            .$this->tlv('01', '93600914000'.str_pad((string) $va->ukm_id, 6, '0', STR_PAD_LEFT))
            .$this->tlv('02', $va->va_number)
            .$this->tlv('03', 'UBE');

        $additionalData = $this->tlv('01', $va->va_number)
            .$this->tlv('05', 'IGU-UKM-'.$va->ukm_id);

        $payload = ''
            .$this->tlv('00', '01') // Payload Format Indicator
            .$this->tlv('01', '12') // Point of Initiation Method: 12 (Dynamic)
            .$this->tlv('26', $merchantAccount) // Merchant Account Info (QRIS)
            .$this->tlv('52', '8299') // Merchant Category Code (Schools/Educational Services)
            .$this->tlv('53', '360') // Transaction Currency: IDR (360)
            .$this->tlv('54', (string) max(1, (int) $va->target_amount)) // Transaction Amount
            .$this->tlv('58', 'ID') // Country Code
            .$this->tlv('59', substr('REKTORAT UNSIL '.$ukmName, 0, 25)) // Merchant Name
            .$this->tlv('60', 'TASIKMALAYA') // Merchant City
            .$this->tlv('62', $additionalData) // Bill Number / Reference
            .'6304';

        return $payload.$this->crc16($payload);
    }

    /**
     * Render a crisp inline SVG QR code for a Virtual Account's QRIS payload.
     */
    public function renderVaQrisSvg(UkmVirtualAccount $va, int $size = 240): string
    {
        return $this->renderSvg($this->buildQrisPayload($va), $size);
    }

    /**
     * Render any ASCII/UTF-8 string as an ISO/IEC 18004 QR Code SVG (Byte mode, EC Level L).
     */
    public function renderSvg(string $data, int $size = 240): string
    {
        $matrix = $this->encodeMatrix($data);
        $count = count($matrix);
        $quiet = 4;
        $dim = $count + ($quiet * 2);

        $rects = '';
        for ($r = 0; $r < $count; $r++) {
            for ($c = 0; $c < $count; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quiet;
                    $y = $r + $quiet;
                    $rects .= "<rect x=\"{$x}\" y=\"{$y}\" width=\"1\" height=\"1\"/>";
                }
            }
        }

        return "<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 {$dim} {$dim}\" width=\"{$size}\" height=\"{$size}\" shape-rendering=\"crispEdges\" role=\"img\" aria-label=\"QRIS Virtual Account\">"
            ."<rect width=\"{$dim}\" height=\"{$dim}\" fill=\"#ffffff\"/>"
            ."<g fill=\"#0f172a\">{$rects}</g>"
            .'</svg>';
    }

    /**
     * Encode data into a 2D boolean QR module matrix.
     *
     * @return list<list<bool>>
     */
    public function encodeMatrix(string $data): array
    {
        $bytes = array_values(unpack('C*', $data) ?: []);
        $byteLen = count($bytes);
        $version = $this->pickVersion($byteLen);
        $size = ($version * 4) + 17;

        // 1. Build bit stream: Byte mode (0100), length (8 or 16 bits), payload bytes, terminator, padding
        $totalDataCodewords = 0;
        foreach (self::EC_L_BLOCKS[$version] as [$blocks, $dataCw, $eccCw]) {
            $totalDataCodewords += $blocks * $dataCw;
        }
        $totalDataBits = $totalDataCodewords * 8;

        $bits = [];
        $this->appendBits($bits, 0b0100, 4);
        $this->appendBits($bits, $byteLen, $version <= 9 ? 8 : 16);
        foreach ($bytes as $b) {
            $this->appendBits($bits, $b, 8);
        }

        $terminator = min(4, $totalDataBits - count($bits));
        $this->appendBits($bits, 0, $terminator);

        while ((count($bits) % 8) !== 0) {
            $bits[] = 0;
        }

        $padBytes = [0xEC, 0x11];
        $padIdx = 0;
        while (count($bits) < $totalDataBits) {
            $this->appendBits($bits, $padBytes[$padIdx % 2], 8);
            $padIdx++;
        }

        // Convert to codewords
        $codewords = [];
        for ($i = 0; $i < $totalDataBits; $i += 8) {
            $val = 0;
            for ($j = 0; $j < 8; $j++) {
                $val = ($val << 1) | $bits[$i + $j];
            }
            $codewords[] = $val;
        }

        // 2. Split into blocks, compute Reed-Solomon ECC, and interleave
        $dataBlocks = [];
        $eccBlocks = [];
        $offset = 0;
        $maxDataLen = 0;
        $maxEccLen = 0;

        foreach (self::EC_L_BLOCKS[$version] as [$blockCount, $dataLen, $eccLen]) {
            for ($b = 0; $b < $blockCount; $b++) {
                $slice = array_slice($codewords, $offset, $dataLen);
                $offset += $dataLen;
                $dataBlocks[] = $slice;
                $eccBlocks[] = $this->reedSolomonEcc($slice, $eccLen);
                $maxDataLen = max($maxDataLen, $dataLen);
                $maxEccLen = max($maxEccLen, $eccLen);
            }
        }

        $finalBits = [];
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $this->appendBits($finalBits, $block[$i], 8);
                }
            }
        }
        for ($i = 0; $i < $maxEccLen; $i++) {
            foreach ($eccBlocks as $eccBlock) {
                if (isset($eccBlock[$i])) {
                    $this->appendBits($finalBits, $eccBlock[$i], 8);
                }
            }
        }

        // Remainder bits
        $remainder = $version >= 2 && $version <= 6 ? 7 : 0;
        for ($i = 0; $i < $remainder; $i++) {
            $finalBits[] = 0;
        }

        // 3. Build function patterns and reserved mask
        $matrix = array_fill(0, $size, array_fill(0, $size, false));
        $isFunction = array_fill(0, $size, array_fill(0, $size, false));

        $this->placeFinder($matrix, $isFunction, 0, 0, $size);
        $this->placeFinder($matrix, $isFunction, 0, $size - 7, $size);
        $this->placeFinder($matrix, $isFunction, $size - 7, 0, $size);

        $centers = self::ALIGNMENT_CENTERS[$version];
        foreach ($centers as $r) {
            foreach ($centers as $c) {
                if (($r === 6 && $c === 6) || ($r === 6 && $c === $size - 7) || ($r === $size - 7 && $c === 6)) {
                    continue;
                }
                $this->placeAlignment($matrix, $isFunction, $r, $c);
            }
        }

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2) === 0;
            $matrix[6][$i] = $val;
            $isFunction[6][$i] = true;
            $matrix[$i][6] = $val;
            $isFunction[$i][6] = true;
        }

        // Dark module
        $matrix[$size - 8][8] = true;
        $isFunction[$size - 8][8] = true;

        // Reserve format info cells
        for ($i = 0; $i <= 8; $i++) {
            if ($i !== 6) {
                $isFunction[8][$i] = true;
                $isFunction[$i][8] = true;
            }
        }
        for ($i = 0; $i < 8; $i++) {
            $isFunction[8][$size - 1 - $i] = true;
            $isFunction[$size - 1 - $i][8] = true;
        }

        // Reserve & draw version info for V7+
        if ($version >= 7) {
            $verBits = $this->versionInfoBits($version);
            for ($i = 0; $i < 18; $i++) {
                $bit = (($verBits >> $i) & 1) === 1;
                $row = intdiv($i, 3);
                $col = $size - 11 + ($i % 3);
                $matrix[$row][$col] = $bit;
                $isFunction[$row][$col] = true;
                $matrix[$col][$row] = $bit;
                $isFunction[$col][$row] = true;
            }
        }

        // 4. Place data bits in zig-zag columns
        $bitIdx = 0;
        $totalBits = count($finalBits);
        $upward = true;
        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col--;
            }
            for ($step = 0; $step < $size; $step++) {
                $r = $upward ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx <= 1; $dx++) {
                    $c = $col - $dx;
                    if (! $isFunction[$r][$c]) {
                        $matrix[$r][$c] = ($bitIdx < $totalBits) ? ($finalBits[$bitIdx] === 1) : false;
                        $bitIdx++;
                    }
                }
            }
            $upward = ! $upward;
        }

        // 5. Evaluate masks 0..7 and pick lowest penalty
        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $matrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->applyMask($matrix, $isFunction, $mask, $size);
            $this->placeFormatInfo($candidate, $mask, $size);
            $penalty = $this->evaluatePenalty($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    private function pickVersion(int $byteLen): int
    {
        foreach (self::EC_L_BLOCKS as $version => $blocks) {
            $dataCw = 0;
            foreach ($blocks as [$count, $len]) {
                $dataCw += $count * $len;
            }
            $headerBits = 4 + ($version <= 9 ? 8 : 16);
            $usableBytes = intdiv(($dataCw * 8) - $headerBits, 8);
            if ($byteLen <= $usableBytes) {
                return $version;
            }
        }

        return 10;
    }

    /**
     * @param  list<int>  $bits
     */
    private function appendBits(array &$bits, int $val, int $length): void
    {
        for ($i = $length - 1; $i >= 0; $i--) {
            $bits[] = ($val >> $i) & 1;
        }
    }

    /**
     * @param  list<int>  $data
     * @return list<int>
     */
    private function reedSolomonEcc(array $data, int $eccLen): array
    {
        $gen = [1];
        for ($i = 0; $i < $eccLen; $i++) {
            $gen = $this->polyMul($gen, [1, $this->gfExp($i)]);
        }

        $res = array_merge($data, array_fill(0, $eccLen, 0));
        $dataCount = count($data);

        for ($i = 0; $i < $dataCount; $i++) {
            $factor = $res[$i];
            if ($factor === 0) {
                continue;
            }
            for ($j = 0; $j < count($gen); $j++) {
                $res[$i + $j] ^= $this->gfMul($gen[$j], $factor);
            }
        }

        return array_slice($res, $dataCount);
    }

    /**
     * @param  list<int>  $p
     * @param  list<int>  $q
     * @return list<int>
     */
    private function polyMul(array $p, array $q): array
    {
        $res = array_fill(0, count($p) + count($q) - 1, 0);
        foreach ($p as $i => $pv) {
            foreach ($q as $j => $qv) {
                $res[$i + $j] ^= $this->gfMul($pv, $qv);
            }
        }

        return $res;
    }

    private function gfExp(int $e): int
    {
        $x = 1;
        for ($i = 0; $i < $e; $i++) {
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }

        return $x;
    }

    private function gfMul(int $a, int $b): int
    {
        $res = 0;
        while ($b > 0) {
            if ($b & 1) {
                $res ^= $a;
            }
            $a <<= 1;
            if ($a & 0x100) {
                $a ^= 0x11D;
            }
            $b >>= 1;
        }

        return $res;
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private function placeFinder(array &$matrix, array &$isFunction, int $row, int $col, int $size): void
    {
        for ($dr = -1; $dr <= 7; $dr++) {
            for ($dc = -1; $dc <= 7; $dc++) {
                $r = $row + $dr;
                $c = $col + $dc;
                if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                    continue;
                }
                $inBorder = $dr >= 0 && $dr <= 6 && $dc >= 0 && $dc <= 6;
                $dist = max(abs($dr - 3), abs($dc - 3));
                $matrix[$r][$c] = $inBorder && ($dist !== 2);
                $isFunction[$r][$c] = true;
            }
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $isFunction
     */
    private function placeAlignment(array &$matrix, array &$isFunction, int $row, int $col): void
    {
        for ($dr = -2; $dr <= 2; $dr++) {
            for ($dc = -2; $dc <= 2; $dc++) {
                $dist = max(abs($dr), abs($dc));
                $matrix[$row + $dr][$col + $dc] = $dist !== 1;
                $isFunction[$row + $dr][$col + $dc] = true;
            }
        }
    }

    private function versionInfoBits(int $version): int
    {
        $rem = $version;
        for ($i = 0; $i < 12; $i++) {
            $rem = ($rem << 1) ^ ((($rem >> 11) & 1) * 0x1F25);
        }

        return ($version << 12) | ($rem & 0xFFF);
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $isFunction
     * @return list<list<bool>>
     */
    private function applyMask(array $matrix, array $isFunction, int $mask, int $size): array
    {
        $out = $matrix;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($isFunction[$r][$c]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => (($r + $c) % 2) === 0,
                    1 => ($r % 2) === 0,
                    2 => ($c % 3) === 0,
                    3 => (($r + $c) % 3) === 0,
                    4 => ((intdiv($r, 2) + intdiv($c, 3)) % 2) === 0,
                    5 => ((($r * $c) % 2) + (($r * $c) % 3)) === 0,
                    6 => ((((($r * $c) % 2) + (($r * $c) % 3))) % 2) === 0,
                    default => ((((($r + $c) % 2) + (($r * $c) % 3))) % 2) === 0,
                };
                if ($invert) {
                    $out[$r][$c] = ! $out[$r][$c];
                }
            }
        }

        return $out;
    }

    /**
     * @param  list<list<bool>>  $matrix
     */
    private function placeFormatInfo(array &$matrix, int $mask, int $size): void
    {
        // EC Level L = 01
        $data = (0b01 << 3) | $mask;
        $rem = $data;
        for ($i = 0; $i < 10; $i++) {
            $rem = ($rem << 1) ^ ((($rem >> 9) & 1) * 0x537);
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        for ($i = 0; $i <= 5; $i++) {
            $matrix[8][$i] = (($bits >> $i) & 1) === 1;
        }
        $matrix[8][7] = (($bits >> 6) & 1) === 1;
        $matrix[8][8] = (($bits >> 7) & 1) === 1;
        $matrix[7][8] = (($bits >> 8) & 1) === 1;
        for ($i = 9; $i < 15; $i++) {
            $matrix[14 - $i][8] = (($bits >> $i) & 1) === 1;
        }

        for ($i = 0; $i < 8; $i++) {
            $matrix[8][$size - 1 - $i] = (($bits >> $i) & 1) === 1;
        }
        for ($i = 8; $i < 15; $i++) {
            $matrix[$size - 15 + $i][8] = (($bits >> $i) & 1) === 1;
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     */
    private function evaluatePenalty(array $matrix, int $size): int
    {
        $penalty = 0;

        for ($r = 0; $r < $size; $r++) {
            $run = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($matrix[$r][$c] === $matrix[$r][$c - 1]) {
                    $run++;
                } else {
                    if ($run >= 5) {
                        $penalty += 3 + ($run - 5);
                    }
                    $run = 1;
                }
            }
            if ($run >= 5) {
                $penalty += 3 + ($run - 5);
            }
        }

        for ($c = 0; $c < $size; $c++) {
            $run = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($matrix[$r][$c] === $matrix[$r - 1][$c]) {
                    $run++;
                } else {
                    if ($run >= 5) {
                        $penalty += 3 + ($run - 5);
                    }
                    $run = 1;
                }
            }
            if ($run >= 5) {
                $penalty += 3 + ($run - 5);
            }
        }

        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $v = $matrix[$r][$c];
                if ($v === $matrix[$r][$c + 1] && $v === $matrix[$r + 1][$c] && $v === $matrix[$r + 1][$c + 1]) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }

    private function tlv(string $tag, string $value): string
    {
        return $tag.str_pad((string) strlen($value), 2, '0', STR_PAD_LEFT).$value;
    }

    private function crc16(string $data): string
    {
        $crc = 0xFFFF;
        $len = strlen($data);
        for ($i = 0; $i < $len; $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}
