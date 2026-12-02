<?php

namespace tests\org\iso\helpers;

use PHPUnit\Framework\TestCase;

use function org\iso\helpers\isIso8601DateTimeOrDuration;

/**
 * Unit tests for the isIso8601DateTimeOrDuration validation function.
 *
 * @package tests\org\iso\helpers
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
final class IsIso8601DateTimeOrDurationTest extends TestCase
{
    public function testValidDateTimes(): void
    {
        $this->assertTrue( isIso8601DateTimeOrDuration('2027-01-01T00:00:00Z') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('2027-01-01T12:00:00+02:00') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('2027-01-01T12:00:00.123Z') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('2027-01-01T00:00:00Z' , true) ) ;
    }

    public function testValidDurations(): void
    {
        $this->assertTrue( isIso8601DateTimeOrDuration('P30D') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('P1Y') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('PT1H') ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('P1W' , true) ) ;
        $this->assertTrue( isIso8601DateTimeOrDuration('P1Y2M3DT4H5M6S' , true) ) ;
    }

    public function testSpaceSeparatorAllowedByDefault(): void
    {
        $this->assertTrue( isIso8601DateTimeOrDuration('2027-01-01 00:00:00') ) ;
    }

    public function testStrictRequiresTheTSeparator(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('2027-01-01 00:00:00' , true) ) ;
    }

    public function testStrictReadsTheValueAsItIs(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration(' P30D ' , true) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(' 2027-01-01T00:00:00Z ' , true) ) ;
    }

    public function testADateWithoutATimeIsRejected(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('2027-01-01') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('2027-01-01' , true) ) ;
    }

    public function testInvalidCalendarDatesAreRejected(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('2027-02-30T00:00:00Z') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('2027-13-45T00:00:00Z') ) ;
    }

    public function testTruncatedDurationsAreRejected(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('P30') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('P30' , true) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('P' , true) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('PT' , true) ) ;
    }

    public function testNothingIsGuessed(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('tomorrow') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('+1 week') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('now') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('not a date') ) ;
    }

    public function testEmptyValuesAreRejected(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration('') ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration('' , true) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(null) ) ;
    }

    public function testNonStringValuesAreRejected(): void
    {
        $this->assertFalse( isIso8601DateTimeOrDuration(30) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(1.5) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(true) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(false) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration([ 'P30D' ]) ) ;
        $this->assertFalse( isIso8601DateTimeOrDuration(new \stdClass()) ) ;
    }
}
