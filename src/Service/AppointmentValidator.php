<?php

namespace App\Service;
use App\Entity\Patient;

//Service class
class AppointmentValidator
{
    //Cette méthode retourne true si le patient a déjà un rendez-vous le jour donné (quelleque soit l’heure), false sinon.
    public function hasPatientAlreadyAppointmentOnDay(
        Patient $patient,
        \DateTimeInterface $date
    ): bool {
        //Si la collection est vide, retournez directement false.
        if ($patient->getAppointments()->isEmpty() or $patient->getAppointments() === null) {
            return false;
        }

        //Parcourez cette collection et comparez uniquement la partie date (jour/mois/année)
        foreach ($patient->getAppointments() as $appointment) {
            //en ignorant l’heure.
            if ($appointment->getStartAt()->format('Y-m-d') === $date->format('Y-m-d')) {
                return true;
            }
        }

        return false;
    }
}