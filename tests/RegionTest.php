<?php

declare(strict_types=1);

namespace IP2Location\Test\RegionTest;

use PHPUnit\Framework\TestCase;

class RegionTest extends TestCase
{
	public function testRegionCodeField()
	{
		$region = new \IP2Location\Region('./data/IP2LOCATION-ISO3166-2.CSV');

		$this->assertEquals(
			'US-CA',
			$region->getRegionCode('US', 'California')
		);
	}

	public function testRegionCodeForNewIndonesianProvinces()
	{
		$region = new \IP2Location\Region('./data/IP2LOCATION-ISO3166-2.CSV');

		$this->assertEquals('ID-PD', $region->getRegionCode('ID', 'Papua Barat Daya'));
		$this->assertEquals('ID-PS', $region->getRegionCode('ID', 'Papua Selatan'));
		$this->assertEquals('ID-PT', $region->getRegionCode('ID', 'Papua Tengah'));
	}
}
