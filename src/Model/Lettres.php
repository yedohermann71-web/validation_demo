<?php
namespace App\Model;

use Symfony\Component\Validator\Constraints as Assert;

class Lettre
{
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(min: 3, max: 80, minMessage: 'Titre trop court (3 caractères minimum).')]
    public ?string $titre = null;

    #[Assert\NotBlank(message: "L'auteur est obligatoire.")]
    public ?string $auteur = null;

    #[Assert\Email(message: 'Adresse e-mail invalide.')]
    public ?string $emailContact = null;

    #[Assert\Range(min: 1800, max: 2026, notInRangeMessage: "L'année doit être entre {{ min }} et {{ max }}.")]
    public ?int $annee = null;
}