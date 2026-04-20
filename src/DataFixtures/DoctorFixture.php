<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DoctorFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {

            $doctor = new \App\Entity\Doctor();
            $doctor->setName('Médecin ' . $i);
            $doctor->setSpecialty('Spécialité ' . $i);
            $manager->persist($doctor);

        }

        $manager->flush();
    }
}
