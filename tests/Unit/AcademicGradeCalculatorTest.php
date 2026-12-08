<?php

namespace Tests\Unit;

use App\Models\GradingPolicy;
use App\Services\AcademicGradeCalculator;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class AcademicGradeCalculatorTest extends TestCase
{
    private function periods(): Collection
    {
        return collect([
            (object) ['id' => 1],
            (object) ['id' => 2],
            (object) ['id' => 3],
        ]);
    }

    private function policy(): GradingPolicy
    {
        $policy = new GradingPolicy();

        $policy->decimal_places = 2;
        $policy->passing_grade = '7.00';
        $policy->period_weights = [
            1 => 30,
            2 => 30,
            3 => 40,
        ];

        return $policy;
    }

    public function test_calculates_weighted_final_grade(): void
    {
        $result = (new AcademicGradeCalculator())
            ->finalGrade(
                $this->periods(),
                [1, 2, 3],
                [
                    1 => '9.00',
                    2 => '8.00',
                    3 => '10.00',
                ],
                $this->policy()
            );

        $this->assertSame('9.10', $result);
    }

    public function test_does_not_calculate_unpublished_grades(): void
    {
        $result = (new AcademicGradeCalculator())
            ->finalGrade(
                $this->periods(),
                [1, 2],
                [
                    1 => '9.00',
                    2 => '8.00',
                    3 => '10.00',
                ],
                $this->policy()
            );

        $this->assertNull($result);
    }

    public function test_does_not_calculate_missing_grades(): void
    {
        $result = (new AcademicGradeCalculator())
            ->finalGrade(
                $this->periods(),
                [1, 2, 3],
                [
                    1 => '9.00',
                    2 => '8.00',
                ],
                $this->policy()
            );

        $this->assertNull($result);
    }

    public function test_identifies_failed_subject(): void
    {
        $result = (new AcademicGradeCalculator())
            ->passingStatus('6.50', $this->policy());

        $this->assertSame('failed', $result);
    }
}