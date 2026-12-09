<?php

namespace App\Services;

class BangladeshTaxService
{
    /**
     * Tax-free thresholds under Bangladesh Income Tax Act 2023.
     */
    public const THRESHOLDS = [
        'general' => 350000.0,
        'female_senior' => 400000.0,
        'disabled' => 475000.0,
        'freedom_fighter' => 500000.0,
    ];

    /**
     * Calculate annual and monthly TDS for a Bangladeshi salaried employee.
     *
     * Rule: Lower of (1/3rd of Annual Gross) or (4,50,000 BDT) is exempt.
     * Remaining taxable income is taxed progressively.
     */
    public function calculate(float $monthlyGross, string $taxCategory = 'general', float $annualBonus = 0.0): array
    {
        $annualGross = max(0.0, ($monthlyGross * 12) + $annualBonus);
        $exemption = min($annualGross / 3, 450000.0);
        $taxableIncome = max(0.0, $annualGross - $exemption);

        $threshold = self::THRESHOLDS[$taxCategory] ?? self::THRESHOLDS['general'];

        $slabs = [
            ['label' => 'First ৳' . number_format($threshold), 'limit' => $threshold, 'rate' => 0.00],
            ['label' => 'Next ৳1,00,000', 'limit' => 100000.0, 'rate' => 0.05],
            ['label' => 'Next ৳4,00,000', 'limit' => 400000.0, 'rate' => 0.10],
            ['label' => 'Next ৳5,00,000', 'limit' => 500000.0, 'rate' => 0.15],
            ['label' => 'Next ৳5,00,000', 'limit' => 500000.0, 'rate' => 0.20],
            ['label' => 'Remaining Balance', 'limit' => INF, 'rate' => 0.25],
        ];

        $remaining = $taxableIncome;
        $annualTax = 0.0;
        $slabBreakdown = [];

        foreach ($slabs as $slab) {
            if ($remaining <= 0) {
                break;
            }
            $amountInSlab = is_infinite($slab['limit']) ? $remaining : min($remaining, $slab['limit']);
            $taxForSlab = round($amountInSlab * $slab['rate'], 2);
            $annualTax += $taxForSlab;
            $remaining -= $amountInSlab;

            $slabBreakdown[] = [
                'label' => $slab['label'],
                'rate_percent' => $slab['rate'] * 100,
                'taxable_amount' => round($amountInSlab, 2),
                'tax_amount' => $taxForSlab,
            ];
        }

        $monthlyTds = round($annualTax / 12, 2);

        return [
            'annual_gross' => round($annualGross, 2),
            'exemption' => round($exemption, 2),
            'taxable_income' => round($taxableIncome, 2),
            'threshold' => $threshold,
            'annual_tax' => round($annualTax, 2),
            'monthly_tds' => $monthlyTds,
            'slabs' => $slabBreakdown,
        ];
    }
}
