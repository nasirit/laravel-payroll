<?php

namespace Tests\Unit;

use App\Services\BangladeshTaxService;
use PHPUnit\Framework\TestCase;

class BangladeshTaxServiceTest extends TestCase
{
    public function test_low_salary_has_zero_tax(): void
    {
        $service = new BangladeshTaxService();
        // 35,000 * 12 = 4,20,000. 1/3rd exempt = 1,40,000. Taxable = 2,80,000 < 3,50,000 threshold
        $result = $service->calculate(35000, 'general');

        $this->assertEquals(420000.0, $result['annual_gross']);
        $this->assertEquals(140000.0, $result['exemption']);
        $this->assertEquals(280000.0, $result['taxable_income']);
        $this->assertEquals(0.0, $result['annual_tax']);
        $this->assertEquals(0.0, $result['monthly_tds']);
    }

    public function test_high_salary_caps_exemption_at_450000_and_applies_slabs(): void
    {
        $service = new BangladeshTaxService();
        // 1,50,000 * 12 = 18,00,000. 1/3rd is 6,00,000 -> capped at 4,50,000.
        // Taxable = 13,50,000
        // 0% on 3,50,000 = 0
        // 5% on 1,00,000 = 5,000
        // 10% on 4,00,000 = 40,000
        // 15% on 5,00,000 = 75,000
        // Total Annual Tax = 1,20,000 -> Monthly TDS = 10,000
        $result = $service->calculate(150000, 'general');

        $this->assertEquals(1800000.0, $result['annual_gross']);
        $this->assertEquals(450000.0, $result['exemption']);
        $this->assertEquals(1350000.0, $result['taxable_income']);
        $this->assertEquals(120000.0, $result['annual_tax']);
        $this->assertEquals(10000.0, $result['monthly_tds']);
    }

    public function test_female_senior_category_uses_400000_threshold(): void
    {
        $service = new BangladeshTaxService();
        // 50,000 * 12 = 6,00,000. Exempt = 2,00,000. Taxable = 4,00,000.
        // General: 5% on 50,000 = 2,500. Female/Senior: 0% on 4,00,000 = 0.
        $general = $service->calculate(50000, 'general');
        $female = $service->calculate(50000, 'female_senior');

        $this->assertEquals(2500.0, $general['annual_tax']);
        $this->assertEquals(0.0, $female['annual_tax']);
    }
}
