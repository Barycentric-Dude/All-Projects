<?php
// ============================================================
// TRY ERP - Format Helper
// ============================================================

class FormatHelper
{
    public static function number($number, $decimals = 2)
    {
        return number_format((float)$number, $decimals, '.', ',');
    }

    public static function amount($amount, $currency = 'INR')
    {
        $symbols = [
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'AED' => 'د.إ',
            'SAR' => '﷼',
        ];
        $symbol = $symbols[$currency] ?? $currency;
        return $symbol . ' ' . self::number($amount);
    }

    public static function date($date, $format = 'd-m-Y')
    {
        if (!$date || $date === '0000-00-00') return '-';
        return date($format, strtotime($date));
    }

    public static function datetime($datetime, $format = 'd-m-Y h:i A')
    {
        if (!$datetime) return '-';
        return date($format, strtotime($datetime));
    }

    public static function percentage($value, $total, $decimals = 2)
    {
        if ($total == 0) return '0%';
        return number_format(($value / $total) * 100, $decimals) . '%';
    }

    public static function status($status, $class = false)
    {
        $badges = [
            'ACTIVE' => ['class' => 'badge bg-success', 'label' => 'Active'],
            'INACTIVE' => ['class' => 'badge bg-danger', 'label' => 'Inactive'],
            'DRAFT' => ['class' => 'badge bg-warning text-dark', 'label' => 'Draft'],
            'POSTED' => ['class' => 'badge bg-success', 'label' => 'Posted'],
            'APPROVED' => ['class' => 'badge bg-info', 'label' => 'Approved'],
            'REJECTED' => ['class' => 'badge bg-danger', 'label' => 'Rejected'],
            'REVERSED' => ['class' => 'badge bg-secondary', 'label' => 'Reversed'],
            'PENDING' => ['class' => 'badge bg-warning text-dark', 'label' => 'Pending'],
            'CLOSED' => ['class' => 'badge bg-dark', 'label' => 'Closed'],
            'LOCKED' => ['class' => 'badge bg-danger', 'label' => 'Locked'],
        ];

        $badge = $badges[strtoupper($status)] ?? ['class' => 'badge bg-secondary', 'label' => $status];

        if ($class) return $badge['class'];
        return '<span class="' . $badge['class'] . '">' . $badge['label'] . '</span>';
    }

    public static function yesno($value)
    {
        return $value ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-danger">No</span>';
    }

    public static function phone($number)
    {
        if (!$number) return '-';
        if (strlen($number) === 10) {
            return substr($number, 0, 5) . ' ' . substr($number, 5);
        }
        return $number;
    }

    public static function truncate($text, $length = 50, $suffix = '...')
    {
        if (mb_strlen($text) <= $length) return $text;
        return mb_substr($text, 0, $length) . $suffix;
    }

    public static function fileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public static function monthName($monthNumber)
    {
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March',
            4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September',
            10 => 'October', 11 => 'November', 12 => 'December',
        ];
        return $months[(int)$monthNumber] ?? $monthNumber;
    }
}
