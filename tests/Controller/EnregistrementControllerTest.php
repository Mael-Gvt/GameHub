<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class EnregistrementControllerTest extends WebTestCase
{
    public function testAfficherFormulaireEnregistrement(): void
    {
        // Créer un client de test Symfony.
        $client = static::createClient();
        // Envoyer une requête GET vers /enregistrement.
        $client->request('GET', '/enregistrement');
        // Vérifier que la réponse HTTP est 200.
        $statusCode = $client->getResponse()->getStatusCode();
        self::assertSame(200, $statusCode);

        // Vérifier que le titre « Créer un compte » est présent.
        self::assertSelectorTextContains('h1', 'Créer un compte');

        // Vérifier que le formulaire existe.
        self::assertSelectorExists('form');

        self::assertSelectorExists('input[name="nom"]');
        self::assertSelectorExists('input[name="prenom"]');
        self::assertSelectorExists('input[name="email"]');
        self::assertSelectorExists('input[name="mdp"]');
        self::assertSelectorExists('input[type="hidden"][name="_csrf_token"]');

        self::assertSelectorTextContains(
            'button[type="submit"]',
            'Créer un compte'
        );
    }
}
