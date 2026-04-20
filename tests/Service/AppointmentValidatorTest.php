<?php

namespace App\Tests\Service;

use App\Entity\Appointment;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;
use App\Service\AppointmentValidator;
use App\Entity\Patient;
use function Symfony\Component\Clock\now;
class AppointmentValidatorTest extends TestCase
{
    //Patient avec un rendez-vous le jour donné (même heure exacte) → retourne true
    public function testHasPatientAlreadyAppointmentOnDayTrueCase1()
    {
        $patient = $this->createMockPatient(1);
        $today = now();

        $appointment = new Appointment();
        $appointment->setPatient($patient);
        $appointment->setStartAt($today);

        $appointments = new ArrayCollection([$appointment]);
        $patient->method('getAppointments')->willReturn($appointments);

        $validator = new AppointmentValidator();
        $result = $validator->hasPatientAlreadyAppointmentOnDay($patient, $today);

        $this->assertTrue($result);
    }
    
    //Patient avec un rendez-vous le jour donné (heure différente, même jour) → retourne true (la règle porte sur le jour, pas l’heure
    public function testHasPatientAlreadyAppointmentOnDayTrueCase2()
    {
        $patient = $this->createMockPatient(1);
        $date = new \DateTimeImmutable('2024-06-01 10:00:00');

        $appointment = new Appointment();
        $appointment->setPatient($patient);
        $appointment->setStartAt($date);

        $appointments = new ArrayCollection([$appointment]);
        $patient->method('getAppointments')->willReturn($appointments);

        $validator = new AppointmentValidator();
        $result = $validator->hasPatientAlreadyAppointmentOnDay($patient, $date);

        $this->assertTrue($result);
    }

    //Patient sans rendez-vous → hasPatientAlreadyAppointmentOnDay retourne false.
    public function testHasPatientAlreadyAppointmentOnDayFalseCase()
    {
        $patient = $this->createMockPatient(1);
        $date = new \DateTimeImmutable('2024-06-01 10:00:00');

        $appointments = new ArrayCollection([]);
        $patient->method('getAppointments')->willReturn($appointments);

        $validator = new AppointmentValidator();
        $result = $validator->hasPatientAlreadyAppointmentOnDay($patient, $date);

        $this->assertFalse($result);
    }

    //Patient avec un rendez-vous un autre jour → retourne false pour le jour testé.
    public function testHasPatientAlreadyAppointmentOnDayOtherDay()
    {
        $patient = $this->createMockPatient(1);
        $date = new \DateTimeImmutable('2024-06-01 10:00:00');
        $otherDate = new \DateTimeImmutable('2024-06-02 10:00:00');

        $appointment = new Appointment();
        $appointment->setPatient($patient);
        $appointment->setStartAt($otherDate);

        $appointments = new ArrayCollection([$appointment]);
        $patient->method('getAppointments')->willReturn($appointments);

        $validator = new AppointmentValidator();
        $result = $validator->hasPatientAlreadyAppointmentOnDay($patient, $date);

        $this->assertFalse($result);
    }

    private function createMockPatient(int $id)
    {
        $patient = $this->createMock(Patient::class);
        $patient->method('getId')->willReturn($id);
        return $patient;
    }
}