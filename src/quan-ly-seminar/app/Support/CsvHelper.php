<?php

namespace App\Support;

/**
 * Helper khử ký tự công thức (CSV Formula Injection) khi xuất dữ liệu ra tệp CSV/Excel.
 */
class CsvHelper
{
    /**
     * Khử một giá trị ô trước khi ghi bằng `fputcsv()`.
     * Giữ nguyên số nguyên/số thực và chuỗi thuần số hợp lệ (không bắt đầu bằng `+` hay `=`),
     * thêm dấu nháy đơn `'` ở đầu nếu chuỗi bắt đầu bằng `=`, `+`, `-`, `@`, `\t` hoặc `\r`.
     */
    public static function sanitizeCell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $str = (string) $value;
        if ($str === '') {
            return '';
        }

        $firstChar = $str[0];
        if (is_numeric($str) && $firstChar !== '+' && $firstChar !== '=') {
            return $str;
        }

        if (in_array($firstChar, ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$str;
        }

        return $str;
    }

    /**
     * Chuẩn hóa số điện thoại xuất CSV: giữ số 0 ở đầu trong Excel mà không dùng cú pháp công thức `="..."`.
     */
    public static function sanitizePhone(?string $phone): string
    {
        $trimmed = trim((string) $phone);
        if ($trimmed === '') {
            return '';
        }

        return str_starts_with($trimmed, "'") ? $trimmed : "'".$trimmed;
    }

    /**
     * Áp dụng `sanitizeCell()` cho toàn bộ giá trị trong một dòng CSV.
     *
     * @param  array<int|string, mixed>  $row
     * @return array<int|string, string>
     */
    public static function sanitizeRow(array $row): array
    {
        return array_map(
            fn (mixed $cell): string => self::sanitizeCell($cell),
            $row
        );
    }
}
