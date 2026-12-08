<?php

/**
 * Fichier contenant la classe MesDates
 *
 * PHP version 8
 *
 * @category Date
 * @package  UPJV
 * @author   Etudiant <etudiant@etud.u-picardie.fr>
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.u-picardie.fr
 */

namespace UPJV;

use DateTime;
use DateInterval;

/**
 * Classe permettant de manipuler des dates
 *
 * @category Date
 * @package  UPJV
 * @author   Etudiant <etudiant@etud.u-picardie.fr>
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.u-picardie.fr
 */
class MesDates
{
    /**
     * Renvoie la date de demain au format JSON
     *
     * @return string Objet JSON contenant la date de demain (JJ-MM-AAAA)
     */
    public function demain(): string
    {
        $date = new DateTime();
        $date->add(new DateInterval('P1D'));

        return json_encode(['demain' => $date->format('d-m-Y')]);
    }
}
