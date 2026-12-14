# Documentation : le composant Validation de Symfony

## 1. C'est quoi ?
Le composant Validator vérifie que des données respectent des règles (contraintes)
déclarées directement sur la classe. Cela évite de répéter des `if` dans les contrôleurs
et centralise les règles au même endroit.

## 2. Comment l'utiliser
- Installation : `composer require symfony/validator` (déjà inclus avec `--webapp`)
- Déclarer des contraintes avec des attributs PHP :
  `#[Assert\NotBlank]`, `#[Assert\Length]`, `#[Assert\Email]`, `#[Assert\Range]`
- Valider avec le service `ValidatorInterface` :
  `$erreurs = $validator->validate($objet);`
  Le résultat est une liste d'erreurs, vide si l'objet est valide.
- Chaque erreur donne le champ concerné (`propertyPath`) et un message (`message`).

## 3. Mise en œuvre dans ce projet
- `src/Model/Lettres.php` : classe avec 4 propriétés et leurs contraintes
  (titre, auteur, e-mail de contact, année).
- `src/Controller/ValidationController.php` : crée un objet valide ou invalide
  selon l'URL et appelle `validate()`.
- `templates/validation/index.html.twig` : affiche les erreurs ou un message de succès.
- Routes :
  - `/validation/valide` : tous les champs respectent les règles
  - `/validation/invalide` : plusieurs contraintes sont violées

## 4. Lancer le projet
Puis ouvrir http://127.0.0.1:8000/validation/invalide

## 5. Difficultés rencontrées
- Serveur lancé depuis le mauvais dossier (erreur 404 : il faut se placer dans le dossier du projet).
- Dépôt Git sans destination distante au premier push (il faut `git remote add origin`).

## 6. Pour aller plus loin
- Messages personnalisés et traduisibles
- Groupes de validation
- Contraintes personnalisées
- Intégration avec les formulaires Symfony (affichage automatique des erreurs)

## 7. Lien utile
- https://symfony.com/doc/current/validation.html