<?php
namespace App\Controller;

use App\Model\Lettre;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ValidationController extends AbstractController
{
    #[Route('/validation/{cas}', name: 'app_validation', defaults: ['cas' => 'invalide'])]
    public function index(string $cas, ValidatorInterface $validator): Response
    {
        $lettre = new Lettre();

        if ($cas === 'valide') {
            $lettre->titre = 'Lettre à Louise';
            $lettre->auteur = 'Gustave Flaubert';
            $lettre->emailContact = 'contact@exemple.fr';
            $lettre->annee = 1853;
        } else {
            $lettre->titre = 'Hi';            // trop court
            $lettre->emailContact = 'pas-un-email';
            $lettre->annee = 1500;            // hors limites
        }

        $erreurs = $validator->validate($lettre);

        return $this->render('validation/index.html.twig', [
            'cas' => $cas,
            'erreurs' => $erreurs,
        ]);
    }
}