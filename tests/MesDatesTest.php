<?php

namespace Tests;

use DateInterval;
use DateTime;
use PHPUnit\Framework\TestCase;
use UPJV\MesDates;

class MesDatesTest extends TestCase
{
    public function testDemainRenvoieUnJsonAvecLaDateDeDemain(): void
    {
        $mesDates = new MesDates();
        $resultat = $mesDates->demain();

        $this->assertJson($resultat);

        $data = json_decode($resultat, true);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('demain', $data);

        $attendu = new DateTime();
        $attendu->add(new DateInterval('P1D'));

        $this->assertSame($attendu->format('d-m-Y'), $data['demain']);
    }
}