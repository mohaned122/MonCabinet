<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PatientFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {

            $patient = new \App\Entity\Patient();
            $patient->setFirstname('Patient ' . $i);
            $patient->setLastname('Nom ' . $i);
            $patient->setBirthdate(new \DateTime('-' . (20 + $i) . ' years'));
            $patient->setSsn('123-45-67' . str_pad((string) $i, 2, '0', STR_PAD_LEFT));
            $manager->persist($patient);

        }

        $manager->flush();
    }
}
